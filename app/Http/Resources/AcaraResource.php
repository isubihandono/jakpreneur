<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AcaraResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {
    // return parent::toArray($request);

    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'nama_event' => $this->nama_event,
      'nama_penyelenggara' => $this->nama_penyelenggara,
      'penyelenggara' => $this->penyelenggara_detail,
      'pendaftaran_mulai' => $this->pendaftaran_mulai,
      'pendaftaran_selesai' => $this->pendaftaran_selesai,
      'jadwal_pelaksanaan_mulai' => $this->jadwal_pelaksanaan_mulai,
      'jadwal_pelaksanaan_selesai' => $this->jadwal_pelaksanaan_selesai,
      'lokasi' => $this->lokasi,
      'deskripsi_event' => $this->deskripsi_event,
      'penanggung_jawab' => $this->penanggung_jawab,
      'phone_penanggung_jawab' => $this->phone_penanggung_jawab,
      'coverage_media' => $this->coverage_media,
      'kasatpel_id' => $this->kasatpel,
      'pendamping_id' => $this->pendamping,
      'image_banner' => $this->image_banner,
      'image_banner_orig' => $this->original_image_banner,
      'nama_admin' => $this->nama_admin, //nama profil admin yg create event
      // 'nama_skpd' => $this->nama_skpd,
    ];
    $data['pendamping'] = $this->pendamping ? PendampingEventResource::collection($this->pendamping_detail) : null;
    $kasatpel = $this->kasatpel_detail;
    $data['kasatpel'] = $this->kasatpel ? [
      'id' => $kasatpel->id,
      'slug_path' => $kasatpel->slug_path,
      'nrk' => $kasatpel->nrk,
      'nama' => $kasatpel->nama,
      'alamat' => $kasatpel->alamat,
      'email' => $kasatpel->email,
      'ponsel' => $kasatpel->ponsel,
      'skpd' => $kasatpel->skpd,
    ] : null;

    return $data;
  }
}
