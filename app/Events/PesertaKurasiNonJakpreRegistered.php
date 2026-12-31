<?php

namespace App\Events;

use App\Models\PesertaKurasiNonJakpre;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class PesertaKurasiNonJakpreRegistered
{
  use InteractsWithSockets, SerializesModels;

  /**
   * @var PesertaKurasiNonJakpre
   */
  public $pesertakurasinonjakpre;

  /**
   * @param $pesertakurasinonjakpre
   */
  public function __construct(PesertaKurasiNonJakpre $pesertakurasinonjakpre)
  {
    $this->pesertakurasinonjakpre = $pesertakurasinonjakpre;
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
