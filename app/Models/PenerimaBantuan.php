<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Gate;

class PenerimaBantuan extends Model implements HasMedia
{
  use Notifiable;
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'penerima_bantuan';
  protected $fillable = [
    'nik',
    'alamat',
    'Kecamatan',
    'ponsel',
    'nama',
    'tgl_pelatihan',
    'tanggal_mulai',
    'tanggal_selesai',
    'alat_yang_diterima',
    'tanggal_reaktivasi',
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

  
}
