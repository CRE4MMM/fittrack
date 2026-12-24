<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = ['nama', 'email', 'password', 'foto_profil', 'tanggal_lahir', 'tinggi_badan', 'tema'];
    protected $attributes = ['punya_password' => true];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed', 'email_verified_at' => 'datetime', 'otp_aktif' => 'boolean', 'punya_password' => 'boolean', 'tanggal_lahir' => 'date'];

    public function logLatihan() { return $this->hasMany(LogLatihan::class); }
    public function pengukuranTubuh() { return $this->hasMany(PengukuranTubuh::class); }
    public function target() { return $this->hasMany(Target::class); }
    public function templateLatihan() { return $this->hasMany(TemplateLatihan::class); }

    // Verifikasi memakai kode angka, bukan tautan
    public function sendEmailVerificationNotification(): void
    {
        $kode = (string) random_int(100000, 999999);

        \Illuminate\Support\Facades\Cache::put($this->kunciKodeVerifikasi(), [
            'hash' => \Illuminate\Support\Facades\Hash::make($kode),
            'salah' => 0,
            'habis' => now()->addMinutes(10)->timestamp,
        ], now()->addMinutes(10));

        $this->notify(new \App\Notifications\EmailFitTrack('Kode verifikasi FitTrack', [
            'Kode verifikasi kamu: **' . $kode . '**',
            'Berlaku 10 menit. Jangan berikan kode ini ke siapa pun.',
        ]));
    }

    public function kunciKodeVerifikasi(): string
    {
        return 'verifikasi:' . $this->id . ':' . sha1($this->email);
    }
}
