<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class PesertaPencariKerja extends Model
{
  use Notifiable;
  use HasHashSlug;

  protected $table = 'peserta_pencari_kerja';
  protected $fillable = [
    'nik',
    'kk',
    'email',  //map to user->email
    'ponsel', //map to user->ponsel
    'nama',   //map to user->name
    'jenis_kelamin',
    'tempat_lahir',
    'tgl_lahir',
    'agama',
    'status_kawin',
    'status_keluarga',
    'pendidikan',
    'pekerjaan',
    'kewarganegaraan',
    'alamat', //map to user->alamat
    'no_rt',
    'no_rw',
    'kelurahan',
    'kecamatan',
    'kabupaten',
    'provinsi',
    'kode_pos',
    'kode_skpd',
    'domisili_ktp',
    'domisili_alamat',
    'domisili_rt',
    'domisili_rw',
    'domisili_kelurahan',
    'domisili_kecamatan',
    'domisili_kabupaten',
    'domisili_provinsi',
    'domisili_kodepos',
    'jenis_usaha_id',
    'kelompok_sasaran_id',
    'urutan_tahapan',
    'pelatihan_id',
    'pelatihan_angkatan_id'
  ];

  protected $dates = ['tgl_lahir'];

  protected $casts = [
    'active' => 'boolean',
    'domisili_ktp' => 'boolean',
    'tgl_lahir' => 'date:d M Y',
  ];

  protected $appends = ['can_edit', 'can_delete'];

  public function kelompokSasaran()
  {
    return $this->belongsTo('App\Models\KelompokSasaran', 'kelompok_sasaran_id');
  }

  public function jenisUsaha()
  {
    return $this->belongsTo('App\Models\JenisUsaha', 'jenis_usaha_id', 'id');
  }

  public function tahapan()
  {
    return $this->belongsTo('App\Models\Tahapan', 'urutan_tahapan', 'urutan');
  }

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'kode_skpd', 'kode');
  }

  public function getCanEditAttribute()
  {
    return false;
  }

  public function getCanDeleteAttribute()
  {
    return false;
  }

  public function toArray()
  {
    $data = parent::toArray();
    $data['provinsi'] = 'DKI JAKARTA';
    $data['kabupaten'] = $this->nama_kab;
    $data['kecamatan'] = $this->nama_kec;
    $data['kelurahan'] = $this->nama_kel;
    $data['nama_skpd'] = optional($this->skpd)->nama;
    $data['nama_jenis_usaha'] = optional($this->jenisUsaha)->nama;
    $data['nama_kelompok_sasaran'] = optional($this->kelompokSasaran)->nama;
    $data['nama_tahapan'] = optional($this->tahapan)->nama;
    $data['tahapan'] = [
      'value' => optional($this->tahapan)->urutan,
      'text' => optional($this->tahapan)->nama
    ];
    return $data;
  }
}
