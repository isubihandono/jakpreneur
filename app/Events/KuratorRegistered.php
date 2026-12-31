<?php

namespace App\Events;

use App\Models\ProfilKurator;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class KuratorRegistered
{
  use InteractsWithSockets, SerializesModels;

  /**
   * @var ProfilKurator
   */
  public $kurator;

  /**
   * @param $kurator
   */
  public function __construct(ProfilKurator $kurator)
  {
    $this->kurator = $kurator;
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