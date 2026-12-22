<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LogLatihan extends Model
{
    use HasFactory;
    protected $table = 'log_latihan';
    protected $fillable = ['user_id', 'latihan_id', 'tanggal', 'durasi', 'jarak', 'repetisi', 'kalori_terbakar', 'catatan', 'foto_bukti', 'jumlah_set', 'beban',];
    protected $casts = ['tanggal' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function latihan() { return $this->belongsTo(Latihan::class, 'latihan_id'); }
}
