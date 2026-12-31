<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PelatihanWuibAngkatanInfoResource extends JsonResource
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
        'pelatihan_wuib_id' => $this->pelatihan_wuib_id,
        'nama' => $this->nama,
        'tanggal_mulai_pemberkasan' => $this->tanggal_mulai_pemberkasan,
        'tanggal_selesai_pemberkasan' => $this->tanggal_selesai_pemberkasan,
        'tanggal_mulai_pelatihan' => $this->tanggal_mulai_pelatihan,
        'tanggal_selesai_pelatihan' => $this->tanggal_selesai_pelatihan,
        'lokasi_pemberkasan' => $this->lokasi_pemberkasan,
        'lokasi_pelatihan' => $this->lokasi_pelatihan,
        'kuota' => $this->kuota,
        'kuota_terpakai' => $this->kuota_terpakai,
        'status_pemberkasan' => $this->status_pemberkasan,
        'status_pelatihan' => $this->status_pelatihan,
        'slug_path' => $this->slug_path,

      ];
        return $data;
    }
}