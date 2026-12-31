<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PelatihanDigitalAkanInfoResource extends JsonResource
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
        'nama_pelatihan' => $this->nama_pelatihan,
        'slug_path' => $this->slug_path,
        'penanggung_jawab' => $this->penanggung_jawab,
        'ponsel_penanggung_jawab' => $this->ponsel_penanggung_jawab,
        'tanggal_mulai_pendaftaran' => $this->tanggal_mulai_pendaftaran,
        'tanggal_selesai_pendaftaran' => $this->tanggal_selesai_pendaftaran,
        'kecamatan' => $this->kecamatan,
        'created_by' => $this->created_by,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
        'file_url' => $this->file_url,
        'file_name' => $this->file_name,
        'file_size' => $this->file_size,
        'file_viewer' => $this->file_viewer,
        'thumbnail_image_path' => $this->thumbnail_image_path,
        'image_banner' => $this->image_banner,
        'pelatihan_link' => $this->pelatihan_link,
      ];
        return $data;
    }
}
