<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class BantuanUsahaInfoResource extends JsonResource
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
      'id' => $this->id
      ,'tahun' => $this->tahun
      ,'nama_penyelenggara' => $this->penyelenggara_detail->akronim
      // ,'lokasi_pelatihan' => $this->pelatihan_detail->lokasi
      // ,'mulai' => $this->pelatihan_detail->berkas_mulai
      // ,'selesai' => $this->pelatihan_detail->berkas_selesai
      ,'kode_bantuan_usaha' => $this->kode_bantuan_usaha
      // ,'jenis_barang' => $this->jenis_barang_detail->nama
       ,'kecamatan' => $this->kecamtan
       ,'nama_barang' => $this->nama_barang_detail['nama_barang']
       ,'jumlah' => $this->jumlah
      ,'created_by' => $this->nama_admin
      ,'can_add_peserta' => $this->can_add_peserta
      ,'can_edit' => $this->can_edit
      ,'can_view' => $this->can_view
      ,'can_delete' => $this->can_delete
      ,'slug_path' => $this->slug_path
      ];
    return $data;
   }
}


?>
