<?php

  namespace App\Http\Resources;
  use Illuminate\Http\Resources\Json\JsonResource;

class KurasiPremierClassResource extends JsonResource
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
      'nik' => $this->nik,
      'nama' => $this->nama,
      'nama_perusahaan' => $this->nama_lengkap_perusahaan,
      'alamat_usaha' => $this->alamat_usaha,
      'status' => $this->status,
      'file_url' => $this->file_url,
      'file_name' => $this->file_name,
      'file_size' => $this->file_size,
      'file_viewer' => $this->file_viewer,
      'image_fasilitas_path' => $this->foto_produk_path,
      'thumbnail_image_path' => $this->thumbnail_image_path,
      'image_fasilitas' => $this->foto_produk,
      'has_image_fasilitas' => $this->has_foto_produk,
      'original_image_fasilitas' => $this->original_foto_produk,
    ];
    return $data;
   }
}


?>
