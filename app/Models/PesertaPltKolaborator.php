<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use App\Models\Penyelenggara;

class PesertaPltKolaborator extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_pelatihan_kolaborasi';
  protected $appends = [
    'can_edit',
    'can_delete',
    // 'penyelenggara_detail'
  ];

  protected $fillable = [
    'peserta_id',
    'pelatihan_kolab_id',
    'status_validasi', //null:menuggu, 1:terverifikasi, 2: tervalidasi
    'status_absensi', //menunggu,hadir,absen
    'catatan'
  ];

  // protected $casts = [
  //   'status_validasi' => 'boolean'
  // ];

  public const CACHE_TAG = 'peserta-pelatihan-kolaborator';

  public function pelatihanKolaborator() //satu peserta hanya boleh satu pelatihan kolab
  {
    return $this->hasOne('App\Models\PltKolaborator', 'id', 'pelatihan_kolab_id');
  }

  public function peserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta','peserta_id','id');
  }
  
  public function getCanEditAttribute()
  {
    return false;
  }

  public function getCanDeleteAttribute()
  {
    return false;
  }

  public function toArray()
  {
    $attributes = parent::toArray();
    $attributes['pelatihan_kolaborasi'] = $this->pelatihanKolaborator ? [
      'nama' => ($this->pelatihanKolaborator)->nama_pelatihan,
      'nama_pelatihan' => ($this->pelatihanKolaborator)->nama_pelatihan,
      'lokasi_pelatihan' => ($this->pelatihanKolaborator)->lokasi_pelatihan,
      'keterangan_pelatihan' => ($this->pelatihanKolaborator)->keterangan_pelatihan,
      'tanggal_pelatihan' => ($this->pelatihanKolaborator)->tanggal_pelatihan,
      'tanggal_pelatihan_selesai' => ($this->pelatihanKolaborator)->tanggal_pelatihan_selesai,
      'is_pelatihan_ksbb' => ($this->pelatihanKolaborator)->is_pelatihan_ksbb,
      'penyelenggara_detail' => ($this->pelatihanKolaborator)->penyelenggara_detail,
      ] : [];
    return $attributes;
  }

  // public function getPenyelenggaraDetailAttribute()
  // {
  //   $data = explode(",", $this->pelatihanKolaborator->nama_penyelenggara);
  //   $ref = Penyelenggara::whereIn('id', $data)->get();
  //   return $ref;
  // }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->pelatihan_kolab_id)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->pelatihan_kolab_id)->flush();
    });
  }

}
