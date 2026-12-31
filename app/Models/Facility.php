<?php

namespace App\Models;

use Gate, DB;
use App\Models\Traits\HasHashSlug;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;



class Facility extends Model implements HasMedia
{
    use HasHashSlug;
    use HasMediaTrait;

    protected $table = 'ref_fasilitas';

    protected $fillable = [
        'nama_kegiatan'
        ,'tahun'
        ,'description'
        ,'jadwal_pendaftaran_mulai'
        ,'jadwal_pendaftaran_selesai'
        ,'jadwal_bimbingan_mulai'
        ,'jadwal_bimbingan_selesai'
        ,'jumlah_peserta'
        ,'active'
        ,'is_validated'
        ,'created_by'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = ['media'];


    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'can_view'
        ,'can_edit'
        ,'can_delete'
        ,'has_upload'
        ,'image_fasilitasi_path'
        ,'thumbnail_image_path'
        ,'image_fasilitasi'
        ,'has_image_fasilitasi'
        ,'original_image_fasilitasi'
        ];

  public const CACHE_TAG = 'Facility';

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


  public function getNamaFasilitasKegiatanDetailAttribute()
  {
    $jenis = GeneralReferensi::Select([
      'id',
      'nama',
      'code',
    ])
      ->where('id', $this->nama_kegiatan)
      ->where('ref_general.jenis_referensi', 21)->first();
    // dd($this);
    return $jenis;
  }


  public function getHasUploadAttribute()
  {
    return (bool) $this->getMedia('undangan fasilitas')->first();
  }

  public function getImageFasilitasiPathAttribute()
  {
    if ($media = $this->getMedia('banner fasilitasi')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }
    return '/images/placeholder.png';
  }

   public function getThumbnailImagePathAttribute()
  {
    return image_template_url('small', $this->image_fasilitasi_path);
  }

  public function getImageFasilitasiAttribute()
  {
    return image_template_url('large', $this->image_fasilitasi_path);
  }

  public function getOriginalImageFasilitasiAttribute()
  {
    return image_template_url('original', $this->image_fasilitasi_path);
  }

  public function getHasImageFasilitasiAttribute()
  {
    return (bool) $this->getMedia('banner fasilitas')->first();
  }

  public function getFileAttribute()
  {
    return $this->getMedia('undangan fasilitas')->first();
  }

  public function getFileUrlAttribute()
  {
    $media = $this->getMedia('undangan fasilitas')->first();
    $url = $media ? route('download.show',['media'=>$media->slug()]) : null;
    return $url;
  }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('undangan fasilitas')->first();
    return $media ? $media->file_name : '';
  }

  public function getFileViewerAttribute()
  {
    $media = $this->getMedia('undangan fasilitas')->first();
    return $media ? $media->getViewer('95%','768', true) : '';
  }

  public function getFileSizeAttribute()
  {
    $media = $this->getMedia('undangan fasilitas')->first();
    return $media ? $media->size : 0;
  }

}



?>
