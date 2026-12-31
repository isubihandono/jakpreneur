<?php

namespace App\Models;

use Gate;
use Spatie\Tags\HasTags;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PesertaPemasaran extends Model implements HasMedia
{
  use HasTags;
  use HasMediaTrait;  //can upload max 2 foto @1MB
  use HasHashSlug;

  protected $table = 'peserta_pemasaran';
  protected $fillable = [
    'peserta_id',
    'peserta_kelompok_sasaran_id',
    'nama',
    'lokasi',
    'mulai',
    'selesai',
    'penyelenggara',
    'keterangan',
  ];

  //with media 'foto pemasaran'
  // protected $with = ['media'];
  protected $dates = ['mulai', 'selesai'];

  protected $appends = ['can_edit', 'can_delete', 'can_view'];


  public function peserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta', 'peserta_id');
  }

  public function pesertaKelompokSasaran()
  {
    return $this->belongsTo('App\Models\PesertaKelompokSasaran', 'peserta_kelompok_sasaran_id');
  }


  public function getCanViewAttribute()
  {
    return Gate::check('Manage Pemasaran Sendiri');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Pemasaran Sendiri');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Pemasaran Sendiri');
  }

  public function getHasGambarAttribute()
  {
    return (bool) $this->getMedia('foto pemasaran')->first();
  }

  public function getGambarAttribute()
  {
    return $this->getMedia('foto pemasaran');
  }  

  public function toArray()
  {
    $data = parent::toArray();
    $data['gambar'] = $this->has_gambar ? $this->gambar->map(function($img){
      $image_path = str_replace(storage_path().'/app', '', $img->getPath());
      $thumbnail = image_template_url('small', $image_path);
      $large = image_template_url('large', $image_path);
      return [
        'id'=>$img->id,
        'slug_path'=>$img->slug_path,
        'file_url'=>$img->getUrl(),
        'image_url'=> $large,
        'thumbnail_url'=> $thumbnail,
        'file_name'=>$img->file_name,
        'file_size'=>$img->size,
      ];
    }) : [];
    $data['mulai'] = optional($this->mulai)->format('d M Y H:i');
    $data['selesai'] = optional($this->selesai)->format('d M Y H:i');
    $data['created_at'] = optional($this->created_at)->format('d M Y H:i');
    $data['updated_at'] = optional($this->updated_at)->format('d M Y H:i');
    return $data;
  }
}