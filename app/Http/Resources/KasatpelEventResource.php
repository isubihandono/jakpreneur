<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KasatpelEventResource extends JsonResource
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
          'nrk' => $this->nrk,
          'nama' => $this->nama,
          'alamat' => $this->alamat,
          'email' => $this->email,
          'ponsel' => $this->ponsel,
          'skpd' => $this->skpd ? new SkpdMinResource($this->skpd) : [],
        ];

        return $data;
    }
}
