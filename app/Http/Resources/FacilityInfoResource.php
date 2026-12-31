<?php

  namespace App\Http\Resources;
  use Illuminate\Http\Resources\Json\JsonResource;

class FacilityInfoResource extends JsonResource
{
  /**
   * Transform the resource into an array
   *
   * @param \Illuminate\Http\Request $request
   * @return array
   *
   */

   public function toArray($request)
   {
    $data = [
      'id' => $this->id,
      'nama_kegiatan' => $this->nama_kegiatan,
      'angkatan_id' => $this->angkatan_id,
      'slug_path' => $this->slug_path,
      'kegiatan_fasilitas' => $this->nama_fasilitas_kegiatan_detail,
      'tahun' => $this->tahun,
      'nama_angkatan' => $this->nama_angkatan,
      'nama_pengumuman' => $this->nama,
      'description' => $this->description,
      'omset' => $this->omset,
      'jadwal_pendaftaran_mulai' => $this->jadwal_pendaftaran_mulai,
      'jadwal_pendaftaran_selesai' => $this->jadwal_pendaftaran_selesai,
      'jadwal_pemberkasan_mulai' => $this->tanggal_mulai_pemberkasan,
      'jadwal_pemberkasan_selesai' => $this->tanggal_selesai_pemberkasan,
      'jadwal_bimbingan_mulai' => $this->tanggal_bimbingan_mulai,
      'jadwal_bimbingan_selesai' => $this->tanggal_bimbingan_selesai,
      'jumlah_peserta' => $this->kuota,
      'sisa_kuota' => $this->sisa_kuota,
      'kuota_terpakai' => $this->kuota_terpakai,
      'active' => $this->active,
      'created_by' => $this->created_by,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'file_url' => $this->file_url,
      'file_name' => $this->file_name,
      'file_size' => $this->file_size,
      'file_viewer' => $this->file_viewer,
      'image_fasilitas_path' => $this->image_fasilitasi_path,
      'thumbnail_image_path' => $this->thumbnail_image_path,
      'image_fasilitas' => $this->image_fasilitasi,
      'has_image_fasilitas' => $this->has_image_fasilitasi,
      'original_image_fasilitas' => $this->original_image_fasilitasi,
      'user_id' => $this->user_id,
      'username' => $this->username,
      'nama_komersil' => $this->nama_komersil,
      'alamat_usaha' => $this->alamat_usaha,
      'jenis_usaha' => $this->jenis_usaha,
      'nama_peserta' => $this->name
    ];
    return $data;
   }
}


?>
