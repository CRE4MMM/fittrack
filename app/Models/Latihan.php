<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Latihan extends Model
{
    protected $table = 'latihan';
    protected $fillable = ['kategori_id', 'nama_latihan', 'kalori_per_menit'];

    public function kategori() { return $this->belongsTo(KategoriLatihan::class, 'kategori_id'); }

    // Kolom tambahan yang dipakai latihan ini (durasi selalu dipakai)
    public function isian(): array
    {
        return match (strtolower($this->nama_latihan)) {
            'jalan kaki', 'lari', 'treadmill', 'bersepeda' => ['jarak'],
            'push up', 'sit up' => ['jumlah_set', 'repetisi'],
            'squat', 'angkat beban' => ['jumlah_set', 'repetisi', 'beban'],
            'senam aerobik', 'yoga', 'peregangan' => [],
            default => ['jarak', 'repetisi'],
        };
    }
}
