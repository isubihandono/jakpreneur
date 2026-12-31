<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RegistrasiPesertaRejected extends Notification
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
            'status_validasi' => 'reject',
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
            ->line('Kami telah melakukan verifikasi menggunakan data Dukcapil DKI Jakarta.')
            ->line('NIK/Nomor KK yang anda daftarkan tidak ada/tidak cocok dengan data Dukcapil DKI Jakarta maka kami tidak dapat memproses pendaftaran anda tersebut pada sistem informasi Jakpreneur.')
            ->line('')
            ->line('Silahkan mendaftar kembali dengan masukkan NIK dan Nomor KK yang sesuai.')
            ->line('')
            ->line('Untuk informasi lebih lanjut hubungi bagian administrasi sistem informasi Jakpreneur.')
            ->line('')
            ->line('')
            // ->line('Hormat Kami,')
            // ->line('Admin Jakpreneur')
            ;
    }
}
