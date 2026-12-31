<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Auth\Access\Gate;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PasarJaya extends Model
{
    use HasHashSlug;
    use HasMediaTrait;

    public const CACHE_TAG = 'close-loop';

    protected $table = 'pasarjaya_cl';
    protected $fillable = [
      'id',
      'ktp',
      'nama_anggota',
      'toko',
      'kode_material',
      'material',
      'bulan',
      'tanggal',
      'tahun',
      'qty',
      'satuan',
      'debit',
      'cash',
      'harga_normal',
      'diskon',
      'harga_transaksi'
    ];
  protected $appends = [
    'can_view',
    'can_edit',
    'can_delete',
  ];

  protected $casts = [
    'ktp' => 'integer',
  ];

  public function getCanViewAttribute()
  {
    return Gate::check('Manage Closeloop');
  }

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Closeloop');
  }

  public function getCanDeleteAttribute()
  {
    return Gate::check('Manage Closeloop');
  }
  public function toArray()
  {
    $data = [
      'id' => $this->id,
      'ktp' => $this->ktp,
      'nama_anggota' => $this->nama_anggota,
      'toko' => $this->toko,
      'material' => $this->material,
      'bulan' => $this->bulan,
      'tanggal' => $this->tanggal,
      'tahun' => $this->tahun,
      'qty' => $this->qty,
      'satuan' => $this->satuan,
      'debit' => $this->debit,
      'cash' => $this->cash,

    ];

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
