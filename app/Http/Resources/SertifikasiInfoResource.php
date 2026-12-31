<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SertifikasiInfoResource extends JsonResource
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
        'no_daftar' => $this->id,
        'fasilitas_id' => $this->fasilitas_id,
        'nama_kegiatan' => $this->nama_kegiatan,
        'nama_event' => $this->description,
        'verifikasi' => $this->verifikasi,
        'berkas_persyaratan' => $this->berkas_persyaratan,
        'nomor_nib' => $this->nomor_nib,
        'catatan' => $this->catatan,
        'angkatan_id' => $this->angkatan_id,
        'pendamping_id' => $this->pendamping_id,
        'nama_fasilitasi' => $this->nama,
        'tahun' => $this->tahun,
        'jadwal_pendaftaran_mulai' => $this->jadwal_pendaftaran_mulai,
        'jadwal_pendaftaran_selesai' =>$this->jadwal_pendaftaran_selesai,
        'jadwal_bimbingan_mulai' => $this->jadwal_bimbingan_mulai,
        'jadwal_bimbingan_selesai' => $this->jadwal_bimbingan_selesai,
        'tanggal_bimbingan_mulai' => $this->tanggal_bimbingan_mulai,
        'tanggal_bimbingan_selesai' => $this->tanggal_bimbingan_selesai,
        'tanggal_pertemuan' => $this->tanggal_pertemuan,
        'no_permohonan' => $this->no_permohonan,
        'no_billing' => $this->no_billing,
        'no_sertifikat' => $this->no_sertifikat,
        'url_desain' => $this->url_desain,
        'nama_peserta' => $this->name,
        'ponsel' => $this->ponsel,
        'is_ikm' => $this->ikm,
        'user_id' => $this->user_id,
        'peserta_id' => $this->peserta_id,
        'nik' => $this->username,
        'nama' => $this->name,
        'jenis_produk' => $this->jenis_usaha,
        'nama_perusahaan' =>$this->nama_lengkap_perusahaan,
        'alamat_usaha' => $this->alamat_usaha,
        'nama_produk' => $this->nama_komersil,
        'file_path_persyaratan' => $this->file_path,
        'file_name_persyaratan' => $this->file_name,
        'original_file_persyaratan' => $this->original_file,
        'file_path_desain_makanan' => $this->file_path_desain_makanan,
        'file_name_desain_makanan' => $this->file_name_desain_makanan,
        'original_desain_makanan' => $this->original_file_desain_makanan,
        'thumbnail_image_desain_makanan' => $this->thumbnail_image_desain_makanan_path,
        'image_desain_makanan' => $this->image_desain_makanan,
        'file_path_nib' => $this->file_path_nib,
        'file_name_nib' => $this->file_name_nib,
        'original_file_nib' => $this->original_file_nib,
        
      ];
        return $data;
    }
}
