<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Gate;

class RekrutmenSeleksi extends Model implements HasMedia
{
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'rekrutmen_seleksi';
  protected $fillable = [
    'kode_skpd',
    'nama',
    'isi',
    'keterangan',
    'tgl_published',
    'tgl_unpublished',
    'published',
    'publisher_id',
    'catatan',
  ];

  protected $dates = [
    'tgl_published',
    'tgl_unpublished',
  ];

  protected $casts = [
    'published' => 'boolean',
  ];

  protected $with = [
    'skpd',
    // 'tahapan',
  ];

  protected $appends = [
    'nama_skpd',
    'slug_path',
    'can_edit',
    'can_delete',
    'can_publish',
    'has_upload',
    'file',
    'file_url',
    'file_name',
    'file_size',
    'file_viewer',
    // 'has_tahapan',
    // 'ada_partisipan',
    // 'status_registrasi',
    // 'ditampilkan',
    // 'tahapan_aktif'
  ];

  //========================RELATIONS===========================
  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'kode_skpd', 'kode');
  }

  public function tahapan()
  {
    return $this->hasMany('App\Models\RekrutmenTahapan', 'seleksi_id', 'id');
  }

  public function publisher()
  {
    return $this->belongsTo('App\Models\User', 'publisher_id', 'id');
  }

  //===================CUSTOM ATTRIBUTES=====================
  public function getHasTahapanAttribute()
  {
    return count($this->tahapan) > 0;
  }

  //hanya administrator/superadmin yang bisa publish pengumuman rekrutmen
  public function getCanPublishAttribute()
  {
    return Gate::check('Manage Rekrutmen Pendamping');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Rekrutmen Pendamping SKPD');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Rekrutmen Pendamping SKPD');
  }

  public function getHasUploadAttribute()
  {
    return (bool) $this->getMedia('pengumuman rekrutmen')->first();
  }

  public function getFileAttribute()
  {
    return $this->getMedia('pengumuman rekrutmen')->first();
  }

  public function getNamaSkpdAttribute()
  {
    return optional($this->skpd)->nama;
  }

  public function getFileUrlAttribute()
  {

    $media = $this->getMedia('pengumuman rekrutmen')->first();
    $url = $media ? route('download.show', ['media' => $media->slug()]) : null;
    return $url;
    // return $media ? $media->getUrl() : null;
  }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('pengumuman rekrutmen')->first();
    return $media ? $media->file_name : '';
  }

  public function getFileViewerAttribute()
  {
    $media = $this->getMedia('pengumuman rekrutmen')->first();
    return $media ? $media->getViewer('95%', '768', true) : '';
  }

  public function getFileSizeAttribute()
  {
    $media = $this->getMedia('pengumuman rekrutmen')->first();
    return $media ? $media->size : 0;
  }

  public function getDitampilkanAttribute()
  {
    $now = \Carbon\Carbon::now();
    if (!$this->published) return false;
    if (empty($this->tgl_published)) return true; //jika tgl published tidak diinput maka tampilkan saja
    if ($this->tgl_published->gt($now) || (!empty($this->tgl_published) && $this->tgl_unpublished->lt($now))) return false;

    return true;
  }

  //jika sudah ada partisipan maka tidak bisa di nonaktifkan (published=false)
  public function getAdaPartisipanAttribute()
  {
    $tahapan = $this->tahapan;
    $partisipan = 0;
    $tahapan->each(function ($t) use (&$partisipan) {
      $partisipan = $partisipan + $t->partisipan->count();
    });
    return $partisipan > 0;
  }

  //registrasi dinyatakan dibuka jika tahapan awal seleksi masih aktif
  public function getStatusRegistrasiAttribute()
  {
    $tahapan = $this->tahapan()->orderBy('urutan', 'ASC')->first();
    if (empty($tahapan)) return 'Tutup';  //tidak ada tahapan seleksi
    if ($tahapan->aktif) return 'Buka'; //jika tahapan pertama masih aktif berarti pendaftaran masih buka
    return 'Tutup';
  }

  //tahapan seleksi aktif saat ini
  public function getTahapanAktifAttribute()
  {
    $tahapan = $this->tahapan()->orderBy('urutan', 'asc')->get();
    if (empty($tahapan)) return null;  //tidak ada tahapan seleksi
    $aktif = $tahapan->first(function ($item) {
      return $item->aktif;
    });
    if (!empty($aktif)) return $aktif;

    //jika tidak ada yang aktif maka  ambil tahapan terakhir yang sudah upload pengumuman
    $aktif = $tahapan->last(function ($item) {
      return $item->has_upload;
    });

    if (empty($aktif))  //jika tidak ada yang aktif maka  ambil tahapan pertama yang belum upload pengumuman
    {
      $aktif = $tahapan->first(function ($item) {
        return !$item->has_upload;
      });
    }
    return $aktif;
  }

  //==================CUSTOM METHODS=====================

  public function scopePublish(Builder $query)
  {
    return $query->where('published', '=', true);
  }

  public function toArray()
  {
    // $data = parent::toArray();
    $data['id'] = $this->id;
    $data['slug_path'] = $this->slug_path;
    $data['kode_skpd'] = $this->kode_skpd;
    $data['nama'] = $this->nama;
    $data['isi'] = $this->isi;
    $data['keterangan'] = $this->keterangan;
    $data['tgl_published'] = optional($this->tgl_published)->format('d-m-Y H:i');
    $data['tgl_unpublished'] = optional($this->tgl_unpublished)->format('d-m-Y H:i');
    $data['created_at'] = optional($this->created_at)->format('d M Y H:i');
    $data['updated_at'] = optional($this->updated_at)->format('d M Y H:i');
    $data['published'] = $this->published;
    $pub = $this->publisher;
    $data['publisher'] = $pub ? [
      'id' => $pub->id,
      'slug_path' => $pub->slug_path,
      'name' => $pub->name,
      'username' => $pub->username,
      'alamat' => $pub->alamat,
      'email' => $pub->email,
      'ponsel' => $pub->ponsel,
      'has_avatar_image' => $pub->has_avatar_image,
      'avatar_image_path' => $pub->avatar_image_path,
      'thumbnail_avatar_path' => $pub->thumbnail_avatar_path,
      'avatar' => $pub->avatar,
      'is_kasatpel' => $pub->is_kasatpel,
      'is_pendamping' => $pub->is_pendamping,
      'is_admin_skpd' => $pub->is_admin_skpd,
      'is_peserta' => $pub->is_peserta,
      'is_super_admin' => $pub->is_super_admin,
    ] : null;
    $data['catatan'] = $this->catatan;
    $data['nama_skpd'] = $this->nama_skpd;
    $data['can_edit'] = $this->can_edit;
    $data['can_delete'] = $this->can_delete;
    $data['can_publish'] = $this->can_publish;
    $data['has_upload'] = $this->has_upload;
    // // $data['file'] = $this->file;
    $data['file_url'] = $this->file_url;
    $data['file_name'] = $this->file_name;
    $data['file_size'] = $this->file_size;
    $data['file_viewer'] = $this->file_viewer;

    $data['skpd'] = $this->skpd ? [
      'id'=>$this->skpd->id,
      'kode'=>$this->skpd->kode,
      'nama'=>$this->skpd->nama,
    ] : null;

    $tahapan = $this->tahapan;
    $data['tahapan'] = $tahapan ? $tahapan->map(function ($item) {
      // return $item->toArray();
      return [
        'id' => $item->id,
        'seleksi_id' => $item->seleksi_id,
        'tahapan_seleksi_id' => $item->tahapan_seleksi_id,
        'keterangan' => $item->keterangan,
        'tgl_mulai' => $item->tgl_mulai->format('Y-m-d H:i:s'),
        'tgl_selesai' => $item->tgl_selesai->format('Y-m-d H:i:s'),
        'tgl_pengumuman' => $item->tgl_pengumuman->format('Y-m-d H:i:s'),
        'urutan' => $item->urutan,
        'nama' => $item->nama,
        'can_edit' => $item->can_edit,
        'can_delete' => $item->can_delete,
        'has_upload' => $item->has_upload,
        // 'file' => $item->file,
        'file_url' => $item->file_url,
        'file_name' => $item->file_name,
        'file_size' => $item->file_size,
        'file_viewer' => $item->file_viewer,
        'jumlah_partisipan' => $item->jumlah_partisipan,
        'jumlah_lulus' => $item->jumlah_lulus,
        'aktif' => $item->aktif,
      ];
    }) : null;
    $data['has_tahapan'] = $this->has_tahapan;
    $data['ada_partisipan'] = $this->ada_partisipan;
    $data['status_registrasi'] = $this->status_registrasi;
    $data['ditampilkan'] = $this->ditampilkan;
    $ta = $this->tahapan_aktif;
    $data['tahapan_aktif'] = $ta ? [
      'id' => $ta->id,
      'nama' => $ta->nama,
      'slug_path' => $ta->slug_path,
      'keterangan' => $ta->keterangan,
      'tgl_mulai' => $ta->tgl_mulai,
      'tgl_selesai' => $ta->tgl_selesai,
      'tgl_pengumuman' => $ta->tgl_pengumuman,
      'urutan' => $ta->urutan,
      'has_upload' => $ta->has_upload,
      'file_url' => $ta->file_url,
      'file_name' => $ta->file_name,
      'file_size' => $ta->file_size,
      'jumlah_partisipan' => $ta->jumlah_partisipan,
      'jumlah_lulus' => $ta->jumlah_lulus,
    ] : null;
    return $data;
  }
}
