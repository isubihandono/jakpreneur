<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KurasiAkanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
      // kondisi for mobile
      if (isset($request->x_user_id)) {
        $pesertaIds = $request->x_user_id;
      } else {
        $pesertaIds = optional(auth()->user()->profil)->id;
      }

      $data = [
        'id' => $this->id,
        'slug_path' => $this->slug_path,
        'nama_kurasi' => $this->nama_kurasi,
        'penyelenggara' => $this->penyelenggara,
        'lokasi' => $this->lokasi,
        // 'pembiayaan' => $this->pembiayaan,
        // 'nama_admin' => $this->nama_admin,
        // 'nama_skpd' => $this->nama_skpd,
        // 'pendamping' => $this->pendamping,
        // 'kasatpel' => $this->kasatpel,
        'mulai' => $this->jadwal_pelaksanaan_mulai,
        'selesai' => $this->jadwal_pelaksanaan_selesai,
        'pendaftaran_mulai' => $this->jadwal_pendaftaran_mulai,
        'pendaftaran_selesai' => $this->jadwal_pendaftaran_selesai,
        'deskripsi' => $this->deskripsi,
        'pj' => $this->penanggung_jawab,
        'phone_pj' => $this->phone_penanggung_jawab,
        'active' => $this->active,

        'has_upload' => $this->has_upload,
        // 'file_url' => $this->file_url,
        // 'file_name' => $this->file_name,
        // 'file_size' => $this->file_size,
        // 'file_viewer' => $this->file_viewer,
        'image_banner_path' => $this->image_banner_path,
        'thumbnail_image_path' => $this->thumbnail_image_path,
        'image_banner' => $this->image_banner,
        'has_image_banner' => $this->has_image_banner,
        'original_image_banner' => $this->original_image_banner,
        'penyelenggara' => new SkpdCategoryResource($this->penyelenggaras),
      ];
      $data['ikut'] = $this->pesertas()
      ->where('peserta_id', $pesertaIds)
      ->where('status', '!=', 2)
      ->count() > 0 ? true : false;

      return $data;
    }
}
