<?php

namespace App\Events;

use App\Models\User;
use App\Models\RekrutmenSeleksi;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class PartisipanSeleksiRegistered
{
    use InteractsWithSockets, SerializesModels;

    public $user; //bisa masyarakat atau pendamping
    public $seleksi;

    /**
     * @param $user
     */
    public function __construct(User $user, RekrutmenSeleksi $seleksi)
    {
        $this->user = $user;
        $this->seleksi = $seleksi;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('pertisipan-seleksi');
    }
}
