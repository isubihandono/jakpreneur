<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RegistrasiPesertaNonDkiAccepted extends Notification
{
    use Queueable;

    /**
     * The password reset token.
     *
     * @var string
     */
    public $registrasi;

    /**
     * Create a notification instance.
     *
     * @param string $token
     */
    public function __construct($registrasi)
    {
        $this->registrasi = $registrasi;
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
            'nik' => $this->registrasi->nik,
            'status_validasi' => 'accept',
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
            ->subject('Informasi Registrasi - Jakpreneur')
            ->greeting('Terima Kasih telah mendaftar di sistem informasi Jakpreneur DKI Jakarta.')
            ->line('Kami telah melakukan verifikasi berkas data anda dan kami nyatakan valid.')
            ->line('')
            ->line('Berikut informasi user akses untuk login ke sistem informasi Jakpreneur:')
            ->line('Username: ' . $this->registrasi->nik)
            ->line('Password: ' . $this->registrasi->secret)
            ->action('Buka Sistem Informasi Jakpreneur', route('home'))
            ->line('')
            ->line('')
            // ->line('Hormat Kami,')
            // ->line('Admin Jakpreneur')
            ;
    }
}
