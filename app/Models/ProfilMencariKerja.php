<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ProfilMencariKerja extends Model
{
  use HasHashSlug;

  protected $table = 'profil_mencari_kerja';
  protected $fillable = [
    'pendidikan',
    'sekolah',
    'jurusan',
    'tahun_lulus',
    'ijazah',
    'keahlian',
    'minat',
    'waktu_kerja',
    'komunitas',
    'npwp',
    'bpjs',
    'keterangan',
  ];

  // protected $casts = [
  //   'active' => 'boolean',
  // ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete'];


  // public function peserta()
  // {
  //     return $this->morphOne('App\Models\PesertaKelompokSasaran', 'profil');
  // }


  /**
   * hanya peserta masing-masing yg bisa edit kelompok sasaran
   *
   * @return void
   */
  public function getCanEditAttribute()
  {
    if (auth()->guest()) return false;
    $peserta_id = $this->peserta ? $this->peserta->peserta_id : null;
    return Gate::check('Manage Peserta SKPD') || auth()->user()->peserta_id == $peserta_id;
  }

  /**
   * yang bisa dihapus hanya yg statusnya canceled
   *
   * @return void
   */
  public function getCanDeleteAttribute()
  {
    if (auth()->guest()) return false;
    $peserta_id = $this->peserta ? $this->peserta->peserta_id : null;
    return Gate::check('Manage Peserta SKPD') || auth()->user()->peserta_id == $peserta_id;
  }


  public function toArray()
  {
    $data = parent::toArray();
    // $data['peserta'] = $this->profilPeserta ? $this->profilPeserta->toArray():[];
    return $data;
  }
}
