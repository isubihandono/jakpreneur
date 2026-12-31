<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PendampingEventResource extends JsonResource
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
          'idphl' => $this->idphl,
          'nama' => $this->nama,
          'alamat' => $this->alamat,
          'email' => $this->email,
          'ponsel' => $this->ponsel,
          'skpd' => $this->skpd ? new SkpdMinResource($this->skpd) : [],
        ];
        return $data;
    }
}
