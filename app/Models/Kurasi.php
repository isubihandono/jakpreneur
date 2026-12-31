<?php

namespace App\Models;

use Gate;
use App\Models\Skpd;
use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\DB;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use App\Http\Resources\KasatpelInfoResource;
use App\Http\Resources\KasatpelEventResource;
use App\Http\Resources\PendampingEventResource;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class Kurasi extends Model implements HasMedia
{
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'ref_kurasi';
  protected $fillable = [
    'nama_kurasi',
    'penyelenggara',
    'deskripsi',
    'jenis_usaha_id',
    'jadwal_pendaftaran_mulai',
    'jadwal_pendaftaran_selesai',
    'jadwal_pelaksanaan_mulai',
    'jadwal_pelaksanaan_selesai',
    'lokasi',
    'penanggung_jawab',
    'phone_penanggung_jawab',
    'kasatpel_id',
    'pendamping_id',
    'created_by',
    'updated_by',
    'jenis_kurasi',
    'active',
  ];

  protected $casts = [
    'active' => 'boolean',
  ];

  protected $hidden = [
    'media'
  ];

  protected $appends = [
    'can_view',
    'can_edit',
    'can_delete',
    'has_upload',
    'jumlah_peserta',
    'jenis_usaha',
  ];

  public const CACHE_TAG = 'kurasi';

  public function pesertas()
  {
    return $this->hasMany('App\Models\PesertaKurasi', 'kurasi_id', 'id');
  }

  public function penyelenggaras()
  {
    return $this->hasOne('App\Models\Skpd', 'id', 'penyelenggara');
  }

  public function jenisUsaha()
  {
    return $this->hasMany('App\Models\V2\JenisUsahaKbli', 'kurasi_id', 'id');
  }

  public function createdBy()
  {
    return $this->belongsTo('App\Models\ProfilAdmin','created_by','nrk');
  }

  public function kasiDinas()
  {
    return $this->belongsTo('App\Models\ProfilKasatpel','kasatpel_id','id')->where(DB::raw('trim(is_tugas)'), 1);
  }

  public function pendampingDinas()
  {
    return $this->belongsTo('App\Models\ProfilKasatpel','pendamping_id','id')->where(DB::raw('trim(is_tugas)'), 2);
  }

  public function getJumlahPesertaAttribute()
  {
    return optional($this->pesertas)->count();
  }


  public function getNamaPenyelenggaraAttribute()
  {
    return optional($this->penyelenggaras)->nama;
  }

  public function getKasiDinasAttribute()
  {
    return optional($this->kasiDinas()->first())->nama;
  }

  public function getPendampingDinasAttribute()
  {
    return optional($this->pendampingDinas()->first())->nama;
  }

  // public function getNamaAdminAttribute()
  // {
  //   return optional($this->createdBy)->nama;
  // }

  // public function getNamaSkpdAttribute()
  // {
  //   return optional(optional($this->createdBy)->skpd)->nama;
  // }

  public function getCanViewAttribute()
  {
    return true;
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Kurasi SKPD');
  }

  public function getJenisUsahaAttribute()
  {
    $jenis_usaha = explode(",", $this->jenis_usaha_id);
    $result = KriteriaKurasi::whereIn('id', $jenis_usaha)->get();
    return $result;
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Kurasi SKPD');
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  // Media
  public function getHasUploadAttribute()
  {
    return (bool) $this->getMedia('banner_kurasi')->first();
  }

  public function getImageBannerPathAttribute()
  {
    if ($media = $this->getMedia('banner_kurasi')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }
    return '/images/placeholder.png';
  }

  public function getThumbnailImagePathAttribute()
  {
    return image_template_url('small', $this->image_banner_path);
  }

  public function getImageBannerAttribute()
  {
    return image_template_url('large', $this->image_banner_path);
  }

  public function getOriginalImageBannerAttribute()
  {
    return image_template_url('original', $this->image_banner_path);
  }

  public function getHasImageBannerAttribute()
  {
    return (bool) $this->getMedia('banner_kurasi')->first();
  }

  public function getFileAttribute()
  {
    return $this->getMedia('banner_kurasi')->first();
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
