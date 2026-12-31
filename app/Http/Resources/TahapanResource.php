<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TahapanResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {
    $data =  parent::toArray($request);
    $data['aktifitas'] = $this->aktifitas ? $this->aktifitas->map(function ($item) {
      return [
        'urutan' => $item->urutan,
        'nama' => $item->nama,
        'keterangan' => $item->keterangan,
        'active' => $item->active,
        'can_edit' => $item->can_edit,
        'can_delete' => $item->can_delete,
        'urutan_slug' => $item->urutan_slug,
      ];
    }) : null;
    return $data;
  }
}
