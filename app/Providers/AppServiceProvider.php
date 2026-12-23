<?php

namespace App\Providers;

use App\Models\Permission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::before(function ($user) {
            return $user->role?->nama_role === 'Administrator' ? true : null;
        });

        try {
            if (Schema::hasTable('permissions')) {
                foreach (Permission::pluck('slug') as $slug) {
                    Gate::define($slug, fn ($user) => $user->hasPermission($slug));
                }
            }
        } catch (Throwable $e) {
            // Ignore during early artisan commands before database is ready.
        }

        // Group gates for AdminLTE sidebar section headers
        Gate::define('master', fn ($user) => $user->hasAnyPermission([
            'wilayah.manage',
            'paket.manage',
            'pelanggan.view',
        ]));

        Gate::define('laporan', fn ($user) => $user->hasAnyPermission([
            'piutang.view',
            'pendapatan.view',
        ]));

        Gate::define('pengaturan', fn ($user) => $user->hasAnyPermission([
            'users.manage',
            'roles.manage',
        ]));
    }
}
