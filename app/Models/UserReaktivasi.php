<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use App\Models\V2\ProfilUsaha;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UserReaktivasi extends Model
{
  use HasHashSlug;

  protected $table = 'users_reaktivasi';

  protected $fillable = [
      'user_id',
      'nik',
      'nomor_whatsapp',
      'aktivasi_whatsapp',
      'email',
      'aktivasi_email',
      'form_reaktivasi',
      'is_register'
  ];

  public function profilUsaha()
  {
    return $this->hasOne(ProfilUsaha::class, 'user_id', 'id');
  }
}
