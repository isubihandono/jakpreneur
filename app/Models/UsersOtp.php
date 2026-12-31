<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UsersOtp extends Model
{
  use HasHashSlug;

  protected $table = 'users_otp';

  protected $fillable = [
      'ponsel',
      'token',
      'expired_at',
      'expired_second'
  ];
}
