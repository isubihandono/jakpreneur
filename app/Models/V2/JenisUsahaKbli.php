<?php

namespace App\Models\V2;

use App\Models\Traits\HasHashSlug;
use Gate;
use Illuminate\Database\Eloquent\Model;

class JenisUsahaKbli extends Model
{
  use HasHashSlug;

  protected $table = 'jenis_usaha_kbli';
  //fillable
  protected $fillable = [
    'id',
    'kategori',
    'kode_kategori',
    'kode_kbli',
    'jenis_usaha',
    'rincian',
    'tingkat_resiko',
    'perizinan_usaha',
    'keterangan',
    'persyaratan',
    'masa_berlaku',
    'kewenangan',
    'kewajiban',
    'order',
    'created_at',
    'updated_at',
    'created_by',
    'updated_by'
  ];
  public const CACHE_TAG = 'jenis_usaha_kbli';

  protected $appends = [
    'can_edit',
    'can_delete',
  ];
  public function jenisUsahaSkpdPengampu(){
    return $this->hasMany('App\Models\V2\JenisUsahaSKPDPengampu', 'jenis_usaha_kbli_id', 'id');
  }
  public function hasSkpd(){
    $skpd = $this->jenisUsahaSkpdPengampu();
    //add select name join skpd
    $skpd->select(['jenis_usaha_skpd_pengampu.*', 'ref_skpd.nama as nama_skpd']);
    //add join skpd
    $skpd->join('ref_skpd', 'ref_skpd.id', 'jenis_usaha_skpd_pengampu.skpd_id');
    return $skpd;
  }
  public function getCanEditAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Referensi');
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
