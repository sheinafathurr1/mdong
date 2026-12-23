<?php

namespace App\Providers;

use App\Models\Dosen;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        // Batas percobaan registrasi mahasiswa. Satu kelas bisa mendaftar bersamaan
        // dari Wi-Fi kampus (IP sama), jadi batas per IP dibuat longgar, sedangkan
        // percobaan berulang untuk NIM yang sama dibatasi lebih ketat.
        RateLimiter::for('registrasi', function (Request $request) {
            return [
                Limit::perMinute(30)->by('registrasi-ip|' . $request->ip()),
                Limit::perMinute(5)->by('registrasi-nim|' . $request->ip() . '|' . $request->input('nim')),
            ];
        });

        // Batas percobaan login. Satu angkatan bisa login bersamaan dari Wi-Fi kampus
        // (IP sama), jadi batas per IP longgar; tebakan password untuk satu akun
        // (NIM/username) tetap dibatasi 5 kali per menit.
        RateLimiter::for('login', function (Request $request) {
            return [
                Limit::perMinute(60)->by('login-ip|' . $request->ip()),
                Limit::perMinute(5)->by('login-akun|' . $request->ip() . '|' . strtolower(trim((string) $request->input('username')))),
            ];
        });

        // Sisipkan role ke URL reset password supaya form reset tahu broker
        // (mahasiswa/dosen) mana yang harus dipakai saat token diproses.
        ResetPassword::createUrlUsing(function ($notifiable, string $token) {
            $role = $notifiable instanceof Dosen ? 'dosen' : 'mahasiswa';

            return url(route('password.reset', [
                'role' => $role,
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));
        });
    }
}
