<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaPerizinanResource extends JsonResource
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
      'peserta_id' => $this->nampeserta_ida,
      'peserta_kelompok_sasaran_id' => $this->peserta_kelompok_sasaran_id,
      'jenis_perizinan_id' => $this->jenis_perizinan_id,
      'nama_usaha' => $this->nama_usaha,
      'alamat_usaha' => $this->alamat_usaha,
      'nomor' => $this->nomor,
      'nik' => $this->nik,
      'keterangan' => $this->keterangan,
      'status' => $this->status,
      'tanggal_sk' => $this->tanggal_sk,
      'mas_berlaku' => $this->mas_berlaku,
      'lat' => $this->lat,
      'long' => $this->long,
      'no_permohonan' => $this->no_permohonan,
      'jenis_usaha' => $this->jenis_usaha,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    // $data['jenis_usaha'] = $this->jenisUsaha;
    $data['jenis_perizinan'] = $this->jenisPerizinan->nama;
    return $data;
  }
}
