<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ElearningMateriResource extends JsonResource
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
      'title' => $this->title,
      'description' => $this->description,
      'file_materi_url' => $this->file_materi_url,
      'file_materi_name' => $this->file_materi_name,
      'file_materi_viewer' => $this->file_materi_viewer,
      'has_file_materi' => $this->has_file_materi,
    ];

    return $data;
  }
}
