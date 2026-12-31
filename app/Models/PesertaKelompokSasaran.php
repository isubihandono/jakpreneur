<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PesertaKelompokSasaran extends Model
{
  use HasHashSlug;

  protected $table = 'peserta_kelompok_sasaran';
  protected $fillable = [
    'peserta_id',
    'kelompok_sasaran_id',
    'periode',  //tahun ikut program tersebut
    'active', //hanya satu yang aktif untuk tiap peserta
    'status', //status kepesertaan di tiap program yg diikuti. ongoing (active: true), suspended (active: false), canceled (active: false), done (active: false)
    'profil_id',
    'profil_type',
    'pendamping_id',  //fk profil_pendamping
    'pendamping_pengganti_id',  //fk pendamping_pengganti
    'kasatpel_id',  //fk profil_kasatpel
    'kasatpel_pengganti_id',    //fk kasatpel_pengganti
    'created_at',
    'updated_at'
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'active' => 'boolean',
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */
  protected $appends = ['can_edit', 'can_delete'];

  public const CACHE_TAG = 'pks';

  public function profilPeserta()
  {
    return $this->belongsTo('App\Models\ProfilPeserta', 'peserta_id');
  }

  public function pendamping()
  {
    return $this->belongsTo('App\Models\ProfilPendamping', 'pendamping_id');
  }

  public function kasatpel()
  {
    return $this->belongsTo('App\Models\ProfilKasatpel', 'kasatpel_id');
  }

  public function kelompokSasaran()
  {
    return $this->belongsTo('App\Models\KelompokSasaran', 'kelompok_sasaran_id');
  }

  public function profil()
  {
    return $this->morphTo();
  }

  public function pesertaTahapans()
  {
    return $this->hasMany('App\Models\PesertaTahapan', 'peserta_kelompok_sasaran_id');
  }

  public function pesertaPelatihans() //satu peserta hanya boleh satu pelatihan
  {
    return $this->hasOne('App\Models\PesertaPelatihan', 'peserta_kelompok_sasaran_id');
  }

  public function pesertaPelatihanKolabs() //satu peserta hanya boleh satu pelatihan kolab
  {
    return $this->hasMany('App\Models\PesertaPltKolaborator', 'peserta_id', 'peserta_id');
  }

  public function gantiKelompokSasaran()
  {
    return $this->hasOne('App\Models\GantiKelompokSasaran', 'pks_id');
  }

  public function pesertaPelatihanAntrians() //satu peserta hanya boleh satu pelatihan
  {
    return $this->hasOne('App\Models\PesertaPelatihanAntrian', 'peserta_kelompok_sasaran_id');
  }

  public function perizinan()
  {
    return $this->hasMany('App\Models\PesertaPerizinan', 'peserta_kelompok_sasaran_id');
  }

  public function pemasaran()
  {
    return $this->hasMany('App\Models\PesertaPemasaran', 'peserta_kelompok_sasaran_id');
  }

  public function keuangan()
  {
    return $this->hasMany('App\Models\PesertaLaporanKeuangan', 'peserta_kelompok_sasaran_id');
  }

  public function pemodalan()
  {
    return $this->hasMany('App\Models\PesertaPemodalan', 'peserta_kelompok_sasaran_id');
  }

  public function katalog()
  {
    return $this->hasMany('App\Models\KatalogUsaha', 'peserta_kelompok_sasaran_id');
  }

  public function pesertaIndikators()
  {
    return $this->hasMany('App\Models\PesertaIndikator', 'peserta_id');
  }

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
   * yang bisa dihapus hanya yg statusnya canceled
   *
   * @return void
   */
  public function getCanDeleteAttribute()
  {
    if (auth()->guest()) return false;
    return Gate::check('Manage Peserta') || (auth()->user()->peserta_id == $this->peserta_id && $this->status == 'canceled');
  }

  public function getTahapanTerakhirAttribute()
  {
    $tahapan = $this->pesertaTahapans()->orderBy('created_at','desc')->first();
    return $tahapan ? optional(optional($tahapan)->tahapan)->nama : '';
  }

  public function getUrutanTahapanAttribute()
  {
    $tahapan = $this->pesertaTahapans()->where('status', 'tervalidasi')->orderBy('tahapan_id','desc')->first();
    return $tahapan ? optional(optional($tahapan)->tahapan)->urutan : '';
  }

  public function getUrutanTahapanTerakhirAttribute()
  {
    $tahapan = $this->pesertaTahapans()->orderBy('tahapan_id','desc')->first();
    return $tahapan ? optional(optional($tahapan)->tahapan)->urutan : '';
  }

  public function getIsGantiKelompokSasaranAttribute()
  {
    return $this->gantiKelompokSasaran ? true : false;
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopeInactives(Builder $query)
  {
    return $query->where('active', '=', false);
  }

  public function scopeOngoing(Builder $query)
  {
    return $query->where('status', '=', 'ongoing'); //masih dalam proses
  }

  public function scopeSuspended(Builder $query)
  {
    return $query->where('status', '=', 'suspended'); //dihentikan sementara karena suatu hal
  }

  public function scopeCanceled(Builder $query)
  {
    return $query->where('status', '=', 'canceled');  //dibatalkan oleh peserta atau oleh admin
  }

  public function scopeDone(Builder $query)
  {
    return $query->where('status', '=', 'done');  //sudah selesai
  }

  public function toArray()
  {
    // $data = parent::toArray();
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'peserta_id' => $this->peserta_id,
      'kelompok_sasaran_id' => $this->kelompok_sasaran_id,
      'periode' => $this->periode,
      'active' => $this->active,
      'status' => $this->status,
      'profil_id' => $this->profil_id,
      'profil_type' => $this->profil_type,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
      'tahapan_terakhir' => $this->tahapan_terakhir,
      'urutan_tahapan' => $this->urutan_tahapan,
      'urutan_tahapan_terakhir' => $this->urutan_tahapan_terakhir,
      'is_ganti_kelompok_sasaran' => $this->is_ganti_kelompok_sasaran,
      'pendamping_id'=>$this->pendamping_id,
      'pendamping_pengganti_id'=>$this->pendamping_pengganti_id,
      'kasatpel_id'=> optional($this->pendamping)->kasatpel_id,
      'kasatpel_pengganti_id'=>$this->kasatpel_pengganti_id,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    $data['profil'] = $this->profil ? $this->profil->toArray() : [];
    $data['kelompok_sasaran'] = $this->kelompokSasaran ? $this->kelompokSasaran->toArray() : [];
    $data['peserta_tahapan'] = $this->pesertaTahapans ? $this->pesertaTahapans->toArray() : [];
    $data['pendamping'] = optional($this->pendamping)->toArray();
    $kasatpel = optional($this->pendamping)->kasatpel;
    if (optional($kasatpel)->sedang_digantikan) {
      $kasatpel = $kasatpel->plt;
      $kasatpel->nama = '(Plt.) '. $kasatpel->nama;
    }
    // $data['kasatpel'] = optional(optional($this->pendamping)->kasatpel)->toArray();
    $data['kasatpel'] =optional($kasatpel)->toArray();
    $data['pelatihan'] = optional($this->pesertaPelatihans)->toArray(); //satu peserta kelompok sasaran hanya boleh ikut satu pelatihan
    $data['pelatihan_kolaborator'] = optional($this->pesertaPelatihanKolabs)->toArray(); //satu peserta kelompok sasaran hanya boleh ikut satu pelatihan kolabs
    $data['pelatihan_antrian'] = optional($this->pesertaPelatihanAntrians)->toArray(); //satu peserta kelompok sasaran hanya boleh ikut satu antrian pelatihan
    $data['perizinan'] = optional($this->perizinan)->toArray();
    $data['ganti_kelompok_sasaran'] = optional($this->gantiKelompokSasaran)->toArray();
    // set status perkawinan untuk keperluan pemodalan bank DKI (default Belum Kawin)
    $statusPerkawinan = $this->profilPeserta ? $this->profilPeserta->status_kawin : 'Belum Kawin';
    $dataStatusPerkawinan = setStatusPerkawinan($statusPerkawinan);

    // set agama untuk keperluan pemodalan bank DKI
    $agamaPeserta = $this->profilPeserta ? $this->profilPeserta->agama : null;
    $dataAgama = setAgamaPeserta($agamaPeserta);

    $data['peserta'] = $this->profilPeserta ? [
      'id' => $this->profilPeserta->id,
      'slug_path' => $this->profilPeserta->slug_path,
      'ktp_jakarta' => $this->profilPeserta->ktp_jakarta,
      'skpd_id' => $this->profilPeserta->skpd_id,
      'nama' => $this->profilPeserta->nama,
      'nik' => $this->profilPeserta->nik,
      'email' => $this->profilPeserta->email,
      'ponsel' => $this->profilPeserta->ponsel,
      'alamat' => $this->profilPeserta->alamat,
      'kecamatan' => $this->profilPeserta->kecamatan,
      'photo' => $this->profilPeserta->photo,
      'status_kawin' => $this->profilPeserta->status_kawin,
      'skpd' => $this->profilPeserta->skpd,
      'tempat_lahir' => $this->profilPeserta->tempat_lahir,
      'tgl_lahir' => $this->profilPeserta->tgl_lahir,
      'jenis_kelamin' => $this->profilPeserta->jenis_kelamin == 1 ? ['id' => 1, 'label' => 'Laki-laki'] : ['id' => 2, 'label' => 'Perempuan'], // 1 L; 2 P
      'tempat_lahir' => $this->profilPeserta->tempat_lahir,
      'tgl_lahir' => optional($this->profilPeserta->tgl_lahir)->formatLocalized('%d %B %Y'),
      'agama' => $dataAgama,
      'status_perkawinan' => $dataStatusPerkawinan,
      'can_view' => $this->profilPeserta->can_view,
      'can_edit' => $this->profilPeserta->can_edit,
      'can_delete' => $this->profilPeserta->can_delete,
      'created_at' => $this->profilPeserta->created_at->format('d M Y H:i'),
      'npwp' => $this->profilPeserta->npwp,
    ] : null;
    return $data;
  }

  public static function boot()
  {
    parent::boot();

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->pendamping_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->pendamping_pengganti_id)->flush();
    });

    static::deleted(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG.$model->pendamping_id)->flush();
      cache()->tags(self::CACHE_TAG.$model->pendamping_pengganti_id)->flush();
    });

    static::deleting(function (self $model) {
      $model->perizinan()->delete();
      $model->pemasaran()->delete();
      $model->keuangan()->delete();
      $model->pemodalan()->delete();
      $model->katalog()->delete();

      $model->pesertaTahapans()->delete();
      $model->pesertaPelatihans()->delete();
    });

  }
}
