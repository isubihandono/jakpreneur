<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
use App\Http\Resources\SkpdMinResource;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PengajuanPindahSkpd extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'log_pengajuan_pindah_skpd';

  protected $fillable = [
    'peserta_id',
    'nama_peserta',
    'nik',
    'alamat_usaha',
    'jenis_usaha',
    'skpd_baru',
    'skpd_lama',
    'alasan',
    'status_pindah', // default status menunggu, apabila skpd baru menyetujui maka peserta pindah skpd
    'catatan',
    'status_menyetujui', // status peserta disetujui atau tidak pindah pindah slpd oleh skpd lama
    'catatan_skpd',
    'tipe_pengajuan',
    'kecamatan_usaha',
    'kabupaten_usaha',
    'jenis_usaha_tujuan',
    'verified_by',
    'verified_at',
    'validated_by',
    'validated_at',
  ];

  protected $appends = [
    'has_upload',
    'original_file',
    'file_name',
    'file_path',
    'can_edit',
    'can_delete',
  ];

  protected $hidden = [
    'media'
  ];

  public const CACHE_TAG = 'pesertaPindahSkpd';


  public function refKec()
  {
    return $this->belongsTo('App\Models\Kecamatan', 'kecamatan_usaha', 'id');
  }

  public function jenisUsaha()
  {
    return $this->belongsTo('App\Models\V2\JenisUsahaKbli', 'jenis_usaha_tujuan', 'id');
  }

  public function skpdBaru()
  {
    return $this->belongsTo('App\Models\Skpd', 'skpd_baru', 'id');
  }

  public function skpdLama()
  {
    return $this->belongsTo('App\Models\Skpd', 'skpd_lama', 'id');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Pengajuan Pindah Skpd');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Pengajuan Pindah Skpd');
  }

    public function getFilePathAttribute()
    {
      /** @var Media $media */
      if ($media = $this->getMedia('pengajuan_pindah_skpd')->first()) {
        return str_replace(storage_path() . '/app', '', $media->getPath());
      }

      return '/images/placeholder.png';
    }

    public function getHasUploadAttribute()
    {
      /* @var Media $media */
      return (bool) $this->getMedia('pengajuan_pindah_skpd')->first();
    }

    public function getOriginalFileAttribute()
    {
      return image_template_url('original', $this->file_path);
    }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('pengajuan_pindah_skpd')->first();
    return $media ? $media->file_name : '';
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });
  }

  public function toArray()
  {
    // dd($this->skpdBaru);
    $attributes = parent::toArray();
    $attributes['skpd_baru'] = $this->skpdBaru ? new SkpdMinResource($this->skpdBaru) : null;
    $attributes['skpd_lama'] = $this->skpdLama ? new SkpdMinResource($this->skpdLama) : null;
    return $attributes;
  }

}
