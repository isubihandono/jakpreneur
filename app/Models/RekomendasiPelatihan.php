<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekomendasiPelatihan extends Model
{
    protected $table = "rekomendasi_pelatihan";

    protected $fillable = [
      'id',
      'user_id',
      'nama_pelatihan',
      'tanggal_pelatihan',
      'status'
    ];
}
