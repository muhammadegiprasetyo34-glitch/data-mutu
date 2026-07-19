<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Role Admin
        Role::updateOrCreate(
            ['name' => 'admin'],
            [
                'display_name' => 'Administrator',
                'description'  => 'Hak akses penuh ke seluruh fitur evaluasi mutu (LPM/Admin).'
            ]
        );

        // Role User
        Role::updateOrCreate(
            ['name' => 'user'],
            [
                'display_name' => 'User / Responden',
                'description'  => 'Hak akses bagi responden atau mahasiswa biasa.'
            ]
        );

        // Role Superadmin
        Role::updateOrCreate(
            ['name' => 'superadmin'],
            [
                'display_name' => 'Super Administrator',
                'description'  => 'Hak akses tertinggi, bisa mengelola admin lain.'
            ]
        );

        // Buat akun superadmin default (kita upgrade akun admin lama jadi superadmin)
        $roleSuperAdmin = Role::where('name', 'superadmin')->first();
        \App\Models\User::updateOrCreate(
            ['username' => 'admin'], // Menggunakan username yang sama dengan yg lalu agar mudah
            [
                'name' => 'Super Administrator',
                'email' => 'superadmin@data-mutu.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role_id' => $roleSuperAdmin->id,
                'status_akun' => 'aktif',
            ]
        );
    }
}
