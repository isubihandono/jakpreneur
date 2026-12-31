<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaIndikatorResource extends JsonResource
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
      // 'registrasi_id' => $this->registrasi_id,
      'nik' => $this->nik,
      // 'kk' => $this->kk,
      'email' => $this->email,
      'ponsel' => $this->ponsel,
      'nama' => $this->nama,
      // 'jenis_kelamin' => $this->jenis_kelamin,
      // 'tempat_lahir' => $this->tempat_lahir,
      // 'tgl_lahir' => optional($this->tgl_lahir)->formatLocalized('%d %B %Y'),
      // 'agama' => $this->agama,
      // 'status_kawin' => $this->status_kawin,
      // 'status_keluarga' => $this->status_keluarga,
      // 'pendidikan' => $this->pendidikan,
      // 'pekerjaan' => $this->pekerjaan,
      // 'kewarganegaraan' => $this->kewarganegaraan,
      'alamat' => $this->alamat,
      // 'no_rt' => $this->no_rt,
      // 'no_rw' => $this->no_rw,
      // 'kelurahan'=> $this->kelurahan,
      // 'kecamatan'=> $this->kecamatan,
      // 'kabupaten'=> $this->kabupaten,
      // 'provinsi'=> $this->provinsi,
      'kelurahan' => !$this->ktp_jakarta ? ($this->ref_kelurahan()->first() ? $this->ref_kelurahan()->first()->nama : $this->kelurahan) : $this->kelurahan,
      'kecamatan' => !$this->ktp_jakarta ? ($this->ref_kecamatan()->first() ? $this->ref_kecamatan()->first()->nama : $this->kecamatan) : $this->kecamatan,
      'kabupaten' => !$this->ktp_jakarta ? ($this->ref_kabupaten()->first() ? $this->ref_kabupaten()->first()->nama : $this->kabupaten) : $this->kabupaten,
      'provinsi' => !$this->ktp_jakarta ? ($this->ref_provinsi()->first() ? $this->ref_provinsi()->first()->nama : $this->provinsi) : $this->provinsi,
      'kode_pos' => $this->kode_pos,
      // 'domisili_ktp' => $this->domisili_ktp,
      // 'domisili_alamat' => $this->domisili_alamat,
      // 'domisili_rt' => $this->domisili_rt,
      // 'domisili_rw' => $this->domisili_rw,
      // 'domisili_kelurahan' => $this->domisili_kelurahan,
      // 'domisili_kecamatan' => $this->domisili_kecamatan,
      // 'domisili_kabupaten' => $this->domisili_kabupaten,
      // 'domisili_provinsi' => $this->domisili_provinsi,
      // 'domisili_kodepos' => $this->domisili_kodepos,
      // 'filled' => $this->filled,
      'active' => $this->active,
      // 'registered_by' => $this->registered_by,
      'has_photo' => $this->has_photo,
      'photo_path' => $this->photo_path,
      'thumbnail_photo_path' => $this->thumbnail_photo_path,
      'photo' => $this->photo,
      'is_pkt' => $this->is_pkt,
      // 'can_view' => $this->can_view,
      // 'can_edit' => $this->can_edit,
      // 'can_edit_user' => $this->can_edit_user,
      // 'can_delete' => $this->can_delete,
      'kelompok_sasaran' => $this->kelompok_sasaran,
      // 'profil_kelompok_sasaran' => $this->profil_kelompok_sasaran,
      // 'pelatihan_peserta' => $this->pelatihan_peserta,
      // 'tahapan_peserta' => $this->tahapan_peserta,
      // 'tahapan_terakhir'=> $this->tahapan_terakhir,
      // 'login_terakhir' => $this->login_terakhir,
      'ktp_jakarta' => $this->ktp_jakarta,
      'skpd_id' => $this->skpd_id,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'has_profil_usaha' => $this->has_profil_usaha,
      // 'nama_usaha_peserta_profil' => $this->nama_usaha_peserta_profil,
      'is_have_usaha' => $this->is_have_usaha
    ];
    // $pengguna = $this->user;
    // $data['pengguna'] = $pengguna ? $pengguna->slug_path : null;
    $pks = $this->kelompokSasarans()->where('active', true)->first();
    if (!$pks) $pks = $this->kelompokSasarans()->orderBy('created_at', 'DESC')->first();
    $data['skpd'] = $this->skpd ? new SkpdMinResource($this->skpd) : [];
    $data['pendamping'] = optional($pks)->pendamping ? new PendampingEventResource(optional($pks)->pendamping) : [];
    $kasatpel = optional(optional($pks)->pendamping)->kasatpel;
    $data['kasatpel'] = $kasatpel ? new KasatpelEventResource($kasatpel) : [];
    // $data['tahapan_terakhir'] = optional($pks)->tahapan_terakhir;
    // $data['urutan_tahapan'] = optional($pks)->urutan_tahapan;
    // $data['urutan_tahapan_terakhir'] = optional($pks)->urutan_tahapan_terakhir;
    // $data['pendamping'] = optional($pks)->pendamping;
    $data['indikator_keberhasilan'] = IndikatorOnlyResource::collection($this->indikatorKeberhasilan);
    // $data['kasatpel'] = optional(optional($pks)->pendamping)->kasatpel;
    // $kasatpel = optional(optional($pks)->pendamping)->kasatpel;
    // if (optional($kasatpel)->sedang_digantikan) {
    //   $kasatpel = $kasatpel->plt;
    //   $kasatpel->nama = '(Plt.) ' . $kasatpel->nama;
    // }
    // $data['profil_usaha'] = $this->profilUsaha;
    // $data['kasatpel'] = $kasatpel;
    // $data['pelatihan'] = optional($pks)->pesertaPelatihans;
    // $creator = $this->register;
    // $data['creator'] = $creator ? [
    //   'name' => $creator->name,
    //   'username' => $creator->username,
    //   'email' => $creator->email,
    //   'skpd' => $creator->profil ? $creator->profil->nama_skpd : null,
    // ] : null;
    // $data['peserta_pendamping'] = $this->pesertapendamping ? [
    //   'nama_kasatpel' => $this->pesertapendamping->nama_satpel,
    //   'skpd' => $this->pesertapendamping->opd_pembina
    // ] : null;
    return $data;
  }
}
