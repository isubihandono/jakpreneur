<?php

namespace App\Http\Controllers\Frontend;

use App\Models\ProdukUsaha;
use Illuminate\Http\Request;
use App\Http\Resources\ProdukUsahaResource;
use App\Http\Resources\ProdukUsahaSingleResource;
use App\Http\Controllers\Frontend\FrontendController;

class ProdukUsahaController extends FrontendController
{
  protected $katalog;

  public function __construct() {}

  public function all(Request $request)
  {
    $cache_key = 'fp-katus-produk-list-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [ProdukUsaha::CACHE_TAG];
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('limit') ? $request->limit : 12;
      $q = $request->has('q') ? '%' . $request->q . '%' : '';

      $sort = $request->sort;
      $query = ProdukUsaha::select([
        'produk_usaha.id',
        'produk_usaha.profil_usaha_id',
        'produk_usaha.nama_produk',
        'produk_usaha.harga_asli',
        'produk_usaha.harga_diskon',
        'produk_usaha.diskon_persen',
        'produk_usaha.diskon_is_manual',
        'produk_usaha.deskripsi',
        'produk_usaha.status'
      ])
      ->where('produk_usaha.harga_asli', '!=', '0')
      ->where('produk_usaha.harga_asli', '>', '1000')
      ->where('produk_usaha.harga_asli', '<', '1000000000')
      ->whereHas('foto', function ($q) {
        $q->where('verifikasi', 1);
        // $q->whereNotNull('filename');
      })
      ->whereNull('produk_usaha.diskon_persen');

      if ($sort == 'newest') {
        $query->orderBy('produk_usaha.updated_at', 'DESC');
      }
      if ($sort == 'oldest') {
        $query->orderBy('produk_usaha.updated_at', 'ASC');
      }
      if ($sort == 'low_price') {
        $query->orderBy('produk_usaha.harga_min', 'ASC');
      }
      if ($sort == 'high_price') {
        $query->orderBy('produk_usaha.harga_min', 'DESC');
      }

      return ProdukUsahaResource::collection($query->paginate($limit));
    });
    // return getqueries($query);
    // die();

    return $data;
  }

  public function single($slug, Request $request)
  {
    $query = ProdukUsaha::findBySlug($slug);
    return new ProdukUsahaSingleResource($query);
    // return Storage_path();

  }
}
