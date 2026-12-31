<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Gate;
use Illuminate\Database\Eloquent\Model;

class KpiPenilaianDetail extends Model
{
  use HasHashSlug;

  protected $table = 'kpi_penilaian_detail';

  protected $fillable = [
    'kpi_id',
    'ref_kpi_pertanyaan_det_id',
    'target',
    'realisasi',
    'realisasi_active',
    'validasi',
    'bulan',
  ];

  protected $casts = [
    'validasi' => 'boolean'
  ];


  protected $appends = [
    'can_edit',
    'can_delete',
    'can_view'
  ];


  public function kpiPenilaian()
  {
    return $this->hasMany('App\Models\KpiPenilaian', 'id', 'kpi_id');
  }

  public function kpiPertanyaanDetails()
  {
    return $this->hasMany('App\Models\KpiPertanyaanDetail', 'id');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Kpi');
  }

  public function getCanViewAttribute()
  {
    return Gate::check('Manage Kpi');
  }


  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Kpi');
  }

  public function getDetailsAttribute()
  {
    $getTw = [
      'tw1' => [1, 2, 3],
      'tw2' => [4, 5, 6],
      'tw3' => [7, 8, 9],
      'tw4' => [10, 11, 12]
    ];

    $kpiDetail = $this;

    $triwulan = [];
    collect($getTw)->each(function ($item, $key) use (&$triwulan, $kpiDetail) {
      $triwulan[$key] = $kpiDetail
      ->where('kpi_id', $this->kpi_id)
      ->where('ref_kpi_pertanyaan_det_id', $this->pertanyaan_id)
      ->whereIn('bulan', $item)
      ->get();

      return $triwulan;
    });

    return $triwulan;

  }

  public function toArray()
  {
    // $data = parent::toArray();
    $data = [
      'id' => $this->id,
      'kpi_id' => $this->kpi_id,
      'ref_kpi_pertanyaan_det_id' => $this->ref_kpi_pertanyaan_det_id,
      'target' => $this->target,
      'realisasi' => $this->realisasi,
      'realisasi_active' => $this->realisasi_active,
      'validasi' => $this->validasi,
      'bulan' => $this->bulan,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'slug_path' => $this->slug_path,
    ];
    // $kpiPenilaian = $this->kpiPenilaian;
    // $data['kpi'] = $kpiPenilaian ? $kpiPenilaian : [];
    // $pertanyaan = $this->kpiPertanyaanDetails;
    // $data['pertanyaan'] = $pertanyaan ? $pertanyaan : [];
    return $data;
  }
}
