<?php

namespace App\Models;

use Gate;
// use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasHashSlug;

class TargetHistory extends Model
{
  use HasHashSlug;

  protected $table = 'target_history';
  protected $fillable = [
    'jenis',
    'waktu',
    'skpd_id',
    'target_sebelumnya',
    'target',
    'tahun',
    'ref_target_id',
  ];
  protected $dates = [
    'waktu',
  ];
  protected $primaryKey = null;
  public $incrementing = false;
}
