<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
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
        'title' => $this->title,
        'slug_path' => $this->slug_path,
        'desc' => $this->desc,
        'nama_peserta' => $this->nama_peserta,
        'nama_usaha' => $this->nama_usaha,
        'image_thumbnail' => $this->image_thumbnail,
        'has_image' => $this->has_image,
      ];

      return $data;
    }
}
