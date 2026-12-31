<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PendampingPeserta extends Model
{
  use HasHashSlug;

  protected $table = 'pendamping_peserta';
  protected $fillable = [
    'peserta_id',
    'peserta_kelompok_sasaran_id',
    'pendamping_id',
    'pendamping_pengganti_id', //pendamping pengganti, jika isi berarti pendamping_id adalah pendamping pengganti sementara
    'kasatpel_id',
    'kasatpel_pengganti_id', //kasatpel pengganti, jika isi berarti kasatpel_id adalah kasatpel pengganti sementara
  ];

  protected $appends = ['can_edit','can_delete','kelompok_sasaran_active','tgl_mendaftar'];

 
  public function pendamping()
  {
      return $this->belongsTo('App\Models\ProfilPendamping','pendamping_id');
  }

  public function pesertaKelompokSasaran()
  {
      return $this->belongsTo('App\Models\PesertaKelompokSasaran','peserta_kelompok_sasaran_id');
  }

  public function kasatpel()
  {
      return $this->belongsTo('App\Models\ProfilKasatpel','kasatpel_id');
  }

  public function kasatpelPengganti()
  {
      return $this->belongsTo('App\Models\ProfilKasatpel','kasatpel_pengganti_id');
  }

  public function peserta()
  {
      return $this->belongsTo('App\Models\ProfilPeserta', 'peserta_id');
  }
 
  public function pendampingPengganti()
  {
      return $this->belongsTo('App\Models\ProfilPendamping', 'pendamping_pengganti_id');
  }

  public function getKelompokSasaranActiveAttribute()
  {
    return $this->peserta ? $this->peserta->kelompok_sasaran : '';
  }

  public function getTglMendaftarAttribute()
  {
    return optional(optional($this->pesertaKelompokSasaran)->created_at)->format('d M Y H:i');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Pendamping SKPD');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Pendamping SKPD');
  }


  public function toArray()
  {
    $data = parent::toArray();
    // $data['pelatihan'] = $this->pelatihan ? $this->pelatihan->toArray():[];
    return $data;
  }
}