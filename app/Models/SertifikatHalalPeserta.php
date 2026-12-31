<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class SertifikatHalalPeserta extends Model
{
    use HasHashSlug;
    protected $table = 'ref_sertifikat_halal_peserta';

    protected $fillable = [
        'id_sertifikasi',
        'nomor_sttd',
        'nama_peserta',
        'nik',
        'nama_fasilitas',
        'auditor',
        'tanggal_audit',
        'tanggal_sidang_fatwa',
        'tanggal_ketetapan_halal',
        'nomor_ketetapan_surat',
        'tanggal_terbit',
        'nomor_sertifikat_halal'
    ];
}
