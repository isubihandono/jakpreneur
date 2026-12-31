<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class KegiatanSikd extends Model
{
  use HasHashSlug;

  protected $table = 'ref_kegiatan_sikd';
  protected $fillable = [
    'pelatihan_id',
    'tahun_anggaran',
    'kode_skpd',
    'kode_kegiatan',
    'nama_kegiatan',
    'anggaran_murni',
    'anggaran_perubahan',
    'total_realisasi',
  ];

  // protected $casts = [
  //   'active' => 'boolean',
  // ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete'];

  public function pelatihan()
  {
      return $this->belongsTo('App\Models\Pelatihan', 'pelatihan_id');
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
    $data['pelatihan'] = $this->pelatihan ? $this->pelatihan->toArray():[];
    return $data;
  }
}