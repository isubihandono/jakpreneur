<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class V2GaleriJenisUsaha extends Model
{
    protected $guarded=[];
    protected $table = 'galeri_jenis_usaha';
    
    public function V2JenisUsaha(){
        return $this->BelongsTo(V2JenisUsaha::class,'jenis_usaha_id');
    }

}