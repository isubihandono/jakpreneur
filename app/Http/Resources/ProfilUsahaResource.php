<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProfilUsahaResource extends JsonResource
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
        'slug_path' => $this->slug_path,
        'can_edit' => $this->can_edit,
        'can_delete' => $this->can_delete,
        'peserta_id' => $this->peserta_id,
        'slug_peserta' => $this->pesertas ? $this->pesertas->slug_path : null,
        'nama_usaha' => $this->nama_usaha,
        'jenis_usaha' => $this->jenis_usaha ? $this->jenisUsaha->nama : null,
        'mulai_beroperasi' => $this->mulai_beroperasi,
        'email' => $this->email,
        'ponsel' => $this->ponsel,
        'komoditi_usaha' => $this->komoditi_usaha,
        'provinsi' => $this->alamat_rumah ? $this->pesertas->provinsi : ($this->provinsi()->first() ? $this->provinsi()->first()->nama : $this->provinsi_id),
        'kabupaten' => $this->alamat_rumah ? $this->pesertas->kabupaten : ($this->kabupaten()->first() ? $this->kabupaten()->first()->nama : $this->kabupaten_id),
        'kecamatan' => $this->alamat_rumah ? $this->pesertas->kecamatan : ($this->kecamatan()->first() ? $this->kecamatan()->first()->nama : $this->kecamatan_id),
        'kelurahan' => $this->alamat_rumah ? $this->pesertas->kelurahan : ($this->kelurahan()->first() ? $this->kelurahan()->first()->nama : $this->kelurahan_id),
        'no_rt' => $this->alamat_rumah ? $this->pesertas->no_rt : $this->no_rt,
        'no_rw' => $this->alamat_rumah ? $this->pesertas->no_rw : $this->no_rw,
        'alamat_usaha' => $this->alamat_rumah ? $this->pesertas->alamat : $this->alamat_usaha,
        'bantuan_id' => $this->bantuan_id,
        'bantuan_desc' => $this->bantuan_desc,
        'created_by' => $this->created_by,
        'active' => $this->active,
        'alamat_rumah' => $this->alamat_rumah,
        'ikut_event' => $this->ikut_event,
        'has_indikator' => $this->has_indikator,
        'operasional_usaha' => $this->operasional_usaha,
      ];
      $data['produks'] = $this->produks ? $this->produks->map(function ($item) {
        return new NewProductResource($item);
      }) : null;


      return $data;
    }
}
