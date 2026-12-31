<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Spatie\EloquentSortable\Sortable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\EloquentSortable\SortableTrait;
use Gate;

class TahapanSeleksi extends Model implements Sortable
{
  use HasHashSlug;
  use SortableTrait;

  protected $table = 'ref_tahapan_seleksi';
  protected $fillable = [
    'nama',
    'urutan',
    'keterangan',
    'active',
    'tgl_mulai',
    'tgl_selesai',
    'tgl_pengumuman',
  ];

  protected $dates = [
    'tgl_mulai',
    'tgl_selesai',
    'tgl_pengumuman',
  ];

  public $sortable = [
    'order_column_name' => 'urutan',
    'sort_when_creating' => true,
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
  protected $appends = [
    'can_edit',
    'can_delete'
  ];


  public function getCanEditAttribute()
  {
    return Gate::check('Manage Rekrutmen Pendamping') || Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Rekrutmen Pendamping') || Gate::check('Manage Referensi');
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }
}
