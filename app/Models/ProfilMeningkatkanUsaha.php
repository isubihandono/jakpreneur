<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class ProfilMeningkatkanUsaha extends Model implements HasMedia
{
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'profil_meningkatkan_usaha';
  protected $fillable = [
    'jenis_usaha_id',
    'nama_usaha',
    'produk_usaha',
    'alamat_provinsi',
    'alamat_kabupaten',
    'alamat_kecamatan',
    'alamat_kelurahan',
    'alamat_kodepos',
    'alamat_usaha',
    'jenis_perizinan_id',
    'ijin_usaha',
    'omzet_perbulan',
    'omzet_target',
    'komunitas',
    'npwp',
    'dinas_pembina_id', //SKPD/Dinas pembina jika ada
    'keterangan',
    'modal_awal',
    'aset_tetap',
    'aset_tidak_tetap',
    'tenaga_kerja',
  ];

  // protected $casts = [
  //   'active' => 'boolean',
  // ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = [
    'can_edit',
    'can_delete',
    'thumbnail_produk_image',
    'produk_image',
    'thumbnail_tempat_image',
    'tempat_image',
  ];

  public const CACHE_TAG = 'meningkatkan-usaha';


  // public function peserta()
  // {
  //     return $this->morphOne('App\Models\PesertaKelompokSasaran', 'profil');
  // }

  public function jenisUsaha()
  {
      return $this->belongsTo('App\Models\JenisUsaha', 'jenis_usaha_id', 'id');
  }

  public function jenisPerizinan()
  {
    return $this->belongsTo('App\Models\JenisPerizinan', 'jenis_perizinan_id', 'id');
  }

  public function skpdPembina()
  {
      return $this->belongsTo('App\Models\Skpd', 'dinas_pembina_id', 'id');
  }


  /**
   * hanya peserta masing-masing yg bisa edit kelompok sasaran
   *
   * @return void
   */
  public function getCanEditAttribute()
  {
    if(auth()->user()) {
      $peserta_id = $this->peserta ? $this->peserta->peserta_id : null;
      return Gate::check('Manage Peserta SKPD') || auth()->user()->peserta_id == $peserta_id;
    }
    else {
      return Gate::check('Manage Peserta SKPD');
    }
  }

  /**
   * yang bisa dihapus hanya yg statusnya canceled
   *
   * @return void
   */
  public function getCanDeleteAttribute()
  {
    if(auth()->user()) {
      $peserta_id = $this->peserta ? $this->peserta->peserta_id : null;
      return Gate::check('Manage Peserta SKPD') || auth()->user()->peserta_id == $peserta_id;
    }
    else {
      return Gate::check('Manage Peserta SKPD');
    }
  }

  public function getProdukImagePathAttribute()
  {
    if ($media = $this->getMedia('foto produk usaha')->first()) {
      return str_replace(storage_path().'/app', '', $media->getPath());
    }
    return '/images/placeholder.png';
  }

  public function getThumbnailProdukImageAttribute()
  {
    return image_template_url('medium', $this->produk_image_path);
  }

  public function getProdukImageAttribute()
  {
    return image_template_url('original', $this->produk_image_path);
  }

  public function getTempatImagePathAttribute()
  {
    if ($media = $this->getMedia('foto tempat usaha')->first()) {
      return str_replace(storage_path().'/app', '', $media->getPath());
    }
    return '/images/placeholder.png';
  }

  public function getThumbnailTempatImageAttribute()
  {
    return image_template_url('medium', $this->tempat_image_path);
  }

  public function getTempatImageAttribute()
  {
    return image_template_url('original', $this->produk_image_path);
  }

  public function toArray()
  {
    $data = parent::toArray();
    $data['jenis_usaha'] = $this->jenisUsaha;
    // $data['peserta'] = $this->profilPeserta ? $this->profilPeserta->toArray():[];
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
