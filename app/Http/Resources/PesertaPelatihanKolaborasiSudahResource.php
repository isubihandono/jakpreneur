<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaPelatihanKolaborasiSudahResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {
    $attributes = parent::toArray($request);
   
    $attributes['pelatihan_kolaborasi'] = $this->pelatihanKolaborator ? [
      'nama' => ($this->pelatihanKolaborator)->nama_pelatihan,
      'nama_pelatihan' => ($this->pelatihanKolaborator)->nama_pelatihan,
      'lokasi_pelatihan' => ($this->pelatihanKolaborator)->lokasi_pelatihan,
      'keterangan_pelatihan' => ($this->pelatihanKolaborator)->keterangan_pelatihan,
      'tanggal_pelatihan' => ($this->pelatihanKolaborator)->tanggal_pelatihan,
      'tanggal_pelatihan_selesai' => ($this->pelatihanKolaborator)->tanggal_pelatihan_selesai,
      'is_pelatihan_ksbb' => ($this->pelatihanKolaborator)->is_pelatihan_ksbb,
      'penyelenggara_detail' => ($this->pelatihanKolaborator)->penyelenggara_detail,
      ] : [];
    //  dd($attributes);
    return $attributes;
  }
}
