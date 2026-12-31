<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class IndikatorOnlyResource extends JsonResource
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
      'peserta_id' => $this->peserta_id,
      'tanggal_input' => $this->tanggal_input,
      'jenis_input' => $this->jenis_input,
      'nilai' => $this->nilai,
      'jenis_indikator' => $this->jenis_indikator,
      'details' => $this->details,
      'tgl_validasi' => $this->tgl_validasi,
      'is_validated' => $this->is_validated,
      'catatan_validasi' => $this->catatan_validasi,
      'validated_by' => $this->validated_by,
    ];

    return $data;
  }
}
