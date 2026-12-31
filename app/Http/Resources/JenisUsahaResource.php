<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class JenisUsahaResource extends JsonResource
{
    
    public function toArray($request)
    {
        return [
            'id'           => $this->id,
            'nama'         => $this->nama,
            'keterangan'   => $this->keterangan,
            'active'       => $this->active,
            'published'    => $this->created_at->format('D-d-M-Y'),
            'update'       => $this->updated_at->format('D-d-M-Y'),
            // 'link'         => route('show.id', [$this->ID]),

        ];
    }
}
