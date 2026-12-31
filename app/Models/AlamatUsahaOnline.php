<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlamatUsahaOnline extends Model
{
  protected $table = "alamat_usaha_online";

  protected $fillable = [
    'id',
    'produk_usaha_id',
    'media_pemasaran',
    'nama_usaha',
    'url',
    'verifikasi',
    'verif_by',
    'created_at',
    'updated_at',
  ];

  public function profilUsaha()
  {
    return $this->belongsTo('App\Models\V2\ProfilUsaha', 'id', 'profil_usaha_id');
  }
}
