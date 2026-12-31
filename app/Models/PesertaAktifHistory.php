<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class PesertaAktifHistory extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_aktif_history';
  protected $appends = [
    // 'can_edit',
    // 'can_delete',
    'desc_nonaktif'
  ];

  protected $fillable = [
    'id',
    'peserta_id',
    'kategori_id',
    'status_aktif',
    'status_desc',
  ];

  public function kategori()
  {
    return $this->hasOne(GeneralReferensi::class, 'id', 'kategori_id');
  }

  public function getDescNonaktifAttribute()
  {
    $ref = GeneralReferensi::where('jenis_referensi', 6)->actives()->get();
    return $ref;
  }

  public function toArray()
  {
    $attributes = parent::toArray();
    $attributes['desc_nonaktif'] = $this->kategori()->first();
    return $attributes;
  }
}
