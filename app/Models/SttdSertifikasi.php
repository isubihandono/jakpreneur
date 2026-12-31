<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class SttdSertifikasi extends Model
{
    use HasHashSlug;

    protected $table = 'ref_sttd_peserta';

    protected $fillable = [
        'id_sertifikasi',
        'nama_peserta',
        'nik',
        'nama_fasilitas',
        'nomor_sttd',
        'tanggal_permohonan'
    ];
}
