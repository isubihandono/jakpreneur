<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Gate;

class DataKurasi extends Model implements HasMedia
{
  use Notifiable;
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'data_kurasi';
  protected $fillable = [
    'nik',
    'email',
    'ponsel',
    'nama',
    'active'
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
  ];

   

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
    return Gate::check('Manage User');  //hanya admin yg bisa hapus admin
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
      'nik' => $this->nik,
      'nama' => $this->nama,
      'tanggal_kurasi' => $this->tanggal_kurasi,
      'jenis_kelamin' => $this->jenis_kelamin,
      'usia' => $this->usia,
      'wilayah' => $this->wilayah,
      'nama_produk' => $this->nama_produk,
      'jenis_produk' => $this->jenis_produk,
      'kategori_produk' => $this->kategori_produk,
      'mulai_usaha' => $this->mulai_usaha,
      'ponsel' => $this->ponsel,
      'instagram' => $this->instagram,
      'penilaian' => $this->penilaian,
      'rating' => $this->rating,
      'catatatan' => $this->catatatan,
      'nama_reaktivasi' => $this->nama_reaktivasi,
      'nama_komersil' => $this->nama_komersil,
      'active' => $this->active,
      'has_photo' => $this->has_photo,
      'photo_path' => $this->photo_path,
      'thumbnail_photo_path' => $this->thumbnail_photo_path,
      'photo' => $this->photo,
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'secret' => $this->secret,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    return $data;
  }
}
