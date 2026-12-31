<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use App\Models\V2\ProfilUsaha;
use Carbon\Carbon;
use Gate;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class MonitoringBantuanUsaha extends Model implements HasMedia
{

  use HasHashSlug, HasMediaTrait;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'monitoring_bantuan_usaha';


    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
      'bantuan_usaha_id'
      ,'peserta_bantuan_usaha_id'
      ,'nama_petugas'
      ,'ponsel_petugas'
      ,'unit_kerja'
      ,'gelombang_monitoring'
      ,'tanggal_kunjungan'
      ,'kode_barang'
      ,'jumlah'
      ,'created_by'
      ,'status_barang'
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
      'can_view'
      ,'can_edit'
      ,'can_delete'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = ['media'];


    public function getPesertaBantuanUsahaAttribute()
    {
      $peserta = PesertaBantuanUsaha::where('id', $this->peserta_bantuan_usaha_id)->first();
      return $peserta;

    }
    public function getUserAttribute()
    {
      return User::where('username', $this->peserta_bantuan_usaha->nik)->first();
    }
    public function getProfilUsahaAttribute()
    {
      return ProfilUsaha::where('user_id', $this->user->id)->first();
    }

    public function getBantuanUsahaAttribute()
    {
      return bantuanUsaha::where('id', $this->bantuan_usaha_id)->first();
    }

    public function getJenisBantuanAttribute()
    {
      return GeneralReferensi::where('id', $this->bantuan_usaha->jenis_barang)->first();
    }

    public function getBarangAttribute()
    {
      return barang::where('bantuan_usaha_id', $this->bantuan_usaha_id)->first();
    }

    public function getCanViewAttribute()
    {
      return Gate::check('Manage Monitoring Bantuan Usaha');
    }
    public function getCanEditAttribute()
    {
      return Gate::check('Manage Monitoring Bantuan Usaha');
    }
    public function getCanDeleteAttribute()
    {
      return Gate::check('Manage Monitoring Bantuan Usaha');
    }

      public function getHasImageMonitoringAttribute()
      {
        return (bool)$this->getMedia('foto monitoring')->first();
      }

      public function getImageMonitoringPathAttribute()
      {
        if ($media = $this->getMedia('foto monitoring')->first()) {
          return str_replace(storage_path() . '/app', '', $media->getPath());
        }

        return '/images/placeholder.png';
      }

      public function getThumbnailImagePathAttribute()
      {
        return image_template_url('medium', $this->image_monitoring_path);
      }

      public function getImageAttribute()
      {
        return image_template_url('foto monitoring', $this->image_monitoring_path);
      }

      public function getOriginalImageAttribute()
      {
        return image_template_url('original', $this->image_monitoring_path);
      }
}