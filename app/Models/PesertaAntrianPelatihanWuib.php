<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class PesertaAntrianPelatihanWuib extends Model
{
  use HasHashSlug;


  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'peserta_antrian_wuib';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'peserta_id',
    'peserta_pelatihan_wuib_id',
    'pelatihan_wuib_id',
    'pelatihan_wuib_angkatan_id',
  ];
}