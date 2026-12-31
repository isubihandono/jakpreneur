<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardKDetailsEventQrisResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

      setlocale(LC_ALL, 'IND');
      return [
        'nama_event' => $this['nama_event'],
        'nama_komersil' => $this['nama_komersil'],
        'nik' => $this['nik'],
        'nama_peserta' => $this['nama_peserta'],
        'skpd_pengampu' => $this['skpd_pengampu'],
        'skpd_penyelenggara' => $this['skpd_penyelenggara'],
       
        'jml_trx' => $this['jml_trx'],
        'jml_amount' => $this['jml_amount']
      ];
    }
}
