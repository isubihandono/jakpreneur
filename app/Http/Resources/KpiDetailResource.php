<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KpiDetailResource extends JsonResource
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
        'kpi_id' => $this->kpi_id,
        'pertanyaan' => $this->kpi,
        'pertanyaan_id' => $this->pertanyaan_id,
        'bobot_kpi' => $this->bobot_kpi,
        'validasi' => $this->validasi,
        'skor' => $this->skor,
        'details' => $this->details,
      ];
      return $data;
    }
}
