<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PendampinganRequest extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'pendampingan_requests';

  protected $fillable = [
    'peserta_id',
    'pendampingan_jenis_id',
    'jenis_lainnya',
    'deskripsi',
    'status', //menunggu, ditindaklanjuti, selesai
  ];

  public const CACHE_TAG = 'pendampingan-request';

  public function jenis()
  {
    return $this->belongsTo('App\Models\PendampinganJenis','pendampingan_jenis_id','id');
  }
  
  public function peserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta','peserta_id','id');
  }

  public function response()
  {
    return $this->hasOne('App\Models\PendampinganResponse','pendampingan_id','id');
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      // $skpd_id = optional(auth()->user()->profil->skpd)->id;
      // cache()->tags(self::CACHE_TAG.$skpd_id)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      // $skpd_id = optional(auth()->user()->profil->skpd)->id;
      // cache()->tags(self::CACHE_TAG.$skpd_id)->flush();
    });
  }
}