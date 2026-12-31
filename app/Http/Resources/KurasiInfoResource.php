<?php

namespace App\Http\Resources;

use App\Models\PesertaKurasiDetail;
use Illuminate\Http\Resources\Json\JsonResource;

class KurasiInfoResource extends JsonResource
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
      'nama_kurasi' => $this->nama_kurasi,
      'penyelenggara_id' => $this->penyelenggara,
      'penyelenggara' => $this->nama_penyelenggara,
      'deskripsi' => $this->deskripsi,
      // 'jenis_usaha_id' => $this->jenis_usaha_id,
      'jenis_usaha_id' => $this->jenis_usaha,
      'jadwal_pendaftaran_mulai' => $this->jadwal_pendaftaran_mulai,
      'jadwal_pendaftaran_selesai' => $this->jadwal_pendaftaran_selesai,
      'jadwal_pelaksanaan_mulai' => $this->jadwal_pelaksanaan_mulai,
      'jadwal_pelaksanaan_selesai' => $this->jadwal_pelaksanaan_selesai,
      'lokasi' => $this->lokasi,
      'penanggung_jawab' => $this->penanggung_jawab,
      'phone_penanggung_jawab' => $this->phone_penanggung_jawab,
      'kasatpel_id' => $this->kasatpel_id,
      'pendamping_id' => $this->pendamping_id,
      'created_by' => $this->created_by,
      'updated_by' => $this->updated_by,
      'jenis_kurasi' => $this->jenis_kurasi,
      'kasi_dinas' => $this->kasi_dinas,
      'pendamping_dinas' => $this->pendamping_dinas,
      'active' => $this->active,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'jumlah_peserta' => $this->jumlah_peserta,
      'jumlah_pendamping' => $this->jumlah_pendamping,
      'jumlah_kasatpel_kecamatan' => $this->jumlah_kasatpel_kecamatan,
      'jumlah_sudin' => $this->jumlah_sudin,
      'jumlah_terdaftar' => $this->jumlah_terdaftar,
      'jumlah_dinas' => $this->jumlah_dinas,
      // 'jumlah_terdaftar' => $this->jumlah_terdaftar,
      'jumlah' => $this->tes,
      'image_banner_path' => $this->image_banner_path,
      'thumbnail_image_path' => $this->thumbnail_image_path,
      'image_banner' => $this->image_banner,
      'has_image_banner' => $this->has_image_banner,
    ];

    return $data;
  }
}
