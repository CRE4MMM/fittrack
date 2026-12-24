<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();
        rescue(fn () => $user->sendEmailVerificationNotification());
        Alert::success('Berhasil', 'Akun sudah dibuat. Masukkan kode dari email.');

        return redirect()->route('verification.notice');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::validate($data)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $user = User::where('email', $data['email'])->firstOrFail();

        if ($user->otp_aktif) {
            try {
                OtpController::kirim($request, $user, $request->boolean('ingat'));
            } catch (\Throwable $e) {
                report($e);

                return back()->withErrors(['email' => 'Kode OTP gagal dikirim. Coba lagi.'])->onlyInput('email');
            }

            return redirect()->route('otp.form');
        }

        Auth::login($user, $request->boolean('ingat'));

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
