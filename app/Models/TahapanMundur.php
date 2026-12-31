<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class TahapanMundur extends Model
{
  use HasHashSlug;

  protected $table = 'tahapan_mundur';
  protected $fillable = [
    'pelatihan_id',
    'pelatihan_angkatan_id',
    'jenis_tahapan',
    'created_by',
  ];


  protected $casts = [
    'id' => 'integer',
  ];

  protected $appends = ['can_edit', 'can_delete','urutan_slug'];

  public const CACHE_TAG = 'tahapan-mundur';

  // public function tahapandari()
  // {
  //   return $this->belongsTo('App\Models\Tahapan', 'tahapan_dari', 'id');
  // }

  // public function tahapanke()
  // {
  //   return $this->belongsTo('App\Models\Tahapan', 'tahapan_ke', 'id');
  // }

  public function pelatihan()
  {
    return $this->belongsTo('App\Models\Pelatihan', 'pelatihan_id', 'id');
  }

  public function pelatihanangkatan()
  {
    return $this->belongsTo('App\Models\PelatihanAngkatan', 'pelatihan_angkatan_id', 'id');
  }

  public function tahapanmundurpeserta()
  {
    return $this->hasMany('App\Models\TahapanMundurPeserta', 'tahapan_mundur_id', 'id');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getUrutanSlugAttribute()
  {
    return encrypt_hashid($this->id);
  }

  // public function scopeActives(Builder $query)
  // {
  //   return $query->where('active', '=', true);
  // }

  public function toArray()
  {
    $data = parent::toArray();
    $data['pelatihan'] = $this->pelatihan ? $this->pelatihan->toArray() : null;
    // $data['tahapandari'] = $this->tahapandari ? $this->tahapandari->toArray() : null;
    // $data['tahapanke'] = $this->tahapanke ? $this->tahapanke->toArray() : null;
    $data['pelatihanangkatan'] = $this->pelatihanangkatan ? $this->pelatihanangkatan->toArray() : null;
    return $data;
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });
  }
}
