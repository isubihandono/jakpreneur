<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PesertaPerizinan extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_perizinan';
  protected $fillable = [
    'peserta_id',
    'peserta_kelompok_sasaran_id',
    'jenis_perizinan_id',
    'nama_usaha',
    'alamat_usaha',
    'nomor',
    'nik',
    'keterangan',
    'status', //menunggu: belum diverifikasi ke ptsp, terverifikasi, tidak valid
    'tanggal_sk',
    'masa_berlaku',
    'lat',
    'long',
    'no_permohonan',
    'jenis_usaha',
  ];

  //with media 'foto pemasaran'
  protected $with = ['jenisPerizinan', 'perizinanNib'];
  // protected $dates = ['mulai', 'selesai'];

  protected $appends = ['can_edit', 'can_delete', 'can_view'];

  public const CACHE_TAG = 'peserta-perizinan';


  public function peserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta', 'peserta_id');
  }

  public function pesertaKelompokSasaran()
  {
    return $this->belongsTo('App\Models\PesertaKelompokSasaran', 'peserta_kelompok_sasaran_id');
  }

  public function jenisPerizinan()
  {
    return $this->belongsTo('App\Models\JenisPerizinan', 'jenis_perizinan_id');
  }

  public function perizinanNib()
  {
    return $this->hasOne('App\Models\PtspPerizinanNib', 'id_proyek', 'no_permohonan');
  }




  public function getCanViewAttribute()
  {
    return true;
    // return Gate::check('Cek Perizinan PTSP Sendiri');
  }

  public function getCanEditAttribute()
  {
    return true;
    // return Gate::check('Cek Perizinan PTSP Sendiri');
  }

  public function getCanDeleteAttribute()
  {
    return true;
    // return Gate::check('Cek Perizinan PTSP Sendiri');
  }


  public function toArray()
  {
    $data = parent::toArray();
    $data['peserta_kelompok_sasaran'] = $this->pesertaKelompokSasaran ? [
      'id' => $this->pesertaKelompokSasaran->id,
      'peserta_id' => $this->pesertaKelompokSasaran->peserta_id,
      'slug_path' => $this->pesertaKelompokSasaran->slug_path,
    ] : null;
    return $data;
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
    });
  }
}
