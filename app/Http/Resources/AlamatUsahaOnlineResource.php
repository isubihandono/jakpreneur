<?php

namespace App\Http\Resources;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class AlamatUsahaOnlineResource extends JsonResource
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
        'media_pemasaran' => $this->media_pemasaran,
        'nama_usaha' => $this->nama_usaha,
        'url' => $this->url,
      ];

      return $data;
    }
}
