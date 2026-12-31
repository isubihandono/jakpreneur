<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KpiPenilaianDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
      return parent::toArray($request);

      $data = [
        'id' => $this->id,
        'slug_path' => $this->slug_path,
        'kpi_id' => $this->kpi_id,
        'ref_kpi_pertanyaan_det_id' => $this->ref_kpi_pertanyaan_det_id,
        'target' => $this->target,
        'realisasi' => $this->realisasi,
        'can_view' => $this->can_view,
        'can_edit' => $this->can_edit,
        'can_delete' => $this->can_delete,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      ];
      $data['kpi'] = $this->kpiPenilaian ? $this->kpiPenilaian : [];

      return $data;
    }
}
