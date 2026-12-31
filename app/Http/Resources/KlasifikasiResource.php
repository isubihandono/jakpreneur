<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KlasifikasiResource extends JsonResource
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
        'active' => $this->active,
        'code' => $this->code,
        'description' => json_decode($this->description),
        'id' => $this->id,
        'jenis_referensi' => $this->jenis_referensi,
        'nama' => $this->nama,
        'slug_path' => $this->slug_path,
      ];
      return $data;
    }
}
