<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventsIndexResource extends JsonResource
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
        'pembiayaan' => $this->pembiayaan,
        'nama_admin' => $this->nama_admin,
        'nama_skpd' => $this->nama_skpd,
        'pendamping' => $this->pendamping,
        'kasatpel' => $this->kasatpel,
        'jadwal_pelaksanaan_mulai' => $this->jadwal_pelaksanaan_mulai,
        'jadwal_pelaksanaan_selesai' => $this->jadwal_pelaksanaan_selesai,
        'deskripsi_event' => $this->deskripsi_event,
        'penanggung_jawab' => $this->penanggung_jawab,
        'phone_penanggung_jawab' => $this->phone_penanggung_jawab,
        'jumlah_tenan' => $this->jumlah_tenan,
        'jumlah_pengunjung' => $this->jumlah_pengunjung,
        'omset_per_event' => $this->omset_per_event,
        'jumlah_transaksi' => $this->jumlah_transaksi,
        'coverage_media' => $this->coverage_media,
        'created_by' => $this->created_by,
        'updated_by' => $this->updated_by,
        'is_validated' => $this->is_validated,
        'validated_by' => $this->validated_by,
        'catatan_validasi' => $this->catatan_validasi,
        'active' => $this->active,
      ];
        return $data;
    }
}
