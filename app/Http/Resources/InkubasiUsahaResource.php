<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InkubasiUsahaResource extends JsonResource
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
      'tanggal_mulai' => $this->tanggal_mulai,
      'tanggal_selesai' => $this->tanggal_selesai,
      'penyelenggara' => $this->penyelenggara,
      'lokasi' => $this->lokasi,
      'keterangan' => $this->keterangan,
      'active' => $this->active,
      'has_image' => $this->has_image,
      'image' => $this->original_image,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
    ];

    return $data;
  }
}
