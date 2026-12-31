<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPengajuanSertifikasiStatus extends Model
{
    protected $table = "detail_pengajuan_sertifikasi_status";

    protected $fillable = [
        'id',
        'sertifikasi_id',
        'nomor_surat',
        'kode',
        'label',
        'tanggal',
        'status',
        'id_status',
        'catatan',
    ];

    public function ref_sertifikasi()
    {
        return $this->belongsTo('App\Models\Sertifikasi', 'sertifikasi_id');
    }
}
