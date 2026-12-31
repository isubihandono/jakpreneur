<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Gate;
use Illuminate\Database\Eloquent\Model;

class refPertanyaanFasilitas extends Model
{
  use HasHashSlug;

  protected $table = 'ref_pertanyaan_fasilitas';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'kategori'
    ,'tahun'
    ,'pertanyaan'
    ,'jenis_jawaban'
    ,'pilihan'
    ,'is_catatan'
    ,'is_upload'
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'is_catatan' => 'boolean',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = [
    'can_view'
    ,'can_edit'
    ,'can_delete'
  ];

  public const CACHE_TAG = 'refPertanyaanFasilitas';
  public function getCanViewAttribute()
  {
    return Gate::check('Manage Fasilitas');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Fasilitas');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Fasilitas');
  }

  public function getNamaKategoriAttribute()
  {
    $nama = GeneralReferensi::select([
      'id'
      ,
      'nama'
      ,
      'code'
    ])->where('id', $this->kategori)
      ->where('jenis_referensi', 21)->first();

    return $nama;
  }
}