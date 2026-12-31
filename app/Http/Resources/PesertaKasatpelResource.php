<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Resources\Json\JsonResource;


class PesertaKasatpelResource extends JsonResource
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
        'nama_pendamping' => $this->nama,
        'wilayah_binaan' => $this->nama_kecamatan,
      ];
     
     // dd($data);
      return $data;
    }
}
