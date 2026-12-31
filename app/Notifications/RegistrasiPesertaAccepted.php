<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RegistrasiPesertaAccepted extends Notification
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
            ->greeting('Terima Kasih telah mendaftar di Jakpreneur DKI Jakarta.')
            ->line('Kami telah melakukan verifikasi menggunakan data Dukcapil DKI Jakarta.')
            ->line('NIK yang anda daftarkan terdaftar di data Dukcapil DKI Jakarta dan telah kami daftarkan sebagai peserta Jakpreneur.')
            ->line('')
            ->line('Berikut informasi user akses untuk login ke Jakpreneur:')
            ->line('Username: ' . $this->registrasi->nik)
            ->line('Password: ' . $this->registrasi->secret)
            ->action('Buka Jakpreneur', route('home'))
            ->line('')
            ->line('')
            // ->line('Hormat Kami,')
            // ->line('Admin Jakpreneur')
            ;
    }
}
