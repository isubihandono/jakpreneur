<?php

namespace App\Http\Resources;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class KriteriaMinimumResource extends JsonResource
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
        'kriteria' => $this->kriteria,
        'kriteria_id' => $this->kriteria_id,
        'kategori' => $this->kategori
      ];

      return $data;
    }
}
