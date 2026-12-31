<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PesertaDokumen extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'peserta_dokumen';
  protected $fillable = [
    'peserta_id',
    'jenis_dokumen_id',
    'nama',
    'keterangan',
    'active',
  ];

  protected $casts = [
    'active' => 'boolean',
  ];

  protected $with = [
    'media',  //dokumen peserta
    'jenis'
  ];

  protected $appends = [
    'can_edit',
    'can_delete',
    'can_view',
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


  public function peserta()
  {
      return $this->belongsTo('App\Models\ProfilPeserta', 'peserta_id');
  }

  public function jenis()
  {
      return $this->belongsTo('App\Models\JenisDokumen', 'jenis_dokumen_id');
  }


  public function getCanViewAttribute()
  {
    return Gate::check('Upload Dokumen Sendiri');
  }

  public function getCanEditAttribute()
  {
    // return Gate::check('Upload Dokumen Sendiri');
    return false; //no edit, delete dokumen only
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Upload Dokumen Sendiri');
  }

  public function getHasUploadAttribute()
  {
    return (bool)$this->getMedia('dokumen peserta')->first();
  }

  public function getHasImageAttribute()
  {
    $media = $this->getMedia('dokumen peserta')->first();
    return $media && starts_with($media->mime_type,'image/') ? true : false;
  }

  public function getHasFileAttribute()
  {
    $media = $this->getMedia('dokumen peserta')->first();
    return $media && !starts_with($media->mime_type,'image/') ? true : false;
  }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('dokumen peserta')->first();
    return $media ? $media->file_name : '';
  }

  public function getFileSizeAttribute()
  {
    $media = $this->getMedia('dokumen peserta')->first();
    return $media ? $media->size : 0;
  }

  public function getImageUrlAttribute()
  {
    $media = $this->getMedia('dokumen peserta')->first();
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
    $media = $this->getMedia('dokumen peserta')->first();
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
    $media = $this->getMedia('dokumen peserta')->first();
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
    $media = $this->getMedia('dokumen peserta')->first();
    return $media ?$media->getUrl() : null;
  }


  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopeInactives(Builder $query)
  {
    return $query->where('active', '=', false);
  }


  // public function toArray()
  // {
  //   $data = parent::toArray();
  //   return $data;
  // }
}
