<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function arahkan()
    {
        return Socialite::driver('google')->redirect();
    }

    public function kembali(Request $request)
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            report($e);

            return $this->gagal('Masuk dengan Google gagal. Coba lagi.');
        }

        // Hanya email yang sudah dibuktikan Google yang boleh dipakai
        if (! $google->getEmail() || ! ($google->user['email_verified'] ?? false)) {
            return $this->gagal('Email akun Google itu belum terverifikasi.');
        }

        $user = User::where('google_id', $google->getId())->first()
            ?? User::where('email', $google->getEmail())->first();

        if (! $user) {
            $user = new User;
            $user->forceFill([
                'nama' => $google->getName() ?: Str::before($google->getEmail(), '@'),
                'email' => $google->getEmail(),
                'password' => Str::random(40),
                'punya_password' => false,
                'google_id' => $google->getId(),
                'email_verified_at' => now(),
            ])->save();
            event(new Verified($user));
        } elseif ($user->google_id !== $google->getId()) {
            // Akun yang belum terverifikasi bisa saja dibuat orang lain memakai email ini:
            // password dan sesi lamanya dibatalkan
            if (! $user->hasVerifiedEmail()) {
                $user->forceFill([
                    'password' => Str::random(40),
                    'punya_password' => false,
                    'remember_token' => Str::random(60),
                    'email_verified_at' => now(),
                ]);

                if (config('session.driver') === 'database') {
                    DB::table(config('session.table'))->where('user_id', $user->id)->delete();
                }
            }

            $user->forceFill(['google_id' => $google->getId()])->save();
        }

        if ($user->otp_aktif) {
            try {
                OtpController::kirim($request, $user, false);
            } catch (\Throwable $e) {
                report($e);

                return $this->gagal('Kode OTP gagal dikirim. Coba lagi.');
            }

            return redirect()->route('otp.form');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    private function gagal(string $pesan)
    {
        return redirect()->route('login')->withErrors(['email' => $pesan]);
    }
}
