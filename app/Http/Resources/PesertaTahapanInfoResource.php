<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaTahapanInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
    // $pendamping = optional($this->pesertaKelompokSasaran)->pendamping;
    // $kasatpel = optional($pendamping)->kasatpel;
    // if (optional($kasatpel)->sedang_digantikan) {
    //   $kasatpel = $kasatpel->plt;
    //   $kasatpel->nama = '(Plt.) '. $kasatpel->nama;
    // }
    // $validator = optional($this->validator)->profil;
    // $verifikator = optional($this->verifikator)->profil;
    // $pelatihan = optional($this->pesertaKelompokSasaran)->pesertaPelatihans;
    // $pelatihan_kolaborasi = optional($this->pesertaKelompokSasaran)->pesertaPelatihanKolabs;
    $data = [
      'id' => $this->id,
      'peserta_id' => $this->peserta_id,
      'peserta_kelompok_sasaran_id' => $this->peserta_kelompok_sasaran_id,
      'tahapan_id' => $this->tahapan_id,
      'active' => $this->active,
      'status' => $this->status,
      'status_verifikasi' => $this->status_verifikasi,
      'status_validasi' => $this->status_validasi,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'slug_path' => $this->slug_path,
      'selesai' => $this->selesai,
      'tgl_verifikasi' => optional($this->tgl_verifikasi)->format('d M Y H:i'),
      'catatan_verifikasi' => $this->catatan_verifikasi,
      'verified_by' => $this->verified_by,
      'tgl_validasi' => optional($this->tgl_validasi)->format('d M Y H:i'),
      'catatan_validasi' => $this->catatan_validasi,
      'validated_by' => $this->validated_by,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'created_at_original' => optional($this->created_at)->format('Y-m-d H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      // 'verifikator' => $verifikator ? [
      //   'id' => $verifikator->id,
      //   'slug_path' => $verifikator->slug_path,
      //   'idphl' => $verifikator->idphl,
      //   'nama' => $verifikator->nama,
      //   'email' => $verifikator->email,
      //   'ponsel' => $verifikator->ponsel,
      // ] : [],
      // 'validator' => $validator ? [
      //   'id' => $validator->id,
      //   'slug_path' => $validator->slug_path,
      //   'nrk' => $validator->nrk,
      //   'nama' => $validator->nama,
      //   'email' => $validator->email,
      //   'ponsel' => $validator->ponsel,
      // ] : [],
      // 'pendamping' => $pendamping ? [
      //   'id' => $pendamping->id,
      //   'slug_path' => $pendamping->slug_path,
      //   'idphl' => $pendamping->idphl,
      //   'nama' => $pendamping->nama,
      //   'email' => $pendamping->email,
      //   'ponsel' => $pendamping->ponsel,
      // ] : [],
      // 'kasatpel' => $kasatpel ? [
      //   'id' => $kasatpel->id,
      //   'slug_path' => $kasatpel->slug_path,
      //   'nrk' => $kasatpel->nrk,
      //   'nama' => $kasatpel->nama,
      //   'email' => $kasatpel->email,
      //   'ponsel' => $kasatpel->ponsel,
      // ] : [],
      'peserta' => $this->profilPeserta ? [
        'id' => $this->profilPeserta->id,
        'slug_path' => $this->profilPeserta->slug_path,
        'nik' => $this->profilPeserta->nik,
        'nama' => $this->profilPeserta->nama,
        'email' => $this->profilPeserta->email,
        'ponsel' => $this->profilPeserta->ponsel,
        'alamat' => $this->profilPeserta->alamat,
        'kecamatan' => $this->profilPeserta->kecamatan,
      ] : [],
      // 'kelompok_sasaran' => $this->pesertaKelompokSasaran ? [
      //   'id' => $this->pesertaKelompokSasaran->id,
      //   'slug_path' => $this->pesertaKelompokSasaran->slug_path,
      //   'periode' => $this->pesertaKelompokSasaran->periode,
      //   'active' => $this->pesertaKelompokSasaran->active,
      //   'status' => $this->pesertaKelompokSasaran->status,
      //   'nama' => optional($this->pesertaKelompokSasaran->kelompokSasaran)->nama,
      //   'keterangan' => optional($this->pesertaKelompokSasaran->kelompokSasaran)->keterangan,
      // ] : [],
    ];
    $data['tahapan'] = $this->tahapan ? $this->tahapan->toArray() : [];
    // $data['pelatihan'] = $pelatihan ? [
    //   'pelatihan'=>$pelatihan->pelatihan,
    //   'angkatan'=>$pelatihan->angkatan
    // ] : null;
    // $data['pelatihan_kolaborasi'] = $pelatihan_kolaborasi ? $pelatihan_kolaborasi : null;
    // $aktifitas = $this->realisasi ? $this->realisasi->map(function($item) {
    //   $baru = [
    //     'rencana'=>$item->rencana,
    //     'realisasi'=>$item->realisasi,
    //     'status'=>$item->status, //Belum Mulai, Berproses, Selesai (selesai->true)
    //     'keterangan'=>$item->keterangan,
    //     'selesai'=>$item->selesai,
    //     'nama_aktifitas'=>$item->nama_aktifitas,
    //     'penjelasan'=>$item->penjelasan, //penjelasan dari aktifitas
    //   ];
    //   return $baru;
    // }) : null;
    // $data['aktifitas'] = $aktifitas;

    return $data;
    }
}
