<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class InformasiWebResource extends JsonResource
{
    
    public function toArray($request)
    {
        return [
            'id'                 => $this->id,
            'user_id'            => $this->user_id,
            'pemberi_informasi'  => $this->pemberi_informasi,
            'active'             => $this->active,
            'published'          => $this->created_at->format('D-d-M-Y'),
            'update'             => $this->updated_at->format('D-d-M-Y'),
            // 'link'         => route('show.id', [$this->ID]),

        ];
    }
}
