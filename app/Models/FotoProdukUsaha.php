<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class FotoProdukUsaha extends Model implements HasMedia
{
  use HasMediaTrait;

  protected $table = "foto_produk_usaha";

  protected $fillable = [
      'id',
      'produk_usaha_id',
      'filename',
      'verifikasi',
      'verif_by',
  ];


  protected $with = [
    'media',  //dokumen peserta
  ];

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

  public function scopeActives(Builder $query)
  {
      return $query->where('verifikasi', '=', 1);
  }

  public function getHasUploadAttribute()
  {
    return (bool)$this->getMedia('foto produk usaha katalog')->first();
  }

  public function getHasImageAttribute()
  {
    $media = $this->getMedia('foto produk usaha katalog')->first();
    return $media && starts_with($media->mime_type,'image/') ? true : false;
  }

  public function getHasFileAttribute()
  {
    $media = $this->getMedia('foto produk usaha katalog')->first();
    return $media && !starts_with($media->mime_type,'image/') ? true : false;
  }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('foto produk usaha katalog')->first();
    return $media ? $media->file_name : '';
  }

  public function getFileSizeAttribute()
  {
    $media = $this->getMedia('foto produk usaha katalog')->first();
    return $media ? $media->size : 0;
  }

  public function getImageUrlAttribute()
  {
    $media = $this->getMedia('foto produk usaha katalog')->first();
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
    $media = $this->getMedia('foto produk usaha katalog')->first();
    if (! $media) return null;
    if (starts_with($media->mime_type,'image/'))
    {
      $image_path = $media ? str_replace(storage_path().'/app', '', $media->getPath()) : null;
      return $image_path ? image_template_url('large', $image_path) : image_template_url('large', '/images/placeholder.png');
    }
    return null;
  }

  public function getImageUrlOriginalAttribute()
  {
    $media = $this->getMedia('foto produk usaha katalog')->first();
    if (! $media) return null;
    if (starts_with($media->mime_type,'image/'))
    {
      $image_path = $media ? str_replace(storage_path().'/app', '', $media->getPath()) : null;
      return $image_path ? image_template_url('original', $image_path) : image_template_url('original', '/images/placeholder.png');
    }
    return null;
  }

  public function getThumbnailImageUrlAttribute()
  {
    $media = $this->getMedia('foto produk usaha katalog')->first();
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
    $media = $this->getMedia('foto produk usaha katalog')->first();
    return $media ?$media->getUrl() : null;
  }


  public function produk()
  {
    return $this->belongsTo('App\Models\ProdukUsaha', 'id', 'produk_usaha_id');
  }
}
