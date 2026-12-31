<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class ProfilKasatpel extends Model implements HasMedia
{
  use Notifiable;
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'profil_kasatpel';
  protected $fillable = [
    'nrk',
    'email',  //map to user->email
    'ponsel', //map to user->ponsel
    'nama',   //map to user->name
    'alamat', //map to user->alamat
    'kode_skpd',
    'active',
    'jabatan',
    'eselon',
    'pangkat',
    'is_tugas',
    'kecamatan_id'
  ];

  // protected $dates = ['tgl_lahir'];

  protected $casts = [
    'has_photo' => 'boolean',
    'active' => 'boolean',
  ];

  protected $appends = [
    'has_photo',
    'photo_path',
    'thumbnail_photo_path',
    'photo',
    'can_view',
    'can_edit',
    'can_delete',
    'secret',
    'nama_skpd',
    'is_tugas'
  ];

  protected $secret = ''; //password yg dibuat saat validasi registrasi

  public const CACHE_TAG = 'kasatpel';

  //======================== RELATIONS ===========================

  public function users()
  {
    return $this->morphMany('App\Models\User', 'profil');
  }

  public function user()
  {
    return $this->belongsTo('App\Models\User', 'nrk', 'username');
  }

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'kode_skpd', 'kode')->orderBy('id', 'desc');
  }

  public function pendampings()
  {
    return $this->hasMany('App\Models\ProfilPendamping', 'kasatpel_id', 'id');
  }

  public function menggantikan(){ //sebagai plt
    return $this->hasMany('App\Models\KasatpelPengganti','kasatpel_baru','id');
  }

  public function digantikan(){ //sedang digantikan sementara
    return $this->hasMany('App\Models\KasatpelPengganti','kasatpel_awal','id');
  }

  //======================= CUSTOM ATTRIBUTES ====================

  public function getSedangDigantikanAttribute()
  {
    $diganti = $this->digantikan()->where('sampai','>=',\Carbon\Carbon::now())->first();
    return $diganti != null;
  }

  public function getPltAttribute()
  {
    $diganti = $this->digantikan()->where('sampai','>=',\Carbon\Carbon::now())->first();
    return optional($diganti)->plt;
  }

  public function getNamaSkpdAttribute()
  {
    return $this->skpd ? optional($this->skpd)->nama : '';
  }

  public function getSecretAttribute()
  {
    return $this->secret;
  }

  public function setSecretAttribute($v)
  {
    $this->secret = $v;
  }

  public function getCanViewAttribute()
  {
    //kasatpel tidak bisa diubah oleh admin hanya bisa diubah oleh kasatpel masing-masing
    return Gate::check('Manage Kasatpel SKPD');
  }

  public function getCanEditAttribute()
  {
    if (auth()->guest()) return false;
    //kasatpel tidak bisa diubah oleh admin hanya bisa diubah oleh kasatpel masing-masing
    // return false;
    return Gate::check('Manage Kasatpel SKPD');
  }

  public function getCanDeleteAttribute()
  {
    if (auth()->guest()) return false;
    //kasatpel yg sudah diaftarkan tidak bisa dihapus hanya bisa dinonaktifkan
    // return false;
    return Gate::check('Manage Kasatpel SKPD');  //hanya admin yg bisa hapus kasatpel
  }

  public function getHasPhotoAttribute()
  {
        /* @var Media $media */
    return $this->user ? (bool)$this->user->getMedia('avatar image')->first() : false;
  }

  public function getPhotoPathAttribute()
  {
    $media = $this->user ? $this->user->avatar_image_path : null;

    return $media ? $media : '/images/avatar.png';
  }

  public function getThumbnailPhotoPathAttribute()
  {
    return image_template_url('small', $this->photo_path);
  }

  public function getPhotoAttribute()
  {
    if ($this->has_photo) {
      return image_template_url('medium', $this->photo_path);
    }

    $hash = md5($this->email);
    return '/assets/jakpreneur/img-avatar.png';
  }


  //========================CUSTOM METHOD=======================
  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopeInactives(Builder $query)
  {
    return $query->where('active', '=', false);
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->kode_skpd)->flush();
    });

    // static::saving(function (self $model) {
    //   $model->slug = str_slug($model->name);
    // });

    static::deleted(function (self $model) {
      $model->user()->delete();
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG . $model->kode_skpd)->flush();
    });

  }

  public function toArray()
  {
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'nrk' => $this->nrk,
      'kode_skpd' => $this->kode_skpd,
      'nama' => $this->nama,
      'email' => $this->email,
      'ponsel' => $this->ponsel,
      'alamat' => $this->alamat,
      'jabatan' => $this->jabatan,
      'eselon' => $this->eselon,
      'pangkat' => $this->pangkat,
      'active' => $this->active,
      'has_photo' => $this->has_photo,
      'photo_path' => $this->photo_path,
      'thumbnail_photo_path' => $this->thumbnail_photo_path,
      'photo' => $this->photo,
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'secret' => $this->secret,
      'nama_skpd' => $this->nama_skpd,
      'sedang_digantikan' => $this->sedang_digantikan,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'is_tugas' => trim($this->is_tugas),
      'kecamatan_id' => $this->kecamatan_id
    ];
    $data['skpd'] = $this->skpd ? $this->skpd : [];
    return $data;
  }
}
