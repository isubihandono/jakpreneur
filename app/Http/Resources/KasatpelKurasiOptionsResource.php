<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KasatpelKurasiOptionsResource extends JsonResource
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
          'nrk' => $this->nrk,
          'nama' => $this->nama,
          'skpd' => $this->skpd ? [
            'nama' => $this->skpd->nama
          ] : [],
        ];

        return $data;
    }
}
