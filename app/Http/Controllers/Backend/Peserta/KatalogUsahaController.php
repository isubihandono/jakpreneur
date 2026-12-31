<?php

namespace App\Http\Controllers\Backend\Peserta;
use App\Models\KatalogUsaha;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Utils\RequestSearchQuery;
use App\Models\PesertaProfilUsaha;
use Illuminate\Support\Facades\Log;
use App\Models\PesertaKelompokSasaran;
use App\Http\Resources\KatalogResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\NewProductResource;
use App\Http\Resources\VerifikasiProductResource;
use App\Http\Controllers\Backend\BackendController;
use App\Models\ProdukUsaha;
use App\Repositories\Contracts\KatalogUsahaRepository;

class KatalogUsahaController extends BackendController
{
  /**
   * @var KatalogUsahaRepository
   */
  protected $katalog_usaha;

  /**
   * Create a new controller instance.
   *
   * @param KatalogUsahaRepository $katalog_usaha
   */
  public function __construct(KatalogUsahaRepository $katalog_usaha)
  {
    $this->katalog_usaha = $katalog_usaha;
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->katalog_usaha->select(['id', 'nama', 'keterangan'])->actives();
    return $query->orderBy('created_at', 'desc')->limit($limit)->get();
  }

  public function searchAll($pks=null, Request $request)
  {
    $query = $request->get('q');

    //PINDAH KE TABEL PRODUK USAHA
    // $cari = $this->katalog_usaha
    //   ->select([
    //     'id',
    //     'peserta_id',
    //     'peserta_kelompok_sasaran_id',
    //     'nama_produk',
    //     'alamat',
    //     'website',
    //     'telp',
    //     'harga_min',
    //     'harga_max',
    //     'keterangan',
    //     'active',
    //     'created_at',
    //     'updated_at',
    //     'profil_usaha_id',
    //   ])
    //   ->actives()
    //   ->where("nama_produk", 'like', "%$query%");
    
    // AMBIL DATA DARI TABEL PRODUK USAHA

    $cari = ProdukUsaha::query()
    ->select([
      'NAMA_PRODUK',
      'HARGA_ASLI',
      'NAMA_LENGKAP_PERUSAHAAN',
      'DESKRIPSI',
      \DB::raw('(select MAX(FILENAME) from FOTO_PRODUK_USAHA where PRODUK_USAHA_ID = PRODUK_USAHA.ID ) AS foto')
    ]);

    $cari = $cari
    ->join('users_profil_usaha','users_profil_usaha.id','=','produk_usaha.profil_usaha_id')
    ->join('users','users.id','=','users_profil_usaha.user_id');
      
    $pks = $pks ? PesertaKelompokSasaran::findBySlug($pks) : null;
    if ($pks)
    {
      $cari = $cari->where('users.profil_id',$pks->peserta_id);
    }
    if ($request->has('limit'))
    {
      $cari = $cari->limit($request->limit);
    }

    //$cari = $cari->get();
    // return getQueries($cari);
    // die();
    //return ProdukUsahaResource::collection($cari);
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
  public function search($pks, Request $request)
  {
    $pks = PesertaKelompokSasaran::findBySlug($pks);
    if (!$pks) {
      throw new GeneralException('Parameter Peserta Kelompok Sasaran tidak ada/tidak ditemukan.');
    }

    $query = $this->katalog_usaha
      ->query()
      ->where('peserta_id', auth()->user()->profil->id)
      ->where('peserta_kelompok_sasaran_id', $pks->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query);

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
        'katalog_usaha'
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
      'provinsi_id',
      'kabupaten_id',
      'kecamatan_id',
      'kelurahan_id'
    ]);
  }

  public function searchByProfilUsaha($profil_usaha, Request $request)
  {
    $profil_usaha = PesertaProfilUsaha::findBySlug($profil_usaha);
    if (!$profil_usaha) {
      throw new GeneralException('Parameter Profil Usaha tidak ada/tidak ditemukan.');
    }

    $query = $this->katalog_usaha
      ->query()
      // ->where('peserta_id', auth()->user()->profil->id)
      ->where('profil_usaha_id', $profil_usaha->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama_produk',
      'harga_min',
      'alamat',
      'keterangan'
    ]);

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
          'active'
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
        'katalog_usaha'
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
      'profil_usaha_id',
      'diskon',
      'fielddiskon',
      'published',
      'harga_diskon',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param KatalogUsaha $katalog_usaha
   *
   * @return KatalogUsaha
   */
  // public function show($slug, Request $request)
  // {
  //   // return KatalogUsaha::findBySlug($katalog);
    
  //   $query = ProdukUsaha::findBySlug($slug);

  //   return new KatalogResource($query);
  // }

  public function show($slug, Request $request)
  {

    $query = ProdukUsaha::findBySlug($slug);
    return new KatalogResource($query);
    // return $query;
  }

  /**
   * @param StoreKatalogUsahaRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');

    $request->merge([
      'provinsi_id' => $request->provinsi['id'],
      'kabupaten_id' => $request->kabupaten['id'],
      'kecamatan_id' => $request->kecamatan['id'],
      'kelurahan_id' => $request->kelurahan['id']
    ]);

    $katalog_usaha = $this->katalog_usaha->make(
      $request->only(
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
        'provinsi_id',
        'kabupaten_id',
        'kecamatan_id',
        'kelurahan_id'
      )
    );

    // dd($request->input());
    $saved = $this->katalog_usaha->save($katalog_usaha, $request->input(), $request->file('gambar_produk'), $request->file('kartu_nama'));

    return $saved ? $this->redirectResponse($request, 'Katalog Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Katalog Usaha GAGAL disimpan!', 'error');
  }

  public function storeV2(Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');
    if($request->from_pendaftaran) {
      $file = $request->file('katalog_usaha')['foto_produk'];
      $input = new Request($request->katalog_usaha);
      $peserta = ProfilPeserta::findBySlug($input->peserta_id);
      $input->merge([
        'profil_usaha_id' => $request->profil_usaha_id,
        'peserta_kelompok_sasaran_id' => $request->peserta_kelompok_sasaran_id,
        'peserta_id' => $peserta->id
      ]);
    }
    else {
      $file = $request->file('foto_produk');
      $input = $request;
    }

    $request->merge(['kategori_pemasaran' => $request->isKategoriPemasaran]);

    $katalog_usaha = $this->katalog_usaha->make(
      $input->only(
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'nama_produk',
        'harga_min',
        'keterangan',
        'active',
        'profil_usaha_id',
        'harga_diskon',
        'fielddiskon',
        'diskon',
        'kategori_pemasaran'
      )
    );

    $map = collect($file)->map(function($row){
      $size = [];
      $size = $row['file']->getSize();
      return $size;
    });

    $free_space = disk_free_space(Storage::disk('media')->path('/'));

    if ($map->sum() > $free_space ) {
      Log::error("Katalog Usaha GAGAL disimpan!, Disk Full");
      return $this->redirectResponse($input, 'Katalog Usaha GAGAL disimpan!', 'error', 507);
    }

    $saved = $this->katalog_usaha->saveV2($katalog_usaha, $input->input(), $file);
    return $saved ? $this->redirectResponse($input, 'Katalog Usaha BERHASIL disimpan.')
      : $this->redirectResponse($input, 'Katalog Usaha GAGAL disimpan!', 'error');
  }

  /**
   * @param KatalogUsaha              $katalog_usaha
   * @param UpdateKatalogUsahaRequest $request
   *
   * @return mixed
   */
  public function update($katalog_usaha, Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');
    $katalog_usaha = KatalogUsaha::findBySlug($katalog_usaha);

    if ($request->has('gambarProduk')) {  //needed for pkt mobile
      $request->merge(['gambar' => (array) json_decode($request->gambarProduk)]);
    }

    $request->merge([
      'provinsi_id' => $request->provinsi['id'],
      'kabupaten_id' => $request->kabupaten['id'],
      'kecamatan_id' => $request->kecamatan['id'],
      'kelurahan_id' => $request->kelurahan['id']
    ]);

    $katalog_usaha->fill(
      $request->only(
        'nama_produk',
        'alamat',
        'website',
        'telp',
        'harga_min',
        'harga_max',
        'keterangan',
        'active',
        'provinsi_id',
        'kabupaten_id',
        'kecamatan_id',
        'kelurahan_id'
      )
    );

    $saved = $this->katalog_usaha->save($katalog_usaha, $request->input(), $request->file('gambar_produk'), $request->file('kartu_nama'));

    return $saved ? $this->redirectResponse($request, 'Katalog Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Katalog Usaha GAGAL disimpan!', 'error');
  }

  public function updateV2($profil_usaha, $katalog_usaha, Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');
    $katalog_usaha = KatalogUsaha::findBySlug($katalog_usaha);

    if ($request->has('gambarProduk')) {  //needed for pkt mobile
      $request->merge(['gambar' => (array) json_decode($request->gambarProduk)]);
    }

    $request->merge(['kategori_pemasaran' => $request->isKategoriPemasaran]);

    $katalog_usaha->fill(
      $request->only(
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'nama_produk',
        'harga_min',
        'keterangan',
        'active',
        'profil_usaha_id',
        'harga_diskon',
        'diskon',
        'fielddiskon',
        'kategori_pemasaran'
      )
    );

    $file = $request->file('foto_produk');
    $map = collect($file)->map(function ($row) {
      $size = [];
      $size = $row['file']->getSize();
      return $size;
    });

    $free_space = disk_free_space(Storage::disk('media')->path('/'));

    if ($map->sum() > $free_space) {
      Log::error("Katalog Usaha GAGAL disimpan!, Disk Full");
      return $this->redirectResponse($request, 'Katalog Usaha GAGAL disimpan!', 'error', 507);
    }

    $saved = $this->katalog_usaha->saveV2($katalog_usaha, $request->input(), $request->file('foto_produk'));

    return $saved ? $this->redirectResponse($request, 'Katalog Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Katalog Usaha GAGAL disimpan!', 'error');
  }

    /**
   * @param KatalogUsaha              $katalog_usaha
   * @param UpdateKatalogUsahaRequest $request
   *
   * @return mixed
   */
  public function post($katalog_usaha, Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');
    $katalog_usaha = KatalogUsaha::findBySlug($katalog_usaha);

    if ($request->has('gambarProduk')) {  //needed for pkt mobile
      $request->merge(['gambar' => (array) json_decode($request->gambarProduk)]);
    }

    $katalog_usaha->fill(
      $request->only(
        'nama_produk',
        'alamat',
        'website',
        'telp',
        'harga_min',
        'harga_max',
        'keterangan',
        'active'
      )
    );

    $saved = $this->katalog_usaha->save($katalog_usaha, $request->input(), $request->file('gambar_produk'), $request->file('kartu_nama'));

    return $saved ? $this->redirectResponse($request, 'Katalog Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Katalog Usaha GAGAL disimpan!', 'error');
  }

  /**
   * @param KatalogUsaha    $katalog_usaha
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($katalog_usaha, Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');

    $katalog_usaha = KatalogUsaha::findBySlug($katalog_usaha);

    $this->katalog_usaha->destroy($katalog_usaha);

    return $this->redirectResponse($request, 'Katalog Usaha telah dihapus!');
  }

  public function activeToggle(KatalogUsaha $katalog_usaha)
  {
    $this->authorize('Manage Katalog Sendiri');
    $katalog_usaha->update(['active' => !$katalog_usaha->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->katalog_usaha->batchDestroy($ids);

        return $this->redirectResponse($request, 'Katalog Usaha terpilih telah dihapus!');
        break;
      case 'activate':
        $this->katalog_usaha->batchActivate($ids);

        return $this->redirectResponse($request, 'Katalog Usaha terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->katalog_usaha->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Katalog Usaha terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function newProduct(Request $request)
  {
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
        ->where('produk_usaha.harga_asli', '>', '1000')
    // return getQueries($query);
    // die();

    ->limit(10)->orderBy('created_at', 'desc')->get();
    return NewProductResource::collection($query);

    return $query;
    $cache_key = 'new-katus-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [KatalogUsaha::CACHE_TAG, JenisUsaha::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG];
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request) {
    });
    return $data;
  }

  public function allProduct(Request $request)
  {
    $profil = auth()->user()->profil;
    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    $query = $this->katalog_usaha
    ->query()
    ->select([
      'katalog_usaha.id',
      'katalog_usaha.peserta_id',
      'katalog_usaha.peserta_kelompok_sasaran_id',
      'katalog_usaha.nama_produk',
      'katalog_usaha.alamat',
      'katalog_usaha.website',
      'katalog_usaha.telp',
      'katalog_usaha.harga_min',
      'katalog_usaha.harga_max',
      'katalog_usaha.keterangan',
      'katalog_usaha.active',
      'katalog_usaha.profil_usaha_id',
      'katalog_usaha.diskon',
      'katalog_usaha.fielddiskon',
      'katalog_usaha.harga_diskon',
      'katalog_usaha.published',
      'katalog_usaha.created_at',
      'katalog_usaha.updated_at',
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'katalog_usaha.peserta_id')
    ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if (auth()->user()->is_pimpinan) {
      $query = $query->where('katalog_usaha.published', 1);
    }

    if (!empty($kode_skpd)) {
      $skpd_id = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('profil_pendamping.skpd_id', $skpd_id);
      }
    }

    if ($request->has('kategori')) {
      $query = $query->where('katalog_usaha.kategori_pemasaran', 'like', '%'.$request->kategori.'%');
    }
    if ($request->has('status')) {
      $query = $query->where('katalog_usaha.published', $request->status);
    }
    if ( (auth()->user()->is_super_admin || auth()->user()->is_pimpinan) && $request->has('skpd')) {
      $skpd = \DB::table('ref_skpd')->select('kode')->where('id', $request->skpd)->first();
      $skpd_ids = $this->mappingSkpd($skpd->kode);
      $query = $query->whereIn('profil_pendamping.skpd_id', $skpd_ids);
    }

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama_produk',
      'harga_min',
      'alamat',
      'keterangan'
    ]);

    if ($request->get('exportData')) {
    }

    $data = $requestSearchQuery->result([
      'katalog_usaha.id',
      'katalog_usaha.peserta_id',
      'katalog_usaha.peserta_kelompok_sasaran_id',
      'katalog_usaha.nama_produk',
      'katalog_usaha.alamat',
      'katalog_usaha.website',
      'katalog_usaha.telp',
      'katalog_usaha.harga_min',
      'katalog_usaha.harga_max',
      'katalog_usaha.keterangan',
      'katalog_usaha.active',
      'katalog_usaha.profil_usaha_id',
      'katalog_usaha.diskon',
      'katalog_usaha.fielddiskon',
      'katalog_usaha.harga_diskon',
      'katalog_usaha.published',
      'katalog_usaha.created_at',
      'katalog_usaha.updated_at',
    ]);
    return VerifikasiProductResource::collection($data);
  }

  public function viewProduct($katalog_usaha)
  {
    $data = KatalogUsaha::findBySlug($katalog_usaha);
    return new VerifikasiProductResource($data);
  }

  public function verifyProduct($slug, Request $request)
  {
    $katalog_usaha = KatalogUsaha::findBySlug($slug);

    $request->merge([
      'published_by' => auth()->user()->id,
      'kategori_pemasaran' => $request->isKategoriPemasaran,
    ]);

    $katalog_usaha->fill(
      $request->only(
        'published',
        'publish_note',
        'published_by',
        'kategori_pemasaran'
      )
    );

    $saved = $this->katalog_usaha->verify($katalog_usaha);

    return $saved ? $this->redirectResponse($request, 'Katalog Usaha berhasil diverifikasi.')
    : $this->redirectResponse($request, 'Katalog Usaha gagal diverifikasi!', 'error');

  }
}
