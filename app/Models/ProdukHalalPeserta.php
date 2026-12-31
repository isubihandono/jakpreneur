<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukHalalPeserta extends Model
{
    protected $table = "produk_sertifikat_halal_peserta";

    protected $fillable = [
        'id',
        'id_sertifikat_halal',
        'id_sertifikasi',
        'id_produk',
        'nama_produk',
    ];
}
