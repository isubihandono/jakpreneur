<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class Sertifikasi extends Model implements HasMedia
{
    use HasHashSlug;
    use HasMediaTrait;

    /**
   * The table associated with the model.
   *
   * @var string
   */
    protected $table = 'ref_sertifikasi';
    /**
   * The primary key associated with the table.
   *
   * @var string
   */
  // protected $primaryKey = 'id';
  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
    protected $fillable = [
        'fasilitas_id',
        'user_id',
        'tahun',
        'omset',
        'profil_usaha_id',
        'status_pengajuan',
        'angkatan_id',
        'pendamping_id',
        'penilaian',
        'is_ikm',
        'is_kasatpel',
        'no_permohonan',
        'no_billing',
        'no_sertifikat',
        'berkas_persyaratan',
        'nomor_nib'
    ];

      /**
   * The attributes that should be hidden for arrays.
   *
   * @var array
   */
  protected $hidden = ['media'];

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id', 'id');
    }

    public function statusPengajuan()
    {
      return $this->hasMany('App\Models\DetailPengajuanSertifikasiStatus', 'sertifikasi_id', 'id');
    }

    public function UserprofilUsaha()
    {
      return $this->belongsTo('App\Models\V2\ProfilUsaha', 'profil_usaha_id', 'id');
    }

    public function produkSertifikasi()
    {
      return $this->hasMany('App\Models\DetailProdukSertifikasi', 'id_sertifikasi', 'id');
    }

    public function getFilePathAttribute()
    {
      if ($media = $this->getMedia('dokumen persyaratan hki dan desain makanan')->first()) {
        return str_replace(storage_path() . '/app', '', $media->getPath());
      }
  
      return '/images/placeholder.png';
    }
  
    public function getHasUploadAttribute()
    {
      /* @var Media $media */
      return (bool) $this->getMedia('dokumen persyaratan hki dan desain makanan')->first();
    }
  
    public function getOriginalFileAttribute()
    {
      return image_template_url('original', $this->file_path);
    }
  
  public function getFileNameAttribute()
  {
    $media = $this->getMedia('dokumen persyaratan hki dan desain makanan')->first();
    return $media ? $media->file_name : '';
  }

  public function getFilePathDesainMakananAttribute()
  {
    if ($media = $this->getMedia('desain kemasan logo sebelumnya')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }

    return '/images/placeholder.png';
  }

  public function getThumbnailImageDesainMakananPathAttribute()
  {
    return image_template_url('small', $this->file_path_desain_makanan);
  }

  public function getImageDesainMakananAttribute()
  {
    return image_template_url('large', $this->file_path_desain_makanan);
  }

  public function getOriginalFileDesainMakananAttribute()
  {
    return image_template_url('original', $this->file_path_desain_makanan);
  }
  
  public function getFileNameDesainMakananAttribute()
  {
    $media = $this->getMedia('desain kemasan logo sebelumnya')->first();
    return $media ? $media->file_name : '';
  } 

  // DOKUMEN NIB

  public function getFilePathNibAttribute()
    {
      if ($media = $this->getMedia('dokumen NIB Sertifikasi')->first()) {
        return str_replace(storage_path() . '/app', '', $media->getPath());
      }
  
      return '/images/placeholder.png';
    }
  
    public function getHasUploadNibAttribute()
    {
      /* @var Media $media */
      return (bool) $this->getMedia('dokumen NIB Sertifikasi')->first();
    }
  
    public function getOriginalFileNibAttribute()
    {
      return image_template_url('original', $this->file_path_nib);
    }
  
  public function getFileNameNibAttribute()
  {
    $media = $this->getMedia('dokumen NIB Sertifikasi')->first();
    return $media ? $media->file_name : '';
  }

}
