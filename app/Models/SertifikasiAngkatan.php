<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class SertifikasiAngkatan extends Model
{
    use HasHashSlug;

    protected $table = 'ref_sertifikasi_angkatan';

    protected $fillable = [
        'fasilitas_id',
        'nama',
        'tanggal_mulai_pemberkasan',
        'tanggal_selesai_pemberkasan',
        'tanggal_bimbingan_mulai',
        'tanggal_bimbingan_selesai',
        'lokasi_pemberkasan',
        'lokasi_pelatihan',
        'kuota',
        'sisa_kuota',
        'pendamping_id',
      ];
}
