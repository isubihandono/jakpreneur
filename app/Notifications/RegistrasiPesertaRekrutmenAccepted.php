<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Support\HtmlString;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RegistrasiPesertaRekrutmenAccepted extends Notification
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
      $now = \Carbon\Carbon::now();
      $nextYear = $now->addYear(1)->format('Y');

      return (new MailMessage())
            ->subject('Informasi Registrasi - Jakpreneur')
            ->greeting('Terima Kasih telah mendaftar di sistem informasi Jakpreneur DKI Jakarta.')
            ->line('Kami telah melakukan verifikasi menggunakan data Dukcapil DKI Jakarta.')
            ->line('NIK yang anda daftarkan terdaftar di data Dukcapil DKI Jakarta dan telah kami daftarkan sebagai partisipan rekrutmen tahun anggaran '. $nextYear.' pada Sistem Informasi Jakpreneur.')
            ->line('')
            ->line('Berikut informasi user akses untuk login ke sistem informasi Jakpreneur:')
            ->line(new HtmlString('Username : <strong>' . $this->registrasi->nik . '</strong>'))
            ->line(new HtmlString('Password : <strong>' . $this->registrasi->secret . '</strong>'))
            ->action('Buka Sistem Informasi Jakpreneur', url('rekrutmen/login'))
            ->line('')
            ->line('')
            // ->line('Hormat Kami,')
            // ->line('Admin Jakpreneur')
            ;
    }
}
