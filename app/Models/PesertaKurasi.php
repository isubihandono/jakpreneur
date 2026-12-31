<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;

class PesertaKurasi extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_kurasi';
  protected $fillable = [
    'peserta_id',
    'kurasi_id',
    'status_kurasi',
    'tgl_diteruskan',
    'diteruskan_oleh',
    'catatan_diteruskan',
    'tgl_kurasi',
    'dikurasi_oleh',
    'catatan_kurasi',
    'created_by',
    'status',
  ];

  protected $appends = [];

  public const CACHE_TAG = 'peserta-kurasi';

  public function peserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta','peserta_id','id');
  }

  public function kurasi()
  {
    return $this->hasOne('App\Models\Kurasi', 'id','kurasi_id');
  }

  public function detail()
  {
    return $this->hasMany('App\Models\PesertaKurasiDetail', 'peserta_kurasi_id', 'id');
  }

  public function getTerkurasiAttribute()
  {
    return $this->detail->where('status_kurasi', 5)->count();
  }

  public function getDiteruskanAttribute()
  {
    return $this->detail->where('status_kurasi', 3)->count();
  }

  public function getStatusKeikutsertaanAttribute()
  {
    $result = \DB::table('ref_general')
    ->select([
      'id',
      'nama',
      'description',
      'code',
    ])
    ->where('jenis_referensi', 24)
    ->where('code', $this->status)
    ->where('active', 1)
    ->first();
    return $result ? [
      'id' => $result->code,
      'nama' => $result->nama,
      'color' => $result->description,
    ] : null;
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->kurasi_id)->flush();

      $profil_id = auth() ? auth()->user()->profil_id : null;
      cache()->tags(self::CACHE_TAG.$model->kurasi_id.$profil_id)->flush();
    });

    // static::deleting(function (self $model) {
      static::deleted(function (self $model) {
        //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->kurasi_id)->flush();

      $profil_id = auth() ? auth()->user()->profil_id : null;
      cache()->tags(self::CACHE_TAG . $model->kurasi_id . $profil_id)->flush();
    });
  }
}
