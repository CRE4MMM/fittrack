<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KategoriLatihan extends Model
{
    protected $table = 'kategori_latihan';
    protected $fillable = ['nama'];

    public function latihan() { return $this->hasMany(Latihan::class, 'kategori_id'); }
}
