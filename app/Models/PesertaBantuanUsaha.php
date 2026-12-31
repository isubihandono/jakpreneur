<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use App\Models\V2\ProfilUsaha;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Gate;

class PesertaBantuanUsaha extends Model
{
  use HasHashSlug;

  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'peserta_bantuan_usahas';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'bantuan_usaha_id',
    'nik',
    'kk',
    'nama',
    'ponsel',
    'nama_usaha',
    'jenis_usaha',
    'kode_barang',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = [
    'can_edit',
    'can_delete',
    'can_view'
  ];

  public function getBantuanDetailAttribute()
  {

    return bantuanUsaha::where('id', $this->bantuan_usaha_id)->first();

  }

  public function getPelatihanDetailAttribute()
  {

    return Pelatihan::where('id', $this->bantuan_detail->nama_pelatihan)->first();
  }
  public function getJenisBarangDetailAttribute()
  {
    return GeneralReferensi::where('jenis_referensi', 22)
    ->where('id', $this->bantuan_detail->jenis_barang)->first();
  }

  public function getPenyelenggaraDetailAttribute()
  {
    $year = Carbon::now()->year;
    $penyelenggara = Skpd::where('kode', $this->bantuan_detail->nama_penyelenggara)
    ->where('tahun_aktif', $year)->first();
    return $penyelenggara;
  }

  public function getUsersAttribute()
  {
    $user = User::where('username', $this->nik)->first();

    return $user;

  }

  public function getProfilUsahaAttribute()
  {
    $usaha = ProfilUsaha::where('user_id', $this->users->id)->first();

    return $usaha;
  }



  public function getCanAddPesertaAttribute()
  {
    return Gate::check('Manage Fasilitas');
  }
  public function getCanViewAttribute()
  {
    return Gate::check('Manage Fasilitas');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Fasilitas');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Fasilitas');
  }

}