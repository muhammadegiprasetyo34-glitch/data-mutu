@extends('layouts.admin')

@section('title', 'Edit Kuesioner | SIDAMU')
@section('page_title', 'Edit Kuesioner')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="mb-6">
        <a href="{{ route('kuesioner.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <div class=" glass-panel  dark:bg-slate-800 rounded-2xl  -sm border border-slate-200 dark:border-slate-700 overflow-hidden fade-in-up">
        <div class="p-6 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-extrabold text-slate-800 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300 flex items-center justify-center">
                    <i class="fa-regular fa-pen-to-square"></i>
                </div>
                Ubah Data Kuesioner
            </h3>
        </div>

        <form action="{{ route('kuesioner.update', $kuesioner->id) }}" method="POST" class="p-6 md:p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                {{-- Periode Evaluasi --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Periode Evaluasi <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-regular fa-calendar text-slate-400"></i>
                        </div>
                        <select name="periode_id" required 
                                class="w-full pl-11 pr-10 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none appearance-none cursor-pointer">
                            <option value="">-- Pilih Periode --</option>
                            @foreach($periodeList as $p)
                                <option value="{{ $p->id }}" {{ old('periode_id', $kuesioner->periode_id) == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_periode }} – Semester {{ $p->semester ?? '' }} {{ $p->tahun_akademik }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                {{-- Judul --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Judul Kuesioner <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-solid fa-heading text-slate-400"></i>
                        </div>
                        <input type="text" name="judul_kuesioner" value="{{ old('judul_kuesioner', $kuesioner->judul_kuesioner) }}" required 
                               class="w-full pl-11 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none placeholder-slate-400">
                    </div>
                </div>

                {{-- Kata Pengantar --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Kata Pengantar Kuesioner (Opsional)</label>
                    <div class="relative group">
                        <div class="absolute top-3 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-solid fa-align-left text-slate-400"></i>
                        </div>
                        <textarea name="kata_pengantar" rows="3" class="w-full pl-11 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none placeholder-slate-400" placeholder="Masukkan kata pengantar khusus untuk kuesioner ini jika ada...">{{ old('kata_pengantar', $kuesioner->kata_pengantar) }}</textarea>
                    </div>
                    @if($kuesioner->jenis_evaluasi === 'Kinerja Karyawan')
                    <div class="mt-2 flex items-center gap-2 bg-blue-50/50 p-2.5 rounded-lg border border-blue-100">
                        <input type="checkbox" name="apply_to_all_kinerja" id="apply_to_all_kinerja" value="1" class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                        <label for="apply_to_all_kinerja" class="text-xs text-blue-800 font-medium">Terapkan kata pengantar ini ke seluruh kuesioner Kinerja Tendik pada periode yang sama</label>
                    </div>
                    @endif
                </div>

                {{-- Jenis Evaluasi --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Jenis Evaluasi <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-solid fa-list-check text-slate-400"></i>
                        </div>
                        <select name="jenis_evaluasi" id="jenis_evaluasi_select" required 
                                class="w-full pl-11 pr-10 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none appearance-none cursor-pointer">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenisEvaluasi as $key => $label)
                                <option value="{{ $key }}" {{ old('jenis_evaluasi', $kuesioner->jenis_evaluasi) == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                {{-- Panel Karyawan (Tampil jika jenis Kinerja Karyawan) --}}
                <div id="panel_karyawan" class="col-span-1 md:col-span-2 {{ old('jenis_evaluasi', $kuesioner->jenis_evaluasi) == 'Kinerja Karyawan' ? '' : 'hidden' }}">
                    <div class="bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-700 rounded-xl p-5">
                        <h4 class="text-sm font-extrabold text-emerald-800 dark:text-emerald-300 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-id-badge text-emerald-600 dark:text-emerald-400"></i>
                            Pilih Karyawan yang Dinilai
                        </h4>

                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Pilih Karyawan</label>
                        <div class="relative">
                            <select name="karyawan_id" id="karyawan_id_select"
                                class="w-full px-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 transition-all text-slate-700 dark:text-slate-200 outline-none appearance-none cursor-pointer">
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach($daftarKaryawan as $kar)
                                    <option value="{{ $kar->id }}" {{ old('karyawan_id', $kuesioner->karyawan_id) == $kar->id ? 'selected' : '' }}>
                                        {{ $kar->nama_karyawan ?: $kar->nama_lengkap }}
                                        @if($kar->unit_kerja) ({{ $kar->unit_kerja }}) @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>

                        @if($daftarKaryawan->isEmpty())
                            <div class="mt-3 p-3 bg-amber-50 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-700 rounded-lg text-sm text-amber-800 dark:text-amber-300">
                                <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                                Belum ada data tenaga kependidikan.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Panel Dosen (Tampil jika jenis Tugas Akhir) --}}
                <div id="panel_dosen" class="col-span-1 md:col-span-2 {{ old('jenis_evaluasi', $kuesioner->jenis_evaluasi) == 'Tugas Akhir' ? '' : 'hidden' }}">
                    <div class="bg-purple-50 dark:bg-purple-900/30 border border-purple-200 dark:border-purple-700 rounded-xl p-5">
                        <h4 class="text-sm font-extrabold text-purple-800 dark:text-purple-300 mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-users text-purple-600 dark:text-purple-400"></i>
                            Daftar Dosen Pembimbing
                        </h4>
                        <p class="text-xs text-purple-600 dark:text-purple-400 mb-4">Masukkan nama-nama dosen (pisahkan dengan baris baru / Enter). Nama ini akan muncul sebagai pilihan dropdown pada pertanyaan dosen pembimbing.</p>
                        
                        <div class="relative">
                            <textarea name="daftar_dosen" rows="4" class="w-full px-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-purple-100 focus:border-purple-500 transition-all text-slate-700 dark:text-slate-200 outline-none" placeholder="Contoh:&#10;Sri Restu, M.Kom.&#10;Nency, M.Kom.">{{ old('daftar_dosen', $kuesioner->daftar_dosen) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Poin #6: Metode hitung otomatis --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Metode Perhitungan (Otomatis)</label>
                    <div class="flex items-center gap-3 p-4 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-700 rounded-xl">
                        <i class="fa-solid fa-circle-info text-blue-500 text-lg shrink-0"></i>
                        <div>
                            <p class="text-sm font-semibold text-blue-800 dark:text-blue-300">Metode Hitung: <span id="metode_label" class="font-bold">{{ $kuesioner->metode_hitung }}</span></p>
                            <p class="text-xs text-blue-600 dark:text-blue-400 mt-0.5" id="metode_desc">Ditentukan otomatis berdasarkan jenis evaluasi.</p>
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Status Kuesioner</label>
                    <div class="flex flex-wrap items-center gap-4 sm:gap-6 mt-3">
                        <label class="flex items-center gap-3 cursor-pointer group bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 px-4 py-2.5 rounded-xl hover:border-blue-400 transition-all">
                            <input type="radio" name="status" value="aktif" {{ old('status', $kuesioner->status) == 'aktif' ? 'checked' : '' }}
                                   class="w-5 h-5 text-blue-600 bg-white dark:bg-slate-800 border-slate-300 focus:ring-blue-500">
                            <span class="text-sm text-slate-700 dark:text-slate-200 font-medium">Aktif</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 px-4 py-2.5 rounded-xl hover:border-red-400 transition-all">
                            <input type="radio" name="status" value="tidak_aktif" {{ old('status', $kuesioner->status) == 'tidak_aktif' ? 'checked' : '' }}
                                   class="w-5 h-5 text-red-600 bg-white dark:bg-slate-800 border-slate-300 focus:ring-red-500">
                            <span class="text-sm text-slate-700 dark:text-slate-200 font-medium">Tidak Aktif</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-700">
                <a href="{{ route('kuesioner.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors">Batal</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-colors shadow-lg shadow-blue-500/30 flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square"></i> Update Kuesioner
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const metodeMap = {
    'PMB & PKKMB':      { label: 'CSI (Customer Satisfaction Index)', desc: 'Digunakan untuk mengukur tingkat kepuasan mahasiswa baru PMB & PKKMB.' },
    'Tugas Akhir':      { label: 'Skala Likert', desc: 'Digunakan untuk menilai kualitas bimbingan tugas akhir.' },
    'Kinerja Karyawan': { label: 'Skala Likert', desc: 'Digunakan untuk menilai kinerja tenaga kependidikan.' },
    'Evaluasi Umum':    { label: 'Skala Likert', desc: 'Digunakan untuk evaluasi bebas/umum skala likert.' },
};

document.getElementById('jenis_evaluasi_select').addEventListener('change', function () {
    const info = metodeMap[this.value];
    if (info) {
        document.getElementById('metode_label').textContent = info.label;
        document.getElementById('metode_desc').textContent  = info.desc;
    }

    const panelKaryawan = document.getElementById('panel_karyawan');
    const panelDosen = document.getElementById('panel_dosen');
    const selectKaryawan = document.getElementById('karyawan_id_select');
    
    if (panelKaryawan) {
        if (this.value === 'Kinerja Karyawan') {
            panelKaryawan.classList.remove('hidden');
        } else {
            panelKaryawan.classList.add('hidden');
            if (selectKaryawan) selectKaryawan.value = '';
        }
    }

    if (panelDosen) {
        if (this.value === 'Tugas Akhir') {
            panelDosen.classList.remove('hidden');
        } else {
            panelDosen.classList.add('hidden');
        }
    }
});

document.getElementById('jenis_evaluasi_select').dispatchEvent(new Event('change'));
</script>
@endsection
