<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Exceptions\GeneralException;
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
use App\Http\Resources\ProfilUsahaOnlyResource;
use App\Http\Resources\VerifikasiProductResource;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\RekomendasiPesertaResource;
use App\Http\Resources\VerifikasiProfilUsahaResource;
use App\Models\AlamatUsahaOnline;
use App\Models\FotoProdukUsaha;
use App\Models\ProdukUsaha;
use App\Models\RekomendasiPelatihan;
use App\Models\User;
use App\Models\V2\ProfilUsaha;
use App\Repositories\Contracts\UserProfilUsahaRepository;
use App\Services\WhatsappApi;
use DB;
use Illuminate\Support\Str;


class UserProfilUsahaController extends BackendController
{
  /**
   * @var UserProfilUsahaRepository
   */
  protected $user_profil_usaha;

  /**
   * Create a new controller instance.
   *
   * @param UserProfilUsahaRepository $user_profil_usaha
   */
  public function __construct(UserProfilUsahaRepository $user_profil_usaha)
  {
    $this->user_profil_usaha = $user_profil_usaha;
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->user_profil_usaha->select(['id', 'jenis_usaha']);
    return $query->orderBy('created_at', 'desc')->limit($limit)->get();
  }

  public function searchAll($pks=null, Request $request)
  {
    $query = $request->get('q');
    $cari = $this->user_profil_usaha
      ->where("nama_lengkap_perusahaan", 'like', "%$query%");

    $pks = $pks ? PesertaKelompokSasaran::findBySlug($pks) : null;
    if ($pks)
    {
      $cari = $cari->where('peserta_kelompok_sasaran_id',$pks->id);
    }
    if ($request->has('limit'))
    {
      $cari = $cari->limit($request->limit);
    }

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

    $query = $this->user_profil_usaha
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
        'user_profil_usaha'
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

    $query = $this->user_profil_usaha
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
        'user_profil_usaha'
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
   * @param KatalogUsaha $user_profil_usaha
   *
   * @return KatalogUsaha
   */
  public function show($katalog)
  {
    // return KatalogUsaha::findBySlug($katalog);
    $data = KatalogUsaha::findBySlug($katalog);

    return new KatalogResource($data);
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

    $user_profil_usaha = $this->user_profil_usaha->make(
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
    $saved = $this->user_profil_usaha->save($user_profil_usaha, $request->input(), $request->file('gambar_produk'), $request->file('kartu_nama'));

    return $saved ? $this->redirectResponse($request, 'Katalog Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Katalog Usaha GAGAL disimpan!', 'error');
  }



  /**
   * @param KatalogUsaha              $user_profil_usaha
   * @param UpdateKatalogUsahaRequest $request
   *
   * @return mixed
   */
  public function update($user_profil_usaha, Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');
    $user_profil_usaha = KatalogUsaha::findBySlug($user_profil_usaha);

    if ($request->has('gambarProduk')) {  //needed for pkt mobile
      $request->merge(['gambar' => (array) json_decode($request->gambarProduk)]);
    }

    $request->merge([
      'provinsi_id' => $request->provinsi['id'],
      'kabupaten_id' => $request->kabupaten['id'],
      'kecamatan_id' => $request->kecamatan['id'],
      'kelurahan_id' => $request->kelurahan['id']
    ]);

    $user_profil_usaha->fill(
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
    ));

    $saved = $this->user_profil_usaha->save($user_profil_usaha, $request->input(), $request->file('gambar_produk'), $request->file('kartu_nama'));

    return $saved ? $this->redirectResponse($request, 'Katalog Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Katalog Usaha GAGAL disimpan!', 'error');
  }

  public function updateV2($profil_usaha, $user_profil_usaha, Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');
    $user_profil_usaha = KatalogUsaha::findBySlug($user_profil_usaha);

    if ($request->has('gambarProduk')) {  //needed for pkt mobile
      $request->merge(['gambar' => (array) json_decode($request->gambarProduk)]);
    }

    $request->merge(['kategori_pemasaran' => $request->isKategoriPemasaran]);

    $user_profil_usaha->fill(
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

    $saved = $this->user_profil_usaha->saveV2($user_profil_usaha, $request->input(), $request->file('foto_produk'));

    return $saved ? $this->redirectResponse($request, 'Katalog Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Katalog Usaha GAGAL disimpan!', 'error');
  }

    /**
   * @param KatalogUsaha              $user_profil_usaha
   * @param UpdateKatalogUsahaRequest $request
   *
   * @return mixed
   */
  public function post($user_profil_usaha, Request $request)
  {
    $this->authorize('Manage Katalog Sendiri');
    $user_profil_usaha = KatalogUsaha::findBySlug($user_profil_usaha);

    if ($request->has('gambarProduk')) {  //needed for pkt mobile
      $request->merge(['gambar' => (array) json_decode($request->gambarProduk)]);
    }

    $user_profil_usaha->fill(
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

    $saved = $this->user_profil_usaha->save($user_profil_usaha, $request->input(), $request->file('gambar_produk'), $request->file('kartu_nama'));

    return $saved ? $this->redirectResponse($request, 'Katalog Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Katalog Usaha GAGAL disimpan!', 'error');
  }

  /**
   * @param KatalogUsaha    $user_profil_usaha
   * @param Request $request
   *
   * @return mixed
   */
  // public function destroy($user_profil_usaha, Request $request)
  // {
  //   $this->authorize('Manage Katalog Sendiri');

  //   $user_profil_usaha = KatalogUsaha::findBySlug($user_profil_usaha);

  //   $this->user_profil_usaha->destroy($user_profil_usaha);

  //   return $this->redirectResponse($request, 'Katalog Usaha telah dihapus!');
  // }

  public function activeToggle(KatalogUsaha $user_profil_usaha)
  {
    $this->authorize('Manage Katalog Sendiri');
    $user_profil_usaha->update(['active' => !$user_profil_usaha->active]);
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
        $this->user_profil_usaha->batchDestroy($ids);

        return $this->redirectResponse($request, 'Katalog Usaha terpilih telah dihapus!');
        break;
      case 'activate':
        $this->user_profil_usaha->batchActivate($ids);

        return $this->redirectResponse($request, 'Katalog Usaha terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->user_profil_usaha->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Katalog Usaha terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function newProduct(Request $request)
  {
    $query = KatalogUsaha::whereHas('media', function ($q) {
      $q->where('collection_name', 'gambar produk');
    })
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

  public function allData(Request $request)
  {
    // $search = mb_strtolower(trim(request()->input('search'))); 
    $search = $request->search;
    $profil = auth()->user()->profil;
    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    $query = $this->user_profil_usaha
    ->query()
    ->select([
      'users_profil_usaha.id', 
      'users_profil_usaha.user_id', 
      'jenis_usaha', 
      'nama_lengkap_perusahaan', 
      'modal_usaha', 
      'mulai_beroperasi', 
      'verifikasi', 
      'users.name', 
      'users.profil_id', 
      'peserta_kelompok_sasaran.pendamping_id',
      'profil_pendamping.kasatpel_id',
      'profil_pendamping.skpd_id',
      'rekomendasi_pelatihan.kategori_pelatihan',
      'rekomendasi_pelatihan.nama_pelatihan', 
      'users.username'
    ])
    ->join('users', 'users.id', '=', 'users_profil_usaha.user_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'users.profil_id')
    ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('rekomendasi_pelatihan', 'users_profil_usaha.user_id', '=', 'rekomendasi_pelatihan.user_id');
    // ->whereRaw("LOWER(JSON_EXTRACT(name, \"$.".app()->getLocale()."\")) LIKE ?", ["%".$search."%"]);
    // ->when($search, function ($query, $search) {
    //   return $query->where(function ($q) use ($search) {
    //     $q->whereRaw("UPPER(users.name) like '%" . strtoupper($search) . "%'");
    //     // ->orwhereRaw("UPPER(ref_jenis_usaha.id) = $search ");
    //   })->get();
    // });

    // return getQueries($query);
    // die();

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if ( (auth()->user()->is_super_admin || auth()->user()->is_pimpinan) && $request->has('skpd')) {
      $skpd = \DB::table('ref_skpd')->select('kode')->where('id', $request->skpd)->first();
      $skpd_ids = $this->mappingSkpd($skpd->kode);
      $query = $query->whereIn('profil_pendamping.skpd_id', $skpd_ids);
    }

    $search = Str::upper($request->search);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'jenis_usaha',
      'nama_lengkap_perusahaan',
      'modal_usaha',
      'mulai_beroperasi',
      'username'
    ]);

    $data = $requestSearchQuery->result([
      'users_profil_usaha.id',
      'users_profil_usaha.user_id',
      'users_profil_usaha.jenis_usaha',
      'users_profil_usaha.nama_lengkap_perusahaan',
      'users_profil_usaha.modal_usaha',
      'users_profil_usaha.mulai_beroperasi',
      'users_profil_usaha.verifikasi',
      'users_profil_usaha.created_at',
      'users_profil_usaha.updated_at',
      'users.name',
      'users.profil_id',
      'rekomendasi_pelatihan.kategori_pelatihan',
      'rekomendasi_pelatihan.nama_pelatihan'
    ]);
    return VerifikasiProfilUsahaResource::collection($data);
  }

  public function viewProfil($user_profil_usaha)
  {
    $profilUsaha = $this->user_profil_usaha->with('produk', 'produk.foto', 'user', 'alamatUsahaOnline')->where('id', $user_profil_usaha)->first();
    //dd($profilUsaha);
   
    if(!$profilUsaha) {
      return response()->json([
        'status' => false,
        'message' => 'Data tidak ditemukan',
        'data' => null
      ], 404);
    }
    return response()->json([
      'status' => true,
      'message' => 'Data ditemukan',
      'data' => $profilUsaha
    ]);
  }

  public function verifyProfil($profil_usaha, Request $request)
  {

    $profil_usaha = $this->user_profil_usaha->where('id', $profil_usaha)->first();
    // TODO
    
     $verifAlamatUsahaOnline = $request->verifAlamatUsahaOnline;
     if($verifAlamatUsahaOnline){
      // verifikasi alamat usaha online
      if(isset($verifAlamatUsahaOnline) && count($verifAlamatUsahaOnline) > 0) {
        foreach ($verifAlamatUsahaOnline as $alamatUsahaOnline) {
          $modelAlamatUsahaOnline = AlamatUsahaOnline::find($alamatUsahaOnline['id']);
          $modelAlamatUsahaOnline->verifikasi = $alamatUsahaOnline['verifikasi'] == 0 ? '2' : '1';
          $modelAlamatUsahaOnline->verif_by = auth()->user()->id;
          $modelAlamatUsahaOnline->updated_at = now('Asia/Jakarta');
          $modelAlamatUsahaOnline->save();
        }
      }
     }
     $verifProduk = $request->verifProduk;
     if($verifProduk){
      //verifikasi foto produk
      foreach($verifProduk as $produk) {
        if(isset($produk['foto'])){
          foreach($produk['foto'] as $foto) {
            $modelFotoProduk = FotoProdukUsaha::find($foto['id']);
            $modelFotoProduk->verifikasi = $foto['verifikasi'] == 0 ? '2' : '1';
            $modelFotoProduk->verif_by = auth()->user()->id;
            $modelFotoProduk->updated_at = now('Asia/Jakarta');
            $modelFotoProduk->save();
          }
        }
      }
     }
     
    //dd($verifProduk);
    try {
        DB::beginTransaction();


        
        
        $request->merge([
          'verifikasi' => $request->verifikasi,
          'note' => $request->publish_note
        ]);

        $profil_usaha->fill(
          $request->only(
            'verifikasi',
            'note'
          )
        );

        $saved = $this->user_profil_usaha->verify($profil_usaha);

        //Send wa
        $messageNotif = "";
        if($request->verifikasi == 1) {
          $messageNotif = "Selamat profil usaha anda sudah terverifikasi. Silahkan menghubungi pendamping anda untuk mendapatkan fasilitasi dan pemdampingan lebih lanjut";

           $user = User::where('id', $profil_usaha->user_id)->first();
          // update is_have_usaha di profil_peserta
          $profilPeserta = ProfilPeserta::where('id', $user->profil->id)->first();
          $profilPeserta->is_have_usaha = 1;
          $profilPeserta->save();
        } else {
          $messageNotif = "Mohon maaf profil usaha anda gagal diverifikasi. Silahkan lakukan perbaikan sesuai catatan pada alasan penolakan";
        }
        $whatsAppService = new WhatsappApi();
        $post = [
          'phone'   => $profil_usaha->ponsel,
          'message' => $messageNotif,
          'spintax' => true
        ];
        $whatsAppService->sendMessage($post);

        DB::commit();
        return $saved ? $this->redirectResponse($request, 'Profil Usaha berhasil diverifikasi.')
        : $this->redirectResponse($request, 'Profil Usaha gagal diverifikasi!', 'error');

    } catch (\Throwable $th) {

       DB::rollBack();
       return $this->redirectResponse($request, 'Profil Usaha gagal diverifikasi!' . $th, 'error');
    }
  }

  public function getRekomendasiPelatihan(Request $request) {

   //dd('getRekomendasiPelatihan');

    $profil = auth()->user()->profil;
    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    $query = ProfilPeserta::with('user.rekomendasiPeserta')
    ->select([
      'users.id as user_id',
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'users_profil_usaha.id as id_profil_usaha',
      'users_profil_usaha.jenis_usaha',
      'users_profil_usaha.nama_lengkap_perusahaan',
      'users_profil_usaha.modal_usaha',
      'users_profil_usaha.mulai_beroperasi',
      'users_profil_usaha.verifikasi',
      'users_profil_usaha.created_at',
      'users_profil_usaha.updated_at',
      'users.profil_id',
    ])
    ->where('profil_peserta.active', '1')
    ->where('users.profil_type', 'App\Models\ProfilPeserta')
    ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
    ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id');

    $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->where('profil_pendamping.kasatpel_id', $profil->id)
    ->where('ref_kelompok_sasaran.active', 1);

    if($request->has('status')){

      if($request->status == 'satu'){
        $query = $query->whereNotNull('users_profil_usaha.id');
      }

      if($request->status == 'dua'){
        $query = $query->whereNotNull('users_profil_usaha.id')
                       ->where('users_profil_usaha.verifikasi',1);
      }

      if($request->status == 'tiga'){
        $query = $query->whereNotNull('users_profil_usaha.id')
                       ->whereNull('users_profil_usaha.verifikasi');
      }

      if($request->status == 'empat'){
        $query = $query->whereNull('users_profil_usaha.id');
      }

      if($request->status == 'lima'){
        $query = $query->whereRaw('EXISTS (select NAMA_PELATIHAN from REKOMENDASI_PELATIHAN WHERE "REKOMENDASI_PELATIHAN"."USER_ID" = "USERS"."ID" )');
      }

      if($request->status == 'enam'){
        $query = $query->where(function ($query) {
                          $query->whereNull('users_profil_usaha.id')
                                ->orWhere(function($query) {
                                  $query->whereNotNull('users_profil_usaha.id')
                                        ->where('users_profil_usaha.verifikasi',1);
                                });
                        });
        $query = $query->whereRaw('NOT EXISTS (select NAMA_PELATIHAN from REKOMENDASI_PELATIHAN WHERE "REKOMENDASI_PELATIHAN"."USER_ID" = "USERS"."ID" )');
      }

    }   
    
   
    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'jenis_usaha',
      'nama_lengkap_perusahaan',
      'modal_usaha',
      'mulai_beroperasi',
      'profil_peserta.nik',
      'profil_peserta.nama',
    ]);

    $data = $requestSearchQuery->result([
      'users.id as user_id',
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'users_profil_usaha.id as id_profil_usaha',
      'users_profil_usaha.jenis_usaha',
      'users_profil_usaha.nama_lengkap_perusahaan',
      'users_profil_usaha.modal_usaha',
      'users_profil_usaha.mulai_beroperasi',
      'users_profil_usaha.verifikasi',
      'users_profil_usaha.created_at',
      'users_profil_usaha.updated_at',
      'users.profil_id'
    ]);

    return RekomendasiPesertaResource::collection($data);
  }
/*
  public function getPelatihanAPBD(Request $request) {
    $profil = auth()->user()->profil;

    $query = \DB::connection(config('database.replica'))
    ->table('USERS')
    ->select([
         'USERS.NAME',
         'PROFIL_PESERTA.NIK',
         'REF_PELATIHAN.NAMA',
         'PESERTA_PELATIHAN.STATUS',
         'REF_PELATIHAN.BERKAS_LOKASI',
         'REF_PELATIHAN.BERKAS_MULAI',
         'REF_PELATIHAN.BERKAS_SELESAI',
      ])
    ->leftJoin('PROFIL_PESERTA', 'PROFIL_PESERTA.ID', '=', 'USERS.PROFIL_ID')  
    ->leftJoin('PESERTA_PELATIHAN', 'PESERTA_PELATIHAN.PESERTA_ID', '=', 'USERS.PROFIL_ID') 
    ->Join('REF_PELATIHAN', 'REF_PELATIHAN.ID', '=', 'PESERTA_PELATIHAN.PELATIHAN_ID') 
    ->orderBy('REF_PELATIHAN.BERKAS_MULAI');

   

  }
*/

  public function setRekomendasiPelatihan(Request $request)
  {
    if($request->is_have_usaha == 'true') {
      $recomendations = $request->rekomendasi;
    } else {
      $recomendations = $request->rekomendasiBelumPunyaUsaha;
    }
    foreach($recomendations as $recomendation) {
      $rekomendasiPelatihan = new RekomendasiPelatihan();
      $rekomendasiPelatihan->user_id = $request->user_id;
      $rekomendasiPelatihan->kategori_pelatihan = $recomendation['selectedKategoriPelatihan'];
      $rekomendasiPelatihan->nama_pelatihan = $recomendation['selectedPelatihan'];
      $rekomendasiPelatihan->status = 0;
      $rekomendasiPelatihan->save();

    }
    return $this->redirectResponse($request, 'Rekomendasi Pelatihan berhasil ditambah');
  }

  public function viewProfilPeserta($id)
  {
    $profilPeserta = User::where('id', $id)->first();
    if(!$profilPeserta) {
      return response()->json([
        'status' => false,
        'message' => 'Data tidak ditemukan',
        'data' => null
      ], 404);
    }
    return response()->json([
      'status' => true,
      'message' => 'Data ditemukan',
      'data' => $profilPeserta
    ]);
  }

  public function destroy($user_profil_usaha, Request $request)
  {
    $profilUsaha = ProfilUsaha::find($user_profil_usaha);
    $produkUsaha = ProdukUsaha::where('profil_usaha_id', intval($user_profil_usaha))->first();
    //$produkId = $produkUsaha->id;
    
    if($produkUsaha){
      FotoProdukUsaha::where('produk_usaha_id', $produkUsaha->id)->delete();
      AlamatUsahaOnline::where('profil_usaha_id', $user_profil_usaha)->delete();
      $profilUsaha->delete();
      ProdukUsaha::where('profil_usaha_id', intval($user_profil_usaha))->delete();
    }else{
      AlamatUsahaOnline::where('profil_usaha_id', $user_profil_usaha)->delete();
      $profilUsaha->delete();
      ProdukUsaha::where('profil_usaha_id', intval($user_profil_usaha))->delete();
    }


    return $this->redirectResponse($request, 'Profil Usaha telah dihapus!');

    //return $profilUsaha;
  }
}