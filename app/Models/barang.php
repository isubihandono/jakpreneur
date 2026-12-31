<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
  use HasHashSlug;

  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'ref_barang';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'kode_barang'
    ,'nama_barang'
    ,'bantuan_usaha_id'
    ,'pelatihan_wuib_id'
    ,'received_by'
  ];
}