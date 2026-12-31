<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PesertaPelatihanWuib extends Model implements HasMedia
{
  use HasHashSlug;
  use HasMediaTrait;

  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'peserta_pelatihan_wuib';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'nik',
    'kk',
    'nib',
    'nama',
    'ponsel',
    'jenis_kelamin',
    'tempat_lahir',
    'tgl_lahir',
    'agama',
    'status_kawin',
    'status_keluarga',
    'pendidikan',
    'pekerjaan',
    'alamat',
    'alamat_usaha',
    'nama_usaha',
    'jenis_usaha',
    'skpd_pembina',
    'pelatihan_wuib_id',
    'terdaftar_pkt',
    'profil_usaha_id',
    'is_validated',
    'validated_by',
    'ikut_pelatihan',
    'pelatihan_wuib_angkatan_id',
    'has_bantuan',
    'is_kasatpel',
    'is_absen',
  ];

  public function peserta_monitoring(){
    return $this->hasMany(MonitoringBantuanUsaha::class, 'peserta_bantuan_usaha_id', 'id');
  }

  public function detailAbsen(){
    return $this->hasMany(PelatihanWuibAbsensiDetails::class, 'id_peserta_wuib', 'id');
  }
  /**
   * The attributes that should be hidden for arrays.
   *
   * @var array
   */
  protected $hidden = ['media'];

  public const CACHE_TAG = 'peserta-wuib';

  public function pelatihanwuib()
  {
    return $this->hasOne(PelatihanWUIB::class, 'id','pelatihan_wuib_id');
  }
  public function pelatihanAngkatanWuib()
  {
    return $this->hasOne(PelatihanWuibAngkatan::class, 'id','pelatihan_wuib_angkatan_id');
  }

  public function getPelatihanDetailAttribute()
  {
    $query = PelatihanWUIB::where('id', $this->pelatihan_wuib_id)->first();

    return $query;
  }
  public function getPelatihanAngkatanDetailAttribute()
  {
    $query = PelatihanWuibAngkatan::where('id', $this->pelatihan_wuib_angkatan_id)->first();

    return $query;
  }
  // public function getPjDetailAttribute()
  // {
  //   $pelatihan = $this->getPelatihanDetailAttribute();
  //   $query = ProfilPendamping::where('id', $pelatihan->penanggung_jawab)->first();

  //   return $query;
  // }
  // public function getSkpdDetailAttribute()
  // {
  //   $pj = $this->getPjDetailAttribute();
  //   $query = Skpd::where('id', $pj->skpd_id)->first();

  //   return $query;
  // }

  public function getFilePathAttribute()
  {
    /** @var Media $media */
    if ($media = $this->getMedia('surat pernyataan wuib')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }

    return '/images/placeholder.png';
  }

  public function getHasUploadAttribute()
  {
    /* @var Media $media */
    return (bool) $this->getMedia('surat pernyataan wuib')->first();
  }

  public function getOriginalFileAttribute()
  {
    return image_template_url('original', $this->file_path);
  }

public function getFileNameAttribute()
{
  $media = $this->getMedia('surat pernyataan wuib')->first();
  return $media ? $media->file_name : '';
}

}
