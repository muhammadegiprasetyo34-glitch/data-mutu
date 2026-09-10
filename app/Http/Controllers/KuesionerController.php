<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Kuesioner;
use App\Models\Pertanyaan;
use App\Models\PeriodeEvaluasi;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Illuminate\Support\Facades\DB;

class KuesionerController extends Controller
{
    /**
     * Daftar jenis evaluasi yang tersedia.
     */
    private static array $jenisEvaluasiList = [
        'Tugas Akhir'      => 'Evaluasi Bimbingan Tugas Akhir & Wisuda',
        'Kinerja Karyawan' => 'Evaluasi Kinerja Tenaga Kependidikan',
        'PMB & PKKMB'      => 'Evaluasi PMB & PKKMB',
        'Evaluasi Umum'    => 'Evaluasi Umum (Skala Likert)',
    ];

    /**
     * Mapping jenis evaluasi → metode hitung (poin #6: otomatis).
     */
    private static function getMetodeHitungOtomatis(string $jenis): string
    {
        return match($jenis) {
            'PMB & PKKMB'      => 'CSI',
            'Tugas Akhir'      => 'Skala Likert',
            'Kinerja Karyawan' => 'SAW',
            default            => 'Skala Likert',
        };
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $jenisEvaluasiList = \App\Models\JenisEvaluasi::all();
        $kuesionerByJenis = [];

        foreach ($jenisEvaluasiList as $jenis) {
            $pageName = 'page_' . $jenis->id;
            $kuesionerByJenis[$jenis->id] = Kuesioner::with(['periodeEvaluasi', 'karyawan'])
                                            ->where('jenis_evaluasi', $jenis->nama_jenis)
                                            ->latest()
                                            ->paginate(10, ['*'], $pageName)
                                            ->appends($request->except($pageName));
        }

        return view('kuesioner.index', compact('jenisEvaluasiList', 'kuesionerByJenis'));
    }

    public function create()
    {
        $periodeList    = PeriodeEvaluasi::orderBy('tahun_akademik', 'desc')->get();
        $jenisEvaluasi  = \App\Models\JenisEvaluasi::get()->mapWithKeys(fn($item) => [$item->nama_jenis => $item->deskripsi ?: $item->nama_jenis])->toArray();
        $daftarKaryawan = \App\Models\Responden::where('jenis_responden', 'tenaga_kependidikan')
            ->get()
            ->unique(function ($item) {
                return strtolower(trim($item->nama_karyawan ?: $item->nama_lengkap));
            })->values();
        return view('kuesioner.create', compact('periodeList', 'jenisEvaluasi', 'daftarKaryawan'));
    }

    /**
     * Simpan kuesioner baru.
     * Untuk jenis 'Kinerja Karyawan':
     *   - mode_karyawan = 'semua'  → auto-generate satu kuesioner per karyawan
     *   - mode_karyawan = 'pilih'  → buat satu kuesioner untuk karyawan yang dipilih
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'periode_id'                       => 'required|exists:periode_evaluasi,id',
            'judul_kuesioner'                  => 'required|string|max:255',
            'jenis_evaluasi'                   => ['required', 'string', Rule::in(\App\Models\JenisEvaluasi::pluck('nama_jenis')->toArray())],
            'status'                           => 'nullable|in:aktif,tidak_aktif',
            'pertanyaan'                       => 'nullable|array',
            'pertanyaan.*.teks'                => 'required_with:pertanyaan|string|max:1000',
            'pertanyaan.*.tipe'                => 'required_with:pertanyaan|in:likert,teks,teks_singkat,pilihan_ganda,checkbox,dropdown,rating,judul_bagian',
            'pertanyaan.*.skala_max'           => 'nullable|integer|min:2|max:10',
            // Pilihan untuk tipe pilihan_ganda / checkbox / dropdown
            'pertanyaan.*.pilihan'             => 'nullable|array|min:1',
            'pertanyaan.*.pilihan.*.teks'      => 'nullable|string|max:500',
            'pertanyaan.*.pilihan.*.bobot'     => 'nullable|numeric|min:0|max:999',
            // Bobot default untuk teks/teks_singkat
            'pertanyaan.*.bobot_default'       => 'nullable|numeric|min:0|max:999',
            'pertanyaan.*.label_min'           => 'nullable|string|max:100',
            'pertanyaan.*.label_max'           => 'nullable|string|max:100',
            // Khusus Kinerja Karyawan
            'mode_karyawan'                    => 'nullable|in:semua,pilih',
            'karyawan_id'                      => 'nullable|exists:responden,id',
            // Khusus Tugas Akhir
            'daftar_dosen'                     => 'nullable|string',
            // Kata Pengantar
            'kata_pengantar'                   => 'nullable|string',
        ], [
            'periode_id.required'             => 'Periode evaluasi wajib dipilih.',
            'judul_kuesioner.required'        => 'Judul kuesioner wajib diisi.',
            'pertanyaan.*.teks.required_with' => 'Teks pertanyaan tidak boleh kosong.',
        ]);

        $metode    = self::getMetodeHitungOtomatis($validated['jenis_evaluasi']);
        $status    = $validated['status'] ?? 'aktif';
        $pertanyaanList = $validated['pertanyaan'] ?? [];

        // ── Kinerja Karyawan: Bisa pilih karyawan atau semua ──────────────
        if ($validated['jenis_evaluasi'] === 'Kinerja Karyawan') {
            DB::transaction(function () use ($validated, $metode, $status, $pertanyaanList) {
                if (($validated['mode_karyawan'] ?? 'semua') === 'pilih') {
                    // Buat 1 kuesioner untuk karyawan terpilih
                    $kuesioner = Kuesioner::create([
                        'periode_id'      => $validated['periode_id'],
                        'karyawan_id'     => $validated['karyawan_id'],
                        'judul_kuesioner' => $validated['judul_kuesioner'],
                        'jenis_evaluasi'  => $validated['jenis_evaluasi'],
                        'metode_hitung'   => $metode,
                        'status'          => $status,
                        'kata_pengantar'  => $validated['kata_pengantar'] ?? null,
                    ]);
                    $this->simpanPertanyaan($kuesioner->id, $pertanyaanList);
                } else {
                    // Buat 1 kuesioner GLOBAL untuk SEMUA karyawan tenaga kependidikan
                    $kuesioner = Kuesioner::create([
                        'periode_id'      => $validated['periode_id'],
                        'karyawan_id'     => null, // Null menandakan berlaku untuk semua target
                        'judul_kuesioner' => $validated['judul_kuesioner'],
                        'jenis_evaluasi'  => $validated['jenis_evaluasi'],
                        'metode_hitung'   => $metode,
                        'status'          => $status,
                        'kata_pengantar'  => $validated['kata_pengantar'] ?? null,
                    ]);
                    $this->simpanPertanyaan($kuesioner->id, $pertanyaanList);
                }
            });

            return redirect()->route('kuesioner.index')
                ->with('success', '✅ Kuesioner kinerja karyawan berhasil disimpan.');
        }

        // ── Kuesioner jenis lain (bukan Kinerja Karyawan) ────────────────
        DB::transaction(function () use ($validated, $metode, $status, $pertanyaanList) {
            $kuesioner = Kuesioner::create([
                'periode_id'      => $validated['periode_id'],
                'judul_kuesioner' => $validated['judul_kuesioner'],
                'jenis_evaluasi'  => $validated['jenis_evaluasi'],
                'metode_hitung'   => $metode,
                'status'          => $status,
                'daftar_dosen'    => $validated['daftar_dosen'] ?? null,
                'kata_pengantar'  => $validated['kata_pengantar'] ?? null,
            ]);
            $this->simpanPertanyaan($kuesioner->id, $pertanyaanList);
        });

        return redirect()->route('kuesioner.index')
            ->with('success', '✅ Kuesioner dan pertanyaan berhasil disimpan.');
    }

    /**
     * Helper: simpan daftar pertanyaan beserta pilihan-pilihannya ke kuesioner.
     * Mendukung 7 tipe: likert, rating, teks, teks_singkat, pilihan_ganda, checkbox, dropdown
     */
    private function simpanPertanyaan(int $kuesionerId, array $pertanyaanList): void
    {
        $tipeHasPilihan = ['pilihan_ganda', 'checkbox', 'dropdown'];
        $tipeSkala      = ['likert', 'rating'];

        foreach ($pertanyaanList as $urutan => $item) {
            if (empty(trim($item['teks'] ?? ''))) continue;

            $tipe     = $item['tipe'] ?? 'likert';
            $skalaMax = in_array($tipe, $tipeSkala) ? (int)($item['skala_max'] ?? 5) : 5;

            $pertanyaan = Pertanyaan::create([
                'kuesioner_id'    => $kuesionerId,
                'teks_pertanyaan' => trim($item['teks']),
                'tipe_pertanyaan' => $tipe,
                'skala_max'       => $skalaMax,
                'urutan'          => $urutan + 1,
            ]);

            if (in_array($tipe, $tipeHasPilihan) && !empty($item['pilihan'])) {
                // Simpan setiap pilihan dengan bobotnya
                foreach ($item['pilihan'] as $pUrutan => $pItem) {
                    $teksPilihan = trim($pItem['teks'] ?? '');
                    if (empty($teksPilihan)) continue;
                    \App\Models\PilihanPertanyaan::create([
                        'pertanyaan_id' => $pertanyaan->id,
                        'teks_pilihan'  => $teksPilihan,
                        'bobot'         => (float)($pItem['bobot'] ?? 0),
                        'urutan'        => $pUrutan + 1,
                    ]);
                }
            } elseif (in_array($tipe, ['teks', 'teks_singkat']) && isset($item['bobot_default'])) {
                // Untuk teks: simpan satu pilihan dummy sebagai pembawa bobot default
                \App\Models\PilihanPertanyaan::create([
                    'pertanyaan_id' => $pertanyaan->id,
                    'teks_pilihan'  => '_default_',
                    'bobot'         => (float)($item['bobot_default'] ?? 1),
                    'urutan'        => 1,
                ]);
            }
        }
    }

    public function edit(Kuesioner $kuesioner)
    {
        $periodeList    = PeriodeEvaluasi::orderBy('tahun_akademik', 'desc')->get();
        $jenisEvaluasi  = \App\Models\JenisEvaluasi::get()->mapWithKeys(fn($item) => [$item->nama_jenis => $item->deskripsi ?: $item->nama_jenis])->toArray();
        $pertanyaan     = $kuesioner->pertanyaan()->orderBy('urutan')->get();
        $daftarKaryawan = \App\Models\Responden::where('jenis_responden', 'tenaga_kependidikan')
            ->get()
            ->unique(function ($item) {
                return strtolower(trim($item->nama_karyawan ?: $item->nama_lengkap));
            })->values();
        return view('kuesioner.edit', compact('kuesioner', 'periodeList', 'jenisEvaluasi', 'pertanyaan', 'daftarKaryawan'));
    }

    public function update(Request $request, Kuesioner $kuesioner)
    {
        $validated = $request->validate([
            'periode_id'      => 'required|exists:periode_evaluasi,id',
            'judul_kuesioner' => 'required|string|max:255',
            'jenis_evaluasi'  => ['required', 'string', Rule::in(\App\Models\JenisEvaluasi::pluck('nama_jenis')->toArray())],
            'status'          => 'nullable|in:aktif,tidak_aktif',
            'karyawan_id'     => 'nullable|exists:responden,id',
            'daftar_dosen'    => 'nullable|string',
            'kata_pengantar'  => 'nullable|string',
        ]);

        $karyawan_id = null;
        if ($validated['jenis_evaluasi'] === 'Kinerja Karyawan') {
            $karyawan_id = $validated['karyawan_id'] ?? null;
        }

        $kuesioner->update([
            'periode_id'      => $validated['periode_id'],
            'karyawan_id'     => $karyawan_id,
            'judul_kuesioner' => $validated['judul_kuesioner'],
            'jenis_evaluasi'  => $validated['jenis_evaluasi'],
            'metode_hitung'   => self::getMetodeHitungOtomatis($validated['jenis_evaluasi']),
            'status'          => $validated['status'] ?? $kuesioner->status,
            'daftar_dosen'    => $validated['daftar_dosen'] ?? $kuesioner->daftar_dosen,
            'kata_pengantar'  => $validated['kata_pengantar'] ?? $kuesioner->kata_pengantar,
        ]);

        if ($karyawan_id) {
            \App\Models\JawabanKuesioner::where('kuesioner_id', $kuesioner->id)
                ->where(function ($q) use ($karyawan_id) {
                    $q->whereNull('karyawan_dinilai_id')
                      ->orWhere('karyawan_dinilai_id', '!=', $karyawan_id);
                })
                ->update(['karyawan_dinilai_id' => $karyawan_id]);
        }

        if ($validated['jenis_evaluasi'] === 'Kinerja Karyawan' && $request->has('apply_to_all_kinerja')) {
            Kuesioner::where('periode_id', $kuesioner->periode_id)
                ->where('jenis_evaluasi', 'Kinerja Karyawan')
                ->update(['kata_pengantar' => $validated['kata_pengantar'] ?? null]);
        }

        return redirect()->route('kuesioner.index')
            ->with('success', '✅ Kuesioner berhasil diperbarui.');
    }

    public function destroy(Kuesioner $kuesioner)
    {
        $kuesioner->delete();
        return redirect()->route('kuesioner.index')
            ->with('success', '🗑️ Kuesioner berhasil dihapus.');
    }

    /**
     * Hapus semua kuesioner (beserta pertanyaan & jawaban terkait via cascade).
     */
    public function destroyAll(Request $request)
    {
        $jenisFilter = $request->input('jenis_evaluasi');

        if ($jenisFilter) {
            $count = Kuesioner::where('jenis_evaluasi', $jenisFilter)->count();
            Kuesioner::where('jenis_evaluasi', $jenisFilter)->delete();
            $msg = "🗑️ Berhasil menghapus {$count} kuesioner dari jenis \"{$jenisFilter}\".";
        } else {
            $count = Kuesioner::count();
            Kuesioner::query()->delete();
            $msg = "🗑️ Semua {$count} kuesioner berhasil dihapus.";
        }

        return redirect()->route('kuesioner.index')->with('success', $msg);
    }

    /**
     * Hapus kuesioner yang dipilih berdasarkan array ID.
     */
    public function destroySelected(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'integer|exists:kuesioner,id',
        ], [
            'ids.required' => 'Pilih minimal satu kuesioner untuk dihapus.',
            'ids.min'      => 'Pilih minimal satu kuesioner untuk dihapus.',
        ]);

        $ids   = $request->input('ids');
        $count = count($ids);
        Kuesioner::whereIn('id', $ids)->delete();

        return redirect()->route('kuesioner.index')
            ->with('success', "🗑️ {$count} kuesioner berhasil dihapus.");
    }

    // =========================================================================
    // IMPORT KUESIONER DARI EXCEL
    // =========================================================================

    /**
     * Download template Excel untuk import pertanyaan kuesioner.
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Pertanyaan');

        // Header
        $headers = ['No', 'Teks Pertanyaan', 'Tipe Jawaban (likert/teks)', 'Skala Maks (jika likert, isi 3/4/5/7/10)'];
        foreach ($headers as $i => $h) {
            $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(1 + $i);
            $sheet->setCellValue("{$col}1", $h);
            $sheet->getStyle("{$col}1")->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1E40AF']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
            $sheet->getColumnDimension($col)->setWidth($i === 1 ? 60 : 30);
        }

        // Contoh data
        $contoh = [
            [1, 'Ketersediaan waktu dan kemudahan dosen pembimbing untuk dihubungi', 'likert', 5],
            [2, 'Penguasaan materi dan keahlian dosen yang relevan dengan topik TA', 'likert', 5],
            [3, 'Kejelasan dan manfaat umpan balik dari dosen pembimbing', 'likert', 5],
            [4, 'Saran dan masukan Anda untuk perbaikan bimbingan TA', 'teks', ''],
        ];

        foreach ($contoh as $r => $row) {
            foreach ($row as $c => $val) {
                $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(1 + $c) . ($r + 2), $val);
            }
            $sheet->getStyle('A' . ($r + 2) . ':D' . ($r + 2))->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCCCCCC']]],
                'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $r % 2 === 0 ? 'FFF8FAFC' : 'FFFFFFFF']],
            ]);
        }

        // Petunjuk di sheet 2
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Petunjuk');
        $petunjuk = [
            ['Petunjuk Pengisian Template Import Kuesioner'],
            [''],
            ['Kolom A (No):',          'Nomor urut pertanyaan (opsional, sistem akan mengurutkan sendiri)'],
            ['Kolom B (Teks):',         'Isi teks pertanyaan lengkap (wajib diisi)'],
            ['Kolom C (Tipe):',         '"likert" untuk pertanyaan skala angka, "teks" untuk jawaban isian'],
            ['Kolom D (Skala Maks):',   'Hanya untuk tipe "likert". Isi angka: 3, 4, 5, 7, atau 10. Default: 5'],
            [''],
            ['Catatan:',               'Mulai data dari baris ke-2 (baris ke-1 adalah header)'],
            ['',                       'Judul kuesioner dan periode dipilih manual saat upload'],
            ['',                       'Baris yang kolom teks-nya kosong akan dilewati'],
        ];
        foreach ($petunjuk as $i => $row) {
            $sheet2->setCellValue('A' . ($i + 1), $row[0]);
            if (isset($row[1])) $sheet2->setCellValue('B' . ($i + 1), $row[1]);
            if ($i === 0) $sheet2->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        }
        $sheet2->getColumnDimension('A')->setWidth(25);
        $sheet2->getColumnDimension('B')->setWidth(70);

        $spreadsheet->setActiveSheetIndex(0);

        $writer = new Xlsx($spreadsheet);
        $filename = 'Template_Import_Pertanyaan_Kuesioner.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    /**
     * Helper recursive to extract text from PhpWord element
     */
    private function extractTextFromWordElement($element): string
    {
        if ($element instanceof \PhpOffice\PhpWord\Element\TextBreak) {
            return "\n";
        }

        // Jika elemen merupakan container (punya children),
        // kumpulkan dari children-nya saja untuk menghindari duplikasi
        // (karena beberapa container juga me-return gabungan dari children-nya jika dipanggil getText).
        if (method_exists($element, 'getElements')) {
            $text = '';
            foreach ($element->getElements() as $child) {
                $childText = $this->extractTextFromWordElement($child);
                // Tambahkan spasi jika teks sebelumnya bukan spasi/newline
                if ($text !== '' && !preg_match('/(?:\s|\n)$/u', $text) && $childText !== '' && !preg_match('/^(?:\s|\n)/u', $childText)) {
                    $text .= ' ';
                }
                $text .= $childText;
            }
            return $text;
        }

        // Jika tidak punya children (misal elemen Text murni), ambil getText()
        if (method_exists($element, 'getText')) {
            $t = $element->getText();
            return is_array($t) ? implode(' ', $t) : (string)$t;
        } 
        
        return '';
    }

    /**
     * Parse pertanyaan dari dokumen Word berbasis paragraf (format PMB & PKKMB).
     * Mendukung dua format:
     *   1. Penomoran manual "1. Teks pertanyaan"
     *   2. Numbered list otomatis Word (ListItem / ListItemRun)
     *
     * @return array<int, array{teks: string, tipe: string, skala_max: int}>
     */
    private function parseParagraphBasedWord(\PhpOffice\PhpWord\PhpWord $phpWord): array
    {
        $pertanyaanList = [];

        // Baris yang menandakan pilihan jawaban (bukan pertanyaan)
        $skipPatterns = [
            '/^[a-eA-E]\.\s/',                                  // a. b. c. d. e.
            '/^(ya|tidak|pernah|tidak pernah)\s*$/i',
            '/^(sangat setuju|setuju|cukup|tidak setuju|sangat tidak setuju)\s*$/i',
            '/^(sangat puas|puas|kurang puas|tidak puas)\s*$/i',
            '/^\d+\s*[=:]\s/',                                   // 1 = Sangat Setuju
            '/^[☐☑✓✗□■]\s/u',                                   // checkbox symbols
        ];

        // Kata-kata judul seksi/bagian (dilewati)
        $sectionKeywords = [
            'profil responden', 'a. profil', 'b. penilaian', 'c. saran',
            'petunjuk pengisian', 'selamat datang', 'terima kasih',
            'lembaga penjaminan', 'universitas', 'mohon kesediaan',
        ];

        // Kumpulkan semua baris dari dokumen
        $allLines = [];
        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                $this->collectParagraphLines($element, $allLines);
            }
        }

        // Hapus duplikat sambil jaga urutan
        $allLines = array_values(array_unique($allLines));

        // --- Strategi 1: Baris yang dimulai angka+titik "1.", "2.", dst ---
        $numberedLines = [];
        foreach ($allLines as $line) {
            $line = trim($line);
            if (preg_match('/^\d+\.\s+\S/', $line)) {
                $numberedLines[] = $line;
            }
        }

        if (!empty($numberedLines)) {
            foreach ($numberedLines as $line) {
                // Hapus prefix angka
                $teks = trim(preg_replace('/^\d+\.\s+/', '', $line));
                if ($this->isValidQuestion($teks, $skipPatterns, $sectionKeywords)) {
                    $pertanyaanList[] = $this->buildQuestionItem($teks);
                }
            }
        }

        // --- Strategi 2: Fallback — ListItem / baris panjang yang terasa pertanyaan ---
        if (empty($pertanyaanList)) {
            foreach ($allLines as $line) {
                $line = trim($line);
                // Minimal 15 karakter agar tidak ambil pilihan singkat
                if (mb_strlen($line) < 15) {
                    continue;
                }
                // Lewati baris yang sudah jelas pilihan jawaban
                if ($this->isValidQuestion($line, $skipPatterns, $sectionKeywords)) {
                    $pertanyaanList[] = $this->buildQuestionItem($line);
                }
            }
        }

        return $pertanyaanList;
    }

    /**
     * Cek apakah teks adalah pertanyaan yang valid (bukan pilihan/judul).
     *
     * @param string[] $skipPatterns
     * @param string[] $sectionKeywords
     */
    private function isValidQuestion(string $teks, array $skipPatterns, array $sectionKeywords): bool
    {
        if (mb_strlen(trim($teks)) < 10) {
            return false;
        }

        $teksLower = mb_strtolower(trim($teks));

        // Cek keyword seksi
        foreach ($sectionKeywords as $kw) {
            if (str_contains($teksLower, $kw)) {
                return false;
            }
        }

        // Cek pola skip
        foreach ($skipPatterns as $pattern) {
            if (preg_match($pattern, trim($teks))) {
                return false;
            }
        }

        return true;
    }

    /**
     * Buat array item pertanyaan dengan deteksi tipe otomatis.
     *
     * @return array{teks: string, tipe: string, skala_max: int}
     */
    private function buildQuestionItem(string $teks): array
    {
        $teksLower = mb_strtolower($teks);
        $tipeKeywords = ['uraian', 'sebutkan', 'jelaskan', 'ceritakan', 'tuliskan', 'berikan alasan', 'saran'];
        $tipe = 'likert';
        foreach ($tipeKeywords as $kw) {
            if (str_contains($teksLower, $kw)) {
                $tipe = 'teks';
                break;
            }
        }
        return ['teks' => trim($teks), 'tipe' => $tipe, 'skala_max' => 5];
    }

    /**
     * Kumpulkan semua teks dari elemen Word secara rekursif (semua tipe paragraf).
     *
     * @param mixed $element
     * @param array &$lines
     */
    private function collectParagraphLines($element, array &$lines): void
    {
        // Elemen block-level yang mewakili 1 baris/paragraf:
        if ($element instanceof \PhpOffice\PhpWord\Element\TextRun
            || $element instanceof \PhpOffice\PhpWord\Element\ListItem
            || $element instanceof \PhpOffice\PhpWord\Element\ListItemRun
            || $element instanceof \PhpOffice\PhpWord\Element\Title) {
            
            $full = trim($this->extractTextFromWordElement($element));
            if ($full !== '') {
                $lines[] = $full;
            }
            return; // STOP rekursi ke anak-anaknya agar baris tidak diduplikasi
        }

        // Jika bukan elemen block-level tapi merupakan container (misalnya Section, Table, Cell)
        if (method_exists($element, 'getElements')) {
            foreach ($element->getElements() as $child) {
                $this->collectParagraphLines($child, $lines);
            }
            return;
        }

        // Jika elemen ini tidak punya anak tapi punya text
        if (method_exists($element, 'getText')) {
            $t = $element->getText();
            $line = trim(is_array($t) ? implode(' ', $t) : (string)$t);
            if ($line !== '') {
                $lines[] = $line;
            }
        }
    }

    /**
     * Upload & import pertanyaan kuesioner dari file Excel / Word.
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel'      => 'required|file|mimes:xlsx,xls,csv,doc,docx|max:5120',
            'periode_id'      => 'required|exists:periode_evaluasi,id',
            'judul_kuesioner' => 'required|string|max:255',
            'jenis_evaluasi'  => 'required|string|in:Kinerja Karyawan',
            'mode_karyawan'   => 'nullable|in:semua,pilih',
            'karyawan_id'     => 'nullable|exists:responden,id',
        ], [
            'file_excel.required' => 'File wajib diunggah.',
            'file_excel.mimes'    => 'Format file harus .xlsx, .xls, .csv, atau .docx',
            'file_excel.max'      => 'Ukuran file maksimal 5 MB.',
        ]);

        try {
            $file = $request->file('file_excel');
            $ext  = strtolower($file->getClientOriginalExtension());
            $pertanyaanList = [];

            if (in_array($ext, ['xlsx', 'xls', 'csv'])) {
                // EXCEL PARSING
                $spreadsheet = IOFactory::load($file->getPathname());
                $sheet       = $spreadsheet->getActiveSheet();
                $rows        = $sheet->toArray(null, true, true, false);
                $dataRows    = array_slice($rows, 1);

                foreach ($dataRows as $row) {
                    $teks = trim((string)($row[1] ?? '')); 
                    if (empty($teks)) continue;

                    $tipe     = strtolower(trim((string)($row[2] ?? 'likert')));
                    $tipe     = in_array($tipe, ['likert', 'teks', 'pilihan']) ? $tipe : 'likert';
                    $skalaMax = $tipe === 'likert' ? (int)($row[3] ?? 5) : 5;
                    if (!in_array($skalaMax, [2,3,4,5,7,10])) $skalaMax = 5;

                    $pertanyaanList[] = ['teks' => $teks, 'tipe' => $tipe, 'skala_max' => $skalaMax];
                }
            } elseif (in_array($ext, ['doc', 'docx'])) {
                // WORD PARSING — coba tabel dulu (form Tendik), lalu fallback ke paragraf (form PMB)
                $phpWord = \PhpOffice\PhpWord\IOFactory::load($file->getPathname());
                foreach ($phpWord->getSections() as $section) {
                    foreach ($section->getElements() as $element) {
                        if ($element instanceof \PhpOffice\PhpWord\Element\Table) {
                            foreach ($element->getRows() as $rowIdx => $row) {
                                // Skip header row
                                if ($rowIdx === 0) continue;

                                $cells = $row->getCells();
                                if (count($cells) >= 2) {
                                    // Kolom 2 (index 1) biasanya berisi Pertanyaan
                                    $teks = trim($this->extractTextFromWordElement($cells[1]));
                                    
                                    // Hilangkan extra multiple spaces atau newlines yang tidak rapi
                                    $teks = preg_replace('/\s+/', ' ', $teks);

                                    // Rapikan duplikasi kata dan split Deskripsi
                                    if (preg_match('/Deskripsi\s*:/i', $teks)) {
                                        $parts = preg_split('/Deskripsi\s*:/i', $teks);
                                        $title = trim($parts[0]);
                                        // Hapus trailing dashes
                                        $title = preg_replace('/[-\s]+$/', '', $title);
                                        
                                        // Cek jika title adalah duplikasi berulang (misal: "Kerjasama Tim Kerjasama Tim")
                                        $words = array_filter(explode(' ', $title));
                                        $half = floor(count($words) / 2);
                                        if ($half > 0) {
                                            $firstHalf = implode(' ', array_slice($words, 0, $half));
                                            $secondHalf = implode(' ', array_slice($words, $half, $half)); // handle odd length by comparing same size
                                            if (strtolower(trim($firstHalf)) === strtolower(trim($secondHalf))) {
                                                $title = trim($firstHalf);
                                            }
                                        }

                                        $description = trim(end($parts));
                                        
                                        // Hapus duplikasi kalimat dalam deskripsi jika ada
                                        $descSentences = array_map('trim', explode('.', $description));
                                        $descSentences = array_filter($descSentences, function($val) {
                                            return strlen(trim($val)) > 2;
                                        });
                                        $descSentences = array_unique($descSentences);
                                        
                                        $description = implode('. ', $descSentences);
                                        if (!empty($description) && !str_ends_with($description, '.')) {
                                            $description .= '.';
                                        }
                                        
                                        // Gabungkan kembali dengan enter setelah judul dan setelah Deskripsi:
                                        $teks = $title . "\nDeskripsi:\n" . $description;
                                    }

                                    // Filter out category headers like "Pertanyaan Umum" or empty
                                    $teksLower = strtolower($teks);
                                    if (empty(trim($teks)) ||
                                        str_starts_with($teksLower, 'pertanyaan umum') ||
                                        str_starts_with($teksLower, 'pertanyaan khusus') ||
                                        str_starts_with($teksLower, 'uraian (no.')) {
                                        continue;
                                    }

                                    // Cek apakah ada indikasi uraian/teks
                                    $tipe = 'likert';
                                    $skalaMax = 5;
                                    if (str_contains(strtolower($teks), 'uraian') || str_contains(strtolower($teks), 'sebutkan')) {
                                        $tipe = 'teks';
                                        $skalaMax = 5; // fallback value to avoid db constraint error
                                    }

                                    $pertanyaanList[] = ['teks' => $teks, 'tipe' => $tipe, 'skala_max' => $skalaMax];
                                }
                            }
                        }
                    }
                }

                // FALLBACK: Jika tidak ada tabel, baca dari paragraf (format PMB & PKKMB)
                if (empty($pertanyaanList)) {
                    $pertanyaanList = $this->parseParagraphBasedWord($phpWord);
                }
            }

            if (empty($pertanyaanList)) {
                $hint = in_array($ext, ['doc', 'docx'])
                    ? ' Pastikan file berisi pertanyaan bernomor (1. 2. 3. dst) atau teks yang cukup panjang.'
                    : ' Pastikan file tidak kosong dan format kolom sesuai template.';
                return back()->with('error', '❌ File tidak mengandung data pertanyaan yang valid.' . $hint);
            }

            $metode = self::getMetodeHitungOtomatis($request->jenis_evaluasi);
            $status = $request->input('status', 'aktif');

            // ── Kinerja Karyawan: Bisa pilih karyawan atau semua ──
            if ($request->jenis_evaluasi === 'Kinerja Karyawan') {
                DB::transaction(function () use ($request, $metode, $status, $pertanyaanList) {
                    if (($request->mode_karyawan ?? 'semua') === 'pilih') {
                        $kuesioner = Kuesioner::create([
                            'periode_id'      => $request->periode_id,
                            'karyawan_id'     => $request->karyawan_id,
                            'judul_kuesioner' => $request->judul_kuesioner,
                            'jenis_evaluasi'  => $request->jenis_evaluasi,
                            'metode_hitung'   => $metode,
                            'status'          => $status,
                        ]);

                        foreach ($pertanyaanList as $urutan => $item) {
                            Pertanyaan::create([
                                'kuesioner_id'    => $kuesioner->id,
                                'teks_pertanyaan' => $item['teks'],
                                'tipe_pertanyaan' => $item['tipe'],
                                'skala_max'       => $item['skala_max'],
                                'urutan'          => $urutan + 1,
                            ]);
                        }
                    } else {
                        // Buat 1 kuesioner GLOBAL untuk SEMUA karyawan tenaga kependidikan
                        $kuesioner = Kuesioner::create([
                            'periode_id'      => $request->periode_id,
                            'karyawan_id'     => null, // Null menandakan berlaku untuk semua target
                            'judul_kuesioner' => $request->judul_kuesioner,
                            'jenis_evaluasi'  => $request->jenis_evaluasi,
                            'metode_hitung'   => $metode,
                            'status'          => $status,
                        ]);

                        foreach ($pertanyaanList as $urutan => $item) {
                            Pertanyaan::create([
                                'kuesioner_id'    => $kuesioner->id,
                                'teks_pertanyaan' => $item['teks'],
                                'tipe_pertanyaan' => $item['tipe'],
                                'skala_max'       => $item['skala_max'],
                                'urutan'          => $urutan + 1,
                            ]);
                        }
                    }
                });

                $jumlah = count($pertanyaanList);
                return redirect()->route('kuesioner.index')
                    ->with('success', "✅ Berhasil mengimport kuesioner kinerja dengan {$jumlah} pertanyaan.");
            }

            // ── Kuesioner jenis lain (bukan Kinerja Karyawan) ──
            DB::transaction(function () use ($request, $metode, $status, $pertanyaanList) {
                $kuesioner = Kuesioner::create([
                    'periode_id'      => $request->periode_id,
                    'judul_kuesioner' => $request->judul_kuesioner,
                    'jenis_evaluasi'  => $request->jenis_evaluasi,
                    'metode_hitung'   => $metode,
                    'status'          => $status,
                ]);

                foreach ($pertanyaanList as $urutan => $item) {
                    Pertanyaan::create([
                        'kuesioner_id'    => $kuesioner->id,
                        'teks_pertanyaan' => $item['teks'],
                        'tipe_pertanyaan' => $item['tipe'],
                        'skala_max'       => $item['skala_max'],
                        'urutan'          => $urutan + 1,
                    ]);
                }
            });

            $jumlah = count($pertanyaanList);
            return redirect()->route('kuesioner.index')
                ->with('success', "✅ Berhasil import kuesioner dengan {$jumlah} pertanyaan dari file " . strtoupper($ext) . ".");
        } catch (\Exception $e) {
            return back()->with('error', '❌ Gagal memproses file: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // EXPORT LAPORAN JAWABAN RESPONDEN KE EXCEL
    // =========================================================================

    /**
     * Export laporan data jawaban responden per kuesioner ke Excel.
     * Format mirip file "Data Hasil Kuesioner..." yang diberikan.
     */
    public function exportLaporan(Kuesioner $kuesioner)
    {
        if ($kuesioner->jenis_evaluasi === 'Kinerja Karyawan') {
            return $this->exportLaporanTendik($kuesioner);
        }

        $pertanyaan = $kuesioner->pertanyaan()->orderBy('urutan')->get();
        $jawaban    = \App\Models\JawabanKuesioner::where('kuesioner_id', $kuesioner->id)
            ->with('responden')
            ->get()

            ->groupBy('responden_id');

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Responden');

        // ── Kop Header Laporan ──
        $periode = $kuesioner->periodeEvaluasi;
        $lastColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(6 + $pertanyaan->count());
        $sheet->mergeCells('A1:' . $lastColLetter . '1');
        $sheet->setCellValue('A1', strtoupper('REKAP DATA JAWABAN KUESIONER'));
        $sheet->mergeCells('A2:' . $lastColLetter . '2');
        $sheet->setCellValue('A2', $kuesioner->judul_kuesioner);
        $sheet->mergeCells('A3:' . $lastColLetter . '3');
        $sheet->setCellValue('A3',
            'Tahun Akademik: ' . ($periode->tahun_akademik ?? '-') .
            ' | Semester: ' . ($periode->semester ?? '-') .
            ' | Metode: ' . $kuesioner->metode_hitung
        );

        foreach (['A1', 'A2', 'A3'] as $cellRef) {
            $sheet->getStyle($cellRef)->applyFromArray([
                'font'      => ['bold' => true, 'size' => $cellRef === 'A1' ? 14 : 11, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1E3A5F']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getRowDimension(substr($cellRef, 1))->setRowHeight(20);
        }

        // ── Row 5: Header Tabel ──
        $colHeaders = ['No', 'Nama Lengkap', 'NIM / ID', 'Program Studi', 'Email', 'Jenis Responden'];
        foreach ($pertanyaan as $idx => $p) {
            $colHeaders[] = "P" . ($idx + 1) . ". " . mb_substr($p->teks_pertanyaan, 0, 60);
        }

        $headerRow = 5;
        foreach ($colHeaders as $ci => $header) {
            $col = $ci + 1;
            $sheet->setCellValueByColumnAndRow($col, $headerRow, $header);
            $sheet->getStyleByColumnAndRow($col, $headerRow)->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 9],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1D4ED8']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFAABBCC']]],
            ]);
        }
        $sheet->getRowDimension($headerRow)->setRowHeight(50);

        // ── Data Rows ──
        $rowNum = $headerRow + 1;
        $no     = 1;
        foreach ($jawaban as $respondentId => $jawabanGroup) {
            $responden = $jawabanGroup->first()->responden;
            $jawabanMap = $jawabanGroup->keyBy('pertanyaan_id');

            $rowData = [
                $no++,
                $responden->nama_lengkap ?? '-',
                $responden->nim          ?? '-',
                $responden->program_studi ?? '-',
                $responden->email        ?? '-',
                ucwords(str_replace('_', ' ', $responden->jenis_responden ?? '-')),
            ];

            foreach ($pertanyaan as $p) {
                $jwb = $jawabanMap->get($p->id);
                $rowData[] = $jwb ? ($jwb->nilai_jawaban ?? $jwb->teks_jawaban) : '-';
            }

            $isEven = ($no % 2 === 0);
            foreach ($rowData as $ci => $val) {
                $col = $ci + 1;
                $sheet->setCellValueByColumnAndRow($col, $rowNum, $val);
                $sheet->getStyleByColumnAndRow($col, $rowNum)->applyFromArray([
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $isEven ? 'FFF0F4FF' : 'FFFFFFFF']],
                    'alignment' => ['horizontal' => $ci === 1 ? Alignment::HORIZONTAL_LEFT : Alignment::HORIZONTAL_CENTER],
                    'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFDDDDDD']]],
                ]);
            }
            $rowNum++;
        }

        // ── Baris Rekap (jika Likert) ──
        if ($kuesioner->metode_hitung === 'Skala Likert') {
            $sheet->setCellValueByColumnAndRow(1, $rowNum + 1, 'RATA-RATA');
            $sheet->getStyleByColumnAndRow(1, $rowNum + 1)->getFont()->setBold(true);

            foreach ($pertanyaan as $idx => $p) {
                $col = $idx + 7;
                $startRow = $headerRow + 1;
                $endRow   = $rowNum - 1;
                if ($startRow <= $endRow) {
                    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
                    $sheet->setCellValueByColumnAndRow($col, $rowNum + 1, "=AVERAGE({$colLetter}{$startRow}:{$colLetter}{$endRow})");
                    $sheet->getStyleByColumnAndRow($col, $rowNum + 1)->applyFromArray([
                        'font'      => ['bold' => true, 'color' => ['argb' => 'FF1E40AF']],
                        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFDBEAFE']],
                        'number_format' => ['format_code' => '0.00'],
                    ]);
                }
            }
        }

        // ── Column widths ──
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(28);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(22);
        $sheet->getColumnDimension('E')->setWidth(28);
        $sheet->getColumnDimension('F')->setWidth(18);
        for ($i = 7; $i <= (6 + $pertanyaan->count()); $i++) {
            $sheet->getColumnDimensionByColumn($i)->setWidth(12);
        }

        // ── Freeze panes ──
        $sheet->freezePane('G' . ($headerRow + 1));

        // ── Output ──
        $writer   = new Xlsx($spreadsheet);
        $filename = 'Laporan_' . preg_replace('/[^A-Za-z0-9_]/', '_', $kuesioner->judul_kuesioner) . '_' . date('Ymd') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    /**
     * Show kuesioner (admin view with jawaban stats).
     */
    public function show(Kuesioner $kuesioner)
    {
        $pertanyaan      = $kuesioner->pertanyaan()->orderBy('urutan')->get();
        $totalResponden  = \App\Models\JawabanKuesioner::where('kuesioner_id', $kuesioner->id)
            ->distinct('responden_id')->count('responden_id');
        return view('kuesioner.show', compact('kuesioner', 'pertanyaan', 'totalResponden'));
    }

    /**
     * Export Tendik Questionnaire responses into exact layout matching provided image.
     * Generates one sheet per evaluated employee.
     * Contains automatic counting of score distributions (Jlh skor 1-5),
     * detailed processing values, averages, percentages, and dynamic range categories.
     */
    public function exportLaporanTendik(Kuesioner $kuesioner)
    {
        $karyawanIds = \App\Models\JawabanKuesioner::where('kuesioner_id', $kuesioner->id)
            ->whereNotNull('karyawan_dinilai_id')
            ->distinct()
            ->pluck('karyawan_dinilai_id');

        if ($karyawanIds->isEmpty() && $kuesioner->karyawan_id) {
            $karyawanIds = collect([$kuesioner->karyawan_id]);
        }

        if ($karyawanIds->isEmpty()) {
            return back()->with('error', 'Belum ada data jawaban atau karyawan yang dinilai untuk kuesioner ini.');
        }

        $spreadsheet = new Spreadsheet();
        $sheetIndex = 0;

        foreach ($karyawanIds as $karyawanId) {
            $karyawan = \App\Models\Responden::find($karyawanId);
            if (!$karyawan) continue;

            if ($sheetIndex > 0) {
                $sheet = $spreadsheet->createSheet();
            } else {
                $sheet = $spreadsheet->getActiveSheet();
            }

            // Sheet title using employee name
            $sheetTitle = mb_substr($karyawan->nama_karyawan ?: $karyawan->nama_lengkap ?: 'Karyawan ' . $karyawanId, 0, 30);
            $sheet->setTitle($sheetTitle);
            $sheetIndex++;

            // Enable gridlines explicitly
            $sheet->setShowGridlines(true);

            // Fetch questions
            $pertanyaanAll = $kuesioner->pertanyaan()->orderBy('urutan')->get();
            $likertPertanyaans = $pertanyaanAll->slice(0, 11);
            $teksPertanyaans = $pertanyaanAll->slice(11);

            // 1. Kop / Title Block
            $tahun = $kuesioner->periodeEvaluasi ? ($kuesioner->periodeEvaluasi->tahun_akademik ?? date('Y')) : date('Y');
            $sheet->setCellValue('A1', 'EVALUASI KINERJA KARYAWAN TAHUN ' . $tahun);
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

            $sheet->setCellValue('A2', 'Unit Kerja');
            $sheet->setCellValue('B2', 'TENDIK');
            $sheet->getStyle('A2:B2')->getFont()->setBold(true);

            $sheet->setCellValue('A3', '1 Nama Karyawan');
            $sheet->setCellValue('B3', $karyawan->nama_karyawan ?: $karyawan->nama_lengkap);
            $sheet->getStyle('A3:B3')->getFont()->setBold(true);

            // 2. Table Headers (Row 5: Categories, Row 6: Indicator, Row 7: Description)
            $sheet->setCellValue('A5', 'Indikator');
            $sheet->getStyle('A5')->getFont()->setBold(true)->setSize(10);
            $sheet->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A5')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Group 1: Pertanyaan Umum (B5:H5)
            $sheet->mergeCells('B5:H5');
            $sheet->setCellValue('B5', 'Pertanyaan Umum');
            $sheet->getStyle('B5:H5')->getFont()->setBold(true)->setSize(10);
            $sheet->getStyle('B5:H5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('B5:H5')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Group 2: Pertanyaan Khusus (I5:L5)
            $sheet->mergeCells('I5:L5');
            $sheet->setCellValue('I5', 'Pertanyaan Khusus');
            $sheet->getStyle('I5:L5')->getFont()->setBold(true)->setSize(10);
            $sheet->getStyle('I5:L5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('I5:L5')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Group 3: Uraian (M5:N5)
            $sheet->mergeCells('M5:N5');
            $sheet->setCellValue('M5', 'Uraian');
            $sheet->getStyle('M5:N5')->getFont()->setBold(true)->setSize(10);
            $sheet->getStyle('M5:N5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('M5:N5')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Group 4: Poin No 12 (O5)
            $sheet->setCellValue('O5', "Poin No\n12");
            $sheet->getStyle('O5')->getFont()->setBold(true)->setSize(9);
            $sheet->getStyle('O5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
            $sheet->getStyle('O5')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Populate Questions Title (Row 6) & Description (Row 7)
            $sheet->setCellValue('A6', 'Deskripsi:');
            $sheet->getStyle('A6')->getFont()->setItalic(true)->setSize(9);
            $sheet->getStyle('A6')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            $colIdx = 2; // Start from Column B (index 2)
            foreach ($likertPertanyaans as $p) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
                
                $teks = $p->teks_pertanyaan;
                $title = $teks;
                $desc = '';
                if (str_contains($teks, 'Deskripsi:')) {
                    $parts = explode('Deskripsi:', $teks);
                    $title = trim($parts[0]);
                    $desc = trim($parts[1]);
                } elseif (str_contains($teks, 'Deskripsi :')) {
                    $parts = explode('Deskripsi :', $teks);
                    $title = trim($parts[0]);
                    $desc = trim($parts[1]);
                }

                $sheet->setCellValue($colLetter . '6', ($colIdx - 1) . '. ' . $title);
                $sheet->setCellValue($colLetter . '7', $desc);
                
                // Styles
                $sheet->getStyle($colLetter . '6')->getFont()->setBold(true)->setSize(9);
                $sheet->getStyle($colLetter . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
                $sheet->getStyle($colLetter . '6')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                
                $sheet->getStyle($colLetter . '7')->getFont()->setSize(8)->setItalic(true);
                $sheet->getStyle($colLetter . '7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);
                $sheet->getStyle($colLetter . '7')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                
                $colIdx++;
            }

            foreach ($teksPertanyaans as $p) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
                
                $sheet->setCellValue($colLetter . '6', ($colIdx - 1) . '. ' . $p->teks_pertanyaan);
                $sheet->setCellValue($colLetter . '7', '-');

                $sheet->getStyle($colLetter . '6')->getFont()->setBold(true)->setSize(9);
                $sheet->getStyle($colLetter . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
                $sheet->getStyle($colLetter . '6')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                
                $sheet->getStyle($colLetter . '7')->getFont()->setSize(8)->setItalic(true);
                $sheet->getStyle($colLetter . '7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);
                $sheet->getStyle($colLetter . '7')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                
                $colIdx++;
            }

            // O6 and O7 borders
            $sheet->getStyle('O6:O7')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // 3. Respondents Row
            $jawabanKaryawan = \App\Models\JawabanKuesioner::where('kuesioner_id', $kuesioner->id)
                ->where(function ($q) use ($karyawan) {
                    $q->where('karyawan_dinilai_id', $karyawan->id)
                      ->orWhereNull('karyawan_dinilai_id');
                })
                ->with('responden')
                ->get()
                ->groupBy('responden_id');

            $rowNum = 8;

            if ($jawabanKaryawan->isEmpty()) {
                // No responses yet, put a placeholder row
                $sheet->setCellValue('A' . $rowNum, 'Belum ada responden');
                $sheet->getStyle('A' . $rowNum . ':O' . $rowNum)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $rowNum++;
            } else {
                foreach ($jawabanKaryawan as $respId => $jwbGroup) {
                    $resp = $jwbGroup->first()->responden;
                    $namaResp = $resp->nama_karyawan ?: $resp->nama_lengkap ?: 'Responden';
                    $sheet->setCellValue('A' . $rowNum, $namaResp);
                    $sheet->getStyle('A' . $rowNum)->getFont()->setBold(true)->setSize(9);
                    $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle('A' . $rowNum)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('D1FAE5'); // Beautiful green as shown in image
                    $sheet->getStyle('A' . $rowNum)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                    $jwbMap = $jwbGroup->keyBy('pertanyaan_id');

                    // Likert columns B to L
                    $cIdx = 2;
                    foreach ($likertPertanyaans as $p) {
                        $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx);
                        $j = $jwbMap->get($p->id);
                        $val = $j ? $j->nilai_jawaban : null;
                        
                        $sheet->setCellValue($colLetter . $rowNum, $val);
                        $sheet->getStyle($colLetter . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle($colLetter . $rowNum)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                        $cIdx++;
                    }

                    // Teks columns M to N
                    foreach ($teksPertanyaans as $p) {
                        $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx);
                        $j = $jwbMap->get($p->id);
                        $val = $j ? $j->teks_jawaban : '-';
                        
                        $sheet->setCellValue($colLetter . $rowNum, $val);
                        $sheet->getStyle($colLetter . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setWrapText(true);
                        $sheet->getStyle($colLetter . $rowNum)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                        $cIdx++;
                    }

                    // Column O: Poin No 12 (100 if Column M is not empty, else 0)
                    $sheet->setCellValue('O' . $rowNum, '=IF(TRIM(M' . $rowNum . ')<>"", 100, 0)');
                    $sheet->getStyle('O' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('O' . $rowNum)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                    $rowNum++;
                }
            }

            $lastRespRow = $rowNum - 1;

            // 4. Statistics Block
            // Row: Jlh skor 1
            $sheet->setCellValue('A' . $rowNum, 'Jlh skor 1');
            $sheet->setCellValue('O' . $rowNum, '=AVERAGE(O8:O' . $lastRespRow . ')'); // Average in O column
            $sheet->getStyle('O' . $rowNum)->getNumberFormat()->setFormatCode('0.000');
            $sheet->getStyle('O' . $rowNum)->getFont()->setBold(true);
            $sheet->getStyle('A' . $rowNum . ':O' . $rowNum)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Jlh skor 2
            $sheet->setCellValue('A' . ($rowNum + 1), 'Jlh skor 2');
            $sheet->getStyle('A' . ($rowNum + 1) . ':O' . ($rowNum + 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Jlh skor 3
            $sheet->setCellValue('A' . ($rowNum + 2), 'Jlh skor 3');
            $sheet->getStyle('A' . ($rowNum + 2) . ':O' . ($rowNum + 2))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Jlh skor 4
            $sheet->setCellValue('A' . ($rowNum + 3), 'Jlh skor 4');
            $sheet->getStyle('A' . ($rowNum + 3) . ':O' . ($rowNum + 3))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Jlh skor 5
            $sheet->setCellValue('A' . ($rowNum + 4), 'Jlh skor 5');
            $sheet->getStyle('A' . ($rowNum + 4) . ':O' . ($rowNum + 4))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Formulas for Jlh skor 1 to 5 per Likert column
            $cIdx = 2;
            foreach ($likertPertanyaans as $p) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx);
                $sheet->setCellValue($colLetter . $rowNum, '=COUNTIF(' . $colLetter . '8:' . $colLetter . $lastRespRow . ', 1)');
                $sheet->setCellValue($colLetter . ($rowNum + 1), '=COUNTIF(' . $colLetter . '8:' . $colLetter . $lastRespRow . ', 2)');
                $sheet->setCellValue($colLetter . ($rowNum + 2), '=COUNTIF(' . $colLetter . '8:' . $colLetter . $lastRespRow . ', 3)');
                $sheet->setCellValue($colLetter . ($rowNum + 3), '=COUNTIF(' . $colLetter . '8:' . $colLetter . $lastRespRow . ', 4)');
                $sheet->setCellValue($colLetter . ($rowNum + 4), '=COUNTIF(' . $colLetter . '8:' . $colLetter . $lastRespRow . ', 5)');
                
                $sheet->getStyle($colLetter . $rowNum . ':' . $colLetter . ($rowNum + 4))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $cIdx++;
            }

            // Row: Total Jawaban
            $sheet->setCellValue('A' . ($rowNum + 5), 'Total Jawaban');
            $cIdx = 2;
            foreach ($likertPertanyaans as $p) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx);
                $sheet->setCellValue($colLetter . ($rowNum + 5), '=COUNT(' . $colLetter . '8:' . $colLetter . $lastRespRow . ')');
                $sheet->getStyle($colLetter . ($rowNum + 5))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($colLetter . ($rowNum + 5))->getFont()->setBold(true);
                $cIdx++;
            }
            $sheet->getStyle('A' . ($rowNum + 5) . ':O' . ($rowNum + 5))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Pengolahan
            $sheet->setCellValue('A' . ($rowNum + 6), 'Pengolahan');
            $sheet->setCellValue('L' . ($rowNum + 6), 'Akhir');
            $sheet->getStyle('A' . ($rowNum + 6) . ':O' . ($rowNum + 6))->getFont()->setBold(true);
            $sheet->getStyle('A' . ($rowNum + 6) . ':O' . ($rowNum + 6))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Total Nilai Skor1
            $sheet->setCellValue('A' . ($rowNum + 7), 'Total Nilai Skor1');
            $sheet->getStyle('A' . ($rowNum + 7) . ':O' . ($rowNum + 7))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Total Nilai Skor2
            $sheet->setCellValue('A' . ($rowNum + 8), 'Total Nilai Skor2');
            $sheet->getStyle('A' . ($rowNum + 8) . ':O' . ($rowNum + 8))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Total Nilai Skor3
            $sheet->setCellValue('A' . ($rowNum + 9), 'Total Nilai Skor3');
            $sheet->getStyle('A' . ($rowNum + 9) . ':O' . ($rowNum + 9))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Total Nilai Skor4
            $sheet->setCellValue('A' . ($rowNum + 10), 'Total Nilai Skor4');
            $sheet->getStyle('A' . ($rowNum + 10) . ':O' . ($rowNum + 10))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Total Nilai Skor5
            $sheet->setCellValue('A' . ($rowNum + 11), 'Total Nilai Skor5');
            $sheet->getStyle('A' . ($rowNum + 11) . ':O' . ($rowNum + 11))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Formulas for Total Nilai Skor 1 to 5 per Likert column
            $cIdx = 2;
            foreach ($likertPertanyaans as $p) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx);
                $sheet->setCellValue($colLetter . ($rowNum + 7), '=' . $colLetter . $rowNum . '*1');
                $sheet->setCellValue($colLetter . ($rowNum + 8), '=' . $colLetter . ($rowNum + 1) . '*2');
                $sheet->setCellValue($colLetter . ($rowNum + 9), '=' . $colLetter . ($rowNum + 2) . '*3');
                $sheet->setCellValue($colLetter . ($rowNum + 10), '=' . $colLetter . ($rowNum + 3) . '*4');
                $sheet->setCellValue($colLetter . ($rowNum + 11), '=' . $colLetter . ($rowNum + 4) . '*5');
                
                $sheet->getStyle($colLetter . ($rowNum + 7) . ':' . $colLetter . ($rowNum + 11))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $cIdx++;
            }

            // Column L "Akhir" scores (Q12 count/total scores in column L)
            $sheet->setCellValue('L' . ($rowNum + 7), '=COUNTIF(O8:O' . $lastRespRow . ', 1)');
            $sheet->setCellValue('L' . ($rowNum + 8), '=COUNTIF(O8:O' . $lastRespRow . ', 2)');
            $sheet->setCellValue('L' . ($rowNum + 9), '=COUNTIF(O8:O' . $lastRespRow . ', 3)');
            $sheet->setCellValue('L' . ($rowNum + 10), '=COUNTIF(O8:O' . $lastRespRow . ', 4)*4');
            $sheet->setCellValue('L' . ($rowNum + 11), '=COUNTIF(O8:O' . $lastRespRow . ', 100)*150'); // Sample score calculations matching image

            // Row: Total Nilai
            $sheet->setCellValue('A' . ($rowNum + 12), 'Total Nilai');
            $cIdx = 2;
            foreach ($likertPertanyaans as $p) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx);
                $sheet->setCellValue($colLetter . ($rowNum + 12), '=SUM(' . $colLetter . ($rowNum + 7) . ':' . $colLetter . ($rowNum + 11) . ')');
                $sheet->getStyle($colLetter . ($rowNum + 12))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($colLetter . ($rowNum + 12))->getFont()->setBold(true);
                $cIdx++;
            }
            // M for Total Nilai
            $sheet->setCellValue('M' . ($rowNum + 12), '=SUM(B' . ($rowNum + 12) . ':L' . ($rowNum + 12) . ')');
            $sheet->getStyle('M' . ($rowNum + 12))->getFont()->setBold(true)->setSize(10);
            $sheet->getStyle('A' . ($rowNum + 12) . ':O' . ($rowNum + 12))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Total Nilai Maks
            $sheet->setCellValue('A' . ($rowNum + 13), 'Total Nilai Maks');
            $cIdx = 2;
            foreach ($likertPertanyaans as $p) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx);
                $sheet->setCellValue($colLetter . ($rowNum + 13), '=' . $colLetter . ($rowNum + 5) . '*5');
                $sheet->getStyle($colLetter . ($rowNum + 13))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($colLetter . ($rowNum + 13))->getFont()->setBold(true);
                $cIdx++;
            }
            // M for Total Nilai Maks
            $sheet->setCellValue('M' . ($rowNum + 13), '=SUM(B' . ($rowNum + 13) . ':L' . ($rowNum + 13) . ')');
            $sheet->getStyle('M' . ($rowNum + 13))->getFont()->setBold(true)->setSize(10);
            $sheet->getStyle('A' . ($rowNum + 13) . ':O' . ($rowNum + 13))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Rata-rata
            $sheet->setCellValue('A' . ($rowNum + 14), 'Rata-rata');
            $cIdx = 2;
            foreach ($likertPertanyaans as $p) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx);
                $sheet->setCellValue($colLetter . ($rowNum + 14), '=IF(' . $colLetter . ($rowNum + 5) . '>0, ' . $colLetter . ($rowNum + 12) . '/' . $colLetter . ($rowNum + 5) . ', 0)');
                $sheet->getStyle($colLetter . ($rowNum + 14))->getNumberFormat()->setFormatCode('0.00');
                $sheet->getStyle($colLetter . ($rowNum + 14))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($colLetter . ($rowNum + 14))->getFont()->setBold(true);
                $cIdx++;
            }
            // M for Rata-rata
            $sheet->setCellValue('M' . ($rowNum + 14), '=IF(SUM(B' . ($rowNum + 5) . ':L' . ($rowNum + 5) . ')>0, M' . ($rowNum + 12) . '/(SUM(B' . ($rowNum + 5) . ':L' . ($rowNum + 5) . ')), 0)');
            $sheet->getStyle('M' . ($rowNum + 14))->getNumberFormat()->setFormatCode('0.00');
            $sheet->getStyle('M' . ($rowNum + 14))->getFont()->setBold(true)->setSize(10);
            $sheet->getStyle('A' . ($rowNum + 14) . ':O' . ($rowNum + 14))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Persentase
            $sheet->setCellValue('A' . ($rowNum + 15), 'Persentase');
            $cIdx = 2;
            foreach ($likertPertanyaans as $p) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx);
                $sheet->setCellValue($colLetter . ($rowNum + 15), '=IF(' . $colLetter . ($rowNum + 13) . '>0, ' . $colLetter . ($rowNum + 12) . '/' . $colLetter . ($rowNum + 13) . ', 0)');
                $sheet->getStyle($colLetter . ($rowNum + 15))->getNumberFormat()->setFormatCode('0.00%');
                $sheet->getStyle($colLetter . ($rowNum + 15))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($colLetter . ($rowNum + 15))->getFont()->setBold(true);
                $cIdx++;
            }
            // M for Persentase
            $sheet->setCellValue('M' . ($rowNum + 15), '=IF(M' . ($rowNum + 13) . '>0, M' . ($rowNum + 12) . '/M' . ($rowNum + 13) . ', 0)');
            $sheet->getStyle('M' . ($rowNum + 15))->getNumberFormat()->setFormatCode('0.00%');
            $sheet->getStyle('M' . ($rowNum + 15))->getFont()->setBold(true)->setSize(10);
            $sheet->getStyle('A' . ($rowNum + 15) . ':O' . ($rowNum + 15))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // Row: Kategori
            $sheet->setCellValue('A' . ($rowNum + 16), 'Kategori');
            $cIdx = 2;
            foreach ($likertPertanyaans as $p) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx);
                $sheet->setCellValue($colLetter . ($rowNum + 16), 
                    '=IF(' . $colLetter . ($rowNum + 15) . '>=0.8404, "Sangat Baik", ' .
                    'IF(' . $colLetter . ($rowNum + 15) . '>=0.6803, "Baik", ' .
                    'IF(' . $colLetter . ($rowNum + 15) . '>=0.5202, "Netral", ' .
                    'IF(' . $colLetter . ($rowNum + 15) . '>=0.3601, "Kurang Baik", "Sangat Tidak Baik"))))'
                );
                $sheet->getStyle($colLetter . ($rowNum + 16))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($colLetter . ($rowNum + 16))->getFont()->setBold(true)->setSize(8);
                $cIdx++;
            }
            // M for Kategori
            $sheet->setCellValue('M' . ($rowNum + 16), 
                '=IF(M' . ($rowNum + 15) . '>=0.8404, "Sangat Baik", ' .
                'IF(M' . ($rowNum + 15) . '>=0.6803, "Baik", ' .
                'IF(M' . ($rowNum + 15) . '>=0.5202, "Netral", ' .
                'IF(M' . ($rowNum + 15) . '>=0.3601, "Kurang Baik", "Sangat Tidak Baik"))))'
            );
            $sheet->getStyle('M' . ($rowNum + 16))->getFont()->setBold(true)->setSize(9);
            $sheet->getStyle('A' . ($rowNum + 16) . ':O' . ($rowNum + 16))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            // 5. Yellow Helper Block on Bottom Right (Column P/Q or just absolute placement)
            // As shown in the image, we can place the legend in Column P starting from row ($rowNum + 12)
            $legendRow = $rowNum + 12;
            $sheet->setCellValue('P' . $legendRow, '20.00');
            $sheet->setCellValue('Q' . $legendRow, '36.00');
            $sheet->setCellValue('R' . $legendRow, 'Sangat Tidak Baik');

            $sheet->setCellValue('P' . ($legendRow + 1), '36.01');
            $sheet->setCellValue('Q' . ($legendRow + 1), '52.01');
            $sheet->setCellValue('R' . ($legendRow + 1), 'Kurang Baik');

            $sheet->setCellValue('P' . ($legendRow + 2), '52.02');
            $sheet->setCellValue('Q' . ($legendRow + 2), '68.02');
            $sheet->setCellValue('R' . ($legendRow + 2), 'Netral');

            $sheet->setCellValue('P' . ($legendRow + 3), '68.03');
            $sheet->setCellValue('Q' . ($legendRow + 3), '84.03');
            $sheet->setCellValue('R' . ($legendRow + 3), 'Baik');

            $sheet->setCellValue('P' . ($legendRow + 4), '84.04');
            $sheet->setCellValue('Q' . ($legendRow + 4), '100.04');
            $sheet->setCellValue('R' . ($legendRow + 4), 'Sangat Baik');

            // Apply premium styling to yellow legend block
            for ($r = $legendRow; $r <= $legendRow + 4; $r++) {
                $sheet->getStyle('P' . $r . ':Q' . $r)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FEF08A'); // yellow
                $sheet->getStyle('P' . $r . ':R' . $r)->getFont()->setBold(true)->setSize(9);
                $sheet->getStyle('P' . $r . ':R' . $r)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            }

            // Set column widths elegantly
            $sheet->getColumnDimension('A')->setWidth(18); // Indikator/Atasan
            for ($c = 2; $c <= 12; $c++) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c);
                $sheet->getColumnDimension($colLetter)->setWidth(11);
            }
            $sheet->getColumnDimension('M')->setWidth(26); // Kelebihan
            $sheet->getColumnDimension('N')->setWidth(26); // Area pengembangan
            $sheet->getColumnDimension('O')->setWidth(10); // Poin No 12
            $sheet->getColumnDimension('P')->setWidth(8);
            $sheet->getColumnDimension('Q')->setWidth(8);
            $sheet->getColumnDimension('R')->setWidth(16);

            // Row Heights for beautiful readability
            $sheet->getRowDimension('5')->setRowHeight(25);
            $sheet->getRowDimension('6')->setRowHeight(35);
            $sheet->getRowDimension('7')->setRowHeight(40);
        }

        // Output file
        $writer   = new Xlsx($spreadsheet);
        $filename = 'Laporan_Evaluasi_Tendik_' . preg_replace('/[^A-Za-z0-9_]/', '_', $kuesioner->judul_kuesioner) . '_' . date('Ymd') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
}
