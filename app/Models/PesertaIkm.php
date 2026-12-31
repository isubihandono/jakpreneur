<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaIkm extends Model
{
    protected $table = "peserta_ikm";
    protected $fillable = [
        'id',
        'nik',
        'id_sertifikasi',
        'tanggal_pertemuan',
        'status',
        'catatan',
        'url_desain',
        'is_konsultasi',
        'is_pembayaran',
        'no_billing',
        'no_permohonan',
        'is_sertifikat',
        'id_desainer',
        'omset',
        'is_upload_berkas'
    ];
}
