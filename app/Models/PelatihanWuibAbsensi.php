<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PelatihanWuibAngkatan;

class PelatihanWuibAbsensi extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pelatihan_wuib_absensis';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
      'peserta_pelatihan_wuib_id',
      'pelatihan_wuib_id',
      'pelatihan_wuib_angkatan_id',
      'total_hari',
    ];


    public function angkatan(){
      return $this->belongsTo(PelatihanWuibAngkatan::class, 'pelatihan_wuib_angkatan_id', 'id');
    }
}
