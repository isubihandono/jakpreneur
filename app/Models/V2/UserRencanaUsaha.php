<?php

namespace App\Models\V2;

use Illuminate\Database\Eloquent\Model;

class UserRencanaUsaha extends Model
{
  protected $table = 'users_rencana_usaha';

  protected $fillable = [
    'id', 'user_id', 'jenis_usaha_kbli_id', 'rencana_usaha', 'pernyataan', 'active', 'created_at', 'updated_at'
  ];
}
