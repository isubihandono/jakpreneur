<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class SertifikatHaki extends Model
{
    use HasHashSlug;

    protected $table = 'ref_sertifikat_haki_peserta';

    protected $fillable = [
        'id_sertifikasi',
        'nama_peserta',
        'nik',
        'nama_fasilitas',
        'nomor_sertifikat_diklat',
        'nomor_permohonan_haki',
        'tanggal_permohonan',
        'nomor_resi',
        'tanggal_pembayaran',
        'tanggal_terbit',
        'nomor_sertifikat_haki'
    ];
}
