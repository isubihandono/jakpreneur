<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewPesertaPendamping extends Model
{
  protected $table = 'v_peserta_pendamping';

  public function profilPeserta()
  {
      return $this->belongsTo('App\Models\ProfilPeserta', 'ktp_pemilik', 'nik');
  }

}
