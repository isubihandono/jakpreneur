<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EorderIntegrasiResource extends JsonResource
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
        'nik' => $this->nik,
        'nama' => $this->nama_pemilik,
        'ponsel' => $this->ponsel,
        'tanggal_daftar' => $this->tgl_daftar
      ];
      return $data;
    }
}
