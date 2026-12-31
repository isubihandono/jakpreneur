<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PesertaKurasiDetailNonJp extends Model implements HasMedia
{
    use HasHashSlug, HasMediaTrait;

    protected $table = 'peserta_kurasi_detail_non_jp';
    protected $fillable = [
        'peserta_kurasi_id',
        'kualitas_produk',
        'catatan_kualitas_produk',
        'rasa_produk',
        'catatan_rasa_produk',
        'kepemilikan_dapur',
        'penampilan_produk',
        'catatan_penampilan_produk',
        'packaging',
        'catatan_packaging',
        'bahan_baku',
        'ramah_lingkungan',
        'konsep_produk',
        'kontinuitas_produksi',
        'memiliki_qris',
        'legalitas_usaha',
        'branding_storage_pemasaran',
        'aktivitas_medsos',
        'pernah_jumat_beli_lokal',
        'acara_tersebut',
        'catatan_khusus',
        'tgl_kurasi',
        'dikurasi_oleh',
        'nilai_wawancara',
        'nilai_keseluruhan',
        'nilai_akhir',
  ];
}
