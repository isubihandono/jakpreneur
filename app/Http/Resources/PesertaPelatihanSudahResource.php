<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaPelatihanSudahResource extends JsonResource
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
      'peserta_id' => $this->peserta_id,
      'pelatihan_id' => $this->pelatihan_id,
      'pelatihan_angkatan_id' => $this->pelatihan_angkatan_id,
      'peserta_kelompok_sasaran_id' => $this->peserta_kelompok_sasaran_id,
      'penilaian' => $this->penilaian,
      'status' => $this->status,
      'tgl_verifikasi' => optional($this->tgl_verifikasi)->format('d M Y H:i'),
      'verified_by' => $this->verified_by,
      'catatan_verifikasi' => $this->catatan_verifikasi,
      'tgl_validasi' => optional($this->tgl_validasi)->format('d M Y H:i'),
      'validated_by' => $this->validated_by,
      'catatan_validasi' => $this->catatan_validasi,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      // 'can_edit' => $this->can_edit,
      // 'can_delete' => $this->can_delete,
      // 'can_verify' => $this->can_verify,
    ];

    $data['pelatihan'] = $this->pelatihan ? new PelatihanInfoResource($this->pelatihan) : null;
    $data['angkatan'] = $this->angkatan ? new PelatihanAngkatanInfoResource( $this->angkatan ) : null;

    return $data;
  }
}
