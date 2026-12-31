<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use App\Models\V2\ProfilUsaha;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PesertaEvent extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_events';
  protected $fillable = [
    'nik',
    'nama',
    'ponsel',
    'jenis_kelamin',
    'tempat_lahir',
    'tgl_lahir',
    'agama',
    'status_kawin',
    'status_keluarga',
    'pendidikan',
    'pekerjaan',
    'alamat',
    'alamat_usaha',
    'nama_usaha',
    'jenis_usaha',
    'skpd_pembina',
    'event_id',
    'terdaftar_pkt',
    'created_by',
    'stakeholder_id',
    'profil_usaha_id',
    'is_validated',
    'catatan_validasi',
    'validated_by'
  ];

  protected $appends = [
    'peserta_indikator',
    'can_view',
    'can_edit',
    'can_delete',
    'omset',
    'transaksi',
    'transaksi_tervalidasi',
    'omset_tervalidasi',
    'is_tugas',
  ];

  public const CACHE_TAG = 'peserta-event';

  public function skpd()
  {
    return $this->hasOne('App\Models\Skpd', 'id','skpd_pembina');
  }

  public function peserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta','nik','nik');
  }

  public function event()
  {
    return $this->hasOne('App\Models\Events', 'id','event_id');
  }

  public function jenisUsaha()
  {
    return $this->hasOne('App\Models\JenisUsaha', 'id','jenis_usaha');
  }

  public function pesertaIndikator()
  {
    return $this->hasMany('App\Models\EventPesertaIndikator', 'peserta_event_id', 'id');
  }

  public function pesertaIndikators()
  {
    return $this->hasMany('App\Models\EventPesertaIndikator', 'peserta_event_id', 'id');
  }

  public function profilUsaha()
  {
    // return $this->hasOne('App\Models\PesertaProfilUsaha', 'id', 'profil_usaha_id');
    return $this->hasOne(ProfilUsaha::class, 'id', 'profil_usaha_id');
  }

  public function userReaktivasi()
  {
    return $this->hasOne(UserReaktivasi::class, 'nik', 'nik');
  }

  public function getPendampingAttribute()
  {
    $peserta = $this->peserta()->first();
    $pks = $peserta ? PesertaKelompokSasaran::where('peserta_id', $peserta->id)->first() : null;
    return optional($pks)->pendamping;
  }

  public function getTotalIndikatorAttribute()
  {
    return $this->pesertaIndikator()->where('is_validated', 1)->count();
  }

  // public function getValidasiAttribute()
  // {
  //   return $this->pesertaIndikator()->where('is_validated', 1);
  // }

  public function getOmsetAttribute()
  {
    return $this->pesertaIndikator ? $this->pesertaIndikator->omset: 0;
  }

  public function getOmsetTervalidasiAttribute()
  {
    $pi = $this->pesertaIndikator ? $this->pesertaIndikator->where('peserta_event_id', $this->id)->where('is_validated', 1)->first() : null;
    return $pi ? $pi->omset : null;
  }

  public function getTransaksiTervalidasiAttribute()
  {
    $pi = $this->pesertaIndikator ? $this->pesertaIndikator->where('peserta_event_id', $this->id)->where('is_validated', 1)->first() : null;
    return $pi ? $pi->jumlah_transaksi : null;
  }

  public function getTransaksiAttribute()
  {
    return $this->pesertaIndikator ? $this->pesertaIndikator->jumlah_transaksi : 0;
  }

  public function getPesertaIndikatorAttribute()
  {
    $epi = $this->pesertaIndikator()->first();
    return $epi ? $epi : null;
  }

  public function getSumOmsetAttribute()
  {
    return $this->pesertaIndikator()->sum('omset');


  }
  public function getSumTrxAttribute()
  {
    return $this->pesertaIndikator()->sum('jumlah_transaksi');
  }

  public function getCanInputIndikatorAttribute()
  {
    if (auth()->user()->is_pendamping) {
      $event = $this->event()->where('id', $this->event_id)->first();
      if ($event) {
        $data = explode(",", $event->pendamping);
        $profil_id = auth()->user()->profil_id;
        return in_array($profil_id, $data);
      }
      return false;
    }
    return false;
  }

  public function getIsTugasAttribute()
  {
    $profil = auth()->user();
    if ( $profil->is_tugas == 2 ) {
      $event = $this->event()->where('id', $this->event_id)->first();
      if ($event) {
        $data = explode(",", $event->pendamping);
        $profil_id = auth()->user()->profil_id;
        return in_array($profil_id, $data);
      }
      return false;
    }

  }

  public function getCanViewAttribute()
  {
    return Gate::check('Manage Event Pendamping');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Event Pendamping');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Event Pendamping');
  }


  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->nik)->flush();
      cache()->tags(self::CACHE_TAG.$model->event_id)->flush();

      $profil_id = auth() ? auth()->user()->profil_id : null;
      cache()->tags(self::CACHE_TAG.$model->event_id.$profil_id)->flush();
    });

    // static::deleting(function (self $model) {
      static::deleted(function (self $model) {
        //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->nik)->flush();
      cache()->tags(self::CACHE_TAG.$model->event_id)->flush();

      $profil_id = auth() ? auth()->user()->profil_id : null;
      cache()->tags(self::CACHE_TAG . $model->event_id . $profil_id)->flush();
    });
  }
}
