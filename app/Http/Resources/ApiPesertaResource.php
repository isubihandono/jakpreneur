<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ApiPesertaResource extends JsonResource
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
      'registrasi_id' => $this->registrasi_id,
      'email' => $this->email,
      'ponsel' => $this->ponsel,
      'nama' => $this->nama,
      'jenis_kelamin' => $this->jenis_kelamin,
      'tempat_lahir' => $this->tempat_lahir,
      'tgl_lahir' => optional($this->tgl_lahir)->format('d M Y H:i'),
      'agama' => $this->agama,
      'status_kawin' => $this->status_kawin,
      'status_keluarga' => $this->status_keluarga,
      'pendidikan' => $this->pendidikan,
      'pekerjaan' => $this->pekerjaan,
      'kewarganegaraan' => $this->kewarganegaraan,
      'alamat' => $this->alamat,
      'no_rt' => $this->no_rt,
      'no_rw' => $this->no_rw,
      'kelurahan' => !$this->ktp_jakarta ? ($this->ref_kelurahan()->first() ? $this->ref_kelurahan()->first()->nama : $this->kelurahan) : $this->kelurahan,
      'kecamatan' => !$this->ktp_jakarta ? ($this->ref_kecamatan()->first() ? $this->ref_kecamatan()->first()->nama : $this->kecamatan) : $this->kecamatan,
      'kabupaten' => !$this->ktp_jakarta ? ($this->ref_kabupaten()->first() ? $this->ref_kabupaten()->first()->nama : $this->kabupaten) : $this->kabupaten,
      'provinsi' => !$this->ktp_jakarta ? ($this->ref_provinsi()->first() ? $this->ref_provinsi()->first()->nama : $this->provinsi) : $this->provinsi,
      'kode_pos' => $this->kode_pos,
      'domisili_ktp' => $this->domisili_ktp,
      'domisili_alamat' => $this->domisili_alamat,
      'domisili_rt' => $this->domisili_rt,
      'domisili_rw' => $this->domisili_rw,
      'domisili_kelurahan' => $this->domisili_kelurahan,
      'domisili_kecamatan' => $this->domisili_kecamatan,
      'domisili_kabupaten' => $this->domisili_kabupaten,
      'domisili_provinsi' => $this->domisili_provinsi,
      'domisili_kodepos' => $this->domisili_kodepos,
      'active' => $this->active,
      'is_pkt' => $this->is_pkt,
    ];

    return $data;
  }
}
