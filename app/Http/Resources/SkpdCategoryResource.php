<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SkpdCategoryResource extends JsonResource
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
          'slug_path' => $this->slug_path,
          'kode' => $this->kode,
          'nama' => $this->nama,
          'akronim' => $this->akronim,
          'logo' => $this->logo,
          'tahun_aktif' => $this->tahun_aktif,
          'type' => 'skpd',
        ];
        return $data;
    }
}
