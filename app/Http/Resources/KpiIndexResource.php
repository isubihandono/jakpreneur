<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KpiIndexResource extends JsonResource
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
        'pendamping_id' => $this->pendamping_id,
        'is_approve' => $this->is_approve,
        'approved_by' => $this->aprrove_by,
        'approve_at' => optional($this->approve_at)->format('d M Y H:i'),
        'can_view' => $this->can_view,
        'can_edit' => $this->can_edit,
        'can_delete' => $this->can_delete,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),

      ];
      $data['pendamping'] = $this->pendamping ? new PendampingInfoResource($this->pendamping) : [];
      // $data['kpi_pendamping_detail'] = $this->kpiDetail ? new KpiPenilaianDetailResource($this->kpiDetail) : [];
      $data['users']= $this->users ? new UserResource($this->users) : null;
      // $kasatpel = $this->kasatpel;
      // if (optional($kasatpel)->sedang_digantikan) {
      //   $kasatpel = $kasatpel->plt;
      //   $kasatpel->nama = '(Plt.) ' . $kasatpel->nama;
      // }
      // $data['kasatpel'] = $kasatpel ? new KasatpelInfoResource($kasatpel) :  null;
      return $data;
    }
}
