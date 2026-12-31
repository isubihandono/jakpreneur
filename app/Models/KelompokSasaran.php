<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class KelompokSasaran extends Model
{
  use HasHashSlug;

  protected $table = 'ref_kelompok_sasaran';
  protected $fillable = [
    'nama',
    'jenis_profil',
    'keterangan',
    'active',
    'verifikator',
    'pelatihan_dokumen_id',
  ];

  // protected $dates = ['tgl_validasi'];
  // protected $with = ['tahapans'];

  protected $casts = [
    'active' => 'boolean',
  ];

  protected $appends = ['can_edit', 'can_delete'];


  public function tahapans()
  {
    return $this->belongsToMany('App\Models\Tahapan', 'ref_kelompok_sasaran_tahapan', 'kelompok_sasaran_id', 'tahapan_id');
  }

  public function pelatihans()
  {
    return $this->belongsToMany('App\Models\Pelatihan', 'ref_kelompok_sasaran_pelatihan', 'kelompok_sasaran_id', 'pelatihan_id');
  }

  public function aktifitas()
  {
      return $this->hasMany('App\Models\KelompokSasaranAktifitas', 'kelompok_sasaran_id');
  }

  public function ceklisDokumen()
  {
    return $this->belongsTo('App\Models\PelatihanDokumen','pelatihan_dokumen_id');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Referensi');
  }

  public function getCanDeleteAttribute()
  {
    if (in_array($this->id,config('pkt.kelompok_sasaran'))) return false;
    return Gate::check('Manage Referensi');
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function toArray()
  {
    $data = parent::toArray();
    $tahapans = [];
    $tahapan = [];
    if ($this->tahapans) {
      $that = $this;
      $tahapans = $this->tahapans->map(function($item) use ($that){
        $aktifitas = $that->aktifitas()->where('tahapan_id',$item->id)->count();  //KelompokSasaranAktifitas
        $kelompok_sasaran_aktifitas = $that->aktifitas()->where('tahapan_id',$item->id)->orderBy('urutan','asc')->get();
        // $ta = $item->aktifitas()->orderBy('urutan','asc')->get();
        $ta = $kelompok_sasaran_aktifitas ? $kelompok_sasaran_aktifitas->map(function($d) {
          return $d->aktifitas; //AktifitasTahapan
        }):null;
        $tahapan_aktifitas = $ta ? $ta->map(function($itm){
          return [
            'urutan'=>$itm->urutan,
            'nama'=>$itm->nama,
            'keterangan'=>$itm->keterangan,
            'active'=>$itm->active,
            'can_edit'=>$itm->can_edit,
            'can_delete'=>$itm->can_delete,
            'urutan_slug'=>$itm->urutan_slug,
          ];
        }):null;
        return [
          'id'=>$item->id,
          'slug_path'=>$item->slug_path,
          'urutan'=>$item->urutan,
          'nama'=>$item->nama,
          'aktifitas'=>$aktifitas,
          'tahapan_aktifitas'=>$tahapan_aktifitas
        ];
      });
      $tahapan = $this->tahapans->pluck('id')->toArray();
    }
    $data['tahapans'] = $tahapans;
    $data['tahapan'] = $tahapan;
    $data['dokumen'] = $this->ceklisDokumen;
    return $data;
  }
}
