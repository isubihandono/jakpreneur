<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class MdNie extends Model
{
    use HasHashSlug;
    protected $table = 'ref_nie_peserta';
    protected $fillable = [
        'nomor_izin_edar',
        'id_sertifikasi',
        'nama_peserta',
        'nik',
        'nama_fasilitas',
        'nomor_cppob',
        'tanggal_uji_lab',
        'tanggal_pembayaran',
        'nomor_bukti_pembayaran',
        'tanggal_terbit_sertifikat',
        'tanggal_kadaluarsa_sertifikat',
        'jenis_pangan',
        'nama_dagang'
    ];
}
