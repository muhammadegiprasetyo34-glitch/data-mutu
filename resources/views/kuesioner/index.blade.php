@extends('layouts.admin')

@section('title', 'Data Kuesioner | SIDAMU')
@section('page_title', 'Kelola Kuesioner')

@section('content')
<div class="glass-panel rounded-2xl -sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 bg-gray-50/50">
        <div class="flex flex-wrap justify-between items-center mb-4 gap-3">
            <h3 class="text-lg font-bold text-gray-800"><i class="fa-solid fa-file-signature text-indigo-500 mr-2"></i> Daftar Kuesioner</h3>
            <div class="flex flex-wrap items-center gap-2">
                {{-- Tombol Hapus Terpilih --}}
                <button type="button" id="btn-hapus-terpilih"
                    onclick="confirmHapusTerpilih()"
                    class="hidden bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-trash-list"></i>
                    Hapus Terpilih (<span id="selected-count">0</span>)
                </button>
                {{-- Tombol Hapus Semua (per tab) --}}
                <button type="button" id="btn-hapus-semua"
                    onclick="confirmHapusSemua()"
                    class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center gap-2 border border-red-200">
                    <i class="fa-solid fa-trash"></i> Hapus Semua
                </button>
                <a href="{{ route('kuesioner.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Buat Kuesioner
                </a>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="flex gap-1 p-1 bg-gray-200/50 rounded-xl w-fit overflow-x-auto border border-gray-100">
            @foreach($jenisEvaluasiList as $index => $jenis)
            <button type="button" id="tab-btn-{{ $jenis->id }}" onclick="switchListTab('{{ $jenis->id }}', '{{ $jenis->nama_jenis }}')"
                class="list-tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 whitespace-nowrap
                {{ $index === 0 ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                <i class="fa-solid fa-folder"></i> {{ $jenis->nama_jenis }}
                <span class="ml-1 {{ $index === 0 ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-200 text-gray-600' }} text-xs px-2 py-0.5 rounded-full font-bold">
                    {{ $kuesionerByJenis[$jenis->id]->total() }}
                </span>
            </button>
            @endforeach
        </div>
    </div>

    @foreach($jenisEvaluasiList as $index => $jenis)
    <div id="list-{{ $jenis->id }}"
        class="list-tab-content {{ $index === 0 ? '' : 'hidden' }} overflow-x-auto"
        data-jenis="{{ $jenis->nama_jenis }}">

        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="table-header border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                    {{-- Checkbox Select All --}}
                    <th class="p-4 text-center w-10">
                        <input type="checkbox" id="select-all-{{ $jenis->id }}"
                            class="select-all-cb w-4 h-4 rounded accent-indigo-600 cursor-pointer"
                            data-jenis-id="{{ $jenis->id }}"
                            onchange="toggleSelectAll(this)">
                    </th>
                    <th class="p-4 text-center w-16">No</th>
                    <th class="p-4">Judul Kuesioner</th>
                    @if(str_contains(strtolower($jenis->nama_jenis), 'karyawan') || str_contains(strtolower($jenis->nama_jenis), 'tendik'))
                        <th class="p-4">Karyawan Dinilai</th>
                    @endif
                    <th class="p-4">Periode</th>
                    <th class="p-4 text-center">Tahun Akademik</th>
                    <th class="p-4 text-center">Jenis Evaluasi</th>
                    <th class="p-4 text-center">Metode Hitung</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-center w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                @forelse($kuesionerByJenis[$jenis->id] as $k)
                <tr class="hover:bg-gray-50 transition-colors">
                    {{-- Checkbox per baris --}}
                    <td class="p-4 text-center">
                        <input type="checkbox"
                            class="row-cb-{{ $jenis->id }} row-checkbox w-4 h-4 rounded accent-indigo-600 cursor-pointer"
                            value="{{ $k->id }}"
                            onchange="updateSelectedCount()">
                    </td>
                    <td class="p-4 text-center text-gray-500 font-medium">{{ ($kuesionerByJenis[$jenis->id]->currentPage() - 1) * $kuesionerByJenis[$jenis->id]->perPage() + $loop->iteration }}</td>
                    <td class="p-4 font-semibold text-gray-800 whitespace-normal min-w-[250px] max-w-md">{{ $k->judul_kuesioner }}</td>
                    @if(str_contains(strtolower($jenis->nama_jenis), 'karyawan') || str_contains(strtolower($jenis->nama_jenis), 'tendik'))
                        <td class="p-4">
                            @if($k->karyawan)
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs flex-shrink-0">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-emerald-800">{{ $k->karyawan->nama_karyawan ?: $k->karyawan->nama_lengkap }}</p>
                                        @if($k->karyawan->unit_kerja)
                                            <p class="text-[10px] text-slate-400">{{ $k->karyawan->unit_kerja }}</p>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                    @endif
                    <td class="p-4 text-gray-600">{{ $k->periodeEvaluasi->nama_periode ?? '-' }}</td>
                    <td class="p-4 text-center text-xs font-semibold text-slate-600">{{ $k->periodeEvaluasi->tahun_akademik ?? '-' }}</td>
                    <td class="p-4 text-center">
                        <span class="px-2 py-1 rounded text-xs font-semibold bg-gray-100 text-gray-600">{{ $k->jenis_evaluasi }}</span>
                    </td>
                    <td class="p-4 text-center">
                        @php $isCSI = str_contains(strtoupper($k->metode_hitung ?? ''), 'CSI'); @endphp
                        <span class="{{ $isCSI ? 'bg-orange-50 text-orange-700' : 'bg-purple-50 text-purple-700' }} px-2 py-1 rounded text-xs font-semibold">{{ $k->metode_hitung }}</span>
                    </td>
                    <td class="p-4 text-center">
                        @if($k->status == 'aktif')
                            <span class="text-green-600 font-bold text-xs"><i class="fa-solid fa-circle text-[8px] mr-1"></i> AKTIF</span>
                        @else
                            <span class="text-gray-400 font-bold text-xs"><i class="fa-solid fa-circle text-[8px] mr-1"></i> DRAFT</span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('kuesioner.show', $k->id) }}" class="text-indigo-600 hover:text-indigo-800 bg-indigo-50 px-3 py-2 rounded-lg transition-colors text-xs font-bold" title="Detail & Hasil">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('kuesioner.export', $k->id) }}" class="text-green-600 hover:text-green-800 bg-green-50 px-3 py-2 rounded-lg transition-colors text-xs font-bold" title="Export Laporan Excel">
                                <i class="fa-solid fa-file-excel"></i>
                            </a>
                            <a href="{{ route('pertanyaan.index', $k->id) }}" class="text-teal-600 hover:text-teal-800 bg-teal-50 px-3 py-2 rounded-lg transition-colors text-xs font-bold" title="Kelola Pertanyaan">
                                <i class="fa-solid fa-list-check"></i>
                            </a>
                            <a href="{{ route('kuesioner.edit', $k->id) }}" class="text-blue-500 hover:text-blue-700 bg-blue-50 p-2 rounded-lg transition-colors" title="Edit Kuesioner">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('kuesioner.destroy', $k->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus kuesioner ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 p-2 rounded-lg transition-colors" title="Hapus">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="p-8 text-center text-gray-500">
                        <i class="fa-regular fa-folder-open text-4xl mb-3 text-gray-300"></i>
                        <p>Belum ada kuesioner untuk jenis ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if($kuesionerByJenis[$jenis->id]->hasPages())
        <div class="px-6 py-4 flex items-center justify-between border-t border-gray-100 bg-gray-50/50">
            <p class="text-xs text-slate-500 font-medium">
                Menampilkan <span class="font-bold text-slate-700">{{ $kuesionerByJenis[$jenis->id]->firstItem() }}–{{ $kuesionerByJenis[$jenis->id]->lastItem() }}</span>
                dari <span class="font-bold text-slate-700">{{ $kuesionerByJenis[$jenis->id]->total() }}</span> kuesioner
            </p>
            {{ $kuesionerByJenis[$jenis->id]->links('pagination::simple-tailwind') }}
        </div>
        @endif
    </div>
    @endforeach
</div>

{{-- ===== MODAL KONFIRMASI HAPUS TERPILIH ===== --}}
<div id="modal-hapus-terpilih" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-md w-full mx-4 border border-red-100">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-xl bg-orange-100 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-triangle-exclamation text-orange-500 text-xl"></i>
            </div>
            <div>
                <h4 class="text-base font-bold text-gray-800">Hapus Kuesioner Terpilih</h4>
                <p class="text-sm text-gray-500">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
        </div>
        <p class="text-sm text-gray-700 mb-6">
            Anda akan menghapus <span id="modal-selected-count" class="font-bold text-orange-600">0</span> kuesioner yang dipilih.
            Seluruh pertanyaan dan jawaban yang terkait juga akan ikut terhapus.
        </p>
        <form id="form-hapus-terpilih" action="{{ route('kuesioner.destroy-selected') }}" method="POST">
            @csrf
            @method('DELETE')
            <div id="hidden-ids-container"></div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="closeModal('modal-hapus-terpilih')"
                    class="px-4 py-2 rounded-lg border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold transition-colors shadow-sm">
                    <i class="fa-solid fa-trash mr-1"></i> Ya, Hapus Terpilih
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== MODAL KONFIRMASI HAPUS SEMUA ===== --}}
<div id="modal-hapus-semua" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-md w-full mx-4 border border-red-100">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-circle-exclamation text-red-500 text-xl"></i>
            </div>
            <div>
                <h4 class="text-base font-bold text-gray-800">Hapus Semua Kuesioner</h4>
                <p class="text-sm text-gray-500">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
        </div>
        <p class="text-sm text-gray-700 mb-6">
            Anda akan menghapus <strong>semua kuesioner</strong> untuk jenis
            <span id="modal-jenis-label" class="font-bold text-red-600">ini</span>.
            Seluruh pertanyaan dan jawaban yang terkait juga akan ikut terhapus.
        </p>
        <form id="form-hapus-semua" action="{{ route('kuesioner.destroy-all') }}" method="POST">
            @csrf
            @method('DELETE')
            <input type="hidden" name="jenis_evaluasi" id="input-jenis-evaluasi" value="">
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="closeModal('modal-hapus-semua')"
                    class="px-4 py-2 rounded-lg border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-bold transition-colors shadow-sm">
                    <i class="fa-solid fa-trash mr-1"></i> Ya, Hapus Semua
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// ─── State ───────────────────────────────────────────────────────────────────
let activeJenisId   = '{{ $jenisEvaluasiList->first()->id ?? 1 }}';
let activeJenisNama = '{{ $jenisEvaluasiList->first()->nama_jenis ?? "" }}';

// ─── Tab Switching ────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const savedTab = localStorage.getItem('kuesionerActiveTab') || '{{ $jenisEvaluasiList->first()->id ?? 1 }}';
    const savedNama = localStorage.getItem('kuesionerActiveTabNama') || '{{ $jenisEvaluasiList->first()->nama_jenis ?? "" }}';
    switchListTab(savedTab, savedNama);
});

function switchListTab(tab, jenisNama) {
    const targetContent = document.getElementById('list-' + tab);
    const targetBtn = document.getElementById('tab-btn-' + tab);
    if (!targetContent || !targetBtn) return;

    activeJenisId   = tab;
    activeJenisNama = jenisNama || targetContent.dataset.jenis || '';

    localStorage.setItem('kuesionerActiveTab', tab);
    localStorage.setItem('kuesionerActiveTabNama', activeJenisNama);

    // Sembunyikan semua konten & matikan tombol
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

    // Aktifkan tab terpilih
    targetContent.classList.remove('hidden');
    targetBtn.classList.remove('text-slate-500', 'hover:text-slate-700');
    targetBtn.classList.add('bg-white', 'text-indigo-700', 'shadow-sm');
    const activeBadge = targetBtn.querySelector('span');
    if (activeBadge) {
        activeBadge.classList.remove('bg-gray-200', 'text-gray-600');
        activeBadge.classList.add('bg-indigo-100', 'text-indigo-700');
    }

    // Reset selection
    updateSelectedCount();
}

// ─── Checkbox Logic ───────────────────────────────────────────────────────────
function toggleSelectAll(masterCb) {
    const jenisId = masterCb.dataset.jenisId;
    document.querySelectorAll(`.row-cb-${jenisId}`).forEach(cb => {
        cb.checked = masterCb.checked;
    });
    updateSelectedCount();
}

function updateSelectedCount() {
    const allChecked = document.querySelectorAll('.row-checkbox:checked');
    const count = allChecked.length;
    document.getElementById('selected-count').textContent = count;

    const btn = document.getElementById('btn-hapus-terpilih');
    if (count > 0) {
        btn.classList.remove('hidden');
    } else {
        btn.classList.add('hidden');
    }
}

// ─── Modal Helpers ────────────────────────────────────────────────────────────
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}

// Tutup modal ketika klik backdrop
document.querySelectorAll('[id^="modal-"]').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) closeModal(this.id);
    });
});

// ─── Konfirmasi Hapus Terpilih ────────────────────────────────────────────────
function confirmHapusTerpilih() {
    const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Pilih minimal satu kuesioner yang akan dihapus.');
        return;
    }

    // Isi hidden inputs dengan ID terpilih
    const container = document.getElementById('hidden-ids-container');
    container.innerHTML = '';
    checkedBoxes.forEach(cb => {
        const input = document.createElement('input');
        input.type  = 'hidden';
        input.name  = 'ids[]';
        input.value = cb.value;
        container.appendChild(input);
    });

    document.getElementById('modal-selected-count').textContent = checkedBoxes.length;
    document.getElementById('modal-hapus-terpilih').classList.remove('hidden');
}

// ─── Konfirmasi Hapus Semua ───────────────────────────────────────────────────
function confirmHapusSemua() {
    document.getElementById('modal-jenis-label').textContent = '"' + activeJenisNama + '"';
    document.getElementById('input-jenis-evaluasi').value = activeJenisNama;
    document.getElementById('modal-hapus-semua').classList.remove('hidden');
}
</script>
</div>
@endsection
