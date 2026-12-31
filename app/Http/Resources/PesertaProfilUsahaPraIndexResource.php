<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaProfilUsahaPraIndexResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {
    $data = parent::toArray($request);
    // $data['has_profil_usaha_pra'] =  $this->has_profil_usaha_pra;
    $data['provinsi'] = 'DKI JAKARTA';
    $data['kabupaten'] = $this->nama_kab;
    $data['kecamatan'] = $this->nama_kec;
    $data['kelurahan'] = $this->nama_kel;
    $data['nama_skpd'] = optional($this->skpd)->nama;
    $data['nama_jenis_usaha'] = optional($this->jenisUsaha)->nama;
    $data['nama_kelompok_sasaran'] = optional($this->kelompokSasaran)->nama;
    $data['nama_tahapan'] = optional($this->tahapan)->nama;
    // $data['indikator_keberhasilan'] = $this->indikatorKeberhasilan;
    $data['tahapan'] = [
      'value' => optional($this->tahapan)->urutan,
      'text' => optional($this->tahapan)->nama
    ];
    return $data;
  }
}
