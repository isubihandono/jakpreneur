<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AdminAdded extends Notification
{
    use Queueable;

    /**
     * The password reset token.
     *
     * @var string
     */
    public $admin_skpd;

    /**
     * Create a notification instance.
     *
     * @param string $token
     */
    public function __construct($admin_skpd)
    {
        $this->admin_skpd = $admin_skpd;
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
            'nrk' => $this->admin_skpd->nrk,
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
            ->subject('Informasi User Account - Jakpreneur')
            ->greeting('Dengan Hormat,')
            ->line('Dengan ini diberitahukan bahwa saudara telah didaftar di Sistem Informasi Jakpreneur DKI Jakarta dan ditugaskan sebagai Admin SKPD.')
            ->line('')
            ->line('Berikut informasi user akses untuk login ke sistem informasi Jakpreneur:')
            ->line('SKPD: ' . $this->admin_skpd->nama_skpd)
            ->line('Username: ' . $this->admin_skpd->nrk)
            ->line('Password: ' . $this->admin_skpd->secret)
            ->action('Buka Sistem Informasi Jakpreneur', route('home'))
            ->line('')
            ->line('Untuk informasi dapat menghubungi bagian administrasi Sistem Informasi Jakpreneur.')
            ;
    }
}
