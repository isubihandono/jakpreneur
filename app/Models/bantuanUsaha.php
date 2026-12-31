<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Gate;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

// 13 juli 2023
class bantuanUsaha extends Model implements HasMedia
{
    use HasHashSlug;
    use HasMediaTrait;
  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'ref_bantuan_usaha';
  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'kode_bantuan_usaha',
    'jenis_barang'
    ,'nama_barang'
    ,'type_barang'
    ,'kondisi_barang'
    ,'nama_paket'
    // ,'received_by'
    ,'tahun'
    ,'jumlah'
    ,'nama_penyelenggara'
    ,'tanggal_pemberian'
    ,'created_by'
    ,'kecamatan'
    ,'nominal'
  ];

  /**
   * The attributes that should be hidden for arrays.
   *
   * @var array
   */
  protected $hidden = ['media'];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = [
    // 'image'
    // ,'has_image_dokumentasi_bantuan_usaha_image'
    // ,'thumbnail_image_path'
    // .'original_image'
    // ,'image_dokumentasi_bantuan_usaha_image_path'
    // ,
    'can_add_peserta'
    .'can_view'
    ,'can_edit'
    ,'can_delete'
  ];

  public function createdBy()
  {
    return $this->belongsTo('App\Models\ProfilAdmin','created_by','nrk');
  }
  public const CACHE_TAG = 'barang_bantuan_usaha';

  public function getJenisBarangDetailAttribute()
  {
    $jenis = GeneralReferensi::Select([
      'id',
      'nama',
      'code',

    ])
      ->where('id', $this->jenis_barang)
      ->where('ref_general.jenis_referensi', 22)->first();
    // dd($this);
    return $jenis;
  }
  public function getNamaBarangDetailAttribute()
  {
    $jenis = barang::Select([
      'id',
      'kode_barang',
      'nama_barang',
      'bantuan_usaha_id'

    ])
      ->where('bantuan_usaha_id', $this->id)->first();
    // dd($this);
    return $jenis;
  }

  public function getPenyelenggaraDetailAttribute()
  {
    $year = Carbon::now()->year;
    $penyelenggara = Skpd::where('kode', $this->nama_penyelenggara)
    ->where('tahun_aktif', $year)->first();
    return $penyelenggara;
  }

  public function getPelatihanDetailAttribute()
  {
    $pelatihan = Pelatihan::where('id', $this->nama_pelatihan)->first();
    return $pelatihan;
  }

  public function getNamaAdminAttribute()
  {
    return optional($this->createdBy)->nama;
  }

  public function getCanAddPesertacanViewAttribute()
  {
    return Gate::check('Manage Fasilitas');
  }
  public function getCanViewAttribute()
  {
    return Gate::check('Manage Fasilitas');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Fasilitas');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Fasilitas');
  }

  public function getHasImageDokumentasiBantuanUsahaImageAttribute()
  {
    return (bool)$this->getMedia('foto dokumentasi')->first();
  }

  public function getImageDokumentasiBantuanUsahaImagePathAttribute()
  {
    if ($media = $this->getMedia('foto dokumentasi')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }

    return '/images/placeholder.png';
  }

  public function getThumbnailImagePathAttribute()
  {
    return image_template_url('medium', $this->image_dokumentasi_bantuan_usaha_image_path);
  }

  public function getImageAttribute()
  {
    return image_template_url('foto dokumentasi', $this->image_dokumentasi_bantuan_usaha_image_path);
  }

  public function getOriginalImageAttribute()
  {
    return image_template_url('original', $this->image_dokumentasi_bantuan_usaha_image_path);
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

}
