<?php namespace App\Models;
use App\Models\Traits\Encryptable;
use App\Models\Traits\HasHashSlug;
use Spatie\MediaLibrary\Models\Media;

class MediaDokumen extends Media
{
  use HasHashSlug;
  use Encryptable;
  protected $table = 'media';
  protected $encryptable = [];  //define which column should encrypted;
  protected $guarded = [];  //all attribute are mass assignable, except;

  public function getUrlAttribute()
  {
    return $this->getUrl();
  }

  public function getTagAttribute()
  {
    return $this->getCustomProperty('tag');
  }

  public function getJenisAttribute()
  {
    return $this->getCustomProperty('jenis');
  }

  public function getLinkAttribute()
  {
    if(str_is('image/*',$this->mime_type))
    {
      return '<img src="'.$this->getUrl().'" alt="'.$this->file_name.'">';
    }
    return '<a href="'.$this->getUrl().'"><i class="fa '.mime2fa($this->mime_type).' fa-2x"></i> '.$this->file_name.' ('.$this->human_readable_size.')</a>';
  }

  public function getViewer($width='100%',$height='550',$download=true)
  {
    if(str_is('image/*',$this->mime_type))
    {
      return '<img src="'.$this->getUrl().'" alt="'.$this->file_name.'" width="'.$width.'" height="'.$height.'">';
    }
    if ($download)
    {
      return '<iframe src ="'.asset('/viewer/download.html#../media/download/'.$this->slug()).'" width="'.$width.'" height="'.$height.'" allowfullscreen webkitallowfullscreen></iframe>';
    }
    return '<iframe src ="'.asset('/viewer/index.html#../media/download/'.$this->slug()).'" width="'.$width.'" height="'.$height.'" allowfullscreen webkitallowfullscreen></iframe>';
  }

  public function getSharedViewer($width='100%',$height='550',$download=true)
  {
    if(str_is('image/*',$this->mime_type))
    {
      return '<img src="'.$this->getSharedUrl().'" alt="'.$this->file_name.'" width="'.$width.'" height="'.$height.'">';
    }
    if ($download)
    {
      return '<iframe src ="'.asset('/viewer/download.html#../shared/m/'.$this->slug().'/'.$this->file_name).'" width="'.$width.'" height="'.$height.'" allowfullscreen webkitallowfullscreen></iframe>';
    }
    return '<iframe src ="'.asset('/viewer/index.html#../shared/m/'.$this->slug().'/'.$this->file_name).'" width="'.$width.'" height="'.$height.'" allowfullscreen webkitallowfullscreen></iframe>';
  }

}
