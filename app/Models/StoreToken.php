<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreToken extends Model
{
  protected $table = 'stored_tokens';

  protected $fillable = [
    'token_type',
    'access_token',
    'active',
    'app',
    'expires_in',
    'user_id',
    'username',
  ];
}
