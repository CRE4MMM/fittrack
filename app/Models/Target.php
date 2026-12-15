<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Target extends Model
{
    protected $table = 'target';
    protected $fillable = ['user_id', 'jenis_target', 'nilai_target', 'tenggat', 'status'];
    protected $casts = ['tenggat' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
}
