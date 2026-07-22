@extends('layouts.admin')

@section('title', 'Tambah Responden | SIDAMU')
@section('page_title', 'Tambah Responden Baru')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('responden.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-blue-600 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="glass-panel dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50">
            <h3 class="text-lg font-extrabold text-slate-800 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                Form Data Responden
            </h3>
            <p class="text-sm text-slate-500 mt-1">Pilih kelompok responden terlebih dahulu, lalu isi form yang sesuai.</p>
        </div>

        {{-- ===== TAB SELECTOR ===== --}}
        <div class="px-6 pt-5">
            <div class="flex gap-2 p-1 bg-slate-100 dark:bg-slate-900 rounded-xl w-fit">
                <button type="button" id="btn-tab-mahasiswa"
                    onclick="switchTab('mahasiswa')"
                    class="tab-btn px-5 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 bg-white text-blue-700 shadow-sm">
                    <i class="fa-solid fa-user-graduate"></i> Mahasiswa
                </button>
                <button type="button" id="btn-tab-tendik"
                    onclick="switchTab('tendik')"
                    class="tab-btn px-5 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 text-slate-500 hover:text-slate-700">
                    <i class="fa-solid fa-id-badge"></i> Tenaga Kependidikan
                </button>
            </div>
        </div>

        {{-- ===== FORM MAHASISWA ===== --}}
        <div id="tab-mahasiswa" class="tab-content">
            <form action="{{ route('responden.store') }}" method="POST" class="p-6 md:p-8">
                @csrf
                <input type="hidden" name="kelompok" value="mahasiswa">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                    {{-- NIM --}}
                    <div class="col-span-1">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            NIM <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nim" value="{{ old('nim') }}" required maxlength="20"
                               class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-slate-700 dark:text-slate-200"
                               placeholder="Contoh: 12345678">
                        @error('nim') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-span-1">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-slate-700 dark:text-slate-200"
                               placeholder="email@contoh.com">
                        @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Nama Lengkap --}}
                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                               class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-slate-700 dark:text-slate-200"
                               placeholder="Nama Lengkap Mahasiswa">
                        @error('nama_lengkap') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Program Studi --}}
                    <div class="col-span-1">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            Program Studi <span class="text-red-500">*</span>
                        </label>
                        <div id="program-studi-select-container" class="relative">
                            <select name="program_studi" id="program_studi_select" required onchange="checkCustomOption(this, 'program-studi')"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none appearance-none transition-all text-slate-700 dark:text-slate-200 cursor-pointer">
                                <option value="">-- Pilih Program Studi --</option>
                                @foreach($programStudiOptions as $prodi)
                                    <option value="{{ $prodi }}" {{ old('program_studi') === $prodi ? 'selected' : '' }}>{{ $prodi }}</option>
                                @endforeach
                                <option value="custom" class="font-bold text-blue-600">➕ Tambah Program Studi Baru...</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>

                        <div id="program-studi-input-container" class="hidden relative mt-2">
                            <input type="text" id="program_studi_input" name="program_studi_custom" placeholder="Ketik Program Studi baru..."
                                   class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-slate-700 dark:text-slate-200">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2">
                                <button type="button" onclick="cancelCustomOption('program-studi')" class="p-1.5 text-slate-400 hover:text-red-500 rounded-lg transition-colors" title="Batal">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                        </div>
                        @error('program_studi') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Jenis Responden --}}
                    <div class="col-span-1">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            Jenis Responden <span class="text-red-500">*</span>
                        </label>
                        <div id="jenis-responden-select-container" class="relative">
                            <select name="jenis_responden" id="jenis_responden_select" required onchange="checkCustomOption(this, 'jenis-responden')"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none appearance-none transition-all text-slate-700 dark:text-slate-200 cursor-pointer">
                                <option value="">-- Pilih Jenis Responden --</option>
                                @foreach($jenisMahasiswaOptions as $value => $label)
                                    <option value="{{ $value }}" {{ old('jenis_responden') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                                <option value="custom" class="font-bold text-blue-600">➕ Tambah Jenis Responden Baru...</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>

                        <div id="jenis-responden-input-container" class="hidden relative mt-2">
                            <input type="text" id="jenis_responden_input" name="jenis_responden_custom" placeholder="Ketik Jenis Responden baru..."
                                   class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-slate-700 dark:text-slate-200">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2">
                                <button type="button" onclick="cancelCustomOption('jenis-responden')" class="p-1.5 text-slate-400 hover:text-red-500 rounded-lg transition-colors" title="Batal">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                        </div>
                        <p class="text-xs text-slate-500 mt-1.5">
                            <i class="fa-solid fa-circle-info mr-1"></i>
                            Tugas Akhir mendapat kuesioner TA, PMB & PKKMB mendapat kuesioner PMB.
                        </p>
                        @error('jenis_responden') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-700">
                    <a href="{{ route('responden.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-colors shadow-lg shadow-blue-500/30 flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Mahasiswa
                    </button>
                </div>
            </form>
        </div>

        {{-- ===== FORM TENAGA KEPENDIDIKAN ===== --}}
        <div id="tab-tendik" class="tab-content hidden">
            <form action="{{ route('responden.store') }}" method="POST" class="p-6 md:p-8">
                @csrf
                <input type="hidden" name="kelompok" value="tendik">

                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm flex items-start gap-2">
                    <i class="fa-solid fa-circle-info mt-0.5 text-green-600 flex-shrink-0"></i>
                    <span>
                        Data tenaga kependidikan akan mendapat akses ke <strong>Kuesioner Evaluasi Kinerja Tenaga Kependidikan</strong>.
                        Akun login menggunakan <strong>NIK Pegawai</strong> sebagai username.
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                    {{-- NIK Pegawai --}}
                    <div class="col-span-1">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            NIK Pegawai <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nik_pegawai" value="{{ old('nik_pegawai') }}" required maxlength="30"
                               class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-green-100 focus:border-green-500 outline-none transition-all text-slate-700 dark:text-slate-200"
                               placeholder="Contoh: 1234567890">
                        <p class="text-xs text-slate-500 mt-1">Digunakan sebagai username untuk login.</p>
                        @error('nik_pegawai') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-span-1">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-green-100 focus:border-green-500 outline-none transition-all text-slate-700 dark:text-slate-200"
                               placeholder="email@institusi.ac.id">
                        @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Nama Lengkap --}}
                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                               class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-green-100 focus:border-green-500 outline-none transition-all text-slate-700 dark:text-slate-200"
                               placeholder="Nama Lengkap Karyawan">
                        @error('nama_lengkap') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Unit Kerja --}}
                    <div class="col-span-1">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            Unit Kerja <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="unit_kerja" value="{{ old('unit_kerja') }}" required maxlength="150"
                               class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-green-100 focus:border-green-500 outline-none transition-all text-slate-700 dark:text-slate-200"
                               placeholder="Contoh: BAAK, Keuangan, IT">
                        @error('unit_kerja') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Nama Karyawan (diisi Admin) --}}
                    <div class="col-span-1">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            Nama Karyawan <span class="text-red-500">*</span>
                            <span class="ml-1 text-xs font-normal text-slate-400">(diisi oleh admin)</span>
                        </label>
                        <input type="text" name="nama_karyawan" value="{{ old('nama_karyawan') }}" required maxlength="255"
                               class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-green-100 focus:border-green-500 outline-none transition-all text-slate-700 dark:text-slate-200"
                               placeholder="Nama yang terdaftar di sistem kepegawaian">
                        @error('nama_karyawan') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-700">
                    <a href="{{ route('responden.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-xl transition-colors shadow-lg shadow-green-500/30 flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Tendik
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function switchTab(tab) {
    // Sembunyikan semua tab content
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    // Reset semua tombol tab
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('bg-white', 'text-blue-700', 'text-green-700', 'shadow-sm');
        btn.classList.add('text-slate-500', 'hover:text-slate-700');
    });

    // Tampilkan tab yang dipilih
    document.getElementById('tab-' + tab).classList.remove('hidden');

    const activeBtn = document.getElementById('btn-tab-' + tab);
    activeBtn.classList.remove('text-slate-500', 'hover:text-slate-700');
    activeBtn.classList.add('bg-white', 'shadow-sm');

    if (tab === 'mahasiswa') {
        activeBtn.classList.add('text-blue-700');
    } else {
        activeBtn.classList.add('text-green-700');
    }
}

function checkCustomOption(select, type) {
    if (select.value === 'custom') {
        document.getElementById(type + '-select-container').classList.add('hidden');
        select.removeAttribute('required');
        
        const inputContainer = document.getElementById(type + '-input-container');
        inputContainer.classList.remove('hidden');
        
        const input = document.getElementById(type.replace('-', '_') + '_input');
        input.setAttribute('required', 'required');
        input.focus();
    }
}

function cancelCustomOption(type) {
    const inputContainer = document.getElementById(type + '-input-container');
    inputContainer.classList.add('hidden');
    
    const input = document.getElementById(type.replace('-', '_') + '_input');
    input.removeAttribute('required');
    input.value = '';
    
    const selectContainer = document.getElementById(type + '-select-container');
    selectContainer.classList.remove('hidden');
    
    const select = document.getElementById(type.replace('-', '_') + '_select');
    select.setAttribute('required', 'required');
    select.value = '';
}

// Auto-switch tab jika ada error dari server (berdasarkan field yang error)
document.addEventListener('DOMContentLoaded', function () {
    @if($errors->has('nik_pegawai') || $errors->has('unit_kerja') || $errors->has('nama_karyawan'))
        switchTab('tendik');
    @endif
});
</script>
@endsection
