<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Gate;

class DashboardPesertaHalal extends Model implements HasMedia
{
  use Notifiable;
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'peserta_halal';
  protected $fillable = [
    'nama_pu',
    'alamat_pu',
    'kota_pu',
    'prov_pu',
    'nama_pj',
    'no_kontak_pj',
    'merk_dagang',
    'no_sertifikat',
    'tgl_sertifikat',
    'nib',
    'nib_jakpreneur',
    'nama_jenis_produk',
    'nama_skala_usaha'
  ];

  protected $casts = [
    'has_photo' => 'boolean',
    'active' => 'boolean'
  ];

  protected $appends = [
    'has_photo',
    'photo_path',
    'thumbnail_photo_path',
    'photo',
    'can_view',
    'can_edit',
    'can_delete'
    // 'secret'
  ];

  // protected $secret = ''; //password

  // public function users()
  // {
  //   return $this->morphMany('App\Models\User', 'profil');
  // }

  // public function user()
  // {
  //   return $this->belongsTo('App\Models\User', 'username', 'username');
  // }


  // public function getSecretAttribute()
  // {
  //   return $this->secret;
  // }

  // public function setSecretAttribute($v)
  // {
  //   $this->secret = $v;
  // }

  public function getCanViewAttribute()
  {
    return auth()->check();
  }

  public function getCanEditAttribute()
  {
    //admin tidak bisa diubah oleh admin hanya bisa diubah oleh admin masing-masing
    return false;
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Dashboard peserta');  //hanya admin yg bisa hapus admin
    // return false;
  }

  public function getHasPhotoAttribute()
  {
    /* @var Media $media */
    return $this->user ? (bool) $this->user->getMedia('avatar image')->first() : false;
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


  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopeInactives(Builder $query)
  {
    return $query->where('active', '=', false);
  }

  public function toArray()
  {
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'nama_pu' => $this->nama_pu,
      'alamat_pu' => $this->alamat_pu,
      'kota_pu' => $this->kota_pu,
      'prov_pu' => $this->prov_pu,
      'nama_pj' => $this->nama_pj,
      'no_kontak_pj' => $this->no_kontak_pj,
      'merk_dagang' => $this->merk_dagang,
      'no_sertifikat' => $this->no_sertifikat,
      'tgl_sertifikat' => $this->tgl_sertifikat,
      'nib' => $this->nib,
      'nib_jakpreneur' => $this->nib_jakpreneur,
      'nama_jenis_produk' => $this->nama_jenis_produk,
      'nama_skala_usaha' => $this->nama_skala_usaha,
      'has_photo' => $this->has_photo,
      'photo_path' => $this->photo_path,
      'thumbnail_photo_path' => $this->thumbnail_photo_path,
      'photo' => $this->photo,
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      // 'secret' => $this->secret,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    return $data;
  }
}
