<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Gate;

class PendampingHistori extends Model
{
  use HasHashSlug;

  protected $table = 'pendamping_histori';
  protected $fillable = [
    'pendamping_id',
    'kasatpel_id',
    'tgl_mulai',
    'tgl_selesai',
    'kode_skpd',
    'keterangan',
    'inputer_id',
  ];

  protected $dates = [
    'tgl_mulai',
    'tgl_selesai',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'tgl_mulai' => 'date: d M Y',
    'tgl_selesai' => 'date: d M Y',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = [
    'can_edit',
    'can_delete',
    'slug_path',
    'periode',
    'nama_skpd',
    'nama_kasatpel',
  ];


  public function pendamping()
  {
    return $this->belongsTo('App\Models\ProfilPendamping', 'pendamping_id', 'id');
  }

  public function kasatpel()
  {
    return $this->belongsTo('App\Models\ProfilKasatpel', 'kasatpel_id', 'id');
  }

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'kode_skpd', 'kode');
  }

  public function inputBy()
  {
    return $this->belongsTo('App\Models\User', 'inputer_id', 'id');
  }

  public function penilaian()
  {
    return $this->hasMany('App\Models\PenilaianPendamping', 'histori_id');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Pendamping SKPD');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Pendamping SKPD');
  }

  public function getPeriodeAttribute()
  {
    return $this->tgl_mulai ? $this->tgl_mulai->year : null;
  }

  public function getNamaSkpdAttribute()
  {
    return $this->skpd ? $this->skpd->nama : '';
  }

  public function getNamaKasatpelAttribute()
  {
    return $this->kasatpel ? $this->kasatpel->nama : '';
  }

  public function toArray()
  {
    $pendamping = $this->pendamping;
    $kasatpel = $this->kasatpel;
    $input_by = $this->inputBy;
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'pendamping_id' => $this->pendamping_id,
      'kasatpel_id' => $this->kasatpel_id,
      'inputer_id' => $this->inputer_id,
      'pendamping' => $pendamping ? [
        'id' => $pendamping->id,
        'slug_path' => $pendamping->slug_path,
        'idphl' => $pendamping->idphl,
        'nama' => $pendamping->nama,
        'email' => $pendamping->email,
        'ponsel' => $pendamping->ponsel,
        'nama_skpd' => $pendamping->nama_skpd,
        'has_photo' => $pendamping->has_photo,
        'photo_path' => $pendamping->photo_path,
        'thumbnail_photo_path' => $pendamping->thumbnail_photo_path,
        'photo' => $pendamping->photo,
      ] : null,
      'kasatpel' => $kasatpel ? [
        'id' => $kasatpel->id,
        'slug_path' => $kasatpel->slug_path,
        'nrk' => $kasatpel->nrk,
        'nama' => $kasatpel->nama,
        'email' => $pendamping->email,
        'ponsel' => $pendamping->ponsel,
        'active' => $kasatpel->active,
        'jabatan' => $kasatpel->jabatan,
        'eselon' => $kasatpel->eselon,
        'pangkat' => $kasatpel->pangkat,
        'has_photo' => $kasatpel->has_photo,
        'photo_path' => $kasatpel->photo_path,
        'thumbnail_photo_path' => $kasatpel->thumbnail_photo_path,
        'photo' => $kasatpel->photo,
      ] : null,
      'tgl_mulai' => optional($this->tgl_mulai)->format('d M Y'),
      'tgl_selesai' => optional($this->tgl_selesai)->format('d M Y'),
      'kode_skpd' => $this->kode_skpd,
      'keterangan' => $this->keterangan,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'periode' => $this->periode,
      'nama_skpd' => $this->nama_skpd,
      'nama_kasatpel' => $this->nama_kasatpel,
      'input_by' => $input_by ? [
        'id' => $input_by->id,
        'slug_path' => $input_by->slug_path,
        'name' => $input_by->name,
        'username' => $input_by->username,
      ] : null,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'penilaian' => $this->penilaian,
    ];
    return $data;
  }
}
