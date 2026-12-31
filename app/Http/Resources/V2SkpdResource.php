<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class V2SkpdResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'nama'       => $this->nama,
            'singkatan'  => $this->akronim,
            'created_at' => $this->created_at->format('D-d-M-Y'),
            'updated_at' => $this->updated_at->format('D-d-M-Y'),
        ];
    }
}
