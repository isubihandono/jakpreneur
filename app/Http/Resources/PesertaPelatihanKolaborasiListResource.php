<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaPelatihanKolaborasiListResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {
    $attributes = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'peserta_id' => $this->peserta_id,
      'pelatihan_kolab_id' => $this->pelatihan_kolab_id,
      'status_validasi' => $this->status_validasi,
      'status_absensi' => $this->status_absensi,
      'catatan' => $this->catatan,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
    ];
    $attributes['peserta'] = new ProfilPesertaInfoResource($this->peserta);
    $attributes['pelatihan_kolaborasi'] = new PelatihanKolaborasiInfoResource($this->pelatihanKolaborator);
    
    return $attributes;
  }
}
