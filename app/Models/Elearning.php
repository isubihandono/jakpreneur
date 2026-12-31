<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class Elearning extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'cms_elearning';
  protected $appends = [
    'has_slide_image',
    'image',
    'original_image',
    'video',
    'video_cover',
    'video_thumbnail',
    'slide_image_path',
    'thumbnail_image_path',
    'can_edit',
    'can_delete',
    'has_file_materi',
    'file_materi_url',
    'file_materi_name',
    'file_materi_viewer',
  ];

  protected $fillable = [
    'watch_id',
    'title',
    'description',
    'active',
    'nama_penyelenggara',
    'type',
  ];

  // protected $with = [
  //   'media',
  // ];

  protected $casts = [
    'active' => 'boolean',
  ];

  public const CACHE_TAG = 'elearning';

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Elearning');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Elearning');
  }

  public function getVideoAttribute()
  {
    //youtube video url
    return 'https://www.youtube.com/embed/'.$this->watch_id;
    // return 'https://youtu.be/'.$this->watch_id;
  }

  public function getVideoCoverAttribute()
  {
    //youtube video url
    return 'https://i.ytimg.com/vi/'.trim($this->watch_id).'/hqdefault.jpg';
    //return '/images/placeholder.png';
  }

  public function getVideoThumbnailAttribute()
  {
    //youtube video url
    return 'https://i.ytimg.com/vi/'.trim($this->watch_id).'/default.jpg';
  }

  public function getHasSlideImageAttribute()
  {
        /* @var Media $media */
    return (bool)$this->getMedia('elearning')->first();
  }

  public function getSlideImagePathAttribute()
  {
    /** @var Media $media */
    if ($media = $this->getMedia('elearning')->first()) {
      // return $media->getUrl();
      // return str_replace(config('app.url'), '', $media->getUrl());
      return str_replace(storage_path().'/app', '', $media->getPath());
    }

    return '/images/placeholder.png';
  }

  public function getThumbnailImagePathAttribute()
  {
    return image_template_url('medium', $this->slide_image_path);
  }

  public function getImageAttribute()
  {
    return image_template_url('slide', $this->slide_image_path);
  }

  public function getOriginalImageAttribute()
  {
    return image_template_url('original', $this->slide_image_path);
  }

  public function getHasFileMateriAttribute()
  {
    return (bool) $this->getMedia('materi_elearning')->first();
  }

  public function getFileMaterittribute()
  {
    return $this->getMedia('materi_elearning')->first();
  }

  public function getFileMateriUrlAttribute()
  {
    $media = $this->getMedia('materi_elearning')->first();
    return $media ? route('download.show', ['media' => $media->slug()]) : null;
  }

  public function getFileMateriNameAttribute()
  {
    $media = $this->getMedia('materi_elearning')->first();
    return $media ? $media->name : '';
  }

  public function getFileMateriViewerAttribute()
  {
    $media = $this->getMedia('materi_elearning')->first();
    return $media ? $media->getViewer('95%', '768', true) : '';
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopeVideos(Builder $query)
  {
    return $query->where('type', '=', 1);
  }

  public function scopeMateri(Builder $query)
  {
    return $query->where('type', '=', 2);
  }

  public function getPenyelenggaraDetailAttribute()
  {
    $cek = Skpd::where('kode', $this->nama_penyelenggara)->first();
    return $cek;
  }

  public function scopeInactives(Builder $query)
  {
    return $query->where('active', '=', false);
  }

  public function toSearchableArray()
  {
    return [
      'id' => $this->id,
      'title' => $this->title,
      'description' => $this->description,
      'active' => $this->active,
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
}
