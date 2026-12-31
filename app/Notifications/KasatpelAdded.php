<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class KasatpelAdded extends Notification
{
  use Queueable;

  /**
   * The password reset token.
   *
   * @var string
   */
  public $kasatpel;

  /**
   * Create a notification instance.
   *
   * @param string $token
   */
  public function __construct($kasatpel)
  {
    $this->kasatpel = $kasatpel;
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
      'nrk' => $this->kasatpel->nrk,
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
      ->line('Dengan ini diberitahukan bahwa saudara telah didaftar di Sistem Informasi Jakpreneur DKI Jakarta dan ditugaskan sebagai Kasatpel.')
      ->line('')
      ->line('Berikut informasi user akses untuk login ke sistem informasi Jakpreneur:')
      ->line('SKPD: ' . $this->kasatpel->nama_skpd)
      ->line('Username: ' . $this->kasatpel->nrk)
      ->line('Password: ' . $this->kasatpel->secret)
      ->action('Buka Sistem Informasi Jakpreneur', route('home'))
      ->line('')
      ->line('Untuk informasi dapat menghubungi bagian administrasi Sistem Informasi Jakpreneur.')
      ->line('')
      ->line('');
      // ->line('Hormat Kami,')
      // ->line('Admin Jakpreneur');
  }
}
