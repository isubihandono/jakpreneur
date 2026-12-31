<?php

namespace App\Events;

use App\Models\ProfilAdminPasarJaya;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class AdminPasarJayaRegistered
{
  use InteractsWithSockets, SerializesModels;

  /**
   * @var ProfilAdminPasarJaya
   */
  public $admin_pasar_jaya;

  /**
   * @param $admin_pasar_jaya
   */
  public function __construct(ProfilAdminPasarJaya $admin_pasar_jaya)
  {
    $this->admin_pasar_jaya = $admin_pasar_jaya;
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
