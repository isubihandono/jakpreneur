<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaIndex2Resource extends JsonResource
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
        'u_slug_path' => $this->user ? optional($this->user)->slug_path : null,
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
        'is_verified' => $this->is_verified,
    ];
      // $pengguna = $this->user;
      // $data['pengguna'] = $pengguna ? $pengguna->slug_path : null;
      // $pks = $this->kelompokSasarans()->where('active', true)->first();
      // if (!$pks) $pks = $this->kelompokSasarans()->orderBy('created_at', 'DESC')->first();
      // $data['pks'] = $pks;
      // $data['skpd'] = $this->skpd ? new SkpdResource($this->skpd) : null;
      // $data['tahapan_terakhir'] = optional($pks)->tahapan_terakhir;
      // // $data['urutan_tahapan'] = optional($pks)->urutan_tahapan;
      // // $data['urutan_tahapan_terakhir'] = optional($pks)->urutan_tahapan_terakhir;
      // $pendamping = optional($pks)->pendamping;
      // $data['pendamping'] = $pendamping ? new PendampingInfoResource($pendamping) : null;
      // // $data['indikator_keberhasilan'] = $this->indikatorKeberhasilan;
      $data['has_indikator'] = count($this->indikatorKeberhasilan) > 1 ? true : false;
      // // // $data['kasatpel'] = optional(optional($pks)->pendamping)->kasatpel;
      // $kasatpel = optional(optional($pks)->pendamping)->kasatpel;
      // if (optional($kasatpel)->sedang_digantikan) {
      //   $kasatpel = $kasatpel->plt;
      //   $kasatpel->nama = '(Plt.) ' . $kasatpel->nama;
      // }
      // // $data['profil_usaha'] = $this->profilUsaha;
      // $data['kasatpel'] = $kasatpel ? new KasatpelInfoResource($kasatpel) : null;
      // $pelatihan = optional($pks)->pesertaPelatihans;
      // $data['pelatihan'] = $pelatihan ? new PesertaPelatihanInfoResource($pelatihan) : null;
      // // $creator = $this->register;
      // // $data['creator'] = $creator ? [
      // //   'name' => $creator->name,
      // //   'username' => $creator->username,
      // //   'email' => $creator->email,
      // //   'skpd' => $creator->profil ? $creator->profil->nama_skpd : null,
      // // ] : null;
      // // $data['peserta_pendamping'] = $this->pesertapendamping ? [
      // //   'nama_kasatpel' => $this->pesertapendamping->nama_satpel,
      // //   'skpd' => $this->pesertapendamping->opd_pembina
      // // ] : null;
      $data['pesertaAktifHistory'] = $this->pesertaAktifHistory()->orderBy('created_at', 'DESC')->first();
      // $data['profil_usaha'] = $this->profilUsaha;
      // $data['pindah_skpd'] = $this->pindahSkpd()->orderBy('created_at', 'DESC')->first();
      $data['peserta_identifkasi'] = $this->pesertaIdentifikasi()->first() ? true : false;
      return $data;
    }
}
