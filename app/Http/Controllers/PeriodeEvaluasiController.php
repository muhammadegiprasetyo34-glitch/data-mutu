<?php

namespace App\Http\Controllers;

use App\Models\PeriodeEvaluasi;
use Illuminate\Http\Request;

class PeriodeEvaluasiController extends Controller
{
    /**
     * Opsi nama periode (poin #3: pilihan, tidak diketik).
     */
    private function getNamaPeriodeOptions(): array
    {
        return ['Ganjil', 'Genap', 'Pendek'];
    }

    /**
     * Opsi tahun akademik: 5 tahun terakhir hingga 5 tahun ke depan (poin #3).
     */
    private function getTahunAkademikOptions(): array
    {
        $tahunSekarang = (int) date('Y');
        $options = [];
        for ($i = -2; $i <= 4; $i++) {
            $awal = $tahunSekarang + $i;
            $options[] = $awal . '/' . ($awal + 1);
        }
        return $options;
    }

    /**
     * Tampilkan daftar periode evaluasi.
     */
    public function index()
    {
        // Otomatis non-aktifkan periode jika tanggal selesai sudah lewat dan tidak dipaksa aktif (is_force_aktif)
        PeriodeEvaluasi::where('status_aktif', 'aktif')
            ->where('is_force_aktif', false)
            ->whereDate('tanggal_selesai', '<', now()->toDateString())
            ->update(['status_aktif' => 'tidak_aktif']);

        $periode = PeriodeEvaluasi::orderBy('created_at', 'desc')->paginate(10);
        return view('periode_evaluasi.index', compact('periode'));
    }

    /**
     * Form tambah periode evaluasi.
     */
    public function create()
    {
        $namaPeriodeOptions   = $this->getNamaPeriodeOptions();
        $tahunAkademikOptions = $this->getTahunAkademikOptions();
        return view('periode_evaluasi.create', compact('namaPeriodeOptions', 'tahunAkademikOptions'));
    }

    /**
     * Simpan data periode evaluasi.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'semester'              => 'required|string|in:Ganjil,Genap,Pendek',
            'tahun_akademik'        => 'nullable|string|max:20',
            'tahun_akademik_custom' => 'nullable|string|max:20',
            'tanggal_mulai'         => 'required|date',
            'tanggal_selesai'       => 'required|date|after_or_equal:tanggal_mulai',
            'status_aktif'          => 'nullable|in:aktif,tidak_aktif',
        ]);

        $tahunAkademik = $validated['tahun_akademik'] ?? null;
        if ($tahunAkademik === 'custom' || empty($tahunAkademik)) {
            $tahunAkademik = $validated['tahun_akademik_custom'] ?? null;
        }

        if (empty($tahunAkademik)) {
            return back()->withInput()->withErrors(['tahun_akademik' => 'Tahun akademik wajib dipilih atau diisi.']);
        }

        $validated['tahun_akademik'] = $tahunAkademik;

        $tahun = explode('/', $validated['tahun_akademik'])[0];
        $semMap = ['Ganjil' => '1', 'Genap' => '2', 'Pendek' => '3'];
        $validated['nama_periode'] = $tahun . $semMap[$validated['semester']];
        $validated['status_aktif'] = $validated['status_aktif'] ?? 'tidak_aktif';
        $validated['is_force_aktif'] = false;

        PeriodeEvaluasi::create($validated);

        return redirect()->route('periode-evaluasi.index')
            ->with('success', 'Data periode evaluasi berhasil ditambahkan.');
    }

    /**
     * Form edit periode evaluasi.
     */
    public function edit($id)
    {
        $periode              = PeriodeEvaluasi::findOrFail($id);
        $namaPeriodeOptions   = $this->getNamaPeriodeOptions();
        $tahunAkademikOptions = $this->getTahunAkademikOptions();
        if (!in_array($periode->tahun_akademik, $tahunAkademikOptions)) {
            $tahunAkademikOptions[] = $periode->tahun_akademik;
        }
        return view('periode_evaluasi.edit', compact('periode', 'namaPeriodeOptions', 'tahunAkademikOptions'));
    }

    /**
     * Update data periode evaluasi.
     */
    public function update(Request $request, $id)
    {
        $periode = PeriodeEvaluasi::findOrFail($id);

        $validated = $request->validate([
            'semester'              => 'required|string|in:Ganjil,Genap,Pendek',
            'tahun_akademik'        => 'nullable|string|max:20',
            'tahun_akademik_custom' => 'nullable|string|max:20',
            'tanggal_mulai'         => 'required|date',
            'tanggal_selesai'       => 'required|date|after_or_equal:tanggal_mulai',
            'status_aktif'          => 'nullable|in:aktif,tidak_aktif',
        ]);

        $tahunAkademik = $validated['tahun_akademik'] ?? null;
        if ($tahunAkademik === 'custom' || empty($tahunAkademik)) {
            $tahunAkademik = $validated['tahun_akademik_custom'] ?? null;
        }

        if (empty($tahunAkademik)) {
            return back()->withInput()->withErrors(['tahun_akademik' => 'Tahun akademik wajib dipilih atau diisi.']);
        }

        $validated['tahun_akademik'] = $tahunAkademik;

        $tahun = explode('/', $validated['tahun_akademik'])[0];
        $semMap = ['Ganjil' => '1', 'Genap' => '2', 'Pendek' => '3'];
        $validated['nama_periode'] = $tahun . $semMap[$validated['semester']];
        $validated['is_force_aktif'] = false;

        $periode->update($validated);

        return redirect()->route('periode-evaluasi.index')
            ->with('success', 'Data periode evaluasi berhasil diperbarui.');
    }

    /**
     * Hapus data periode evaluasi.
     */
    public function destroy($id)
    {
        $periode = PeriodeEvaluasi::findOrFail($id);

        if ($periode->kuesioner()->exists()) {
            return redirect()->route('periode-evaluasi.index')
                ->with('error', 'Periode evaluasi tidak dapat dihapus karena masih terhubung dengan kuesioner.');
        }

        $periode->delete();

        return redirect()->route('periode-evaluasi.index')
            ->with('success', 'Data periode evaluasi berhasil dihapus.');
    }

    /**
     * Toggle status aktif/tidak_aktif
     */
    public function toggleStatus($id)
    {
        $periode = PeriodeEvaluasi::findOrFail($id);
        
        if ($periode->status_aktif === 'aktif') {
            $periode->status_aktif = 'tidak_aktif';
            $periode->is_force_aktif = false;
        } else {
            $periode->status_aktif = 'aktif';
            // Jika tanggal selesai sudah lewat, tandai sebagai force aktif agar tidak dinonaktifkan otomatis lagi
            if (now()->startOfDay()->gt(\Carbon\Carbon::parse($periode->tanggal_selesai)->startOfDay())) {
                $periode->is_force_aktif = true;
            } else {
                $periode->is_force_aktif = false;
            }
        }
        
        $periode->save();

        return redirect()->route('periode-evaluasi.index')
            ->with('success', 'Status periode berhasil diubah menjadi ' . strtoupper(str_replace('_', ' ', $periode->status_aktif)) . '.');
    }
}
