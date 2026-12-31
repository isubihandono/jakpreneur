<?php

namespace App\Events;

use App\Models\ProfilPendamping;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class PendampingRegistered
{
    use InteractsWithSockets, SerializesModels;

    /**
     * @var ProfilPendamping
     */
    public $pendamping;

    /**
     * @param $pendamping
     */
    public function __construct(ProfilPendamping $pendamping)
    {
        $this->pendamping = $pendamping;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('pendamping');
    }
}
