<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PelatihanAngkatanInfoResource extends JsonResource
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
      'pelatihan_id' => $this->pelatihan_id,
      'mulai' => optional($this->mulai)->format('d M Y H:i'),
      'selesai' => optional($this->selesai)->format('d M Y H:i'),
      'kuota' => $this->kuota,
      // 'sisa_kuota' => $this->sisa_kuota,
      'nama' => $this->nama,
      'keterangan' => $this->keterangan,
      'active' => $this->active,
      // 'sum_peserta' => $this->sum_peserta,
      // 'sum_antrian' => $this->sum_antrian,
      // 'can_view' => $this->can_view,
      // 'can_edit' => $this->can_edit,
      // 'can_delete' => $this->can_delete,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    // $data['pelatihan'] = $this->pelatihan ? $this->pelatihan->toArray() : [];
    return $data;
  }
}
