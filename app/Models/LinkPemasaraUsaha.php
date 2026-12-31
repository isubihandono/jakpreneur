<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class LinkPemasaraUsaha extends Model
{
  use HasHashSlug;

  protected $table = 'link_pemasaran_usaha';
  protected $fillable = [
    'profil_usaha_id',
    'jenis',
    'nama',
    'url',
  ];

  public const CACHE_TAG = 'url-pemasaran';

  public function profilUsaha()
  {
    return $this->hasOne('App\Models\PesertaProfilUsaha', 'id', 'profil_usaha_id');
  }

  // public function profilUsahaPra()
  // {
  //   return $this->hasOne('App\Models\PesertaPraProfilUsaha', 'id', 'profil_usaha_id');
  // }

  public function marketType()
  {
    return $this->hasOne(GeneralReferensi::class, 'id', 'jenis');
  }

  public function jenisMarket()
  {
    return $this->marketType()->where('jenis_referensi', 2);
  }

  public function toArray()
  {
    $data = parent::toArray();
    $data['jenis'] = $this->marketType;

    return $data;
  }
}
