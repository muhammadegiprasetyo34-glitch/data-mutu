<?php

namespace App\Http\Controllers;

use App\Models\Responden;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RespondenController extends Controller
{
    /**
     * Opsi program studi yang tersedia untuk mahasiswa.
     */
    private function getProgramStudiOptions(): array
    {
        $defaults = [
            'Sistem Informasi',
            'Informatika',
            'Desain Komunikasi Visual',
            'Manajemen Ritel',
            'Pendidikan Teknologi Informasi',
            'Bisnis Digital',
        ];

        $fromDb = Responden::whereNotNull('program_studi')
                    ->where('program_studi', '!=', '')
                    ->distinct()
                    ->pluck('program_studi')
                    ->toArray();

        return array_values(array_unique(array_merge($defaults, $fromDb)));
    }

    /**
     * Opsi jenis responden Mahasiswa.
     */
    private function getJenisMahasiswaOptions(): array
    {
        $defaults = [
            'mahasiswa_ta'        => 'Mahasiswa Tugas Akhir',
            'mahasiswa_pmb_pkkmb' => 'Mahasiswa PMB & PKKMB',
        ];

        $fromDb = Responden::whereNotNull('jenis_responden')
                    ->whereNotIn('jenis_responden', ['mahasiswa_ta', 'mahasiswa_pmb_pkkmb', 'tenaga_kependidikan'])
                    ->where('jenis_responden', '!=', '')
                    ->distinct()
                    ->pluck('jenis_responden')
                    ->toArray();

        foreach ($fromDb as $jenis) {
            $defaults[$jenis] = $jenis;
        }

        return $defaults;
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $jenisEvaluasiList = \App\Models\JenisEvaluasi::all();

        $respondenByJenis = [];

        foreach ($jenisEvaluasiList as $jenis) {
            // Map common legacy types to their JenisEvaluasi name
            $legacyType = $jenis->nama_jenis;
            if ($jenis->nama_jenis == 'Tugas Akhir') $legacyType = 'mahasiswa_ta';
            if ($jenis->nama_jenis == 'PMB & PKKMB') $legacyType = 'mahasiswa_pmb_pkkmb';
            if ($jenis->nama_jenis == 'Kinerja Karyawan') $legacyType = 'tenaga_kependidikan';

            $query = Responden::whereIn('jenis_responden', [$jenis->nama_jenis, $legacyType]);

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('nama_lengkap', 'like', '%' . $search . '%')
                      ->orWhere('nim', 'like', '%' . $search . '%')
                      ->orWhere('nik_pegawai', 'like', '%' . $search . '%');
                });
            }

            $pageName = 'page_' . $jenis->id;
            $respondenByJenis[$jenis->id] = $query->orderBy('nama_lengkap')
                                                  ->paginate(10, ['*'], $pageName)
                                                  ->appends($request->except($pageName));
        }

        return view('responden.index', compact('jenisEvaluasiList', 'respondenByJenis', 'search'));
    }

    /**
     * Tampilkan form import mahasiswa (halaman terpisah).
     */
    public function showImportMahasiswa()
    {
        return view('responden.import_mahasiswa');
    }

    /**
     * Tampilkan form import tenaga kependidikan (halaman terpisah).
     */
    public function showImportTendik()
    {
        return view('responden.import_tendik');
    }

    /**
     * Form tambah responden baru (menampilkan dua tab: Mahasiswa & Tendik).
     */
    public function create()
    {
        $programStudiOptions  = $this->getProgramStudiOptions();
        $jenisMahasiswaOptions = $this->getJenisMahasiswaOptions();
        return view('responden.create', compact('programStudiOptions', 'jenisMahasiswaOptions'));
    }

    /**
     * Simpan data responden baru (mahasiswa atau tendik).
     * Kelompok ditentukan oleh field 'kelompok' di request.
     */
    public function store(Request $request)
    {
        $kelompok = $request->input('kelompok', 'mahasiswa');

        if ($kelompok === 'tendik') {
            return $this->storeTendik($request);
        }

        return $this->storeMahasiswa($request);
    }

    /**
     * Simpan data responden Mahasiswa.
     */
    private function storeMahasiswa(Request $request)
    {
        if ($request->input('program_studi') === 'custom') {
            $request->merge(['program_studi' => $request->input('program_studi_custom')]);
        }

        if ($request->input('jenis_responden') === 'custom') {
            $request->merge(['jenis_responden' => $request->input('jenis_responden_custom')]);
        }

        $validated = $request->validate([
            'nim'             => 'required|string|max:20|unique:responden,nim',
            'nama_lengkap'    => 'required|string|max:255',
            'email'           => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($request->nim, 'username')
            ],
            'program_studi'   => 'required|string',
            'jenis_responden' => 'required|string',
        ], [
            'nim.required'             => 'NIM wajib diisi.',
            'nim.unique'               => 'NIM sudah terdaftar.',
            'email.required'           => 'Email wajib diisi.',
            'email.unique'             => 'Email sudah digunakan oleh akun lain.',
            'nama_lengkap.required'    => 'Nama lengkap wajib diisi.',
            'program_studi.required'   => 'Program studi wajib dipilih atau diisi.',
            'jenis_responden.required' => 'Jenis responden wajib dipilih atau diisi.',
        ]);

        $this->buatAkunUser($validated['email'], $validated['nama_lengkap'], $validated['nim']);

        Responden::create([
            'nim'             => $validated['nim'],
            'nama_lengkap'    => $validated['nama_lengkap'],
            'email'           => $validated['email'],
            'program_studi'   => $validated['program_studi'],
            'jenis_responden' => $validated['jenis_responden'],
            'status_validasi' => 'valid',
        ]);

        return redirect()->route('responden.index')
            ->with('success', 'Data mahasiswa dan akun berhasil dibuat.');
    }

    /**
     * Simpan data responden Tenaga Kependidikan.
     */
    private function storeTendik(Request $request)
    {
        $validated = $request->validate([
            'nik_pegawai'          => 'required|string|max:30',
            'nama_lengkap'         => 'required|string|max:255',
            'unit_kerja'           => 'required|string|max:150',
            'email'                => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($request->nik_pegawai, 'username')
            ],
            'nama_karyawan'        => 'required|string|max:255',
            'karyawan_dinilai_id'  => 'nullable|exists:responden,id',
        ], [
            'nik_pegawai.required'   => 'NIK Pegawai wajib diisi.',
            'nama_lengkap.required'  => 'Nama lengkap wajib diisi.',
            'unit_kerja.required'    => 'Unit kerja wajib diisi.',
            'email.required'         => 'Email wajib diisi.',
            'email.unique'           => 'Email sudah digunakan oleh akun lain.',
            'nama_karyawan.required' => 'Nama karyawan yang dinilai wajib diisi.',
        ]);

        // Gunakan nik_pegawai sebagai username login
        $this->buatAkunUser($validated['email'], $validated['nama_lengkap'], $validated['nik_pegawai']);

        // Jika karyawan_dinilai_id tidak diisi, coba resolve otomatis via nama_karyawan
        $karyawanDinilaiId = $validated['karyawan_dinilai_id'] ?? null;
        if (!$karyawanDinilaiId && !empty($validated['nama_karyawan'])) {
            $namaCari = strtolower(trim($validated['nama_karyawan']));
            $target   = Responden::where('jenis_responden', 'tenaga_kependidikan')
                ->where(function ($q) use ($namaCari) {
                    $q->whereRaw('LOWER(nama_lengkap) = ?', [$namaCari])
                      ->orWhereRaw('LOWER(nama_karyawan) = ?', [$namaCari]);
                })->first();
            if ($target) $karyawanDinilaiId = $target->id;
        }

        Responden::create([
            'nik_pegawai'         => $validated['nik_pegawai'],
            'nama_lengkap'        => $validated['nama_lengkap'],
            'unit_kerja'          => $validated['unit_kerja'],
            'email'               => $validated['email'],
            'nama_karyawan'       => $validated['nama_karyawan'],
            'karyawan_dinilai_id' => $karyawanDinilaiId,
            'jenis_responden'     => 'tenaga_kependidikan',
            'status_validasi'     => 'valid',
        ]);

        return redirect()->route('responden.index')
            ->with('success', 'Data tenaga kependidikan dan akun berhasil dibuat.');
    }

    /**
     * Helper: buat akun User otomatis agar responden bisa login.
     */
    private function buatAkunUser(string $email, string $nama, string $username): void
    {
        $roleUser = Role::where('name', 'user')->first();
        if ($roleUser) {
            User::updateOrCreate(
                ['username' => $username],
                [
                    'email'       => $email,
                    'name'        => $nama,
                    'password'    => Hash::make('password123'),
                    'role_id'     => $roleUser->id,
                    'status_akun' => 'aktif',
                ]
            );
        }
    }

    /**
     * Form edit responden.
     */
    public function edit($id)
    {
        $responden            = Responden::findOrFail($id);
        $programStudiOptions  = $this->getProgramStudiOptions();
        $jenisMahasiswaOptions = $this->getJenisMahasiswaOptions();
        return view('responden.edit', compact('responden', 'programStudiOptions', 'jenisMahasiswaOptions'));
    }

    /**
     * Update data responden.
     */
    public function update(Request $request, $id)
    {
        $responden = Responden::findOrFail($id);

        if ($responden->jenis_responden === 'tenaga_kependidikan') {
            return $this->updateTendik($request, $responden);
        }

        return $this->updateMahasiswa($request, $responden);
    }

    private function updateMahasiswa(Request $request, Responden $responden)
    {
        if ($request->input('program_studi') === 'custom') {
            $request->merge(['program_studi' => $request->input('program_studi_custom')]);
        }

        if ($request->input('jenis_responden') === 'custom') {
            $request->merge(['jenis_responden' => $request->input('jenis_responden_custom')]);
        }

        $validated = $request->validate([
            'nim'             => 'required|string|max:20|unique:responden,nim,' . $responden->id,
            'nama_lengkap'    => 'required|string|max:255',
            'email'           => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($request->nim, 'username')
            ],
            'program_studi'   => 'required|string',
            'jenis_responden' => 'required|string',
            'status_validasi' => 'nullable|in:valid,tidak,pending',
        ], [
            'nim.required'             => 'NIM wajib diisi.',
            'nim.unique'               => 'NIM sudah terdaftar.',
            'email.required'           => 'Email wajib diisi.',
            'email.unique'             => 'Email sudah digunakan oleh akun lain.',
            'nama_lengkap.required'    => 'Nama lengkap wajib diisi.',
            'program_studi.required'   => 'Program studi wajib dipilih atau diisi.',
            'jenis_responden.required' => 'Jenis responden wajib dipilih atau diisi.',
        ]);

        $responden->update($validated);

        return redirect()->route('responden.index')
            ->with('success', 'Data responden berhasil diperbarui.');
    }

    private function updateTendik(Request $request, Responden $responden)
    {
        $validated = $request->validate([
            'nik_pegawai'         => 'required|string|max:30',
            'nama_lengkap'        => 'required|string|max:255',
            'unit_kerja'          => 'required|string|max:150',
            'email'               => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($request->nik_pegawai, 'username')
            ],
            'nama_karyawan'       => 'required|string|max:255',
            'karyawan_dinilai_id' => 'nullable|exists:responden,id',
            'status_validasi'     => 'nullable|in:valid,tidak,pending',
        ]);

        // Jika karyawan_dinilai_id tidak diisi, coba resolve otomatis via nama_karyawan
        if (empty($validated['karyawan_dinilai_id']) && !empty($validated['nama_karyawan'])) {
            $namaCari = strtolower(trim($validated['nama_karyawan']));
            $target   = Responden::where('jenis_responden', 'tenaga_kependidikan')
                ->where('id', '!=', $responden->id)
                ->where(function ($q) use ($namaCari) {
                    $q->whereRaw('LOWER(nama_lengkap) = ?', [$namaCari])
                      ->orWhereRaw('LOWER(nama_karyawan) = ?', [$namaCari]);
                })->first();
            if ($target) $validated['karyawan_dinilai_id'] = $target->id;
        }

        $responden->update($validated);

        return redirect()->route('responden.index')
            ->with('success', 'Data tenaga kependidikan berhasil diperbarui.');
    }

    /**
     * Hapus data responden.
     */
    public function destroy($id)
    {
        $responden = Responden::findOrFail($id);

        if ($responden->jawabanKuesioner()->exists()) {
            return redirect()->route('responden.index')
                ->with('error', 'Responden tidak dapat dihapus karena sudah memiliki jawaban.');
        }

        $responden->delete();

        return redirect()->route('responden.index')
            ->with('success', 'Data responden berhasil dihapus.');
    }

    /**
     * Hapus semua data responden (bisa difilter per jenis evaluasi).
     * Responden yang sudah memiliki jawaban akan dilewati.
     */
    public function destroyAll(Request $request)
    {
        $jenisId = $request->input('jenis_evaluasi_id');

        if ($jenisId) {
            $jenis = \App\Models\JenisEvaluasi::find($jenisId);
            if (!$jenis) return back()->with('error', 'Jenis evaluasi tidak ditemukan.');

            // Map common legacy types to their JenisEvaluasi name
            $legacyType = $jenis->nama_jenis;
            if ($jenis->nama_jenis == 'Tugas Akhir') $legacyType = 'mahasiswa_ta';
            if ($jenis->nama_jenis == 'PMB & PKKMB') $legacyType = 'mahasiswa_pmb_pkkmb';
            if ($jenis->nama_jenis == 'Kinerja Karyawan') $legacyType = 'tenaga_kependidikan';

            $query = Responden::whereIn('jenis_responden', [$jenis->nama_jenis, $legacyType]);
            $label = $jenis->nama_jenis;
        } else {
            $query = Responden::query();
            $label = 'semua responden';
        }

        // Hanya hapus yang tidak memiliki jawaban
        $deleted  = 0;
        $skipped  = 0;
        $daftarId = $query->pluck('id');

        foreach ($daftarId as $id) {
            $responden = Responden::find($id);
            if (!$responden) continue;

            if ($responden->jawabanKuesioner()->exists()) {
                $skipped++;
                continue;
            }

            $responden->delete();
            $deleted++;
        }

        $pesan = "{$deleted} data responden {$label} berhasil dihapus.";
        if ($skipped > 0) {
            $pesan .= " {$skipped} data dilewati karena sudah memiliki jawaban.";
        }

        return redirect()->route('responden.index')->with('success', $pesan);
    }

    /**
     * Update status validasi responden.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_validasi' => 'required|in:valid,tidak,pending'
        ]);

        $responden = Responden::findOrFail($id);
        $responden->update(['status_validasi' => $request->status_validasi]);

        return redirect()->route('responden.index')
            ->with('success', 'Status validasi berhasil diubah menjadi ' . strtoupper($request->status_validasi) . '.');
    }

    /**
     * Import data responden dari CSV.
     * Mendukung dua kelompok: mahasiswa dan tendik.
     */
    public function import(Request $request)
    {
        $kelompok = $request->input('kelompok', 'mahasiswa');

        if ($kelompok === 'tendik') {
            return $this->importTendik($request);
        }

        return $this->importMahasiswa($request);
    }

    /**
     * Import CSV Mahasiswa.
     * Format CSV: NIM, Nama Lengkap, Program Studi, Email, Jenis Responden
     */
    private function importMahasiswa(Request $request)
    {
        $jenisValid = implode(',', array_keys($this->getJenisMahasiswaOptions()));

        $request->validate([
            'file_csv'        => 'required|mimes:csv,txt|max:5120',
            'jenis_responden' => 'required|string|in:' . $jenisValid,
        ], [
            'file_csv.required'        => 'Pilih file CSV terlebih dahulu.',
            'file_csv.mimes'           => 'File harus berformat CSV.',
            'jenis_responden.required' => 'Pilih jenis responden untuk import ini.',
        ]);

        $file   = $request->file('file_csv');
        $handle = fopen($file->getPathname(), "r");

        $header = true;
        $count  = 0;
        $roleUser = Role::where('name', 'user')->first();
        $roleId   = $roleUser ? $roleUser->id : null;

        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            if ($header) { $header = false; continue; }

            // Kolom: [0] NIM, [1] Nama Lengkap, [2] Program Studi, [3] Email
            if (count($data) >= 4) {
                $nim   = trim($data[0]);
                $nama  = trim($data[1]);
                $prodi = trim($data[2]);
                $email = trim($data[3]);

                if (empty($nim) || empty($email)) continue;

                if ($roleId) {
                    try {
                        User::updateOrCreate(
                            ['username' => $nim],
                            [
                                'email'    => $email,
                                'name'     => $nama,
                                'password' => Hash::make('password123'),
                                'role_id'  => $roleId,
                            ]
                        );
                    } catch (\Exception $e) {
                        // Skip user creation if email conflict
                    }
                }

                Responden::updateOrCreate(
                    ['nim' => $nim],
                    [
                        'nama_lengkap'    => $nama,
                        'email'           => $email,
                        'program_studi'   => $prodi,
                        'jenis_responden' => $request->jenis_responden,
                        'status_validasi' => 'valid',
                    ]
                );
                $count++;
            }
        }
        fclose($handle);

        return redirect()->route('responden.index')
            ->with('success', "{$count} data mahasiswa berhasil diimport!");
    }

    /**
     * Import CSV Tenaga Kependidikan.
     * Format CSV: NIK Pegawai, Nama Lengkap, Unit Kerja, Email, Nama Karyawan
     * Setelah import, auto-resolve karyawan_dinilai_id berdasarkan nama_karyawan.
     */
    private function importTendik(Request $request)
    {
        $request->validate([
            'file_csv' => 'required|mimes:csv,txt|max:5120',
        ], [
            'file_csv.required' => 'Pilih file CSV terlebih dahulu.',
            'file_csv.mimes'    => 'File harus berformat CSV.',
        ]);

        $file   = $request->file('file_csv');
        $handle = fopen($file->getPathname(), "r");

        $header = true;
        $count  = 0;
        $roleUser = Role::where('name', 'user')->first();
        $roleId   = $roleUser ? $roleUser->id : null;
        $importedIds = [];

        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            if ($header) { $header = false; continue; }

            // Kolom: [0] NIK Pegawai, [1] Nama Lengkap, [2] Unit Kerja, [3] Email, [4] Nama Karyawan
            if (count($data) >= 4) {
                $nik           = trim($data[0]);
                $nama          = trim($data[1]);
                $unitKerja     = trim($data[2]);
                $email         = trim($data[3]);
                $namaKaryawan  = trim($data[4] ?? $nama);

                if (empty($nik) || empty($email)) continue;

                if ($roleId) {
                    try {
                        User::updateOrCreate(
                            ['username' => $nik],
                            [
                                'email'    => $email,
                                'name'     => $nama,
                                'password' => Hash::make('password123'),
                                'role_id'  => $roleId,
                            ]
                        );
                    } catch (\Exception $e) {
                        // Skip user creation if email conflict
                    }
                }

                $responden = Responden::updateOrCreate(
                    [
                        'nik_pegawai'   => $nik,
                        'nama_karyawan' => $namaKaryawan
                    ],
                    [
                        'nama_lengkap'    => $nama,
                        'unit_kerja'      => $unitKerja,
                        'email'           => $email,
                        'jenis_responden' => 'tenaga_kependidikan',
                        'status_validasi' => 'valid',
                    ]
                );
                $importedIds[] = $responden->id;
                $count++;
            }
        }
        fclose($handle);

        // ── Auto-resolve karyawan_dinilai_id setelah semua data terimport ──
        $semua = Responden::where('jenis_responden', 'tenaga_kependidikan')->get();
        foreach ($semua as $r) {
            if (!empty($r->nama_karyawan) && empty($r->karyawan_dinilai_id)) {
                $namaCari = strtolower(trim($r->nama_karyawan));
                $target   = $semua->first(function ($t) use ($namaCari, $r) {
                    return $t->id !== $r->id && (
                        strtolower(trim($t->nama_lengkap)) === $namaCari ||
                        strtolower(trim($t->nama_karyawan)) === $namaCari
                    );
                });
                if ($target) {
                    $r->update(['karyawan_dinilai_id' => $target->id]);
                }
            }
        }

        return redirect()->route('responden.index')
            ->with('success', "{$count} data tenaga kependidikan berhasil diimport!");
    }
}
