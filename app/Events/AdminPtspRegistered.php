<?php

namespace App\Events;

use App\Models\ProfilAdminPtsp;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class AdminPtspRegistered
{
  use InteractsWithSockets, SerializesModels;

  /**
   * @var ProfilAdminPtsp
   */
  public $admin_ptsp;

  /**
   * @param $admin_ptsp
   */
  public function __construct(ProfilAdminPtsp $admin_ptsp)
  {
    $this->admin_ptsp = $admin_ptsp;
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
