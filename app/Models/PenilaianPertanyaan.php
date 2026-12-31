<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

class PenilaianPertanyaan extends Model implements Sortable
{
  use HasHashSlug, SortableTrait;

  protected $table = 'penilaian_pertanyaan';
  protected $fillable = [
    'pertanyaan',
    'keterangan',
    'urutan',
    'active',
  ];

  public $sortable = [
    'order_column_name' => 'urutan',
    'sort_when_creating' => true,
  ];

  protected $casts = [
    'active' => 'boolean',
  ];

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

  public function scopeInactives(Builder $query)
  {
    return $query->where('active', '=', false);
  }
}
