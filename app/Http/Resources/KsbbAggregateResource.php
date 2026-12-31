<?php

namespace App\Http\Resources;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;

class KsbbAggregateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
      $kab = \DB::table('ref_kabupaten')
      ->select('id', 'nama', 'id_kemendagri', 'nama_kemendagri')
      ->where('nama', $this->wilayah)
      ->first();

      $kec = $kab ? \DB::table('ref_kecamatan')
      ->select('id', 'nama', 'id_kemendagri', 'nama_kemendagri')
      ->where('nama_kemendagri', $this->kecamatan)
      ->where('kabupaten_id', $kab->id)
      ->first() : null;

      $kel = $kec ? \DB::table('ref_kelurahan')
      ->select('id', 'nama', 'id_kemendagri', 'nama_kemendagri')
      ->where('nama_kemendagri', $this->kelurahan)
      ->where('kecamatan_id', $kec->id)
      ->first() : null;

      $data = [
        'kelurahan' => $this->kelurahan ?? NULL,
        'kelurahan_id' => $kel->id_kemendagri ?? NULL,
        'kecamatan' => $this->kecamatan ?? NULL,
        'kecamatan_id' => $kec->id_kemendagri ?? NULL,
        'wilayah' => $this->wilayah ?? NULL,
        'wilayah_id' => $kab->id_kemendagri ?? NULL,
        'berizin' => intval($this->berizin ?? 0),
        'belum_berizin' => intval($this->belum_berizin ?? 0),
      ];

      $jenis = \DB::table('ref_jenis_usaha')->select('id', 'nama')->where('active', 1)->get();
      $jenis->each(function ($jen) use (&$data) {
        $nama = Str::snake(strtolower(get_strings($jen->nama)));
        $data[$nama] = intval($this->{$nama} ?? 0);
      });

      $refGen = \DB::table('ref_general')->select('id', 'nama')
      ->where('jenis_referensi', 2)->where('active', 1)->get();
      $refGen->each(function ($gen) use (&$data) {
        $nama = Str::snake(strtolower($gen->nama));
        $data[$nama] = intval($this->{$nama} ?? 0);
      });

      return $data;

    }
}
