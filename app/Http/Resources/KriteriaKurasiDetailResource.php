<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KriteriaKurasiDetailResource extends JsonResource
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
        'nama' => $this->nama,
        'slug_path' => $this->slug_path,
        'deskripsi' => $this->deskripsi,

      ];

      return $data;
    }
}
