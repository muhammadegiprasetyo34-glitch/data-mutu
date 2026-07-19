@extends('layouts.admin')
@section('title', 'Import Data Mahasiswa | SIDAMU')
@section('page_title', 'Import Data Mahasiswa')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('responden.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-blue-600 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Responden
        </a>
    </div>
    <div class="glass-panel rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-200 dark:border-slate-700 bg-indigo-50/50 dark:bg-indigo-900/20">
            <h3 class="text-lg font-extrabold text-slate-800 dark:text-white flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-300 flex items-center justify-center">
                    <i class="fa-solid fa-user-graduate text-lg"></i>
                </div>
                Import Data Mahasiswa dari CSV
            </h3>
            <p class="text-sm text-slate-500 mt-1 ml-13">Unggah file CSV untuk menambahkan data mahasiswa secara massal.</p>
        </div>

        <div class="p-6 border-b border-slate-100 dark:border-slate-700 bg-indigo-50/20">
            <p class="text-sm font-bold text-indigo-700 dark:text-indigo-300 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-circle-info"></i> Format Kolom CSV
            </p>
            <div class="overflow-x-auto rounded-xl border border-indigo-200 dark:border-indigo-700">
                <table class="w-full text-sm">
                    <thead class="bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Kolom</th>
                            <th class="px-4 py-2.5 text-left">Isi</th>
                            <th class="px-4 py-2.5 text-left">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-indigo-100 dark:divide-indigo-800 bg-white dark:bg-slate-900">
                        <tr><td class="px-4 py-2 font-mono font-bold text-indigo-500">A</td><td class="px-4 py-2 font-semibold">NIM</td><td class="px-4 py-2 text-slate-500">Dipakai sebagai username login</td></tr>
                        <tr><td class="px-4 py-2 font-mono font-bold text-indigo-500">B</td><td class="px-4 py-2 font-semibold">Nama Lengkap</td><td class="px-4 py-2 text-slate-500">Nama lengkap mahasiswa</td></tr>
                        <tr><td class="px-4 py-2 font-mono font-bold text-indigo-500">C</td><td class="px-4 py-2 font-semibold">Program Studi</td><td class="px-4 py-2 text-slate-500">Nama program studi</td></tr>
                        <tr><td class="px-4 py-2 font-mono font-bold text-indigo-500">D</td><td class="px-4 py-2 font-semibold">Email</td><td class="px-4 py-2 text-slate-500">Alamat email mahasiswa</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-slate-500 mt-3"><i class="fa-solid fa-key text-indigo-400 mr-1"></i> Password default: <strong class="font-mono">password123</strong> &nbsp;|&nbsp; Baris pertama (header) dilewati otomatis.</p>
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
            <input type="hidden" name="kelompok" value="mahasiswa">

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-3">Jenis Responden <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer hover:border-purple-400 transition-all {{ old('jenis_responden')=='mahasiswa_ta' ? 'border-purple-500 bg-purple-50' : 'border-slate-200 dark:border-slate-700' }}">
                        <input type="radio" name="jenis_responden" value="mahasiswa_ta" required {{ old('jenis_responden')=='mahasiswa_ta' ? 'checked' : '' }} class="w-4 h-4 accent-purple-600">
                        <div>
                            <p class="font-bold text-sm text-slate-800 dark:text-white">Mahasiswa Tugas Akhir</p>
                            <p class="text-xs text-slate-500">Evaluasi bimbingan TA & wisuda</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer hover:border-cyan-400 transition-all {{ old('jenis_responden')=='mahasiswa_pmb_pkkmb' ? 'border-cyan-500 bg-cyan-50' : 'border-slate-200 dark:border-slate-700' }}">
                        <input type="radio" name="jenis_responden" value="mahasiswa_pmb_pkkmb" required {{ old('jenis_responden')=='mahasiswa_pmb_pkkmb' ? 'checked' : '' }} class="w-4 h-4 accent-cyan-600">
                        <div>
                            <p class="font-bold text-sm text-slate-800 dark:text-white">Mahasiswa PMB & PKKMB</p>
                            <p class="text-xs text-slate-500">Evaluasi penerimaan mahasiswa baru</p>
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">File CSV / TXT <span class="text-red-500">*</span></label>
                <div class="border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-2xl p-8 text-center hover:border-indigo-400 hover:bg-indigo-50/30 transition-all" id="dropzone-mhs" onclick="document.getElementById('file_mhs').click()">
                    <div id="dz-empty">
                        <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                            <i class="fa-solid fa-file-csv text-2xl text-indigo-500"></i>
                        </div>
                        <p class="font-semibold text-slate-700 dark:text-slate-200 text-sm">Klik untuk memilih file CSV</p>
                        <p class="text-xs text-slate-400 mt-1">atau seret & lepas file ke sini</p>
                    </div>
                    <div id="dz-filled" class="hidden">
                        <i class="fa-solid fa-circle-check text-3xl text-green-500 mb-2 block"></i>
                        <p id="dz-name" class="font-semibold text-slate-700 dark:text-slate-200 text-sm"></p>
                        <p class="text-xs text-slate-400 mt-1">Klik untuk ganti file</p>
                    </div>
                    <input type="file" id="file_mhs" name="file_csv" required accept=".csv,.txt" class="hidden">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-700">
                <a href="{{ route('responden.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-colors shadow-lg shadow-indigo-500/30 flex items-center gap-2">
                    <i class="fa-solid fa-upload"></i> Mulai Import Mahasiswa
                </button>
            </div>
        </form>
    </div>
</div>
<script>
const inp = document.getElementById('file_mhs');
inp.addEventListener('change', function() {
    if (this.files[0]) {
        document.getElementById('dz-name').textContent = this.files[0].name;
        document.getElementById('dz-empty').classList.add('hidden');
        document.getElementById('dz-filled').classList.remove('hidden');
    }
});
</script>
@endsection
