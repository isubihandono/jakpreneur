<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PesertaPelatihanAntrian extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_pelatihan_antrians';
  protected $fillable = [
    'peserta_id',
    'pelatihan_id',
    'pelatihan_angkatan_id',
    'peserta_kelompok_sasaran_id',
    'urutan',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'urutan' => 'integer',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete'];


  public function profilPeserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta', 'peserta_id');
  }

  public function pelatihan()
  {
    return $this->belongsTo('App\Models\Pelatihan', 'pelatihan_id');
  }

  public function angkatan()
  {
    return $this->belongsTo('App\Models\PelatihanAngkatan', 'pelatihan_angkatan_id');
  }

  public function pesertaKelompokSasaran()
  {
    return $this->belongsTo('App\Models\PesertaKelompokSasaran', 'peserta_kelompok_sasaran_id');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Pelatihan') || Gate::check('Manage Peserta');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Pelatihan') || Gate::check('Manage Peserta');
  }

  public function getKelompokSasaranIdAttribute()
  {
    $pks = $this->pesertaKelompokSasaran;
    return $pks ? $pks->kelompok_sasaran_id : null;
  }

  public function toArray()
  {
    $data = parent::toArray();
    $data['pelatihan'] = optional($this->pelatihan)->toArray();
    return $data;
  }
}
