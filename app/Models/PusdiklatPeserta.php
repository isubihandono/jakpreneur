<?php

namespace App\Models;
use App\Models\PesertaEvent;
use App\Models\ProdukUsaha;
use App\Models\ProfilPeserta;
use App\Models\UsersQris;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Gate;

class PusdiklatPeserta extends Model implements HasMedia
{
  use Notifiable;
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'users_profil_usaha';
  protected $fillable = [
    'user_id',
    'jenis_usaha',
    'status_badan_usaha',
    'nama_lengkap_perusahaan',
    'nama_komersil',
    'nib',
    'modal_usaha',
    'npwp',
    'mulai_beroperasi',
    'tempat_usaha',
    'alamat_usaha',
    'provinsi',
    'kabupaten',
    'kecamatan',
    'kelurahan',
    'no_rt',
    'no_rw',
    'geotagging',
    'email',
    'ponsel',
    'website_utama',
    'alamat_rumah',
     'verifikasi',
    'note'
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
    // return auth()->check();
  }

  public function getCanEditAttribute()
  {
    //admin tidak bisa diubah oleh admin hanya bisa diubah oleh admin masing-masing
    return true;
  }

  public function getCanDeleteAttribute()
  {
    // return Gate::check('Manage User');  //hanya admin yg bisa hapus admin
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

  public const CACHE_TAG = 'pusdiklat';

  
}
