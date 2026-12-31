<?php

namespace App\Http\Resources;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;

class JenisUsahaKbliResource extends JsonResource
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
        'jenis_usaha' => Str::title($this->jenis_usaha),
        'kategori' => $this->kategori,
        'kode_kbli' => $this->kode_kbli,
        'deskripsi' => Str::title($this->rincian),
      ];

      $pengampu = $this->jenisUsahaSkpdPengampu;
      $data['skpd_pengampu'] = $pengampu ? $pengampu->sortBy('id')->unique('skpd_id')
      ->map(function($item) {
        return $item ? [
          'id' => $item->skpd->id,
          'text' => Str::title($item->skpd->nama),
        ] : [];
      })->values() : [];
      return $data;
    }
}
