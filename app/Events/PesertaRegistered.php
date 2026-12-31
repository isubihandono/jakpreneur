<?php

namespace App\Events;

use App\Models\PesertaRegistrasi;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class PesertaRegistered
{
    use InteractsWithSockets, SerializesModels;

    /**
     * @var PesertaRegistrasi
     */
    public $registrasi, $data;

    /**
     * @param $registrasi
     */
    public function __construct(PesertaRegistrasi $registrasi, $data)
    {
        $this->registrasi = $registrasi;
        $this->data = $data;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('registrasi');
    }
}
