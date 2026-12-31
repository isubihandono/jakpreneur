<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

class KpiPertanyaan extends Model implements Sortable
{
  use HasHashSlug, SortableTrait;

  protected $table = 'ref_kpi_pertanyaan';
  protected $fillable = [
    'indikator',
    'active'
  ];

  public $sortable = [
    'order_column_name' => 'id',
    'sort_when_creating' => true,
  ];

  protected $casts = [
    'active' => 'boolean',
  ];

  protected $appends = ['can_view', 'can_edit', 'can_delete'];

  public function kpipertanyaanDetail()
  {
    return $this->hasMany('App\Models\KpiPertanyaanDetail', 'ref_kpi_pertanyaan_id', 'id');
  }

  public function getCanViewAttribute()
  {
    return Gate::check('Manage Kpi Indikator');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Kpi Indikator');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Kpi Indikator');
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
