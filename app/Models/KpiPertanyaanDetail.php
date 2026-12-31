<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class KpiPertanyaanDetail extends Model
{
  use HasHashSlug;

  protected $table = 'ref_kpi_pertanyaan_detail';
  protected $fillable = [
    'ref_kpi_pertanyaan_id',
    'kpi',
    'bobot_kpi'
  ];

  protected $appends = ['can_edit', 'can_delete', 'can_view'];

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Kpi Indikator');
  }

  public function getCanViewAttribute()
  {
    return Gate::check('Manage Kpi Indikator');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Kpi Indikator');
  }

  public function kpipertanyaan()
  {
    return $this->hasMany('App\Models\KpiPertanyaan', 'id', 'ref_kpi_pertanyaan_id');
  }

  public function kpiPenilaianDetails()
  {
    return $this->hasMany('App\Models\KpiPenilaianDetail', 'ref_kpi_pertanyaan_det_id', 'id');
  }


  public function toArray()
  {
    $data = [
      'id' => $this->id,
      'kpi' => $this->kpi_id,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'slug_path' => $this->slug_path,
    ];
    return $data;
  }
}
