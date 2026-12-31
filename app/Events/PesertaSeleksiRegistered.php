<?php

namespace App\Events;

use App\Models\PesertaRegistrasi;
use App\Models\RekrutmenSeleksi;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;

class PesertaSeleksiRegistered
{
    use InteractsWithSockets, SerializesModels;

    /**
     * @var PesertaRegistrasi
     */
    public $registrasi;
    public $seleksi;

    /**
     * @param $registrasi
     */
    public function __construct(PesertaRegistrasi $registrasi, RekrutmenSeleksi $seleksi, $data)
    {
        $this->registrasi = $registrasi;
        $this->seleksi = $seleksi;
        $this->data = $data;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('registrasi-seleksi');
    }
}
