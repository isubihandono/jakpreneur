<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KatalogResource extends JsonResource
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
      'nama_produk' => $this->nama_produk,
      'keterangan' => $this->keterangan,
      // 'alamat' => $this->alamat,
      // 'telp' => $this->telp,
      'harga_asli' => $this->harga_asli,
      // 'harga_max' => $this->harga_max,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      // 'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      // 'website' => $this->website,
      'published' => $this->published,
      'harga_diskon' => $this->harga_diskon,
      'diskon' => $this->diskon_persen,
      // 'harga_diskon' => $this->harga_diskon,
       'published_by' => $this->published_by,
       'publish_note' => $this->publish_note,
       'poto' => $this->foto->where('filename', '!=', null)->first(),
       'image' => $this->image,
       'deskripsi' => $this->deskripsi,
        // 'status' => $this->status,
        // 'profil_usaha' => $this->profilUsaha ? new UserProfilUsahaMinResource($this->profilUsaha) : null,
    ];
    if($this->has_gambar) {
      $image_path = str_replace(storage_path() . '/app', '', $this->gambar[0]->getPath());
      $exist = Storage::exists($image_path);
      $large = $exist ? image_template_url('large', $image_path) : image_template_url('large', '/images/placeholder.png');
    }
    // $data['image'] = null;
    $data['image'] = $this->has_gambar ? $large : [];
    $data['detail_toko'] = new ProfilUsahaOnlyResource($this->pesertaProfilUsaha);
    $photos = $this->has_photo ? $this->verified_photos : [];
    // $photos = $this->has_photo ? $this->verified_photos : collect([]);
    $data['photos'] = !$photos->isEmpty() ? FotoProdukUsahaResource::collection($photos) : [];
    $data['image'] = !$photos->isEmpty() ? $photos->first()->image_url : [];
    $data['has_diskon'] = (bool)$this->harga_diskon;


    $data['categories'] = $this->kategori_pemasaran ? $this->kategori_pemasaran_detail->map(function($item) {
      return [
        'name' => $item->nama,
        'color' => $item->description,
        'code' => $item->code
      ];
    }) : [];
    $data['peserta'] = $this->peserta ? [
      'slug_path' => $this->peserta->slug_path,
      'has_photo' => $this->peserta->has_photo,
      'photo' => $this->peserta->has_photo ? $this->peserta->thumbnail_photo_path : image_template_url('large', '/assets/jakpreneur/logo-jakpreneur-box.png'),
      'nama' => $this->peserta->nama,
      'skpd' => new ApiSkpdResource($this->peserta->skpd)
      ] : null;

    // $perizinan = $this->peserta->perizinan()->where('peserta_id', $this->peserta_id)->orderBy('created_at', 'DESC')->first();
    // $jenis_perizinan = $perizinan ? $perizinan->jenisPerizinan()->where('id', $perizinan->jenis_perizinan_id)->first() : null;

    // $data['peserta']['perizinan'] = $perizinan ? [
    //   'nama_usaha' => $perizinan ? $perizinan->nama_usaha : null,
    //   'alamat_usaha' => $perizinan ? $perizinan->alamat_usaha : null,
    //   'jenis_perizinan' => $jenis_perizinan ? [
    //     'kode' => $jenis_perizinan->kode,
    //     'nama' => $jenis_perizinan->nama,
    //   ] : null
    // ] : null;

    // if(auth()->user() && auth()->user()->is_super_admin) {
    //   if($perizinan) {
    //     $data['peserta']['perizinan']['nomor_izin'] = $perizinan->nomor ?? null;
    //   }
    //   $data['peserta']['nik'] = $this->peserta->nik;
    //   $data['peserta']['alamat'] = $this->peserta->alamat;
    //   $data['peserta']['ponsel'] = $this->peserta->ponsel;
    //   $data['peserta']['email'] = $this->peserta->email;
    // }

    $data['profil_usaha'] = new ProfilUsahaDetailWilayahResource($this->pesertaProfilUsaha);
    $data['kategori_pemasaran_detail'] = $this->kategori_pemasaran_detail;
    $data['categories'] = $this->kategori_pemasaran ? $this->kategori_pemasaran_detail->map(function ($item) {
      return [
        'name' => $item->nama,
        'color' => $item->description,
        'code' => $item->code
      ];
    }) : [];
    
    return $data;
  }
}