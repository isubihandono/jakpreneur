<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PelatihanKolaborasiInfoResource extends JsonResource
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
      'penyelenggara' => $this->nama_penyelenggara,
      'nama' => $this->nama_pelatihan,
      'lokasi' => $this->lokasi_pelatihan,
      'keterangan' => $this->keterangan_pelatihan,
      'mulai' => $this->tanggal_pelatihan,
      'selesai' => $this->tanggal_pelatihan_selesai,
      'jumlah_kuota' => $this->jumlah_kuota,
      'created_by' => $this->created_by,
      'skpd_id' => $this->skpd_id,

      'penyelenggara_detail' => $this->penyelenggara_detail,

      'poster_url' => $this->url_poster,
      'poster' => $this->poster,
      'poster_image_path' => $this->poster_image_path,
      'poster_thumbnail_path' => $this->thumbnail_image_path,

      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      // 'updated_at' => optional($this->updated_at)->format('d M Y H:i'),

      // 'skpd' => new SkpdResource($this->skpd),
      // 'details' => $this->pelatihanKolaboratorDetails,

    ];
    return $data;
  }
}
