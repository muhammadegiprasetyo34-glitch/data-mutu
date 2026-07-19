@extends('layouts.admin')

@section('title', 'Kelola Admin | SIDAMU')
@section('page_title', 'Sistem Manajemen Admin')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h3 class="text-lg font-bold text-slate-800">Daftar Administrator</h3>
            <p class="text-sm text-slate-500 mt-1">Kelola hak akses dan status seluruh admin sistem.</p>
        </div>
        <a href="{{ route('kelola-admin.create') }}" class="btn-brand flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Tambah Admin Baru
        </a>
    </div>

    <!-- Admin List Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($admins as $idx => $admin)
        <div class="glass-panel p-6 animate-fade-up" style="animation-delay: {{ $idx * 100 }}ms">
            <div class="flex justify-between items-start mb-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br {{ $admin->role->name === 'superadmin' ? 'from-purple-400 to-purple-600' : 'from-brand-400 to-brand-600' }} flex items-center justify-center text-white shadow-lg shadow-brand-500/20 font-bold text-lg">
                        {{ strtoupper(substr($admin->name, 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-base leading-tight">{{ $admin->name }}</h4>
                        <p class="text-xs font-medium {{ $admin->role->name === 'superadmin' ? 'text-purple-600' : 'text-brand-500' }} mt-0.5">
                            {{ $admin->role->name === 'superadmin' ? 'Superadmin' : 'Administrator' }}
                        </p>
                    </div>
                </div>
                <!-- Status Badge -->
                @if($admin->status_akun == 'aktif')
                    <span class="bg-emerald-50 text-emerald-600 border border-emerald-200 text-[10px] font-bold px-2 py-1 rounded-lg uppercase tracking-wider">Aktif</span>
                @elseif($admin->status_akun == 'pending')
                    <span class="bg-orange-50 text-orange-600 border border-orange-200 text-[10px] font-bold px-2 py-1 rounded-lg uppercase tracking-wider">Pending</span>
                @elseif($admin->status_akun == 'nonaktif')
                    <span class="bg-slate-100 text-slate-500 border border-slate-300 text-[10px] font-bold px-2 py-1 rounded-lg uppercase tracking-wider">Nonaktif</span>
                @else
                    <span class="bg-red-50 text-red-600 border border-red-200 text-[10px] font-bold px-2 py-1 rounded-lg uppercase tracking-wider">Ditolak</span>
                @endif
            </div>

            <div class="space-y-2 mb-6">
                <div class="flex items-center gap-3 text-sm text-slate-600">
                    <div class="w-6 flex justify-center text-slate-400"><i class="fa-regular fa-envelope"></i></div>
                    <span class="truncate">{{ $admin->email }}</span>
                </div>
                <div class="flex items-center gap-3 text-sm text-slate-600">
                    <div class="w-6 flex justify-center text-slate-400"><i class="fa-regular fa-id-badge"></i></div>
                    <span>{{ $admin->username }}</span>
                </div>
                <div class="flex items-center gap-3 text-sm text-slate-600">
                    <div class="w-6 flex justify-center text-slate-400"><i class="fa-regular fa-calendar"></i></div>
                    <span>Terdaftar {{ $admin->created_at->format('d M Y') }}</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2 border-t border-slate-100/50 pt-4 mt-auto">
                @if($admin->status_akun === 'pending')
                    <form action="{{ route('kelola-admin.approve', $admin->id) }}" method="POST" class="flex-1">
                        @csrf @method('PATCH')
                        <button class="w-full bg-emerald-50 hover:bg-emerald-100 text-emerald-600 font-bold text-xs py-2 rounded-xl transition-colors">Terima</button>
                    </form>
                    <form action="{{ route('kelola-admin.reject', $admin->id) }}" method="POST" class="flex-1">
                        @csrf @method('PATCH')
                        <button class="w-full bg-red-50 hover:bg-red-100 text-red-600 font-bold text-xs py-2 rounded-xl transition-colors">Tolak</button>
                    </form>
                @else
                    <a href="{{ route('kelola-admin.edit', $admin->id) }}" class="flex-1 bg-slate-50 hover:bg-brand-50 text-slate-600 hover:text-brand-600 font-bold text-xs py-2 rounded-xl transition-colors border border-slate-200 text-center inline-block">
                        <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                    </a>
                    
                    @if(auth()->id() != $admin->id)
                    <form action="{{ route('kelola-admin.destroy', $admin->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus admin ini secara permanen?');">
                        @csrf @method('DELETE')
                        <button class="w-full bg-slate-50 hover:bg-red-50 text-slate-600 hover:text-red-600 font-bold text-xs py-2 rounded-xl transition-colors border border-slate-200">
                            <i class="fa-solid fa-trash-can mr-1"></i> Hapus
                        </button>
                    </form>
                    @endif
                @endif
            </div>
            
            @if($admin->role->name !== 'superadmin' && $admin->status_akun === 'aktif')
            <div class="mt-2">
                <form action="{{ route('kelola-admin.make-superadmin', $admin->id) }}" method="POST" onsubmit="return confirm('Jadikan superadmin? Hak akses penuh akan diberikan.');">
                    @csrf @method('PATCH')
                    <button class="w-full text-[10px] uppercase tracking-wider font-bold text-purple-500 hover:text-purple-700 py-1 transition-colors">
                        Jadikan Superadmin
                    </button>
                </form>
            </div>
            @endif
        </div>
        @endforeach
    </div>

@endsection
