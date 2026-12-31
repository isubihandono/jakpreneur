<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PendampingPengganti extends Model
{
  use HasHashSlug;

  protected $table = 'pendamping_pengganti';
  protected $fillable = [
    'pendamping_awal',
    'pendamping_baru',
    'sampai',
    'diubah_oleh',
    'keterangan',
  ];

  protected $dates = ['sampai'];

  // protected $casts = [
  //   'active' => 'boolean',
  // ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete'];

  
  public function pendampingAwal()
  {
    return $this->belongsTo('App\Models\ProfilPendamping', 'pendamping_awal');
  }

  public function pendampingPengganti()
  {
    return $this->belongsTo('App\Models\ProfilPendamping', 'pendamping_baru');
  }

  public function diubahOleh()
  {
    return $this->hasMany('App\Models\User', 'diubah_oleh');
  }


  public function getCanEditAttribute()
  {
    return Gate::check('Manage Pendamping') || Gate::check('Ganti Pendamping');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Pendamping') || Gate::check('Ganti Pendamping');
  }


  public function toArray()
  {
    $data = parent::toArray();
    // $data['skpd'] = $this->skpd ? $this->skpd->toArray() : [];
    return $data;
  }
}