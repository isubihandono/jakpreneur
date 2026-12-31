<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Target extends Model
{
  use HasHashSlug;

  protected $table = 'ref_target';
  protected $fillable = [
    'skpd_id',
    'tahun',
    'target',
  ];


  protected $casts = [
    'id' => 'integer',
  ];

  protected $appends = ['can_edit', 'can_delete','urutan_slug'];

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'skpd_id', 'id');
  }

  public function targetHistory()
  {
    return $this->hasMany('App\Models\TargetHistory', 'ref_target_id');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Target');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Target');
  }

  public function getUrutanSlugAttribute()
  {
    return encrypt_hashid($this->id);
  }

  public function toArray()
  {
    $data = parent::toArray();
    $data['skpd'] = $this->skpd ? $this->skpd->toArray() : null;
    $data['history'] = $this->targetHistory ? $this->targetHistory->toArray() : [];

    return $data;
  }

}
