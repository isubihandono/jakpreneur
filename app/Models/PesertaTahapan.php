<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PesertaTahapan extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_tahapan';
  protected $fillable = [
    'peserta_id',
    'peserta_kelompok_sasaran_id',
    'tahapan_id', //harus sesuai dengan ref_kelompok_sasaran_tahapan yg dipilih peserta tersebut
    'active', //true jika tahapan sudah dimulai (default), false jika sudah selesai/tidak diteruskan
    'status', //status tiap tahapan:  persiapan: dalam proses/belum diverifikas, terverifikasi, tervalidasi
    'status_verifikasi',  //belum: belum diverifikasi, (verifikasi_diterima, verifikasi_ditolak):status->terverifikasi
    'status_validasi',  //belum: belum divalidasi, (validasi_diterima, validasi_ditolak):status->tervalidasi
    'selesai',  //true user menyatakan tahapan ini sudah selesai (active di set false)
    'tgl_verifikasi',
    'catatan_verifikasi',
    'verified_by',
    'tgl_validasi',
    'catatan_validasi',
    'validated_by',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'active' => 'boolean',
    'tgl_verifikasi' => 'datetime:d M Y H:i',
    'tgl_validasi' => 'datetime:d M Y H:i',
  ];

  protected $dates = [
    'tgl_verifikasi',
    'tgl_validasi',
  ];
  protected $appends = ['can_edit', 'can_delete'];

  public const CACHE_TAG = 'peserta-tahapan';


  public function profilPeserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta', 'peserta_id');
  }

  public function pesertaKelompokSasaran()
  {
    return $this->belongsTo('App\Models\PesertaKelompokSasaran', 'peserta_kelompok_sasaran_id');
  }

  public function kelompokSasaran()
  {
    return $this->belongsToMany('App\Models\KelompokSasaran', 'peserta_kelompok_sasaran', 'peserta_id', 'kelompok_sasaran_id');
  }

  public function pendampingPeserta()
  {
      return $this->hasOne('App\Models\PendampingPeserta', 'peserta_id','peserta_id');
  }

  public function tahapan()
  {
    return $this->belongsTo('App\Models\Tahapan', 'tahapan_id');
  }

  public function realisasi()
  {
    return $this->hasMany('App\Models\PesertaRealisasiTahapan', 'peserta_tahapan_id');
  }

  public function verifikator()
  {
    return $this->belongsTo('App\Models\User', 'verified_by');
  }

  public function validator()
  {
    return $this->belongsTo('App\Models\User', 'validated_by');
  }

  // public function verifikasi()
  // {
  //   return $this->hasMany('App\Models\PesertaVerifikasiTahapan', 'peserta_tahapan_id');
  // }

  // public function validasi()
  // {
  //   return $this->hasMany('App\Models\PesertaValidasiTahapan', 'peserta_tahapan_id');
  // }


  /**
   * hanya peserta masing-masing yg bisa edit kelompok sasaran
   *
   * @return void
   */
  public function getCanEditAttribute()
  {
    if (auth()->guest()) return false;
    return Gate::check('Manage Peserta') || auth()->user()->peserta_id == $this->peserta_id;
  }

  /**
   * yang bisa hapus hanya admin
   *
   * @return void
   */
  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Peserta');
  }

  public function getKelompokSasaranAttribute()
  {
    $pks = optional($this->pesertaKelompokSasaran)->kelompokSasaran;
    return $pks ? $pks : null;
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function toArray()
  {
    // $data = parent::toArray();
    $pendamping = optional($this->pesertaKelompokSasaran)->pendamping;
    $kasatpel = optional($pendamping)->kasatpel;
    if (optional($kasatpel)->sedang_digantikan) {
      $kasatpel = $kasatpel->plt;
      $kasatpel->nama = '(Plt.) '. $kasatpel->nama;
    }
    $validator = optional($this->validator)->profil;
    $verifikator = optional($this->verifikator)->profil;
    $pelatihan = optional($this->pesertaKelompokSasaran)->pesertaPelatihans;
    $pelatihan_kolaborasi = optional($this->pesertaKelompokSasaran)->pesertaPelatihanKolabs;
    $data = [
      'id' => $this->id,
      'peserta_id' => $this->peserta_id,
      'peserta_kelompok_sasaran_id' => $this->peserta_kelompok_sasaran_id,
      'tahapan_id' => $this->tahapan_id,
      'active' => $this->active,
      'status' => $this->status,
      'status_verifikasi' => $this->status_verifikasi,
      'status_validasi' => $this->status_validasi,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'slug_path' => $this->slug_path,
      'selesai' => $this->selesai,
      'tgl_verifikasi' => optional($this->tgl_verifikasi)->format('d M Y H:i'),
      'catatan_verifikasi' => $this->catatan_verifikasi,
      'verified_by' => $this->verified_by,
      'tgl_validasi' => optional($this->tgl_validasi)->format('d M Y H:i'),
      'catatan_validasi' => $this->catatan_validasi,
      'validated_by' => $this->validated_by,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'created_at_original' => optional($this->created_at)->format('Y-m-d H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'verifikator' => $verifikator ? [
        'id' => $verifikator->id,
        'slug_path' => $verifikator->slug_path,
        'idphl' => $verifikator->idphl,
        'nama' => $verifikator->nama,
        'email' => $verifikator->email,
        'ponsel' => $verifikator->ponsel,
      ] : [],
      'validator' => $validator ? [
        'id' => $validator->id,
        'slug_path' => $validator->slug_path,
        'nrk' => $validator->nrk,
        'nama' => $validator->nama,
        'email' => $validator->email,
        'ponsel' => $validator->ponsel,
      ] : [],
      'pendamping' => $pendamping ? [
        'id' => $pendamping->id,
        'slug_path' => $pendamping->slug_path,
        'idphl' => $pendamping->idphl,
        'nama' => $pendamping->nama,
        'email' => $pendamping->email,
        'ponsel' => $pendamping->ponsel,
      ] : [],
      'kasatpel' => $kasatpel ? [
        'id' => $kasatpel->id,
        'slug_path' => $kasatpel->slug_path,
        'nrk' => $kasatpel->nrk,
        'nama' => $kasatpel->nama,
        'email' => $kasatpel->email,
        'ponsel' => $kasatpel->ponsel,
      ] : [],
      'peserta' => $this->profilPeserta ? [
        'id' => $this->profilPeserta->id,
        'slug_path' => $this->profilPeserta->slug_path,
        'nik' => $this->profilPeserta->nik,
        'nama' => $this->profilPeserta->nama,
        'email' => $this->profilPeserta->email,
        'ponsel' => $this->profilPeserta->ponsel,
        'alamat' => $this->profilPeserta->alamat,
        'kecamatan' => $this->profilPeserta->kecamatan,
      ] : [],
      'kelompok_sasaran' => $this->pesertaKelompokSasaran ? [
        'id' => $this->pesertaKelompokSasaran->id,
        'slug_path' => $this->pesertaKelompokSasaran->slug_path,
        'periode' => $this->pesertaKelompokSasaran->periode,
        'active' => $this->pesertaKelompokSasaran->active,
        'status' => $this->pesertaKelompokSasaran->status,
        'nama' => optional($this->pesertaKelompokSasaran->kelompokSasaran)->nama,
        'keterangan' => optional($this->pesertaKelompokSasaran->kelompokSasaran)->keterangan,
      ] : [],
    ];
    $data['tahapan'] = $this->tahapan ? $this->tahapan->toArray() : [];
    $data['pelatihan'] = $pelatihan ? [
      'pelatihan'=>$pelatihan->pelatihan,
      'angkatan'=>$pelatihan->angkatan
    ] : null;
    $data['pelatihan_kolaborasi'] = $pelatihan_kolaborasi ? $pelatihan_kolaborasi : null;
    $aktifitas = $this->realisasi ? $this->realisasi->map(function($item) {
      $baru = [
        'rencana'=>$item->rencana,
        'realisasi'=>$item->realisasi,
        'status'=>$item->status, //Belum Mulai, Berproses, Selesai (selesai->true)
        'keterangan'=>$item->keterangan,
        'selesai'=>$item->selesai,
        'nama_aktifitas'=>$item->nama_aktifitas,
        'penjelasan'=>$item->penjelasan, //penjelasan dari aktifitas
      ];
      return $baru;
    }) : null;
    $data['aktifitas'] = $aktifitas;

    return $data;
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
    });
  }
}
