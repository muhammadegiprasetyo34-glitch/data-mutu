<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class SuperadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Pastikan Role Superadmin tersedia di tabel roles
        $superadminRole = Role::firstOrCreate(
            ['name' => 'superadmin'],
            [
                'display_name' => 'Super Administrator',
                'description'  => 'Hak akses tertinggi, memiliki kendali penuh.'
            ]
        );

        // 2. Buat akun superadmin baru yang terpisah
        User::updateOrCreate(
            ['username' => 'superadmin'], // Username untuk login
            [
                'name'        => 'Super Administrator Utama',
                'email'       => 'superadmin@metamedia.ac.id',
                'password'    => Hash::make('superadmin123'), // Password untuk login
                'role_id'     => $superadminRole->id,
                'status_akun' => 'aktif',
            ]
        );

        $this->command->info('Berhasil! Akun Superadmin telah dibuat.');
        $this->command->info('Username: superadmin');
        $this->command->info('Password: superadmin123');
    }
}
