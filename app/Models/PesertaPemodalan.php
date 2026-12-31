<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PesertaPemodalan extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_pemodalan';
  protected $fillable = [
    'peserta_id',
    'peserta_kelompok_sasaran_id',
    'bulan',
    'tahun',
    'nilai_modal',
    'asal_modal',
    'keterangan',
    'status',
    'created_at'
  ];

  // protected $casts = [
  //   'nilai_modal'=>'double',
  // ];

  //with media 'foto pemasaran'
  // protected $with = ['pesertaKelompokSasaran'];
  // protected $dates = ['mulai', 'selesai'];

  protected $appends = ['can_edit', 'can_delete', 'can_view'];

  public const CACHE_TAG = 'peserta-pemodalan';


  public function peserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta', 'peserta_id');
  }

  public function pesertaKelompokSasaran()
  {
    return $this->belongsTo('App\Models\PesertaKelompokSasaran', 'peserta_kelompok_sasaran_id');
  }


  public function getCanViewAttribute()
  {
    return true;
    // return Gate::check('Manage Pemodalan Sendiri');
  }

  public function getCanEditAttribute()
  {
    if ($this->status != 'menunggu') return false;
    return true;
    // return Gate::check('Manage Pemodalan Sendiri');
  }

  public function statusPemodalan()
    {
      return $this->hasMany('App\Models\PesertaPemodalanIntegrasiStatus', 'pemodalan_id', 'id');
    }


  public function getCanDeleteAttribute()
  {
    if ($this->status != 'menunggu') return false;
    return true;
    // return Gate::check('Manage Pemodalan Sendiri');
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
