<?php

namespace App\Http\Resources;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class FotoProdukUsahaResource extends JsonResource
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
        'file_name' => $this->file_name,
         'image' => $this->image_url_original,
         'verified' => (bool)$this->verifikasi,
         'thumbnail_image_url' => $this->thumbnail_image_url,
         'image_url' => $this->image_url,
      ];

      if ($this->image_url_original) {
        $exist = Storage::exists($this->image_url_original);
        $image = $exist ? $this->image_url_original : image_template_url('large', '/images/placeholder-box.png');
        $data['image'] = $image;
      }

      return $data;
    }
}
