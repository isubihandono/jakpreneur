<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\KriteriaKurasiDetailsResources;

class KriteriaKurasiResources extends JsonResource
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
        'icon' => !$this->has_image || $this->icon
        ? image_template_url('medium', '/assets/jakpreneur/kurasi/'.$this->icon)
        : $this->thumbnail_image,
        'has_image' => $this->has_image,
        'details' => KriteriaKurasiDetailsResources::collection($this->details),
      ];
        return $data;
    }
}
