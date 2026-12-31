<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefKategoriUsaha extends Model
{
    protected $table = 'ref_kategori_usaha_bppjb';

    protected $fillable = [
        'id',
        'nama_kategori',
        'active'
    ];

}
