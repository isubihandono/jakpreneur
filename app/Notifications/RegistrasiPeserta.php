<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RegistrasiPeserta extends Notification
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
            ->line('Kami akan melakukan verifikasi terlebih dahulu dengan data Dukcapil DKI Jakarta.')
            ->line('Jika NIK yang anda daftarkan valid maka selanjutnya kami akan mengirimkan username dan password untuk login ke sistem informasi Jakpreneur.')
            ->line('')
            ->line('');
            // ->line('Hormat Kami,')
            // ->line('Admin Jakpreneur');
    }
}
