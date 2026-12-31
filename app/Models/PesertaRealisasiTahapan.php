<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PesertaRealisasiTahapan extends Model implements HasMedia
{
  use HasMediaTrait;  //collection 'realisasi peserta'
  use HasHashSlug;

  protected $table = 'peserta_realisasi_tahapan';
  protected $fillable = [
    'peserta_tahapan_id',
    'aktifitas_tahapan_id',
    'rencana',
    'realisasi',
    'status', //Belum Mulai, Berproses, Selesai (selesai->true)
    'keterangan',
    'selesai',  //mark as done; true/false
  ];

  // protected $with = ['media'];
  protected $casts = [
    'selesai' => 'boolean',
  ];
  protected $appends = [
    'can_edit',
    'can_delete',
    'nama_aktifitas',
    'penjelasan',
    'has_image',
    'image_url',
    'thumbnail_image_url',
    'has_file',
    'has_upload',
    'file_url',
    'file_name',
    'file_size',
  ];


  public function pesertaTahapan()
  {
    return $this->belongsTo('App\Models\PesertaTahapan', 'peserta_tahapan_id');
  }

  public function aktifitasTahapan()
  {
    return $this->belongsTo('App\Models\AktifitasTahapan', 'aktifitas_tahapan_id');
  }

  public function getHasUploadAttribute()
  {
    return (bool)$this->getMedia('realisasi peserta')->first();
  }

  public function getHasImageAttribute()
  {
    $media = $this->getMedia('realisasi peserta')->first();
    return $media && starts_with($media->mime_type,'image/') ? true : false;
  }

  public function getHasFileAttribute()
  {
    $media = $this->getMedia('realisasi peserta')->first();
    return $media && !starts_with($media->mime_type,'image/') ? true : false;
  }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('realisasi peserta')->first();
    return $media ? $media->file_name : '';
  }

  public function getFileSizeAttribute()
  {
    $media = $this->getMedia('realisasi peserta')->first();
    return $media ? $media->size : 0;
  }

  public function getFileBuktiAttribute()
  {
    return $this->getMedia('realisasi peserta')->first();
  }

  public function getImageUrlAttribute()
  {
    $media = $this->getMedia('realisasi peserta')->first();
    $image_path = $media ? str_replace(storage_path().'/app', '', $media->getPath()) : null;
    return $image_path ? image_template_url('medium', $image_path) : image_template_url('medium', '/images/placeholder.png');
  }

  public function getThumbnailImageUrlAttribute()
  {
    $media = $this->getMedia('realisasi peserta')->first();
    $image_path = $media ? str_replace(storage_path().'/app', '', $media->getPath()) : null;
    return $image_path ? image_template_url('small', $image_path) : image_template_url('small','/images/placeholder.png');
  }

  public function getFileUrlAttribute()
  {
    $media = $this->getMedia('realisasi peserta')->first();
    return $media ?$media->getUrl() : '';
  }

  public function getNamaAktifitasAttribute()
  {
    $aktifitas = $this->aktifitasTahapan;
    return $aktifitas ? $aktifitas->nama : '';
  }

  public function getPenjelasanAttribute()
  {
    $aktifitas = $this->aktifitasTahapan;
    return $aktifitas ? $aktifitas->keterangan : '';
  }

  public function getCanEditAttribute()
  {
    $peserta_id = $this->pesertaTahapan ? $this->pesertaTahapan->peserta_id : null;
    return Gate::check('Manage Peserta') || auth()->user()->peserta_id == $peserta_id;
  }

  public function getCanDeleteAttribute()
  {
    $peserta_id = $this->pesertaTahapan ? $this->pesertaTahapan->peserta_id : null;
    return Gate::check('Manage Peserta') || auth()->user()->peserta_id == $peserta_id;
  }


  public function toArray()
  {
    $data = parent::toArray();
    // $data['pelatihan'] = $this->pelatihan ? $this->pelatihan->toArray():[];
    return $data;
  }
}
