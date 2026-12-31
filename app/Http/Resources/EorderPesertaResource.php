<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EorderPesertaResource extends JsonResource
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
        'nama' => $this->nama_pemilik,
        'nik' => $this->nik,
        'ponsel' => $this->ponsel,
        'email' => $this->email,
        'jenis_usaha' => $this->jenis_usaha,
        'tgl_daftar' => $this->tgl_daftar,
        'status' => $this->status
      ];
      return $data;
    }
}
