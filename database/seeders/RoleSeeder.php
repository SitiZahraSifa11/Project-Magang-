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
        Role::insert([
            [
                'nama_role' => 'Administrator',
                'deskripsi' => 'Hak akses penuh',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_role' => 'Finance',
                'deskripsi' => 'Mengelola pembayaran',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_role' => 'HRD',
                'deskripsi' => 'Monitoring aktivitas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_role' => 'Direktur',
                'deskripsi' => 'Monitoring laporan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_role' => 'Client',
                'deskripsi' => 'Akun default tanpa hak akses',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}