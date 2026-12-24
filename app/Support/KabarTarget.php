<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\EmailFitTrack;

class KabarTarget
{
    public static function periksa(int $userId): void
    {
        $user = User::find($userId);

        if (! $user?->hasVerifiedEmail()) {
            return;
        }

        foreach ($user->target()->whereNull('dikabari_at')->where('tenggat', '>=', today()->toDateString())->get() as $target) {
            $p = $target->progres();

            if (! $p['tercapai']) {
                continue;
            }

            rescue(function () use ($user, $target, $p) {
                $user->notify(new EmailFitTrack('Target tercapai', [
                    'Selamat, target ' . $p['label'] . ' (' . $p['target'] . ' ' . $p['satuan'] . ') sudah tercapai.',
                ], 'Lihat target', route('target.index')));

                $target->forceFill(['dikabari_at' => now()])->save();
            });
        }
    }
}
