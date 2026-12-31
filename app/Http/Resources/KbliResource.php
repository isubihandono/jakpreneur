<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class KbliResource extends JsonResource
{
    
    public function toArray($request)
    {
        return [
            'id'                 => $this->id,
            'kategori'           => $this->kategori,
            'kode'               => $this->kode,
            'digit'              => $this->digit,
            'judul'              => $this->judul,
            'deskripsi'          => $this->deskripsi,
            // 'published'          => $this->created_at->format('D-d-M-Y'),
            // 'update'             => $this->updated_at->format('D-d-M-Y'),
            // 'created_by'         => $this->created_by->format('D-d-M-Y'),
            // 'updated_by'         => $this->updated_by->format('D-d-M-Y'),
            // 'link'         => route('show.id', [$this->ID]),

        ];
    }
}
