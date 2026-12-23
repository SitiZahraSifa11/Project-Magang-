<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Lihat Dashboard', 'slug' => 'dashboard.view', 'group' => 'Dashboard'],
            ['name' => 'Kelola Wilayah', 'slug' => 'wilayah.manage', 'group' => 'Master Data'],
            ['name' => 'Kelola Paket Internet', 'slug' => 'paket.manage', 'group' => 'Master Data'],
            ['name' => 'Lihat Data Pelanggan', 'slug' => 'pelanggan.view', 'group' => 'Master Data'],
            ['name' => 'Tambah, Edit & Hapus Pelanggan', 'slug' => 'pelanggan.manage', 'group' => 'Master Data'],
            ['name' => 'Kelola Pembayaran', 'slug' => 'pembayaran.manage', 'group' => 'Transaksi'],
            ['name' => 'Lihat Laporan Piutang', 'slug' => 'piutang.view', 'group' => 'Laporan'],
            ['name' => 'Lihat & Export Pendapatan', 'slug' => 'pendapatan.view', 'group' => 'Laporan'],
            ['name' => 'Kelola User', 'slug' => 'users.manage', 'group' => 'Pengaturan'],
            ['name' => 'Kelola Role & Permission', 'slug' => 'roles.manage', 'group' => 'Pengaturan'],
        ];

        foreach ($items as $item) {
            Permission::updateOrCreate(
                ['slug' => $item['slug']],
                ['name' => $item['name'], 'group' => $item['group']]
            );
        }

        $allIds = Permission::pluck('id', 'slug');

        $rolePermissions = [
            'Administrator' => $allIds->keys()->all(),
            'Finance' => [
                'dashboard.view',
                'pelanggan.view',
                'pelanggan.manage',
                'pembayaran.manage',
                'piutang.view',
                'pendapatan.view',
            ],
            'HRD' => [
                'dashboard.view',
                'pelanggan.view',
            ],
            'Direktur' => [
                'dashboard.view',
                'pelanggan.view',
                'piutang.view',
                'pendapatan.view',
            ],
            'Client' => [],
        ];

        Role::firstOrCreate(
            ['nama_role' => 'Client'],
            ['deskripsi' => 'Akun default tanpa hak akses']
        );

        foreach ($rolePermissions as $roleName => $slugs) {
            $role = Role::where('nama_role', $roleName)->first();
            if ($role) {
                $ids = collect($slugs)->map(fn ($slug) => $allIds[$slug] ?? null)->filter()->all();
                $role->permissions()->sync($ids);
            }
        }
    }
}
