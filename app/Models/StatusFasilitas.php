<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Gate;

class StatusFasilitas extends Model implements HasMedia
{
  use Notifiable;
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'fasilitas_usaha';
  protected $fillable = [
    'no_kios',
    'nik',
    'nama_penyewa',
    'ponsel',
    'kode_lokasi',
    'lokasi_usaha',
    'kota_administrasi',
    'keterangan',
    'status_sewa',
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
    'can_delete',
    'secret'
  ];

  protected $secret = ''; //password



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
      'no_kios' => $this->no_kios,
      'nik' => $this->nik,
      'nama_penyewa' => $this->nama_penyewa,
      'kode_lokasi' => $this->kode_lokasi,
      'lokasi_usaha' => $this->lokasi_usaha,
      'kota_administrasi' => $this->kota_administrasi,
      'keterangan' => $this->keterangan,
      'status_sewa' => $this->status_sewa,
       'active' => $this->active,
      'has_photo' => $this->has_photo,
      'photo_path' => $this->photo_path,
      'thumbnail_photo_path' => $this->thumbnail_photo_path,
      'photo' => $this->photo,
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'nama_komersil' => $this->nama_komersil,
      'username' => $this->username,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'ponsel' => $this->ponsel,
    ];
    return $data;
  }
}
