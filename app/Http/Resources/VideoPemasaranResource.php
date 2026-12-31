<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VideoPemasaranResource extends JsonResource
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
      'has_slide_image' => $this->has_slide_image,
      'original_image' => $this->original_image,
      'video' => $this->video,
      'video_cover' => $this->video_cover,
      'video_thumbnail' => $this->video_thumbnail,
      'slide_image_path' => $this->slide_image_path,
      'thumbnail_image_path' => $this->thumbnail_image_path,
    ];

    return $data;
  }
}
