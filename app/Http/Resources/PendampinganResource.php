<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PendampinganResource extends JsonResource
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
        'nama' => $this->nama,
        'cara' => $this->cara,
        'lokasi' => $this->lokasi,
        'keterangan' => $this->keterangan,
        'mulai' => $this->mulai,
        'selesai' => $this->selesai,
        'quota' => $this->quota,
        'skpd_id' => $this->skpd_id,
        'active' => $this->active,
        'created_by' => $this->created_by,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
        'skpd' => new SkpdResource($this->skpd),
      ];
      return $data;
    }
}
