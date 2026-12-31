<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class KelompokSasaranPelatihan extends Model
{
  use HasHashSlug;

  protected $table = 'ref_kelompok_sasaran_pelatihan';
  protected $fillable = [
    'kelompok_sasaran_id',
    'pelatihan_id',
    'active',
  ];

  // protected $dates = ['tgl_validasi'];
  // protected $with = ['pelatihan','kelompokSasaran'];
  
  protected $casts = [
    'active' => 'boolean',
  ];

  protected $appends = ['can_edit', 'can_delete'];


  public function pelatihan()
  {
    return $this->belongsTo('App\Models\Pelatihan', 'pelatihan_id');
  }

  public function kelompokSasaran()
  {
    return $this->belongsTo('App\Models\KelompokSasaran', 'kelompok_sasaran_id');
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

}
