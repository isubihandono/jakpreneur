<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Skpd extends Model
{
  use HasHashSlug;

  protected $table = 'ref_skpd';
  protected $fillable = [
    'kode',
    'nama',
    'akronim',
    'alamat',
    'kepala_nama',
    'kepala_nip',
    'active',
    'is_skpd',
    'is_ukpd',
    'is_uke',
    'wilayah',
    'bidang',
    'komisi',
    'description',
    'tahun_aktif',
    'program',
    'kode_baru',
    'is_organizer',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'active' => 'boolean',
    'id_induk' => 'integer',
    'tahun_aktif' => 'integer',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = [
    'can_edit',
    'can_delete',
    'nama_wilayah',
    'nama_bidang',
    'nama_komisi',
    'skpd_baru',
    'logo'
  ];

  public const CACHE_TAG = 'skpd';

  public function getNamaWilayahAttribute()
  {
    try {
      $wilayah = collect(config('pkt.skpd_wilayah'))->pluck('nama', 'kode')->toArray();
      return $wilayah[$this->wilayah];
    } catch (\Exception $ex) {
      return $this->wilayah;
    }
  }

  public function getNamaBidangAttribute()
  {
    try {
      $bidang = collect(config('pkt.skpd_bidang'))->pluck('nama', 'kode')->toArray();
      return $bidang[$this->bidang];
    } catch (\Exception $ex) {
      return $this->bidang;
    }
  }

  public function getNamaKomisiAttribute()
  {
    try {
      $komisi = collect(config('pkt.skpd_komisi'))->pluck('nama', 'kode')->toArray();
      return $komisi[$this->komisi];
    } catch (\Exception $ex) {
      return $this->komisi;
    }
  }

  public function getSkpdBaruAttribute()
  {
    $baru = Skpd::where('kode', $this->kode_baru)->latest('id')->first();
    return $baru;
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getLogoPathAttribute()
  {
    // if ($media = $this->getMedia('logo_skpd')->first()) {
    //   return str_replace(storage_path() . '/app', '', $media->getPath());
    // }

    return '/assets/jakpreneur/logo-pemprovdki.png';
  }

  public function getLogoAttribute()
  {
    return image_template_url('medium', $this->logo_path);
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopeOrganizer(Builder $query)
  {
    return $query->where('is_organizer', '=', true);
  }

  public function scopeSkpds(Builder $query)
  {
    return $query->where('is_skpd', '=', '1');
  }

  public function scopeUkpds(Builder $query)
  {
    return $query->where('is_ukpd', '=', '1');
  }

  public function scopeUkes(Builder $query)
  {
    return $query->where('is_uke', '=', '1');
  }

  public function scopeNonDisnaker(Builder $query)
  {
    return $query->where('kode', 'not like', config('pkt.skpd_disnaker') . '%');
  }

  public function scopeDisnaker(Builder $query)
  {
    // return $query->where('kode', 'like', config('pkt.skpd_disnaker') . '%');
    return $query->whereIn('kode', config('pkt.kode_skpd_disnaker'));
  }

  public function sudinSkpd(){
    $query = $this->hasMany('App\Models\Skpd','id_induk', 'id');

    return $query;
  }

  public function V2KbliJenisUsaha()
    {
        return $this->hasMany(V2KbliJenisUsaha::class);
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
