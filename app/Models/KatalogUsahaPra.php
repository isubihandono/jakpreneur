<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Spatie\Tags\HasTags;

class KatalogUsahaPra extends Model implements HasMedia
{
  use HasTags;
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'katalog_usaha_pra';
  protected $fillable = [
    'peserta_id',
    'peserta_kelompok_sasaran_id',
    'nama_produk',
    'alamat',
    'website',
    'telp',
    'harga_min',
    'harga_max',
    'keterangan',
    'active',
    'published',
    'provinsi_id',
    'kabupaten_id',
    'kecamatan_id',
    'kelurahan_id',
    'profil_usaha_id'
  ];

  //with media '
  protected $appends = [
    'can_edit',
    'can_delete',
    'can_view',
  ];

  protected $casts = [
    'active' => 'boolean',
    'published' => 'boolean'
  ];

  public function peserta()
  {
    return $this->belongsTo('App\Models\PesertaPraPkt', 'peserta_id');
  }

  public function pesertaKelompokSasaran()
  {
    return $this->belongsTo('App\Models\PesertaKelompokSasaran', 'peserta_kelompok_sasaran_id');
  }

  public function pesertaProfilUsaha()
  {
    return $this->hasOne(PesertaPraProfilUsaha::class, 'id', 'profil_usaha_id');
  }

  public function provinsi()
  {
    return $this->hasOne(Provinsi::class, 'id', 'provinsi_id');
  }

  public function kabupaten()
  {
    return $this->hasOne(Kabupaten::class, 'id', 'kabupaten_id');
  }

  public function kecamatan()
  {
    return $this->hasOne(Kecamatan::class, 'id', 'kecamatan_id');
  }

  public function kelurahan()
  {
    return $this->hasOne(Kelurahan::class, 'id', 'kelurahan_id');
  }

  public function getCanViewAttribute()
  {
    return true;
    // return Gate::check('Manage Katalog Sendiri');
  }

  public function getCanEditAttribute()
  {
    return true;
    // return Gate::check('Manage Katalog Sendiri');
  }

  public function getCanDeleteAttribute()
  {
    return true;
    // return Gate::check('Manage Katalog Sendiri');
  }

  public function getHasGambarAttribute()
  {
    return (bool) $this->getMedia('gambar produk')->first();
  }

  public function getGambarAttribute()
  {
    return $this->getMedia('gambar produk');
  }

  public function getHasKartuAttribute()
  {
    return (bool) $this->getMedia('kartu nama')->first();
  }

  public function getKartuAttribute()
  {
    return $this->getMedia('kartu nama')->first();
  }

  public function getKartuUrlAttribute()
  {
    $media = $this->getMedia('kartu nama')->first();
    $image_path = $media ? str_replace(storage_path() . '/app', '', $media->getPath()) : null;
    return $image_path ? image_template_url('large', $image_path) : image_template_url('medium', '/images/placeholder.png');
  }

  public function getKartuThumbnailUrlAttribute()
  {
    $media = $this->getMedia('kartu nama')->first();
    $image_path = $media ? str_replace(storage_path() . '/app', '', $media->getPath()) : null;
    return $image_path ? image_template_url('small', $image_path) : image_template_url('small', '/images/placeholder.png');
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopePublished(Builder $query)
  {
    return $query->where('published', '=', true);
  }

  public function scopeInactives(Builder $query)
  {
    return $query->where('active', '=', false);
  }

  public function toArray()
  {
    $data = parent::toArray();
    $data['gambar'] = $this->has_gambar ? $this->gambar->map(function ($img) {
      $image_path = str_replace(storage_path() . '/app', '', $img->getPath());
      $thumbnail = image_template_url('small', $image_path);
      $large = image_template_url('large', $image_path);
      return [
        'id' => $img->id,
        'slug_path' => $img->slug_path,
        'file_url' => $img->getUrl(),
        'image_url' => $large,
        'thumbnail_url' => $thumbnail,
        'file_name' => $img->file_name,
        'file_size' => $img->size,
      ];
    }) : [];
    $data['kartu'] = $this->has_kartu ? [
      'id' => $this->kartu->id,
      'slug_path' => $this->kartu->slug_path,
      'file_url' => $this->kartu->getUrl(),
      'image_url' => $this->kartu_url,
      'thumbnail_url' => $this->kartu_thumbnail_url,
      'file_name' => $this->kartu->file_name,
      'file_size' => $this->kartu->size,
    ] : [];
    $data['peserta'] = $this->peserta ? [
      'id' => $this->peserta->id,
      'slug_path' => $this->peserta->slug_path,
      'has_photo' => $this->peserta->has_photo,
      'photo_path' => $this->peserta->photo_path,
      'thumbnail_photo_path' => $this->peserta->thumbnail_photo_path,
      'photo' => $this->peserta->photo,
      'email' => $this->peserta->email,
      'ponsel' => $this->peserta->ponsel,
      'nama' => $this->peserta->nama,
      'alamat' => $this->peserta->alamat,
      'no_rt' => $this->peserta->no_rt,
      'no_rw' => $this->peserta->no_rw,
      'kelurahan' => $this->peserta->kelurahan,
      'kecamatan' => $this->peserta->kecamatan,
      'kabupaten' => $this->peserta->kabupaten,
      'provinsi' => $this->peserta->provinsi,
    ] : null;
    $data['provinsi'] = $this->provinsi ? $this->provinsi : null;
    $data['kabupaten'] = $this->kabupaten;
    $data['kecamatan'] = $this->kecamatan;
    $data['kelurahan'] = $this->kelurahan;
    $data['profil_usaha'] = $this->pesertaProfilUsaha;

    return $data;
  }

}
