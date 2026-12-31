<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PendampinganResponseInfoResource extends JsonResource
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
        'peserta_id' => $this->peserta_id,
        'pendampingan_id' => $this->pendampingan_id,
        'pendamping_id' => $this->pendamping_id,
        'deskripsi' => $this->deskripsi,
        'rating' => $this->rating,
        'saran' => $this->saran,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
        // 'peserta' => new ProfilPesertaInfoResource($this->peserta),
        // 'pendampingan' => new PendampinganRequestInfoResource($this->pendampingan),
        'pendamping' => new PendampingInfoResource($this->pendamping),
      ];
      return $data;
    }
}
