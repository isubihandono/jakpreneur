<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefBahanBppjb extends Model
{
    protected $table = 'ref_bahan_bppjb';

    protected $fillable = [
        'id',
        'nama_bahan',
        'active'
    ];
}
