<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Responden;
use App\Models\Kuesioner;
use App\Models\HasilEvaluasi;
use App\Models\JawabanKuesioner;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // === Statistik Top ===
        $totalKuesioner    = Kuesioner::count();
        $totalResponden    = Responden::count();
        $periodeAktif      = \App\Models\PeriodeEvaluasi::where('status_aktif', 'aktif')->count();
        $belumDivalidasi   = Responden::where('status_validasi', 'pending')->count();
        
        // === Data Kuesioner Terbaru (Tabel) ===
        $kuesionerTerbaru = Kuesioner::with('periodeEvaluasi')->latest()->take(5)->get();
        
        // === Data Grafik Evaluasi per Kuesioner ===
        // Mengambil 5-7 kuesioner terakhir beserta jumlah jawaban/respondennya
        $chartKuesioner = Kuesioner::withCount('jawabanKuesioner')->latest()->take(6)->get()->reverse();
        $chartLabels = [];
        $chartData = [];
        foreach ($chartKuesioner as $k) {
            $chartLabels[] = strlen($k->judul_kuesioner) > 15 ? substr($k->judul_kuesioner, 0, 15) . '...' : $k->judul_kuesioner;
            $chartData[] = $k->jawaban_kuesioner_count; // Jumlah jawaban yang masuk
        }

        return view('admin.dashboard', compact(
            'totalKuesioner', 'totalResponden', 'periodeAktif', 'belumDivalidasi',
            'kuesionerTerbaru', 'chartLabels', 'chartData'
        ));
    }
}
