<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KriteriaKurasiResource extends JsonResource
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
        'nama' => $this->nama,
        'slug_path' => $this->slug_path,
        'deskripsi' => $this->deskripsi,
        'kategori' => $this->kategori,
        'jumlah_kriteria' => $this->jumlah_kriteria,
        'details' => KriteriaKurasiDetailsResources::collection($this->details),
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'icon' => !$this->has_image || $this->icon
        ? image_template_url('medium', '/assets/jakpreneur/kurasi/'.$this->icon)
        : $this->thumbnail_image,
        'has_image' => $this->has_image,
      ];

      return $data;
    }
}
