<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class RekomendasiPesertaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

      setlocale(LC_ALL, 'IND');
      return [
        'id' => $this->id_profil_usaha,
        'peserta_id' => $this->id,
        'nik' => $this->nik,
        'email' => $this->email,
        'nomor_whatsapp' => $this->nomor_whatsapp,
        'nama' => $this->nama,
        'jenis_usaha' => $this->jenis_usaha,
        'nama_lengkap_perusahaan' => $this->nama_lengkap_perusahaan,
        'modal_usaha' => 'Rp ' . number_format($this->modal_usaha, 0, ',' , '.'),
        'mulai_beroperasi' => Carbon::parse($this->mulai_beroperasi)->formatLocalized('%d %B %Y'),
        'user_id' => $this->user_id,
        'verifikasi' => $this->verifikasi,
        'nama_peserta' => $this->nama,
        'user_profil_id' => $this->profil_id,
        'rekomendasi' => optional($this->user)->rekomendasiPeserta,
        'slug_path' => $this->slug_path,
        'slug_pks' => $this->kelompok_sasaran_active ? $this->kelompok_sasaran_active->slug_path : null

      ];
    }
}
