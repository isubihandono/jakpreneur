<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class ProfilPendamping extends Model implements HasMedia
{
  use Notifiable;
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'profil_pendamping';
  protected $fillable = [
    'idphl',
    'skpd_id',
    'nama',   //map to user->name
    'email',  //map to user->email
    'ponsel', //map to user->ponsel
    'alamat', //map to user->alamat
    'tgl_mulai',  //tanggal mulai kontrak diinput dari api epjlp
    'tgl_selesai', //tanggal selesai kontrak diinput dari api epjlp
    'kuota_peserta',
    'active',    //reserved for future need. if inactive then only can access personal data
    'kasatpel_id',  //diset saat kasatpel mencreate atau edit pendamping tersebut
    'ktp_jakarta',  //memiliki ktp jakarta?
    'nik',
    'kk',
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
    'filled', //sudah diupdate profilnya
  ];

  protected $dates = ['tgl_mulai', 'tgl_selesai', 'tgl_lahir'];

  protected $casts = [
    'has_photo' => 'boolean',
    'active' => 'boolean',
    'filled' => 'boolean',
    'domisili_ktp' => 'boolean',
  ];

  protected $appends = [
    'has_photo',
    'photo_path',
    'thumbnail_photo_path',
    'photo',
    'can_view',
    'can_edit',
    'can_delete',
    'secret',
    'nama_skpd',
    'kode_skpd',
    'jumlah_peserta',
    'jumlah_peserta_old',
    'kuota_peserta_old',
    'sisa_kuota',
    'sisa_kuota_old',
  ];

  protected $secret = ''; //password yg dibuat saat validasi registrasi

  public const CACHE_TAG = 'pendamping';

  //======================== RELATIONS ===========================

  public function users()
  {
    return $this->morphMany('App\Models\User', 'profil');
  }

  public function user()
  {
    return $this->belongsTo('App\Models\User', 'idphl', 'username');
  }

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'skpd_id', 'id');
  }

  public function kasatpel()
  {
    return $this->belongsTo('App\Models\ProfilKasatpel', 'kasatpel_id', 'id');
  }

  public function pesertas()
  {
    return $this->belongsToMany('App\Models\ProfilPeserta', 'pendamping_peserta', 'pendamping_id', 'peserta_id');
  }

  public function pesertaPendamping()
  {
    return $this->hasMany('App\Models\PesertaKelompokSasaran', 'pendamping_id');
  }

  public function pesertaPendampingPengganti()
  {
    return $this->hasMany('App\Models\PesertaKelompokSasaran', 'pendamping_pengganti_id');
  }

  public function histori(){
    return $this->hasMany('App\Models\PendampingHistori','pendamping_id','id');
  }

  public function berkas()
  {
      return $this->hasMany('App\Models\PendampingDokumen', 'pendamping_id');
  }

  public function kpi()
  {
      return $this->hasOne('App\Models\KpiPenilaian', 'pendamping_id');
  }


  //======================= CUSTOM ATTRIBUTES ====================

  public function getJumlahPesertaAttribute()
  {
    $now = \Carbon\Carbon::now()->format('Y');
    return $this->pesertaPendamping()->whereYear('created_at', $now)->count() + $this->pesertaPendampingPengganti()->count();
  }

  public function getJumlahPesertaOldAttribute()
  {
    $now = \Carbon\Carbon::now()->format('Y');
    return $this->pesertaPendamping()->whereYear('created_at', '!=', $now)->count() + $this->pesertaPendampingPengganti()->count();
  }

  public function getKuotaPesertaOldAttribute()
  {
    $now = \Carbon\Carbon::now()->format('Y');
    $pendamping = $this->where('idphl', $this->idphl)->whereYear('created_at', '!=', $now)->sum('kuota_peserta');
    return $pendamping ? $pendamping : null;
  }

  public function getSisaKuotaAttribute()
  {
    $now = \Carbon\Carbon::now()->format('Y');
    return $this->kuota_peserta - ($this->pesertaPendamping()->whereYear('created_at', $now)->count() + $this->pesertaPendampingPengganti()->count());
  }

  public function getSisaKuotaOldAttribute()
  {
    $now = \Carbon\Carbon::now()->format('Y');
    return $this->kuota_peserta_old - ($this->pesertaPendamping()->whereYear('created_at', '!=', $now)->count() + $this->pesertaPendampingPengganti()->count());
  }

  public function getNamaSkpdAttribute()
  {
    return $this->skpd ? $this->skpd->nama : '';
  }

  public function getKodeSkpdAttribute()
  {
    return $this->skpd ? $this->skpd->kode : '';
  }

  public function getSecretAttribute()
  {
    return $this->secret;
  }

  public function setSecretAttribute($v)
  {
    $this->secret = $v;
  }

  public function getCanViewAttribute()
  {
    //pendamping tidak bisa diubah oleh admin hanya bisa diubah oleh pendamping masing-masing
    return Gate::check('Manage Pendamping SKPD');
  }

  public function getCanEditAttribute()
  {
    //pendamping tidak bisa diubah oleh admin hanya bisa diubah oleh pendamping masing-masing
    // return false;
    return Gate::check('Manage Pendamping SKPD');
  }

  public function getCanDeleteAttribute()
  {
    //pendamping yg sudah diaftarkan tidak bisa dihapus hanya bisa dinonaktifkan
    // return false;
    return Gate::check('Manage Pendamping SKPD');
  }

  public function getHasPhotoAttribute()
  {
    /* @var Media $media */
    return $this->user ? (bool) $this->user->getMedia('avatar image')->first() : false;
  }

  public function getPhotoPathAttribute()
  {
    $media = $this->user ? $this->user->avatar_image_path : null;

    return $media ? $media : '/images/avatar.png';
  }

  public function getThumbnailPhotoPathAttribute()
  {
    return image_template_url('small', $this->photo_path);
  }

  public function getPhotoAttribute()
  {
    if ($this->has_photo) {
      return image_template_url('medium', $this->photo_path);
    }

    $hash = md5($this->email);
    return '/assets/jakpreneur/img-avatar.png';
  }


  //========================CUSTOM METHOD=======================
  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopeInactives(Builder $query)
  {
    return $query->where('active', '=', false);
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG)->flush();
    });

    // static::saving(function (self $model) {
    //   $model->slug = str_slug($model->name);
    // });

    //tambahkan history
    static::created(function (self $model) {
      $model->histori()->create([
          'kasatpel_id' => $model->kasatpel_id,
          'tgl_mulai' => $model->created_at->year . '-01-01',
          'tgl_selesai' => $model->created_at->year . '-12-31',
          'kode_skpd' => $model->kode_skpd,
          'keterangan' => '',
          'inputer_id' => auth()->user()->id,
      ]);
    });

    static::deleted(function (self $model) {
      $model->user()->delete();
      $model->histori()->delete();
      cache()->tags(self::CACHE_TAG)->flush();
    });
  }

  public function toArray()
  {
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'idphl' => $this->idphl,
      'skpd_id' => $this->skpd_id,
      'kasatpel_id' => $this->kasatpel_id,
      'nik'=> $this->nik,
      'kk'=> $this->kk,
      'nama' => $this->nama,
      'email' => $this->email,
      'ponsel' => $this->ponsel,
      'alamat' => $this->alamat,
      'tgl_mulai' => optional($this->tgl_mulai)->formatLocalized('%d %B %Y'),
      'tgl_selesai' => optional($this->tgl_selesai)->formatLocalized('%d %B %Y'),
      'jenis_kelamin'=> $this->jenis_kelamin,
      'tempat_lahir'=> $this->tempat_lahir,
      'tgl_lahir'=> optional($this->tgl_lahir)->formatLocalized('%d %B %Y'),
      'agama'=> $this->agama,
      'status_kawin'=> $this->status_kawin,
      'status_keluarga'=> $this->status_keluarga,
      'pendidikan'=> $this->pendidikan,
      'pekerjaan'=> $this->pekerjaan,
      'kewarganegaraan'=> $this->kewarganegaraan,
      'no_rt'=> $this->no_rt,
      'no_rw'=> $this->no_rw,
      'kelurahan'=> $this->kelurahan,
      'kecamatan'=> $this->kecamatan,
      'kabupaten'=> $this->kabupaten,
      'provinsi'=> $this->provinsi,
      'kode_pos'=> $this->kode_pos,
      'domisili_ktp'=> $this->domisili_ktp,
      'domisili_alamat'=> $this->domisili_alamat,
      'domisili_rt'=> $this->domisili_rt,
      'domisili_rw'=> $this->domisili_rw,
      'domisili_kelurahan'=> $this->domisili_kelurahan,
      'domisili_kecamatan'=> $this->domisili_kecamatan,
      'domisili_kabupaten'=> $this->domisili_kabupaten,
      'domisili_provinsi'=> $this->domisili_provinsi,
      'domisili_kodepos'=> $this->domisili_kodepos,
      'filled' => $this->filled,
      'kuota_peserta' => $this->kuota_peserta,
      'kuota_peserta_old' => $this->kuota_peserta_old,
      'active' => $this->active,
      'has_photo' => $this->has_photo,
      'photo_path' => $this->photo_path,
      'thumbnail_photo_path' => $this->thumbnail_photo_path,
      'photo' => $this->photo,
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'secret' => $this->secret,
      'nama_skpd' => $this->nama_skpd,
      'kode_skpd' => $this->kode_skpd,
      'jumlah_peserta' => $this->jumlah_peserta,
      'jumlah_peserta_old' => $this->jumlah_peserta_old,
      'sisa_kuota' => $this->sisa_kuota,
      'sisa_kuota_old' => $this->sisa_kuota_old,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'ktp_jakarta' => $this->ktp_jakarta,
    ];
    $data['skpd'] = $this->skpd ? $this->skpd : [];
    $kasatpel = $this->kasatpel;
    if (optional($kasatpel)->sedang_digantikan) {
      $kasatpel = $kasatpel->plt;
      $kasatpel->nama = '(Plt.) ' . $kasatpel->nama;
    }
    $data['kasatpel'] = $kasatpel;
    return $data;
  }
}
