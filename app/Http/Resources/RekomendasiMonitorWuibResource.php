<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use App\Models\Kecamatan;
use Illuminate\Http\Resources\Json\JsonResource;

class RekomendasiMonitorWuibResource extends JsonResource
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
      $data = [
        'id' => $this->id_profil_usaha,
        'peserta_id' => $this->id,
        'nik' => $this->nik,
        'skpd' => !empty($this->skpd) ? $this->skpd : 'tidak',
        'ponsel' => $this->ponsel,
        'kasatpel' => $this->kasatpel,
        'pendamping' => $this->pendamping,
        // 'kecamatan_binaan' => $this->kecamatan_id,
        'nama' => $this->nama,
        'alamat' => $this->alamat,
        'kecamatan' => $this->kecamatan,
        'kabupaten' => $this->kabupaten,
        'nama_pelatihan' => $this->nama_pelatihan,
        'tgl_mulai_pelatihan' => $this->tgl_mulai_pelatihan,
        'penyelenggara_pelatihan' => $this->penyelenggara_pelatihan,
        'nama_barang' => $this->nama_barang,
        'nomor_bast' => $this->nomor_bast,
        'tgl_bast' => $this->tgl_bast,
        'nominal' => 'Rp ' . number_format($this->nominal, 0, ',' , '.'),
        'mulai_beroperasi' => Carbon::parse($this->mulai_beroperasi)->formatLocalized('%d %B %Y'),
        'user_id' => $this->user_id,
        'status' => $this->status,
        'nama_peserta' => $this->nama,
        'user_profil_id' => $this->profil_id,
        'rekomendasi' => optional($this->user)->rekomendasiPeserta,
        'slug_path' => $this->slug_path,
        'is_cetak_bast' => $this->is_cetak_bast
      ];

      $kec = explode(',', $this->kecamatan_id);
      $cek = Kecamatan::whereIn('id', $kec)->get();
      $data['kecamatan_name'] = $cek;

      return $data;

    }
}
