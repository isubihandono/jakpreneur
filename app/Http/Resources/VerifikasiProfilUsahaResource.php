<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;
class VerifikasiProfilUsahaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
      setlocale(LC_ALL, 'IND');
      return [
        'id' => $this->id,
        'username' => $this->username,
        'jenis_usaha' => Str::upper($this->jenis_usaha),
        'nama_lengkap_perusahaan' => $this->nama_lengkap_perusahaan,
        'modal_usaha' => 'Rp ' . number_format($this->modal_usaha, 0, ',' , '.'),
        'mulai_beroperasi' => Carbon::parse($this->mulai_beroperasi)->formatLocalized('%d %B %Y'),
        'user_id' => $this->user_id,
        'verifikasi' => $this->verifikasi,
        'nama_peserta' => $this->name,
        'user_profil_id' => $this->profil_id,
        'kategori_pelatihan' => $this->kategori_pelatihan ?? null,
        'nama_pelatihan' => $this->nama_pelatihan ?? null,
      ];
      // return parent::toArray($request);
      // $data = [
      //   'id' => $this->id,
      //   'slug_path' => $this->slug_path,
      //   'nama_produk' => $this->nama_produk,
      //   'keterangan' => $this->keterangan,
      //   'harga_min' => $this->harga_min,
      //   'harga_max' => $this->harga_max,
      //   'harga_diskon' => $this->harga_diskon,
      //   'diskon' => $this->diskon,
      //   'diskon_value' => $this->fielddiskon,
      //   'published' => $this->published,
      //   'publish_note' => $this->publish_note,
      //   'created_at' => optional($this->created_at)->format('d M Y H:i'),
      //   'kategori_pemasaran' => $this->kategori_pemasaran,
      //   'kategori_pemasaran_detail' => $this->kategori_pemasaran_detail,
      // ];
      // $data['peserta'] = $this->peserta ? [
      //   'slug_path' => $this->peserta->slug_path,
      //   'id' => $this->peserta->id,
      //   'nik' => $this->peserta->nik,
      //   'nama' => $this->peserta->nama
      // ] : [];
      // $data['images'] = $this->has_gambar ? $this->gambar->map(function ($item) {
      //   $image_path = str_replace(storage_path() . '/app', '', $item->getPath());
      //   $exist = Storage::exists($image_path);
      //   return [
      //     'id' => $item->id,
      //     'image' => $exist ? image_template_url('large', $image_path) : image_template_url('large', '/images/placeholder-box.png')
      //   ];
      // }) : [];
      // // $data['profil_usaha'] = $this->pesertaProfilUsaha ? $this->pesertaProfilUsaha->nama_usaha : '-';
      // $data['profil_usaha'] = $this->pesertaProfilUsaha ? new ProfilUsahaOnlyResource($this->pesertaProfilUsaha) : '-';
      // return $data;
    }
}
