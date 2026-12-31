<?php

namespace App\Http\Resources;

use App\Models\GeneralReferensi;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;


class ProdukUsahaResource extends JsonResource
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
        'thumbnail_image_url' => $this->foto->first()->image_url_large,
        // 'poto' => $this->foto->where('filename', '!=', null)->first(),
        // 'thumbnail_image_url' => $this->thumbnail_image_url,
        ];

      $status = $this->produkKurasi ? $this->produkKurasi->pesertaKurasi : null;
      $sttts = $status ? $status->where('kurasi_id', $this->kurasi_id)->where('peserta_id', $status->peserta_id)->first() : null;
      $status_produk = $sttts ? $this->produkKurasi->where('peserta_kurasi_id', $sttts->id)->where('produk_id', $this->id)->first() : null;
      $data['status_code'] = null;
      $data['status_kurasi'] = null;
      $data['detail'] = [];
      if($status && $status_produk) {
        $data['status_code'] = $status_produk->status_kurasi;
        if ($status_produk) {
          $refStatus = GeneralReferensi::where('jenis_referensi', 20)->where('code', $status_produk->status_kurasi)->first();
          $data['status_kurasi'] = $refStatus ? $refStatus->nama : null;
          $data['detail'] = $status_produk ? [
            'tgl_kurasi' => $status_produk->tgl_kurasi,
            'nilai_akhir' => $status_produk->nilai_akhir,
          ] : [];
        }
      }

      $photos = $this->has_photo ? $this->verified_photos : collect([]);
      $data['photos'] = !$photos->isEmpty() ? FotoProdukUsahaResource::collection($photos) : [];

      $data['image'] = null;
      if (!$photos->isEmpty() && $photos->first()->image_url_large) {
        $exist = Storage::exists($photos->first()->image_url_large);
        $image = $exist ? $this->image_url_original : image_template_url('large', '/images/placeholder-box.png');
        $data['image'] = $image;
      }


      // if($this->has_gambar) {
      //   $image_path = str_replace(storage_path() . '/app', '', $this->gambar[0]->getPath());
      //   $exist = Storage::exists($image_path);
      //   $large = $exist ? image_template_url('large', $image_path) : image_template_url('large', '/images/placeholder.png');
      // }
      // $data['image'] = $this->has_gambar ? $large : [];


      // $data['image'] = !$photos->isEmpty() ? $photos->first()->image_url_large : [];
      $data['has_diskon'] = (bool)$this->harga_diskon;
      $data['profil_usaha'] = $this->profilUsaha ? [
        'id' => $this->profilUsaha->id,
        'nama' => $this->profilUsaha->nama_komersil,
      ] : null;

      return $data;
    }
}
