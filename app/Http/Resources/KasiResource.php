<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KasiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // return parent::toArray($request);
        $data = [
            'id' => $this->id,
            'slug_path' => $this->slug_path,
            'kasi_nama' => $this->kasi_nama,
            'kasi_nrk' => $this->kasi_nrk,
            'kasi_jabatan' => $this->kasi_jabatan,
            'kasudin_nama' => $this->kasudin_nama,
            'kasudin_nrk' => $this->kasudin_nrk,
            'kasudin_jabatan' => $this->kasudin_jabatan,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'active' => $this->active,
        ];

        return $data;
    }
}
