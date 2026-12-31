<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;


class LphSertifikasi extends Model
{
    use HasHashSlug;
    protected $table = 'ref_lph_peserta';

    protected $fillable = [
        'id_sertifikasi',
        'nomor_sttd',
        'nama_peserta',
        'nik',
        'nama_fasilitas',
        'auditor',
        'tanggal_audit',
        'catatan',
        'status'
    ];
}
