<?php

namespace App\Http\Controllers\Backend;

use App\Models\Skpd;
use App\Models\RefTtdWuib;
use Illuminate\Http\Request;
// use App\Http\Resources\KasiVideoResource;
use App\Http\Resources\KasiResource;
use App\Repositories\Contracts\KasiRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class RefTtdWuibController extends BackendController
{
  /**
  * @var KasiRepository
  */
  protected $slides;

  /**
  * Create a new controller instance.
  *
  * @param KasiRepository $slides
  */
  public function __construct(KasiRepository $slides)
  {
    $this->slides = $slides;
  }

  public function index(Request $request)
  {
    $cache_key = 'fp-Kasi-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([RefTtdWuib::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('limit') ? $request->limit : 10;
      $query = $this->slides->select(['id', 'watch_id', 'title', 'description', 'active','nama_penyelenggara', 'type'])->actives();
      return $query->orderBy('created_at', 'desc')->limit($limit)->get();
    });

    return $data;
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
    $query = $this->slides->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'kasi_nrk',
      'kasi_nama',
      'kasudin_nrk',
      'kasudin_nama',
    ]);

    // if ($request->get('exportData')) {
    //   return $requestSearchQuery->export(
    //     [
    //       'title',
    //       'description',
    //     ],
    //     [
    //       'Title',
    //       'Description',
    //     ],
    //     'slides'
    //   );
    // }

    return $requestSearchQuery->result([
      'id',
      'kasudin_nama',
      'kasudin_nrk',
      'kasudin_jabatan',
      'kasi_nama',
      'kasi_nrk',
      'kasi_jabatan',
      'skpd',
      'kode_skpd',
      'active',
      'created_at',
      'updated_at'
    ]);
  }

  public function searchSKPD(Request $request)
  {
    $cari = Skpd::whereNotNull('id_induk');
    if ($request->search) {
      $cari = $cari->where('kode', $request->search);
    }

    return [
      'items' => $cari->get(),
    ];
  }

  /**
  * @param Kasi $Kasi
  *
  * @return Kasi
  */
  public function show($Kasi)
  {
    $Kasi = RefTtdWuib::findBySlugOrFail($Kasi);
    return $Kasi;
  }

  /**
  * @param StoreKasiRequest $request
  *
  * @return mixed
  */
  public function store(Request $request)
  {

    $skpdId = Skpd::where('kode', $request->kode_skpd)->orderBy('created_at', 'desc')->first();
    $data = ([
      'kode_skpd' => $request->kode_skpd,
      'skpd_id' => $skpdId->id,
      'skpd_nama' => $request->skpd,
      'kasudin_nama' => $request->kasudin_nama,
      'kasudin_nrk' => $request->kasudin_nrk,
      'kasudin_jabatan' => $request->kasudin_jabatan,
      'kasi_nama' => $request->nama,
      'kasi_nrk' => $request->nrk,
      'kasi_jabatan' => $request->jabatan,
      'active' => 1,
    ]);

    RefTtdWuib::create($data);

    $hasil = [
      'status' => 'success',
      'message' => 'Data Berhasil di input'
    ];
    return $hasil;
  }

  /**
  * @param Kasi              $slide
  * @param UpdateKasiRequest $request
  *
  * @return mixed
  */
  public function update($Kasi, Request $request)
  {
    $this->authorize('Manage Kasi');
    $Kasi = RefTtdWuib::findBySlugOrFail($Kasi);
    $kasi->nrk = $request->nrk;
    $kasi->kode_skpd = $request->kode_skpd;
    $kasi->skpd_nama = $request->skpd;
    $kasi->kasudin_nama = $request->kasudin_nama;
    $kasi->kasudin_nrk = $request->kasudin_nrk;
    $kasi->kasudin_jabatan = $request->kasudin_jabatan;
    $kasi->kasi_nama = $request->kasi_nama;
    $kasi->kasi_nrk = $request->kasi_nrk;
    $kasi->kasi_jabatan = $request->kasi_jabatan;
    $kasi->active = 1;
    $kasi->save();
    return $this->redirectResponse($request, 'Data berhasil diupdate.');
  }

  /**
  * @param Kasi    $slide
  * @param Request $request
  *
  * @return mixed
  */
  public function destroy($Kasi, Request $request)
  {
    $this->authorize('Manage Kasi');
    $Kasi = RefTtdWuib::findBySlugOrFail($Kasi);

    $Kasi->delete();
    return $this->redirectResponse($request, 'Data berhasil dihapus!');
  }

  public function activeToggle($Kasi)
  {
    $this->authorize('Manage Kasi');
    $Kasi = RefTtdWuib::findBySlugOrFail($Kasi);

    $Kasi->update(['active' => !$Kasi->active]);
  }

  // public function up($Kasi,  $prev)
  // {
  //   $this->authorize('Manage Kasi');
  //   $Kasi = RefTtdWuib::findBySlugOrFail($Kasi);
  //   $prev = RefTtdWuib::findBySlugOrFail($prev);

  //   $urutan = $Kasi->urutan;
  //   $Kasi->update(['urutan' => $prev->urutan]);
  //   $prev->update(['urutan' => $urutan]);
  // }

  // public function down($Kasi,  $next)
  // {
  //   $this->authorize('Manage Video Pemasaran');
  //   $Kasi = RefTtdWuib::findBySlugOrFail($Kasi);
  //   $next = RefTtdWuib::findBySlugOrFail($next);

  //   $urutan = $Kasi->urutan;
  //   $Kasi->update(['urutan' => $next->urutan]);
  //   $next->update(['urutan' => $urutan]);
  // }

}
