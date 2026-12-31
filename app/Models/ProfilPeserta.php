<?php

namespace App\Models;

use Gate;
use App\Models\Traits\HasHashSlug;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use App\Http\Resources\PesertaKelompokSasaranInfoResource;

class ProfilPeserta extends Model implements HasMedia
{
  use Notifiable;
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'profil_peserta';
  protected $fillable = [
    'registrasi_id',
    'nik',
    'kk',
    'email',  //map to user->email
    'ponsel', //map to user->ponsel
    'nama',   //map to user->name
    'jenis_kelamin',
    'tempat_lahir',
    'tgl_lahir',
    'agama',
    'status_kawin',
    'status_keluarga',
    'pendidikan',
    'pekerjaan',
    'kewarganegaraan',
    'alamat', //map to user->alamat
    'no_rt',
    'no_rw',
    'kelurahan',
    'kecamatan',
    'kabupaten',
    'provinsi',
    'kode_pos',
    'domisili_ktp',
    'domisili_alamat',
    'domisili_rt',
    'domisili_rw',
    'domisili_kelurahan',
    'domisili_kecamatan',
    'domisili_kabupaten',
    'domisili_provinsi',
    'domisili_kodepos',
    'filled',
    'active',
    'registered_by',
    'ktp_jakarta',
    'skpd_id',
    'is_have_usaha',
    'is_verified',
    'npwp',
    'disabilitas',
    'status_pengusaha'
  ];

  protected $dates = ['tgl_lahir'];

  protected $casts = [
    'jenis_kelamin' => 'integer',
    'filled' => 'boolean',
    'has_photo' => 'boolean',
    'active' => 'boolean',
    'domisili_ktp' => 'boolean',
    'is_have_usaha' => 'boolean',
    'ktp_jakarta' => 'boolean',
    'tgl_lahir' => 'date:d M Y',
  ];

  protected $hidden = [
    'kk'
  ];

  // protected $with = ['pelatihans'];

  protected $appends = [
    'has_photo',
    'photo_path',
    'thumbnail_photo_path',
    'photo',
    'can_view',
    'can_edit',
    'can_delete',
    'kelompok_sasaran',
    'kelompok_sasaran_active',
    'profil_kelompok_sasaran',
    'tahapan_peserta',
    'pelatihan_peserta',
    'login_terakhir',
    'is_pkt',
    'pelatihan_skpd_id',
    'pelatihan_skpd_kode',
    'has_profil_usaha'
  ];

  public const CACHE_TAG = 'peserta';

  //======================== RELATIONS ===========================

  public function users()
  {
    return $this->morphMany('App\Models\User', 'profil');
  }

  public function user()
  {
    return $this->belongsTo('App\Models\User', 'nik', 'username');
  }

  public function register()
  {
    return $this->belongsTo('App\Models\User', 'registered_by', 'username');
  }

  // relasi dengan v_peserta_pendamping
  public function pesertapendamping()
  {
    return $this->belongsTo('App\Models\ViewPesertaPendamping', 'nik', 'ktp_pemilik');
  }

  public function registrasi()
  {
    return $this->belongsTo('App\Models\PesertaRegistrasi', 'registrasi_id', 'id');
  }

  public function kelompokSasarans()
  {
    return $this->hasMany('App\Models\PesertaKelompokSasaran', 'peserta_id');
  }

  public function tahapans()
  {
    return $this->hasMany('App\Models\PesertaTahapan', 'peserta_id');
  }

  public function pelatihans()
  {
    return $this->hasMany('App\Models\PesertaPelatihan', 'peserta_id');
  }

  public function pelatihanAntrians()
  {
    return $this->hasMany('App\Models\PesertaPelatihanAntrian', 'peserta_id');
  }

  public function pendampingPeserta()
  {
    return $this->hasOne('App\Models\PendampingPeserta', 'peserta_id');
  }

  public function katalogs()
  {
    return $this->hasMany('App\Models\KatalogUsaha', 'peserta_id');
  }

  public function profilUsaha()
  {
    return $this->hasMany('App\Models\PesertaProfilUsaha', 'peserta_id');
  }

  public function berkas()
  {
    return $this->hasMany('App\Models\PesertaDokumen', 'peserta_id');
  }

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'skpd_id', 'id');
  }

  public function indikatorKeberhasilan()
  {
    return $this->hasMany('App\Models\PesertaIndikator', 'peserta_id', 'id');
  }

  public function eventPemasaran()
  {
    return $this->hasMany('App\Models\PesertaEvent', 'nik', 'nik');
  }

  public function pindahSkpd()
  {
    return $this->hasMany(PengajuanPindahSkpd::class, 'peserta_id');
  }

  public function pesertaIdentifikasi()
  {
    return $this->hasMany(IdentifikasiPeserta::class, 'peserta_id');
  }

  public function ref_provinsi()
  {
    if (!$this->ktp_jakarta) return $this->hasOne(Provinsi::class, 'id', 'provinsi');

    return $this->provinsi;
  }

  public function ref_kabupaten()
  {
    if (!$this->ktp_jakarta) return $this->hasOne(Kabupaten::class, 'id', 'kabupaten');

    return $this->kabupaten;
  }

  public function ref_kecamatan()
  {
    if (!$this->ktp_jakarta) return $this->hasOne(Kecamatan::class, 'id', 'kecamatan');

    return $this->kecamatan;
  }

  public function ref_kelurahan()
  {
    if (!$this->ktp_jakarta) return $this->hasOne(Kelurahan::class, 'id', 'kelurahan');

    return $this->kelurahan;
  }

  public function pesertaAktifHistory()
  {
    return $this->hasMany('App\Models\PesertaAktifHistory', 'peserta_id', 'id');
  }

  public function perizinan()
  {
    return $this->hasMany('App\Models\PesertaPerizinan', 'peserta_id');
  }

  public function perizinanPtsp()
  {
    return $this->hasMany('App\Models\PtspPerizinanNib', 'nik', 'nik');
  }

  public function ref_jenis_usaha()
  {
    return $this->hasMany('App\Models\JenisUsaha', 'id');
  }


  //======================= CUSTOM ATTRIBUTES ====================

  public function getKelompokSasaranAttribute()
  {
    //kelompok sasaran aktif
    $pks = $this->kelompokSasarans()->where('active', true)->first();
    if (!$pks) $pks = $this->kelompokSasarans()->orderBy('created_at', 'DESC')->first();
    return $pks ? $pks->kelompokSasaran->nama : '';
  }

  public function getKelompokSasaranActiveAttribute()
  {
    //kelompok sasaran aktif
    $pks = $this->kelompokSasarans()->where('active', true)->first();
    if (!$pks) $pks = $this->kelompokSasarans()->orderBy('created_at', 'DESC')->first();
    return $pks;
  }

  public function getProfilKelompokSasaranAttribute()
  {
    //kelompok sasaran aktif
    $pks = $this->kelompokSasarans()->where('active', true)->first();
    if (!$pks) $pks = $this->kelompokSasarans()->orderBy('created_at', 'DESC')->first();
    return $pks ? $pks->profil : '';
  }

  public function getPelatihanPesertaAttribute()
  {
    //pelatihan peserta yang sedang diikuti (belum divalidasi)
    // $item = $this->pelatihans()->where('status',"!=",'validasi_diterima')->first();
    // return $item ? $item->pelatihan->nama : '';
    $pks = $this->kelompokSasarans()->where('active', true)->orderBy('created_at', 'DESC')->first();
    if (!$pks) $pks = $this->kelompokSasarans()->orderBy('created_at', 'DESC')->first();
    $item = optional($pks)->pesertaPelatihan;
    return optional(optional($item)->pelatihan)->nama;
  }

  public function getTahapanPesertaAttribute()
  {
    //tahapan peserta yang sudah divalidasi/selesai
    $item = $this->tahapans()->where('status', 'tervalidasi')->orderBy('tahapan_id', 'desc')->first();
    if (!$item) $item = $this->tahapans()->orderBy('tahapan_id', 'desc')->first();
    return $item ? optional($item->tahapan)->nama : '';
  }

  public function getTahapanTerakhirAttribute()
  {
    //tahapan peserta terakhir tanpa melihat status validasi
    $item = $this->tahapans()->orderBy('created_at', 'desc')->first();
    if (!$item) $item = $this->tahapans()->orderBy('created_at', 'desc')->first();
    return $item ? optional($item->tahapan)->nama : '';
  }

  public function getLoginTerakhirAttribute()
  {
    $item = optional($this->user)->last_access_at;
    return $item ? $item->diffForHumans() : '';
  }

  public function getPendampingAttribute()
  {
    $pp = $this->pendampingPeserta;
    if ($pp && !empty($pp->pendamping_pengganti_id)) {
      return $pp->pengganti;
    }
    return $pp ? $pp->pendamping : null;
  }

  public function getCanViewAttribute()
  {
    //peserta tidak bisa diubah oleh admin hanya bisa diubah oleh peserta masing-masing
    return Gate::check('Manage Peserta Pendamping')
      || Gate::check('Lihat Peserta Pendamping')
      || Gate::check('Manage Peserta SKPD')
      || Gate::check('Lihat Peserta SKPD');
  }

  public function getCanEditAttribute()
  {
    //peserta tidak bisa diubah oleh admin hanya bisa diubah oleh peserta masing-masing
    return false;
    // return Gate::check('Manage Peserta');
  }

  public function getCanEditUserAttribute()
  {
    //peserta bisa diubah oleh admin skpd
    if (auth()->guest()) return false;
    return auth()->user()->isAdminSkpd();
  }

  public function getCanDeleteAttribute()
  {
    //peserta yg sudah diaftarkan tidak bisa dihapus hanya bisa dinonaktifkan
    if (auth()->guest()) return false;
    if (auth()->user()->isAdminSkpd()) {
      return false;
    } else {
      return Gate::check('Manage Peserta'); //superadmin atau global admin bisa hapus peserta
    }
  }

  public function getHasPhotoAttribute()
  {
    /* @var Media $media */
    return $this->user ? (bool)$this->user->getMedia('avatar image')->first() : false;
  }

  public function getPhotoPathAttribute()
  {
    $media = $this->user ? $this->user->avatar_image_path : null;

    return $media ? $media : '/images/avatar.png';
  }

  public function getThumbnailPhotoPathAttribute()
  {
    return image_template_url('small', $this->photo_path);
  }

  public function getPhotoAttribute()
  {
    if ($this->has_photo) {
      return image_template_url('medium', $this->photo_path);
    }

    $hash = md5($this->email);
    return '/assets/jakpreneur/img-avatar.png';
  }

  public function getIsPktAttribute()
  {
    $pks = $this->kelompokSasarans()->count();
    return $pks > 0;
  }

  public function getPelatihanSkpdIdAttribute()
  {
    // if (!optional(auth()->user()->profil)->skpd_id) {
    //   $peserta = ProfilPeserta::where('id', auth()->user()->profil->id)->with('pelatihans.pelatihan.skpd')->first();
    //   if ($peserta->pelatihans) {
    //     return $peserta->pelatihans[0]->pelatihan->skpd->id;
    //   }
    // }
    if (!$this->skpd_id) {
      $peserta = $this->with('pelatihans.pelatihan.skpd')->first();
      if ($peserta->pelatihans) {
        return $peserta->pelatihans[0]->pelatihan->skpd->id;
      }
    }
  }

  public function getPelatihanSkpdKodeAttribute()
  {
    // if (!optional(auth()->user()->profil)->skpd_id) {
    //   $peserta = ProfilPeserta::where('id', auth()->user()->profil->id)->with('pelatihans.pelatihan.skpd')->first();
    //   if ($peserta->pelatihans) {
    //     return $peserta->pelatihans[0]->pelatihan->skpd->kode_baru;
    //   }
    // }
    if (!$this->skpd_id) {
      $peserta = $this->with('pelatihans.pelatihan.skpd')->first();
      if ($peserta->pelatihans) {
        return $peserta->pelatihans[0]->pelatihan->skpd->kode_baru;
      }
    }
  }

  public function getHasProfilUsahaAttribute()
  {
    return $this->profilUsaha->count() > 0;
    // $has_profil_usaha = $this->profilUsaha->count();
    // return $has_profil_usaha;
  }

  //========================CUSTOM METHOD=======================

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  public function scopeInactives(Builder $query)
  {
    return $query->where('active', '=', false);
  }

  public static function boot()
  {
    parent::boot();

    //save user that create this model row
    static::creating(function (self $model) {
      $model->registered_by = auth()->check() ? auth()->user()->username : null;
    });

    static::saved(function (self $model) {
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG . $model->skpd_id)->flush();
    });

    // static::deleting(function (self $model) {
    static::deleted(function (self $model) {
      $model->registrasi()->delete();
      $model->user()->delete();
      //jika ada perubahan data maka cache di clear
      cache()->tags(self::CACHE_TAG)->flush();
      cache()->tags(self::CACHE_TAG . $model->skpd_id)->flush();
    });
  }

  public function toArray()
  {
    setlocale(LC_ALL, 'ID');
    $data = [
      'id' => $this->id,
      'slug_path' => $this->slug_path,
      'registrasi_id' => $this->registrasi_id,
      'nik' => $this->nik,
      'kk' => $this->kk,
      'email' => $this->email,
      'ponsel' => $this->ponsel,
      'nama' => $this->nama,
      'jenis_kelamin' => $this->jenis_kelamin,
      'tempat_lahir' => $this->tempat_lahir,
      'tgl_lahir' => optional($this->tgl_lahir)->formatLocalized('%d %B %Y'),
      'agama' => $this->agama,
      'status_kawin' => $this->status_kawin,
      'status_keluarga' => $this->status_keluarga,
      'pendidikan' => $this->pendidikan,
      'pekerjaan' => $this->pekerjaan,
      'kewarganegaraan' => $this->kewarganegaraan,
      'alamat' => $this->alamat,
      'no_rt' => $this->no_rt,
      'no_rw' => $this->no_rw,
      // 'kelurahan'=> $this->kelurahan,
      // 'kecamatan'=> $this->kecamatan,
      // 'kabupaten'=> $this->kabupaten,
      // 'provinsi'=> $this->provinsi,
      'kelurahan' => !$this->ktp_jakarta ? ($this->ref_kelurahan()->first() ? $this->ref_kelurahan()->first()->nama : $this->kelurahan) : $this->kelurahan,
      'kecamatan' => !$this->ktp_jakarta ? ($this->ref_kecamatan()->first() ? $this->ref_kecamatan()->first()->nama : $this->kecamatan) : $this->kecamatan,
      'kabupaten' => !$this->ktp_jakarta ? ($this->ref_kabupaten()->first() ? $this->ref_kabupaten()->first()->nama : $this->kabupaten) : $this->kabupaten,
      'provinsi' => !$this->ktp_jakarta ? ($this->ref_provinsi()->first() ? $this->ref_provinsi()->first()->nama : $this->provinsi) : $this->provinsi,
      'kode_pos' => $this->kode_pos,
      'domisili_ktp' => $this->domisili_ktp,
      'domisili_alamat' => $this->domisili_alamat,
      'domisili_rt' => $this->domisili_rt,
      'domisili_rw' => $this->domisili_rw,
      'domisili_kelurahan' => $this->domisili_kelurahan,
      'domisili_kecamatan' => $this->domisili_kecamatan,
      'domisili_kabupaten' => $this->domisili_kabupaten,
      'domisili_provinsi' => $this->domisili_provinsi,
      'domisili_kodepos' => $this->domisili_kodepos,
      'filled' => $this->filled,
      'active' => $this->active,
      'registered_by' => $this->registered_by,
      'has_photo' => $this->has_photo,
      'photo_path' => $this->photo_path,
      'thumbnail_photo_path' => $this->thumbnail_photo_path,
      'photo' => $this->photo,
      'is_pkt' => $this->is_pkt,
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_edit_user' => $this->can_edit_user,
      'can_delete' => $this->can_delete,
      'kelompok_sasaran' => $this->kelompok_sasaran,
      'profil_kelompok_sasaran' => $this->profil_kelompok_sasaran,
      'pelatihan_peserta' => $this->pelatihan_peserta,
      'tahapan_peserta' => $this->tahapan_peserta,
      // 'tahapan_terakhir'=> $this->tahapan_terakhir,
      'login_terakhir' => $this->login_terakhir,
      'ktp_jakarta' => $this->ktp_jakarta,
      'skpd_id' => $this->skpd_id,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      'has_profil_usaha' => $this->has_profil_usaha,
      'nama_usaha_peserta_profil' => $this->nama_usaha_peserta_profil,
      'is_have_usaha' => $this->is_have_usaha,
      'disabilitas' => $this->disabilitas,
      'status_pengusaha' => $this->status_pengusaha,
      'npwp' => $this->npwp,
    ];
    $pengguna = $this->user;
    $data['pengguna'] = $pengguna ? $pengguna->slug_path : null;
    $pks = $this->kelompokSasarans()->where('active', true)->first();
    if (!$pks) $pks = $this->kelompokSasarans()->orderBy('created_at', 'DESC')->first();
    // $data['pks'] = $pks;
    $data['pks'] = $pks ? new PesertaKelompokSasaranInfoResource($pks) : null;
    $data['skpd'] = $this->skpd;
    $data['tahapan_terakhir'] = optional($pks)->tahapan_terakhir;
    $data['urutan_tahapan'] = optional($pks)->urutan_tahapan;
    $data['urutan_tahapan_terakhir'] = optional($pks)->urutan_tahapan_terakhir;
    $data['pendamping'] = optional($pks)->pendamping;
    $data['indikator'] = [
      'omset_awal' => $this->indikatorKeberhasilan()->where('jenis_indikator', 'omset')->orderBy('created_at', 'ASC')->first(),
      'aset_awal' => $this->indikatorKeberhasilan()->where('jenis_indikator', 'aset')->orderBy('created_at', 'ASC')->first(),
      'tenaga_kerja' => $this->indikatorKeberhasilan()->where('jenis_indikator', 'tenaga_kerja')->orderBy('created_at', 'DESC')->first(),
      'omset_latest' => $this->indikatorKeberhasilan()->where('jenis_indikator', 'omset')->orderBy('created_at', 'DESC')->first(),
    ];
    $data['indikator_keberhasilan'] = $this->indikatorKeberhasilan;
    // $data['kasatpel'] = optional(optional($pks)->pendamping)->kasatpel;
    $kasatpel = optional(optional($pks)->pendamping)->kasatpel;
    
    if (optional($kasatpel)->sedang_digantikan) {
      $kasatpel = $kasatpel->plt;
      $kasatpel->nama = '(Plt.) ' . $kasatpel->nama;
    }
    // $data['profil_usaha'] = $this->profilUsaha;
    $data['kasatpel'] = $kasatpel;
    $data['pelatihan'] = optional($pks)->pesertaPelatihans;
    $creator = $this->register;
    $data['creator'] = $creator ? [
      'name' => $creator->name,
      'username' => $creator->username,
      'email' => $creator->email,
      'skpd' => $creator->profil ? $creator->profil->nama_skpd : null,
    ] : null;
    $data['peserta_pendamping'] = $this->pesertapendamping ? [
      'nama_kasatpel' => $this->pesertapendamping->nama_satpel,
      'skpd' => $this->pesertapendamping->opd_pembina
    ] : null;
    $data['periode'] = $pks ? $pks->periode : null;
    $data['last_perizinan'] = $this->perizinan()->where('peserta_id', $this->id)->orderBy('created_at', 'DESC')->first();
    $data['pindah_skpd'] = $this->pindahSkpd()->orderBy('created_at', 'DESC')->first();
    $data['perizinan_nib'] = $this->perizinanPtsp()->select('nib', 'tahun', 'npwp_perusahaan', 'nama_perusahaan', 'uraian_jenis_perusahaan', 'kbli')->where('nik', $this->nik)->orderBy('id', 'DESC')->first();
    return $data;
  }
}
