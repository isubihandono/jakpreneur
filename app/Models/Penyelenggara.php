<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class Penyelenggara extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'ref_penyelenggara';

  protected $fillable = [
    'nama_penyelenggara',
    'tipe',
    'deskripsi'
  ];

  protected $appends = [
    'can_edit',
    'can_delete',
    'already_used'
  ];

  // protected $casts = [
  //   'active' => 'boolean',
  // ];
  public function getAlreadyUsedAttribute()
  {
    $id = $this->id;
    $cek = \DB::table('ref_pelatihan_kolaborator')->whereRaw('FIND_IN_SET('.$id.', nama_penyelenggara) > 0')->count();
    return $cek > 0 ? true : false;
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  // public function scopeActives(Builder $query)
  // {
  //   return $query->where('active', '=', true);
  // }

  // public function scopeInactives(Builder $query)
  // {
  //   return $query->where('active', '=', false);
  // }

  public function toArray()
  {
    $attributes = parent::toArray();
    return $attributes;
  }


}
