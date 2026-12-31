<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Gate;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PelatihanWUIB extends Model implements HasMedia
{

  use HasMediaTrait;
  use HasHashSlug;
  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'ref_pelatihan_wuib';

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
    'jenis_usaha',
    'jenis_barang',
    'nama_barang',
    'kuota_peserta',
    'lokasi_pelatihan',
    'lokasi_pemberkasan',
    'penanggung_jawab',
    'ponsel_pj',
    'tanggal_mulai_pendaftaran',
    'tanggal_selesai_pendaftaran',
    'created_by',
    'kecamatan',
    'nama_penyelenggara'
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

  
  public function DetailNamaBarang()
  {
    return $this->hasMany('App\Models\bantuanUsaha', 'id', 'nama_barang');
  } 
  public function getJenisUsahaDetailAttribute()
  {
    return  JenisUsaha::where('id', $this->jenis_usaha)->first();

  }
  public function getJenisBarangDetailAttribute()
  {
    $jenis = $this->jenis_barang;

    if ($jenis == 1) {
      return 'Paket Barang';
    } else if ($jenis == 2) {
      return 'Tidak Paket Barang';
    }

  }

  public function getNamaBarangDetailAttribute()
  {
    $table = \DB::table('ref_bantuan_usaha');
    $barang = $table->select([
      'ref_bantuan_usaha.id',
      'ref_bantuan_usaha.nama_barang',
      'ref_bantuan_usaha.nama_paket',
      'ref_bantuan_usaha.kode_bantuan_usaha',
      'ref_bantuan_usaha.jumlah',
    ])
    ->join('ref_barang', 'ref_barang.bantuan_usaha_id', '=', 'ref_bantuan_usaha.id')
    ->where('ref_bantuan_usaha.id', $this->nama_barang)->first();

    return $barang;
  }
    public function getNamaAdminAttribute()
  {
    return optional($this->createdBy)->nama;
  }


  public function getCanEditAttribute()
  {
    return Gate::check('Manage WUIB');

  }
  public function getCanShowAttribute()
  {
    return Gate::check('Manage WUIB');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage WUIB');
  }
  public function getHasUploadAttribute()
  {
    return (bool) $this->getMedia('banner wuib')->first();
  }

  public function getImageBannerPathAttribute()
  {
    if ($media = $this->getMedia('banner wuib')->first()) {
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
    return (bool) $this->getMedia('banner wuib')->first();
  }

  public function getFileAttribute()
  {
    return $this->getMedia('banner wuib')->first();
  }

  public function getFileUrlAttribute()
  {
    $media = $this->getMedia('banner wuib')->first();
    $url = $media ? route('download.show',['media'=>$media->slug()]) : null;
    return $url;
    // return $media ? $media->getUrl() : null;
  }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('banner wuib')->first();
    return $media ? $media->file_name : '';
  }

  public function getFileViewerAttribute()
  {
    $media = $this->getMedia('banner wuib')->first();
    return $media ? $media->getViewer('95%','768', true) : '';
  }

  public function getFileSizeAttribute()
  {
    $media = $this->getMedia('banner event')->first();
    return $media ? $media->size : 0;
  }

}
