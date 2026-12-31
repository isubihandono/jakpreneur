<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PenghargaanUsaha extends Model implements HasMedia
{
    use HasMediaTrait;

    protected $table = "penghargaan_usaha";

    protected $fillable = [
        'id',
        'user_id',
        'jenis_penghargaan',
        'nama_penghargaan',
        'pemberi_penghargaan',
        'tanggal_penghargaan',
        'status',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'status' => 'boolean',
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
        return $query->where('status', '=', 1);
    }

    public function getHasUploadAttribute()
    {
      return (bool)$this->getMedia('dokumen penghargaan usaha')->first();
    }

    public function getHasImageAttribute()
    {
      $media = $this->getMedia('dokumen penghargaan usaha')->first();
      return $media && starts_with($media->mime_type,'image/') ? true : false;
    }

    public function getHasFileAttribute()
    {
      $media = $this->getMedia('dokumen penghargaan usaha')->first();
      return $media && !starts_with($media->mime_type,'image/') ? true : false;
    }

    public function getFileNameAttribute()
    {
      $media = $this->getMedia('dokumen penghargaan usaha')->first();
      return $media ? $media->file_name : '';
    }

    public function getFileSizeAttribute()
    {
      $media = $this->getMedia('dokumen penghargaan usaha')->first();
      return $media ? $media->size : 0;
    }

    public function getImageUrlAttribute()
    {
      $media = $this->getMedia('dokumen penghargaan usaha')->first();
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
      $media = $this->getMedia('dokumen penghargaan usaha')->first();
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
      $media = $this->getMedia('dokumen penghargaan usaha')->first();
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
      $media = $this->getMedia('dokumen penghargaan usaha')->first();
      return $media ?$media->getUrl() : null;
    }


    public function peserta()
    {
      return $this->belongsTo('App\Models\PesertaProfil', 'id', 'profil_usaha_id');
    }
}
