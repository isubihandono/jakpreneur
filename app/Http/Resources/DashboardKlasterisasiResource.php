<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardKlasterisasiResource extends JsonResource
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
        'id' => $this->id_profil_usaha,
        'peserta_id' => $this->id,
        'nik' => $this->nik,
        'email' => $this->email,
        // 'skpd' => !empty($this->skpd) ? $this->skpd : 'tidak',
        'ponsel' => $this->ponsel,
        'nama' => $this->nama,
        'alamat' => $this->alamat,
        // 'kecamatan' => $this->kecamatan,
        // 'kabupaten' => $this->kabupaten,
        // 'mulai_beroperasi' => Carbon::parse($this->mulai_beroperasi)->formatLocalized('%d %B %Y'),
        'user_id' => $this->user_id,
        'status' => $this->status,
        'user_profil_id' => $this->profil_id,
        'rekomendasi' => optional($this->user)->rekomendasiPeserta,
        'slug_path' => $this->slug_path


      ];
    }
}
