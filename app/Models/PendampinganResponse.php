<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PendampinganResponse extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'pendampingan_responses';

  protected $fillable = [
    'pendampingan_id',
    'peserta_id',
    'pendamping_id',
    'deskripsi',
    'rating',
    'saran',
  ];

  protected $casts = [
    'rating' => 'integer',
  ];

  public const CACHE_TAG = 'pendampingan-response';

  public function pendampingan()
  {
    return $this->belongsTo('App\Models\PendampinganRequest','pendampingan_id','id');
  }
  
  public function peserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta','peserta_id','id');
  }
  
  public function pendamping()
  {
    return $this->belongsTo('App\Models\ProfilPendamping','pendamping_id','id');
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->pendamping_id)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->pendamping_id)->flush();
    });
  }
}