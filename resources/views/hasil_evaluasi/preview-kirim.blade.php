@extends('layouts.admin')

@section('content')
<div class="px-8 py-8 w-full max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Review & Kirim Laporan</h1>
            <p class="text-sm text-slate-500 mt-1">
                Karyawan: <span class="font-semibold text-slate-700">{{ $karyawan->nama_karyawan ?: $karyawan->nama_lengkap }}</span>
            </p>
        </div>
        <a href="{{ route('hasil-evaluasi.detail-karyawan', $hasilEvaluasi->id) }}" class="inline-flex items-center justify-center gap-2 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-emerald-50 text-emerald-700 p-4 rounded-xl flex items-center gap-3 border border-emerald-100">
        <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0">
            <i class="fa-solid fa-check text-emerald-600"></i>
        </div>
        <p class="text-sm font-medium">{{ session('success') }}</p>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Pengaturan Kontak -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                        <i class="fa-solid fa-address-book"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800">Kontak Karyawan</h3>
                        <p class="text-xs text-slate-500">Update kontak jika belum ada</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <form action="{{ route('hasil-evaluasi.update-kontak', [$hasilEvaluasi->id, $karyawan->id]) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">No. WhatsApp</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fa-brands fa-whatsapp"></i>
                            </span>
                            <input type="text" name="no_whatsapp" value="{{ $karyawan->no_whatsapp }}" 
                                placeholder="Contoh: 081234567890"
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none">
                        </div>
                    </div>
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fa-regular fa-envelope"></i>
                            </span>
                            <input type="email" name="email" value="{{ $karyawan->email }}" 
                                placeholder="Contoh: email@institusi.ac.id"
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none">
                        </div>
                    </div>
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                        <i class="fa-solid fa-save"></i>
                        Simpan Kontak
                    </button>
                </form>
            </div>
        </div>

        <!-- Aksi Kirim -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800">Kirim Laporan</h3>
                        <p class="text-xs text-slate-500">Pilih metode pengiriman</p>
                    </div>
                </div>
            </div>
            
            <div class="p-6 flex-1 flex flex-col">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Preview Pesan:</label>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-sm text-slate-600 mb-5 whitespace-pre-wrap flex-1">{{ $pesanTeks }}</div>
                
                <div class="flex flex-col gap-3 mt-auto">
                    @if($karyawan->no_whatsapp)
                        @php 
                            $waUrl = 'https://wa.me/' . $karyawan->no_whatsapp . '?text=' . urlencode($pesanTeks);
                        @endphp
                        <a href="{{ $waUrl }}" target="_blank"
                           class="w-full inline-flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#1ebd5a] text-white text-sm font-bold px-4 py-3 rounded-xl transition-all shadow-sm">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                            Kirim via WhatsApp
                        </a>
                    @else
                        <button disabled class="w-full inline-flex items-center justify-center gap-2 bg-slate-100 text-slate-400 text-sm font-bold px-4 py-3 rounded-xl cursor-not-allowed">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                            Isi No. WA Terlebih Dahulu
                        </button>
                    @endif

                    @if($karyawan->email)
                        <form action="{{ route('hasil-evaluasi.kirim-email-langsung', [$hasilEvaluasi->id, $karyawan->id]) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold px-4 py-3 rounded-xl transition-all shadow-sm">
                                <i class="fa-regular fa-envelope text-lg"></i>
                                Kirim via Email Sekarang
                            </button>
                        </form>
                    @else
                        <button disabled class="w-full inline-flex items-center justify-center gap-2 bg-slate-100 text-slate-400 text-sm font-bold px-4 py-3 rounded-xl cursor-not-allowed">
                            <i class="fa-regular fa-envelope text-lg"></i>
                            Isi Email Terlebih Dahulu
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
