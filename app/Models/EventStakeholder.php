<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class EventStakeholder extends Model
{
  use HasHashSlug;

  protected $table = 'event_stakeholder';
  protected $fillable = [
    'stakeholder',
    'kuota',
    'jenis',
    'is_confirmed',
    'event_id',
  ];

  protected $casts = [
    'is_confirmed' => 'boolean',
  ];

  protected $appends = [
    'sisa_kuota',
    'can_view',
    'can_edit',
    'can_delete',
    'can_input_indikator',
    'is_tugas',
    // 'event_detail',
    'jumlah_peserta_terinput',
    'jumlah_peserta_lolos',
    'total_omset',
    'total_transaksi',
    'total_omset_tervalidasi',
    'total_transaksi_tervalidasi',
  ];

  public const CACHE_TAG = 'event-stakeholder';

  public function skpd()
  {
    return $this->hasOne('App\Models\Skpd', 'id','stakeholder');
  }

  public function event()
  {
    return $this->belongsTo('App\Models\Events', 'event_id', 'id');
  }

  public function pesertas()
  {
    return $this->hasMany('App\Models\PesertaEvent', 'stakeholder_id', 'id');
  }

  // public function getEventDetailAttribute()
  // {
  //   // dd($this->event->toArray());
  //   // return $this->event->get();
  // }

  public function getJumlahPesertaTerinputAttribute()
  {
    return $this->pesertas->count();
  }

  public function getJumlahPesertaLolosAttribute()
  {
    return $this->pesertas->where('is_validated', 1)->count();
  }

  public function getSisaKuotaAttribute()
  {
    return $this->kuota - $this->pesertas->where('is_validated')->count();
  }

  public function getTotalOmsetAttribute()
  {
    return $this->pesertas->sum('omset');
  }

  public function getTotalTransaksiAttribute()
  {
    return $this->pesertas->sum('transaksi');
  }

  public function getTotalOmsetTervalidasiAttribute()
  {
    return $this->pesertas->sum('omset_tervalidasi');
  }

  public function getTotalTransaksiTervalidasiAttribute()
  {
    return $this->pesertas->sum('transaksi_tervalidasi');
  }

  public function getCanInputIndikatorAttribute()
  {
    if(auth()->user()->is_pendamping) {
      $event = $this->event()->where('id', $this->event_id)->first();
      if($event) {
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

    $profil = auth()->user()->profil;
    $isTugas = $profil->is_tugas;

    if ($isTugas == 2) {
      $event = $this->where('id', $this->id)->first();
      if ($event) {
        $data = explode(",", $event->pendamping);
        $profil_id = auth()->user()->profil_id;
        return in_array($profil_id, $data);
      }
    }

    return false;
  }


  public function getCanViewAttribute()
  {
    return Gate::check('Manage Event SKPD');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Event SKPD');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Event SKPD');
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->stakeholder)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->stakeholder)->flush();
    });
  }
}
