<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class PesertaBantuanUsahaResource extends JsonResource
{
  /**
   * Transform the resource into an array
   *
   * @param \Illuminate\Http\Request $request
   * @return array
   *
   */

   public function toArray($request)
   {
    $data = [
      'id' => $this->id,
      'nik' => $this->nik,
      'kk' => $this->kk,
      'nama' => $this->nama,
      'ponsel' => $this->ponsel,
      'nama_usaha' => $this->nama_komersil,
      'jenis_usaha' => $this->jenis_usaha,

      ];
    return $data;
   }
}


?>