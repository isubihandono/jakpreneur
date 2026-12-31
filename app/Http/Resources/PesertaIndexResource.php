<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaIndexResource extends JsonResource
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
        'tgl_lahir' => optional($this->tgl_lahir)->format('Y-m-d'),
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
        'profil_id' => $this->profil_id,
    ];
      $pengguna = $this->user;
      $data['pengguna'] = $pengguna ? $pengguna->slug_path : null;
      $pks = $this->kelompokSasarans()->where('active', true)->first();
      if (!$pks) $pks = $this->kelompokSasarans()->orderBy('created_at', 'DESC')->first();
      $data['skpd'] = $this->skpd ? new SkpdMinResource($this->skpd) : null;
      $pendamping = optional($pks)->pendamping;
      $data['pendamping'] = $pendamping ? new PendampingInfoResource($pendamping) : null;
      $data['has_indikator'] = count($this->indikatorKeberhasilan) > 1 ? true : false;
      $kasatpel = optional(optional($pks)->pendamping)->kasatpel;
      if (optional($kasatpel)->sedang_digantikan) {
        $kasatpel = $kasatpel->plt;
        $kasatpel->nama = '(Plt.) ' . $kasatpel->nama;
      }
      $data['kasatpel'] = $kasatpel ? new KasatpelInfoResource($kasatpel) : null;
      $pelatihan = optional($pks)->pesertaPelatihans;
      $data['pelatihan'] = $pelatihan ? new PesertaPelatihanInfoResource($pelatihan) : null;
      $data['pesertaAktifHistory'] = $this->pesertaAktifHistory()->orderBy('created_at', 'DESC')->first();
      $data['pindah_skpd'] = $this->pindahSkpd()->orderBy('created_at', 'DESC')->first();
      return $data;
    }
}
