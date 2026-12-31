<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PenerimaBantuanResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray()
  {
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'nik' => $this->nik,
      'alamat' => $this->alamat,
      'nama' => $this->nama,
      'kecamatan' => $this->kecamatan,
      'ponsel' => $this->ponsel,
      'nama_pelatihan' => $this->nama_pelatihan,
      'tanggal_mulai' => $this->tanggal_mulai,
      'tanggal_selesai' => $this->tanggal_selesai,
      'alat_yang_diterima' => $this->alat_yang_diterima,
      'no_bast' => $this->no_bast,
      'tgl_bast' => $this->tgl_bast,
      'kota_kabupaten_administrasi' => $this->kota_kabupaten_administrasi,
      'tanggal_reaktivasi' => $this->tanggal_reaktivasi,
      'reaktivasi' => $this->reaktivasi,
      'has_photo' => $this->has_photo,
      'photo_path' => $this->photo_path,
      'thumbnail_photo_path' => $this->thumbnail_photo_path,
      'photo' => $this->photo,
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'secret' => $this->secret,
      'created_at' => $this->created_at,
      'updated_at' => $this->updated_at,
    ];
    return $data;
  }
}

