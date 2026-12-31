<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RekrutmenSeleksiResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {
    $data['id'] = $this->id;
    $data['slug_path'] = $this->slug_path;
    $data['kode_skpd'] = $this->kode_skpd;
    $data['nama'] = $this->nama;
    $data['isi'] = $this->isi;
    $data['keterangan'] = $this->keterangan;
    $data['tgl_published'] = optional($this->tgl_published)->format('d-m-Y H:i');
    $data['tgl_unpublished'] = optional($this->tgl_unpublished)->format('d-m-Y H:i');
    $data['created_at'] = optional($this->created_at)->format('d M Y H:i');
    $data['updated_at'] = optional($this->updated_at)->format('d M Y H:i');
    $data['published'] = $this->published;
    $pub = $this->publisher;
    $data['publisher'] = $pub ? [
      'id' => $pub->id,
      'slug_path' => $pub->slug_path,
      'name' => $pub->name,
      'username' => $pub->username,
      'alamat' => $pub->alamat,
      'email' => $pub->email,
      'ponsel' => $pub->ponsel,
      'has_avatar_image' => $pub->has_avatar_image,
      'avatar_image_path' => $pub->avatar_image_path,
      'thumbnail_avatar_path' => $pub->thumbnail_avatar_path,
      'avatar' => $pub->avatar,
      'is_kasatpel' => $pub->is_kasatpel,
      'is_pendamping' => $pub->is_pendamping,
      'is_admin_skpd' => $pub->is_admin_skpd,
      'is_peserta' => $pub->is_peserta,
      'is_super_admin' => $pub->is_super_admin,
    ] : null;
    $data['catatan'] = $this->catatan;
    $data['nama_skpd'] = $this->nama_skpd;
    $data['can_edit'] = $this->can_edit;
    $data['can_delete'] = $this->can_delete;
    $data['can_publish'] = $this->can_publish;
    $data['has_upload'] = $this->has_upload;
    // $data['file'] = $this->file;
    $data['file_url'] = $this->file_url;
    $data['file_name'] = $this->file_name;
    $data['file_size'] = $this->file_size;
    $data['file_viewer'] = $this->file_viewer;

    $data['skpd'] = $this->skpd ? [
      'id' => $this->skpd->id,
      'kode' => $this->skpd->kode,
      'nama' => $this->skpd->nama,
    ] : null;

    $tahapan = $this->tahapan;
    $data['tahapan'] = $tahapan ? $tahapan->map(function ($item) {
      return [
        'id' => $item->id,
        'seleksi_id' => $item->seleksi_id,
        'tahapan_seleksi_id' => $item->tahapan_seleksi_id,
        'keterangan' => $item->keterangan,
        'tgl_mulai' => $item->tgl_mulai->format('Y-m-d H:i:s'),
        'tgl_selesai' => $item->tgl_selesai->format('Y-m-d H:i:s'),
        'tgl_pengumuman' => $item->tgl_pengumuman->format('Y-m-d H:i:s'),
        'urutan' => $item->urutan,
        'nama' => $item->nama,
        'can_edit' => $item->can_edit,
        'can_delete' => $item->can_delete,
        'has_upload' => $item->has_upload,
        'file_url' => $item->file_url,
        'file_name' => $item->file_name,
        'file_size' => $item->file_size,
        'file_viewer' => $item->file_viewer,
        'jumlah_partisipan' => $item->jumlah_partisipan,
        'jumlah_lulus' => $item->jumlah_lulus,
        'aktif' => $item->aktif,
      ];
    }) : null;
    $data['has_tahapan'] = $this->has_tahapan;
    $data['ada_partisipan'] = $this->ada_partisipan;
    $data['status_registrasi'] = $this->status_registrasi;
    $data['ditampilkan'] = $this->ditampilkan;
    $ta = $this->tahapan_aktif;
    $data['tahapan_aktif'] = $ta ? [
      'id' => $ta->id,
      'nama' => $ta->nama,
      'slug_path' => $ta->slug_path,
      'keterangan' => $ta->keterangan,
      'tgl_mulai' => $ta->tgl_mulai,
      'tgl_selesai' => $ta->tgl_selesai,
      'tgl_pengumuman' => $ta->tgl_pengumuman,
      'urutan' => $ta->urutan,
      'has_upload' => $ta->has_upload,
      'file_url' => $ta->file_url,
      'file_name' => $ta->file_name,
      'file_size' => $ta->file_size,
      'jumlah_partisipan' => $ta->jumlah_partisipan,
      'jumlah_lulus' => $ta->jumlah_lulus,
    ] : null;

    return $data;
  }
}
