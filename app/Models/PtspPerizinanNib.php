<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PtspPerizinanNib extends Model
{
  use HasHashSlug;

  protected $table = 'ptsp_perizinan_nib';
  protected $fillable = [
    'id_proyek',
  ];

  protected $appends = ['can_edit', 'can_delete', 'can_view'];


  public function perizinan()
  {
    return $this->belongsTo('App\Models\PesertaPerizinan', 'no_permohonan');
  }

  public function getCanViewAttribute()
  {
    return true;
    // return Gate::check('Cek Perizinan PTSP Sendiri');
  }

  public function getCanEditAttribute()
  {
    return true;
    // return Gate::check('Cek Perizinan PTSP Sendiri');
  }

  public function getCanDeleteAttribute()
  {
    return true;
    // return Gate::check('Cek Perizinan PTSP Sendiri');
  }

}
