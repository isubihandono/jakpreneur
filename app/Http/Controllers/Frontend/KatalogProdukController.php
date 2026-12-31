<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Tag;
use App\Models\Skpd;
use App\Models\User;
use App\Models\JenisUsaha;
use App\Models\KatalogUsaha;
use App\Models\ProdukUsaha;
use App\Models\V2\ProfilUsaha;
use Illuminate\Http\Request;
use App\Models\ProfilMulaiUsaha;
use App\Utils\RequestSearchQuery;
use App\Models\PesertaProfilUsaha;
use Illuminate\Support\Facades\DB;
use App\Models\ProfilMeningkatkanUsaha;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProdukUsahaResource;
use App\Http\Resources\ProdukUsahaSingleResource;
use App\Models\FotoProdukUsaha;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Resources\KatalogResource;
use App\Models\GeneralReferensi;
use App\Repositories\Contracts\KatalogUsahaRepository;
use App\Repositories\Contracts\UserProfilUsahaRepository;
use App\models\ProfilPeserta;

class KatalogProdukController extends FrontendController
{

  protected $katalog;


  public function __construct(UserProfilUsahaRepository $profilusaha)
  {


    $this->profilusaha = $profilusaha;
  }

  public function list(Request $request)
  {
    // return $request;
    $cache_key = 'fp-katus-list-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [KatalogUsaha::CACHE_TAG, JenisUsaha::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG, ProfilMulaiUsaha::CACHE_TAG, ProfilMeningkatkanUsaha::CACHE_TAG];

    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('limit') ? $request->limit : 12;
      $q = $request->has('q') ? '%' . $request->q . '%' : '';

      $category= '';
      if($request->has('category')) {
        $category = JenisUsaha::findBySlug($request->category);
      }

      $skpd = 'all';
      if ($request->has('skpd')) {
        $skpd = Skpd::findBySlug($request->skpd);
      }

      $usahaonline = 'all';
      if ($request->has('usahaonline')) {
        $usahaonline = GeneralReferensi::findBySlug($request->usahaonline);
      }

      $pemasaran = 'all';
      if ($request->has('pemasaran')) {
        $pemasaran = GeneralReferensi::where('code', $request->pemasaran)->first();
      }

      if ($request->has('usaha')) {
        $usaha = PesertaProfilUsaha::findBySlug($request->usaha);
      }

      $sort = $request->sort;
      $query = ProdukUsaha::with('foto')
      ->select([
        'users_profil_usaha.user_id',
        'users_profil_usaha.verifikasi',
        'users_profil_usaha.jenis_usaha',
        'users_profil_usaha.website_utama',
        'users_profil_usaha.ponsel',
        'users_profil_usaha.created_at',
        'users_profil_usaha.updated_at',
        'users_profil_usaha.provinsi',
        'users_profil_usaha.kabupaten',
        'users_profil_usaha.kecamatan',
        'users_profil_usaha.kelurahan',
        'users_profil_usaha.no_rw',
        'users_profil_usaha.no_rt',
        'users_profil_usaha.alamat_usaha',
        
        'produk_usaha.id',
        'produk_usaha.nama_produk',
        'produk_usaha.harga_diskon',
        'produk_usaha.diskon_persen',
        'produk_usaha.diskon_is_manual',
        'produk_usaha.deskripsi',
        'produk_usaha.harga_asli',
        'produk_usaha.profil_usaha_id',
        
        \DB::raw("case when users_profil_usaha.verifikasi = 1 then 1 else 0 end as published"),
        'users.active',
        'profil_peserta.skpd_id',
        'profil_peserta.nik',
        
        // 'foto_produk_usaha.filename',
        'users_reaktivasi.aktivasi_whatsapp'
        
      ])
      ->join('users_profil_usaha', 'produk_usaha.profil_usaha_id', 'users_profil_usaha.id')
      ->join('users', 'users.id', 'users_profil_usaha.user_id')
      ->join('profil_peserta', 'profil_peserta.id', 'users.profil_id')
      ->join('users_reaktivasi', 'users_reaktivasi.nik', 'users.username')
      // ->join('foto_produk_usaha', 'foto_produk_usaha.produk_usaha_id', 'produk_usaha.id')
      
      // ->Join('USERS_PROFIL_USAHA', 'produk_usaha.profil_usaha_id', 'users_profil_usaha.id')
      // ->join('users', 'users_profil_usaha.user_id', 'users.id')
      // ->join('profil_peserta', 'profil_peserta.id', 'users.profil_id')
      // ->join('users_reaktivasi', 'users_reaktivasi.user_id', 'users.id')
      // ->join('foto_produk_usaha', 'produk_usaha.id','foto_produk_usaha.produk_usaha_id')
      ->where('users_reaktivasi.aktivasi_whatsapp', '=', '1')
      ->whereNotNull('users_profil_usaha.verifikasi')
      // ->whereNotNull('foto_produk_usaha.filename')

        ->whereHas('foto', function ($q) {
          $q->whereNotNull('filename');
        })
        // ->whereHas('media', function ($q) {
        //   $q->where('collection_name', 'gambar produk');
        // })
        //return getQueries($query);
        //die();
        ->when(request('category') != 'all', function ($q) use ($category) {
          if ($category) {
            return $q->where('peserta_profil_usaha.jenis_usaha', $category->id);
          }

        })

        ->when(request('skpd') != 'all', function ($q) use ($skpd) {
          if ($skpd !== 'all') {
            $skpds = $this->mappingSkpd($skpd->kode);
            return $q->whereIn('profil_peserta.skpd_id', $skpds);
          }
        })

        ->when(($request->has('wilayah') && $request->wilayah != 'all'), function ($wilayah) use ($request) {
            return $wilayah->leftJoin('ref_skpd', 'ref_skpd.id', 'profil_peserta.skpd_id')
            ->where('ref_skpd.wilayah', $request->wilayah);
        })
        ->where('produk_usaha.harga_asli', '>', '1000')
        // ->where('produk_usaha.harga_asli', '<', '1000000000')
     //   ->whereNotNull('foto_produk_usaha.harga_min')
        ->where('users.active', true)
        ->whereNull('produk_usaha.diskon_persen');
        
        if(($request->has('usahaonline') && $request->usahaonline != 'all')) {
          $query = $query->leftJoin('link_pemasaran_usaha', 'link_pemasaran_usaha.profil_usaha_id', 'peserta_profil_usaha.id')
            ->where('link_pemasaran_usaha.jenis', $usahaonline->id);
        }

        if($request->has('usaha')) {
          $query = $query->where('peserta_profil_usaha.id', $usaha->id);
        }

        //  return getQueries($query);
          //  die();
        if(($request->has('pemasaran') && $request->pemasaran != 'all')) {
          $query = $query->leftJoin('link_pemasaran_usaha', 'link_pemasaran_usaha.profil_usaha_id', 'peserta_profil_usaha.id')
            ->where('katalog_usaha.kategori_pemasaran', 'like', '%'.$pemasaran->id.'%')
            ->groupBy([
              // 'foto_produk_usaha.filename',
              'katalog_usaha.id',
              'katalog_usaha.peserta_id',
              'katalog_usaha.peserta_kelompok_sasaran_id',
              'katalog_usaha.nama_produk',
              'katalog_usaha.harga_diskon',
              'katalog_usaha.fielddiskon',
              'katalog_usaha.diskon',
              'katalog_usaha.alamat',
              'katalog_usaha.website',
              'katalog_usaha.telp',
              'katalog_usaha.harga_min',
              'katalog_usaha.harga_max',
              'katalog_usaha.published',
              'katalog_usaha.active',
              'katalog_usaha.created_at',
              'katalog_usaha.updated_at',
              'katalog_usaha.profil_usaha_id',
              'katalog_usaha.kategori_pemasaran',
              'peserta_profil_usaha.provinsi_id',
              'peserta_profil_usaha.kabupaten_id',
              'peserta_profil_usaha.kecamatan_id',
              'peserta_profil_usaha.kelurahan_id',
              'profil_peserta.skpd_id',
            ]);
        }

      if (!empty($request->q)) {
        $query = $query->where(function($wh) use ($q) {
          return $wh->where('produk_usaha.nama_produk', 'LIKE', $q)
            ->orWhere('users_profil_usaha.nama_komersil', 'LIKE', $q);

        });
      }

      if ($sort == 'newest') {
        $query->orderBy('produk_usaha.updated_at', 'DESC');
      }

      if ($sort == 'oldest') {
        $query->orderBy('produk_usaha.updated_at', 'ASC');
      }
      if ($sort == 'low_price') {
        $query->orderBy('produk_usaha.harga_asli', 'ASC');
      }
      if ($sort == 'high_price') {
        $query->orderBy('produk_usaha.harga_asli', 'DESC');
      }
      if ($sort == 'verified') {
        $query->orderBy('published', 'DESC');
      }

    return ProductResource::collection($query->paginate($limit));
    });
//  return getqueries($query);
//       die();
    return $data;
  }

  public function getIdLama($slug, $with_sudin = false)
  {
    $skpd = Skpd::findBySlug($slug);
    if ($with_sudin) {
      $sudin = $this->getSudin($skpd->id);
    }

    if ($skpd) {
      $skpd_lama = array_map('trim', explode(",", $skpd->kode_lama));
      $skpd_lama = Skpd::whereIn('kode', $skpd_lama)->get()->pluck('id');
    }
    $skpd_id = collect([$skpd->id]);
    $skpd_merge = $skpd_id->merge($skpd_lama);
    if ($with_sudin) {
      return $sudin->merge($skpd_merge);
    }
    return $skpd_merge;
  }

  public function getSudin($skpd)
  {
    $sudin = DB::connection(config('database.replica'))
    ->table('ref_skpd')->where('id_induk', $skpd)->get()->pluck('id');
    if ($sudin) {
      $sudin_id = DB::connection(config('database.replica'))
        ->table('ref_skpd')->where('id_induk', $skpd)->get()->pluck('kode_lama');
      $sudin_lama = DB::connection(config('database.replica'))
        ->table('ref_skpd')->whereIn('kode', $sudin_id)->get()->pluck('id');
    }

    return $sudin->merge($sudin_lama);
  }

  public function katalogListSkpd($skpd, Request $request)
  {
    $cache_key = 'fp-katus-skpd-list-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [KatalogUsaha::CACHE_TAG, JenisUsaha::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG, ProfilMulaiUsaha::CACHE_TAG, ProfilMeningkatkanUsaha::CACHE_TAG];
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $skpd) {
      $limit = $request->has('limit') ? $request->limit : 12;
      $q = $request->has('q') ? '%' . $request->q . '%' : '';
      $category = $request->has('category') && is_numeric($request->category) ? DB::connection(config('database.replica'))->table('ref_jenis_usaha')->where('id', $request->category)->first() : '';
      $skpd_merge = $this->getIdLama($skpd, true)->unique();

      $sort = $request->sort;
      $query = $this->katalog->select([
        'katalog_usaha.id',
        'katalog_usaha.peserta_id',
        'katalog_usaha.peserta_kelompok_sasaran_id',
        'katalog_usaha.nama_produk',
        'katalog_usaha.harga_diskon',
        'katalog_usaha.fielddiskon',
        'katalog_usaha.diskon',
        'katalog_usaha.alamat',
        'katalog_usaha.website',
        'katalog_usaha.telp',
        'katalog_usaha.harga_min',
        'katalog_usaha.harga_max',
        'katalog_usaha.keterangan',
        'katalog_usaha.published',
        'katalog_usaha.active',
        'katalog_usaha.created_at',
        'katalog_usaha.updated_at',
        'katalog_usaha.profil_usaha_id',
        'peserta_profil_usaha.provinsi_id',
        'peserta_profil_usaha.kabupaten_id',
        'peserta_profil_usaha.kecamatan_id',
        'peserta_profil_usaha.kelurahan_id',
        'profil_peserta.skpd_id',
      ])
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', 'katalog_usaha.peserta_kelompok_sasaran_id')
        ->leftJoin('peserta_profil_usaha', 'peserta_profil_usaha.id', 'katalog_usaha.profil_usaha_id')
        ->join('profil_peserta', 'profil_peserta.id', 'peserta_kelompok_sasaran.peserta_id')
        ->whereHas('media', function ($q) {
          $q->where('collection_name', 'gambar produk');
        })
        ->when(request('category') != 'all', function ($q) use ($category, $skpd_merge) {
          if ($category) {
            return $q->where('peserta_profil_usaha.jenis_usaha', $category->id);
          }
        })
        ->where(function ($q) use ($skpd_merge, $request) {
          $query = $q->whereIn('profil_peserta.skpd_id', $skpd_merge);
          if ($request->has('skpd')) {
            $ukpd_merge = $this->getIdLama($request->skpd, false);
            $query = $query->whereIn('profil_peserta.skpd_id', $ukpd_merge);
          }

          return $query;
        })
        ->whereNotNull('katalog_usaha.harga_min')
        ->where('katalog_usaha.active', true);

      if (!empty($q)) $query->where('katalog_usaha.nama_produk', 'LIKE', $q)
        ->orWhere('peserta_profil_usaha.nama_usaha', 'LIKE', $q);

      if ($sort == 'newest') {
        $query->orderBy('katalog_usaha.updated_at', 'DESC');
      }
      if ($sort == 'oldest') {
        $query->orderBy('katalog_usaha.updated_at', 'ASC');
      }
      if ($sort == 'low_price') {
        $query->orderBy('katalog_usaha.harga_min', 'ASC');
      }
      if ($sort == 'high_price') {
        $query->orderBy('katalog_usaha.harga_min', 'DESC');
      }

      return ProductResource::collection($query->paginate($limit));
    });

    return $data;
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->katalog
      ->select([
        'id',
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'nama_produk',
        'alamat',
        'website',
        'telp',
        'harga_min',
        'harga_max',
        'keterangan',
        'active',
        'created_at',
        'updated_at',
      ])
      ->actives()
      ->where("nama_produk", 'like', "%$query%");

    return [
      'items' => $cari->get(),
    ];
  }

  /**
   * Show the application dashboard.
   *
   * @param Request $request
   *
   * @throws \Exception
   *
   * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Symfony\Component\HttpFoundation\BinaryFileResponse
   */
  public function search(Request $request)
  {
    $query = $this->katalog
      ->query()
      ->actives();

    $requestSearchQuery = new RequestSearchQuery($request, $query, ['nama_produk', 'alamat']);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama_produk',
          'alamat',
          'website',
          'telp',
          'harga_min',
          'harga_max',
          'keterangan',
          'active',
        ],
        [
          'Nama Produk',
          'Alamat Usaha',
          'Website',
          'Telepon',
          'Harga Minimum',
          'Harga Maksimum',
          'Keterangan',
          'Aktif',
        ],
        'katalog'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'peserta_id',
      'peserta_kelompok_sasaran_id',
      'nama_produk',
      'alamat',
      'website',
      'telp',
      'harga_min',
      'harga_max',
      'keterangan',
      'active',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param KatalogUsaha $katalog
   *
   * @return KatalogUsaha
   */

   // public function show($profilusaha)
  // {
  //   // return $profilusaha;
  //   $data = KatalogUsaha::findBySlug($profilusaha);
  //   return $data;

  //   return new KatalogResource($data);

  //   // return KatalogUsaha::findBySlug($katalog);
  // }

  public function show($slug, Request $request)
  {
    
    $query = ProdukUsaha::findBySlug($slug);

    return new ProdukUsahaSingleResource($query);
   // return $query;
  }

}
