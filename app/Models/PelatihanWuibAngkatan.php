<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasHashSlug;

class PelatihanWuibAngkatan extends Model
{
    use HasHashSlug;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'ref_pelatihan_wuib_angkatan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
      'pelatihan_wuib_id',
      'nama',
      'tanggal_mulai_pemberkasan',
      'tanggal_selesai_pemberkasan',
      'tanggal_mulai_pelatihan',
      'tanggal_selesai_pelatihan',
      'lokasi_pemberkasan',
      'lokasi_pelatihan',
      'kuota',
    ];
}
