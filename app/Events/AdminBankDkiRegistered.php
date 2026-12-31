<?php

namespace App\Events;

use App\Models\ProfilAdminBankDki;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class AdminBankDkiRegistered
{
  use InteractsWithSockets, SerializesModels;

  /**
   * @var ProfilAdminBankDki
   */
  public $admin_bank_dki;

  /**
   * @param $admin_bank_dki
   */
  public function __construct(ProfilAdminBankDki $admin_bank_dki)
  {
    $this->admin_bank_dki = $admin_bank_dki;
  }

  /**
   * Get the channels the event should broadcast on.
   *
   * @return Channel|array
   */
  public function broadcastOn()
  {
    return new PrivateChannel('admin');
  }
}
