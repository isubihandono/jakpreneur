<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PartisipanSeleksiAdded extends Notification
{
    use Queueable;

    public $seleksi;

    /**
     * Create a notification instance.
     *
     * @param string $token
     */
    public function __construct($seleksi)
    {
        $this->seleksi = $seleksi;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     *
     * @return array
     */
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'nik' => $notifiable->nik,
            'status_validasi' => 'accept',
            'partisipan_seleksi' => true,
        ];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
      return (new MailMessage())
            ->subject('Informasi pendaftaran partisipan seleksi pendamping - Jakpreneur')
            ->greeting('Terima Kasih telah mendaftar di sistem informasi Jakpreneur DKI Jakarta.')
            ->line('Anda telah terdaftar di seleksi Pendamping Jakpreneur DKI Jakarta.')
            ->line('')
            ->line('Berikut informasi seleksi pendamping:')
            ->line('Judul Seleksi : ' . $this->seleksi->nama)
            ->line('SKPD Penyelenggara : ' . $this->seleksi->nama_skpd)
            ->line('')
            ->line('Segera lengkapi/upload dokumen yang diperlukan untuk memenuhi kelengkapan administrasi.')
            ->action('Buka Sistem Informasi Jakpreneur', url('rekrutmen/login'))
            ->line('')
            ->line('');
            // ->line('Hormat Kami,')
            // ->line('Admin Jakpreneur');
    }
}
