<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TemaController;
use App\Http\Controllers\LogLatihanController;
use App\Http\Controllers\TargetController;
use App\Http\Controllers\PengukuranTubuhController;
use App\Http\Controllers\GrafikController;
use App\Http\Controllers\RingkasanController;
use App\Http\Controllers\RekorController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\TemplateLatihanController;
use App\Http\Controllers\LatihanController;
use App\Http\Controllers\ImporLogController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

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

    Route::delete('/log-latihan/hapus-massal', [LogLatihanController::class, 'hapusMassal'])->name('log-latihan.hapus-massal');
    Route::get('/log-latihan/impor', [ImporLogController::class, 'form'])->name('log-latihan.impor');
    Route::post('/log-latihan/impor', [ImporLogController::class, 'proses'])->name('log-latihan.impor.proses');
    Route::get('/log-latihan/impor/contoh', [ImporLogController::class, 'contoh'])->name('log-latihan.impor.contoh');
    Route::resource('log-latihan', LogLatihanController::class)
        ->parameters(['log-latihan' => 'log'])->except('show');

    Route::delete('/pengukuran-tubuh/hapus-massal', [PengukuranTubuhController::class, 'hapusMassal'])->name('pengukuran-tubuh.hapus-massal');
    Route::resource('pengukuran-tubuh', PengukuranTubuhController::class)
        ->parameters(['pengukuran-tubuh' => 'pengukuran'])->except('show');

    Route::delete('/target/hapus-massal', [TargetController::class, 'hapusMassal'])->name('target.hapus-massal');
    Route::resource('target', TargetController::class)->except('show');

    Route::post('/template-latihan/catat', [TemplateLatihanController::class, 'catat'])->name('template-latihan.catat');
    Route::resource('template-latihan', TemplateLatihanController::class)
        ->parameters(['template-latihan' => 'id'])->except('show');

    Route::get('/latihan', LatihanController::class)->name('latihan.index');
    Route::get('/grafik', GrafikController::class)->name('grafik');
    Route::get('/ringkasan', RingkasanController::class)->name('ringkasan');
    Route::get('/rekor', RekorController::class)->name('rekor');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
    Route::get('/riwayat/unduh', [RiwayatController::class, 'unduh'])->name('riwayat.unduh');

    Route::get('/hitung-kalori', function (\Illuminate\Http\Request $request) {
        $v = $request->validate([
            'latihan_id' => ['required', 'exists:latihan,id'],
            'durasi' => ['required', 'integer', 'between:1,1440'],
            'jarak' => ['nullable', 'numeric', 'min:0'],
            'tanggal' => ['required', 'date'],
        ]);

        return ['kalori' => \App\Support\Kalori::hitung(
            $request->user(),
            \App\Models\Latihan::findOrFail($v['latihan_id']),
            (int) $v['durasi'],
            isset($v['jarak']) ? (float) $v['jarak'] : null,
            $v['tanggal']
        )];
    })->name('kalori.hitung');
});