<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PelaporanKeuanganIndexResource extends JsonResource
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
        'aset' => $this->nilai_aset,
        'kewajiban' => $this->nilai_kewajiban,
        'modal' => $this->nilai_modal,
        'laba' => $this->saldo_laba_total,
        'status' => $this->status,
        'keterangan' => $this->keterangan,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      ];
      $data['peserta'] = new ProfilPesertaInfoResource($this->peserta);
      return $data;
    }
}
