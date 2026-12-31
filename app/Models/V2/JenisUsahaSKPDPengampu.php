<?php

namespace App\Models\V2;

use Illuminate\Database\Eloquent\Model;

class JenisUsahaSKPDPengampu extends Model
{
  //
  protected $table = 'jenis_usaha_skpd_pengampu';

  public const CACHE_TAG = 'jenis_usaha_skpd_pengampu';

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'skpd_id');
  }

  public function jenisUsaha()
  {
    return $this->belongsTo('App\Models\V2\JenisUsahaKbli', 'jenis_usaha_kbli_id');
  }
}
