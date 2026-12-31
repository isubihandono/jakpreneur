<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ProfilMulaiUsaha extends Model
{
  use HasHashSlug;

  protected $table = 'profil_mulai_usaha';
  protected $fillable = [
    'jenis_usaha_id',
    'nama_usaha',
    'alamat_usaha',
    'omzet_perbulan',
    'omzet_target',
    'komunitas',
    'npwp',
    'dinas_pembina_id', //SKPD/Dinas pembina jika ada
    'keterangan',
    'jenis_perizinan_id',
    'punya_usaha',
    'nomor_perizinan',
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
  protected $appends = ['can_edit', 'can_delete'];

  public const CACHE_TAG = 'mulai-usaha';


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
    if (auth()->guest()) return false;
    $peserta_id = $this->peserta ? $this->peserta->peserta_id : null;
    return Gate::check('Manage Peserta SKPD') || auth()->user()->peserta_id == $peserta_id;
  }

  /**
   * yang bisa dihapus hanya yg statusnya canceled
   *
   * @return void
   */
  public function getCanDeleteAttribute()
  {
    if (auth()->guest()) return false;
    $peserta_id = $this->peserta ? $this->peserta->peserta_id : null;
    return Gate::check('Manage Peserta SKPD') || auth()->user()->peserta_id == $peserta_id;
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
