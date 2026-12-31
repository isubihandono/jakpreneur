<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventPesertaIndikatorResource extends JsonResource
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
        'peserta_event_id' => $this->peserta_event_id,
        'omset' => $this->omset,
        'jumlah_transaksi' => $this->jumlah_transaksi,
        'tgl_trx_omset' => $this->tgl_trx_omset,
        'created_by' => $this->created_by,
        'updated_by' => $this->updated_by,
        'is_validated' => $this->is_validated,
        'validated_by' => $this->validated_by,
        'catatan_validasi' => $this->catatan_validasi,

        'created_at' => optional($this->created_at)->format('d M Y H:i'),
      ];
        return $data;
    }
}
