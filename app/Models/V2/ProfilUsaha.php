<?php

namespace App\Models\V2;

use App\Models\PesertaEvent;
use App\Models\ProdukUsaha;
use App\Models\ProfilPeserta;
use App\Models\UsersQris;
use Illuminate\Database\Eloquent\Model;

class ProfilUsaha extends Model
{
  protected $table = 'users_profil_usaha';

  protected $fillable = [
    'user_id',
    'jenis_usaha',
    'status_badan_usaha',
    'nama_lengkap_perusahaan',
    'nama_komersil',
    'nib',
    'modal_usaha',
    'npwp',
    'mulai_beroperasi',
    'tempat_usaha',
    'alamat_usaha',
    'provinsi',
    'kabupaten',
    'kecamatan',
    'kelurahan',
    'no_rt',
    'no_rw',
    'geotagging',
    'email',
    'ponsel',
    'website_utama',
    'alamat_rumah',
    'websites',
    'verifikasi',
    'active',
    'note',
    'id_kbli',
    'kode_kbli',
    'slug_path',
  ];

  public const CACHE_TAG = 'upu';

  public function produk()
  {
    return $this->hasMany('App\Models\ProdukUsaha', 'profil_usaha_id', 'id');
  }

  public function user()
  {
    return $this->belongsTo('App\Models\User', 'user_id', 'id');
  }

  public function alamatUsahaOnline()
  {
    return $this->hasMany('App\Models\AlamatUsahaOnline', 'profil_usaha_id', 'id');
  }

  public function produkDetail()
  {
    return $this->hasMany(ProdukUsaha::class, 'profil_usaha_id', 'id');
  }

  public function qrisDetail()
  {
    return $this->hasMany(UsersQris::class, 'profil_usaha_id', 'id');
  }

  public function eventPemasaran()
  {
    return $this->hasMany(PesertaEvent::class, 'profil_usaha_id', 'id');
  }

  public function reaktivasi()
  {
    return $this->belongsTo('App\Models\UserReaktivasi', 'user_id', 'user_id');
  }
}
