<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PelatihanKolaborasiAkanResource extends JsonResource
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
      // 'peserta_id' => $this->peserta_id,
      'nama_penyelenggara' => $this->nama_penyelenggara,
      'nama_pelatihan' => $this->nama_pelatihan,
      'lokasi_pelatihan' => $this->lokasi_pelatihan,
      'keterangan_pelatihan' => $this->keterangan_pelatihan,
      'tanggal_pelatihan' => $this->tanggal_pelatihan,
      'tanggal_pelatihan_selesai' => $this->tanggal_pelatihan_selesai,
      'jumlah_kuota' => $this->jumlah_kuota,
      'sisa_kuota' => $this->sisa_kuota,
      'created_by' => $this->created_by,
      'skpd_id' => $this->skpd_id,
      'is_pelatihan_ksbb' => $this->is_pelatihan_ksbb,
      // 'id_pelatihan_ksbb' => $this->id_pelatihan_ksbb,
      // 'phone' => $this->phone,
      // 'link_pendaftaran' => $this->link_pendaftaran,

      // 'can_edit' => $this->can_edit,
      // 'can_delete' => $this->can_delete,
      // 'is_selected' => $this->is_selected,
      'penyelenggara_detail' => $this->penyelenggara_detail,
      // 'status' => $this->status,
      // 'verifikasi_jumlah_peserta_pendamping' => $this->verifikasi_jumlah_peserta_pendamping,
      // 'validasi_jumlah_peserta_kasatpel' => $this->validasi_jumlah_peserta_kasatpel,
      // 'belum_validasi_jumlah_peserta' => $this->belum_validasi_jumlah_peserta,
      // 'jumlah_peserta_ditolak' => $this->jumlah_peserta_ditolak,
      'poster_url' => $this->url_poster,
      'poster' => $this->poster,
      // 'original_image' => $this->original_image,
      'poster_image_path' => $this->poster_image_path,
      'poster_thumbnail_path' => $this->thumbnail_image_path,

      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),

      'skpd' => new SkpdResource($this->skpd),
      'details' => $this->pelatihanKolaboratorDetails,

    ];
    return $data;
  }
}
