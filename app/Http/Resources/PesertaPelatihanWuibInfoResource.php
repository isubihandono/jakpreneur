<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaPelatihanWuibInfoResource extends JsonResource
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
        'pelatihan_wuib_id' => $this->pelatihan_wuib_id,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
        'has_upload' => $this->has_upload,
        'file_path' => $this->file_path,
        'file_name' => $this->file_name,
        'original_file' => $this->original_file
      ];
      return $data;
    }
}
