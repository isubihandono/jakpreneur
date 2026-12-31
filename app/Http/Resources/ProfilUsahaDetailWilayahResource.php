<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProfilUsahaDetailWilayahResource extends JsonResource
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
        'ju_slug_path' => $this->jenis_usaha ? $this->jenisUsaha->slug_path : null,
        'mulai_beroperasi' => $this->mulai_beroperasi,
        'operasional_usaha' => $this->operasional_usaha,
        'email' => $this->email,
        'ponsel' => $this->ponsel,
        'provinsi' => $this->alamat_rumah ? $this->pesertas->provinsi : ($this->provinsi()->first() ? $this->formatWilayah($this->provinsi()->first()) : $this->provinsi_id),
        'kabupaten' => $this->alamat_rumah ? $this->pesertas->kabupaten : ($this->kabupaten()->first() ? $this->formatWilayah($this->kabupaten()->first()) : $this->kabupaten_id),
        'kecamatan' => $this->alamat_rumah ? $this->pesertas->kecamatan : ($this->kecamatan()->first() ? $this->formatWilayah($this->kecamatan()->first()) : $this->kecamatan_id),
        'kelurahan' => $this->alamat_rumah ? $this->pesertas->kelurahan : ($this->kelurahan()->first() ? $this->formatWilayah($this->kelurahan()->first()) : $this->kelurahan_id),
        'no_rt' => $this->alamat_rumah ? $this->pesertas->no_rt : $this->no_rt,
        'no_rw' => $this->alamat_rumah ? $this->pesertas->no_rw : $this->no_rw,
        'alamat_usaha' => $this->alamat_rumah ? $this->pesertas->alamat : $this->alamat_usaha,
        'alamat_rumah' => $this->alamat_rumah,
      ];
      $data['websites'] = $this->websites ? $this->websites->map(function($web){
        if (
            $web->marketType()->first()->nama == 'e-Commerce' ||
            $web->marketType()->first()->nama == 'Social Media' ||
            $web->marketType()->first()->nama == 'Website'
          ) {
            $full_url = $web->url;
          } else {
            $full_url = 'http://' . $web->marketType()->first()->description . '/' . $web->url;
        }
        return [
          "slug_path" => $web->slug_path,
          "jenis" => $web->jenis ? [
            "nama" => $web->jenis ? $web->marketType()->first()->nama : null,
            "icon" => $web->jenis ? $web->marketType()->first()->code.'.png' : null,
            "desc" => $web->jenis ? $web->marketType()->first()->description : null,
          ] : [],
          "url" => $web->url,
          "full_url" => $full_url,
          "nama" => $web->nama
        ];
      }) : [];


      return $data;
    }

    public function formatWilayah($data)
    {
      return [
        'id' => $data->id,
        'nama' => $data->nama
      ];
    }
}
