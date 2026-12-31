<?php

namespace App\Http\Resources;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class PelatihanKolaborasiMinResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {
    // dd($this->poster);
    $data = [
      'slug_path' => $this->slug_path,
      'nama' => $this->nama_pelatihan,
      'lokasi' => $this->lokasi_pelatihan,
      'keterangan' => $this->keterangan_pelatihan,
      'tanggal_mulai' => $this->tanggal_pelatihan,
      'tanggal_selesai' => $this->tanggal_pelatihan_selesai,
      'kuota' => $this->jumlah_kuota,
      'skpd_id' => $this->skpd_id,
      'is_pelatihan_ksbb' => $this->is_pelatihan_ksbb,
      'penyelenggara' => $this->penyelenggara_detail,
      'url_poster' => $this->url_poster,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'skpd' => new SkpdResource($this->skpd),
      'details' => $this->pelatihanKolaboratorDetails,
      'kolaborasi' => true
    ];


    if ($this->has_poster) {
      $image_path = str_replace(storage_path() . '/app', '', $this->poster_image_path);
      $exist = Storage::exists($image_path);
      $large = $exist ? image_template_url('large', $image_path) : image_template_url('large', '/images/placeholder.png');
      $thumbnail = $exist ? image_template_url('small', $image_path) : image_template_url('small', '/images/placeholder.png');
    }
    $data['poster'] = $this->has_poster ? $large : [];
    $data['thumbnail'] = $this->has_poster ? $thumbnail : [];

    return $data;
  }
}
