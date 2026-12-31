<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SkpdMinResource extends JsonResource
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
          'kode' => $this->kode,
          'nama' => $this->nama,
          'akronim' => $this->akronim,
          'alamat' => $this->alamat,
          // 'kepala_nama' => $this->kepala_nama,
          // 'kepala_nip' => $this->kepala_nip,
          'active' => $this->active,
          'is_skpd' => $this->is_skpd,
          'is_ukpd' => $this->is_ukpd,
          // 'is_uke' => $this->is_uke,
          // 'wilayah' => $this->wilayah,
          // 'bidang' => $this->bidang,
          // 'komisi' => $this->komisi,
          'logo' => $this->logo,
          'description' => $this->description,
          'tahun_aktif' => $this->tahun_aktif,
          'program' => $this->program,
          'kode_baru' => $this->kode_baru,
          'is_organizer' => $this->is_organizer,
        ];
        return $data;
    }
}
