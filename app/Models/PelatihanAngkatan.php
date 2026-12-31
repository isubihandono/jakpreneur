<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PelatihanAngkatan extends Model
{
  use HasHashSlug;

  protected $table = 'ref_pelatihan_angkatan';
  protected $fillable = [
    'pelatihan_id',
    'mulai',
    'selesai',
    'kuota',
    'nama',
    'keterangan',
    'active',
  ];

  protected $dates = [
    'mulai',
    'selesai',
  ];

  protected $casts = [
    'active' => 'boolean',
    // 'mulai' => 'datetime:d M Y H:i',
    // 'selesai' => 'datetime:d M Y H:i',
  ];

  public const CACHE_TAG = 'pelatihan-angkatan';


  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_view', 'can_edit', 'can_delete', 'sum_peserta', 'sum_antrian', 'sisa_kuota'];


  public function pelatihan()
  {
    return $this->belongsTo('App\Models\Pelatihan', 'pelatihan_id');
  }

  public function peserta()
  {
    return $this->hasMany('App\Models\PesertaPelatihan', 'pelatihan_angkatan_id');
  }

  public function antrian()
  {
    return $this->hasMany('App\Models\PesertaPelatihanAntrian', 'pelatihan_angkatan_id');
  }

  public function getCanViewAttribute()
  {
    return true;
    // return Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD');
  }


  public function getCanEditAttribute()
  {
    if (auth()->guest()) return false;
    return auth()->user()->is_admin_skpd;
    // return Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD');
  }

  public function getCanDeleteAttribute()
  {
    if (auth()->guest()) return false;
    return auth()->user()->is_admin_skpd;
    // return Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD');
  }

  public function getSumPesertaAttribute()
  {
    return $this->peserta->count();
  }

  public function getSisaKuotaAttribute()
  {
    return $this->kuota - $this->peserta->count();
  }

  public function getSumAntrianAttribute()
  {
    return $this->antrian->count();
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
      'pelatihan_id' => $this->pelatihan_id,
      'mulai' => optional($this->mulai)->format('d M Y H:i'),
      'selesai' => optional($this->selesai)->format('d M Y H:i'),
      'kuota' => $this->kuota,
      'sisa_kuota' => $this->sisa_kuota,
      'nama' => $this->nama,
      'keterangan' => $this->keterangan,
      'active' => $this->active,
      'sum_peserta' => $this->sum_peserta,
      'sum_antrian' => $this->sum_antrian,
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'slug_path' => $this->slug_path,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    $data['pelatihan'] = $this->pelatihan ? $this->pelatihan->toArray() : [];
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
}
