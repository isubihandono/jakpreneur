<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class BantuanUsahaDetailResource extends JsonResource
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
    $data = [
      'id' => $this->id,
       'bantuan_usaha_id'  => $this->bantuan_usaha_id,
       'nik'  => $this->nik,
       'kk' => $this->kk,
       'nama' => $this->nama,
       'ponsel' => $this->ponsel,
       'nama_usaha' => $this->nama_usaha,
       'jenis_usaha' => $this->jenis_usaha,
       'alamat_usaha' => $this->profil_usaha->alamat_usaha,
       'kode_barang' => $this->kode_barang,
       'nama_pelatihan' => $this->pelatihan_detail->nama,
       'nama_barang' => $this->bantuan_detail->nama_barang,
       'tahun' => $this->bantuan_detail->tahun,
       'jenis_barang' => $this->jenis_barang_detail->nama,
       'kode_bantuan' => $this->bantuan_detail->kode_bantuan_usaha,
       'tanggal_pemberian' => $this->bantuan_detail->tanggal_pemberian,
       'mulai' => $this->pelatihan_detail->berkas_mulai,
       'selesai' => $this->pelatihan_detail->berkas_selesai,
       'lokasi' => $this->pelatihan_detail->lokasi,
       'penyelenggara' => $this->penyelenggara_detail->akronim,
       'image_fasilitas_path' => $this->bantuan_detail->image_fasilitasi_path,
       'thumbnail_image_path' => $this->bantuan_detail->thumbnail_image_path,
       'image_fasilitas' => $this->bantuan_detail->image_fasilitasi,
       'has_image_fasilitas' => $this->bantuan_detail->has_image_fasilitasi,
       'slug_path' => $this->slug_path,
       'can_edit' => $this->can_edit,
       'can_delete' => $this->can_delete,
       ];
    return $data;
   }
}


?>