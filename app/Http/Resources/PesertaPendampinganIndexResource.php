<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaPendampinganIndexResource extends JsonResource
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
        'status' => $this->status,
        'bulan' => $this->bulan,
        'tahun' => $this->tahun,
        'nilai_modal' => $this->nilai_modal,
        'asal_modal' => $this->asal_modal,
        'keterangan' => $this->keterangan,
        'slug_path' => $this->slug_path,
        'peserta_id' => $this->peserta_id,
        'pendampingan_jenis_id' => $this->pendampingan_jenis_id,
        'jenis_lainnya' => $this->jenis_lainnya,
        'deskripsi' => $this->deskripsi,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
        'peserta' => new ProfilPesertaInfoResource($this->peserta),
      ];
      return $data;
    }
}
