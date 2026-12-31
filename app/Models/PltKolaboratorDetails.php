<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;

class PltKolaboratorDetails extends Model
{
  use HasHashSlug;

  protected $table = 'pelatihan_kolaborator_details';

  protected $fillable = [
    'id',
    'pelatihan_kolaborator_id',
    'id_pelatihan_ksbb',
    'code',
    'type',
    'wilayah',
    'location_detail',
    'package_category',
    'package_content',
    'nama_penanggung_jawab', //pic
    'email',
    'phone',
    'instance',
    'mitra_kolaborator', //pic2_name
    'pelaksanaan_pelatihan',
    'url_address',
    'status',
    'poster',
    'document',
    'id_skpd',
    'ket_referensi',
    'desc_pelatihan',
    'create_pelatihan_at'
  ];

  public function pelatihanKolaborator()
  {
    return $this->hasOne('App\Models\PltKolaborator', 'pelatihan_kolaborator_id');
  }

}
