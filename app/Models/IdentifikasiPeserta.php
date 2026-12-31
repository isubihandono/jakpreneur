<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class IdentifikasiPeserta extends Model implements HasMedia
{
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'peserta_identifikasi';
  protected $fillable = [
    'pendamping_id',
    'peserta_id',
    'usaha_operasional',
    'profil_usaha_id',
    'jk_pangsa_pasar',
    'usia_pangsa_pasar',
    'ekomoni_pangsa_pasar',
    'izin_edar_produk',
    'laporan_keuangan',
    'laporan_keuangan_digunakan',
    'regist_eorder',
    'akun_eorder',
    'jml_produk_eorder',
    'join_kios',
    'alamat_kios',
    'fasilitas',
    'detail_fasilitas',
    'pemodalan',
    'nama_pemodalan',
    'jumlah_dana',
    'platform_tambahan',
    'peralatan_usaha',
    'kesimpulan',
    'rekomen_pelatihan',
    'rekomen_perizinan',
    'rekomen_pemasaran',
    'pelaporan_keuangan',
    'saran_pemodalan',
    'use_app_pkt',
    'open_app_pkt', // 1 = 1 hari, 2 = 1 minggu, 3 = 1 bulan, 4 = 1 tahun
    'kendala',
    'kendala_pengoprasian',
    'saran_pengembangan_app',
  ];

  // protected $appends = [
  //   'can_edit',
  //   'can_delete',
  // ];

  // protected $casts = [
  //   'active' => 'boolean',
  //   'jenis_referensi' => 'integer',
  // ];

  // public function scopeActives(Builder $query)
  // {
  //   return $query->where('active', '=', true);
  // }

  // public function getCanEditAttribute()
  // {
  //   return Gate::check('Manage Referensi');
  // }

  // public function getCanDeleteAttribute()
  // {
  //   return Gate::check('Manage Referensi');
  // }

}
