<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Target extends Model
{
    use HasFactory;

    protected $table = 'target';
    protected $fillable = ['user_id', 'jenis_target', 'nilai_target', 'tenggat', 'status'];
    protected $casts = ['tenggat' => 'date'];

    public const JENIS = [
        'total_latihan' => ['label' => 'Total latihan', 'satuan' => 'kali'],
        'total_durasi' => ['label' => 'Total durasi', 'satuan' => 'menit'],
        'total_kalori' => ['label' => 'Total kalori terbakar', 'satuan' => 'kkal'],
        'total_jarak' => ['label' => 'Total jarak', 'satuan' => 'km'],
        'berat_badan' => ['label' => 'Berat badan', 'satuan' => 'kg'],
    ];

    protected static function booted(): void
    {
        // Target yang diubah boleh dikabarkan lagi
        static::updating(function (Target $target) {
            if ($target->isDirty(['jenis_target', 'nilai_target', 'tenggat'])) {
                $target->dikabari_at = null;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function progres(): array
    {
        $info = self::JENIS[$this->jenis_target] ?? ['label' => $this->jenis_target, 'satuan' => ''];
        $target = (float) $this->nilai_target;

        if ($this->jenis_target === 'berat_badan') {
            [$sekarang, $persen, $tercapai] = $this->hitungBerat($target);
        } else {
            $log = LogLatihan::where('user_id', $this->user_id)
                ->whereBetween('tanggal', [$this->created_at->toDateString(), $this->tenggat->toDateString()]);

            $sekarang = (float) match ($this->jenis_target) {
                'total_latihan' => $log->count(),
                'total_durasi' => $log->sum('durasi'),
                'total_kalori' => $log->sum('kalori_terbakar'),
                'total_jarak' => $log->sum('jarak'),
                default => 0,
            };

            $tercapai = $target > 0 && $sekarang >= $target;
            $persen = $target > 0 ? (int) min(100, round($sekarang / $target * 100)) : 0;
        }

        return [
            'label' => $info['label'],
            'satuan' => $info['satuan'],
            'tenggat' => $this->tenggat,
            'target' => round($target, 2),
            'sekarang' => $sekarang === null ? null : round($sekarang, 2),
            'persen' => $persen,
            'tercapai' => $tercapai,
        ];
    }

    private function hitungBerat(float $target): array
    {
        $ukur = fn () => PengukuranTubuh::where('user_id', $this->user_id);

        $sekarang = $ukur()->orderByDesc('tanggal')->orderByDesc('id')->value('berat');
        if ($sekarang === null) {
            return [null, 0, false];
        }

        $awal = $ukur()->where('tanggal', '<=', $this->created_at->toDateString())
                ->orderByDesc('tanggal')->orderByDesc('id')->value('berat')
            ?? $ukur()->orderBy('tanggal')->orderBy('id')->value('berat');

        $sekarang = (float) $sekarang;
        $awal = (float) $awal;

        if ($awal == $target) {
            $tercapai = $sekarang == $target;

            return [$sekarang, $tercapai ? 100 : 0, $tercapai];
        }

        $tercapai = $target > $awal ? $sekarang >= $target : $sekarang <= $target;
        $persen = $tercapai
            ? 100
            : (int) max(0, min(100, round(($awal - $sekarang) / ($awal - $target) * 100)));

        return [$sekarang, $persen, $tercapai];
    }
}
