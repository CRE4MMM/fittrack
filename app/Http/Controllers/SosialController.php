<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SosialController extends Controller
{
    public const PENYEDIA = ['google' => 'Google', 'github' => 'GitHub'];

    public function arahkan(string $penyedia)
    {
        return Socialite::driver($penyedia)->redirect();
    }

    public function kembali(Request $request, string $penyedia)
    {
        $nama = self::PENYEDIA[$penyedia];
        $kolom = $penyedia . '_id';

        try {
            $akun = Socialite::driver($penyedia)->user();
        } catch (\Throwable $e) {
            report($e);

            return $this->gagal("Masuk dengan $nama gagal. Coba lagi.");
        }

        if (! $akun->getEmail()) {
            return $this->gagal("Akun $nama itu tidak memberikan email. Daftar lewat formulir saja.");
        }

        // Google memberi tanda verifikasi, GitHub hanya mengirim email utama yang terverifikasi.
        $terpercaya = match ($penyedia) {
            'google' => (bool) ($akun->user['email_verified'] ?? false),
            'github' => true,
            default => false,
        };

        $user = User::where($kolom, $akun->getId())->first();

        if (! $user) {
            $user = User::where('email', $akun->getEmail())->first();

            if ($user && ! $terpercaya) {
                return $this->gagal('Email itu sudah terdaftar. Masuk dengan cara yang kamu pakai saat mendaftar.');
            }

            if (! $user) {
                $user = new User;
                $user->forceFill([
                    'nama' => $akun->getName() ?: Str::before($akun->getEmail(), '@'),
                    'email' => $akun->getEmail(),
                    'password' => Str::random(40),
                    'punya_password' => false,
                    $kolom => $akun->getId(),
                    'email_verified_at' => $terpercaya ? now() : null,
                ])->save();

                if ($terpercaya) {
                    event(new Verified($user));
                }
            } else {
                // Akun yang belum terverifikasi bisa saja dibuat orang lain memakai email ini:
                // semua cara masuk lamanya dibatalkan
                if (! $user->hasVerifiedEmail()) {
                    $user->forceFill([
                        'password' => Str::random(40),
                        'punya_password' => false,
                        'remember_token' => Str::random(60),
                        'email_verified_at' => now(),
                        'google_id' => null,
                        'github_id' => null,
                        'otp_aktif' => false,
                    ]);

                    if (config('session.driver') === 'database') {
                        DB::table(config('session.table'))->where('user_id', $user->id)->delete();
                    }
                }

                $user->forceFill([$kolom => $akun->getId()])->save();
            }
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
