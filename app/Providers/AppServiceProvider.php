<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Administrator
        |--------------------------------------------------------------------------
        */

        Gate::define('administrator', function ($user) {
            return $user->role->nama_role === 'Administrator';
        });

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Gate::define('dashboard', function ($user) {
            return in_array($user->role->nama_role, [
                'Administrator',
                'Finance',
                'HRD',
                'Direktur',
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Master
        |--------------------------------------------------------------------------
        */

        Gate::define('master', function ($user) {
            return $user->role->nama_role === 'Administrator';
        });

        /*
        |--------------------------------------------------------------------------
        | Pelanggan
        |--------------------------------------------------------------------------
        */

        Gate::define('pelanggan', function ($user) {
            return in_array($user->role->nama_role, [
                'Administrator',
                'Finance',
                'HRD',
                'Direktur',
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Finance
        |--------------------------------------------------------------------------
        */

        Gate::define('finance', function ($user) {
            return in_array($user->role->nama_role, [
                'Administrator',
                'Finance',
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Laporan
        |--------------------------------------------------------------------------
        */

        Gate::define('laporan', function ($user) {
            return in_array($user->role->nama_role, [
                'Administrator',
                'Finance',
                'Direktur',
            ]);
        });
    }
}