@extends('layouts.admin')

@section('title', 'Data Responden | SIDAMU')
@section('page_title', 'Validasi Data Responden')

@section('content')
<div class="glass-panel rounded-2xl border border-gray-100 overflow-hidden">
    {{-- Header --}}
    <div class="p-6 border-b border-gray-100 bg-gray-50/50">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h3 class="text-lg font-bold text-gray-800">
                <i class="fa-solid fa-users text-indigo-500 mr-2"></i> Daftar Responden
            </h3>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('responden.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Tambah Manual
                </a>
                <a href="{{ route('responden.import-mahasiswa') }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-file-import"></i> Import Mahasiswa
                </a>
                <a href="{{ route('responden.import-tendik') }}"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-file-import"></i> Import Tendik
                </a>
                <button onclick="openModal('hapusSemuaModal')"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-trash-can"></i> Hapus Semua
                </button>
            </div>
        </div>
    </div>

    {{-- Filter & Tab Selector --}}
    <div class="px-6 py-4 bg-gray-50/30 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        {{-- Search Form --}}
        <form action="{{ route('responden.index') }}" method="GET" class="relative w-full md:w-80">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau ID..." 
                class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 outline-none transition-all">
            <i class="fa-solid fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
            @if(isset($search) && $search !== '')
                <a href="{{ route('responden.index') }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-red-400 hover:text-red-600">
                    <i class="fa-solid fa-times"></i>
                </a>
            @endif
        </form>

        {{-- Tabs --}}
        <div class="flex gap-1 p-1 bg-gray-100 rounded-xl w-fit overflow-x-auto">
            @foreach($jenisEvaluasiList as $index => $jenis)
            <button type="button" id="tab-btn-{{ $jenis->id }}" onclick="switchListTab('{{ $jenis->id }}')"
                class="list-tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 whitespace-nowrap
                {{ $index === 0 ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                <i class="fa-solid fa-folder"></i> {{ $jenis->nama_jenis }}
                <span class="ml-1 {{ $index === 0 ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-200 text-gray-600' }} text-xs px-2 py-0.5 rounded-full font-bold">
                    {{ $respondenByJenis[$jenis->id]->total() }}
                </span>
            </button>
            @endforeach
        </div>
    </div>

    {{-- ===== TABEL DINAMIS BERDASARKAN JENIS EVALUASI ===== --}}
    @foreach($jenisEvaluasiList as $index => $jenis)
    <div id="list-{{ $jenis->id }}" class="list-tab-content {{ $index === 0 ? '' : 'hidden' }} overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="table-header border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                    <th class="p-4 text-center w-12">No</th>
                    <th class="p-4">ID (NIM/NIK)</th>
                    <th class="p-4">Nama Lengkap</th>
                    <th class="p-4">Info Tambahan</th>
                    <th class="p-4 text-center">Info Login</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-center w-20">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                @forelse($respondenByJenis[$jenis->id] as $r)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="p-4 text-center text-gray-500 font-medium">{{ ($respondenByJenis[$jenis->id]->currentPage() - 1) * $respondenByJenis[$jenis->id]->perPage() + $loop->iteration }}</td>
                    <td class="p-4 font-mono text-gray-600 text-xs">{{ $r->identifier }}</td>
                    <td class="p-4 font-semibold text-gray-800">
                        {{ $r->nama_lengkap }}
                        @if($r->nama_karyawan && $r->nama_karyawan !== $r->nama_lengkap)
                            <div class="text-xs text-gray-500 mt-1"><i class="fa-solid fa-user-tie mr-1"></i>{{ $r->nama_karyawan }}</div>
                        @endif
                    </td>
                    <td class="p-4 text-gray-600 text-sm">
                        @if($r->program_studi)
                            <div class="truncate max-w-[150px]" title="{{ $r->program_studi }}"><i class="fa-solid fa-graduation-cap mr-1 text-gray-400"></i>{{ $r->program_studi }}</div>
                        @endif
                        @if($r->unit_kerja)
                            <div class="truncate max-w-[150px]" title="{{ $r->unit_kerja }}"><i class="fa-solid fa-building mr-1 text-gray-400"></i>{{ $r->unit_kerja }}</div>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <div class="text-xs bg-slate-100 text-slate-700 px-2 py-1 rounded border border-slate-200 inline-block text-left">
                            <div>User: <span class="font-mono font-bold">{{ $r->identifier }}</span></div>
                            <div>Pass: <span class="font-mono font-bold">password123</span></div>
                        </div>
                    </td>
                    <td class="p-4 text-center">
                        <form action="{{ route('responden.update-status', $r->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <select name="status_validasi" onchange="this.form.submit()"
                                class="text-xs font-bold rounded-full px-3 py-1 outline-none border cursor-pointer
                                {{ $r->status_validasi == 'valid' ? 'bg-green-50 text-green-700 border-green-200' :
                                  ($r->status_validasi == 'tidak' ? 'bg-red-50 text-red-700 border-red-200' : 'bg-yellow-50 text-yellow-700 border-yellow-200') }}">
                                <option value="pending" {{ $r->status_validasi == 'pending' ? 'selected' : '' }}>PENDING</option>
                                <option value="valid"   {{ $r->status_validasi == 'valid'   ? 'selected' : '' }}>VALID</option>
                                <option value="tidak"   {{ $r->status_validasi == 'tidak'   ? 'selected' : '' }}>TIDAK VALID</option>
                            </select>
                        </form>
                    </td>
                    <td class="p-4 text-center">
                        <button type="button" onclick="deleteResponden({{ $r->id }}, '{{ addslashes($r->nama_lengkap) }}')" 
                            class="text-red-500 hover:text-red-700 bg-red-50 p-2 rounded-lg transition-colors" title="Hapus">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-10 text-center text-gray-400">
                        <i class="fa-solid fa-folder-open text-4xl mb-3 block opacity-30"></i>
                        <p class="font-medium">Belum ada data responden untuk evaluasi ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if($respondenByJenis[$jenis->id]->hasPages())
        <div class="px-6 py-4 flex items-center justify-between border-t border-gray-100 bg-gray-50/50">
            <p class="text-xs text-slate-500 font-medium">
                Menampilkan <span class="font-bold">{{ $respondenByJenis[$jenis->id]->firstItem() }}&ndash;{{ $respondenByJenis[$jenis->id]->lastItem() }}</span>
                dari <span class="font-bold">{{ $respondenByJenis[$jenis->id]->total() }}</span> responden
            </p>
            {{ $respondenByJenis[$jenis->id]->links('pagination::simple-tailwind') }}
        </div>
        @endif
    </div>
    @endforeach
</div>



<script>
// Inisialisasi Tab
document.addEventListener('DOMContentLoaded', () => {
    const savedTab = localStorage.getItem('respondenActiveTab') || '{{ $jenisEvaluasiList->first()->id ?? 1 }}';
    switchListTab(savedTab);
});

function switchListTab(tab) {
    const targetContent = document.getElementById('list-' + tab);
    const targetBtn = document.getElementById('tab-btn-' + tab);

    if (!targetContent || !targetBtn) return; // Tab tidak ditemukan (mungkin dihapus)

    localStorage.setItem('respondenActiveTab', tab);
    
    // Sembunyikan semua konten dan matikan active state tombol
    document.querySelectorAll('.list-tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.list-tab-btn').forEach(btn => {
        btn.classList.remove('bg-white', 'text-indigo-700', 'shadow-sm');
        btn.classList.add('text-slate-500', 'hover:text-slate-700');
        
        const badge = btn.querySelector('span');
        if (badge) {
            badge.classList.remove('bg-indigo-100', 'text-indigo-700');
            badge.classList.add('bg-gray-200', 'text-gray-600');
        }
    });

    // Aktifkan tab yang dipilih
    targetContent.classList.remove('hidden');
    targetBtn.classList.remove('text-slate-500', 'hover:text-slate-700');
    targetBtn.classList.add('bg-white', 'text-indigo-700', 'shadow-sm');

    const activeBadge = targetBtn.querySelector('span');
    if (activeBadge) {
        activeBadge.classList.remove('bg-gray-200', 'text-gray-600');
        activeBadge.classList.add('bg-indigo-100', 'text-indigo-700');
    }
}

// ── Modal helpers ────────────────────────────────────────────
function openModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.display = 'flex';
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.display = 'none';
}

// Tutup modal saat klik backdrop (overlay)
document.addEventListener('click', function (e) {
    ['importMahasiswaModal', 'importTendikModal', 'hapusSemuaModal'].forEach(function (id) {
        const modal = document.getElementById(id);
        if (modal && e.target === modal) {
            closeModal(id);
        }
    });
});

// Tutup modal dengan tombol Escape
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        ['importMahasiswaModal', 'importTendikModal', 'hapusSemuaModal'].forEach(closeModal);
    }
});

// Fungsi hapus responden (Mencegah error 419 Page Expired tampil kasar)
function deleteResponden(id, nama) {
    if (!confirm(`Yakin ingin menghapus responden ${nama}?`)) return;

    fetch(`/responden/${id}`, {
        method: 'POST', // Gunakan POST dengan method override
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            _method: 'DELETE'
        })
    })
    .then(async response => {
        if (response.status === 419) {
            alert('Sesi Anda telah habis (Error 419). Halaman akan dimuat ulang agar Anda bisa login kembali.');
            window.location.reload();
            return;
        }
        
        // Cek jika response merupakan redirect (biasanya status 200/OK dengan JSON dari controller jika dibuat API, 
        // namun karena controller membalas dengan redirect with('success') kita cek redirectnya)
        if (response.ok) {
            window.location.reload();
        } else {
            const data = await response.json().catch(() => null);
            alert(data?.message || 'Gagal menghapus data responden.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan jaringan.');
    });
}
</script>

<style>
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 50;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 1rem;
}
.modal-overlay.active {
    display: flex !important;
}
.modal-box {
    width: 100%;
    max-width: 32rem;
}
</style>

{{-- ===== MODAL HAPUS SEMUA RESPONDEN ===== --}}
<div id="hapusSemuaModal" class="modal-overlay" style="display:none;">
    <div class="glass-panel rounded-2xl w-full max-w-lg overflow-hidden transform transition-all">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-xl font-bold text-red-700">
                <i class="fa-solid fa-triangle-exclamation text-red-600 mr-2"></i>Hapus Semua Responden
            </h3>
            <button onclick="closeModal('hapusSemuaModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div class="bg-red-50 border border-red-200 text-red-800 p-3 rounded-xl text-sm">
                <i class="fa-solid fa-circle-exclamation mr-1"></i>
                <strong>Perhatian:</strong> Responden yang sudah memiliki jawaban kuesioner <strong>tidak akan dihapus</strong>.
                Hanya data yang belum pernah mengisi kuesioner yang akan dihapus.
            </div>
            <p class="text-sm text-gray-600 font-medium">Pilih kelompok yang ingin dihapus:</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($jenisEvaluasiList as $jenis)
                <form action="{{ route('responden.destroy-all') }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus semua data responden untuk evaluasi {{ $jenis->nama_jenis }}? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf @method('DELETE')
                    <input type="hidden" name="jenis_evaluasi_id" value="{{ $jenis->id }}">
                    <button type="submit" class="w-full h-full flex flex-col items-center justify-center text-center gap-2 p-4 bg-indigo-50 border-2 border-indigo-200 hover:border-indigo-500 hover:bg-indigo-100 text-indigo-700 font-bold rounded-xl transition-all text-sm">
                        <i class="fa-solid fa-users text-2xl"></i>
                        Hapus<br>{{ $jenis->nama_jenis }}
                    </button>
                </form>
                @endforeach
                
                <form action="{{ route('responden.destroy-all') }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus SEMUA DATA RESPONDEN? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full h-full flex flex-col items-center justify-center text-center gap-2 p-4 bg-red-50 border-2 border-red-200 hover:border-red-500 hover:bg-red-100 text-red-700 font-bold rounded-xl transition-all text-sm">
                        <i class="fa-solid fa-users-slash text-2xl"></i>
                        Hapus<br>Semua Data
                    </button>
                </form>
            </div>
        </div>
        <div class="p-4 border-t border-gray-100 bg-gray-50 flex justify-end">
            <button type="button" onclick="closeModal('hapusSemuaModal')"
                class="px-5 py-2 text-gray-600 font-semibold hover:bg-gray-200 rounded-xl transition-colors">
                Batal
            </button>
        </div>
    </div>
</div>
@endsection
