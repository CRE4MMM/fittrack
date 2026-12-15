<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengukuranTubuh extends Model
{
    use HasFactory;
    protected $table = 'pengukuran_tubuh';
    protected $fillable = ['user_id', 'tanggal', 'berat', 'lingkar_pinggang', 'catatan'];
    protected $casts = ['tanggal' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
}
