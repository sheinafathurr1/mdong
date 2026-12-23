<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\RegisterController;

// Import Controller Mahasiswa
use App\Http\Controllers\Mahasiswa\MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\ProfileController;
use App\Http\Controllers\Mahasiswa\ProjectController;
use App\Http\Controllers\Mahasiswa\TopikController;
use App\Http\Controllers\Mahasiswa\ApplicationController;

//Import Controller Dosen
use App\Http\Controllers\Dosen\DosenDashboardController;
use App\Http\Controllers\Dosen\TopikInterestController;
use App\Http\Controllers\Dosen\ReviewController;
use App\Http\Controllers\Dosen\BimbinganController;
use App\Http\Controllers\Dosen\ProfileController as DosenProfileController;

//Import Controller Prodi
use App\Http\Controllers\Prodi\PeriodeController;
use App\Http\Controllers\Prodi\PesertaController;
use App\Http\Controllers\Prodi\MahasiswaController as ProdiMahasiswaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route Default: ke dashboard jika sudah login, selain itu ke halaman login.
// Juga dipakai sebagai start_url aplikasi PWA (public/manifest.json).
Route::get('/', [AuthController::class, 'home'])->name('home');

// ==========================================
// AREA AUTENTIKASI
// ==========================================
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registrasi akun mahasiswa (bisa ditutup lewat REGISTRASI_MAHASISWA=false)
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store')->middleware('throttle:registrasi');

// Lupa Password (mahasiswa & dosen)
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('throttle:5,1');
Route::get('/reset-password/{role}/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update')->middleware('throttle:5,1');

// ==========================================
// AREA MAHASISWA
// ==========================================
Route::middleware(['role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        
        // Dashboard Mahasiswa
        Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');
        
        // Route Profil Mahasiswa
        Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        // Route Portofolio Proyek
        Route::get('/portofolio', [ProjectController::class, 'index'])->name('project.index');
        Route::get('/portofolio/tambah', [ProjectController::class, 'create'])->name('project.create');
        Route::get('/portofolio/{id}/edit', [ProjectController::class, 'edit'])->name('project.edit');
        Route::put('/portofolio/{id}', [ProjectController::class, 'update'])->name('project.update');
        Route::post('/portofolio', [ProjectController::class, 'store'])->name('project.store');
        Route::delete('/portofolio/{id}', [ProjectController::class, 'destroy'])->name('project.destroy');

        // Route Cari Topik
        Route::get('/topik-dosen', [TopikController::class, 'index'])->name('topik.index');
        Route::get('/topik-dosen/{id}', [TopikController::class, 'show'])->name('topik.show');
        Route::post('/topik-dosen/{id}/apply', [TopikController::class, 'apply'])->name('topik.apply');

        // Route Status Pengajuan
        Route::get('/status-pengajuan', [ApplicationController::class, 'status'])->name('application.status');
        

});


// ==========================================
// AREA DOSEN & PRODI
// ==========================================
Route::middleware(['role:dosen'])
    ->prefix('dosen')
    ->name('dosen.') // Prefix untuk nama route (misal: dosen.dashboard)
    ->group(function () {
        
        // Dashboard Dosen
        Route::get('/dashboard', [DosenDashboardController::class, 'index'])->name('dashboard');

        // Route Profil Dosen
        Route::get('/profil', [DosenProfileController::class, 'index'])->name('profile.index');
        Route::put('/profil', [DosenProfileController::class, 'update'])->name('profile.update');
        Route::put('/profil/password', [DosenProfileController::class, 'updatePassword'])->name('profile.password');

        // Route Topik Interest Dosen
        Route::get('/topik-interest', [TopikInterestController::class, 'index'])->name('topik.index');
        Route::get('/topik-interest/buat', [TopikInterestController::class, 'create'])->name('topik.create');
        Route::post('/topik-interest', [TopikInterestController::class, 'store'])->name('topik.store');
        Route::get('/topik-interest/{id}/edit', [TopikInterestController::class, 'edit'])->name('topik.edit');
        Route::put('/topik-interest/{id}', [TopikInterestController::class, 'update'])->name('topik.update');

        // Route Review Aplikasi Mahasiswa
        Route::get('/review-aplikasi', [ReviewController::class, 'index'])->name('review.index');
        Route::get('/review-aplikasi/{id}', [ReviewController::class, 'show'])->name('review.show');
        Route::put('/review-aplikasi/{id}', [ReviewController::class, 'update'])->name('review.update');

        // Route Daftar Bimbingan Final
        Route::get('/bimbingan-saya', [BimbinganController::class, 'index'])->name('bimbingan.index');

        // ==========================================
        // AREA KHUSUS ADMIN PRODI
        // ==========================================
        Route::middleware(['prodi'])
            ->prefix('prodi')
            ->name('prodi.') // Prefix: dosen.prodi...
            ->group(function () {
                
                // Manajemen Periode
                Route::get('/periode', [PeriodeController::class, 'index'])->name('periode.index');
                Route::post('/periode', [PeriodeController::class, 'store'])->name('periode.store');
                Route::put('/periode/{id}', [PeriodeController::class, 'update'])->name('periode.update');
                Route::patch('/periode/{id}/toggle', [PeriodeController::class, 'toggle'])->name('periode.toggle');
                Route::delete('/periode/{id}', [PeriodeController::class, 'destroy'])->name('periode.destroy');
                Route::post('/periode/{id}/bersihkan-foto', [PeriodeController::class, 'bersihkanFoto'])->name('periode.bersihkan-foto');

                // Kelola Peserta (sebaran per topik, assign, hapus, export Excel)
                Route::get('/peserta', [PesertaController::class, 'index'])->name('peserta.index');
                Route::get('/peserta/export', [PesertaController::class, 'export'])->name('peserta.export');
                Route::post('/peserta/assign', [PesertaController::class, 'assign'])->name('peserta.assign');
                Route::delete('/peserta/{id}', [PesertaController::class, 'destroy'])->name('peserta.destroy');

                // Kelola akun mahasiswa (edit data, reset password, hapus akun)
                Route::get('/mahasiswa', [ProdiMahasiswaController::class, 'index'])->name('mahasiswa.index');
                Route::post('/mahasiswa/import', [ProdiMahasiswaController::class, 'import'])->name('mahasiswa.import');
                Route::get('/mahasiswa/{id}/edit', [ProdiMahasiswaController::class, 'edit'])->name('mahasiswa.edit');
                Route::put('/mahasiswa/{id}', [ProdiMahasiswaController::class, 'update'])->name('mahasiswa.update');
                Route::put('/mahasiswa/{id}/password', [ProdiMahasiswaController::class, 'resetPassword'])->name('mahasiswa.password');
                Route::delete('/mahasiswa/{id}', [ProdiMahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');

        });

});