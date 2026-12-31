<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Tahapan extends Model
{
  use HasHashSlug;

  protected $table = 'ref_tahapan';
  protected $fillable = [
    'urutan',
    'nama',
    'keterangan',
    'active',
  ];


  protected $casts = [
    'active' => 'boolean',
    'urutan' => 'integer',
  ];

  protected $appends = ['can_edit', 'can_delete','urutan_slug'];

  public const CACHE_TAG = 'tahapan';

  public function aktifitas(){
    return $this->hasMany('App\Models\AktifitasTahapan','tahapan_id','id');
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
    return encrypt_hashid($this->urutan);
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function toArray()
  {
    $data = parent::toArray();
    $data['aktifitas'] = $this->aktifitas ? $this->aktifitas->map(function($item){
      return [
        'urutan'=>$item->urutan,
        'nama'=>$item->nama,
        'keterangan'=>$item->keterangan,
        'active'=>$item->active,
        'can_edit'=>$item->can_edit,
        'can_delete'=>$item->can_delete,
        'urutan_slug'=>$item->urutan_slug,
      ];
    }) : null;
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
