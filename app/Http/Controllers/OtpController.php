<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\EmailFitTrack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class OtpController extends Controller
{
    public static function kirim(Request $request, User $user, bool $ingat): void
    {
        $kode = (string) random_int(100000, 999999);

        $user->notify(new EmailFitTrack('Kode masuk FitTrack', [
            'Kode OTP kamu: **' . $kode . '**',
            'Berlaku 10 menit. Jangan berikan kode ini ke siapa pun.',
        ]));

        $request->session()->put('otp', [
            'user_id' => $user->id,
            'kode' => Hash::make($kode),
            'habis' => now()->addMinutes(10)->timestamp,
            'salah' => 0,
            'ingat' => $ingat,
        ]);
    }

    public function form(Request $request)
    {
        return $request->session()->has('otp') ? view('auth.otp') : redirect()->route('login');
    }

    public function cek(Request $request)
    {
        $request->validate(['kode' => ['required', 'digits:6']]);
        $otp = $request->session()->get('otp');

        if (! $otp || now()->timestamp > $otp['habis'] || $otp['salah'] >= 5) {
            $request->session()->forget('otp');

            return redirect()->route('login')->withErrors(['email' => 'Kode tidak berlaku lagi. Masuk ulang untuk mendapat kode baru.']);
        }

        if (! Hash::check($request->kode, $otp['kode'])) {
            $request->session()->increment('otp.salah');

            return back()->withErrors(['kode' => 'Kode salah.']);
        }

        $request->session()->forget('otp');
        Auth::loginUsingId($otp['user_id'], $otp['ingat']);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function atur(Request $request)
    {
        $user = $request->user();
        $user->forceFill(['otp_aktif' => ! $user->otp_aktif])->save();
        Alert::success('Berhasil', $user->otp_aktif ? 'Kode OTP saat masuk diaktifkan.' : 'Kode OTP saat masuk dimatikan.');

        return redirect()->route('profil.edit');
    }
}
