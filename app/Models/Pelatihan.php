<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class Pelatihan extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;
  /**
   * The table associated with the model.
   *
   * @var string
   */

  protected $table = 'ref_pelatihan';
  protected $fillable = [
    'jenis_pelatihan_id',
    'pelatihan_dokumen_id',
    'lokasi',
    'nama',
    'keterangan',
    'active',
    'berkas_mulai',
    'berkas_selesai',
    'berkas_lokasi',
    'berkas_keterangan',
    'skpd_id',
    'validator',
    'jenis_usaha_id',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'active' => 'boolean',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = [
    'can_view',
    'can_edit',
    'can_delete',
    'total_kuota',
    'total_peserta',
    'sisa_kuota_aktif',
    'is_wirausaha',
    'image_banner_path',
    'thumbnail_image_path',
    'image_banner',
    'has_image_banner',
    'original_image_banner'
  ];

  /**
   * The attributes that should be hidden for arrays.
   *
   * @var array
   */

  protected $hidden = ['media'];

  public const CACHE_TAG = 'pelatihan';

  public function jenis()
  {
    return $this->belongsTo('App\Models\JenisPelatihan', 'jenis_pelatihan_id');
  }

  public function jenisUsaha()
  {
    return $this->belongsTo('App\Models\JenisUsaha', 'jenis_usaha_id', 'id');
  }

  public function dokumen()
  {
    return $this->belongsTo('App\Models\PelatihanDokumen', 'pelatihan_dokumen_id');
  }

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'skpd_id', 'id');
  }

  public function kelompokSasarans()
  {
    return $this->belongsToMany('App\Models\KelompokSasaran', 'ref_kelompok_sasaran_pelatihan', 'pelatihan_id', 'kelompok_sasaran_id');
  }

  public function angkatans()
  {
    return $this->hasMany('App\Models\PelatihanAngkatan', 'pelatihan_id');
  }

  public function pesertas()
  {
    return $this->hasMany('App\Models\PesertaPelatihan', 'pelatihan_id');
  }

  public function antrians()
  {
    return $this->hasMany('App\Models\PesertaPelatihanAntrian', 'pelatihan_id');
  }

  public function getTotalKuotaAttribute()
  {
    return $this->angkatans()->sum('kuota');
    // return $this->angkatans()->actives()->where('mulai','>' ,date('Y-m-d H:i'))->sum('kuota');
  }

  public function getSisaKuotaAktifAttribute()
  {
    $kuota = $this->angkatans()->actives()->where('mulai','>',date('Y-m-d H:i'))->sum('kuota');
    $angkatans = $this->angkatans()->actives()->where('mulai','>',date('Y-m-d H:i'))->get();
    $sumPeserta = $angkatans->reduce(function($carry, $item){
      return $carry + $item->sum_peserta;
    },0);

    return $kuota - $sumPeserta;
  }

  public function getTotalPesertaAttribute()
  {
    // $sumPeserta = $this->angkatans->reduce(function($carry, $item){
    //   return $carry + $item->sum_peserta;
    // },0);
    // return $sumPeserta;
    return $this->pesertas->count();
  }

  public function getCanViewAttribute()
  {
    return true;
    // return Gate::check('Manage Pelatihan SKPD');
  }

  public function getCanEditAttribute()
  {
    if (auth()->guest()) return false;
    return auth()->user()->is_admin_skpd;
    // return Gate::check('Manage Pelatihan SKPD');
  }

  public function getCanDeleteAttribute()
  {
    if (auth()->guest()) return false;
    return auth()->user()->is_admin_skpd;
    // return Gate::check('Manage Pelatihan SKPD');
  }

  public function getIsWirausahaAttribute()
  {
    $ks = $this->kelompokSasarans()->first();
    if (!$ks) return false;
    if ($ks->verifikator === config('pkt.verifikator_wirausaha')) return true;
    return false;
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function toArray()
  {
    // $data = parent::toArray();
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      // 'jenis_pelatihan_id' => $this->jenis_pelatihan_id,
      // 'pelatihan_dokumen_id' => $this->pelatihan_dokumen_id,
      'lokasi' => $this->lokasi,
      'nama' => $this->nama,
      'keterangan' => $this->keterangan,
      'berkas_mulai' => $this->berkas_mulai,
      'berkas_selesai' => $this->berkas_selesai,
      'berkas_lokasi' => $this->berkas_lokasi,
      'berkas_keterangan' => $this->berkas_keterangan,
      'skpd_id' => $this->skpd_id,
      'jenis_usaha_id' => $this->jenis_usaha_id,
      // 'validator' => $this->validator,
      'active' => $this->active,
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'total_kuota' => $this->total_kuota,
      'total_peserta' => $this->total_peserta,
      'sisa_kuota_aktif' => $this->sisa_kuota_aktif,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'image_banner_url' => $this->url_image_banner,
      'original_image_banner' => $this->original_image_banner,
      'image_baner' => $this->image_banner,
      'image_banner_image_path' => $this->image_banner_path,
      'image_banner_thumbnail_path' => $this->thumbnail_image_path,
    ];
    $jadwal_aktif = $this->angkatans()->whereDate('mulai', '>=', \Carbon\Carbon::now()->format('Y-m-d'))->get();
    $data['jadwal_aktif']=$jadwal_aktif ? $jadwal_aktif->map(function($item){
      return [
        'id' => $item->id,
        'slug_path' => $item->slug_path,
        'nama' => $item->nama,
        'keterangan' => $item->keterangan,
        'active' => $item->active,
        'mulai' => optional($item->mulai)->format('d M Y H:i'),
        'selesai' => optional($item->selesai)->format('d M Y H:i'),
        'kuota' => $item->kuota,
        'sisa_kuota' => $item->sisa_kuota,
        'sum_peserta' => $item->sum_peserta,
      ];
    }):null ;
    $data['skpd'] = $this->skpd ? $this->skpd->toArray() : null;
    $data['jenis_usaha'] = $this->jenisUsaha ? $this->jenisUsaha->toArray() : null;
    // $data['jenis'] = $this->jenis ? $this->jenis->toArray() : [];
    // $data['dokumen'] = $this->dokumen ? $this->dokumen->toArray() : [];
    $ks = $this->kelompokSasarans()->first();
    $data['kelompok_sasaran'] = $ks ? $ks->id : null;
    $data['dokumen'] = $ks ? $ks->ceklisDokumen : null;
    // $data['verifikator'] = $ks ? $ks->verifikator : null;
    // $data['kelompok_sasaran'] = $this->kelompokSasarans ? $this->kelompokSasarans->pluck('id')->toArray() : [];
    return $data;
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

  public function getHasUploadAttribute()
  {
    return (bool) $this->getMedia('banner pelatihan')->first();
  }

  public function getImageBannerPathAttribute()
  {
    if ($media = $this->getMedia('banner pelatihan')->first()) {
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
    return (bool) $this->getMedia('banner pelatihan')->first();
  }

  public function getFileAttribute()
  {
    return $this->getMedia('banner pelatihan')->first();
  }

  public function getFileUrlAttribute()
  {
    $media = $this->getMedia('banner pelatihan')->first();
    $url = $media ? route('download.show',['media'=>$media->slug()]) : null;
    return $url;
    // return $media ? $media->getUrl() : null;
  }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('banner pelatihan')->first();
    return $media ? $media->file_name : '';
  }

  public function getFileViewerAttribute()
  {
    $media = $this->getMedia('banner pelatihan')->first();
    return $media ? $media->getViewer('95%','768', true) : '';
  }

}
