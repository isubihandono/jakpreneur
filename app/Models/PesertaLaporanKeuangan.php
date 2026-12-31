<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PesertaLaporanKeuangan extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_laporan_keuangan';
  protected $fillable = [
    'peserta_id',
    'peserta_kelompok_sasaran_id',
    'bulan',
    'tahun',
    'nilai_aset',
    'nilai_kewajiban',
    'nilai_modal',
    'saldo_laba_total',
    'keterangan',
    'status', //menunggu, terverifikasi, tervalidasi
  ];

  // protected $casts = [
  //   'nilai_aset'=>'double',
  //   'nilai_kewajiban'=>'double',
  //   'nilai_modal'=>'double',
  //   'saldo_laba_total'=>'double',
  // ];

  //with media 'foto pemasaran'
  // protected $with = ['pesertaKelompokSasaran'];
  // protected $dates = ['mulai', 'selesai'];

  protected $appends = ['can_edit', 'can_delete', 'can_view'];

  public const CACHE_TAG = 'plk';

  public function peserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta', 'peserta_id');
  }

  public function pesertaKelompokSasaran()
  {
    return $this->belongsTo('App\Models\PesertaKelompokSasaran', 'peserta_kelompok_sasaran_id');
  }


  public function getCanViewAttribute()
  {
    return true;
    // return Gate::check('Manage Laporan Keuangan Sendiri');
  }

  public function getCanEditAttribute()
  {
    return true;
    // return Gate::check('Manage Laporan Keuangan Sendiri');
  }

  public function getCanDeleteAttribute()
  {
    return true;
    // return Gate::check('Manage Laporan Keuangan Sendiri');
  }


  // public function toArray()
  // {
  //   $data = parent::toArray();
  //   return $data;
  // }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_kelompok_sasaran_id)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_kelompok_sasaran_id)->flush();
    });
  }
}
