<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PelatihanWuibAbsensi;

class PelatihanWuibAbsensiDetails extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'detail_pelatihan_wuib_absensi';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
      'id_pertemuan_wuib',
      'id_peserta_wuib',
      'id_pelatihan_wuib',
      'tanggal_absensi',
      'pertemuan',
      'status',
    ];

    public function pertemuan(){
      return $this->belongsTo(PelatihanWuibAbsensi::class, 'id_pertemuan_wuib', 'id');
    }
}
