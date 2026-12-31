<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaPelatihanResource extends JsonResource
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
      'nama_pelatihan' => $this->nama_pelatihan,
      'tanggal_pelatihan_selesai' => $this->tanggal_pelatihan_selesai,
      'keterangan_pelatihan' => $this->keterangan_pelatihan,
      'peserta_id' => $this->peserta_id,
      'nama_penanggung_jawab' => $this->nama_penanggung_jawab,
      'pelatihan_id' => $this->pelatihan_id,
      'pelatihan_angkatan_id' => $this->pelatihan_angkatan_id,
      'peserta_kelompok_sasaran_id' => $this->peserta_kelompok_sasaran_id,
      'penilaian' => $this->penilaian,
      'status' => $this->status,
      'tgl_verifikasi' => optional($this->tgl_verifikasi)->format('d M Y H:i'),
      'verified_by' => $this->verified_by,
      'catatan_verifikasi' => $this->catatan_verifikasi,
      'tgl_validasi' => optional($this->tgl_validasi)->format('d M Y H:i'),
      'validated_by' => $this->validated_by,
      'catatan_validasi' => $this->catatan_validasi,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'can_verify' => $this->can_verify,
    ];
    // $data['peserta'] = $this->profilPeserta ? $this->profilPeserta->toArray():[];
    // $data['nik'] = $this->profilPeserta->nik;
    // $data['nama'] = $this->profilPeserta->nama;
    $data['peserta'] = $this->profilPeserta ? [
      'id' => $this->profilPeserta->id,
      'slug_path' => $this->profilPeserta->slug_path,
      'nik' => $this->profilPeserta->nik,
      'kk' => $this->profilPeserta->kk,
      'email' => $this->profilPeserta->email,
      'ponsel' => $this->profilPeserta->ponsel,
      'nama' => $this->profilPeserta->nama,
      'alamat' => $this->profilPeserta->alamat,
      'kecamatan' => $this->profilPeserta->kecamatan,
      'domisili_ktp' => $this->profilPeserta->domisili_ktp,
      'domisili_alamat' => $this->profilPeserta->domisili_alamat,
      'domisili_kecamatan' => $this->profilPeserta->domisili_kecamatan,
      'photo' => $this->profilPeserta->photo,
    ] : null;
    $data['pelatihan'] = $this->pelatihan ? $this->pelatihan->toArray() : null;
    $data['angkatan'] = $this->angkatan ? $this->angkatan->toArray() : null;
    $data['berkas'] = $this->berkasPendaftaran ? $this->berkasPendaftaran->toArray() : null;
    $data['absensi'] = $this->absensi ? $this->absensi->toArray() : null;
    $data['tahapan'] = $this->pesertaTahapan ? $this->pesertaTahapan->toArray() : null;
    $pks = $this->pesertaKelompokSasaran;
    $ks = optional($pks)->kelompokSasaran;
    $data['kelompok_sasaran'] = $ks ? [
      'id' => $pks->id,
      'slug_path' => $pks->slug_path,
      'nama' => $ks->nama,
    ] : null;
    $data['petugas_pendamping'] = optional($pks)->pendamping;
    if ($this->pesertaTahapan) {
      foreach ($this->pesertaTahapan as $value) {
        $tahapan[] = $value['tahapan'];
      }
      if (!empty($tahapan)) {
        $data['tahapan'] = max($tahapan);
      }
    } else {
      $data['tahapan'] = null;
    }

    return $data;
  }
}
