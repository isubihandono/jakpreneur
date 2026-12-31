<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class FatwaKomisiSertifikasi extends Model
{
    use HasHashSlug;
    protected $table = 'ref_fatwa_komisi_peserta';

    protected $fillable = [
        'id_sertifikasi',
        'nomor_sttd',
        'nama_peserta',
        'nik',
        'nama_fasilitas',
        'auditor',
        'tanggal_audit',
        'tanggal_sidang_fatwa',
        'status'
    ];
}
