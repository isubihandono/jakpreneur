<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Gate;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PelatihanDigital extends Model implements HasMedia
{

  use HasMediaTrait;
  use HasHashSlug;
  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'ref_pelatihan_digital';

  /**
   * The primary key associated with the table.
   *
   * @var string
   */
  // protected $primaryKey = 'id';
  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'nama_pelatihan',
    // 'jenis_usaha',
    // 'jenis_barang',
    // 'nama_barang',
    'pelatihan_link',
    'lokasi_pelatihan',
    // 'lokasi_pemberkasan',
    'penanggung_jawab',
    'ponsel_penanggung_jawab',
    'tanggal_mulai_pendaftaran',
    'tanggal_selesai_pendaftaran',
    'kecamatan',
    'created_by',
    'active',
    // 'nama_penyelenggara'
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = [
    'can_edit',
    'can_show',
    'can_delete',
  ];

  /**
   * The attributes that should be hidden for arrays.
   *
   * @var array
   */
  protected $hidden = ['media'];


  public const CACHE_TAG = 'wuib';

   public function createdBy()
  {
    return $this->belongsTo(ProfilAdmin::class, 'created_by','nrk');
  }

  public function profilPenanggungJawab()
  {
    return $this->belongsTo(ProfilPendamping::class, 'penanggung_jawab', 'id');
  }

  // public function getPenanggungJawabDetAttribute()
  // {
  //   $cek = ProfilPendamping::where('id', $this->penanggung_jawab)->first();

  //   return $cek;
  // }

  // public function getNamaSkpdAttribute()
  // {
  //   $pj = $this->getPenanggungJawabDetAttribute();

  //   $cek = Skpd::where('id', $pj->skpd_id)->first();

  //   return $cek;
  //   // dd($pj);
  // }

    public function getNamaAdminAttribute()
  {
    return optional($this->createdBy)->nama;
  }


  public function getCanEditAttribute()
  {
    return Gate::check('Manage Digital');

  }
  public function getCanShowAttribute()
  {
    return Gate::check('Manage Digital');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Digital');
  }
  public function getHasUploadAttribute()
  {
    return (bool) $this->getMedia('banner digital')->first();
  }

  public function getImageBannerPathAttribute()
  {
    if ($media = $this->getMedia('banner digital')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }
    return '/images/comingsoonpelatihan.jpg';
  }

  public function getThumbnailImagePathAttribute()
  {
    return image_template_url('small', $this->image_banner_path);
  }

  public function getImageBannerAttribute()
  {
    return image_template_url('large', $this->image_banner_path);
  }

  public function getOriginalImageBannerAttribute()
  {
    return image_template_url('original', $this->image_banner_path);
  }

  public function getHasImageBannerAttribute()
  {
    return (bool) $this->getMedia('banner digital')->first();
  }

  public function getFileAttribute()
  {
    return $this->getMedia('banner digital')->first();
  }

  public function getFileUrlAttribute()
  {
    $media = $this->getMedia('banner digital')->first();
    $url = $media ? route('download.show',['media'=>$media->slug()]) : null;
    return $url;
    // return $media ? $media->getUrl() : null;
  }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('banner digital')->first();
    return $media ? $media->file_name : '';
  }

  public function getFileViewerAttribute()
  {
    $media = $this->getMedia('banner digital')->first();
    return $media ? $media->getViewer('95%','768', true) : '';
  }

  public function getFileSizeAttribute()
  {
    $media = $this->getMedia('banner event')->first();
    return $media ? $media->size : 0;
  }

 }
