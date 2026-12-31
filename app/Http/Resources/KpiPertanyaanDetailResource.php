<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KpiPertanyaanDetailResource extends JsonResource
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
      'ref_kpi_pertanyaan_id' => $this->ref_kpi_pertanyaan_id,
      'kpi' => $this->kpi,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
    ];

    return $data;
  }
}
