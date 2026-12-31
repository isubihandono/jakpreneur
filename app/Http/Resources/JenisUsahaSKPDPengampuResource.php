<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class JenisUsahaSKPDPengampuResource extends JsonResource
{

    public function toArray($request)
    {
      return [
          'id'                    => $this->id,
          'jenis_usaha_kbli_id'   => $this->jenis_usaha_kbli_id,
          'skpd_id'               => $this->skpd_id,
          'jenis_usaha_nama'      => $this->jenisUsaha->jenis_usaha,
          'jenis_usaha_kategori'  => $this->jenisUsaha->kategori,
          'jenis_usaha_kode_kbli' => $this->jenisUsaha->kode_kbli,
          'skpd_nama'             => $this->skpd->nama,
          'skpd_singkatan'        => $this->skpd->akronim,
          'created_at'            => $this->created_at->format('D-d-M-Y'),
          'updated_at'            => $this->updated_at->format('D-d-M-Y'),
      ];
    }
}
