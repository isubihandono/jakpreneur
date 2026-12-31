<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UsahaOnlineResource extends JsonResource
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
          'slug_path' => $this->slug_path,
          'nama' => $this->nama,
          'description' => $this->description,
          'image' => image_template_url('medium', '/assets/ref-icon/'. $this->code.'.png'),
          'type' => 'usahaonline',
        ];
        return $data;
    }
}
