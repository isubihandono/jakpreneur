<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserOnlyResource extends JsonResource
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
      'username' => $this->username,
      'name' => $this->name,
      'alamat' => $this->alamat,
      'email' => $this->email,
      'ponsel' => $this->ponsel,
      'active' => $this->active,
    ];

    return $data;
  }
}
