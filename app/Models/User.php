<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['nama', 'email', 'password', 'foto_profil', 'tanggal_lahir', 'tinggi_badan', 'tema'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed', 'tanggal_lahir' => 'date'];

    public function logLatihan() { return $this->hasMany(LogLatihan::class); }
    public function pengukuranTubuh() { return $this->hasMany(PengukuranTubuh::class); }
    public function target() { return $this->hasMany(Target::class); }
    public function templateLatihan() { return $this->hasMany(TemplateLatihan::class); }
}
