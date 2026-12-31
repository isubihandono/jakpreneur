<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaRekrutmenResource extends JsonResource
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
      'nama' => $this->nama,
      'email' => $this->email,
      'ponsel' => $this->ponsel,
      'status' => $this->status,
      'catatan' => $this->catatan,
      'rekrutmen_tahapan_id' => $this->rekrutmen_tahapan_id,
      'lulus' => $this->lulus,
      'penilai_id' => $this->penilai_id,
      'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
    ];
    $data['tahapan'] = $this->tahapan ? [
      'id' => $this->tahapan->id,
      'slug_path' => $this->tahapan->slug_path,
      'nama' => $this->tahapan->nama,
      'tgl_mulai' => $this->tahapan->tgl_mulai->format('Y-m-d H:i:s'),
      'tgl_selesai' => $this->tahapan->tgl_selesai->format('Y-m-d H:i:s'),
      'tgl_pengumuman' => $this->tahapan->tgl_pengumuman->format('Y-m-d H:i:s'),
      'aktif' => $this->tahapan->aktif,
      'has_upload' => $this->tahapan->has_upload
    ] : null;

    $data['seleksi'] = $this->seleksi ? [
      'id' => $this->seleksi->id,
      'slug_path' => $this->seleksi->slug_path,
      'nama' => $this->seleksi->nama,
      'nama_skpd' => $this->seleksi->nama_skpd,
    ] : null;

    $user = $this->pendaftar;
    $profil = optional($user)->profil;
    $data['partisipan'] =  $profil ? [
      'slug_path' => $profil->slug_path,
      'photo' => $profil->photo,
      'nama' => $profil->nama,
      'nik' => $profil->nik,
      'kecamatan' => $profil->kecamatan,
      'email' => $profil->email,
      'ponsel' => $profil->ponsel,
    ] : null;
    $berkas = $profil ? $profil->berkas()->actives()->get() : null;
    $data['berkas'] = $berkas ? $berkas->map(function($file){
      return [
        'nama' => $file->nama,
        'file_url' => $file->file_url,
        'file_name' => $file->file_name,
        'file_size' => $file->file_size,
        'jenis' => $file->jenis ? $file->jenis->nama : null,
      ];
    }) : null;

    return $data;
  }
}
