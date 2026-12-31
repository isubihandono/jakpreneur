<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PelatihanDokumenCeklis extends Model
{
  use HasHashSlug;

  protected $table = 'ref_pelatihan_dokumen_ceklis';
  protected $fillable = [
    'pelatihan_dokumen_id',
    'nama_dokumen',
    'keterangan',
    'wajib',
    'active',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'wajib' => 'boolean',
    'active' => 'boolean',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete'];


  public function dokumen()
  {
      return $this->belongsTo('App\Models\PelatihanDokumen', 'pelatihan_dokumen_id');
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
    // $data['dokumen'] = $this->dokumen ? $this->dokumen->toArray():[];
    return $data;
  }
}