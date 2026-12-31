<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResetPasswordResource extends JsonResource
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
      'nik' => $this->nik,
      'nama' => $this->nama,
      'email' => $this->email,
      'ponsel' => $this->ponsel,
      'alamat' => $this->alamat,
      'jenis_kelamin' => $this->jenis_kelamin,
      // 'avatar_image_path' => $this->avatar_image_path,
      // 'thumbnail_avatar_path' => $this->thumbnail_avatar_path,
      'avatar' => $this->avatar,
      'tgl_lahir' => $this->tgl_lahir,
      'kode' => $this->kode,
      'skpd' => $this->skpd,
    ];

    return $data;
  }
}
