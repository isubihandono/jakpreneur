<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class KelompokSasaranAktifitas extends Model
{
  use HasHashSlug;

  protected $table = 'ref_kelompok_sasaran_aktifitas';
  protected $fillable = [
    'kelompok_sasaran_id',
    'tahapan_id',
    'aktifitas_id',
    'urutan'
  ];

  // protected $dates = ['tgl_validasi'];
  // protected $with = ['tahapan','kelompokSasaran'];
  
  // protected $casts = [
  //   'active' => 'boolean',
  // ];

  protected $appends = ['can_edit', 'can_delete'];


  public function tahapan()
  {
    return $this->belongsTo('App\Models\Tahapan', 'tahapan_id');
  }

  public function aktifitas()
  {
    return $this->belongsTo('App\Models\AktifitasTahapan', 'aktifitas_id');
  }

  public function kelompokSasaran()
  {
    return $this->belongsTo('App\Models\KelompokSasaran', 'kelompok_sasaran_id');
  }


  public function getCanEditAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Referensi');
  }

}
