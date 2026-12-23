<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()->route('login')
                ->with('error', 'Login Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()->route('login')
                ->with('error', 'Login Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Autentikasi Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        $email = $googleUser->getEmail();
        $googleId = $googleUser->getId();

        if (empty($email)) {
            return redirect()->route('login')
                ->with('error', 'Akun Google tidak menyertakan alamat email.');
        }

        $user = User::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if (!$user) {
            $clientRole = Role::firstOrCreate(
                ['nama_role' => 'Client'],
                ['deskripsi' => 'Akun default tanpa hak akses']
            );

            $user = User::create([
                'role_id' => $clientRole->id,
                'name' => $googleUser->getName() ?: Str::before($email, '@'),
                'username' => $this->generateUniqueUsername($email),
                'email' => $email,
                'google_id' => $googleId,
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(32)),
                'status' => 'Aktif',
            ]);
        }

        if ($user->status !== 'Aktif') {
            return redirect()->route('login')
                ->with('error', 'Akun Anda sedang nonaktif. Hubungi Administrator.');
        }

        if (empty($user->google_id)) {
            $user->forceFill(['google_id' => $googleId])->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($user->hasPermission('dashboard.view')) {
            return redirect()->intended(route('dashboard'));
        }

        return redirect()->route('home.pending');
    }

    private function generateUniqueUsername(string $email): string
    {
        $base = Str::slug(Str::before($email, '@'), '_');
        if ($base === '') {
            $base = 'client';
        }

        $username = $base;
        $counter = 1;

        while (User::withTrashed()->where('username', $username)->exists()) {
            $username = "{$base}_{$counter}";
            $counter++;
        }

        return $username;
    }
}
