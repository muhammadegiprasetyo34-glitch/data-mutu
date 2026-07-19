@extends('layouts.admin')
@section('title', 'Import Data Tendik | SIDAMU')
@section('page_title', 'Import Data Tenaga Kependidikan')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('responden.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-emerald-600 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Responden
        </a>
    </div>
    <div class="glass-panel rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-200 dark:border-slate-700 bg-emerald-50/50 dark:bg-emerald-900/20">
            <h3 class="text-lg font-extrabold text-slate-800 dark:text-white flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900 text-emerald-600 dark:text-emerald-300 flex items-center justify-center">
                    <i class="fa-solid fa-id-badge text-lg"></i>
                </div>
                Import Data Tenaga Kependidikan dari CSV
            </h3>
            <p class="text-sm text-slate-500 mt-1 ml-13">Unggah file CSV untuk menambahkan data tenaga kependidikan secara massal.</p>
        </div>

        <div class="p-6 border-b border-slate-100 dark:border-slate-700 bg-emerald-50/20">
            <p class="text-sm font-bold text-emerald-700 dark:text-emerald-300 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-circle-info"></i> Format Kolom CSV
            </p>
            <div class="overflow-x-auto rounded-xl border border-emerald-200 dark:border-emerald-700">
                <table class="w-full text-sm">
                    <thead class="bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Kolom</th>
                            <th class="px-4 py-2.5 text-left">Isi</th>
                            <th class="px-4 py-2.5 text-left">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-emerald-100 dark:divide-emerald-800 bg-white dark:bg-slate-900">
                        <tr><td class="px-4 py-2 font-mono font-bold text-emerald-500">A</td><td class="px-4 py-2 font-semibold">NIK Pegawai</td><td class="px-4 py-2 text-slate-500">Dipakai sebagai username login</td></tr>
                        <tr><td class="px-4 py-2 font-mono font-bold text-emerald-500">B</td><td class="px-4 py-2 font-semibold">Nama Lengkap</td><td class="px-4 py-2 text-slate-500">Nama lengkap tenaga kependidikan</td></tr>
                        <tr><td class="px-4 py-2 font-mono font-bold text-emerald-500">C</td><td class="px-4 py-2 font-semibold">Unit Kerja</td><td class="px-4 py-2 text-slate-500">Divisi / unit kerja</td></tr>
                        <tr><td class="px-4 py-2 font-mono font-bold text-emerald-500">D</td><td class="px-4 py-2 font-semibold">Email</td><td class="px-4 py-2 text-slate-500">Alamat email</td></tr>
                        <tr><td class="px-4 py-2 font-mono font-bold text-emerald-500">E</td><td class="px-4 py-2 font-semibold">Nama Karyawan</td><td class="px-4 py-2 text-slate-500">Opsional – jika kosong, diisi Nama Lengkap</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-3 space-y-1">
                <p class="text-xs text-slate-500"><i class="fa-solid fa-key text-emerald-400 mr-1"></i> Password default: <strong class="font-mono">password123</strong></p>
                <p class="text-xs text-slate-500"><i class="fa-solid fa-circle-info text-emerald-400 mr-1"></i> Baris pertama (header) dilewati otomatis.</p>
                <p class="text-xs text-slate-500"><i class="fa-solid fa-clipboard-list text-emerald-400 mr-1"></i> Semua tendik akan mendapatkan kuesioner Kinerja Karyawan secara otomatis.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mx-6 mt-6 p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-800 flex items-start gap-2">
                <i class="fa-solid fa-circle-check mt-0.5"></i><span>{{ session('success') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div class="mx-6 mt-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-800">
                <p class="font-bold mb-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>Kesalahan:</p>
                <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('responden.import') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            <input type="hidden" name="kelompok" value="tendik">

            <div class="p-4 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-700 rounded-xl flex items-start gap-3">
                <i class="fa-solid fa-circle-check text-emerald-500 text-lg mt-0.5 shrink-0"></i>
                <div>
                    <p class="text-sm font-bold text-emerald-800 dark:text-emerald-300">Jenis Responden: Tenaga Kependidikan</p>
                    <p class="text-xs text-emerald-600 dark:text-emerald-400 mt-0.5">Semua data yang diimport akan dikategorikan sebagai tenaga kependidikan dan dapat mengisi kuesioner Kinerja Karyawan.</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">File CSV / TXT <span class="text-red-500">*</span></label>
                <div class="border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-2xl p-8 text-center hover:border-emerald-400 hover:bg-emerald-50/30 transition-all" id="dropzone-tendik" onclick="document.getElementById('file_tendik').click()">
                    <div id="dz-empty">
                        <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                            <i class="fa-solid fa-file-csv text-2xl text-emerald-500"></i>
                        </div>
                        <p class="font-semibold text-slate-700 dark:text-slate-200 text-sm">Klik untuk memilih file CSV</p>
                        <p class="text-xs text-slate-400 mt-1">atau seret & lepas file ke sini</p>
                    </div>
                    <div id="dz-filled" class="hidden">
                        <i class="fa-solid fa-circle-check text-3xl text-green-500 mb-2 block"></i>
                        <p id="dz-name" class="font-semibold text-slate-700 dark:text-slate-200 text-sm"></p>
                        <p class="text-xs text-slate-400 mt-1">Klik untuk ganti file</p>
                    </div>
                    <input type="file" id="file_tendik" name="file_csv" required accept=".csv,.txt" class="hidden">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-700">
                <a href="{{ route('responden.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors shadow-lg shadow-emerald-500/30 flex items-center gap-2">
                    <i class="fa-solid fa-upload"></i> Mulai Import Tendik
                </button>
            </div>
        </form>
    </div>
</div>
<script>
const inp = document.getElementById('file_tendik');
inp.addEventListener('change', function() {
    if (this.files[0]) {
        document.getElementById('dz-name').textContent = this.files[0].name;
        document.getElementById('dz-empty').classList.add('hidden');
        document.getElementById('dz-filled').classList.remove('hidden');
    }
});
</script>
@endsection
