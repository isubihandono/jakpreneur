<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PelatihanWuibSudahInfoResource extends JsonResource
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
        'kk' => $this->kk,
        'nib' => $this->nib,
        'nama' => $this->nama,
        'ponsel' => $this->ponsel,
        'jenis_kelamin' => $this->jenis_kelamin,
        'tempat_lahir' => $this->tempat_lahir,
        'tgl_lahir' => $this->tgl_lahir,
        'agama' => $this->agama,
        'status_kawin' => $this->status_kawin,
        'status_keluarga' => $this->status_keluarga,
        'pendidikan' => $this->pendidikan,
        'pekerjaan' => $this->pekerjaan,
        'alamat' => $this->alamat,
        'alamat_usaha' => $this->alamat_usaha,
        'nama_usaha' => $this->nama_usaha,
        'jenis_usaha' => $this->jenis_usaha,
        'skpd_pembina' => $this->skpd_pembina,
        'pelatihan_wuib_id' => $this->pelatihan_wuib_id,
        'terdaftar_pkt' => $this->terdaftar_pkt,
        'profil_usaha_id' => $this->profil_usaha_id,
        'is_validated' => $this->is_validated,
        'ikut_pelatihan' => $this->ikut_pelatihan,
        'slug_path' => $this->slug_path,
        'validated_by' => $this->validated_by,
        'pelatihan_wuib_angkatan_id' => $this->pelatihan_wuib_angkatan_id,
        'pelatihan' => new PelatihanWuibAkanInfoResource($this->pelatihanwuib),
        'tanggal_mulai_pemberkasan' => $this->tanggal_mulai_pemberkasan,
        'tanggal_selesai_pemberkasan' => $this->tanggal_selesai_pemberkasan,
        'tanggal_mulai_pelatihan' => $this->tanggal_mulai_pelatihan,
        'tanggal_selesai_pelatihan' => $this->tanggal_selesai_pelatihan,
        'penanggung_jawab' => $this->penanggung_jawab,
        'ponsel_pj' => $this->ponsel_pj,
        'penyelenggara' => $this->penyelenggara
      ];
        return $data;
    }
}