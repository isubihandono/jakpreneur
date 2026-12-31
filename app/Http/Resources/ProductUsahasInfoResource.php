<?php

namespace App\Http\Resources;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductUsahasInfoResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {
    // dd($this->foto);
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'nama_produk' => $this->nama_produk,
      'harga_asli' => $this->harga_asli,
      'diskon_persen' => $this->diskon_persen,
       'poto' => $this->foto
    ];

    $data['image'] = $this->foto ? $this->foto : image_template_url('small', '/images/placeholder-box.png');
    return $data;
  }
}
