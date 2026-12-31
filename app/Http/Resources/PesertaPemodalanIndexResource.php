<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaPemodalanIndexResource extends JsonResource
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
        'peserta_id' => $this->peserta_id,
        'peserta_kelompok_sasaran_id' => $this->peserta_kelompok_sasaran_id,
        'bulan' => $this->bulan,
        'tahun' => $this->tahun,
        'nilai_modal' => $this->nilai_modal,
        'asal_modal' => $this->asal_modal,
        'status' => $this->status,
        'keterangan' => $this->keterangan,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      ];
      $data['peserta'] = new ProfilPesertaInfoResource($this->peserta);
      return $data;
    }
}
