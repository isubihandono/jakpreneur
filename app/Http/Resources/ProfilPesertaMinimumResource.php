<?php

namespace App\Http\Resources;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfilPesertaMinimumResource extends JsonResource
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
      'nik' => $this->nik,
      'kk' => $this->kk,
      'email' => $this->email,
      'ponsel' => $this->ponsel,
      'nama' => $this->nama,
      'jenis_kelamin' => $this->jenis_kelamin,
      'tempat_lahir' => $this->tempat_lahir,
      'tgl_lahir' => optional($this->tgl_lahir)->formatLocalized('%d %B %Y'),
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
      'provinsi_' => !$this->ktp_jakarta ? ($this->ref_provinsi()->first() ? $this->formatWilayah($this->ref_provinsi()->first()) : $this->provinsi) : $this->provinsi,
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
      'has_photo' => $this->has_photo,
      'photo_path' => $this->photo_path,
      'thumbnail_photo_path' => $this->thumbnail_photo_path,
      'photo' => $this->photo,
      'ktp_jakarta' => $this->ktp_jakarta,
      'is_verified' => $this->is_verified,
      'npwp' => $this->npwp,
    ];
    $pks = $this->kelompokSasarans()->where('active', true)->first();
    if (!$pks) $pks = $this->kelompokSasarans()->orderBy('created_at', 'DESC')->first();
    $data['pendamping'] = optional($pks)->pendamping ? [
      'id' => optional($pks)->pendamping->id,
      'idphl' => optional($pks)->pendamping->idphl,
      'nama' => optional($pks)->pendamping->nama
    ] : null;
    $data['pks_slug'] = $pks ? $pks->slug_path : null;
    $data['same_number'] = DB::connection(config('database.replica'))->table('profil_peserta')->where('ponsel', $this->ponsel)->where('active', 1)->count();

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
