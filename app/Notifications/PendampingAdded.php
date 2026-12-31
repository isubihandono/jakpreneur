<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PendampingAdded extends Notification
{
    use Queueable;

    /**
     * The password reset token.
     *
     * @var string
     */
    public $pendamping;

    /**
     * Create a notification instance.
     *
     * @param string $token
     */
    public function __construct($pendamping)
    {
        $this->pendamping = $pendamping;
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
            'nrk' => $this->pendamping->nrk,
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
            ->subject('Informasi - Jakpreneur')
            ->greeting('Dengan Hormat,')
            ->line('Dengan ini diberitahukan bahwa saudara telah didaftarkan di Sistem Informasi Jakpreneur DKI Jakarta dan ditugaskan sebagai Pendamping.')
            ->line('')
            ->line('Berikut informasi user akses untuk login ke sistem informasi Jakpreneur:')
            ->line('SKPD: ' . $this->pendamping->nama_skpd)
            ->line('Username: ' . $this->pendamping->idphl)
            ->line('Password: ' . $this->pendamping->secret)
            ->action('Buka Sistem Informasi Jakpreneur', route('home'))
            ->line('')
            ->line('Untuk informasi dapat menghubungi bagian administrasi Sistem Informasi Jakpreneur.')
            ->line('')
            ->line('');
            // ->line('Hormat Kami,')
            // ->line('Admin Jakpreneur');
    }
}
