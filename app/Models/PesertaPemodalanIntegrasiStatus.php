<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaPemodalanIntegrasiStatus extends Model
{
    protected $table = "peserta_pemodalan_integrasi_status";

    protected $fillable = [
        'id',
        'pemodalan_id',
        'kode',
        'label',
        'tanggal',
        'status',
        'id_status',
        'keterangan',
        'step',
    ];

    public function pemodalanIntegrasi()
    {
        return $this->belongsTo('App\Models\PesertaPemodalanIntegrasi', 'pemodalan_id');
    }


    public function toArray()
    {
        $data = parent::toArray();
        return $data;
    }

}
