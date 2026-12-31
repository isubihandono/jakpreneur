<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use App\Http\Resources\KriteriaMinimumResource;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PesertaKurasiDetail extends Model implements HasMedia
{
  use HasHashSlug, HasMediaTrait;

  protected $table = 'peserta_kurasi_detail';
  protected $fillable = [
    'peserta_kurasi_id',
    'produk_id',
    'kriteria_id',
    'tgl_validasi',
    'validated_by',
    'catatan_validasi',
    'status_kurasi',
    'tgl_diteruskan',
    'diteruskan_oleh',
    'catatan_diteruskan',
    'kualitas_produk',
    'catatan_kualitas_produk',
    'rasa_produk',
    'catatan_rasa_produk',
    'kepemilikan_dapur',
    'penampilan_produk',
    'catatan_penampilan_produk',
    'packaging',
    'catatan_packaging',
    'bahan_baku',
    'ramah_lingkungan',
    'konsep_produk',
    'kontinuitas_produksi',
    'memiliki_qris',
    'legalitas_usaha',
    'branding_storage_pemasaran',
    'aktivitas_medsos',
    'pernah_jumat_beli_lokal',
    'acara_tersebut',
    'catatan_khusus',
    'skala_usaha',
    'food_grade_material',
    'kemasan_plastik',
    'jenis_product',
    'pameran_luar_negeri',
    'manajemen_usaha',
    'laporan_keuangan',
    'sop',
    'originalitas',
    'tgl_kurasi',
    'dikurasi_oleh',
    'created_by',
    'nilai_wawancara',
    'nilai_keseluruhan',
    'nilai_akhir',
    'ikut_event',
    'tgl_pelaksanaan_kurasi',
    'kepemilikan_usaha',
    'rekomendasi_pemasaran',
    'pernah_pameran_luar_negeri',
    'range_harga',
    'harga_modal',
    'omset',
    'kelengkapan_promosi',
    'tgl_validasi_sudin',
    'validated_by_sudin',
    'catatan_validasi_sudin',
    'nama_instagram',
    'is_pendamping',
    'is_kecamatan',
    'is_kasudin',
    'is_dinas',
    'catatan_batal_kurasi',
    'is_batal'
  ];

  protected $appends = [];

  public const CACHE_TAG = 'peserta-kurasi-detail';

  public function produk()
  {
    return $this->hasOne('App\Models\ProdukUsaha', 'id', 'produk_id');
  }

  public function pesertaKurasi()
  {
    return $this->hasOne('App\Models\PesertaKurasi', 'id', 'peserta_kurasi_id');
  }

  public function ikutEvent()
  {
    return $this->hasOne('App\Models\GeneralReferensi', 'code', 'ikut_event')->where('jenis_referensi', 25);
  }

  public function getKriteriaQuestAttribute()
  {
    $kriteria = explode(",", $this->kriteria_id);
    $result = KriteriaKurasiDetail::whereIn('id', $kriteria)->get();
    return KriteriaMinimumResource::collection($result);
  }

  public function getHasilAkhirAttribute()
  {
    $ikut = $this->ikutEvent ? $this->ikutEvent->nama : null;
    $ikut_event = $ikut ? " ({$ikut})" : null;
    return "{$this->nilai_akhir}{$ikut_event}";
  }

  public function getDiajukanSendiriAttribute()
  {
    return $this->created_by === null ? true : false;
  }

  public function getImagesAttribute()
  {
    $media = $this->getMedia('foto_produk_kurasi');
    if (!$media) return null;
    return $media->map(function($image){
      if (starts_with($image->mime_type, 'image/')) {
        $image_path = $image ? str_replace(storage_path() . '/app', '', $image->getPath()) : null;
        return $image_path ? ['image_url' => image_template_url('large', $image_path)] : ['image_url' => image_template_url('medium', '/images/placeholder.png')];
      }
    });
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->kurasi_id)->flush();

      $profil_id = auth() ? auth()->user()->profil_id : null;
      cache()->tags(self::CACHE_TAG.$model->kurasi_id.$profil_id)->flush();
    });

    // static::deleting(function (self $model) {
      static::deleted(function (self $model) {
        //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->kurasi_id)->flush();

      $profil_id = auth() ? auth()->user()->profil_id : null;
      cache()->tags(self::CACHE_TAG . $model->kurasi_id . $profil_id)->flush();
    });
  }
}
