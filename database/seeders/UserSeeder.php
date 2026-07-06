<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::insert([

            [
                'role_id'=>1,
                'name'=>'Administrator',
                'username'=>'admin',
                'email'=>'admin@paynet.com',
                'password'=>Hash::make('password'),
                'status'=>'Aktif',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],

            [
                'role_id'=>2,
                'name'=>'Finance',
                'username'=>'finance',
                'email'=>'finance@paynet.com',
                'password'=>Hash::make('password'),
                'status'=>'Aktif',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],

            [
                'role_id'=>3,
                'name'=>'HRD',
                'username'=>'hrd',
                'email'=>'hrd@paynet.com',
                'password'=>Hash::make('password'),
                'status'=>'Aktif',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],

            [
                'role_id'=>4,
                'name'=>'Direktur',
                'username'=>'direktur',
                'email'=>'direktur@paynet.com',
                'password'=>Hash::make('password'),
                'status'=>'Aktif',
                'created_at'=>now(),
                'updated_at'=>now(),
            ]

        ]);
    }
}