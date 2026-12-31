<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BeritaResource extends JsonResource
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
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'image_thumbnail' => $this->image,
        'has_image' => $this->has_image,
      ];

      return $data;
    }
}
