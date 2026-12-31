<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PesertaValidasiTahapan extends Model 
{
  use HasHashSlug;

  protected $table = 'peserta_validasi_tahapan';
  protected $fillable = [
    'peserta_tahapan_id',
    'tgl_validasi',
    'status', //menunggu, dalam proses, sesuai, perbaiki
    'catatan',
    'validated_by', //user id kasatpel yang melakukan validasi
  ];

  protected $dates = ['tgl_validasi'];
  protected $appends = ['can_edit', 'can_delete'];

 
  public function pesertaTahapan()
  {
      return $this->belongsTo('App\Models\PesertaTahapan', 'peserta_tahapan_id');
  }
  
  public function validator()
  {
      return $this->belongsTo('App\Models\User', 'validated_by');
  }

  
  public function getCanEditAttribute()
  {
    return Gate::check('Validasi Tahapan');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Validasi Tahapan');
  }


  public function toArray()
  {
    $data = parent::toArray();
    // $data['pelatihan'] = $this->pelatihan ? $this->pelatihan->toArray():[];
    return $data;
  }
}