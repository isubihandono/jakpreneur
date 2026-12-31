<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PelatihanDokumen extends Model
{
  use HasHashSlug;

  protected $table = 'ref_pelatihan_dokumen';
  protected $fillable = [
    'nama',
    'keterangan',
    'active',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'active' => 'boolean',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete'];


  public function ceklis()
  {
      return $this->hasMany('App\Models\PelatihanDokumenCeklis', 'pelatihan_dokumen_id');
  }
  

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
    if (in_array($this->id,config('pkt.ceklis_dokumen'))) return false;
    return Gate::check('Manage Referensi');
  }


  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function toArray()
  {
    $data = parent::toArray();
    $data['ceklis'] = $this->ceklis ? $this->ceklis->toArray():[];
    return $data;
  }
}