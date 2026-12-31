<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventsInfoResource extends JsonResource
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
    // dd($this);
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'nama_event' => $this->nama_event,
      'jenis_pemasaran_id' => $this->jenis_pemasaran_id,
      'jenis_pemasaran_nama' => $this->nama,
      'nama_penyelenggara' => $this->nama_penyelenggara,
      'pendaftaran_mulai' => $this->pendaftaran_mulai,
      'pendaftaran_selesai' => $this->pendaftaran_selesai,
      'jadwal_pelaksanaan_mulai' => $this->jadwal_pelaksanaan_mulai,
      'jadwal_pelaksanaan_selesai' => $this->jadwal_pelaksanaan_selesai,
      'lokasi' => $this->lokasi,
      'deskripsi_event' => $this->deskripsi_event,
      'pembiayaan' => $this->pembiayaan,
      'penanggung_jawab' => $this->penanggung_jawab,
      'phone_penanggung_jawab' => $this->phone_penanggung_jawab,
      'jumlah_tenan' => $this->jumlah_tenan,
      'jumlah_pengunjung' => $this->jumlah_pengunjung,
      'omset_per_event' => $this->omset_per_event,
      'jumlah_transaksi' => $this->jumlah_transaksi,
      'coverage_media' => $this->coverage_media,
      'kasatpel' => $this->kasatpel,
      'pendamping' => $this->pendamping,
      'created_by' => $this->created_by,
      'updated_by' => $this->updated_by,
      'is_validated' => $this->is_validated,
      'validated_by' => $this->validated_by,
      'catatan_validasi' => $this->catatan_validasi,
      'active' => $this->active,
      // 'pesertas' => $this->pesertas,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),

      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'can_input_indikator' => $this->can_input_indikator,
      'is_tugas' =>$this->is_tugas,
      'has_upload' => $this->has_upload,
      'file_url' => $this->file_url,
      'file_name' => $this->file_name,
      'file_size' => $this->file_size,
      'file_viewer' => $this->file_viewer,
      'kuota_tenan_terpakai' => $this->kuota_tenan_terpakai,
      'sisa_kuota_tenan' => $this->sisa_kuota_tenan,
      'sisa_tenan' => $this->sisa_tenan,
      // 'is_pendamping_event' => $this->is_pendamping_event,
      'is_confirmed' => $this->is_confirmed,
      'kasatpel_detail' => $this->kasatpel_detail,
      'pendamping_detail' => $this->pendamping_detail,
      'pendamping_dinas_detail' => $this->pendamping_dinas_detail,
      'kasatpel_is_tugas2' => $this->kasatpel_is_tugas2,
      'penyelenggara_detail' => $this->penyelenggara_detail,
      'jumlah_peserta_event' => "$this->jumlah_peserta_event",
      'jumlah_peserta_lolos' => $this->jumlah_peserta_lolos,
      'total_omset_event' => $this->total_omset_event,
      'total_transaksi_event' => $this->total_transaksi_event,
      'total_omset_tervalidasi' => $this->total_omset_tervalidasi,
      'total_transaksi_tervalidasi' => $this->total_transaksi_tervalidasi,
      'image_banner_path' => $this->image_banner_path,
      'thumbnail_image_path' => $this->thumbnail_image_path,
      'image_banner' => $this->image_banner,
      'has_image_banner' => $this->has_image_banner,
      'original_image_banner' => $this->original_image_banner,
      'nama_admin' => $this->nama_admin, //nama profil admin yg create event
      'nama_skpd' => $this->nama_skpd,
      'status_event' => $this->status,
    ];
    // $data['skpd'] = $this->skpd ? new SkpdResource($this->skpd) : null;
    $data['is_tugas'] = $this->is_tugas ? $this->is_tugas : null;
    $data['is_pendamping_event'] = $this->is_pendamping_event ? $this->is_pendamping_event : null;

    return $data;
  }
}