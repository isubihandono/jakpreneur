<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ElearningVideoResource extends JsonResource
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
      'watch_id' => $this->watch_id,
      'title' => $this->title,
      'description' => $this->description,
      'image' => $this->image,
      'original_image' => $this->original_image,
      'video' => $this->video,
      'video_cover' => $this->video_cover,
    ];

    return $data;
  }
}
