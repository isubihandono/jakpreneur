<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefSatuanBppjb extends Model
{
    protected $table = 'ref_satuan_bppjb';

    protected $fillable = [
        'id',
        'nama_satuan',
        'nama_kategori_satuan',
        'active'
    ];
}
