<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RekrutmenTahapanResource extends JsonResource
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
      'seleksi_id' => $this->seleksi_id,
      'tahapan_seleksi_id' => $this->tahapan_seleksi_id,
      'keterangan' => $this->keterangan,
      'tgl_mulai' => $this->tgl_mulai->format('Y-m-d H:i:s'),
      'tgl_selesai' => $this->tgl_selesai->format('Y-m-d H:i:s'),
      'tgl_pengumuman' => $this->tgl_pengumuman->format('Y-m-d H:i:s'),
      'urutan' => $this->urutan,
      'nama' => $this->nama,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'has_upload' => $this->has_upload,
      // 'file' => $this->file,
      'file_url' => $this->file_url,
      'file_name' => $this->file_name,
      'file_size' => $this->file_size,
      'file_viewer' => $this->file_viewer,
      'jumlah_partisipan' => $this->jumlah_partisipan,
      'jumlah_lulus' => $this->jumlah_lulus,
      'aktif' => $this->aktif
    ];

    if($this->status_saya !== null) {
      $data['status_saya'] = $this->status_saya;
    }

    return $data;
  }
}
