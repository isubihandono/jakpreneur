<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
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
          'image' => $this->image,
          'type' => 'category',
        ];
        return $data;
    }
}
