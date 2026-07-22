@extends('layouts.admin')

@section('title', 'Edit Responden | SIDAMU')
@section('page_title', 'Edit Data Responden')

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
                <div class="w-8 h-8 rounded-lg {{ $responden->jenis_responden === 'tenaga_kependidikan' ? 'bg-emerald-100 text-emerald-600' : 'bg-blue-100 text-blue-600' }} flex items-center justify-center">
                    <i class="fa-solid {{ $responden->jenis_responden === 'tenaga_kependidikan' ? 'fa-id-badge' : 'fa-user-graduate' }}"></i>
                </div>
                Edit Data {{ $responden->jenis_responden === 'tenaga_kependidikan' ? 'Tenaga Kependidikan' : 'Mahasiswa' }}
            </h3>
            <p class="text-sm text-slate-500 mt-1">
                @if($responden->jenis_responden === 'tenaga_kependidikan')
                    <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                        <i class="fa-solid fa-id-badge"></i> Tenaga Kependidikan
                    </span>
                @elseif($responden->jenis_responden === 'mahasiswa_ta')
                    <span class="inline-flex items-center gap-1 bg-purple-100 text-purple-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                        <i class="fa-solid fa-graduation-cap"></i> Mahasiswa Tugas Akhir
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 bg-cyan-100 text-cyan-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                        <i class="fa-solid fa-user-graduate"></i> Mahasiswa PMB & PKKMB
                    </span>
                @endif
            </p>
        </div>

        <form action="{{ route('responden.update', $responden->id) }}" method="POST" class="p-6 md:p-8">
            @csrf @method('PUT')

            @if($responden->jenis_responden === 'tenaga_kependidikan')
            {{-- ===== FORM TENDIK ===== --}}
            <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 text-sm flex items-start gap-2">
                <i class="fa-solid fa-circle-info mt-0.5 text-emerald-600 flex-shrink-0"></i>
                <span>Responden ini mendapat akses ke <strong>Kuesioner Kinerja Tenaga Kependidikan</strong>.</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">NIK Pegawai <span class="text-red-500">*</span></label>
                    <input type="text" name="nik_pegawai" value="{{ old('nik_pegawai', $responden->nik_pegawai) }}" required maxlength="30"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all text-slate-700">
                    @error('nik_pegawai') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $responden->email) }}" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all text-slate-700">
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $responden->nama_lengkap) }}" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all text-slate-700">
                    @error('nama_lengkap') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Unit Kerja <span class="text-red-500">*</span></label>
                    <input type="text" name="unit_kerja" value="{{ old('unit_kerja', $responden->unit_kerja) }}" required maxlength="150"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all text-slate-700">
                    @error('unit_kerja') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nama Karyawan <span class="text-red-500">*</span>
                        <span class="text-xs font-normal text-slate-400">(diisi admin)</span>
                    </label>
                    <input type="text" name="nama_karyawan" value="{{ old('nama_karyawan', $responden->nama_karyawan) }}" required maxlength="255"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all text-slate-700">
                    @error('nama_karyawan') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Status Validasi</label>
                    <div class="relative">
                        <select name="status_validasi" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none appearance-none transition-all text-slate-700 cursor-pointer">
                            <option value="valid"   {{ old('status_validasi', $responden->status_validasi) === 'valid'   ? 'selected' : '' }}>Valid</option>
                            <option value="pending" {{ old('status_validasi', $responden->status_validasi) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="tidak"   {{ old('status_validasi', $responden->status_validasi) === 'tidak'   ? 'selected' : '' }}>Tidak Valid</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400"><i class="fa-solid fa-chevron-down text-xs"></i></div>
                    </div>
                </div>
            </div>

            @else
            {{-- ===== FORM MAHASISWA ===== --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">NIM <span class="text-red-500">*</span></label>
                    <input type="text" name="nim" value="{{ old('nim', $responden->nim) }}" required maxlength="20"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-slate-700">
                    @error('nim') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $responden->email) }}" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-slate-700">
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $responden->nama_lengkap) }}" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-slate-700">
                    @error('nama_lengkap') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Program Studi <span class="text-red-500">*</span></label>
                    <div id="program-studi-select-container" class="relative">
                        <select name="program_studi" id="program_studi_select" required onchange="checkCustomOption(this, 'program-studi')" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none appearance-none transition-all text-slate-700 cursor-pointer">
                            <option value="">-- Pilih Program Studi --</option>
                            @foreach($programStudiOptions as $prodi)
                                <option value="{{ $prodi }}" {{ old('program_studi', $responden->program_studi) === $prodi ? 'selected' : '' }}>{{ $prodi }}</option>
                            @endforeach
                            <option value="custom" class="font-bold text-blue-600">➕ Tambah Program Studi Baru...</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400"><i class="fa-solid fa-chevron-down text-xs"></i></div>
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
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Responden <span class="text-red-500">*</span></label>
                    <div id="jenis-responden-select-container" class="relative">
                        <select name="jenis_responden" id="jenis_responden_select" required onchange="checkCustomOption(this, 'jenis-responden')" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none appearance-none transition-all text-slate-700 cursor-pointer">
                            @foreach($jenisMahasiswaOptions as $value => $label)
                                <option value="{{ $value }}" {{ old('jenis_responden', $responden->jenis_responden) === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                            <option value="custom" class="font-bold text-blue-600">➕ Tambah Jenis Responden Baru...</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400"><i class="fa-solid fa-chevron-down text-xs"></i></div>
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
                    @error('jenis_responden') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Status Validasi</label>
                    <div class="relative">
                        <select name="status_validasi" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none appearance-none transition-all text-slate-700 cursor-pointer">
                            <option value="valid"   {{ old('status_validasi', $responden->status_validasi) === 'valid'   ? 'selected' : '' }}>Valid</option>
                            <option value="pending" {{ old('status_validasi', $responden->status_validasi) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="tidak"   {{ old('status_validasi', $responden->status_validasi) === 'tidak'   ? 'selected' : '' }}>Tidak Valid</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400"><i class="fa-solid fa-chevron-down text-xs"></i></div>
                    </div>
                </div>
            </div>
            @endif

            <div class="flex justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('responden.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white {{ $responden->jenis_responden === 'tenaga_kependidikan' ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-500/30' : 'bg-blue-600 hover:bg-blue-700 shadow-blue-500/30' }} rounded-xl transition-colors shadow-lg flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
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
</script>
@endsection
