<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class KodePos extends Model
{
  use HasHashSlug;

  protected $table = 'ref_kode_pos';
  protected $fillable = ['id_prov','id_kota','id_kec','id_kel','kode_pos'];

  protected $appends = ['can_edit', 'can_delete'];

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
      return Gate::check('Manage Referensi');
  }

}
