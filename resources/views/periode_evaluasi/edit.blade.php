@extends('layouts.admin')

@section('title', 'Edit Periode Evaluasi | SIDAMU')
@section('page_title', 'Edit Periode Evaluasi')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="mb-6">
        <a href="{{ route('periode-evaluasi.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <div class=" glass-panel  dark:bg-slate-800 rounded-2xl  -sm border border-slate-200 dark:border-slate-700 overflow-hidden fade-in-up">
        <div class="p-6 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-extrabold text-slate-800 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300 flex items-center justify-center">
                    <i class="fa-regular fa-pen-to-square"></i>
                </div>
                Form Ubah Data Periode
            </h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 ml-10">Perbarui informasi periode evaluasi akademik yang dipilih.</p>
        </div>

        <form action="{{ route('periode-evaluasi.update', $periode->id) }}" method="POST" class="p-6 md:p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                {{-- Semester (dropdown: Ganjil / Genap / Pendek) --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Semester <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-solid fa-tag text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <select name="semester" required
                               class="w-full pl-11 pr-10 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 focus:border-blue-500 dark:focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none appearance-none cursor-pointer">
                            <option value="">-- Pilih Semester --</option>
                            @foreach($namaPeriodeOptions as $opt)
                                <option value="{{ $opt }}" {{ old('semester', $periode->semester) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                {{-- Tahun Akademik (Poin #3: dropdown, dengan opsi tambah manual) --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Tahun Akademik <span class="text-red-500">*</span></label>
                    
                    {{-- Container Select --}}
                    <div id="tahun-akademik-select-container" class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-solid fa-graduation-cap text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <select name="tahun_akademik" id="tahun_akademik_select" required onchange="checkTahunAkademik(this)"
                               class="w-full pl-11 pr-10 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 focus:border-blue-500 dark:focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none appearance-none cursor-pointer">
                            <option value="">-- Pilih Tahun Akademik --</option>
                            @foreach($tahunAkademikOptions as $tahun)
                                <option value="{{ $tahun }}" {{ old('tahun_akademik', $periode->tahun_akademik) == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                            @endforeach
                            <option value="custom" class="font-bold text-blue-600">➕ Tambah Tahun Akademik Baru...</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                        </div>
                    </div>

                    {{-- Container Input Custom --}}
                    <div id="tahun-akademik-input-container" class="hidden relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-solid fa-graduation-cap text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <input type="text" id="tahun_akademik_input" name="tahun_akademik_custom" placeholder="Contoh: 2035/2036"
                               class="w-full pl-11 pr-10 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 focus:border-blue-500 dark:focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-2">
                            <button type="button" onclick="cancelCustomTahun()" class="p-1.5 text-slate-400 hover:text-red-500 rounded-lg transition-colors" title="Batal">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Tanggal Mulai --}}
                <div class="col-span-1">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Tanggal Mulai <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-regular fa-calendar-days text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', \Carbon\Carbon::parse($periode->tanggal_mulai)->format('Y-m-d')) }}" required 
                               class="w-full pl-11 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 focus:border-blue-500 dark:focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none">
                    </div>
                </div>

                {{-- Tanggal Selesai --}}
                <div class="col-span-1">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Tanggal Selesai <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-regular fa-calendar-check text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', \Carbon\Carbon::parse($periode->tanggal_selesai)->format('Y-m-d')) }}" required 
                               class="w-full pl-11 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 focus:border-blue-500 dark:focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none">
                    </div>
                </div>

                {{-- Status Aktif --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Status Penilaian</label>
                    <div class="flex flex-wrap items-center gap-4 sm:gap-6 mt-3">
                        <label class="flex items-center gap-3 cursor-pointer group bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 px-4 py-2.5 rounded-xl hover:border-blue-400 dark:hover:border-blue-500 transition-all">
                            <input type="radio" name="status_aktif" value="aktif" {{ old('status_aktif', $periode->status_aktif) == 'aktif' ? 'checked' : '' }}
                                   class="w-5 h-5 text-blue-600 bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-600 focus:ring-blue-500 dark:focus:ring-blue-600 focus:ring-2">
                            <span class="text-sm text-slate-700 dark:text-slate-200 font-medium group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">Aktif (Sedang Berjalan)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 px-4 py-2.5 rounded-xl hover:border-red-400 dark:hover:border-red-500 transition-all">
                            <input type="radio" name="status_aktif" value="tidak_aktif" {{ old('status_aktif', $periode->status_aktif) == 'tidak_aktif' ? 'checked' : '' }}
                                   class="w-5 h-5 text-red-600 bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-600 focus:ring-red-500 dark:focus:ring-red-600 focus:ring-2">
                            <span class="text-sm text-slate-700 dark:text-slate-200 font-medium group-hover:text-red-500 dark:group-hover:text-red-400 transition-colors">Tidak Aktif</span>
                        </label>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-2"><i class="fa-solid fa-circle-info mr-1"></i>Hanya periode yang aktif yang akan ditampilkan di panel responden saat pengisian kuesioner.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-700">
                <a href="{{ route('periode-evaluasi.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-colors shadow-lg shadow-blue-500/30 flex items-center gap-2">
@extends('layouts.admin')

@section('title', 'Edit Periode Evaluasi | SIDAMU')
@section('page_title', 'Edit Periode Evaluasi')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="mb-6">
        <a href="{{ route('periode-evaluasi.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <div class=" glass-panel  dark:bg-slate-800 rounded-2xl  -sm border border-slate-200 dark:border-slate-700 overflow-hidden fade-in-up">
        <div class="p-6 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-lg font-extrabold text-slate-800 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300 flex items-center justify-center">
                    <i class="fa-regular fa-pen-to-square"></i>
                </div>
                Form Ubah Data Periode
            </h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 ml-10">Perbarui informasi periode evaluasi akademik yang dipilih.</p>
        </div>

        <form action="{{ route('periode-evaluasi.update', $periode->id) }}" method="POST" class="p-6 md:p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                {{-- Semester (dropdown: Ganjil / Genap / Pendek) --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Semester <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-solid fa-tag text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <select name="semester" required
                               class="w-full pl-11 pr-10 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 focus:border-blue-500 dark:focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none appearance-none cursor-pointer">
                            <option value="">-- Pilih Semester --</option>
                            @foreach($namaPeriodeOptions as $opt)
                                <option value="{{ $opt }}" {{ old('semester', $periode->semester) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                        </div>
                    </div>
                </div>

                {{-- Tahun Akademik (Poin #3: dropdown, dengan opsi tambah manual) --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Tahun Akademik <span class="text-red-500">*</span></label>
                    
                    {{-- Container Select --}}
                    <div id="tahun-akademik-select-container" class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-solid fa-graduation-cap text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <select name="tahun_akademik" id="tahun_akademik_select" required onchange="checkTahunAkademik(this)"
                               class="w-full pl-11 pr-10 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 focus:border-blue-500 dark:focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none appearance-none cursor-pointer">
                            <option value="">-- Pilih Tahun Akademik --</option>
                            @foreach($tahunAkademikOptions as $tahun)
                                <option value="{{ $tahun }}" {{ old('tahun_akademik', $periode->tahun_akademik) == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                            @endforeach
                            <option value="custom" class="font-bold text-blue-600">➕ Tambah Tahun Akademik Baru...</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                        </div>
                    </div>

                    {{-- Container Input Custom --}}
                    <div id="tahun-akademik-input-container" class="hidden relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-solid fa-graduation-cap text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <input type="text" id="tahun_akademik_input" name="tahun_akademik_custom" placeholder="Contoh: 2035/2036"
                               class="w-full pl-11 pr-10 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 focus:border-blue-500 dark:focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-2">
                            <button type="button" onclick="cancelCustomTahun()" class="p-1.5 text-slate-400 hover:text-red-500 rounded-lg transition-colors" title="Batal">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Tanggal Mulai --}}
                <div class="col-span-1">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Tanggal Mulai <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-regular fa-calendar-days text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', \Carbon\Carbon::parse($periode->tanggal_mulai)->format('Y-m-d')) }}" required 
                               class="w-full pl-11 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 focus:border-blue-500 dark:focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none">
                    </div>
                </div>

                {{-- Tanggal Selesai --}}
                <div class="col-span-1">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Tanggal Selesai <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fa-regular fa-calendar-check text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', \Carbon\Carbon::parse($periode->tanggal_selesai)->format('Y-m-d')) }}" required 
                               class="w-full pl-11 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-100 dark:focus:ring-blue-900 focus:border-blue-500 dark:focus:border-blue-500 transition-all text-slate-700 dark:text-slate-200 outline-none">
                    </div>
                </div>

                {{-- Status Aktif --}}
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">Status Penilaian</label>
                    <div class="flex flex-wrap items-center gap-4 sm:gap-6 mt-3">
                        <label class="flex items-center gap-3 cursor-pointer group bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 px-4 py-2.5 rounded-xl hover:border-blue-400 dark:hover:border-blue-500 transition-all">
                            <input type="radio" name="status_aktif" value="aktif" {{ old('status_aktif', $periode->status_aktif) == 'aktif' ? 'checked' : '' }}
                                   class="w-5 h-5 text-blue-600 bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-600 focus:ring-blue-500 dark:focus:ring-blue-600 focus:ring-2">
                            <span class="text-sm text-slate-700 dark:text-slate-200 font-medium group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">Aktif (Sedang Berjalan)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 px-4 py-2.5 rounded-xl hover:border-red-400 dark:hover:border-red-500 transition-all">
                            <input type="radio" name="status_aktif" value="tidak_aktif" {{ old('status_aktif', $periode->status_aktif) == 'tidak_aktif' ? 'checked' : '' }}
                                   class="w-5 h-5 text-red-600 bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-600 focus:ring-red-500 dark:focus:ring-red-600 focus:ring-2">
                            <span class="text-sm text-slate-700 dark:text-slate-200 font-medium group-hover:text-red-500 dark:group-hover:text-red-400 transition-colors">Tidak Aktif</span>
                        </label>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-2"><i class="fa-solid fa-circle-info mr-1"></i>Hanya periode yang aktif yang akan ditampilkan di panel responden saat pengisian kuesioner.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-700">
                <a href="{{ route('periode-evaluasi.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-colors shadow-lg shadow-blue-500/30 flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square"></i> Update Data
                </button>
            </div>
        </form>
    </div>
</div>
<script>
    flatpickr(".datepicker", {
        dateFormat: "Y-m-d",
        allowInput: true
    });

    function checkTahunAkademik(select) {
        if (select.value === 'custom') {
            document.getElementById('tahun-akademik-select-container').classList.add('hidden');
            select.removeAttribute('required');
            
            const inputContainer = document.getElementById('tahun-akademik-input-container');
            inputContainer.classList.remove('hidden');
            
            const input = document.getElementById('tahun_akademik_input');
            input.setAttribute('required', 'required');
            input.focus();
        }
    }

    function cancelCustomTahun() {
        const inputContainer = document.getElementById('tahun-akademik-input-container');
        inputContainer.classList.add('hidden');
        
        const input = document.getElementById('tahun_akademik_input');
        input.removeAttribute('required');
        input.value = '';
        
        const selectContainer = document.getElementById('tahun-akademik-select-container');
        selectContainer.classList.remove('hidden');
        
        const select = document.getElementById('tahun_akademik_select');
        select.setAttribute('required', 'required');
        select.value = '';
    }
</script>
@endsection
