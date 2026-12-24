<?php

namespace App\Providers;

use App\Models\LogLatihan;
use App\Models\PengukuranTubuh;
use App\Notifications\EmailFitTrack;
use App\Support\KabarTarget;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Email sambutan dikirim setelah alamatnya terbukti benar
        Event::listen(Verified::class, fn (Verified $e) => rescue(fn () => $e->user->notify(new EmailFitTrack('Selamat datang di FitTrack', [
            'Akunmu sudah aktif. Mulai catat latihan pertamamu dan tetapkan target.',
        ], 'Buka dashboard', route('dashboard')))));

        // Cek target sekali per request, sesudah respons dikirim
        $cek = fn ($data) => defer(fn () => KabarTarget::periksa($data->user_id), 'cek-target-' . $data->user_id);
        LogLatihan::saved($cek);
        PengukuranTubuh::saved($cek);
    }
}
