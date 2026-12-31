<?php

namespace App\Events;

use App\Models\PesertaRegistrasi;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class PesertaRekrutmenRegisterAccepted
{
    use InteractsWithSockets, SerializesModels;

    /**
     * @var PesertaRegistrasi
     */
    public $registrasi;

    /**
     * @param $registrasi
     */
    public function __construct(PesertaRegistrasi $registrasi)
    {
        $this->registrasi = $registrasi;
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
