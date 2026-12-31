<?php

namespace App\Events;

use App\Models\StatusFasilitas;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class FasilitasUsahaRegistered
{
  use InteractsWithSockets, SerializesModels;

  /**
   * @var StatusFasilitas
   */
  public $status_fasilitas;

  /**
   * @param $status_fasilitas
   */
  public function __construct(StatusFasilitass $status_fasilitas)
  {
    $this->status_fasilitas = $status_fasilitass;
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
