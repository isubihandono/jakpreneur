<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;

class UserProfilUsahaMinResource extends JsonResource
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
        'jenis_usaha' => $this->jenis_usaha,
        'owner' => $this->nama_lengkap_perusahaan,
        'nama_usaha' => $this->nama_komersil,
        'email' => $this->email,
        'ponsel' => $this->ponsel,
      ];

      $alamat = $this->alamat_usaha ? "{$this->alamat_usaha}," : null;
      $rt = $this->no_rt ? "RT. {$this->no_rt}," : null;
      $rw = $this->no_rw ? "RW. {$this->no_rw}," : null;
      $kab = $this->kabupaten ? Str::title($this->kabupaten) : null;
      $kec = $this->kecamatan ? Str::title($this->kecamatan) : null;
      $kel = $this->kelurahan ? Str::title($this->kelurahan) : null;
      $data['alamat'] = "{$alamat} {$rt} {$rw} {$kel}, {$kec}, {$kab}";
      $data['usaha_online'] = !$this->alamatUsahaOnline->isEmpty() ? AlamatUsahaOnlineResource::collection($this->alamatUsahaOnline) : [];


      return $data;
    }
}
