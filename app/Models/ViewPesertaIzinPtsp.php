<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewPesertaIzinPtsp extends Model
{
  protected $table = 'v_ptsp_belumizin';

  protected $appends = [
    'photo'
  ];

  public function profilPeserta()
  {
      return $this->belongsTo('App\Models\ProfilPeserta', 'nik', 'nik');
  }


  public function getPhotoAttribute()
  {
    $hash = md5($this->email);
    return '/assets/jakpreneur/img-avatar.png';
  }
}
