<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ElearningResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // return parent::toArray($request);
        $data = [
            'id' => $this->id,
            'slug_path' => $this->slug_path,
            'watch_id' => $this->watch_id,
            'title' => $this->title,
            'description' => $this->description,
            'active' => $this->active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'nama_penyelenggara' => $this->nama_penyelenggara,
            'penyelenggara' => $this->penyelenggara_detail,
        ];
      
          return $data;
    }
}
