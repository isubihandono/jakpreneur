<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Gate;

class RekrutmenPendaftar extends Model
{
  use HasHashSlug;

  protected $table = 'rekrutmen_pendaftar';
  protected $fillable = [
    'user_id',
    'nik',
    'rekrutmen_tahapan_id',
    'lulus',
    'penilai_id',
    'catatan',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'lulus' => 'boolean',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = [
    'can_edit',
    'can_delete'
  ];

  public const CACHE_TAG = 'rekrutmen-pendaftar';


  public function pendaftar()
  {
    return $this->belongsTo('App\Models\User', 'user_id','id');
  }

  public function tahapan()
  {
    return $this->belongsTo('App\Models\RekrutmenTahapan', 'rekrutmen_tahapan_id','id');
  }

  public function penilai()
  {
    return $this->belongsTo('App\Models\User', 'penilai_id','id');
  }

  public function getLolosAdminAttribute()
  {
    $tahapan = $this->tahapan->first();
    $lolosAdmin = RekrutmenTahapan::where('tahapan_seleksi_id', 1)
                  ->where('seleksi_id', $tahapan->seleksi_id)
                  ->get();
    if ($lolosAdmin) {
      return true;
    }
    return false;
  }

  public function getNamaTahapanAttribute()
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

  public function getSeleksiAttribute()
  {
    return optional($this->tahapan)->seleksi;
  }

  public function toArray()
  {
    $data = parent::toArray();
    $data['lolos_admin'] = $this->lolos_admin;
    $user = $this->pendaftar;
    $profil = optional($user)->profil;
    $data['partisipan'] =  $profil ? $profil->toArray() : null;
    $data['user'] =  $user ? [
      'id' => $user->id,
      'slug_path' => $user->slug_path,
      'avatar' => $user->avatar,
      'name' => $user->name,
      'username' => $user->username,
      'email' => $user->email,
      'ponsel' => $user->ponsel,
      'profil_type' => $user->profil_type,
    ] : null;

    $tahapan = $this->tahapan;
    $data['tahapan'] = $tahapan ? [
      'id'=> $tahapan->id,
      'tahapan_seleksi_id' => $tahapan->tahapan_seleksi_id,
      'slug_path'=> $tahapan->slug_path,
      'nama'=> $tahapan->nama,
      'tgl_mulai'=> $tahapan->tgl_mulai->format('Y-m-d H:i:s'),
      'tgl_selesai'=> $tahapan->tgl_selesai->format('Y-m-d H:i:s'),
      'tgl_pengumuman'=> $tahapan->tgl_pengumuman->format('Y-m-d H:i:s'),
      'aktif'=> $tahapan->aktif,
    ] : null;

    $seleksi = optional($tahapan)->seleksi;
    $data['seleksi'] = $seleksi ? [
      'id'=> $seleksi->id,
      'slug_path'=> $seleksi->slug_path,
      'nama'=> $seleksi->nama,
      'nama_skpd'=> $seleksi->nama_skpd,
      'tgl_selesai' => $seleksi->tgl_unpublished->format('Y-m-d'),
    ] : null;

    //ambil berkas partisipan
    $berkas = $profil ? $profil->berkas()->actives()->get() : null;
    $data['berkas'] = $berkas ? $berkas->toArray() : null;
    $data['tahun_seleksi'] = $seleksi ? $seleksi->created_at->format('Y') : null;

    return $data;
  }

  protected static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });

    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });
  }
}
