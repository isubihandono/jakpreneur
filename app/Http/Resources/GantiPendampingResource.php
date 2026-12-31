<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GantiPendampingResource extends JsonResource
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
      'id' => $this->id_pks, //id PesertaKelompokSasaran
      // 'id_peserta' => $this->id,
      'slug_path' => $this->slug_path,
      'nik' => $this->nik,
      'nama' => $this->nama,
      'email' => $this->email,
      'ponsel' => $this->ponsel,
      'nama_skpd' => $this->nama_skpd,
      'photo' => $this->photo,
    ];

    return $data;
  }
}
