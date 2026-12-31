<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KriteriaKurasiDetailsResources extends JsonResource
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
        'id' => $this->id,
        'slug_path' => $this->slug_path,
        'nama' => $this->nama,
        'deskripsi' => $this->deskripsi,
      ];
        return $data;
    }
}
