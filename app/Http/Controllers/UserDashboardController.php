<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kuesioner;
use App\Models\JawabanKuesioner;
use App\Models\PeriodeEvaluasi;
use App\Models\Responden;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    /**
     * Mapping jenis responden ke jenis kuesioner yang boleh diakses.
     */
    private function getAksesKuesioner(string $jenisResponden): array
    {
        $map = [
            'mahasiswa_ta'        => ['Tugas Akhir', 'Evaluasi Umum'],
            'mahasiswa_pmb_pkkmb' => ['PMB & PKKMB', 'Evaluasi Umum'],
            'tenaga_kependidikan' => ['Kinerja Karyawan', 'Evaluasi Umum'],
            'mahasiswa'           => ['PMB & PKKMB', 'Tugas Akhir', 'Evaluasi Umum'],
            'tenaga kependidikan' => ['Kinerja Karyawan', 'Evaluasi Umum'],
        ];

        return $map[$jenisResponden] ?? [];
    }

    /**
     * Ambil semua data responden berdasarkan username login.
     */
    private function getAllResponden(\App\Models\User $user): \Illuminate\Database\Eloquent\Collection
    {
        return Responden::where('nim', $user->username)
            ->orWhere('nik_pegawai', $user->username)
            ->get();
    }

    /**
     * Cari data responden berdasarkan username login (first record).
     */
    private function getResponden(\App\Models\User $user): ?Responden
    {
        return $this->getAllResponden($user)->first();
    }

    /**
     * Cek apakah responden adalah tendik.
     */
    private function isTendik(?Responden $responden): bool
    {
        return $responden && strtolower($responden->jenis_responden) === 'tenaga_kependidikan';
    }

    /**
     * Dapatkan semua karyawan IDs yang boleh dinilai oleh responden tendik ini.
     *
     * Logika: Cari nama karyawan yang ditugaskan ke responden ini (via nama_karyawan),
     * lalu temukan SEMUA responden lain yang juga punya nama_karyawan yang sama.
     * Ini memastikan jika "sotar" dan "ilham" sama-sama menilai "Ivy",
     * mereka BERDUA mendapat akses ke kuesioner yang sama (karyawan_id = ID salah satu dari mereka).
     *
     * @return array Array of responden IDs yang bisa menjadi karyawan_id di kuesioner
     */
    private function getAllowedKaryawanIds(Responden $responden): array
    {
        // ── Tentukan nama karyawan target ────────────────────────────────────
        $namaTarget = trim($responden->nama_karyawan ?? '');

        // Jika nama_karyawan kosong tapi karyawan_dinilai_id ada, ambil nama dari sana
        if (empty($namaTarget) && !empty($responden->karyawan_dinilai_id)) {
            $ref = Responden::find($responden->karyawan_dinilai_id);
            $namaTarget = trim($ref->nama_karyawan ?? $ref->nama_lengkap ?? '');
        }

        if (empty($namaTarget)) {
            return [];
        }

        // ── Cari semua responden yang punya nama_karyawan sama ───────────────
        // (case-insensitive, trimmed)
        // Ini adalah inti logika: semua tendik yang menilai karyawan bernama sama
        // berbagi akses ke kuesioner yang sama.
        return Responden::where('jenis_responden', 'tenaga_kependidikan')
            ->whereRaw('LOWER(TRIM(nama_karyawan)) = ?', [strtolower($namaTarget)])
            ->pluck('id')
            ->toArray();
    }

    /**
     * Terapkan filter kuesioner yang boleh diakses responden.
     * Untuk tendik: kuesioner Kinerja Karyawan hanya tampil jika karyawan_id
     * sesuai dengan karyawan yang ditugaskan ke responden ini.
     */
    private function applyFilterKuesioner($query, $respondens, array $aksesJenis)
    {
        if (empty($aksesJenis)) {
            return $query->where('id', -1);
        }

        $query->whereIn('jenis_evaluasi', $aksesJenis);

        $isTendik = false;
        foreach ($respondens as $r) {
            if ($this->isTendik($r)) {
                $isTendik = true; break;
            }
        }

        if ($isTendik) {
            $allAllowedIds = [];
            foreach ($respondens as $r) {
                if ($this->isTendik($r)) {
                    $ids = $this->getAllowedKaryawanIds($r);
                    $allAllowedIds = array_merge($allAllowedIds, $ids);
                }
            }
            $allAllowedIds = array_unique($allAllowedIds);

            $query->where(function ($q) use ($allAllowedIds) {
                // Kuesioner global (tanpa karyawan spesifik) — tetap tampil
                $q->whereNull('karyawan_id');

                // Kuesioner spesifik — hanya jika karyawan_id ada di daftar yang diizinkan
                if (!empty($allAllowedIds)) {
                    $q->orWhereIn('karyawan_id', $allAllowedIds);
                }
            });
        }

        return $query;
    }

    /**
     * Ambil daftar kuesioner_id yang sudah diisi oleh responden.
     * Untuk tendik: kuesioner dianggap "sudah diisi" hanya jika SEMUA karyawan
     * yang di-assign ke kuesioner tersebut sudah dinilai.
     * Untuk non-tendik: cukup cek apakah kuesioner_id ada di jawaban.
     */
    private function getSudahIsiIds(?Responden $responden): \Illuminate\Support\Collection
    {
        if (!$responden) {
            return collect();
        }

        $sudahIsiIds = collect();

        // Cari kuesioner bertipe non-Kinerja Karyawan yang sudah diisi
        $sudahIsiNonTendik = JawabanKuesioner::where('responden_id', $responden->id)
            ->whereHas('kuesioner', function($q) {
                $q->where('jenis_evaluasi', '!=', 'Kinerja Karyawan');
            })
            ->pluck('kuesioner_id')
            ->unique();
        $sudahIsiIds = $sudahIsiIds->concat($sudahIsiNonTendik);

        if ($this->isTendik($responden)) {
            // 1. Untuk kuesioner Kinerja Karyawan spesifik (ada karyawan_id)
            $spesifikKuesionerIds = Kuesioner::where('jenis_evaluasi', 'Kinerja Karyawan')
                ->whereNotNull('karyawan_id')
                ->pluck('id');
            
            $sudahIsiSpesifik = JawabanKuesioner::where('responden_id', $responden->id)
                ->whereIn('kuesioner_id', $spesifikKuesionerIds)
                ->pluck('kuesioner_id')
                ->unique();
            $sudahIsiIds = $sudahIsiIds->concat($sudahIsiSpesifik);

            // 2. Untuk kuesioner Kinerja Karyawan global (karyawan_id null)
            $globalKuesionerIds = Kuesioner::where('jenis_evaluasi', 'Kinerja Karyawan')
                ->whereNull('karyawan_id')
                ->pluck('id');

            $totalKaryawanLain = Responden::where('jenis_responden', 'tenaga_kependidikan')
                ->where('id', '!=', $responden->id)
                ->count();

            foreach ($globalKuesionerIds as $kId) {
                $jumlahDinilai = JawabanKuesioner::where('responden_id', $responden->id)
                    ->where('kuesioner_id', $kId)
                    ->whereNotNull('karyawan_dinilai_id')
                    ->distinct('karyawan_dinilai_id')
                    ->count('karyawan_dinilai_id');
                
                if ($jumlahDinilai >= $totalKaryawanLain && $totalKaryawanLain > 0) {
                    $sudahIsiIds->push($kId);
                }
            }
        } else {
            // Jika bukan tendik, tambahkan juga kuesioner Kinerja Karyawan jika ada (secara teoritis tidak ada akses)
            $sudahIsiTendik = JawabanKuesioner::where('responden_id', $responden->id)
                ->whereHas('kuesioner', function($q) {
                    $q->where('jenis_evaluasi', 'Kinerja Karyawan');
                })
                ->pluck('kuesioner_id')
                ->unique();
            $sudahIsiIds = $sudahIsiIds->concat($sudahIsiTendik);
        }

        return $sudahIsiIds->unique();
    }

    private function prepareKuesionerList($kuesionerBase, $respondens)
    {
        $kuesionerList = collect();
        $isTendik = false;
        foreach ($respondens as $r) {
            if ($this->isTendik($r)) { $isTendik = true; break; }
        }

        $addedNonTendik = [];

        foreach ($kuesionerBase as $k) {
            if ($k->jenis_evaluasi === 'Kinerja Karyawan' && $isTendik) {
                foreach ($respondens as $res) {
                    if (!$this->isTendik($res)) continue;
                    
                    $allowed = $this->getAllowedKaryawanIds($res);
                    if ($k->karyawan_id && !in_array($k->karyawan_id, $allowed)) {
                        continue;
                    }

                    $target = null;
                    if ($res->karyawan_dinilai_id) {
                        $target = Responden::find($res->karyawan_dinilai_id);
                    } else if ($res->nama_karyawan) {
                        $target = Responden::where('jenis_responden', 'tenaga_kependidikan')
                            ->whereRaw('LOWER(TRIM(nama_karyawan)) = ?', [strtolower(trim($res->nama_karyawan))])
                            ->first();
                    }

                    if ($target) {
                        $cloned = clone $k;
                        $cloned->assigned_responden = $target;
                        $cloned->current_responden_id = $res->id;
                        $cloned->is_filled = JawabanKuesioner::where('responden_id', $res->id)
                            ->where('kuesioner_id', $k->id)
                            ->exists();
                        $kuesionerList->push($cloned);
                    }
                }
            } else {
                if (!in_array($k->id, $addedNonTendik)) {
                    $cloned = clone $k;
                    $firstRes = $respondens->first();
                    $cloned->assigned_responden = $firstRes;
                    $cloned->current_responden_id = $firstRes ? $firstRes->id : null;
                    $cloned->is_filled = false;
                    if ($firstRes) {
                        $cloned->is_filled = JawabanKuesioner::where('responden_id', $firstRes->id)->where('kuesioner_id', $k->id)->exists();
                    }
                    $kuesionerList->push($cloned);
                    $addedNonTendik[] = $k->id;
                }
            }
        }
        return $kuesionerList;
    }

    public function index()
    {
        $user           = Auth::user();
        $respondens     = $this->getAllResponden($user);
        $responden      = $respondens->first();
        $jenisResponden = $responden ? strtolower($responden->jenis_responden) : null;

        $aksesJenis = $jenisResponden ? $this->getAksesKuesioner($jenisResponden) : [];

        $queryBase = Kuesioner::where('status', 'aktif')->with(['periodeEvaluasi', 'karyawan']);
        $this->applyFilterKuesioner($queryBase, $respondens, $aksesJenis);

        $allKuesioner         = $this->prepareKuesionerList((clone $queryBase)->get(), $respondens);
        $kuesionerAktif       = $allKuesioner->count();
        $totalJawabanDikirim  = $allKuesioner->where('is_filled', true)->count();
        $kuesionerTerbaru     = $allKuesioner->take(3);

        $periodeAktif = PeriodeEvaluasi::where('status_aktif', 'aktif')->latest()->first();

        $progressPct = $kuesionerAktif > 0
            ? min(round(($totalJawabanDikirim / $kuesionerAktif) * 100), 100)
            : 0;

        return view('user.dashboard', compact(
            'kuesionerAktif', 'user', 'responden', 'jenisResponden',
            'kuesionerTerbaru', 'totalJawabanDikirim',
            'periodeAktif', 'progressPct'
        ));
    }

    public function kuesionerList()
    {
        $user           = Auth::user();
        $respondens     = $this->getAllResponden($user);
        $responden      = $respondens->first();
        $jenisResponden = $responden ? strtolower($responden->jenis_responden) : null;

        $aksesJenis = $jenisResponden ? $this->getAksesKuesioner($jenisResponden) : [];

        $query = Kuesioner::where('status', 'aktif')
            ->with(['periodeEvaluasi', 'pertanyaan', 'karyawan']);

        $this->applyFilterKuesioner($query, $respondens, $aksesJenis);

        $kuesionerBase = $query->get();
        $kuesioner     = $this->prepareKuesionerList($kuesionerBase, $respondens);

        $belumIsi = $kuesioner->where('is_filled', false)->count();
        $sudahIsi = $kuesioner->where('is_filled', true)->count();

        return view('user.kuesioner_list', compact(
            'kuesioner', 'responden', 'belumIsi', 'sudahIsi'
        ));
    }

    public function isiKuesioner(Request $request, $id)
    {
        $kuesioner = Kuesioner::with(['pertanyaan', 'karyawan'])->findOrFail($id);
        $user      = Auth::user();
        
        $respondenId = $request->query('r');
        if ($respondenId) {
            $responden = Responden::where('id', $respondenId)
                ->where(function($q) use ($user) {
                    $q->where('nim', $user->username)->orWhere('nik_pegawai', $user->username);
                })->first();
        } else {
            $responden = $this->getResponden($user);
        }

        if (!$responden) {
            return redirect()->route('user.kuesioner')
                ->with('error', 'Data responden Anda tidak ditemukan atau tidak valid.');
        }

        $jenisResponden = strtolower($responden->jenis_responden);
        $aksesJenis     = $this->getAksesKuesioner($jenisResponden);

        if (!in_array($kuesioner->jenis_evaluasi, $aksesJenis)) {
            return redirect()->route('user.kuesioner')
                ->with('error', 'Anda tidak memiliki akses ke kuesioner ini.');
        }

        $karyawanDinilai = null;
        $daftarKaryawan  = collect();

        // ── Khusus Tendik: validasi akses per-karyawan + cek karyawan yang dinilai ──
        if ($this->isTendik($responden) && $kuesioner->jenis_evaluasi === 'Kinerja Karyawan') {
            if ($kuesioner->karyawan_id) {
                // ── PAGAR AKSES: pastikan kuesioner ini memang untuk karyawan yang ditugaskan ──
                $allowedIds = $this->getAllowedKaryawanIds($responden);
                if (!empty($allowedIds) && !in_array((int) $kuesioner->karyawan_id, $allowedIds)) {
                    return redirect()->route('user.kuesioner')
                        ->with('error', 'Anda tidak memiliki akses untuk mengisi kuesioner karyawan ini.');
                }

                $karyawanDinilai = $kuesioner->karyawan;
            } else {
                // Kuesioner global
                $karyawanDinilai = (object)[
                    'id'            => null,
                    'nama_karyawan' => $responden->nama_karyawan ?: $responden->nama_lengkap,
                    'unit_kerja'    => $responden->unit_kerja,
                ];
            }
            
            $sudahIsi = JawabanKuesioner::where('responden_id', $responden->id)
                ->where('kuesioner_id', $kuesioner->id)
                ->exists();

            if ($sudahIsi) {
                return redirect()->route('user.kuesioner')
                    ->with('error', 'Anda sudah mengisi kuesioner ini sebelumnya.');
            }
        } else {
            // Non-tendik: cek duplikat biasa
            $sudahIsi = JawabanKuesioner::where('responden_id', $responden->id)
                ->where('kuesioner_id', $kuesioner->id)
                ->exists();

            if ($sudahIsi) {
                return redirect()->route('user.kuesioner')
                    ->with('error', 'Anda sudah mengisi kuesioner "' . $kuesioner->judul_kuesioner . '".');
            }
        }

        return view('user.kuesioner_isi', compact('kuesioner', 'user', 'responden', 'karyawanDinilai', 'daftarKaryawan'));
    }

    public function submitKuesioner(Request $request, $id)
    {
        $kuesioner = Kuesioner::with('karyawan')->findOrFail($id);
        $user      = Auth::user();
        
        $respondenId = $request->query('r') ?? $request->input('r');
        if ($respondenId) {
            $responden = Responden::where('id', $respondenId)
                ->where(function($q) use ($user) {
                    $q->where('nim', $user->username)->orWhere('nik_pegawai', $user->username);
                })->first();
        } else {
            $responden = $this->getResponden($user);
        }

        if (!$responden) {
            return redirect()->route('user.kuesioner')
                ->with('error', 'Data responden Anda tidak ditemukan. Hubungi admin.');
        }

        $request->validate(['jawaban' => 'nullable|array']);

        $karyawanDinilaiId = null;

        if ($this->isTendik($responden) && $kuesioner->jenis_evaluasi === 'Kinerja Karyawan') {
            if ($kuesioner->karyawan_id) {
                $karyawanDinilaiId = $kuesioner->karyawan_id;
            } else {
                $karyawanDinilaiId = $responden->karyawan_dinilai_id ?: $responden->id;
            }
            
            $sudahIsi = JawabanKuesioner::where('responden_id', $responden->id)
                ->where('kuesioner_id', $kuesioner->id)
                ->exists();

            if ($sudahIsi) {
                return redirect()->route('user.kuesioner')
                    ->with('error', 'Anda sudah menilai karyawan ini sebelumnya.');
            }
        } else {
            $sudahIsi = JawabanKuesioner::where('responden_id', $responden->id)
                ->where('kuesioner_id', $kuesioner->id)
                ->exists();

            if ($sudahIsi) {
                return redirect()->route('user.kuesioner')
                    ->with('error', 'Anda sudah mengisi kuesioner ini sebelumnya.');
            }
        }

        // ── Simpan jawaban (likert, rating, teks, teks_singkat, pilihan_ganda, dropdown) ──
        $tipeHasPilihan = ['pilihan_ganda', 'dropdown'];
        $teksTambahan = $request->input('teks_tambahan', []);

        foreach ($request->input('jawaban', []) as $pertanyaan_id => $nilai) {
            $pertanyaan = \App\Models\Pertanyaan::find($pertanyaan_id);
            if (!$pertanyaan) continue;

            $teksInput = $teksTambahan[$pertanyaan_id] ?? null;

            if (in_array($pertanyaan->tipe_pertanyaan, $tipeHasPilihan)) {
                // $nilai = id pilihan_pertanyaan; ambil bobot dari sana
                $pilihan = \App\Models\PilihanPertanyaan::find($nilai);
                JawabanKuesioner::create([
                    'responden_id'        => $responden->id,
                    'kuesioner_id'        => $kuesioner->id,
                    'pertanyaan_id'       => $pertanyaan_id,
                    'karyawan_dinilai_id' => $karyawanDinilaiId,
                    'pilihan_id'          => $pilihan?->id,
                    'nilai_jawaban'       => $pilihan?->bobot,
                    'teks_jawaban'        => $teksInput ?: $pilihan?->teks_pilihan,
                ]);
            } elseif (in_array($pertanyaan->tipe_pertanyaan, ['teks', 'teks_singkat'])) {
                // Teks bebas; ambil bobot default dari pilihan _default_ jika ada
                $bobotDefault = $pertanyaan->pilihan()->where('teks_pilihan', '_default_')->value('bobot') ?? null;
                JawabanKuesioner::create([
                    'responden_id'        => $responden->id,
                    'kuesioner_id'        => $kuesioner->id,
                    'pertanyaan_id'       => $pertanyaan_id,
                    'karyawan_dinilai_id' => $karyawanDinilaiId,
                    'pilihan_id'          => null,
                    'nilai_jawaban'       => $bobotDefault,
                    'teks_jawaban'        => $nilai,
                ]);
            } else {
                // likert / rating: nilai numerik langsung
                JawabanKuesioner::create([
                    'responden_id'        => $responden->id,
                    'kuesioner_id'        => $kuesioner->id,
                    'pertanyaan_id'       => $pertanyaan_id,
                    'karyawan_dinilai_id' => $karyawanDinilaiId,
                    'pilihan_id'          => null,
                    'nilai_jawaban'       => is_numeric($nilai) ? $nilai : null,
                    'teks_jawaban'        => $teksInput,
                ]);
            }
        }

        // ── Simpan jawaban checkbox (multi-pilih) ─────────────────────────
        foreach ($request->input('jawaban_checkbox', []) as $pertanyaan_id => $pilihanIds) {
            foreach ((array) $pilihanIds as $pilihanId) {
                $pilihan = \App\Models\PilihanPertanyaan::find($pilihanId);
                if (!$pilihan) continue;
                JawabanKuesioner::firstOrCreate(
                    ['responden_id' => $responden->id, 'kuesioner_id' => $kuesioner->id,
                     'pertanyaan_id' => $pertanyaan_id, 'pilihan_id' => $pilihan->id],
                    ['karyawan_dinilai_id' => $karyawanDinilaiId,
                     'nilai_jawaban' => $pilihan->bobot, 'teks_jawaban' => $pilihan->teks_pilihan]
                );
            }
        }

        $namaKaryawan = '';
        if ($karyawanDinilaiId) {
            $karyawanDipilih = Responden::find($karyawanDinilaiId);
            if ($karyawanDipilih) {
                $namaKaryawan = ' untuk ' . ($karyawanDipilih->nama_karyawan ?: $karyawanDipilih->nama_lengkap);
            }
        } elseif ($this->isTendik($responden) && $kuesioner->jenis_evaluasi === 'Kinerja Karyawan' && !$kuesioner->karyawan_id) {
            $namaKaryawan = ' untuk ' . ($responden->nama_karyawan ?: $responden->nama_lengkap);
        }

        return redirect()->route('user.kuesioner')
            ->with('success', '✅ Terima kasih! Jawaban kuesioner "' . $kuesioner->judul_kuesioner . '"' . $namaKaryawan . ' berhasil dikirim.');
    }
}
