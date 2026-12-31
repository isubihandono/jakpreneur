<?php

namespace App\Http\Resources;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request)

    {
      $data = [
        'skpd_id' => $this->skpd_id,
        'id' => $this->id,
        'slug_path' => $this->slug_path,
        'nama_produk' => $this->nama_produk,
        'keterangan' => $this->keterangan,
        'harga_min' => $this->harga_asli,
        'profil_usaha_id' => $this->profil_usaha_id,
        'skpd_id' => $this->skpd_id,
        // 'harga_max' => $this->harga_asli,
        'user_id' => $this->user_id,
        'harga_diskon' => $this->harga_diskon,
        'diskon' => $this->diskon_persen,
        // 'diskon' => $this->diskon_is_manual,
        'published' => $this->published,
        'poto' => $this->foto->where('filename', '!=', null)->first(),
        
      ];
 
      if($this->has_gambar) {
        $image_path = str_replace(storage_path() . '/app', '', $this->gambar[0]->getPath());
        $exist = Storage::exists($image_path);
        $large = $exist ? image_template_url('large', $image_path) : image_template_url('large', '/images/placeholder.png');
      }
      $data['image'] = $this->has_gambar ? $large : [];
      $data['detail_toko'] = new ProfilUsahaOnlyResource($this->pesertaProfilUsaha);

      $data['categories'] = $this->kategori_pemasaran ? $this->kategori_pemasaran_detail->map(function($item) {
        return [
          'name' => $item->nama,
          'color' => $item->description,
          'code' => $item->code
        ];
      }) : [];
      return $data;
    }
}