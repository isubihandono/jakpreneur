<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PelatihanPemberkasanDokumen extends Model
{
  use HasHashSlug;

  protected $table = 'pelatihan_pemberkasan_dokumen';
  protected $fillable = [
    'pelatihan_pemberkasan_id',
    'peserta_dokumen_id',
  ];


  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete'];


  public function dokumen()
  {
      return $this->belongsTo('App\Models\PesertaDokumen', 'peserta_dokumen_id');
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