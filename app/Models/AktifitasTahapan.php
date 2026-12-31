<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class AktifitasTahapan extends Model
{
  use HasHashSlug;

  protected $table = 'ref_aktifitas_tahapan';
  protected $fillable = [
    'tahapan_id',
    'urutan',
    'nama',
    'keterangan',
    'active',
  ];

  // protected $with = [
  //   'tahapan',
  // ];

  protected $casts = [
    'active' => 'boolean',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete'];


  public function tahapan()
  {
    return $this->belongsTo('App\Models\Tahapan', 'tahapan_id', 'id');
  }

  public function kelompok()
  {
      return $this->hasMany('App\Models\KelompokSasaranAktifitas', 'aktifitas_id');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function toArray()
  {
    $data = parent::toArray();
    $data['tahapan'] = $this->tahapan ? $this->tahapan->toArray() : null;
    $data['kelompok'] = $this->kelompok ? $this->kelompok->pluck('kelompok_sasaran_id')->toArray() : []; 
    return $data;
  }
}