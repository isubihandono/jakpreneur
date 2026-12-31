<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class JenisPelatihan extends Model
{
  use HasHashSlug;

  protected $table = 'ref_jenis_pelatihan';
  protected $fillable = [
    'skpd_id',
    'nama',
    'keterangan',
    'active',
    'validator',  //yg memvalidasi berkas pendaftaran pelatihan: kasatpel, pendamping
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

  
  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'skpd_id');
  }

  public function pelatihans()
  {
    return $this->hasMany('App\Models\Pelatihan', 'jenis_pelatihan_id');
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
    $data['skpd'] = $this->skpd ? $this->skpd->toArray() : [];
    return $data;
  }
}