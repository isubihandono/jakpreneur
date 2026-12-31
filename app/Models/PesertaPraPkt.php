<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class PesertaPraPkt extends Model
{
  use Notifiable;
  use HasHashSlug;

  protected $table = 'peserta_pra_pkt';
  protected $fillable = [
    'nama',
    'nik',
    'no_kk',
    'email',
    'ponsel',
    'alamat_ktp',
    'alamat_domisili',
    'alamat_usaha',
    'jenis_kelamin',
    'jenis_usaha_id',
    'kelompok_sasaran_id',
    'urutan_tahapan',
    'wilayah',
    'kode_skpd',
    'no_prop',
    'no_kab',
    'no_kec',
    'no_kel',
    'no_rw',
    'no_rt',
    'nama_kel',
    'nama_kec',
    'nama_kab',
    'jwsnm',
    'is_have_usaha',
    'is_active',
    'keterangan'
  ];

  // protected $dates = ['tgl_validasi'];
  protected $appends = ['can_edit', 'can_delete', 'is_pkt'];

  public const CACHE_TAG = 'peserta-prapkt';

  public function kelompokSasaran()
  {
    return $this->belongsTo('App\Models\KelompokSasaran', 'kelompok_sasaran_id');
  }

  public function profilUsahaPra()
  {
    return $this->hasMany('App\Models\PesertaPraProfilUsaha', 'peserta_id');
  }

  public function jenisUsaha()
  {
    return $this->belongsTo('App\Models\JenisUsaha', 'jenis_usaha_id', 'id');
  }

  public function tahapan()
  {
    return $this->belongsTo('App\Models\Tahapan', 'urutan_tahapan','urutan');
  }

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'kode_skpd', 'kode');
  }

  public function indikatorKeberhasilan()
  {
    return $this->hasMany('App\Models\PesertaIndikatorPra', 'peserta_id', 'id');
  }

  public function getCanEditAttribute()
  {
    return false;
  }

  /**
   * yang bisa dihapus hanya yg statusnya canceled
   *
   * @return void
   */
  public function getCanDeleteAttribute()
  {
    return true;
  }

  public function getIsPktAttribute()
  {
    return false;
  }

  // public function getHasProfilUsahaPraAttribute()
  // {
  //   return $this->profilUsahaPra->count() > 0;
  //   // $has_profil_usaha = $this->profilUsaha->count();
  //   // return $has_profil_usaha;
  // }


  public function toArray()
  {
    $data = parent::toArray();
    // $data['has_profil_usaha_pra'] =  $this->has_profil_usaha_pra;
    $data['provinsi'] = 'DKI JAKARTA';
    $data['kabupaten'] = $this->nama_kab;
    $data['kecamatan'] = $this->nama_kec;
    $data['kelurahan'] = $this->nama_kel;
    $data['nama_skpd'] = optional($this->skpd)->nama;
    $data['nama_jenis_usaha'] = optional($this->jenisUsaha)->nama;
    $data['nama_kelompok_sasaran'] = optional($this->kelompokSasaran)->nama;
    $data['nama_tahapan'] = optional($this->tahapan)->nama;
    $data['indikator_keberhasilan'] = $this->indikatorKeberhasilan;
    $data['periode'] = 2018;
    $data['tahapan'] = [
      'value'=>optional($this->tahapan)->urutan,
      'text'=>optional($this->tahapan)->nama
    ];
    return $data;
  }

  /**
   * The "booting" method of the model.
   *
   * @return void
   */
  protected static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });

    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });
  }
}
