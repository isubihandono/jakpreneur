<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PesertaPelatihan extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_pelatihan';
  protected $fillable = [
    'peserta_id',
    'pelatihan_id',
    'pelatihan_angkatan_id',
    'peserta_kelompok_sasaran_id',
    'penilaian',  //hasil pelatihan dimasukkan saat verifikasi dan bisa diubah saat validasi: gagal:tidak bisa mengikuti pelatihan, kurang, cukup, baik, baik sekali
    //menunggu: belum dialokasikan angkatan/masih verifikasi berkas,
    //verifikasi_diterima/verifikasi_ditolak: pendamping menyatakan peserta tsb telah selesai pelatihan
    //validasi_diterima/validasi_ditolak: kasatpel menyatakan peserta valid selesai
    'status',
    'tgl_verifikasi',
    'verified_by',
    'catatan_verifikasi',
    'tgl_validasi',
    'validated_by',
    'catatan_validasi',
  ];

  // protected $with = ['pelatihan','berkasPendaftaran'];
  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'tgl_verifikasi' => 'date:d-m-Y H:i',
    'tgl_validasi' => 'date:d-m-Y H:i',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete', 'can_verify'];

  public const CACHE_TAG = 'peserta-pelatihan';


  public function profilPeserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta', 'peserta_id');
  }

  public function pelatihan()
  {
    return $this->belongsTo('App\Models\Pelatihan', 'pelatihan_id');
  }

  public function angkatan()
  {
    return $this->belongsTo('App\Models\PelatihanAngkatan', 'pelatihan_angkatan_id');
  }

  public function pesertaTahapan()
  {
    return $this->hasMany('App\Models\PesertaTahapan', 'peserta_id', 'peserta_id');
  }

  public function pesertaKelompokSasaran()
  {
    return $this->belongsTo('App\Models\PesertaKelompokSasaran', 'peserta_kelompok_sasaran_id');
  }

  public function verifikator()
  {
    return $this->belongsTo('App\Models\User', 'verified_by');
  }

  public function validator()
  {
    return $this->belongsTo('App\Models\User', 'validated_by');
  }

  public function berkasPendaftaran()
  {
    return $this->hasOne('App\Models\PelatihanPemberkasan', 'peserta_pelatihan_id');
  }

  public function absensi()
  {
    return $this->hasOne('App\Models\PelatihanAbsensi', 'peserta_pelatihan_id');
  }

  public function getCanVerifyAttribute()
  {
    //verifikasi berkas hanya bisa oleh kasatpel dan pendamping
    //serta belum dialokasikan jadwal pelatihan
    // return (Gate::check('Manage Pelatihan SKPD') || Gate::check('Manage Peserta Pendamping')) && empty($this->pelatihan_angkatan_id);
    return (Gate::check('Manage Pelatihan SKPD') || Gate::check('Manage Peserta Pendamping'));
  }

  public function getCanEditAttribute()
  {
    //jika dibolehkan dan jadwal pelatihan belum di set
    return (Gate::check('Manage Pelatihan SKPD') || Gate::check('Manage Peserta SKPD')) && empty($this->pelatihan_angkatan_id);
  }

  public function getCanDeleteAttribute()
  {
    //jika dibolehkan dan jadwal pelatihan belum di set
    return (Gate::check('Manage Pelatihan SKPD') || Gate::check('Manage Peserta SKPD')) && empty($this->pelatihan_angkatan_id);
  }

  // public static function boot()
  // {
  //   parent::boot();

  //   static::deleted(function (self $model) {
  //     $model->pesertaKelompokSasaran()->delete();
  //   });

  // }

  public function toArray()
  {
    // $data = parent::toArray();
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'peserta_id' => $this->peserta_id,
      'pelatihan_id' => $this->pelatihan_id,
      'pelatihan_angkatan_id' => $this->pelatihan_angkatan_id,
      'peserta_kelompok_sasaran_id' => $this->peserta_kelompok_sasaran_id,
      'penilaian' => $this->penilaian,
      'status' => $this->status,
      'tgl_verifikasi' => optional($this->tgl_verifikasi)->format('d M Y H:i'),
      'verified_by' => $this->verified_by,
      'catatan_verifikasi' => $this->catatan_verifikasi,
      'tgl_validasi' => optional($this->tgl_validasi)->format('d M Y H:i'),
      'validated_by' => $this->validated_by,
      'catatan_validasi' => $this->catatan_validasi,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'can_verify' => $this->can_verify,
    ];
    // $data['peserta'] = $this->profilPeserta ? $this->profilPeserta->toArray():[];
    // $data['nik'] = $this->profilPeserta->nik;
    // $data['nama'] = $this->profilPeserta->nama;
    $data['peserta'] = $this->profilPeserta ? [
      'id' => $this->profilPeserta->id,
      'slug_path' => $this->profilPeserta->slug_path,
      'nik' => $this->profilPeserta->nik,
      'kk' => $this->profilPeserta->kk,
      'email' => $this->profilPeserta->email,
      'ponsel' => $this->profilPeserta->ponsel,
      'nama' => $this->profilPeserta->nama,
      'alamat' => $this->profilPeserta->alamat,
      'kecamatan' => $this->profilPeserta->kecamatan,
      'domisili_ktp' => $this->profilPeserta->domisili_ktp,
      'domisili_alamat' => $this->profilPeserta->domisili_alamat,
      'domisili_kecamatan' => $this->profilPeserta->domisili_kecamatan,
      'photo' => $this->profilPeserta->photo,
    ] : null;
    $data['pelatihan'] = $this->pelatihan ? $this->pelatihan->toArray() : null;
    $data['angkatan'] = $this->angkatan ? $this->angkatan->toArray() : null;
    $data['berkas'] = $this->berkasPendaftaran ? $this->berkasPendaftaran->toArray() : null;
    $data['absensi'] = $this->absensi ? $this->absensi->toArray() : null;
    // $data['tahapan'] = $this->pesertaTahapan ? $this->pesertaTahapan->toArray() : null;
    $pks = $this->pesertaKelompokSasaran;
    $ks = optional($pks)->kelompokSasaran;
    $data['kelompok_sasaran'] = $ks ? [
      'id' => $pks->id,
      'slug_path' => $pks->slug_path,
      'nama' => $ks->nama,
    ] : null;
    $data['petugas_pendamping']=optional($pks)->pendamping;
    if($this->pesertaTahapan){
      foreach ($this->pesertaTahapan as $value) {
        $tahapan[] = $value['tahapan'];
      }
      if(!empty($tahapan)){
        $data['tahapan'] = max($tahapan);
      }
    }
    else {
      $data['tahapan'] = null;
    }

    return $data;
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->pelatihan_angkatan_id)->flush();
    });

    static::deleting(function (self $model) {
      if($model->berkasPendaftaran) {
        if($model->berkasPendaftaran->ceklisDokumen()) {
          $model->berkasPendaftaran->ceklisDokumen()->delete();
        }
        $model->berkasPendaftaran()->delete();
      }
    });

    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->peserta_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->pelatihan_angkatan_id)->flush();
    });
  }
}
