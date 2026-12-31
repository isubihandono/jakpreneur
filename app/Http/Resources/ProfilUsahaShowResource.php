<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProfilUsahaShowResource extends JsonResource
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
        'active' => $this->active,
        'nama_usaha' => $this->nama_usaha,
        'jenis_usaha' => $this->jenis_usaha ? $this->jenisUsaha->nama : null,
        'mulai_beroperasi' => $this->mulai_beroperasi,
        'email' => $this->email,
        'ponsel' => $this->ponsel,
        'provinsi' => $this->alamat_rumah ? $this->pesertas->provinsi : ($this->provinsi()->first() ? $this->provinsi()->first()->nama : $this->provinsi_id),
        'kabupaten' => $this->alamat_rumah ? $this->pesertas->kabupaten : ($this->kabupaten()->first() ? $this->kabupaten()->first()->nama : $this->kabupaten_id),
        'kecamatan' => $this->alamat_rumah ? $this->pesertas->kecamatan : ($this->kecamatan()->first() ? $this->kecamatan()->first()->nama : $this->kecamatan_id),
        'kelurahan' => $this->alamat_rumah ? $this->pesertas->kelurahan : ($this->kelurahan()->first() ? $this->kelurahan()->first()->nama : $this->kelurahan_id),
        'no_rt' => $this->alamat_rumah ? $this->pesertas->no_rt : $this->no_rt,
        'no_rw' => $this->alamat_rumah ? $this->pesertas->no_rw : $this->no_rw,
        'alamat_usaha' => $this->alamat_rumah ? $this->pesertas->alamat : $this->alamat_usaha,
        'alamat_rumah' => $this->alamat_rumah,
        'operasional_usaha' => $this->operasional_usaha,
        'jumlah_produk' => $this->produks->count(),
      ];
      $data['websites'] = $this->websites ? $this->websites->map(function($web){
        return [
          "slug_path" => $web->slug_path,
          "jenis" => $web->jenis ? [
            "nama" => $web->jenis ? $web->marketType()->first()->nama : null,
            "icon" => $web->jenis ? $web->marketType()->first()->code.'.png' : null,
            "desc" => $web->jenis ? $web->marketType()->first()->description : null,
          ] : [],
          "url" => $web->url,
          "nama" => $web->nama
        ];
      }) : [];


      return $data;
    }
}
