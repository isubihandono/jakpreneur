<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ApiPusdiklatResource extends JsonResource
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
      'success' => true,
      'id' => $this->id,
      'nama' => $this->nama,
      'ttl' => $this->ttl,
      'jenis_kelamin' => $this->jenis_kelamin,
      'address' => $this->address,
      'wilayah_id' => $this->wilayah_id,
      'nik' => $this->nik,
      'phone' => $this->phone,
      'email' => $this->email,
    ];

    $usaha = $this->profilUsaha();
    $data['ukm'] = $usaha ? $usaha->get()->map(function($us){
      return [
        'nama_usaha' => $us->nama_usaha,
        'jenis_usaha' => $us->jenisUsaha ? $us->jenisUsaha->nama : null,
        'alamat_usaha' => $us->alamat_usaha
      ];
    }) : [];

    $pks = $this->kelompokSasarans()->where('active', true)->first();
    if (!$pks) $pks = $this->kelompokSasarans()->orderBy('created_at', 'DESC')->first();
    $pendamping = optional($pks)->pendamping;
    $data['pendamping'] = $pendamping ? $pendamping->nama : null;
    $data['skpd'] = $this->skpd ? $this->skpd->nama : null;
    return $data;
  }
}

?>
