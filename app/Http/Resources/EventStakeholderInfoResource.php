<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventStakeholderInfoResource extends JsonResource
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
        'stakeholder' => $this->stakeholder,
        'kuota' => $this->kuota,
        'jenis' => $this->jenis,
        'is_confirmed' => $this->is_confirmed,
        'event_id' => $this->event_id,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      ];
      return $data;
    }
}
