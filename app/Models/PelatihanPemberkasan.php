<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PelatihanPemberkasan extends Model implements HasMedia
{
  use HasMediaTrait;
  use HasHashSlug;

  protected $table = 'pelatihan_pemberkasan';
  protected $fillable = [
    'peserta_pelatihan_id',
    'pelatihan_dokumen_id', //diambil dari tabel pelatihan
    'status', //verifikasi_diterima, verifikasi_ditolak, validasi_diterima, validasi_ditolak, perbaikan, menunggu: belum di validasi oleh peserta pendamping utk jenis pelatihan wirausaha, oleh kasatpel untuk non wirausaha
    'catatan_verifikasi',
    'verifikator',  //user id pendamping/kasatpel
    'tgl_verifikasi',
    'catatan_validasi',
    'validator',  //user id kasatpel
    'tgl_validasi',
  ];

  // protected $with = ['pesertaPelatihan'];
  protected $dates = ['tgl_verifikasi', 'tgl_validasi'];
  protected $appends = ['can_edit', 'can_delete', 'file_url', 'nama_pelatihan', 'nama_peserta', 'profil_peserta'];

  protected $casts = [
    'tgl_verifikasi' => 'datetime:d M Y H:i',
    'tgl_validasi' => 'datetime:d M Y H:i',
    'created_at' => 'datetime:d M Y H:i',
    'updated_at' => 'datetime:d M Y H:i',
  ];

  public const CACHE_TAG = 'pelatihan-pemberkasan';

  public function pesertaPelatihan()
  {
    return $this->belongsTo('App\Models\PesertaPelatihan', 'peserta_pelatihan_id', 'id');
  }

  public function dokumen()
  {
    return $this->belongsTo('App\Models\PelatihanDokumen', 'pelatihan_dokumen_id', 'id');
  }

  public function berkasDokumens()
  {
    return $this->hasMany('App\Models\PelatihanPemberkasanDokumen', 'pelatihan_pemberkasan_id');
  }

  public function pesertaDokumens()
  {
    return $this->belongsToMany('App\Models\PesertaDokumen', 'pelatihan_pemberkasan_dokumen', 'pelatihan_pemberkasan_id', 'peserta_dokumen_id');
  }

  public function validator()
  {
    return $this->belongsTo('App\Models\User', 'validator', 'id');
  }

  public function verifikator()
  {
    return $this->verifikator() ? $this->belongsTo('App\Models\User', 'verifikator', 'id') : null;
  }

  public function ceklisDokumen()
  {
    return $this->hasMany('App\Models\PelatihanPemberkasanCeklis', 'pelatihan_pemberkasan_id');
  }

  public function ceklis()
  {
    return $this->belongsToMany('App\Models\PelatihanDokumenCeklis', 'pelatihan_pemberkasan_ceklis', 'pelatihan_pemberkasan_id', 'pelatihan_dokumen_ceklis_id');
  }

  public function getCanEditAttribute()
  {
    // return Gate::check('Cek Pemberkasan');
    return true;
  }

  public function getCanDeleteAttribute()
  {
    // return Gate::check('Cek Pemberkasan');
    return true;
  }

  public function getHasUploadAttribute()
  {
    return (bool)$this->getMedia('file berkas pelatihan')->first();
  }

  public function getHasImageAttribute()
  {
    $media = $this->getMedia('file berkas pelatihan')->first();
    return $media && starts_with($media->mime_type,'image/') ? true : false;
  }

  public function getHasFileAttribute()
  {
    $media = $this->getMedia('file berkas pelatihan')->first();
    return $media && !starts_with($media->mime_type,'image/') ? true : false;
  }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('file berkas pelatihan')->first();
    return $media ? $media->file_name : '';
  }

  public function getFileSizeAttribute()
  {
    $media = $this->getMedia('file berkas pelatihan')->first();
    return $media ? $media->size : 0;
  }

  public function getImageUrlAttribute()
  {
    $media = $this->getMedia('file berkas pelatihan')->first();
    if (! $media) return null;
    if (starts_with($media->mime_type,'image/'))
    {
      $image_path = $media ? str_replace(storage_path().'/app', '', $media->getPath()) : null;
      return $image_path ? image_template_url('medium', $image_path) : image_template_url('medium', '/images/placeholder.png');
    }
    return null;
  }

  public function getThumbnailImageUrlAttribute()
  {
    $media = $this->getMedia('file berkas pelatihan')->first();
    if (! $media) return null;
    if (starts_with($media->mime_type,'image/'))
    {
      $image_path = $media ? str_replace(storage_path().'/app', '', $media->getPath()) : null;
      return $image_path ? image_template_url('small', $image_path) : image_template_url('small','/images/placeholder.png');
    }
    return null;
  }

  public function getNamaPelatihanAttribute()
  {
    return optional(optional($this->pesertaPelatihan)->pelatihan)->nama;
  }

  public function getPelatihanAttribute()
  {
    return optional($this->pesertaPelatihan)->pelatihan;
  }

  public function getNamaPesertaAttribute()
  {
    return optional(optional($this->pesertaPelatihan)->profilPeserta)->nama;
  }

  public function getProfilPesertaAttribute()
  {
    $p = optional($this->pesertaPelatihan)->profilPeserta;
    $out = $p ? [
      'id' => $p->id,
      'slug_path' => $p->slug_path,
      'nik' => $p->nik,
      'kk' => $p->kk,
      'email' => $p->email,
      'ponsel' => $p->ponsel,
      'nama' => $p->nama,
      'alamat' => $p->alamat,
      'domisili_ktp' => $p->domisili_ktp,
      'domisili_alamat' => $p->domisili_alamat,
      'active' => $p->active,
      'photo' => $p->photo,
      'can_view' => $p->can_view,
      'can_edit' => $p->can_edit,
      'can_delete' => $p->can_delete,
      'kelompok_sasaran' => $p->kelompok_sasaran,
    ] : [];
    return $out;
  }

  public function getFileUrlAttribute()
  {
    /** @var Media $media */
    if ($media = $this->getMedia('file berkas pelatihan')->first()) {
      return $media->getUrl();
    }

    return '';
  }

  public function toArray()
  {
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'peserta_pelatihan_id' => $this->peserta_pelatihan_id,
      'pelatihan_dokumen_id' => $this->pelatihan_dokumen_id,
      'status' => $this->status,
      'catatan_verifikasi' => $this->catatan_verifikasi,
      'verifikator' => $this->verifikator,
      'tgl_verifikasi' => optional($this->tgl_verifikasi)->format('d M Y H:i'),
      'catatan_validasi' => $this->catatan_validasi,
      'validator' => $this->validator,
      'tgl_validasi' => optional($this->tgl_validasi)->format('d M Y H:i'),
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'has_upload' => $this->has_upload,
      'has_file' => $this->has_file,
      'has_image' => $this->has_image,
      'image_url' => $this->image_url,
      'thumbnail_image_url' => $this->thumbnail_image_url,
      'file_url' => $this->file_url,
      'file_name' => $this->file_name,
      'file_size' => $this->file_size,
      'slug_path' => $this->slug_path,
      'nama_pelatihan' => $this->nama_pelatihan,
      'nama_peserta' => $this->nama_peserta,
      'profil_peserta' => $this->profil_peserta,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    // $data = parent::toArray();
    $data['ceklis'] = $this->ceklis ? $this->ceklis->pluck('id')->toArray() : [];
    $data['dokumen'] = $this->dokumen ? $this->dokumen->toArray() : [];
    $data['ceklis_dokumen'] = $this->ceklisDokumen ? $this->ceklisDokumen->toArray() : [];
    $data['dokumen_pemberkasan'] = $this->pesertaDokumens ? $this->pesertaDokumens->toArray() : [];
    return $data;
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
}
