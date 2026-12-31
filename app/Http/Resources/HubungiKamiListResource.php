<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HubungiKamiListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            'id'                        => $this->id,
            'nama'                      => $this->nama,
            'ponsel'                    => $this->ponsel,
            'jenis_usaha'               => $this->jenis_usaha,
            'deskripsi_jenis_usaha'     => $this->deskripsi_jenis_usaha,
            'created_at'                => $this->created_at,
            'active'                    => $this->active,
            'status'                    => $this->status,
            'can_edit'                  => $this->can_edit,
            'can_delete'                => $this->can_delete,
            'slug_path'                 => $this->slug_path
          ];
      
          return $data;
    }
}
