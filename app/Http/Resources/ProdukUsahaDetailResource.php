<?php

namespace App\Http\Resources;

use App\Models\GeneralReferensi;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class ProdukUsahaDetailResource extends JsonResource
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
      'slug_path' => $this->slug_path,
      'id' => $this->id,
      'nama_produk' => $this->nama_produk,
      
      'harga_asli' => $this->harga_asli,
      'harga_diskon' => $this->harga_diskon,
      'diskon_persen' => $this->diskon_persen,
      'deskripsi' => $this->deskripsi,
      'status' => $this->status,
      //  'status_code' => $this->produkKurasi ? $this->produkKurasi->status_kurasi : null,
    ];

    $photos = $this->has_photo ? $this->verified_photos : collect([]);
    $data['photos'] = !$photos->isEmpty() ? FotoProdukUsahaResource::collection($photos) : [];

    $data['image'] = null;
    if (!$photos->isEmpty() && $photos->first()->image_url_large) {
      $exist = Storage::exists($photos->first()->image_url_large);
      $image = $exist ? $this->image_url_original : image_template_url('large', '/images/placeholder-box.png');
      $data['image'] = $image;
    }

    // $data['image'] = !$photos->isEmpty() ? $photos->first()->image_url_large : [];
    $data['has_diskon'] = (bool)$this->harga_diskon;
  
    $data['profil_usaha'] = $this->profilUsaha ? [
      'id' => $this->profilUsaha->id,
      'nama' => $this->profilUsaha->nama_komersil,
      'jenis_usaha' => $this->profilUsaha->jenis_usaha,
    ] : null;

    // $data['status_kurasi'] = null;
    // if ($this->produkKurasi) {
    //   $refStatus = GeneralReferensi::where('jenis_referensi', 20)->where('code', $this->produkKurasi->status_kurasi)->first();
    //   $data['status_kurasi'] = $refStatus ? $refStatus->nama : null;
    // }

    return $data;
  }
}
