<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PelatihanPemberkasanCeklis extends Model
{
  use HasHashSlug;

  protected $table = 'pelatihan_pemberkasan_ceklis';
  protected $fillable = [
    'pelatihan_pemberkasan_id',
    'pelatihan_dokumen_ceklis_id',
    'ceklis', //true berarti dokumen ada/ceklis ok
    'keterangan',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'ceklis' => 'boolean',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete'];


  public function dokumenCeklis()
  {
      return $this->belongsTo('App\Models\PelatihanDokumenCeklis', 'pelatihan_dokumen_ceklis_id');
  }
  
  public function pemberkasan()
  {
      return $this->belongsTo('App\Models\PelatihanPemberkasan', 'pelatihan_pemberkasan_id');
  }  

  public function getCanEditAttribute()
  {
    return Gate::check('Cek Pemberkasan');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Cek Pemberkasan');
  }


  public function toArray()
  {
    $data = parent::toArray();
    // $data['dokumen'] = $this->dokumen ? $this->dokumen->toArray():[];
    return $data;
  }
}