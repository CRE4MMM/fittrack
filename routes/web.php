<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TemaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/tema', TemaController::class)->name('tema');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'password'])->name('profil.password');
    Route::delete('/profil/foto', [ProfilController::class, 'hapusFoto'])->name('profil.foto.hapus');

    // Halaman contoh (hanya tampilan). Ganti dengan controller saat fiturnya dibuat.
    Route::view('/log-latihan', 'log.index')->name('log-latihan.index');
    Route::view('/log-latihan/create', 'log.create')->name('log-latihan.create');
    Route::view('/log-latihan/{id}/edit', 'log.edit')->name('log-latihan.edit');

    Route::view('/pengukuran-tubuh', 'pengukuran.index')->name('pengukuran-tubuh.index');
    Route::view('/pengukuran-tubuh/create', 'pengukuran.create')->name('pengukuran-tubuh.create');
    Route::view('/pengukuran-tubuh/{id}/edit', 'pengukuran.edit')->name('pengukuran-tubuh.edit');

    Route::view('/target', 'target.index')->name('target.index');
    Route::view('/target/create', 'target.create')->name('target.create');
    Route::view('/target/{id}/edit', 'target.edit')->name('target.edit');

    Route::view('/template-latihan', 'template.index')->name('template-latihan.index');
    Route::view('/template-latihan/create', 'template.create')->name('template-latihan.create');
    Route::view('/template-latihan/{id}/edit', 'template.edit')->name('template-latihan.edit');

    Route::view('/latihan', 'latihan.index')->name('latihan.index');
    Route::view('/grafik', 'grafik')->name('grafik');
    Route::view('/ringkasan', 'ringkasan')->name('ringkasan');
    Route::view('/rekor', 'rekor')->name('rekor');
    Route::view('/riwayat', 'riwayat')->name('riwayat');
});
