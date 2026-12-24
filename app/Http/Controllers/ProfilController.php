<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('profil.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $data['foto_profil'] = $request->file('foto')->store('foto-profil', 'public');
        }
        unset($data['foto']);

        $user->fill($data);
        $emailBaru = $user->isDirty('email');

        if ($emailBaru) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailBaru) {
            rescue(fn () => $user->sendEmailVerificationNotification());
        }
        Alert::success('Berhasil', 'Profil diperbarui.');

        return redirect()->route('profil.edit');
    }

    public function password(Request $request)
    {
        // Akun Google belum punya password sendiri, jadi tidak ditanya password lama
        $request->validateWithBag('password', [
            'password_lama' => $request->user()->punya_password ? ['required', 'current_password'] : ['nullable'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->forceFill(['password' => $request->password, 'punya_password' => true])->save();
        rescue(fn () => $request->user()->notify(new \App\Notifications\EmailFitTrack('Password FitTrack diganti', [
            'Password akunmu baru saja diganti dari halaman Profil.',
            'Kalau bukan kamu, segera hubungi pengelola FitTrack.',
        ])));
        Alert::success('Berhasil', 'Password diganti.');

        return redirect()->route('profil.edit');
    }

    public function hapusFoto(Request $request)
    {
        $user = $request->user();

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
            $user->update(['foto_profil' => null]);
            Alert::success('Berhasil', 'Foto dihapus.');
        }

        return redirect()->route('profil.edit');
    }
}
