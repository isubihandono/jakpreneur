<?php

namespace App\Models;

use App\Models\FotoProdukUsaha;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class ProdukUsaha extends Model implements HasMedia
{
    use HasMediaTrait, HasHashSlug;

    protected $table = "produk_usaha";

    protected $fillable = [
        'id',
        'profil_usaha_id',
        'nama_produk',
        'harga_asli',
        'harga_diskon',
        'diskon_persen',
        'diskon_is_manual',
        'deskripsi',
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

    public const CACHE_TAG = 'produk-usaha';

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
      return (bool)$this->getMedia('foto katalog produk usaha')->first();
    }

    public function getHasImageAttribute()
    {
      $media = $this->getMedia('foto katalog produk usaha')->first();
      return $media && starts_with($media->mime_type,'image/') ? true : false;
    }

    public function getHasFileAttribute()
    {
      $media = $this->getMedia('foto katalog produk usaha')->first();
      return $media && !starts_with($media->mime_type,'image/') ? true : false;
    }

    public function getFileNameAttribute()
    {
      $media = $this->getMedia('foto katalog produk usaha')->first();
      return $media ? $media->file_name : '';
    }

    public function getFileSizeAttribute()
    {
      $media = $this->getMedia('foto katalog produk usaha')->first();
      return $media ? $media->size : 0;
    }

    public function getImageUrlAttribute()
    {
      $media = $this->getMedia('foto katalog produk usaha')->first();
      if (!$media) return null;
      if (starts_with($media->mime_type,'image/'))
      {
        $image_path = $media ? str_replace(storage_path().'/app', '', $media->getPath()) : null;
        return $image_path ? image_template_url('medium', $image_path) : image_template_url('medium', '/images/placeholder.png');
      }
      return null;
    }

    public function getImageUrlLargeAttribute()
    {
      $media = $this->getMedia('foto katalog produk usaha')->first();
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
      $media = $this->getMedia('foto katalog produk usaha')->first();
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
      $media = $this->getMedia('foto katalog produk usaha')->first();
      return $media ?$media->getUrl() : null;
    }

    public function profil()
    {
      return $this->belongsTo('App\Models\V2\ProfilUsaha', 'id', 'profil_usaha_id');
    }

    public function profilUsaha()
    {
      return $this->hasOne('App\Models\V2\ProfilUsaha', 'id', 'profil_usaha_id');
    }

    public function foto()
    {
      return $this->hasMany(FotoProdukUsaha::class, 'produk_usaha_id', 'id');
    }

    public function produkKurasi()
    {
      return $this->hasOne('App\Models\PesertaKurasiDetail', 'produk_id', 'id');
    }

    public function getPhotosAttribute()
    {
      return $this->foto ? $this->foto()->whereNotNull('filename')->get() : [];
    }

    public function getVerifiedPhotosAttribute()
    {
      return $this->foto ? $this->foto()->whereNotNull('filename')->where('verifikasi', 1)->get() : [];
    }

    public function getHasPhotoAttribute()
    {
      return (bool)$this->photos->first();
    }
}
