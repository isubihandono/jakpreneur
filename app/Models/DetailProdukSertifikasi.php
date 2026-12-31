<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailProdukSertifikasi extends Model
{
    protected $table = "detail_produk_sertifikasi";

    protected $fillable = [
        'id',
        'id_sertifikasi',
        'id_produk',
        'nama_produk',
    ];

    public function ref_sertifikasi()
    {
        return $this->belongsTo('App\Models\Sertifikasi', 'id_sertifikasi');
    }
}
