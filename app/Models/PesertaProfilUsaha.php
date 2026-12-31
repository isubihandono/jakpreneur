<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PesertaProfilUsaha extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_profil_usaha';
  protected $fillable = [
    'peserta_id',
    'nama_usaha',
    'jenis_usaha',
    'mulai_beroperasi',
    'email',
    'ponsel',
    'komoditi_usaha',
    'provinsi_id',
    'kabupaten_id',
    'kecamatan_id',
    'kelurahan_id',
    'no_rt',
    'no_rw',
    'alamat_usaha',
    'bantuan_id',
    'bantuan_desc',
    'created_by',
    'active',
    'alamat_rumah',
    'operasional_usaha',
  ];

  protected $casts = [
    'active' => 'boolean',
    'alamat_rumah' => 'boolean',
    'operasional_usaha' => 'integer',
  ];

  protected $appends = [
    'bantuan',
    'can_view',
    'can_edit',
    'can_delete',
    'ikut_event',
    'has_indikator',
  ];

  // protected $hidden = [
  //   'id'
  // ];

  public const CACHE_TAG = 'ppu';


  public function pesertas()
  {
    return $this->hasOne('App\Models\ProfilPeserta', 'id', 'peserta_id');
  }

  public function kelompokSasarans()
  {
    return $this->hasOne('App\Models\PesertaKelompokSasaran', 'id', 'peserta_kelompok_sasaran_id');
  }

  public function jenisUsaha()
  {
    return $this->hasOne(JenisUsaha::class, 'id', 'jenis_usaha');
  }

  public function provinsi()
  {
    return $this->hasOne(Provinsi::class, 'id', 'provinsi_id');
  }

  public function kabupaten()
  {
    return $this->hasOne(Kabupaten::class, 'id', 'kabupaten_id');
  }

  public function kecamatan()
  {
    return $this->hasOne(Kecamatan::class, 'id', 'kecamatan_id');
  }

  public function kelurahan()
  {
    return $this->hasOne(Kelurahan::class, 'id', 'kelurahan_id');
  }

  public function websites()
  {
    return $this->hasMany(LinkPemasaraUsaha::class, 'profil_usaha_id', 'id');
  }

  public function produks()
  {
    return $this->hasMany(KatalogUsaha::class, 'profil_usaha_id', 'id');
  }

  public function indikatorKeberhasilan()
  {
    return $this->hasMany(PesertaIndikator::class, 'peserta_id', 'peserta_id');
  }

  public function bantuanRef()
  {
    return $this->hasOne(GeneralReferensi::class, 'id', 'bantuan_id');
  }

  public function pesertaEvent()
  {
    return $this->hasMany(PesertaEvent::class, 'profil_usaha_id', 'id');
  }

  public function getQrisDetailAttribute()
  {
    return $this->hasOne(UsersQris::class, 'profil_usaha_id', 'id');
  }

  public function getBantuanAttribute()
  {
    $bantuan = explode(',', $this->bantuan_id);
    $ref = GeneralReferensi::whereIn('id', $bantuan)->where('jenis_referensi', 2)->actives()->get();
    return $ref;
  }

  public function getCanViewAttribute()
  {
    return true;
    // return Gate::check('Manage Profil Usaha');
  }

  public function getCanEditAttribute()
  {
    return true;
    // return Gate::check('Manage Profil Usaha');
  }

  public function getCanDeleteAttribute()
  {
    return true;
    // return Gate::check('Manage Profil Usaha');
  }

  public function getIkutEventAttribute()
  {
    return $this->pesertaEvent->count() > 0 ? true : false;
    // return Gate::check('Manage Profil Usaha');
  }

  public function getHasIndikatorAttribute()
  {
    return $this->indikatorKeberhasilan->count() > 0 ? true : false;
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function toArray()
  {
    $data = parent::toArray();
    $data['kelompok_sasaran'] = $this->kelompokSasarans;
    $data['peserta'] = $this->pesertas;
    $data['nama_usaha'] = $this->nama_usaha;
    $data['mulai_beroperasi'] = $this->mulai_beroperasi;
    $data['jenis_usaha'] = $this->jenisUsaha;
    $data['websites'] = $this->websites;
    $data['komoditi_usaha'] = $this->komoditi_usaha;
    $data['provinsi'] = $this->provinsi;
    $data['kabupaten'] = $this->kabupaten;
    $data['kecamatan'] = $this->kecamatan;
    $data['kelurahan'] = $this->kelurahan;
    $data['alamat_usaha'] = $this->alamat_usaha;
    $data['email'] = $this->email;
    $data['bantuans'] = $this->bantuan;
    $data['bantuan_desc'] = $this->bantuan_desc;
    $data['operasional_usaha'] = $this->operasional_usaha;
    $data['qris'] = $this->qris_detail;
    // $data['produk'] = $this->produks;

    return $data;
  }

  protected static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });

    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });
  }
}
