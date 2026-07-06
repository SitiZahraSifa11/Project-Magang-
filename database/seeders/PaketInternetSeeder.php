<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaketInternet;

class PaketInternetSeeder extends Seeder
{
    public function run(): void
    {
        PaketInternet::insert([

            [
                'kode_paket' => 'PK001',
                'nama_paket' => '10 Mbps',
                'bandwidth' => 10,
                'harga' => 150000,
                'deskripsi' => 'Paket Rumahan',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'kode_paket' => 'PK002',
                'nama_paket' => '15 Mbps',
                'bandwidth' => 15,
                'harga' => 175000,
                'deskripsi' => 'Paket Bisnis',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'kode_paket' => 'PK003',
                'nama_paket' => '20 Mbps',
                'bandwidth' => 20,
                'harga' => 200000,
                'deskripsi' => 'Paket Premium',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}