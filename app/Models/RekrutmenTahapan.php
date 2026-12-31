<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Gate;

class RekrutmenTahapan extends Model implements HasMedia
{
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'rekrutmen_tahapan';
  protected $fillable = [
    'seleksi_id',
    'tahapan_seleksi_id',
    'keterangan',
    'tgl_mulai',
    'tgl_selesai',
    'tgl_pengumuman',
    'urutan',
    'inputer_id',
  ];

  protected $dates = [
    'tgl_mulai',
    'tgl_selesai',
    'tgl_pengumuman',
  ];

  protected $appends = [
    'nama',
    'can_edit',
    'can_delete',
    'has_upload',
    'file',
    'file_url',
    'file_name',
    'file_size',
    'jumlah_partisipan',
    'jumlah_lulus',
    'aktif',
  ];

  protected $hidden = [
    'file',
    'media'
  ];

  //========================RELATIONS===========================

  public function seleksi()
  {
    return $this->belongsTo('App\Models\RekrutmenSeleksi', 'seleksi_id', 'id');
  }

  public function tahapan()
  {
    return $this->belongsTo('App\Models\TahapanSeleksi', 'tahapan_seleksi_id', 'id');
  }

  public function inputer()
  {
    return $this->belongsTo('App\Models\User', 'inputer_id','id');
  }

  public function partisipan()
  {
    return $this->hasMany('App\Models\RekrutmenPendaftar', 'rekrutmen_tahapan_id', 'id');
  }


  //==================CUSTOM ATTRIBUTES=====================
  public function getNamaAttribute()
  {
    return optional($this->tahapan)->nama;
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Rekrutmen Pendamping SKPD');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Rekrutmen Pendamping SKPD');
  }

  public function getHasUploadAttribute()
  {
    return (bool) $this->getMedia('kelulusan rekrutmen')->first();
  }

  public function getFileAttribute()
  {
    return $this->getMedia('kelulusan rekrutmen')->first();
  }

  public function getFileUrlAttribute()
  {
    $media = $this->getMedia('kelulusan rekrutmen')->first();
    $url = $media ? route('download.show',['media'=>$media->slug()]) : null;
    return $url;
    // return $media ? $media->getUrl() : null;
  }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('kelulusan rekrutmen')->first();
    return $media ? $media->file_name : '';
  }

  public function getFileSizeAttribute()
  {
    $media = $this->getMedia('kelulusan rekrutmen')->first();
    return $media ? $media->size : 0;
  }

  //dinyatakan aktif jika tahapan sebelumnya sudah mengupload pengumuman
  public function getAktifAttribute()
  {
    if ($this->has_upload) return false; //hasil seleksi tahapan tersebut sudah diupload
    $now = \Carbon\Carbon::now();
    if ($this->tgl_mulai->gt($now) || $this->tgl_selesai->lt($now) ) return false;
    if ($this->urutan == 1) {
      return true;
    }
    $prev = $this->seleksi->tahapan()->where('urutan','<',$this->urutan)->orderBy('urutan','DESC')->first();
    if (empty($prev)) return false; //bisa jadi ini urutan awal bukan 1
    if ($prev->has_upload) return true;
    return false; //tahapan sebelumnya belum upload pengumuman
  }

  public function getJumlahPartisipanAttribute()
  {
    return optional($this->partisipan())->count();
  }

  public function getJumlahLulusAttribute()
  {
    return $this->partisipan()->where('lulus',true)->count();
  }
}
