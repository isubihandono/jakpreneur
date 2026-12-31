<?php

namespace App\Events;

use App\Models\ProfilKasatpel;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class KasatpelRegistered
{
    use InteractsWithSockets, SerializesModels;

    /**
     * @var ProfilKasatpel
     */
    public $kasatpel;

    /**
     * @param $kasatpel
     */
    public function __construct(ProfilKasatpel $kasatpel)
    {
        $this->kasatpel = $kasatpel;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('kasatpel');
    }
}
