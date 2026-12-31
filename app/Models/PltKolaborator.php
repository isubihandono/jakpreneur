<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use App\Models\Penyelenggara;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

class PltKolaborator extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'ref_pelatihan_kolaborator';
  protected $appends = [
    'can_edit',
    'can_delete',
    'is_selected',
    'penyelenggara_detail',
    'url_poster',
    'status',
    // 'verifikasi_jumlah_peserta_pendamping',
    // 'validasi_jumlah_peserta_kasatpel',
    // 'belum_validasi_jumlah_peserta',
    // 'jumlah_peserta_ditolak',
    'jumlah_peserta_hadir',
    'jumlah_peserta_menunggu',
    'jumlah_peserta_absen',
    'sisa_kuota',
    'poster',
    'original_image',
    'poster_image_path',
    'thumbnail_image_path',
    'has_poster',
  ];

  protected $fillable = [
    // 'peserta_id',
    'nama_penyelenggara',
    'nama_pelatihan',
    'jenis_usaha_id',
    'lokasi_pelatihan',
    'keterangan_pelatihan',
    'tanggal_pelatihan',
    'tanggal_pelatihan_selesai',
    'jumlah_kuota',
    'created_by',
    'skpd_id',
    'is_pelatihan_ksbb',
    // 'poster',
    'tanggal_pelatihan_selesai',
    // 'id_pelatihan_ksbb',
    // 'phone',
    // 'link_pendaftaran'
  ];

  protected $casts = [
    'is_pelatihan_ksbb' => 'boolean',
    'jenis_usaha_id' => 'integer',
  ];

  protected $hidden = [
    'poster',
  ];

  public const CACHE_TAG = 'pelatihan-kolaborator';

  public function pesertaPlt()
  {
    return $this->hasMany('App\Models\PesertaPltKolaborator', 'pelatihan_kolab_id', 'id');
    // ->where('peserta_id', '!=', optional(auth()->user()->profil)->id)
  }

  public function penyelenggara()
  {
    return $this->hasMany(Penyelenggara::class, 'id', 'nama_penyelenggara');
  }

  public function skpd()
  {
    return $this->hasOne('App\Models\Skpd', 'id', 'skpd_id');
  }

  public function pelatihanKolaboratorDetails()
  {
    return $this->hasOne('App\Models\PltKolaboratorDetails', 'pelatihan_kolaborator_id', 'id');
  }

  public function getPenyelenggaraDetailAttribute()
  {
    $data = explode(",", $this->nama_penyelenggara);
    $ref = Penyelenggara::whereIn('id', $data)->get();
    return $ref;
  }

  public function getIsSelectedAttribute()
  {
    $peserta_id = auth()->user() ? optional(auth()->user()->profil)->id : null;
    $peserta = $this->pesertaPlt->where('peserta_id', $peserta_id)->first();
    return $peserta ? true : false;
  }

  // public function getVerifikasiJumlahPesertaPendampingAttribute()
  // {
  //   return $this->pesertaPlt()->where('status_validasi', 1)->count();
  // }

  // public function getValidasiJumlahPesertaKasatpelAttribute()
  // {
  //   // $log = [
  //   //   'query jumlah peserta' => $this->pesertaPlt()->where('status_validasi', 2)->toSql(),
  //   //   'total peserta' => $this->pesertaPlt()->where('status_validasi', 2)->count(),
  //   // ];
  //   // Log::debug($log);
  //   return $this->pesertaPlt()->where('status_validasi', 2)->count();
  // }

  // public function getBelumValidasiJumlahPesertaAttribute()
  // {
  //   return $this->pesertaPlt()->whereNull('status_validasi')->count();
  // }

  // public function getJumlahPesertaDitolakAttribute()
  // {
  //   return $this->pesertaPlt()->where('status_validasi', 0)->count();
  // }

  public function getSisaKuotaAttribute()
  {
    $check = $this->pesertaPlt()->where('pelatihan_kolab_id', $this->id)->count();
    if ($check > 0) {
      return $this->jumlah_kuota - $check;
    } else {
      return $this->jumlah_kuota;
    }
  }

  public function getJumlahPesertaHadirAttribute()
  {
    return $this->pesertaPlt()->where('status_absensi', 'hadir')->count();
  }

  public function getJumlahPesertaMenungguAttribute()
  {
    return $this->pesertaPlt()->where('status_absensi', 'menunggu')->count();
  }

  public function getJumlahPesertaAbsenAttribute()
  {
    return $this->pesertaPlt()->where('status_absensi', 'absen')->count();
  }

  public function getCanEditAttribute()
  {
    $adminUmkm = optional(auth()->user())->isAdminUmkm;
    if ($adminUmkm) {
      return false;
    } else {
      $peserta = optional(auth()->user())->isPeserta;
      return Gate::check('Manage Referensi SKPD') || $peserta;
    }

  }

  public function getCanDeleteAttribute()
  {
    $adminUmkm = optional(auth()->user())->isAdminUmkm;
    if ($adminUmkm) {
      return false;
    } else {
      $peserta = optional(auth()->user())->isPeserta;
      return Gate::check('Manage Referensi SKPD') || $peserta;
    }
  }

  public function getHasPosterAttribute()
  {
    return (bool) $this->getMedia('Poster Pelatihan Kolaborator')->first();
  }

  public function getPosterImagePathAttribute()
  {
    if ($media = $this->getMedia('Poster Pelatihan Kolaborator')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }
    return '/images/comingsoonpelatihan.jpg';
  }

  public function getThumbnailImagePathAttribute()
  {
    return image_template_url('small', $this->poster_image_path);
  }

  public function getOriginalImageAttribute()
  {
    return image_template_url('original', $this->poster_image_path);
  }

  public function getPosterAttribute()
  {
    return image_template_url('original', $this->poster_image_path);
  }

  public function getStatusAttribute()
  {
    return rand(0,1) == 1;
  }

  public function getUrlPosterAttribute()
  {
    return $this->pelatihanKolaboratorDetails ? $this->pelatihanKolaboratorDetails->poster : '/images/placeholder.png';
  }

  public function scopeIsKsbb(Builder $query)
  {
    return $query->where('is_pelatihan_ksbb', '=', true);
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
      cache()->tags(self::CACHE_TAG.$model->skpd_id)->flush();
    });

    static::deleting(function (self $model) {
      $model->pelatihanKolaboratorDetails->delete();
    });

    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->skpd_id)->flush();
    });
  }
}
