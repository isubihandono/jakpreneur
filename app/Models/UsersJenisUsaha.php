<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UsersJenisUsaha extends Model
{
  use HasHashSlug;

  protected $table = 'users_jenis_usaha';

  protected $fillable = [
      'user_id',
      'jenis_usaha',
  ];
}
