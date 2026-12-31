<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PesertaPendampingan extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'peserta_pendampingan';

  protected $fillable = [
    'peserta_id',
    'pendampingan_id',
    'peserta_kelompok_sasaran_id',
    'status_absensi', //menunggu,hadir,absen
    'catatan',
    'created_by',
  ];

  public const CACHE_TAG = 'peserta-pendampingan';

  public function pendampingan()
  {
    return $this->belongsTo('App\Models\Pendampingan','pendampingan_id','id');
  }
  
  public function peserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta','peserta_id','id');
  }
  
  public function pesertaKelompokSasaran()
  {
    return $this->belongsTo('App\Models\PesertaKelompokSasaran','peserta_kelompok_sasaran_id','id');
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->pendampingan_id)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->pendampingan_id)->flush();
    });
  }
}
