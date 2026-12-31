<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class GaleriJenisUsahaResource extends JsonResource
{
    
    public function toArray($request)
    {
        return [
            'id'                 => $this->id,
            'jenis_usaha_id'     => $this->jenis_usaha_id,
            'upload_image'       => $this->upload_image,
            'created_at'         => $this->created_at->format('D-d-M-Y'),
            'updated_at'         => $this->updated_at->format('D-d-M-Y'),
            // 'link'         => route('show.id', [$this->ID]),

        ];
    }
}
