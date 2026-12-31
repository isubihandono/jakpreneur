<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ContactListResource extends JsonResource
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
      'nrk' => $this->nrk,
      'nama' => $this->nama,
      'ponsel' => $this->ponsel,
      'created_at' => $this->created_at,
      'active' => $this->active,
      'nama_skpd' => $this->nama_skpd,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
    ];

    return $data;
  }
}
