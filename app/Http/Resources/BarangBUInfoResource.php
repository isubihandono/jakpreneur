<?php

namespace App\Http\Resources;
use App\Models\Kecamatan;
use Illuminate\Http\Resources\Json\JsonResource;

class BarangBUInfoResource extends JsonResource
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
    // dd($this->nama_barang_detail->nama_barang);
    $data = [
      'id' => $this->id
      ,'jenis_barang' => $this->jenis_barang
      ,'nama_barang' => $this->nama_barang
      ,'kondisi_barang' => $this->kondisi_barang
      ,'type_barang' => $this->type_barang
      ,'nama_paket' => $this->nama_paket
      ,'tahun' => $this->tahun
      ,'jumlah' => $this->jumlah
      ,'kecamatan' => $this->kecamatan
      // ,'nama_penyelenggara' => $this->penyelenggara_detail->akronim
      ,'created_by' => $this->nama_admin
      ,'can_edit' => $this->can_edit
      ,'can_view' => $this->can_view
      ,'can_delete' => $this->can_delete
      ,'slug_path' => $this->slug_path
      ,'harga' => $this->nominal
    ];
    $kec = explode(',', $this->kecamatan);
    $cek = Kecamatan::whereIn('id', $kec)->get();
    $data['kecamatan_name'] = $cek;

    return $data;
   }
}


?>
