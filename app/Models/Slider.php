<?php

namespace App\Models;

use App\Models\SliderLink;
use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class Slider extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $appends = [
    'has_slide_image',
    'image',
    'original_image',
    'slide_image_path',
    'thumbnail_image_path',
    'can_edit',
    'can_delete',
  ];

  protected $fillable = [
    'title',
    'description',
    'active',
  ];

  protected $with = [
    'links',
    'media',
  ];

  protected $casts = [
    'active' => 'boolean',
    'has_featured_image' => 'boolean',
  ];


  public function getCanEditAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getHasSlideImageAttribute()
  {
        /* @var Media $media */
    return (bool)$this->getMedia('slide image')->first();
  }

  public function getSlideImagePathAttribute()
  {
    /** @var Media $media */
    if ($media = $this->getMedia('slide image')->first()) {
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

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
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
    $attributes['links'] = $this->links()->select('id','url','title','icon')->get()->toArray();

    return $attributes;
  }

  public function links()
  {
    return $this->hasMany(SliderLink::class,'slide_id');
  }
}
