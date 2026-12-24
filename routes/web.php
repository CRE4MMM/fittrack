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
use App\Http\Controllers\OtpController;
use App\Http\Controllers\SosialController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/auth/{penyedia}', [SosialController::class, 'arahkan'])->whereIn('penyedia', array_keys(SosialController::PENYEDIA))->name('sosial.arahkan');
    Route::get('/auth/{penyedia}/callback', [SosialController::class, 'kembali'])->whereIn('penyedia', array_keys(SosialController::PENYEDIA))->name('sosial.kembali');
    Route::get('/otp', [OtpController::class, 'form'])->name('otp.form');
    Route::post('/otp', [OtpController::class, 'cek'])->middleware('throttle:5,1')->name('otp.cek');
});

Route::middleware('auth')->group(function () {
    Route::get('/email/verifikasi', function (\Illuminate\Http\Request $request) {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        // Kode lama sudah habis (misalnya login lagi besoknya): kirim yang baru
        if (! \Illuminate\Support\Facades\Cache::has($user->kunciKodeVerifikasi())) {
            rescue(fn () => $user->sendEmailVerificationNotification());
        }

        return view('auth.verifikasi');
    })->name('verification.notice');
    Route::post('/email/verifikasi/kode', function (\Illuminate\Http\Request $request) {
        $request->validate(['kode' => ['required', 'digits:6']]);
        $user = $request->user();
        $kunci = $user->kunciKodeVerifikasi();
        $data = \Illuminate\Support\Facades\Cache::get($kunci);

        if (! $data || $data['salah'] >= 5) {
            return back()->withErrors(['kode' => 'Kode sudah tidak berlaku. Klik Kirim ulang kode.']);
        }

        if (! \Illuminate\Support\Facades\Hash::check($request->kode, $data['hash'])) {
            $data['salah']++;
            \Illuminate\Support\Facades\Cache::put($kunci, $data, max(1, $data['habis'] - now()->timestamp));

            return back()->withErrors(['kode' => 'Kode salah.']);
        }

        \Illuminate\Support\Facades\Cache::forget($kunci);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new \Illuminate\Auth\Events\Verified($user));
        }

        return redirect()->route('dashboard');
    })->middleware('throttle:6,1,kode')->name('verification.kode');
    Route::post('/email/verifikasi', function (\Illuminate\Http\Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Kode baru sudah dikirim.');
    })->middleware('throttle:3,1,kirim')->name('verification.send');

    Route::post('/email/verifikasi/ganti', function (\Illuminate\Http\Request $request) {
        $user = $request->user();
        abort_if($user->hasVerifiedEmail(), 403);
        $data = $request->validate(
            ['email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id]],
            ['email.unique' => 'Email sudah dipakai akun lain.']
        );
        $user->update($data);
        rescue(fn () => $user->sendEmailVerificationNotification());

        return back()->with('status', 'Email diganti. Kode baru sudah dikirim.');
    })->middleware('throttle:3,1,ganti')->name('verification.ganti');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/tema', TemaController::class)->name('tema');

});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'password'])->name('profil.password');
    Route::delete('/profil/foto', [ProfilController::class, 'hapusFoto'])->name('profil.foto.hapus');
    Route::put('/profil/otp', [OtpController::class, 'atur'])->name('profil.otp');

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