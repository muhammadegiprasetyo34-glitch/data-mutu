@extends('layouts.admin')

@section('title', 'Menu Analisis | SIDAMU')
@section('page_title', 'Algoritma Analisis Data Mutu')

@section('content')
<div class="mb-6">
    <p class="text-gray-600">Pilih metode algoritma di bawah ini untuk melihat hasil analisis data kuesioner secara grafis.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Card Skala Likert -->
    <a href="{{ route('analisis.likert-ta') }}" class="block group">
        <div class=" glass-panel  rounded-2xl  -sm border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 h-full flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-3xl mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Likert Bimbingan TA</h3>
            <p class="text-sm text-gray-500 mb-4 flex-grow">Analisis tingkat kepuasan layanan Bimbingan Tugas Akhir (TA) & Wisuda.</p>
            <span class="text-blue-600 font-semibold text-sm">Lihat Grafik <i class="fa-solid fa-arrow-right ml-1"></i></span>
        </div>
    </a>

    <!-- Card Skala Likert Umum -->
    <a href="{{ route('analisis.likert-umum') }}" class="block group">
        <div class=" glass-panel  rounded-2xl  -sm border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 h-full flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center text-3xl mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                <i class="fa-solid fa-chart-simple"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Evaluasi Umum</h3>
            <p class="text-sm text-gray-500 mb-4 flex-grow">Analisis data kuesioner umum/bebas skala likert dengan kalkulasi detail per pertanyaan.</p>
            <span class="text-indigo-600 font-semibold text-sm">Lihat Hasil <i class="fa-solid fa-arrow-right ml-1"></i></span>
        </div>
    </a>

    <!-- Card CSI -->
    <a href="{{ route('analisis.csi-pmb') }}" class="block group">
        <div class=" glass-panel  rounded-2xl  -sm border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 h-full flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-green-50 text-green-600 rounded-full flex items-center justify-center text-3xl mb-4 group-hover:bg-green-600 group-hover:text-white transition-colors">
                <i class="fa-solid fa-chart-pie"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Customer Satisfaction Index (CSI)</h3>
            <p class="text-sm text-gray-500 mb-4 flex-grow">Analisis indeks kepuasan menyeluruh untuk layanan PMB & PKKMB.</p>
            <span class="text-green-600 font-semibold text-sm">Lihat Grafik <i class="fa-solid fa-arrow-right ml-1"></i></span>
        </div>
    </a>

    <!-- Card SAW -->
    <a href="{{ route('analisis.saw-karyawan') }}" class="block group">
        <div class=" glass-panel  rounded-2xl  -sm border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 h-full flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-yellow-50 text-yellow-600 rounded-full flex items-center justify-center text-3xl mb-4 group-hover:bg-yellow-600 group-hover:text-white transition-colors">
                <i class="fa-solid fa-chart-column"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Simple Additive Weighting (SAW)</h3>
            <p class="text-sm text-gray-500 mb-4 flex-grow">Sistem Pendukung Keputusan untuk perankingan kinerja Karyawan / Dosen terbaik.</p>
            <span class="text-yellow-600 font-semibold text-sm">Lihat Grafik <i class="fa-solid fa-arrow-right ml-1"></i></span>
        </div>
    </a>
</div>
@endsection
