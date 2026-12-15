<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TemplateLatihanItem extends Model
{
    protected $table = 'template_latihan_item';
    protected $fillable = ['template_id', 'latihan_id', 'durasi_default', 'jarak_default', 'repetisi_default'];

    public function template() { return $this->belongsTo(TemplateLatihan::class, 'template_id'); }
    public function latihan() { return $this->belongsTo(Latihan::class, 'latihan_id'); }
}
