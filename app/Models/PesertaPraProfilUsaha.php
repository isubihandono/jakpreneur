<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PesertaPraProfilUsaha extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_pra_pkt_profil_usaha';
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
  ];

  protected $casts = [
    'active' => 'boolean',
    'alamat_rumah' => 'boolean',
  ];

  protected $appends = [
    'bantuan',
    'can_view',
    'can_edit',
    'can_delete',
  ];

  // protected $hidden = [
  //   'id'
  // ];

  public function pesertas()
  {
    return $this->hasOne(PesertaPraPkt::class, 'id', 'peserta_id');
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
    return $this->hasMany(LinkPemasaranUsahaPra::class, 'profil_usaha_id', 'id');
  }

  public function bantuanRef()
  {
    return $this->hasOne(GeneralReferensi::class, 'id', 'bantuan_id');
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
    // $data['produk'] = $this->produks;

    return $data;
  }
}
