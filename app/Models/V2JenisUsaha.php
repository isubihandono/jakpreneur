<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class V2JenisUsaha extends Model
{
    protected $guarded=[];
    protected $table = 'ref_jenis_usaha';
    // protected $primaryKey = 'id_admin';
    

    public function user(){
        return $this->BelongsTo(User::class,'id');
    }

    public function V2KbliJenisUsaha()
    {
        return $this->hasMany(V2KbliJenisUsaha::class);
    }

    public function V2GaleriJenisUsaha()
    {
        return $this->hasMany(V2GaleriJenisUsaha::class);
    }


}