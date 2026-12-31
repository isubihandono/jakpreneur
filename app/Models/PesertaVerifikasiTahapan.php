<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PesertaVerifikasiTahapan extends Model 
{
  use HasHashSlug;

  protected $table = 'peserta_verifikasi_tahapan';
  protected $fillable = [
    'peserta_tahapan_id',
    'tgl_verifikasi',
    'status', //menunggu, dalam proses, sesuai, perbaiki
    'catatan',
    'verified_by', //user id kasatpel yang melakukan validasi
  ];

  protected $dates = ['tgl_verifikasi'];
  protected $appends = ['can_edit', 'can_delete'];

 
  public function pesertaTahapan()
  {
      return $this->belongsTo('App\Models\PesertaTahapan', 'peserta_tahapan_id');
  }
  
  public function verifikator()
  {
      return $this->belongsTo('App\Models\User', 'verified_by');
  }

  
  public function getCanEditAttribute()
  {
    return Gate::check('Verifikasi Tahapan');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Verifikasi Tahapan');
  }


  public function toArray()
  {
    $data = parent::toArray();
    // $data['pelatihan'] = $this->pelatihan ? $this->pelatihan->toArray():[];
    return $data;
  }
}