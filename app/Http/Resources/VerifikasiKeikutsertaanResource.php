<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VerifikasiKeikutsertaanResource extends JsonResource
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
      'slug_path' => $this->slug_path,
      'peserta_id' => $this->peserta_id,
      'tgl_daftar' => $this->tgl_daftar,
      'status' => $this->status,
      'nama_kurasi' => $this->nama_kurasi,
      'jadwal_pendaftaran_mulai' => $this->jadwal_pendaftaran_mulai,
      'jadwal_pendaftaran_selesai' => $this->jadwal_pendaftaran_selesai,
      'jadwal_pelaksanaan_mulai' => $this->jadwal_pelaksanaan_mulai,
      'jadwal_pelaksanaan_selesai' => $this->jadwal_pelaksanaan_selesai,
      'penanggung_jawab' => $this->penanggung_jawab,
      'phone_penanggung_jawab' => $this->phone_penanggung_jawab,
      'penyelenggara' => $this->kurasi ? ($this->kurasi ? $this->kurasi->nama_penyelenggara : null) : null,
    ];
    $data['status_keikutsertaan'] = $this->status_keikutsertaan;

    return $data;
  }
}
