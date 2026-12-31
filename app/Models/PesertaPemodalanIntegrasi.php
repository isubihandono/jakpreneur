<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaPemodalanIntegrasi extends Model
{
    protected $table = "peserta_pemodalan_integrasi";

    protected $fillable = [
        'id',
        'peserta_id',
        'nomor_pengajuan',
        'tanggal_pengajuan',
        'nominal_pengajuan',
        'tenor_pengajuan',
        'peserta_perizinan_id',
        'investor_id',
        'nominal_approval',
        'tenor_approval',
        'status_pemodalan',
        'tanggal_pencairan',
        'jenis_pemodalan',
        'remarks',
        'cabang_id',
        'sub_produk'
    ];

    protected $appends = ['can_edit', 'can_delete', 'can_view'];

    public const CACHE_TAG = 'peserta-pemodalan-integrasi';


    public function peserta()
    {
        return $this->belongsTo('App\Models\ProfilPeserta', 'peserta_id');
    }

    public function investor()
    {
        return $this->belongsTo('App\Models\InvestorPemodal', 'investor_id');
    }

    public function cabangBankDki()
    {
        return $this->belongsTo('App\Models\CabangDki', 'cabang_id');
    }

    public function statusPemodalan()
    {
      return $this->hasMany('App\Models\PesertaPemodalanIntegrasiStatus', 'pemodalan_id', 'id');
    }


    public function getCanViewAttribute()
    {
        return true;
    }

    public function getCanEditAttribute()
    {
        return false;
    }

    public function getCanDeleteAttribute()
    {
        return false;
    }


    public function toArray()
    {
        $data = parent::toArray();
        return $data;
    }

    public static function boot()
    {
        parent::boot();

        static::saved(function (self $model) {
        //jika ada perubahan data maka cache di clear
        cache()->tags(self::CACHE_TAG)->flush();
        cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
        });

        // static::deleting(function (self $model) {
        static::deleted(function (self $model) {
        //jika ada perubahan data maka cache di clear
        cache()->tags(self::CACHE_TAG)->flush();
        cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
        });
    }
}
