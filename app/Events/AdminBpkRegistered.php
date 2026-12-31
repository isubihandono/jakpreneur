<?php

namespace App\Events;

use App\Models\ProfilAdminBpk;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class AdminBpkRegistered
{
  use InteractsWithSockets, SerializesModels;

  /**
   * @var ProfilAdminBpk
   */
  public $admin_bpk;

  /**
   * @param $admin_bpk
   */
  public function __construct(ProfilAdminBpk $admin_bpk)
  {
    $this->admin_bpk = $admin_bpk;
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
