<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class JenisTanggalPelatihan extends Model
{
  use HasHashSlug;

  protected $table = 'ref_jenis_tanggal_pelatihan';
  protected $fillable = [
    'nama',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_view', 'can_edit', 'can_delete', 'sum_peserta', 'sum_antrian', 'sisa_kuota'];


  public function getCanViewAttribute()
  {
    return true;
    // return Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD');
  }


  public function getCanEditAttribute()
  {
    if (auth()->guest()) return false;
    return auth()->user()->is_admin_skpd;
    // return Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD');
  }

  public function getCanDeleteAttribute()
  {
    if (auth()->guest()) return false;
    return auth()->user()->is_admin_skpd;
    // return Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD');
  }

  public function getSumPesertaAttribute()
  {
    return $this->peserta->count();
  }

  public function getSisaKuotaAttribute()
  {
    return $this->kuota - $this->peserta->count();
  }

  public function getSumAntrianAttribute()
  {
    return $this->antrian->count();
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function toArray()
  {
    // $data = parent::toArray();
    $data = [
      'id' => $this->id,
      'nama' => $this->nama,
      'slug_path' => $this->slug_path,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    return $data;
  }

}
