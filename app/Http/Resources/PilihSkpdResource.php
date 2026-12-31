<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class PilihSkpdResource extends JsonResource
{
    
    public function toArray($request)
    {
        return [
            'id'                 => $this->id,
            'user_id'            => $this->user_id,
            'skpd_id'            => $this->skpd_id,
            'created_at'         => $this->created_at->format('D-d-M-Y'),
            'updated_at'         => $this->updated_at->format('D-d-M-Y'),
            // 'link'         => route('show.id', [$this->ID]),

        ];
    }
}
