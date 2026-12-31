<?php

namespace App\Models;

use App\Http\Resources\KasatpelEventResource;
use App\Http\Resources\KasatpelInfoResource;
use Gate;
use App\Models\Skpd;
// use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use App\Http\Resources\PendampingEventResource;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class Events extends Model implements HasMedia
{
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'ref_events';
  protected $fillable = [
    'nama_event',
    'nama_penyelenggara',
    'pendaftaran_mulai',
    'pendaftaran_selesai',
    'jadwal_pelaksanaan_mulai',
    'jadwal_pelaksanaan_selesai',
    'lokasi',
    'deskripsi_event',
    'pembiayaan',
    'penanggung_jawab',
    'phone_penanggung_jawab',
    'jumlah_tenan',
    'jumlah_pengunjung',
    'jumlah_transaksi',
    'coverage_media',
    'kasatpel',
    'pendamping',
    'created_by',
    'updated_by',
    'is_validated',
    'validated_by',
    'catatan_validasi',
    'active',
    'jenis_pemasaran_id',
  ];

  protected $casts = [
    'active' => 'boolean',
  ];

  protected $hidden = [
    'media'
  ];

  protected $appends = [
    'can_view',
    'can_edit',
    'can_delete',
    'has_upload',
    // 'file_url',
    // 'file_name',
    // 'file_size',
    // 'file_viewer',
    'is_pendamping_event',
    'kuota_tenan_terpakai',
    'sisa_kuota_tenan',
    'sisa_tenan',
    'is_pendamping_event',
    'is_confirmed',
    'kasatpel_detail',
    'pendamping_detail',
    'penyelenggara_detail',
    'jumlah_peserta_event',
    'jumlah_peserta_lolos',
    'total_omset_event',
    'total_transaksi_event',
    'image_banner_path',
    'thumbnail_image_path',
    'image_banner',
    'has_image_banner',
    'original_image_banner',
    'nama_admin', //nama profil admin yg create event
    'nama_skpd',
    'total_omset_tervalidasi',
    'total_transaksi_tervalidasi',
    'can_input_indikator',
    'is_tugas',
    'jenis_pemasaran',
  ];

  public const CACHE_TAG = 'events';


  public function pesertas()
  {
    return $this->hasMany('App\Models\PesertaEvent', 'event_id', 'id');
  }

  public function stakeholders()
  {
    return $this->hasMany('App\Models\EventStakeholder', 'event_id', 'id');
  }

  public function createdBy()
  {
    return $this->belongsTo('App\Models\ProfilAdmin','created_by','nrk');
  }

  public function profilKasatpel()
  {
    return $this->belongsTo('App\Models\ProfilKasatpel','kasatpel','id');
  }

  public function getPenyelenggaraDetailAttribute()
  {
    $cek = Skpd::where('kode', $this->nama_penyelenggara)->first();
    return $cek;
  }

  public function getJenisPemasaranAttribute()
  {
    $jenis = GeneralReferensi::Select([
      'id',
      'nama',
    ])
      ->where('id', $this->jenis_pemasaran_id)
      ->where('ref_general.jenis_referensi', 13)->first();
    return $jenis;
  }


  public function getKasatpelDetailAttribute()
  {
    try {
      $cek = ProfilKasatpel::where('id', $this->kasatpel)->first();
    } catch (\Throwable $th) {
      $cek = null;
    }
    return $cek;
  }

  public function getNamaAdminAttribute()
  {
    return optional($this->createdBy)->nama;
  }

  public function getNamaSkpdAttribute()
  {
    return optional(optional($this->createdBy)->skpd)->nama;
  }

  public function getPendampingDetailAttribute()
  {
    // dd($this->pendamping);
    $pendamping = explode(',', $this->pendamping);
    $cek = ProfilPendamping::whereIn('id', $pendamping)->get();
    return PendampingEventResource::collection($cek);
  }

  public function getPendampingDinasDetailAttribute()
  {
    // dd($this->pendamping);
    $pendamping = explode(',', $this->pendamping);
    $cek = ProfilKasatpel::whereIn('id', $pendamping)->get();
    return KasatpelEventResource::collection($cek);
  }

  public function getIsPendampingEventAttribute()
  {
    if (isset(auth()->user()->profil->isTugas)) {
      return null;
      if (auth()->user()->profil->is_tugas == 2) {
        $data = explode(",", $this->pendamping);
        $profil_id = auth()->user()->profil_id;

        return in_array($profil_id, $data);
      } else {
        $data = explode(",", $this->pendamping);
        $profil_id = auth()->user()->profil_id;

        return in_array($profil_id, $data);
      }
    }
  }

  public function getIsConfirmedAttribute()
  {
    $skpd = auth()->user()->profil ? auth()->user()->profil->skpd->id : null;
    $cek = $this->stakeholders->where('stakeholder', $skpd)->first();
    return is_null($cek) ? false : ($cek->is_confirmed == 1 ? true : false);
  }

  public function getKasatpelIsTugas2Attribute()
  {
    $kasatpelIsTugas2 = explode(',', $this->pendamping);
    $cek = ProfilKasatpel::whereIn('id', $kasatpelIsTugas2)->get();
    return KasatpelInfoResource::collection($cek);
  }

  public function getKuotaTenanTerpakaiAttribute()
  {
    return $this->jumlah_tenan;
  }

  public function getJumlahPesertaEventAttribute()
  {
    // return $this->stakeholders->sum('jumlah_peserta_terinput');
    return $this->pesertas()->count();
  }

  public function getJumlahPesertaLolosAttribute()
  {
    // return $this->stakeholders->sum('jumlah_peserta_lolos');
    return $this->pesertas()->where('is_validated', 1)->count();
  }

  public function getTotalOmsetEventAttribute()
  {
    return $this->stakeholders->sum('total_omset');
  }

  public function getTotalTransaksiEventAttribute()
  {
    return $this->stakeholders->sum('total_transaksi');
  }

  public function getTotalOmsetTervalidasiAttribute()
  {
    // return $this->stakeholders->sum('total_omset_tervalidasi');
    $omset = $this->pesertas()->join('event_peserta_indikators', 'event_peserta_indikators.peserta_event_id', '=', 'peserta_events.id')
              ->where('event_peserta_indikators.is_validated',1);

    return $omset->sum('event_peserta_indikators.omset');
  }

  public function getTotalTransaksiTervalidasiAttribute()
  {
    $omset = $this->pesertas()->join('event_peserta_indikators', 'event_peserta_indikators.peserta_event_id', '=', 'peserta_events.id')
    ->where('peserta_events.is_validated', 1);
    return $omset->sum('event_peserta_indikators.jumlah_transaksi');
  }

  public function getSisaKuotaTenanAttribute()
  {
    return $this->jumlah_tenan - $this->kuota_tenan_terpakai;
  }

  public function getSisaTenanAttribute()
  {
    return $this->jumlah_tenan - $this->pesertas()->where('is_validated', 1)->count();
  }

  public function getCanViewAttribute()
  {
    return Gate::check('Manage Event SKPD');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Event SKPD');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Event SKPD');
  }

  public function scopeActives(Builder $query)
  {
    return $query->where('active', '=', true);
  }

  // Media
  public function getHasUploadAttribute()
  {
    return (bool) $this->getMedia('undangan event')->first();
  }

  public function getImageBannerPathAttribute()
  {
    if ($media = $this->getMedia('banner event')->first()) {
      return str_replace(storage_path() . '/app', '', $media->getPath());
    }
    return '/images/comingsoonbazar.jpg';
  }

  public function getThumbnailImagePathAttribute()
  {
    return image_template_url('small', $this->image_banner_path);
  }

  public function getImageBannerAttribute()
  {
    return image_template_url('large', $this->image_banner_path);
  }

  public function getOriginalImageBannerAttribute()
  {
    return image_template_url('original', $this->image_banner_path);
  }

  public function getHasImageBannerAttribute()
  {
    return (bool) $this->getMedia('banner event')->first();
  }

  public function getFileAttribute()
  {
    return $this->getMedia('undangan event')->first();
  }

  public function getFileUrlAttribute()
  {
    $media = $this->getMedia('undangan event')->first();
    $url = $media ? route('download.show',['media'=>$media->slug()]) : null;
    return $url;
    // return $media ? $media->getUrl() : null;
  }

  public function getFileNameAttribute()
  {
    $media = $this->getMedia('undangan event')->first();
    return $media ? $media->file_name : '';
  }

  public function getFileViewerAttribute()
  {
    $media = $this->getMedia('undangan event')->first();
    return $media ? $media->getViewer('95%','768', true) : '';
  }

  public function getFileSizeAttribute()
  {
    $media = $this->getMedia('undangan event')->first();
    return $media ? $media->size : 0;
  }

  public function getCanInputIndikatorAttribute()
  {
    if (auth()->user()->is_pendamping) {
      $event = $this->where('id', $this->id)->first();
      if ($event) {
        $data = explode(",", $event->pendamping);
        $profil_id = auth()->user()->profil_id;
        return in_array($profil_id, $data);
      }
      return false;
    }
    // else if(!this.$app.user.is_super_admin && this.$app.profil.skpd.is_skpd==1) {
    // else if(auth()->user()->is_kasatpel && auth()->user()->profil->is_tugas==2) {
    //   $event = $this->where('id', $this->id)->first();
    //   if ($event) {
    //     $data = explode(",", $event->pendamping);
    //     $profil_id = auth()->user()->profil_id;
    //     return in_array($profil_id, $data);
    //   }
    //   return false;
    // }
    return false;
  }

  public function getIsTugasAttribute()
  {
    if (!isset(auth()->user()->profil->is_tugas)) {
      return null;
    }
    elseif (auth()->user()->profil->is_tugas == 2) {
      $event = $this->where('id', $this->id)->first();
      if ($event) {
        $data = explode(",", $event->pendamping);
        $profil_id = auth()->user()->profil_id;
        return in_array($profil_id, $data);
      }
      return false;
    }

    // if (isset(auth()->user()->profil->isTugas)) {
    //   return null;
    //   if (auth()->user()->profil->is_tugas == 2) {
    //     $event = $this->where('id', $this->id)->first();
    //     if ($event) {
    //       $data = explode(",", $event->pendamping);
    //       $profil_id = auth()->user()->profil_id;
    //       return in_array($profil_id, $data);
    //     }
    //     return false;
    //   }
    // }

    return false;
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
