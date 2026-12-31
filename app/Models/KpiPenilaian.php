<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;


class KpiPenilaian extends Model
{
  use HasHashSlug;

  protected $table = 'kpi_penilaian';
  protected $fillable = [
    'pendamping_id',
    'approve_by',
    'approve_at',
    'tahun',
    'skor_akhir',
    'is_approve'
  ];

  protected $casts = [
    'is_approve' => 'boolean',
  ];

  protected $appends = [
    'can_view',
    'can_edit',
    'can_delete',
  ];


  public function pendamping()
  {
      return $this->belongsTo('App\Models\ProfilPendamping', 'pendamping_id');
  }

  public function users()
  {
      return $this->hasOne('App\Models\User', 'id', 'input_by');
  }

  public function kpiPertanyaanDetails()
  {
    return $this->hasMany('App\Models\KpiPertanyaanDetail', 'id', 'ref_kpi_pertanyaan_det_id');
  }

  public function kpiDetail()
  {
    return $this->hasOne('App\Models\KpiPenilaianDetail', 'kpi_id', 'id');
  }

  public function getCanViewAttribute()
  {
    return Gate::check('Manage Kpi');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Kpi');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Kpi');
  }


  public function toArray()
  {
    // $data = parent::toArray();
    $data = [
      'id' => $this->id,
      'is_approve' => $this->is_approve,
      'pendamping_id' => $this->pendamping_id,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'slug_path' => $this->slug_path,
    ];

    // $pendamping = $this->pendamping;
    // $data['pendamping'] = $pendamping ? $pendamping : [];

    // $kpiDetail = $this->kpiDetail;

    // $data['kpiDetail'] = $kpiDetail ? $kpiDetail->map(function($item) {
    //   return [
    //     'id'=>$item->id,
    //     'kpi_id'=>$item->kpi_id,
    //     'slug_path'=>$item->slug_path,
    //     'bulan'=>$item->bulan,
    //     'target'=>$item->terget,
    //     'realisasi'=>$item->realisasi,
    //     'validasi'=>$item->validasi,
    //     'created_at'=>$item->created_at,
    //     'updated_at'=>$item->updated_at,
    //   ];
    // }) : [];
    // $k = $this->kasatpel;
    // $data['kasatpel'] = $k ? [
    //   'id'=>$k->id,
    //   'kode_skpd'=>$k->slug_path,
    //   'nrk'=>$k->nrk,
    //   'nama'=>$k->nama,
    // ]:null;
    // $in = $this->penilai;
    // $data['penilai'] = $in ? [
    //   'id'=> $in->id,
    //   'slug_path'=> $in->slug_path,
    //   'name'=> $in->name,
    // ]:null;

    return $data;
  }
}
