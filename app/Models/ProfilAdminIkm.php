<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilAdminIkm extends Model
{
    protected $table = 'profil_ikm';
    protected $fillable = [
        'username',
        'email',
        'ponsel',
        'nama',
        'active'
      ];
}
