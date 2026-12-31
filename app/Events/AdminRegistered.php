<?php

namespace App\Events;

use App\Models\ProfilAdmin;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class AdminRegistered
{
    use InteractsWithSockets, SerializesModels;

    /**
     * @var ProfilAdmin
     */
    public $admin_skpd;

    /**
     * @param $admin_skpd
     */
    public function __construct(ProfilAdmin $admin_skpd)
    {
        $this->admin_skpd = $admin_skpd;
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
