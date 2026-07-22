@extends('layouts.admin')

@section('title', 'Jenis Evaluasi | SIDAMU')
@section('page_title', 'Master Jenis Evaluasi')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <p class="text-sm text-slate-500 mt-1">
            Kelola jenis-jenis evaluasi yang tersedia di sistem. 
            <span class="block text-xs mt-1 text-amber-600"><i class="fa-solid fa-triangle-exclamation"></i> Jenis evaluasi bawaan sistem tidak dapat dihapus.</span>
        </p>
    </div>
    <button onclick="document.getElementById('modal-tambah').classList.remove('hidden')" class="bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm shadow-emerald-500/30 transition-all flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> Tambah Jenis Evaluasi
    </button>
</div>

@if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 mb-6 rounded-r-xl shadow-sm">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fa-solid fa-check-circle text-emerald-500 mt-0.5"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="bg-rose-50 border-l-4 border-rose-500 p-4 mb-6 rounded-r-xl shadow-sm">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fa-solid fa-circle-xmark text-rose-500 mt-0.5"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-rose-700 font-medium">{{ session('error') }}</p>
            </div>
        </div>
    </div>
@endif

@if($errors->any())
    <div class="bg-rose-50 border-l-4 border-rose-500 p-4 mb-6 rounded-r-xl shadow-sm">
        <ul class="list-disc list-inside text-sm text-rose-700">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left whitespace-nowrap">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Nama Jenis Evaluasi</th>
                    <th class="px-6 py-4">Deskripsi</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-600">
                @foreach($jenisList as $jenis)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 font-medium">{{ ($jenisList->currentPage() - 1) * $jenisList->perPage() + $loop->iteration }}</td>
                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $jenis->nama_jenis }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $jenis->deskripsi ?: '-' }}</td>
                    <td class="px-6 py-4">
                        @if($jenis->is_default)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-600 border border-indigo-100">
                                <i class="fa-solid fa-lock text-[10px]"></i> Bawaan Sistem
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-600 border border-emerald-100">
                                Tambahan Baru
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick="editJenis({{ $jenis->id }}, '{{ addslashes($jenis->nama_jenis) }}', '{{ addslashes($jenis->deskripsi) }}', {{ $jenis->is_default ? 'true' : 'false' }})" class="p-2 text-blue-500 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            
                            @if(!$jenis->is_default)
                            <form action="{{ route('jenis-evaluasi.destroy', $jenis->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus jenis evaluasi ini? Pastikan tidak ada kuesioner yang menggunakannya.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition-colors" title="Hapus">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                            @else
                            <button type="button" class="p-2 text-slate-300 cursor-not-allowed rounded-lg" title="Tidak dapat dihapus">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
                
                @if($jenisList->isEmpty())
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                        <i class="fa-regular fa-folder-open text-4xl mb-3 text-slate-300 block"></i>
                        Belum ada data jenis evaluasi.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    @if($jenisList->hasPages())
    <div class="px-6 py-4 flex items-center justify-between border-t border-slate-100 bg-slate-50/50">
        <p class="text-xs text-slate-500 font-medium">
            Menampilkan <span class="font-bold text-slate-700">{{ $jenisList->firstItem() }}&ndash;{{ $jenisList->lastItem() }}</span>
            dari <span class="font-bold text-slate-700">{{ $jenisList->total() }}</span> jenis evaluasi
        </p>
        {{ $jenisList->withQueryString()->links() }}
    </div>
    @endif
</div>

@push('modals')
<!-- Modal Tambah -->
<div id="modal-tambah" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden animate-fade-up">
        <div class="flex justify-between items-center p-6 border-b border-slate-100">
            <h3 class="text-lg font-bold text-slate-800">Tambah Jenis Evaluasi</h3>
            <button onclick="document.getElementById('modal-tambah').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <form action="{{ route('jenis-evaluasi.store') }}" method="POST" class="p-6">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Evaluasi <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_jenis" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none" placeholder="Contoh: Evaluasi Dosen">
                <p class="text-xs text-slate-500 mt-1">Nama unik yang akan muncul di pilihan saat membuat kuesioner baru.</p>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi</label>
                <input type="text" name="deskripsi" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none" placeholder="Penjelasan singkat...">
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modal-tambah').classList.add('hidden')" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-emerald-500 hover:bg-emerald-600 rounded-xl shadow-sm transition-colors">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modal-edit" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden animate-fade-up">
        <div class="flex justify-between items-center p-6 border-b border-slate-100">
            <h3 class="text-lg font-bold text-slate-800">Edit Jenis Evaluasi</h3>
            <button onclick="document.getElementById('modal-edit').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <form id="form-edit" method="POST" class="p-6">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Evaluasi <span class="text-rose-500">*</span></label>
                <input type="text" id="edit-nama" name="nama_jenis" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none">
                <p id="edit-nama-help" class="text-xs text-amber-600 mt-1 hidden"><i class="fa-solid fa-triangle-exclamation"></i> Mengubah nama evaluasi bawaan dapat mempengaruhi sinkronisasi kuesioner lama.</p>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi</label>
                <input type="text" id="edit-deskripsi" name="deskripsi" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none">
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-blue-500 hover:bg-blue-600 rounded-xl shadow-sm transition-colors">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endpush

<script>
function editJenis(id, nama, deskripsi, isDefault) {
    const form = document.getElementById('form-edit');
    form.action = `/jenis-evaluasi/${id}`;
    
    const inputNama = document.getElementById('edit-nama');
    const helpNama = document.getElementById('edit-nama-help');
    
    inputNama.value = nama;
    document.getElementById('edit-deskripsi').value = deskripsi;
    
    if (isDefault) {
        helpNama.classList.remove('hidden');
    } else {
        helpNama.classList.add('hidden');
    }
    
    document.getElementById('modal-edit').classList.remove('hidden');
}
</script>
@endsection
