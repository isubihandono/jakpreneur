<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PelatihanAngkatanAkanResource extends JsonResource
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
      'pelatihan_id' => $this->pelatihan_id,
      'mulai' => optional($this->mulai)->format('d M Y H:i'),
      'selesai' => optional($this->selesai)->format('d M Y H:i'),
      'kuota' => $this->kuota,
      'nama' => $this->nama,
      'keterangan' => $this->keterangan,
      'active' => $this->active,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    $data['pelatihan'] = new PelatihanShortInfoResource($this->pelatihan);
    return $data;
  }
}
