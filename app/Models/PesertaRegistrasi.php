<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PesertaRegistrasi extends Model implements HasMedia
{
  use Notifiable;
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'peserta_registrasi';
  protected $fillable = [
    'nik',
    'kk',
    'email',
    'ponsel',
    'tgl_validasi',
    'respon_validasi',  //json text of respon api
    'status_validasi',  //pending, accept, reject
    'catatan_validasi', //if reject, message from api/admin
    'validated_by', //username yg memvalidasi, null jika oleh sistem/otomatis cek dukcapil
    'ktp_jakarta',  //true jika memiliki ktp jakarta, false jika bukan ktp jakarta
    'nama',
    'alamat',
    'jenis_kelamin',
    'tempat_lahir',
    'tgl_lahir',
    'agama',
    'status_kawin',
    'status_keluarga',
    'pendidikan',
    'pekerjaan',
    'kewarganegaraan',
    'no_rt',
    'no_rw',
    'kelurahan',
    'kecamatan',
    'kabupaten',
    'provinsi',
    'kode_pos',
    'domisili_ktp',
    'domisili_alamat',
    'domisili_rt',
    'domisili_rw',
    'domisili_kelurahan',
    'domisili_kecamatan',
    'domisili_kabupaten',
    'domisili_provinsi',
    'domisili_kodepos',
    'skpd_id',
  ];

  protected $dates = ['tgl_validasi','tgl_lahir'];

  protected $with = [
    'skpd'
  ];

  protected $casts = [
    'ktp_jakarta' => 'boolean',
    'domisili_ktp' => 'boolean',
    'tgl_lahir' => 'date:d F Y',
  ];

  protected $appends = [
    'nama_skpd',
    'has_ktp_image',
    'upload_ktp',
    'thumbnail_ktp',
    'has_kk_image',
    'upload_kk',
    'thumbnail_kk',
    'has_domisili_image',
    'upload_domisili',
    'thumbnail_domisili',
    'can_process',
    'can_delete',
    'peserta',
    'secret'
  ];

  protected $secret = ''; //password yg dibuat saat validasi registrasi

  public function validator()
  {
      return $this->belongsTo('App\Models\User', 'validated_by', 'username');
  }

  public function profilPeserta()
  {
      return $this->hasOne('App\Models\ProfilPeserta', 'registrasi_id');
  }

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'skpd_id', 'id');
  }

  public function provinsi()
  {
    if (!$this->ktp_jakarta) return $this->hasOne(Provinsi::class, 'id', 'provinsi');

    return $this->provinsi;
  }

  public function kabupaten()
  {
    if (!$this->ktp_jakarta) return $this->hasOne(Kabupaten::class, 'id', 'kabupaten');

    return $this->kabupaten;
  }

  public function kecamatan()
  {
    if (!$this->ktp_jakarta) return $this->hasOne(Kecamatan::class, 'id', 'kecamatan');

    return $this->kecamatan;
  }

  public function kelurahan()
  {
    if (!$this->ktp_jakarta) return $this->hasOne(Kelurahan::class, 'id', 'kelurahan');

    return $this->kelurahan;
  }

  public function getSecretAttribute()
  {
    return $this->secret;
  }

  public function setSecretAttribute($value)
  {
    $this->secret = $value;
  }

  public function getPesertaAttribute()
  {
    if ($this->profilPeserta)
    {
      $p = $this->profilPeserta;
      return ['id'=>$p->id];
    }
    return [];
    // return $this->peserta ? ['id'=>$this->peserta->id,'nama'=>$this->peserta->nama,'slug_path'=>$this->peserta->slug_path,'photo'=>$this->peserta->photo] : [];
  }

  public function getCanProcessAttribute()
  {
    //bisa diproses jika statusnya pendding dan punya hak akses
    return $this->status_validasi == 'pending' && (Gate::check('Manage User') || Gate::check('Manage Peserta SKPD'));
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Peserta SKPD');  //hanya admin yang bisa hapus registrasi
    //bisa dihapus jika belum divalidasi
    // return $this->status_validasi !== 'accept' && (Gate::check('Manage User') || Gate::check('Manage Peserta'));
  }

  public function getNamaSkpdAttribute()
  {
    $skpd = $this->skpd;
    if (!$skpd) return '';
    return $skpd->nama;
  }

  public function getHasKtpImageAttribute()
  {
    $media = $this->getMedia('registrasi ktp')->first();
    if (!$media) return null;
    return starts_with($media->mime_type,'image/');
  }

  public function getUploadKtpPathAttribute()
  {
    if ($media = $this->getMedia('registrasi ktp')->first()) {
      return str_replace(storage_path().'/app', '', $media->getPath());
    }
    return '/images/placeholder.png';
  }

  public function getThumbnailKtpAttribute()
  {
    return image_template_url('medium', $this->upload_ktp_path);
  }

  public function getUploadKtpAttribute()
  {
    if ($this->getHasKtpImageAttribute())
    {
      return image_template_url('original', $this->upload_ktp_path);
    }
    return image_template_url('download', $this->upload_ktp_path);
  }

  public function getHasKkImageAttribute()
  {
    $media = $this->getMedia('registrasi kk')->first();
    if (!$media) return null;
    return starts_with($media->mime_type,'image/');
  }

  public function getUploadKkPathAttribute()
  {
    if ($media = $this->getMedia('registrasi kk')->first()) {
      return str_replace(storage_path().'/app', '', $media->getPath());
    }
    return '/images/placeholder.png';
  }

  public function getThumbnailKkAttribute()
  {
    return image_template_url('medium', $this->upload_kk_path);
  }

  public function getUploadKkAttribute()
  {
    if ($this->getHasKkImageAttribute())
    {
      return image_template_url('original', $this->upload_kk_path);
    }
    return image_template_url('download', $this->upload_kk_path);
  }

  public function getHasDomisiliImageAttribute()
  {
    $media = $this->getMedia('registrasi domisili')->first();
    if (!$media) return null;
    return starts_with($media->mime_type,'image/');
  }

  public function getUploadDomisiliPathAttribute()
  {
    if ($media = $this->getMedia('registrasi domisili')->first()) {
      return str_replace(storage_path().'/app', '', $media->getPath());
    }
    return '/images/placeholder.png';
  }

  public function getThumbnailDomisiliAttribute()
  {
    return image_template_url('medium', $this->upload_domisili_path);
  }

  public function getUploadDomisiliAttribute()
  {
    if ($this->getHasDomisiliImageAttribute())
    {
      return image_template_url('original', $this->upload_domisili_path);
    }
    return image_template_url('download', $this->upload_domisili_path);
  }

  public function scopePending(Builder $query)
  {
    return $query->where('status_validasi', '=', 'pending');
  }

  public function scopeNonDki(Builder $query)
  {
    return $query->where('ktp_jakarta', '=', false);
  }

  public function scopeDki(Builder $query)
  {
    return $query->where('ktp_jakarta', '=', true);
  }

  // public static function boot()
  // {
  //   parent::boot();

  //   // static::saving(function (self $model) {
  //   //   $model->slug = str_slug($model->name);
  //   // });

  //   static::deleting(function (self $model) {
  //     $model->profilPeserta()->delete();
  //   });

  // }
}
