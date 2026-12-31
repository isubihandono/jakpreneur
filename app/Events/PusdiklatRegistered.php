<?php

namespace App\Events;

use App\Models\ProfilPusdiklat;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class PusdiklatRegistered
{
  use InteractsWithSockets, SerializesModels;

  /**
   * @var PusdiklatRegistered
   */
  public $pusdiklat;

  /**
   * @param $pusdiklat
   */
  public function __construct(ProfilPusdiklat $pusdiklat)
  {
    $this->pusdiklat = $pusdiklat;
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
