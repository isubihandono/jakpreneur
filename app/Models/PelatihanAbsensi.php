<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PelatihanAbsensi extends Model
{
  use HasHashSlug;

  protected $table = 'pelatihan_absensi';
  protected $fillable = [
    'peserta_pelatihan_id',
    'peserta_id',
    'pelatihan_angkatan_id',
    'hari_total',
    'hari_masuk',
    'status', //menuggu: belum divalidasi, tervalidasi
  ];

  protected $appends = ['can_edit', 'can_delete'];

 
  public function pelatihan()
  {
      return $this->belongsToMany('App\Models\Pelatihan','pelatihan_angkatan','pelatihan_angkatan_id','pelatihan_id');
  }
  
  public function peserta()
  {
      return $this->hasMany('App\Models\ProfilPeserta', 'peserta_id');
  }
 
  public function angkatan()
  {
      return $this->belongsTo('App\Models\PelatihanAngkatan', 'pelatihan_angkatan_id');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Peserta');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Peserta');
  }


  public function toArray()
  {
    $data = [
      'id'=>$this->id,
      'peserta_pelatihan_id'=>$this->peserta_pelatihan_id,
      'peserta_id'=>$this->peserta_id,
      'pelatihan_angkatan_id'=>$this->pelatihan_angkatan_id,
      'hari_total'=>$this->hari_total,
      'hari_masuk'=>$this->hari_masuk,
      'status'=>$this->status,
      'can_edit'=>$this->can_edit, 
      'can_delete'=>$this->can_delete,
      'slug_path' => $this->slug_path,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    // $data['pelatihan'] = $this->pelatihan ? $this->pelatihan->toArray():[];
    return $data;
  }
}