<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StatusPermintaanAkses extends Notification
{
    use Queueable;

    protected $status;
    protected $dokumen;
    
    public function __construct($status, $dokumen)
    {
        $this->status = $status;
        $this->dokumen = $dokumen;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
        'message' => $this->status === 'ditolak'
                ? 'Permintaan akses Anda <strong class="text-red-500">ditolak</strong>.'
                : 'Permintaan akses Anda <strong class="text-green-500">diterima</strong>.',
        ];
    }

    /**
     * Get the mail representation of the notification.
     */
      public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('Status permintaan akses Anda: ' . $this->status)
                    ->line('Nama Dokumen: ' . $this->arsip->nama)
                    ->action('Lihat Dokumen', url('/arsip/' . $this->arsip->id));
    }
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
