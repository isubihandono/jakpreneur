<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaIndikatorValidasiResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)  {
    $peserta = $this->peserta;
    $data = [
      // 'id' => $this->id,
      // 'slug_path' => $this->slug_path,
      'peserta_id' => $this->peserta_id,
      'slug_peserta' => $this->peserta['slug_path'],
      'nik' => $this->peserta['nik'],
      'nama' => $this->peserta['nama'],
      'email' => $this->peserta['email'],
      'ponsel' => $this->peserta['ponsel'],
      'kecamatan' => $this->peserta['kecamatan'],
      'kelompok_sasaran' => $peserta ? $peserta['kelompok_sasaran'] : null,
      'not_validate' => $this->not_validate,
      'validated' => $this->validated,
      'rejected' => $this->rejected,
    ];

    return $data;
  }
}
