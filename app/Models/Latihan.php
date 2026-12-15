<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Latihan extends Model
{
    protected $table = 'latihan';
    protected $fillable = ['kategori_id', 'nama_latihan', 'kalori_per_menit'];

    public function kategori() { return $this->belongsTo(KategoriLatihan::class, 'kategori_id'); }
}
