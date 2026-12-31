<?php

namespace App\Http\Resources;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfilPesertaAndUsahaResource extends JsonResource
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
      'nik' => $this->nik,
      'nama' => $this->nama,
      'skpd' => $this->skpd ? $this->skpd->nama : null,
    ];
    $pu = $this->user ? ($this->user->UserprofilUsaha ? $this->user->UserprofilUsaha->sortByDesc('created_at')->first() : null) : null;
    $data['nama_usaha'] = $pu ? $pu->nama_komersil : null;

    return $data;
  }
}
