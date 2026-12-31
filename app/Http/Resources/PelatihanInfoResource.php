<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PelatihanInfoResource extends JsonResource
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
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      // 'jenis_pelatihan_id' => $this->jenis_pelatihan_id,
      // 'pelatihan_dokumen_id' => $this->pelatihan_dokumen_id,
      'lokasi' => $this->lokasi,
      'nama' => $this->nama,
      'keterangan' => $this->keterangan,
      'berkas_mulai' => $this->berkas_mulai,
      'berkas_selesai' => $this->berkas_selesai,
      'berkas_lokasi' => $this->berkas_lokasi,
      'berkas_keterangan' => $this->berkas_keterangan,
      // 'skpd_id' => $this->skpd_id,
      // 'jenis_usaha_id' => $this->jenis_usaha_id,
      // 'validator' => $this->validator,
      'active' => $this->active,
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'total_kuota' => $this->total_kuota,
      'total_peserta' => $this->total_peserta,
      'sisa_kuota_aktif' => $this->sisa_kuota_aktif,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      // 'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'image_banner_url' => $this->url_image_baner,
      'image_baner' => $this->image_banner,
      'image_banner_image_path' => $this->image_banner_path,
      'image_banner_thumbnail_path' => $this->thumbnail_image_path,
      'has_image_banner' => $this->has_image_banner,
      
    ];
    // $jadwal_aktif = $this->angkatans()->whereDate('mulai', '>', \Carbon\Carbon::now()->format('Y-m-d H:i:s'))->get();
    // $data['jadwal_aktif']=$jadwal_aktif ? $jadwal_aktif->map(function($item){
    //   return [
    //     'id' => $item->id,
    //     'slug_path' => $item->slug_path,
    //     'nama' => $item->nama,
    //     'keterangan' => $item->keterangan,
    //     'active' => $item->active,
    //     'mulai' => optional($item->mulai)->format('d M Y H:i'),
    //     'selesai' => optional($item->selesai)->format('d M Y H:i'),
    //     'kuota' => $item->kuota,
    //     'sisa_kuota' => $item->sisa_kuota,
    //     'sum_peserta' => $item->sum_peserta,
    //   ];
    // }):null ;
    $data['skpd'] = $this->skpd ? new SkpdResource($this->skpd) : null;
    // $data['jenis_usaha'] = $this->jenisUsaha ? $this->jenisUsaha->toArray() : null;
    // $data['jenis'] = $this->jenis ? $this->jenis->toArray() : [];
    // $data['dokumen'] = $this->dokumen ? $this->dokumen->toArray() : [];
    // $ks = $this->kelompokSasarans()->first();
    // $data['kelompok_sasaran'] = $ks ? $ks->id : null;
    // $data['dokumen'] = $ks ? $ks->ceklisDokumen : null;
    // $data['verifikator'] = $ks ? $ks->verifikator : null;
    // $data['kelompok_sasaran'] = $this->kelompokSasarans ? $this->kelompokSasarans->pluck('id')->toArray() : [];
    return $data;
  }
}
