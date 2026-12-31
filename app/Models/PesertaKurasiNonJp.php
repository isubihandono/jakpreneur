<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class PesertaKurasiNonJp extends Model implements HasMedia
{
    use HasHashSlug;
    use HasMediaTrait;

    protected $table = "peserta_kurasi_non_jp";
    protected $fillable = [
        'id',
        'nik',
        'kk',
        'nama',
        'jenis_kelamin',
        'alamat',
        'kelurahan',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'jenis_usaha',
        'nama_komersil',
        'nama_lengkap_perusahaan',
        'nib',
        'modal_usaha',
        'alamat_usaha',
        'kabupaten_usaha',
        'kecamatan_usaha',
        'kelurahan_usaha',
        'nama_produk',
        'deskripsi_produk',
        'harga_produk',
        'status'
    ];

    protected $hidden = ['media'];

    protected $appends = [
        'has_upload'
        ,'foto_produk_path'
        ,'thumbnail_image_path'
        ,'foto_produk'
        ];
    
        public function getHasUploadAttribute()
    {
        return (bool) $this->getMedia('foto produk kurasi non jp')->first();
    }
    public function getFotoProdukPathAttribute()
    {
        if ($media = $this->getMedia('foto produk kurasi non jp')->first()) {
        return str_replace(storage_path() . '/app', '', $media->getPath());
        }
        return '/images/placeholder.png';
    }
    
        public function getThumbnailImagePathAttribute()
    {
        return image_template_url('small', $this->foto_produk_path);
    }
    
    public function getFotoProdukAttribute()
    {
        return image_template_url('large', $this->foto_produk_path);
    }
    
    public function getOriginalFotoProdukiAttribute()
    {
        return image_template_url('original', $this->foto_produk_path);
    }
    
    public function getHasImageFasilitasiAttribute()
    {
        return (bool) $this->getMedia('foto produk kurasi non jp')->first();
    }
}
