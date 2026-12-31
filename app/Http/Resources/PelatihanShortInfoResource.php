<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PelatihanShortInfoResource extends JsonResource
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
      // 'jenis_pelatihan_id' => $this->jenis_pelatihan_id,
      // 'pelatihan_dokumen_id' => $this->pelatihan_dokumen_id,
      'lokasi' => $this->lokasi,
      'nama' => $this->nama,
      'keterangan' => $this->keterangan,
      'berkas_mulai' => $this->berkas_mulai,
      'berkas_selesai' => $this->berkas_selesai,
      'berkas_lokasi' => $this->berkas_lokasi,
      'berkas_keterangan' => $this->berkas_keterangan,
      'skpd_id' => $this->skpd_id,
      // 'jenis_usaha_id' => $this->jenis_usaha_id,
      // 'validator' => $this->validator,
      'active' => $this->active,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      // 'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    $data['skpd'] = $this->skpd ? new SkpdResource($this->skpd) : null;
    return $data;
  }
}
