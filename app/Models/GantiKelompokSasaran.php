<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class GantiKelompokSasaran extends Model
{
  use HasHashSlug;

  protected $table = 'ganti_kelompok_sasaran';
  protected $fillable = [
    'pks_id',
    'old_ks_id',
    'new_ks_id',
    'skpd_id',
    'status', //status validasi: diajukan, disetujui, ditolak
    'tgl_validasi',
    'catatan_validasi',
    'validated_by',
  ];

  protected $dates = ['tgl_validasi'];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete', 'can_verify'];

  public function pks()
  {
    return $this->belongsTo('App\Models\PesertaKelompokSasaran', 'pks_id');
  }

  public function lama()
  {
    return $this->belongsTo('App\Models\KelompokSasaran', 'old_ks_id');
  }

  public function baru()
  {
    return $this->belongsTo('App\Models\KelompokSasaran', 'new_ks_id');
  }

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'skpd_id');
  }

  public function validator()
  {
    return $this->belongsTo('App\Models\User', 'validated_by');
  }

  public function getCanVerifyAttribute()
  {
    //masih bisa diverify jika status peserta_tahapan pendampingan belum diverifikasi/divalidasi
    $pendampingan = $this->pks->pesertaTahapans()->where('tahapan_id',get_tahapan_id(config('pkt.tahapan_pendampingan')))->first();
    if (!$pendampingan) return true;  //belum diganti kelompok sasarannya
    if ($pendampingan->status == 'persiapan') return true;  //sudah diganti tapi belum diverifikasi
    return false;
  }

  public function getCanEditAttribute()
  {
    return true;
    // return Gate::check('Manage Peserta SKPD');
  }

  public function getCanDeleteAttribute()
  {
    //bisa dihapus jika statusnya bukan disetujui dan masih bisa diverify
    if ($this->status !== 'disetujui' && $this->can_verify)
    {
      return true;
    }
    return false;
    // return Gate::check('Manage Peserta SKPD');
  }

  public function scopeDiajukan(Builder $query)
  {
    return $query->where('status', '=', 'diajukan');
  }

  public function scopeDisetujui(Builder $query)
  {
    return $query->where('status', '=', 'disetujui');
  }
  
  public function scopeDitolak(Builder $query)
  {
    return $query->where('status', '=', 'ditolak');
  }

  public function toArray()
  {
    // $data = parent::toArray();
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'pks_id' => $this->pks_id,
      'old_ks_id' => $this->old_ks_id,
      'new_ks_id' => $this->new_ks_id,
      'skpd_id' => $this->skpd_id,
      'can_verify' => $this->can_verify,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'status' => $this->status,
      'tgl_validasi' => $this->tgl_validasi,
      'catatan_validasi' => $this->catatan_validasi,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    $data['peserta'] = optional(optional($this->pks)->profilPeserta)->toArray();
    $data['lama'] = optional($this->lama)->toArray();
    $data['baru'] = optional($this->baru)->toArray();
    $data['validator'] = optional($this->validator)->toArray();
    $data['skpd'] = optional($this->skpd)->toArray();
    $data['pks'] = $this->pks ? [
      'id' => $this->pks->id,
      'slug_path' => $this->pks->slug_path,
      'pelatihan' => optional($this->pks->pesertaPelatihans)->toArray(),
    ] : null;
    
    return $data;
  }
}
