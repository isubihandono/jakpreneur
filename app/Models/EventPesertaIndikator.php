<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;

class EventPesertaIndikator extends Model
{
  use HasHashSlug;

  protected $table = 'event_peserta_indikators';
  protected $fillable = [
    'peserta_event_id',
    'omset',
    'jumlah_transaksi',
    'created_by',
    'updated_by',
    'is_validated',
    'validated_by',
    'catatan_validasi',
    'tgl_trx_omset'
  ];

  protected $appends = [
    'can_view',
    'can_edit',
    'can_delete',
  ];

  protected $casts = [
    'omset' => 'integer',
  ];

  public const CACHE_TAG = 'event-peserta-indikator';

  public function peserta_event()
  {
    return $this->hasMany('App\Models\PesertaEvent', 'id','peserta_event_id');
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
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });
  }
}
