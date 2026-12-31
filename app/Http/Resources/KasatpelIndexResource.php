<?php

namespace App\Http\Resources;

use App\Models\Kecamatan;
use Illuminate\Http\Resources\Json\JsonResource;

class KasatpelIndexResource extends JsonResource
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
        'nrk' => $this->nrk,
        'kode_skpd' => $this->kode_skpd,
        'nama' => $this->nama,
        'email' => $this->email,
        'ponsel' => $this->ponsel,
        'alamat' => $this->alamat,
        'jabatan' => $this->jabatan,
        'eselon' => $this->eselon,
        'pangkat' => $this->pangkat,
        'active' => $this->active,
        'has_photo' => $this->has_photo,
        'photo_path' => $this->photo_path,
        'thumbnail_photo_path' => $this->thumbnail_photo_path,
        'photo' => $this->photo,
        'can_view' => $this->can_view,
        'can_edit' => $this->can_edit,
        'can_delete' => $this->can_delete,
        'secret' => $this->secret,
        'nama_skpd' => $this->nama_skpd,
        'sedang_digantikan' => $this->sedang_digantikan,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
        'is_tugas' => $this->general_name,
        'kecamatan_id' => $this->kecamatan_id,
      ];
      $data['skpd'] = $this->skpd ? new SkpdResource($this->skpd) : [];

      $kec = explode(',', $this->kecamatan_id);
      $cek = Kecamatan::whereIn('id', $kec)->get();
      $data['kecamatan_name'] = $cek;
  
      return $data;
    }
}
