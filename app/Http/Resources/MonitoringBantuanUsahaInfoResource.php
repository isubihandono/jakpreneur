<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class MonitoringBantuanUsahaInfoResource extends JsonResource
{
  /**
   * Transform the resource into an array
   *
   * @param \Illuminate\Http\Request $request
   * @return array
   *
   */

   public function toArray($request)
   {
    // dd($this->barang->nama_barang);
    $data = [
      'nik' => $this->peserta_bantuan_usaha->nik,
      'kk' => $this->peserta_bantuan_usaha->kk,
      'nama' => $this->peserta_bantuan_usaha->nama,
      'ponsel' => $this->peserta_bantuan_usaha->ponsel,
      'nama_usaha' => $this->profil_usaha->nama_komersil,
      'jenis_usaha' => $this->profil_usaha->jenis_usaha,
      'alamat_usaha' => $this->profil_usaha->alamat_usaha ? $this->profil_usaha->alamat_usaha : 'Belum mengisi alamat usaha',
      'jenis_peralatan' => $this->jenis_bantuan->nama,
      'nama_barang' => $this->barang->nama_barang,
      'kode_barang' => $this->barang->kode_barang,
      'bantuan_usaha_id' => $this->bantuan_usaha_id,
      'nama_petugas' => $this->nama_petugas,
      'ponsel_petugas' => $this->ponsel_petugas,
      'unit_kerja' => $this->unit_kerja,
      'gelombang_monitoring' => $this->gelombang_monitoring,
      'tanggal_kunjungan' => $this->tanggal_kunjungan,
      'tanggal_pemberian' => $this->bantuan_usaha->tanggal_pemberian,
      'jumlah' => $this->jumlah,
      'slug_path' => $this->slug_path,
      'has_image' => $this->has_image_monitoring,
      'image_path' => $this->image_monitoring_path,
      'thumbnail_image' => $this->thumbnail_image_path,
      'image' => $this->image,
      'original_image' => $this->original_image,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
       ];
    return $data;
   }
}


?>