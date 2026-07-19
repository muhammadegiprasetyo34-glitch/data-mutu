<?php

namespace App\Http\Controllers;

use App\Models\Pertanyaan;
use App\Models\Kuesioner;
use Illuminate\Http\Request;

class PertanyaanController extends Controller
{
    /**
     * Menampilkan daftar pertanyaan untuk satu kuesioner tertentu.
     */
    public function index($kuesioner_id)
    {
        $kuesioner = Kuesioner::findOrFail($kuesioner_id);
        $pertanyaan = Pertanyaan::where('kuesioner_id', $kuesioner_id)->orderBy('urutan', 'asc')->get();

        return view('pertanyaan.index', compact('kuesioner', 'pertanyaan'));
    }

    public function store(Request $request, $kuesioner_id)
    {
        $kuesioner = Kuesioner::findOrFail($kuesioner_id);

        $request->validate([
            'pertanyaan.0.teks'                => 'required|string|max:1000',
            'pertanyaan.0.tipe'                => 'required|in:likert,teks,teks_singkat,pilihan_ganda,checkbox,dropdown,rating,judul_bagian',
            'pertanyaan.0.skala_max'           => 'nullable|integer|min:2|max:10',
            'pertanyaan.0.pilihan'             => 'nullable|array|min:1',
            'pertanyaan.0.pilihan.*.teks'      => 'nullable|string|max:500',
            'pertanyaan.0.pilihan.*.bobot'     => 'nullable|numeric|min:0|max:999',
            'pertanyaan.0.bobot_default'       => 'nullable|numeric|min:0|max:999',
            'pertanyaan.0.label_min'           => 'nullable|string|max:100',
            'pertanyaan.0.label_max'           => 'nullable|string|max:100',
        ]);

        $item = $request->input('pertanyaan.0');
        $tipe = $item['tipe'] ?? 'likert';
        
        $tipeSkala = ['likert', 'rating'];
        $tipeHasPilihan = ['pilihan_ganda', 'checkbox', 'dropdown'];

        $skalaMax = in_array($tipe, $tipeSkala) ? (int)($item['skala_max'] ?? 5) : 5;
        
        // Tentukan posisi urutan: sisipkan atau tambah di akhir
        $insertAfter = $request->input('insert_after');
        
        if ($insertAfter !== null && $insertAfter !== '') {
            $insertAfter = (int) $insertAfter;
            
            if ($insertAfter === 0) {
                // Sisipkan di awal → geser semua urutan ke bawah
                Pertanyaan::where('kuesioner_id', $kuesioner->id)
                    ->orderBy('urutan', 'desc')
                    ->each(function ($p) {
                        $p->update(['urutan' => $p->urutan + 1]);
                    });
                $newUrutan = 1;
            } else {
                // Sisipkan setelah urutan tertentu → geser yang di bawahnya
                Pertanyaan::where('kuesioner_id', $kuesioner->id)
                    ->where('urutan', '>', $insertAfter)
                    ->orderBy('urutan', 'desc')
                    ->each(function ($p) {
                        $p->update(['urutan' => $p->urutan + 1]);
                    });
                $newUrutan = $insertAfter + 1;
            }
        } else {
            // Tambah di akhir (default)
            $newUrutan = (Pertanyaan::where('kuesioner_id', $kuesioner->id)->max('urutan') ?? 0) + 1;
        }

        $pertanyaan = Pertanyaan::create([
            'kuesioner_id'    => $kuesioner->id,
            'teks_pertanyaan' => trim($item['teks']),
            'tipe_pertanyaan' => $tipe,
            'skala_max'       => $skalaMax,
            'urutan'          => $newUrutan,
        ]);

        if (in_array($tipe, $tipeHasPilihan) && !empty($item['pilihan'])) {
            $pUrutan = 1;
            foreach ($item['pilihan'] as $pItem) {
                $teksPilihan = trim($pItem['teks'] ?? '');
                if (empty($teksPilihan)) continue;
                \App\Models\PilihanPertanyaan::create([
                    'pertanyaan_id' => $pertanyaan->id,
                    'teks_pilihan'  => $teksPilihan,
                    'bobot'         => (float)($pItem['bobot'] ?? 0),
                    'urutan'        => $pUrutan++,
                ]);
            }
        } elseif (in_array($tipe, ['teks', 'teks_singkat']) && isset($item['bobot_default'])) {
            \App\Models\PilihanPertanyaan::create([
                'pertanyaan_id' => $pertanyaan->id,
                'teks_pilihan'  => '_default_',
                'bobot'         => (float)($item['bobot_default'] ?? 1),
                'urutan'        => 1,
            ]);
        }

        return redirect()->back()->with('success', 'Pertanyaan berhasil ditambahkan ke kuesioner ini.');
    }

    /**
     * Edit pertanyaan.
     */
    public function edit($id)
    {
        $pertanyaan = Pertanyaan::with('pilihan')->findOrFail($id);
        return view('pertanyaan.edit', compact('pertanyaan'));
    }

    /**
     * Update pertanyaan.
     */
    public function update(Request $request, $id)
    {
        $pertanyaan = Pertanyaan::findOrFail($id);
        $kuesioner = Kuesioner::findOrFail($pertanyaan->kuesioner_id);

        $request->validate([
            'teks_pertanyaan'  => 'required|string|max:1000',
            'tipe_pertanyaan'  => 'required|in:likert,teks,teks_singkat,pilihan_ganda,checkbox,dropdown,rating,judul_bagian',
            'skala_max'        => 'nullable|integer|min:2|max:10',
            'pilihan'          => 'nullable|array|min:1',
            'pilihan.*.teks'   => 'nullable|string|max:500',
            'pilihan.*.bobot'  => 'nullable|numeric|min:0|max:999',
        ]);

        $tipe = $request->input('tipe_pertanyaan');
        $tipeSkala = ['likert', 'rating'];
        $tipeHasPilihan = ['pilihan_ganda', 'checkbox', 'dropdown'];

        $skalaMax = in_array($tipe, $tipeSkala) ? (int)($request->input('skala_max') ?? 5) : 5;

        $pertanyaan->update([
            'teks_pertanyaan' => trim($request->input('teks_pertanyaan')),
            'tipe_pertanyaan' => $tipe,
            'skala_max'       => $skalaMax,
        ]);

        // Hapus semua pilihan lama
        $pertanyaan->pilihan()->delete();

        // Buat pilihan baru jika ada
        if (in_array($tipe, $tipeHasPilihan) && !empty($request->input('pilihan'))) {
            $pUrutan = 1;
            foreach ($request->input('pilihan') as $pItem) {
                $teksPilihan = trim($pItem['teks'] ?? '');
                if (empty($teksPilihan)) continue;
                \App\Models\PilihanPertanyaan::create([
                    'pertanyaan_id' => $pertanyaan->id,
                    'teks_pilihan'  => $teksPilihan,
                    'bobot'         => (float)($pItem['bobot'] ?? 0),
                    'urutan'        => $pUrutan++,
                ]);
            }
        } elseif (in_array($tipe, ['teks', 'teks_singkat'])) {
            \App\Models\PilihanPertanyaan::create([
                'pertanyaan_id' => $pertanyaan->id,
                'teks_pilihan'  => '_default_',
                'bobot'         => 0, // Edit form doesnt ask for default bobot, default to 0 for text
                'urutan'        => 1,
            ]);
        }

        return redirect()->route('pertanyaan.index', $pertanyaan->kuesioner_id)
            ->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    /**
     * Menghapus pertanyaan.
     */
    public function destroy($id)
    {
        $pertanyaan = Pertanyaan::findOrFail($id);
        $pertanyaan->delete();

        return redirect()->back()->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
