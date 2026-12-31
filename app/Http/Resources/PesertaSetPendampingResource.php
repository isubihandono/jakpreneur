<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaSetPendampingResource extends JsonResource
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
        'email' => $this->email,
        'ponsel' => $this->ponsel,
        'nama' => $this->nama,
        'alamat' => $this->alamat,
        'no_rt' => $this->no_rt,
        'no_rw' => $this->no_rw,
        'kelurahan' => !$this->ktp_jakarta ? ($this->ref_kelurahan()->first() ? $this->ref_kelurahan()->first()->nama : $this->kelurahan) : $this->kelurahan,
        'kecamatan' => !$this->ktp_jakarta ? ($this->ref_kecamatan()->first() ? $this->ref_kecamatan()->first()->nama : $this->kecamatan) : $this->kecamatan,
        'kabupaten' => !$this->ktp_jakarta ? ($this->ref_kabupaten()->first() ? $this->ref_kabupaten()->first()->nama : $this->kabupaten) : $this->kabupaten,
        'photo' => $this->photo,
        'can_view' => $this->can_view,
        'can_edit' => $this->can_edit,
        'can_edit_user' => $this->can_edit_user,
        'can_delete' => $this->can_delete,
        'active' => $this->active,
        'kelompok_sasaran' => $this->kelompok_sasaran,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'login_terakhir' => $this->login_terakhir,
        'ktp_jakarta' => $this->ktp_jakarta,
        'is_have_usaha' => $this->is_have_usaha,
    ];
      $pengguna = $this->user;
      $data['pengguna'] = $pengguna ? $pengguna->slug_path : null;
      $data['skpd'] = $this->skpd ? new SkpdMinResource($this->skpd) : null;
      if($this->profilUsaha->count() != 0) {
        $data['profil_usaha'] = new ProfilUsahaOnlyResource($this->profilUsaha()->latest('id')->first());
      } else {
        if(isset($this->user->UserprofilUsaha) && $this->user->UserprofilUsaha->count() != 0) {
          $data['profil_usaha'] = new UserProfilUsahaResource($this->user->UserprofilUsaha->sortByDesc('id')->first());
        } else {
          $data['profil_usaha'] = null;
        }
      }
      $data['wilayah_pendamping'] = [
        'kecamatan' => $this->wil_kec,
        'kabupaten' => $this->wil_kab,
      ];

      return $data;
    }
}
