<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class PenilaianPendamping extends Model
{
  use HasHashSlug;

  protected $table = 'penilaian_pendamping';
  protected $fillable = [
    'pendamping_id',
    'pertanyaan_id',
    'histori_id',
    'nilai',
    'catatan',
    'penilai_id',
  ];

  protected $appends = [
    'can_edit',
    'can_delete',
  ];


  public function pendamping()
  {
      return $this->belongsTo('App\Models\ProfilPendamping','pendamping_id');
  }

  public function pertanyaan()
  {
      return $this->belongsTo('App\Models\PenilaianPertanyaan','pertanyaan_id');
  }

  public function histori()
  {
      return $this->belongsTo('App\Models\PendampingHistori','histori_id');
  }

  public function penilai()
  {
      return $this->belongsTo('App\Models\User', 'penilai_id');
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
    // $data = parent::toArray();
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'pendamping_id' => $this->pendamping_id,
      'pertanyaan_id' => $this->pertanyaan_id,
      'histori_id' => $this->histori_id,
      'nilai' => $this->nilai,
      'catatan' => $this->catatan,
      'penilai_id' => $this->penilai_id,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
    ];
    $pertanyaan = $this->pertanyaan;
    $data['pertanyaan'] = $pertanyaan ? $pertanyaan:null;
    $p = $this->pendamping;
    $data['pendamping'] = $p ? [
      'id'=>$p->id,
      'idphl'=>$p->idphl,
      'slug_path'=>$p->slug_path,
      'nama'=>$p->nama,
      'has_photo'=>$p->has_photo,
      'photo_path'=>$p->photo_path,
      'thumbnail_photo_path'=>$p->thumbnail_photo_path,
      'photo'=>$p->photo,
      'nama_skpd'=>$p->nama_skpd,
      'kode_skpd'=>$p->kode_skpd,
    ]:null;
    $h = $this->histori;
    $data['histori'] = $h ? [
      'id'=>$h->id,
      'slug_path'=>$h->slug_path,
      'periode'=>$h->periode,
      'tgl_mulai'=>$h->tgl_mulai,
      'tgl_selesai'=>$h->tgl_selesai,
      'kode_skpd'=>$h->kode_skpd,
      'nama_skpd'=>$h->nama_skpd,
    ]:null;
    $in = $this->penilai;
    $data['penilai'] = $in ? [
      'id'=> $in->id,
      'slug_path'=> $in->slug_path,
      'name'=> $in->name,
    ]:null;

    return $data;
  }
}
