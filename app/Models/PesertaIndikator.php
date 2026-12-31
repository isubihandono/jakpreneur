<?php

namespace App\Models;

use Gate;
// use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Traits\HasHashSlug;

class PesertaIndikator extends Model
{
  use HasHashSlug;

  public $timestamp = true;
  protected $fillable = [
    'peserta_id',
    'tanggal_input',
    'jenis_input',
    'nilai',
    'jenis_indikator',
    'details',
    'created_by',
    'updated_by',
    'tgl_validasi',
    'is_validated',
    'catatan_validasi',
    'validated_by'
  ];

  protected $appends = [
    'not_validate',
    'validated',
    'rejected',
    'validator',
    'can_view',
    'can_edit',
    'can_delete',
  ];

  protected $casts = [
    'peserta_id' => 'integer',
    'nilai' => 'integer',
    'is_validated' => 'integer',
  ];

  public const CACHE_TAG = 'peserta-indikator';


  public function peserta()
  {
    return $this->hasOne('App\Models\ProfilPeserta', 'id', 'peserta_id');
  }

  public function ks()
  {
    return $this->hasOne('App\Models\PesertaKelompokSasaran', 'peserta_id', 'peserta_id');
  }

  public function user()
  {
    return $this->hasOne('App\Models\User', 'id', 'validated_by');
  }

  public function getNotValidateAttribute()
  {
    $validated = $this->whereNull('is_validated')->where('peserta_id', $this->peserta_id)->count();
    return $validated;
  }

  public function getValidatedAttribute()
  {
    $validated = $this->where('is_validated', 1)->where('peserta_id', $this->peserta_id)->count();
    return $validated;
  }

  public function getRejectedAttribute()
  {
    $validated = $this->where('is_validated', 0)->where('peserta_id', $this->peserta_id)->count();
    return $validated;
  }

  public function getValidatorAttribute()
  {
    return $this->validated_by ? $this->user->where('id', $this->validated_by)->first() : null;
  }

  public function getCanViewAttribute()
  {
    return Gate::check('Manage Event Pendamping');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Event Pendamping');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Event Pendamping');
  }

  public function toArray()
  {
    $peserta = $this->peserta;
    $data = [
      'id'=>$this->id,
      'slug_path' => $this->slug_path,
      'peserta_id' => $this->peserta_id,
      'slug_peserta' => $this->peserta['slug_path'],
      'nik'=> $this->peserta['nik'],
      'nama'=> $this->peserta['nama'],
      'email'=> $this->peserta['email'],
      'ponsel'=> $this->peserta['ponsel'],
      'kecamatan'=> $this->peserta['kecamatan'],
      // 'pelatihan'=> $peserta ? $peserta['pelatihan']['pelatihan']['nama'] : null,
      'pelatihan'=> $peserta ? optional(optional($peserta->pelatihan)->pelatihan)->nama : null,
      'kelompok_sasaran'=> $peserta ? $peserta['kelompok_sasaran'] : null,
      'tanggal_input'=> $this->tanggal_input ? \Carbon\Carbon::parse($this->tanggal_input)->format('Y-m-d') : null,
      'photo'=> $this->peserta['photo'],
      'photo_path'=> $this->peserta['photo_path'],
      'nilai'=> $this->nilai,
      'jenis_input'=> $this->jenis_input,
      'jenis_indikator'=> $this->jenis_indikator,
      'created_by'=> $this->status_keluarga,
      'details'=> $this->details,
      'updated_by'=> $this->updated_by,
      'tgl_validasi'=> $this->tgl_validasi,
      'is_validated'=> $this->is_validated,
      'created_at'=> $this->created_at,
      'catatan_validasi'=> $this->catatan_validasi,
      'not_validate'=> $this->not_validate,
      'validated'=> $this->validated,
      'rejected'=> $this->rejected,
      'validated_by'=> $this->validator ? [
        'id' => $this->validated_by,
        'user' => $this->validator->username,
        'nama' => $this->validator->name
      ] : null,
    ];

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
