<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wilayah;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        Wilayah::insert([

            [
                'kode_wilayah'=>'W001',
                'nama_wilayah'=>'Jayanti',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],

            [
                'kode_wilayah'=>'W002',
                'nama_wilayah'=>'Cikidang',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],

            [
                'kode_wilayah'=>'W003',
                'nama_wilayah'=>'Warung Ceuri',
                'created_at'=>now(),
                'updated_at'=>now(),
            ]

        ]);
    }
}