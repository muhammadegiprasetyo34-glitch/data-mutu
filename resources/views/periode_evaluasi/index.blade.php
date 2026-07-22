@extends('layouts.admin')

@section('title', 'Periode Evaluasi | SIDAMU')
@section('page_title', 'Kelola Periode Evaluasi')

@section('content')
<style>
    .custom-glass {
        background: rgba(255, 255, 255, 0.4) !important;
        backdrop-filter: blur(16px) !important;
        -webkit-backdrop-filter: blur(16px) !important;
    }
    .custom-glass-header {
        background: rgba(255, 255, 255, 0.2) !important;
    }
    .custom-glass-row:hover {
        background: rgba(255, 255, 255, 0.6) !important;
    }
</style>

<div class="custom-glass rounded-2xl shadow-lg border border-white/60 overflow-hidden relative">
    <!-- Decorative subtle gradient blob -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-blue-300/20 blur-3xl -z-10 pointer-events-none"></div>

    <div class="p-6 border-b border-white/50 flex justify-between items-center custom-glass-header">
        <h3 class="text-lg font-bold text-gray-800"><i class="fa-solid fa-calendar-days text-blue-500 mr-2"></i> Daftar Periode</h3>
        <a href="{{ route('periode-evaluasi.create') }}" class="bg-blue-600/90 backdrop-blur-sm hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm font-semibold transition-colors shadow-lg shadow-blue-500/30 flex items-center">
            <i class="fa-solid fa-plus mr-2"></i> Tambah Periode
        </a>
    </div>

    <div class="p-0 overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="custom-glass-header border-b border-white/50 text-xs uppercase tracking-wider text-gray-600 font-bold">
                    <th class="p-4 text-center w-12">No</th>
                    <th class="p-4">Nama Periode</th>
                    <th class="p-4 text-center">Semester</th>
                    <th class="p-4 text-center">Tahun Akademik</th>
                    <th class="p-4 text-center">Tanggal Mulai</th>
                    <th class="p-4 text-center">Tanggal Selesai</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-white/40">
                @forelse($periode as $p)
                <tr class="custom-glass-row transition-colors">
                    <td class="p-4 text-center text-gray-500 font-medium">{{ ($periode->currentPage() - 1) * $periode->perPage() + $loop->iteration }}</td>
                    <td class="p-4 font-semibold text-gray-800">{{ $p->nama_periode }}</td>
                    <td class="p-4 text-center">
                        @php
                            $semesterColor = match($p->semester ?? '') {
                                'Ganjil' => 'bg-blue-50/80 text-blue-700 border-blue-200/50',
                                'Genap'  => 'bg-green-50/80 text-green-700 border-green-200/50',
                                'Pendek' => 'bg-orange-50/80 text-orange-700 border-orange-200/50',
                                default  => 'bg-gray-50/80 text-gray-600 border-gray-200/50',
                            };
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $semesterColor }} backdrop-blur-sm">
                            {{ $p->semester ?? '-' }}
                        </span>
                    </td>
                    <td class="p-4 text-center font-bold text-gray-700">{{ $p->tahun_akademik }}</td>
                    <td class="p-4 text-center text-gray-600 text-xs font-medium">
                        {{ \Carbon\Carbon::parse($p->tanggal_mulai)->locale('id')->translatedFormat('d F Y') }}
                    </td>
                    <td class="p-4 text-center text-gray-600 text-xs font-medium">
                        {{ \Carbon\Carbon::parse($p->tanggal_selesai)->locale('id')->translatedFormat('d F Y') }}
                    </td>
                    <td class="p-4 text-center">
                        <form action="{{ route('periode-evaluasi.toggle-status', $p->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="border-0 bg-transparent p-0 m-0 cursor-pointer" title="Klik untuk mengubah status">
                                @if($p->status_aktif == 'aktif')
                                    <span class="bg-green-100/80 backdrop-blur-sm text-green-700 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wide border border-green-200/50 hover:bg-red-100/80 hover:text-red-700 hover:border-red-200/50 transition-colors">Aktif</span>
                                @else
                                    <span class="bg-gray-100/80 backdrop-blur-sm text-gray-600 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wide border border-gray-200/50 hover:bg-green-100/80 hover:text-green-700 hover:border-green-200/50 transition-colors">Non-Aktif</span>
                                @endif
                            </button>
                        </form>
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('periode-evaluasi.edit', $p->id) }}" class="text-blue-500 hover:text-blue-700 bg-white/50 hover:bg-white shadow-sm p-2 rounded-lg transition-all" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('periode-evaluasi.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus periode ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 bg-white/50 hover:bg-white shadow-sm p-2 rounded-lg transition-all" title="Hapus">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="p-8 text-center text-gray-500 bg-white/20">
                        <i class="fa-regular fa-folder-open text-4xl mb-3 text-gray-400"></i>
                        <p class="font-medium">Belum ada data periode evaluasi.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($periode->hasPages())
    <div class="px-6 py-4 flex items-center justify-between border-t border-white/50 custom-glass-header">
        <p class="text-xs text-slate-500 font-medium">
            Menampilkan <span class="font-bold text-slate-700">{{ $periode->firstItem() }}–{{ $periode->lastItem() }}</span>
            dari <span class="font-bold text-slate-700">{{ $periode->total() }}</span> periode
        </p>
        {{ $periode->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
