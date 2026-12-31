<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class V2PilihWilayahPendamping extends Model
{
    protected $table = 'pilih_wilayah_pendamping';

    protected $fillable = [
      'user_id',
      'skpd_pengampu',
      'kabupaten_id',
      'kecamatan_id'
    ];
}
