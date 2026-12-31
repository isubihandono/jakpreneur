<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PesertaProdukEorderIntegrai extends Model implements HasMedia
{
    use HasHashSlug;
    use HasMediaTrait;
    protected $table = 'peserta_produk_eorder_integrasi';

    protected $fillable = [
        'id',
        'peserta_eorder_id',
        'nama_produk',
        'kategori_usaha',
        'ketersediaan',
        'asal_produk',
        'sku_produk',
        'bahan',
        'satuan',
        'minimal_pesan',
        'maksimal_pesan',
        'ramah_lingkungan',
        'jamuan_pimpinan',
        'pesanan_dadakan',
        'produk_halal',
        'deskripsi_produk',
        'dimensi_panjang',
        'dimensi_lebar',
        'dimensi_tinggi',
        'harga_jual',
        'logo_produk',
        'foto_produk1',
        'foto_produk2',
        'foto_produk3',
        'judul_buku',
        'pencipta_buku',
        'asal_daerah',
        'jenis_produk',
    ];

    protected $hidden = ['media'];

}
