<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class KasatpelPengganti extends Model
{
  use HasHashSlug;

  protected $table = 'kasatpel_pengganti';
  protected $fillable = [
    'kasatpel_awal',
    'kasatpel_baru',
    'sampai',
    'diubah_oleh',
    'keterangan',
  ];

  protected $dates = ['sampai'];

  // protected $casts = [
  //   'active' => 'boolean',
  // ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete'];

  public const CACHE_TAG = 'kasatpel-pengganti';


  public function definitif()
  {
    return $this->belongsTo('App\Models\ProfilKasatpel', 'kasatpel_awal','id');
  }

  public function plt()
  {
    return $this->belongsTo('App\Models\ProfilKasatpel', 'kasatpel_baru','id');
  }

  public function diubahOleh()
  {
    return $this->hasMany('App\Models\User', 'diubah_oleh');
  }


  public function getCanEditAttribute()
  {
    return Gate::check('Manage Kasatpel SKPD');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Kasatpel SKPD');
  }


  public function toArray()
  {
    // [
    //   'id' => $row->id,
    //   'slug_path' => $row->slug_path,
    //   'nrk' => $row->nrk,
    //   'nama' => $row->nama,
    //   'email' => $row->email,
    //   'ponsel' => $row->ponsel,
    //   'jabatan' => $row->jabatan,
    //   'nama_skpd' => $row->nama_skpd,
    //   'sedang_digantikan' => $row->sedang_digantikan,
    //   'photo' => $row->photo,
    // ]
    $data = parent::toArray();
    $data['kasatpel_diganti'] = $this->definitif;
    $data['kasatpel_pengganti'] = $this->plt;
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
