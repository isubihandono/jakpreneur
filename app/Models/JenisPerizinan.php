<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class JenisPerizinan extends Model
{
  use HasHashSlug;

  protected $table = 'ref_jenis_perizinan';
  protected $fillable = [
      'id',
      'kode',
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