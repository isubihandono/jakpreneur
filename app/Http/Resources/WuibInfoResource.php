<?php

namespace App\Http\Resources;

use App\Models\Kecamatan;
use Illuminate\Http\Resources\Json\JsonResource;

class WuibInfoResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {
    // dd($this->status);
    $data = [
      'id' => $this->id,
      'nama_pelatihan' => $this->nama_pelatihan,
      'slug_path' => $this->slug_path,
      'jenis_usaha' => $this->jenis_usaha,
      'jenis_barang' => $this->jenis_barang_detail,
      'nama_barang' => $this->nama_barang,
      'kuota_peserta' => $this->kuota_peserta,
      'kuota_terpakai' => $this->kuota_terpakai,
      'angkatan_terpakai' => $this->angkatan_terpakai,
      'lokasi_pelatihan' => $this->lokasi_pelatihan,
      'lokasi_pemberkasan' => $this->lokasi_pemberkasan,
      'penanggung_jawab' => $this->penanggung_jawab,
      'ponsel_pj' => $this->ponsel_pj,
      'tanggal_mulai_pendaftaran' => $this->tanggal_mulai_pendaftaran,
      'tanggal_selesai_pendaftaran' => $this->tanggal_selesai_pendaftaran,
      'tanggal_mulai_pemberkasan' => $this->tanggal_mulai_pemberkasan,
      'tanggal_selesai_pemberkasan' => $this->tanggal_selesai_pemberkasan,
      'tanggal_mulai_pelatihan' => $this->tanggal_mulai_pelatihan,
      'tanggal_selesai_pelatihan' => $this->tanggal_selesai_pelatihan,
      'created_by' => $this->created_by,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'nama_admin' => $this->nama_admin,
      'status' => $this->status,
      'jenis_usaha_detail' => $this->jenis_usaha_detail,
      'nama_barang_detail' => $this->nama_barang_detail,
      'penanggung_jawab_det' => $this->penanggung_jawab_det,
      'file_url' => $this->file_url,
      'file_name' => $this->file_name,
      'file_size' => $this->file_size,
      'file_viewer' => $this->file_viewer,
      'thumbnail_image_path' => $this->thumbnail_image_path,
      'image_banner' => $this->image_banner,
      'kecamatan' => $this->kecamatan
    ];

      $kec = explode(',', $this->kecamatan);
      $cek = Kecamatan::whereIn('id', $kec)->get();
      $data['kecamatan_name'] = $cek;
    return $data;
  }
}
