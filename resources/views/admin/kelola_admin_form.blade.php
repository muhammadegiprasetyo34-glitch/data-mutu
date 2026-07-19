@extends('layouts.admin')

@section('title', isset($admin) ? 'Edit Admin | SIDAMU' : 'Tambah Admin | SIDAMU')
@section('page_title', isset($admin) ? 'Edit Data Admin' : 'Tambah Admin Baru')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('kelola-admin.index') }}" class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-slate-500 hover:text-brand-500 hover:shadow-md transition-all">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h3 class="text-xl font-bold text-slate-800">{{ isset($admin) ? 'Edit Data Administrator' : 'Pendaftaran Admin Baru' }}</h3>
            <p class="text-sm text-slate-500">Isi formulir di bawah ini dengan data yang valid.</p>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100 relative">
        <form action="{{ isset($admin) ? route('kelola-admin.update', $admin->id) : route('kelola-admin.store') }}" method="POST" class="space-y-6">
            @csrf
            @if(isset($admin))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $admin->name ?? '') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition-all" placeholder="Contoh: Budi Santoso">
                    @error('name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Username <span class="text-red-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username', $admin->username ?? '') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition-all" placeholder="Username unik (tanpa spasi)">
                    @error('username') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Alamat Email <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-regular fa-envelope"></i>
                    </div>
                    <input type="email" name="email" value="{{ old('email', $admin->email ?? '') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition-all" placeholder="email@instansi.ac.id">
                </div>
                @error('email') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Hak Akses (Role) <span class="text-red-500">*</span></label>
                    <select name="role_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition-all appearance-none cursor-pointer">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id', $admin->role_id ?? '') == $role->id ? 'selected' : '' }}>
                                {{ ucfirst($role->name) }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                @if(isset($admin))
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">Status Akun <span class="text-red-500">*</span></label>
                    <select name="status_akun" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition-all appearance-none cursor-pointer">
                        <option value="aktif" {{ old('status_akun', $admin->status_akun) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status_akun', $admin->status_akun) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        <option value="pending" {{ old('status_akun', $admin->status_akun) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="ditolak" {{ old('status_akun', $admin->status_akun) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    @error('status_akun') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                @endif
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider ml-1">
                    Password @if(!isset($admin)) <span class="text-red-500">*</span> @else <span class="text-slate-400 normal-case font-normal">(Kosongkan jika tidak diubah)</span> @endif
                </label>
                <div class="relative" x-data="{ show: false }">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <input :type="show ? 'text' : 'password'" name="password" {{ !isset($admin) ? 'required' : '' }} class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-11 pr-12 py-3 text-sm focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition-all" placeholder="Minimal 8 karakter">
                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600">
                        <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>
                @error('password') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="pt-6 mt-6 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('kelola-admin.index') }}" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition-colors text-sm">
                    Batal
                </a>
                <button type="submit" class="px-8 py-2.5 bg-brand-500 hover:bg-brand-600 text-white font-bold rounded-xl shadow-lg shadow-brand-500/30 hover:shadow-brand-500/50 hover:-translate-y-0.5 transition-all text-sm">
                    {{ isset($admin) ? 'Simpan Perubahan' : 'Tambahkan Admin' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
