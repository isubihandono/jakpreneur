<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventsListInfoResource extends JsonResource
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
        'nama_event' => $this->nama_event,
        'nama_penyelenggara' => $this->nama_penyelenggara,
        'lokasi' => $this->lokasi,
        // 'pembiayaan' => $this->pembiayaan,
        // 'nama_admin' => $this->nama_admin,
        // 'nama_skpd' => $this->nama_skpd,
        // 'pendamping' => $this->pendamping,
        // 'kasatpel' => $this->kasatpel,
        'mulai' => $this->jadwal_pelaksanaan_mulai,
        'selesai' => $this->jadwal_pelaksanaan_selesai,
        'pendaftaran_mulai' => $this->pendaftaran_mulai,
        'pendaftaran_selesai' => $this->pendaftaran_selesai,
        'deskripsi' => $this->deskripsi_event,
        'pj' => $this->penanggung_jawab,
        'phone_pj' => $this->phone_penanggung_jawab,
        'jumlah_tenan' => $this->jumlah_tenan,
        'jumlah_pengunjung' => $this->jumlah_pengunjung,
        // 'omset_per_event' => $this->omset_per_event,
        // 'jumlah_transaksi' => $this->jumlah_transaksi,
        'coverage_media' => $this->coverage_media,
        // 'created_by' => $this->created_by,
        // 'updated_by' => $this->updated_by,
        // 'is_validated' => $this->is_validated,
        // 'validated_by' => $this->validated_by,
        // 'catatan_validasi' => $this->catatan_validasi,
        // 'active' => $this->active,

        'has_upload' => $this->has_upload,
        'file_url' => $this->file_url,
        'file_name' => $this->file_name,
        'file_size' => $this->file_size,
        'file_viewer' => $this->file_viewer,
        'image_banner_path' => $this->image_banner_path,
        'thumbnail_image_path' => $this->thumbnail_image_path,
        'image_banner' => $this->image_banner,
        'has_image_banner' => $this->has_image_banner,
        'original_image_banner' => $this->original_image_banner,

        // 'stakeholders' => EventStakeholderInfoResource::collection($this->stakeholders),
        'penyelenggara' => $this->penyelenggara_detail,
        'pendamping' => $this->pendamping_detail,
      ];
        return $data;
    }
}
