<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasHashSlug;


class PesertaKlasifikasi extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_klasifikasi';
  public const CACHE_TAG = 'peserta-klasifikasi';
  protected $appends = ['details'];
  protected $casts = [
    'klasifikasi_id' => 'integer',
    'peserta_id' => 'integer',
    'tahun' => 'integer',
    'omset' => 'integer',
    'aset' => 'integer'
  ];
  protected $hidden = ['classification'];

  public function classification()
  {
    return $this->hasOne('App\Models\GeneralReferensi', 'id', 'klasifikasi_id')->where('jenis_referensi', 99);
  }

  public function getDetailsAttribute()
  {
    $peserta = \DB::table('profil_peserta')->select([
      'profil_peserta.is_have_usaha',
      'ref_kelompok_sasaran.id as ks_id',
      'ref_kelompok_sasaran.nama as ks_nama',
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->where('peserta_id', $this->peserta_id)->first();

    return [
      'is_have_usaha' => (bool) $peserta->is_have_usaha,
      'klasifikasi_id' => $this->classification->id,
      'klasifikasi_code' => $this->classification->code,
      'klasifikasi_nama' => $this->classification->nama,
      'ks_id' => $peserta->ks_id,
      'ks_nama' => $peserta->ks_nama,
    ];
  }
}
