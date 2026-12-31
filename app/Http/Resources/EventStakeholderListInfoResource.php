<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventStakeholderListInfoResource extends JsonResource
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
      'can_input_indikator' => $this->can_input_indikator,
      'is_tugas' => $this->is_tugas,
      'jumlah_peserta' => $this->jumlah_peserta_terinput,
      'jumlah_peserta_lolos' => $this->jumlah_peserta_lolos,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    $data['event'] = new EventsListInfoResource($this->event);
    $data['skpd'] = new SkpdResource($this->skpd);

    return $data;
  }
}
