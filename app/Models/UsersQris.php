<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class UsersQris extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'users_qris';
  protected $appends = [
    'has_upload',
    'has_image',
    'has_file',
    'image_url',
    'image_url_large',
    'thumbnail_image_url',
    'file_url',
    'file_name',
    'file_size'
  ];

  protected $fillable = [
    'profil_usaha_id',
    'user_id',
    'path_photo_ktp',
    'path_photo_user',
    'path_photo_product',
    'ms_identification_number_type_id',
    'identification_number',
    'ms_bank_id',
    'name_bank',
    'account_holder_info',
    'account_holder_name',
    'ms_business_type_id',
    'name_business_type',
    'ms_business_criteria_id',
    'name_business_criteria',
    'account_number',
    'ms_ownership_status_id',
    'name_ownership_status',
    'email_confirmation',
    'created_at',
    'updated_at',
    'verified',
    'verified_at',
    'verified_by',
    'rejected',
    'rejected_at',
    'rejected_by',
    'reason_rejected',
    'registration_source',
    'registration_json',
    'photo_selfie',
    'url_qris',
    'registration_jakpreneur',
    'last_check_at',
    'owner_phone_number'
  ];

  protected $with = [
    'media',
  ];

  protected $casts = [
    'verified' => 'boolean',
    'rejected' => 'boolean',
  ];

  public const CACHE_TAG = 'users_qris';
  public function getHasUploadAttribute()
  {
    return (bool)$this->getMedia('qris peserta')->first();
  }

  public function getHasImageAttribute()
  {
    $media = $this->getMedia('qris peserta')->first();
    return $media && starts_with($media->mime_type,'image/') ? true : false;
  }

  public function getHasFileAttribute()
  {
    $media = $this->getMedia('qris peserta')->first();
    return $media && !starts_with($media->mime_type,'image/') ? true : false;
  }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('qris peserta')->first();
    return $media ? $media->file_name : '';
  }

  public function getFileSizeAttribute()
  {
    $media = $this->getMedia('qris peserta')->first();
    return $media ? $media->size : 0;
  }

  public function getImageUrlAttribute()
  {
    $media = $this->getMedia('qris peserta')->first();
    if (! $media) return null;
    if (starts_with($media->mime_type,'image/'))
    {
      $image_path = $media ? str_replace(storage_path().'/app', '', $media->getPath()) : null;
      return $image_path ? image_template_url('medium', $image_path) : image_template_url('medium', '/images/placeholder.png');
    }
    return null;
  }

  public function getImageUrlLargeAttribute()
  {
    $media = $this->getMedia('qris peserta')->first();
    if (! $media) return null;
    if (starts_with($media->mime_type,'image/'))
    {
      $image_path = $media ? str_replace(storage_path().'/app', '', $media->getPath()) : null;
      return $image_path ? image_template_url('large', $image_path) : image_template_url('large', '/images/placeholder.png');
    }
    return null;
  }

  public function getThumbnailImageUrlAttribute()
  {
    $media = $this->getMedia('qris peserta')->first();
    if (! $media) return null;
    if (starts_with($media->mime_type,'image/'))
    {
      $image_path = $media ? str_replace(storage_path().'/app', '', $media->getPath()) : null;
      return $image_path ? image_template_url('small', $image_path) : image_template_url('small','/images/placeholder.png');
    }
    return null;
  }

  public function getFileUrlAttribute()
  {
    $media = $this->getMedia('qris peserta')->first();
    return $media ?$media->getUrl() : null;
  }


  public function scopeVerified(Builder $query)
  {
    return $query->where('verified', '=', 1);
  }

  public function scopeRejected(Builder $query)
  {
    return $query->where('rejected', '=', 1);
  }

  public function toSearchableArray()
  {
    return [
      'name_bank' => $this->name_bank,
      'name_business_type' => $this->name_business_type,
    ];
  }

  public function toArray()
  {
    $attributes = parent::toArray();
    return $attributes;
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

  public function user() {
    return $this->belongsTo('App\Models\User', 'user_id');
  }

  public function usaha() {
    return $this->belongsTo('App\Models\V2\ProfilUsaha', 'profil_usaha_id');
  }
  public function profilUsaha() {
    return $this->hasMany('App\Models\V2\ProfilUsaha', 'id', 'profil_usaha_id');
  }
}