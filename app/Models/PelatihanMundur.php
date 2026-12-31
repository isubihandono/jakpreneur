<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PelatihanMundur extends Model
{
  use HasHashSlug;

  protected $table = 'pelatihan_mundur';
  protected $fillable = [
    'pelatihan_id',
    'pelatihan_angkatan_id',
    'jenis_tanggal',
    'pelatihan_mulai',
    'pelatihan_selesai',
    'pemberkasan_mulai',
    'pemberkasan_selesai',
    'pelatihan_mulai_new',
    'pelatihan_selesai_new',
    'pemberkasan_mulai_new',
    'pemberkasan_selesai_new',
  ];


  protected $casts = [
    'id' => 'integer',
  ];

  protected $appends = ['can_edit', 'can_delete','urutan_slug'];

  public function pelatihan()
  {
    return $this->belongsTo('App\Models\Pelatihan', 'pelatihan_id', 'id');
  }

  public function pelatihanangkatan()
  {
    return $this->belongsTo('App\Models\PelatihanAngkatan', 'pelatihan_angkatan_id', 'id');
  }

  public function pelatihanmundurpeserta()
  {
    return $this->hasMany('App\Models\PelatihanMundurPeserta', 'pelatihan_mundur_id', 'id');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getUrutanSlugAttribute()
  {
    return encrypt_hashid($this->id);
  }

  public function toArray()
  {
    $data = parent::toArray();
    $data['pelatihan'] = $this->pelatihan ? $this->pelatihan->toArray() : null;
    $data['pelatihanangkatan'] = $this->pelatihanangkatan ? $this->pelatihanangkatan->toArray() : null;
    return $data;
  }

}
