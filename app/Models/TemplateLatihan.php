<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TemplateLatihan extends Model
{
    protected $table = 'template_latihan';
    protected $fillable = ['user_id', 'nama_template', 'deskripsi'];

    public function user() { return $this->belongsTo(User::class); }
    public function item() { return $this->hasMany(TemplateLatihanItem::class, 'template_id'); }
}
