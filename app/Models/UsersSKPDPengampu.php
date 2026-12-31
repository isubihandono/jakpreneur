<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UsersSKPDPengampu extends Model
{
  use HasHashSlug;

  protected $table = 'users_skpd_pengampu';

  protected $fillable = [
      'user_id',
      'skpd_pengampu',
  ];
}
