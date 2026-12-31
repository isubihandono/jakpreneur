<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Http\Resources\PelatihanResource;
use App\Models\Pelatihan;
use App\Models\PelatihanAngkatan;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PelatihanInfoResource;
use App\Models\JenisUsaha;
use App\Models\Skpd;
use App\Repositories\Contracts\PelatihanRepository;
use Carbon\Carbon;

class PelatihanController extends BackendController
{
  /**
   * @var PelatihanRepository
   */
  protected $pelatihan;

  /**
   * Create a new controller instance.
   *
   * @param PelatihanRepository $pelatihan
   */
  public function __construct(PelatihanRepository $pelatihan)
  {
    $this->pelatihan = $pelatihan;
  }

  public function all(Request $request)
  {
    return $this->pelatihan->select(['id', 'lokasi', 'nama', 'keterangan'])->actives()->orderBy('created_at')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->pelatihan
      ->select(['id', 'nama'])
      ->actives()
      ->where("nama", 'like', "%$query%");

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
    $skpd = optional(auth()->user()->profil)->skpd;

    $kode_skpd = optional($skpd)->kode;
    $skpd_id = optional($skpd)->id;
    $kode_lama = optional($skpd)->kode_lama;
    $query = $this->pelatihan->select([
      'ref_pelatihan.id',
      'ref_pelatihan.skpd_id',
      'ref_pelatihan.pelatihan_dokumen_id',
      'ref_pelatihan.lokasi',
      'ref_pelatihan.nama',
      'ref_pelatihan.active',
      'ref_pelatihan.created_at',
      config('database.default') == 'mysql' ? 'ref_pelatihan.keterangan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan.keterangan,0,3999)) as keterangan'),
      'ref_pelatihan.berkas_mulai',
      'ref_pelatihan.berkas_selesai',
      'ref_pelatihan.berkas_lokasi',
      config('database.default') == 'mysql' ? 'ref_pelatihan.berkas_keterangan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan.berkas_keterangan,0,3999)) berkas_keterangan'),
      'ref_pelatihan.validator',
      'ref_pelatihan.jenis_usaha_id',
      'ref_skpd.nama as nama_skpd',
    ])
      ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'ref_pelatihan.jenis_usaha_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id');


    // if ($skpd_id) {
    //   if ($kode_lama) {
    //     $kodes = explode(',', $kode_lama);
    //     $request->merge(['req_skpd_kodes' => $kode_lama]);
    //     $request->merge(['req_skpd_id' => $skpd_id]);

    //     $query = $query->where(function ($q) use ($kodes, $skpd_id, $kode_lama, $skpd_kode) {
    //       $q = $q->where('ref_pelatihan.skpd_id', $skpd_id);
    //       if (is_skpd($skpd_kode) && $kode_lama) {
    //         $q = $q->orWhere('id_induk', $skpd_id);
    //       }

    //       foreach ($kodes as $kode) {
    //         $kode_l = str_replace('000', '%', $kode);
    //         $q = $q->orWhere('ref_skpd.kode', 'like', trim($kode_l));
    //       }
    //     });
    //   }
    // }

    if ($request->is_tahun) {
      $query = $query->whereYear('ref_pelatihan.created_at', $request->is_tahun);
    }
    if ($request->is_penyelenggara) {
      $query = $query->where('ref_skpd.nama', $request->is_penyelenggara);
    }
/*
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminSkpd()) {
        $query = $query->whereIn('ref_skpd.id',  optional($skpd)->kode);
      }
    }
*/

      if (auth()->user()->isAdminSkpd()) {
        $skpds = optional(auth()->user()->profil)->skpd;
        $query = $query->where('ref_skpd.kode', optional($skpds)->kode);
      }


    if ($request->get('exportData')) {
       $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'ref_pelatihan.nama',
        'ref_pelatihan.lokasi',
        'ref_pelatihan.keterangan',
        'ref_pelatihan.created_at',
        'ref_jenis_usaha.nama',
        'ref_skpd.nama'
      ]);

      $mapping = $query->get()->map(function ($row) {
        return [
          'Nama Pelatihan' => $row->nama,
          'Lokasi Pelatihan' => $row->lokasi,
          'Keterangan' => $row->keterangan,
          'SKPD Penyelenggara' => $row->nama_skpd,
          'Tanggal Dibuat' => $row->created_at ? \Carbon\Carbon::parse($row->created_at)->format('d-m-Y') : ''
        ];
      });
      return $requestSearchQuery->fastExport($mapping, 'pelatihan');
    }
    
    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_pelatihan.nama',
      'ref_pelatihan.lokasi',
      // 'ref_pelatihan.keterangan',
      'ref_jenis_usaha.nama',
      'ref_skpd.nama'
    ]);

    $result = $requestSearchQuery->result([]);
    return PelatihanInfoResource::collection($result);
  }

  /**
   * @param Pelatihan $pelatihan
   *
   * @return Pelatihan
   */
  public function show(Pelatihan $pelatihan)
  {
    return $pelatihan;
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Pelatihan SKPD');

    $mulai = \Carbon\Carbon::parse($request->berkas_mulai);
    $selesai = \Carbon\Carbon::parse($request->berkas_selesai);

    $pelatihan = $this->pelatihan->make([
      'skpd_id' => $request->skpd['id'],
      // 'pelatihan_dokumen_id' => $request->dokumen['id'],
      'nama' => $request->nama,
      'lokasi' => $request->lokasi,
      'keterangan' => $request->keterangan,
      'berkas_mulai' => $mulai->format('Y-m-d H:i'),
      'berkas_selesai' => $selesai->format('Y-m-d H:i'),
      'berkas_lokasi' => $request->berkas_lokasi,
      'berkas_keterangan' => $request->berkas_keterangan,
      'jenis_usaha_id' => $request->jenis_usaha['id'],
      // 'validator' => $request->validator,
    ]);

    // $saved = $this->pelatihan->save($pelatihan, $request->input());
    // $saved = $this->pelatihan->save($pelatihan, $request->input(), $request->file('image_banner'));
    $saved = $this->pelatihan->save($pelatihan, $request->input(), $request->file('file_upload'), $request->file('image_banner'));


    if ($saved) {
      return response()->json([
        'status' => 'success',
        'message' => 'Pelatihan BERHASIL disimpan!',
        'model' => $pelatihan
      ]);
    }
    return response()->json([
      'status' => 'error',
      'message' => 'Pelatihan GAGAL disimpan!',
      'model' => null
    ]);

    // return $saved ? $this->redirectResponse($request, 'Pelatihan BERHASIL disimpan!')
    //   : $this->redirectResponse($request, 'Pelatihan GAGAL disimpan!');
  }

  /**
   * @param Pelatihan              $pelatihan
   * @param UpdatePelatihanRequest $request
   *
   * @return mixed
   */
  public function update(Pelatihan $pelatihan, Request $request)
  {
    $this->authorize('Manage Pelatihan SKPD');
    $mulai = \Carbon\Carbon::parse($request->berkas_mulai);
    $selesai = \Carbon\Carbon::parse($request->berkas_selesai);
    $pelatihan->fill([
      'skpd_id' => $request->skpd['id'],
      // 'pelatihan_dokumen_id' => $request->dokumen['id'],
      'nama' => $request->nama,
      'lokasi' => $request->lokasi,
      'keterangan' => $request->keterangan,
      'berkas_mulai' => $mulai->format('Y-m-d H:i'),
      'berkas_selesai' => $selesai->format('Y-m-d H:i'),
      'berkas_lokasi' => $request->berkas_lokasi,
      'berkas_keterangan' => $request->berkas_keterangan,
      'jenis_usaha_id' => $request->jenis_usaha['id'],
      // 'validator' => $request->validator,
    ]);

    // $saved = $this->pelatihan->save($pelatihan, $request->input());
    $saved = $this->pelatihan->save($pelatihan, $request->input(), $request->file('file_upload'), $request->file('image_banner'));

    if ($saved) {
      return response()->json([
        'status' => 'success',
        'message' => 'Pelatihan BERHASIL dirubah!',
        'model' => $pelatihan
      ]);
    }
    return response()->json([
      'status' => 'error',
      'message' => 'Pelatihan GAGAL dirubah!',
      'model' => null
    ]);

    // return $saved ? $this->redirectResponse($request, 'Pelatihan BERHASIL diupdate.')
    //   : $this->redirectResponse($request, 'Pelatihan GAGAL diupdate!');
  }

  /**
   * @param Pelatihan    $pelatihan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(Pelatihan $pelatihan, Request $request)
  {
    $this->authorize('Manage Pelatihan SKPD');

    try {
      $this->pelatihan->destroy($pelatihan);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Pelatihan tersebut tidak bisa dihapus! Jika Pelatihan tersebut terdapat Jadwal Pelatihan atau terdapat peserta yang mendaftar pelatihan tersebut dengan status belum diverifikasi berkasnya maka pelatihan tersebut tidak bisa dihapus.', 'error');
    }

    return $this->redirectResponse($request, 'Pelatihan telah dihapus!');
  }

  public function activeToggle(Pelatihan $pelatihan)
  {
    $this->authorize('Manage Pelatihan SKPD');
    $pelatihan->update(['active' => !$pelatihan->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Pelatihan SKPD');

    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->pelatihan->batchDestroy($ids);

        return $this->redirectResponse($request, 'Pelatihan terpilih telah dihapus!');
        break;
      case 'activate':
        $this->pelatihan->batchActivate($ids);

        return $this->redirectResponse($request, 'Pelatihan terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->pelatihan->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Pelatihan terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  //api disnaker
  public function pencariKerja(Request $request)
  {
    $ppkd = '107017';
    $pelatihan = Pelatihan::select('ref_pelatihan.*')
      ->join('ref_kelompok_sasaran_pelatihan', 'ref_kelompok_sasaran_pelatihan.pelatihan_id', '=', 'ref_pelatihan.id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->where('ref_pelatihan.active', 1)
      ->where('ref_kelompok_sasaran_pelatihan.kelompok_sasaran_id', 1)
      ->where('ref_skpd.kode', 'like', "$ppkd%");

    if ($request->pelatihan) {
      $pelatihan = $pelatihan->where('ref_pelatihan.nama', 'like', "%$request->pelatihan%");
    }
    if ($request->lokasi) {
      $pelatihan = $pelatihan->where('ref_pelatihan.lokasi', 'like', "%$request->lokasi%");
    }
    if ($request->nama_skpd) {
      $pelatihan = $pelatihan->where('ref_skpd.nama', 'like', "%$request->nama_skpd%");
    }
    if ($request->kode_skpd) {
      $pelatihan = $pelatihan->orWhere('ref_skpd.kode', 'like', "$request->kode_skpd%");
    }
    if ($request->berkas_mulai) {
      $mulai = new Carbon($request->berkas_mulai);
      $mulai = $mulai->toDateString();
      $pelatihan = $pelatihan->orWhereDate('ref_pelatihan.berkas_mulai', '=', "$mulai");
    }
    if ($request->berkas_selesai) {
      $selesai = new Carbon($request->berkas_selesai);
      $selesai = $selesai->toDateString();
      $pelatihan = $pelatihan->orWhereDate('ref_pelatihan.berkas_selesai', '=', "$selesai");
    }

    $pelatihan = $pelatihan->orderBy('ref_pelatihan.nama');

    if ($request->limit) {
      $pelatihan = $pelatihan->limit($request->limit);
    }

    return $pelatihan->get();
  }

  public function pelatihanAngkatan(Request $request)
  {
    $angkatan = PelatihanAngkatan::where('pelatihan_id', $request->pelatihan_id);
    return $angkatan->get();
  }

  public function filter(Request $request)
  {
    $cache_key = Pelatihan::CACHE_TAG . '-filter-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Pelatihan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $year = \DB::table('ref_pelatihan')
        ->select([
          config('database.default') == 'mysql' ? \DB::raw('YEAR(created_at) as tahun') : \DB::raw('EXTRACT(YEAR FROM created_at) as tahun'),
          config('database.default') == 'mysql' ? \DB::raw('YEAR(created_at) as text') : \DB::raw('EXTRACT(YEAR FROM created_at) as text'),
        ])->groupBy(config('database.default') == 'mysql' ? \DB::raw('YEAR(created_at)') : \DB::raw('EXTRACT(YEAR FROM created_at)'));
      $year = $year->orderBy(config('database.default') == 'mysql' ? \DB::raw('YEAR(created_at)') : \DB::raw('EXTRACT(YEAR FROM created_at)'))->get();

      return $year;
    });
    return $data;
  }

  public function getPenyelenggara(){

    //$pertanyaan = refPertanyaanFasilitas::where('kategori','490')->get();
    $data = Skpd::select([
      'ref_pelatihan.skpd_id',
      'ref_skpd.nama'
    ])->join('ref_pelatihan', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')->groupBy(
      'ref_pelatihan.skpd_id',
      'ref_skpd.nama'
    )->get();
    return $data;
  }

  public function searchApbd(Request $request)
  {
    if ($request->has('column') && $request->column == 'created_at') {
      $request->merge(['column' => 'ref_pelatihan.created_at']);
    }
    $dateNow = \Carbon\Carbon::today()->toDateString();

    $query = $this->pelatihan->select([
      'ref_pelatihan.id',
      'ref_pelatihan.nama',
      config('database.default') == 'mysql' ? 'ref_pelatihan.lokasi' : \DB::raw('TO_CHAR(ref_pelatihan.lokasi)'),
      config('database.default') == 'mysql' ? 'ref_pelatihan.keterangan' : \DB::raw('TO_CHAR(ref_pelatihan.keterangan)'),
      'ref_pelatihan.berkas_mulai',
      'ref_pelatihan.berkas_selesai',
      'ref_pelatihan.lokasi',
      'ref_pelatihan.skpd_id',
      'ref_pelatihan.keterangan',
      \DB::raw("(SELECT listagg(to_char(mulai, 'dd-mm-yyyy'), ' dan ' ) WITHIN GROUP (order by mulai asc) from REF_PELATIHAN_ANGKATAN where pelatihan_id = ref_pelatihan.id) as jadwal_mulai"),
    ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->where('ref_pelatihan.active', 1)
      //->whereDate("berkas_mulai", ">=", config('database.default') == 'mysql' ? $dateNow : \DB::raw("TO_DATE('" . $dateNow . "','yyyy-mm-dd')"))
      //->whereDate("berkas_mulai", ">=", config('database.default') == 'mysql' ? $dateNow : \DB::raw("TO_DATE('" . $dateNow . "','yyyy-mm-dd')"))
      ->whereDate("berkas_selesai", ">=", config('database.default') == 'mysql' ? $dateNow : \DB::raw("TO_DATE('" . $dateNow . "','yyyy-mm-dd')"))
      ->orderBy('berkas_selesai', 'asc');
      // return getQueries($query);
      // die();

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_pelatihan_kolaborator.nama',
      'ref_pelatihan_kolaborator.lokasi',
      'ref_pelatihan_kolaborator.keterangan',
      'ref_pelatihan_kolaborator.berkas_mulai',
      'ref_pelatihan_kolaborator.berkas_lokasi'
    ]);

    return PelatihanResource::collection($requestSearchQuery->result([]));
  }

}
