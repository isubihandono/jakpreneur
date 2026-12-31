<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KpiPenilaianDetailIndexResource extends JsonResource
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
        'kpi_id' => $this->kpi_id,
        'ref_kpi_pertanyaan_det_id' => $this->ref_kpi_pertanyaan_det_id,
        'target' => $this->target,
        'realisasi' => $this->realisasi,
        'realisasi_active' => $this->realisasi_active,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      ];

      $data['kpi'] = $this->kpiPenilaian ? new KpiIndexResource($this->kpiPenilaian) : [];
      $data['pertanyaans'] = $this->kpiPertanyaanDetails ? new KpiPertanyaanDetailResource($this->kpiPertanyaanDetails) : null;
      return $data;
    }
}
