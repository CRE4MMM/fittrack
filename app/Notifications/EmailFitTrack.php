<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailFitTrack extends Notification
{
    public function __construct(
        private string $judul,
        private array $baris,
        private ?string $tombol = null,
        private ?string $url = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $pesan = (new MailMessage)->subject($this->judul)->greeting('Halo, ' . $notifiable->nama);

        foreach ($this->baris as $teks) {
            $pesan->line($teks);
        }

        if ($this->tombol) {
            $pesan->action($this->tombol, $this->url);
        }

        return $pesan->salutation('Salam, tim FitTrack');
    }
}
