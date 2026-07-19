<?php

namespace App\Http\Controllers;

use App\Models\JawabanKuesioner;
use App\Models\Responden;
use App\Models\Kuesioner;
use App\Models\Pertanyaan;
use Illuminate\Http\Request;

class JawabanController extends Controller
{
    /**
     * Tampilkan daftar jawaban dikelompokkan per kuesioner.
     * Setiap kuesioner menampilkan: judul, jumlah responden, jumlah jawaban,
     * dan daftar responden yang sudah mengisi (expandable).
     */
    public function index()
    {
        // Ambil semua kuesioner yang sudah ada jawaban, beserta ringkasan
        $kuesionerDenganJawaban = Kuesioner::with([
                'periodeEvaluasi',
                'karyawan',
                'jawabanKuesioner.responden',
                'jawabanKuesioner.pertanyaan',
                'jawabanKuesioner.karyawanDinilai',
            ])
            ->whereHas('jawabanKuesioner')
            ->withCount('jawabanKuesioner as total_jawaban')
            ->latest()
            ->paginate(5);

        // Total keseluruhan jawaban (untuk header stat)
        $totalJawaban = \App\Models\JawabanKuesioner::count();

        return view('jawaban.index', compact('kuesionerDenganJawaban', 'totalJawaban'));
    }

    /**
     * Form tambah jawaban.
     */
    public function create()
    {
        $responden = Responden::where('status_validasi', 'valid')
            ->orderBy('nama_lengkap')
            ->get();

        $kuesioner = Kuesioner::where('status', 'aktif')
            ->orderBy('jenis_evaluasi')
            ->get();

        return view('jawaban.create', compact('responden', 'kuesioner'));
    }

    /**
     * Simpan jawaban baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'responden_id'  => 'required|exists:responden,id',
            'kuesioner_id'  => 'required|exists:kuesioner,id',
            'pertanyaan_id' => 'required|exists:pertanyaan,id',
            'nilai_jawaban' => 'nullable|integer|min:1|max:5',
            'teks_jawaban'  => 'nullable|string',
        ], [
            'responden_id.required'  => 'Responden wajib dipilih.',
            'kuesioner_id.required'  => 'Kuesioner wajib dipilih.',
            'pertanyaan_id.required' => 'Pertanyaan wajib dipilih.',
        ]);

        JawabanKuesioner::create($validated);

        return redirect()->route('jawaban.index')
            ->with('success', 'Jawaban kuesioner berhasil disimpan.');
    }

    /**
     * Form edit jawaban.
     */
    public function edit($id)
    {
        $jawaban   = JawabanKuesioner::findOrFail($id);
        $responden = Responden::where('status_validasi', 'valid')
            ->orderBy('nama_lengkap')
            ->get();
        $kuesioner = Kuesioner::where('status', 'aktif')
            ->orderBy('jenis_evaluasi')
            ->get();

        return view('jawaban.edit', compact('jawaban', 'responden', 'kuesioner'));
    }

    /**
     * Update jawaban.
     */
    public function update(Request $request, $id)
    {
        $jawaban = JawabanKuesioner::findOrFail($id);

        $validated = $request->validate([
            'responden_id'  => 'required|exists:responden,id',
            'kuesioner_id'  => 'required|exists:kuesioner,id',
            'pertanyaan_id' => 'required|exists:pertanyaan,id',
            'nilai_jawaban' => 'nullable|integer|min:1|max:5',
            'teks_jawaban'  => 'nullable|string',
        ]);

        $jawaban->update($validated);

        return redirect()->route('jawaban.index')
            ->with('success', 'Jawaban kuesioner berhasil diperbarui.');
    }

    /**
     * Hapus jawaban.
     */
    public function destroy($id)
    {
        JawabanKuesioner::findOrFail($id)->delete();

        return redirect()->route('jawaban.index')
            ->with('success', 'Jawaban kuesioner berhasil dihapus.');
    }

    /**
     * Hapus semua jawaban kuesioner.
     */
    public function destroyAll()
    {
        JawabanKuesioner::truncate();

        return redirect()->route('jawaban.index')
            ->with('success', 'Semua data jawaban berhasil dihapus dari sistem.');
    }

    /**
     * Hapus semua jawaban untuk satu kuesioner tertentu.
     */
    public function destroyByKuesioner($kuesionerId)
    {
        $kuesioner = Kuesioner::findOrFail($kuesionerId);

        JawabanKuesioner::where('kuesioner_id', $kuesionerId)->delete();

        return redirect()->route('jawaban.index')
            ->with('success', '✅ Semua jawaban untuk kuesioner "' . $kuesioner->judul_kuesioner . '" berhasil dihapus.');
    }
}
