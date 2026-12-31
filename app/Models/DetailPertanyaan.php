<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class DetailPertanyaan extends Model implements HasMedia
{
    use HasHashSlug;
    use HasMediaTrait;

    protected $table = 'ref_detail_pertanyaan_sertifikasi';

    protected $fillable = [
        'id_sertifikasi'
        ,'id_pertanyaan'
        ,'answer'
        ,'verifikasi'
    ];

    protected $hidden = ['media'];

    public function getFilePathAttribute()
    {
      /** @var Media $media */
      if ($media = $this->getMedia('desain makanan logo sebelumnya')->first()) {
        return str_replace(storage_path() . '/app', '', $media->getPath());
      }
  
      return '/images/placeholder.png';
    }

    public function getHasUploadAttribute()
    {
      /* @var Media $media */
      return (bool) $this->getMedia('desain makanan logo sebelumnya')->first();
    }
  
    public function getOriginalFileAttribute()
    {
      return image_template_url('original', $this->file_path);
    }
  
  public function getFileNameAttribute()
  {
    $media = $this->getMedia('desain makanan logo sebelumnya')->first();
    return $media ? $media->file_name : '';
  }
}
