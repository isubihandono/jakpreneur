<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class MdCppob extends Model
{
    use HasHashSlug;
    protected $table = 'ref_cppob_peserta';
    protected $fillable = [
        'id_sertifikasi',
        'nama_peserta',
        'nik',
        'nama_fasilitas',
        'nomor_cppob',
        'tanggal_terbit'
    ];
    //
}
