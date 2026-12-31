<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class EventIndikator extends Model
{
  use HasHashSlug;

  protected $table = 'event_indikators';
  protected $fillable = [
    'event_id',
    'jumlah_tenan',
    'jumlah_pengunjung',
    'omset',
    'jumlah_transaksi',
    'coverage_media',
    'created_by',
    'updated_by',
  ];

  protected $appends = [
    'can_view',
    'can_edit',
    'can_delete',
  ];

  public function events()
  {
    return $this->belongsTo('App\Models\Events', 'id','event_id');
  }

  public function getCanViewAttribute()
  {
    return Gate::check('Manage Event SKPD');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Event SKPD');
  }

  public function getCanDeleteAttribute()
  {
      return Gate::check('Manage Event SKPD');
  }
}
