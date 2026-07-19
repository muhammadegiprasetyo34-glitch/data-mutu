<?php

namespace App\Http\Controllers;

use App\Models\JenisEvaluasi;
use Illuminate\Http\Request;

class JenisEvaluasiController extends Controller
{
    public function index()
    {
        $jenisList = JenisEvaluasi::orderBy('id', 'asc')->paginate(10);
        return view('jenis_evaluasi.index', compact('jenisList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:50|unique:jenis_evaluasis,nama_jenis',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        JenisEvaluasi::create([
            'nama_jenis' => $request->nama_jenis,
            'deskripsi' => $request->deskripsi,
            'is_default' => false
        ]);

        return redirect()->route('jenis-evaluasi.index')->with('success', 'Jenis Evaluasi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $jenis = JenisEvaluasi::findOrFail($id);
        
        $request->validate([
            'nama_jenis' => 'required|string|max:50|unique:jenis_evaluasis,nama_jenis,' . $jenis->id,
            'deskripsi' => 'nullable|string|max:255',
        ]);

        $oldName = $jenis->nama_jenis;
        $newName = $request->nama_jenis;

        $jenis->update([
            'nama_jenis' => $newName,
            'deskripsi' => $request->deskripsi,
        ]);

        if ($oldName !== $newName) {
            \App\Models\Kuesioner::where('jenis_evaluasi', $oldName)->update(['jenis_evaluasi' => $newName]);
        }

        return redirect()->route('jenis-evaluasi.index')->with('success', 'Jenis Evaluasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $jenis = JenisEvaluasi::findOrFail($id);
        
        if ($jenis->is_default) {
            return redirect()->route('jenis-evaluasi.index')->with('error', 'Evaluasi default tidak dapat dihapus!');
        }

        // Check if used in Kuesioner
        if (\App\Models\Kuesioner::where('jenis_evaluasi', $jenis->nama_jenis)->exists()) {
            return redirect()->route('jenis-evaluasi.index')->with('error', 'Jenis Evaluasi ini sedang digunakan dalam Kuesioner dan tidak dapat dihapus!');
        }

        $jenis->delete();
        return redirect()->route('jenis-evaluasi.index')->with('success', 'Jenis Evaluasi berhasil dihapus!');
    }
}
