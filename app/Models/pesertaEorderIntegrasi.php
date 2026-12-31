<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class pesertaEorderIntegrasi extends Model implements HasMedia
{
    use HasHashSlug;
    use HasMediaTrait;
    protected $table = 'peserta_eorder_integrasi';
    
    protected $fillable = [
        'nama_usaha',
        'tanggal_daftar',
        'jenis_binaan',
        'nama_pemilik',
        'nik',
        'ponsel',
        'email',
        'logo_usaha',
        'kategori_usaha',
        'pkp_nonpkp',
        'sk_umkm',
        'jenis_perizinan_usaha',
        'jenis_usaha',
        'npwp',
        'izin_usaha',
        'bank',
        'nomor_rekening',
        'spt_tahunan',
        'alamat',
        'negara',
        'provinsi',
        'kotamadya',
        'kecamatan',
        'kelurahan',
        'kode_pos',
        'longtitude',
        'langtitude',
        'kategori_pajak',
        'skpd_id',
        'kasatpel_id',
        'pendamping_id',
        'path',
        'tanggal_terbit_sk_umkm',
        'punya_sk_umkm',
      ];

      protected $hidden = ['media'];
      public const CACHE_TAG = 'peserta-pemodalan-integrasi';

      
}
