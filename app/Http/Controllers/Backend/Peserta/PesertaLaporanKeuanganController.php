<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Exceptions\GeneralException;
use App\Models\PesertaKelompokSasaran;
use App\Models\PesertaLaporanKeuangan;
use App\Http\Resources\PelaporanKeuanganResource;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PelaporanKeuanganIndexResource;
use App\Repositories\Contracts\PesertaTahapanRepository;
use App\Repositories\Contracts\PesertaLaporanKeuanganRepository;
use App\Models\V2\ProfilUsaha;

class PesertaLaporanKeuanganController extends BackendController
{
  /**
   * @var PesertaLaporanKeuanganRepository
   */
  protected $laporan_keuangan;
  protected $peserta_tahapan;

  /**
   * Create a new controller instance.
   *
   * @param PesertaLaporanKeuanganRepository $laporan_keuangan
   */
  public function __construct(PesertaLaporanKeuanganRepository $laporan_keuangan, PesertaTahapanRepository $peserta_tahapan)
  {
    $this->laporan_keuangan = $laporan_keuangan;
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function searchAll($pks = null, Request $request)
  {
    if ($pks != null) {
      $pks = PesertaKelompokSasaran::findBySlug($pks);
      if ($pks) {
        $query = $request->get('q');
        $cari = $this->laporan_keuangan
          ->select([
            'id',
            'peserta_id',
            'peserta_kelompok_sasaran_id',
            'bulan',
            'tahun',
            'nilai_aset',
            'nilai_kewajiban',
            'nilai_modal',
            'saldo_laba_total',
            'keterangan',
            'created_at',
            'updated_at',
          ])
          ->where('peserta_kelompok_sasaran_id', $pks->id)
          ->where("keterangan", 'like', "%$query%");
        return [
          'items' => $cari->get(),
        ];
      } else {
        abort('403', 'Data yang anda maksud tidak ada!');
      }
    }

    $query = $request->get('q');
    $cari = $this->laporan_keuangan
      ->select([
        'id',
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'bulan',
        'tahun',
        'nilai_aset',
        'nilai_kewajiban',
        'nilai_modal',
        'saldo_laba_total',
        'keterangan',
        'created_at',
        'updated_at',
      ])
      ->where("keterangan", 'like', "%$query%");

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

    $query = $this->laporan_keuangan
      ->query()
      ->where('peserta_id', auth()->user()->profil->id)
      ->where('peserta_kelompok_sasaran_id', $pks->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'bulan',
      'tahun',
      'nilai_aset',
      'nilai_kewajiban',
      'nilai_modal',
      'saldo_laba_total',
      'keterangan',
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'bulan',
          'tahun',
          'nilai_aset',
          'nilai_kewajiban',
          'nilai_modal',
          'saldo_laba_total',
          'keterangan',
        ],
        [
          'Bulan',
          'Tahun',
          'Aset',
          'Kewajiban',
          'Modal',
          'Saldo Laba',
          'Keterangan',
        ],
        'laporan_keuangan'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'peserta_id',
      'peserta_kelompok_sasaran_id',
      'bulan',
      'tahun',
      'nilai_aset',
      'nilai_kewajiban',
      'nilai_modal',
      'saldo_laba_total',
      'keterangan',
      'created_at',
      'updated_at',
    ]);
  }

  public function list(PesertaKelompokSasaran $pks, Request $request)
  {
    $search = $request->get('search');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'aset' => 'nilai_aset',
      'kewajiban' => 'nilai_kewajiban',
      'modal' => 'nilai_modal',
      'laba' => 'saldo_laba_total',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaLaporanKeuangan::select([
      'id',
      'peserta_id',
      'peserta_kelompok_sasaran_id',
      'bulan',
      'tahun',
      'nilai_aset',
      'nilai_kewajiban',
      'nilai_modal',
      'saldo_laba_total',
      'status',
      'keterangan',
      'created_at',
      'updated_at'
    ])
      // ->where('peserta_id', $pks->peserta_id)
      ->where('peserta_kelompok_sasaran_id', $pks->id)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("bulan '%" . strtoupper($search) . "%'")
            ->orWhereRaw("tahun like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(keterangan) like '%" . strtoupper($search) . "%'");
        });
      })
     // dd(getQueries($out));
      ->orderBy($orderColumn, $orderDirection);

    $request->merge(['req_pks' => $pks->id]);
    $cache_key = PesertaLaporanKeuangan::CACHE_TAG . '-list-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaLaporanKeuangan::CACHE_TAG . $pks->id])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PelaporanKeuanganResource::collection($data);
  }


  public function daftar($profilUsahaID, Request $request)
  {
     // dd('getEventSudah');
   $getPesertaID = ProfilUsaha::select([
    'users.profil_id as peserta_id'
  ])
  ->join('users', 'users_profil_usaha.user_id','=','users.id')
  ->where('users_profil_usaha.id', $profilUsahaID)->first();
// dd($request);
$idSaya = $getPesertaID->peserta_id;


    $search = $request->get('search');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'aset' => 'nilai_aset',
      'kewajiban' => 'nilai_kewajiban',
      'modal' => 'nilai_modal',
      'laba' => 'saldo_laba_total',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaLaporanKeuangan::select([
      'id',
      'peserta_id',
      'peserta_kelompok_sasaran_id',
      'bulan',
      'tahun',
      'nilai_aset',
      'nilai_kewajiban',
      'nilai_modal',
      'saldo_laba_total',
      'status',
      'keterangan',
      'created_at',
      'updated_at'
    ])
      // ->where('peserta_id', $pks->peserta_id)
      ->where('peserta_kelompok_sasaran_id', $idSaya)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("bulan '%" . strtoupper($search) . "%'")
            ->orWhereRaw("tahun like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(keterangan) like '%" . strtoupper($search) . "%'");
        });
      })
     // dd(getQueries($out));
      ->orderBy($orderColumn, $orderDirection);
// return getQueries($out);
// die();
    $request->merge(['req_pks' => $idSaya]);
    $cache_key = PesertaLaporanKeuangan::CACHE_TAG . '-list-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaLaporanKeuangan::CACHE_TAG . $idSaya])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PelaporanKeuanganResource::collection($data);
  }


  public function listRekomendasi($pks, Request $request)
  {
   // dd($request);
   // return 'list laporan keuangan';
    $search = $request->get('search');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'aset' => 'nilai_aset',
      'kewajiban' => 'nilai_kewajiban',
      'modal' => 'nilai_modal',
      'laba' => 'saldo_laba_total',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaLaporanKeuangan::select([
      'id',
      'peserta_id',
      'peserta_kelompok_sasaran_id',
      'bulan',
      'tahun',
      'nilai_aset',
      'nilai_kewajiban',
      'nilai_modal',
      'saldo_laba_total',
      'status',
      'keterangan',
      'created_at',
      'updated_at'
    ])
      // ->where('peserta_id', $pks->peserta_id)
      ->where('peserta_id', $pks)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("bulan '%" . strtoupper($search) . "%'")
            ->orWhereRaw("tahun like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(keterangan) like '%" . strtoupper($search) . "%'");
        });
      })
    //  dd(getQueries($out));
      ->orderBy($orderColumn, $orderDirection);

    $request->merge(['req_pks' => $pks]);
    $cache_key = PesertaLaporanKeuangan::CACHE_TAG . '-list-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaLaporanKeuangan::CACHE_TAG . $pks])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PelaporanKeuanganResource::collection($data);
  }

  public function index(Request $request)
  {
    $search = $request->get('search');
    $page = $request->get('page');
    $status = $request->get('status');
    $skpd_id =  $request->get('skpd',optional(auth()->user()->profil->skpd)->id);  //id skpd
    $tahun = $request->get('tahun');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'peserta_laporan_keuangan.created_at',
      'status' => 'peserta_laporan_keuangan.status',
      'nama' => 'profil_peserta.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'peserta_laporan_keuangan.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaLaporanKeuangan::select([
      'peserta_laporan_keuangan.id',
      'peserta_laporan_keuangan.peserta_id',
      'peserta_laporan_keuangan.peserta_kelompok_sasaran_id',
      'peserta_laporan_keuangan.bulan',
      'peserta_laporan_keuangan.tahun',
      'peserta_laporan_keuangan.nilai_aset',
      'peserta_laporan_keuangan.nilai_kewajiban',
      'peserta_laporan_keuangan.nilai_modal',
      'peserta_laporan_keuangan.saldo_laba_total',
      'peserta_laporan_keuangan.status',
      'peserta_laporan_keuangan.keterangan',
      'peserta_laporan_keuangan.created_at',
      'peserta_laporan_keuangan.updated_at'
    ])
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_laporan_keuangan.peserta_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->when($tahun, function ($query, $tahun) {
        return $query->where("peserta_laporan_keuangan.tahun", '=', $tahun);
      })
      ->when($skpd_id, function ($query, $skpd_id) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        return $query->whereIn('ref_skpd.id', $skpd_ids);
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(profil_peserta.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(peserta_laporan_keuangan.keterangan) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    $request->merge(['req_skpd_id' => $skpd_id]);
    $cache_key = PesertaLaporanKeuangan::CACHE_TAG . '-indexlist-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaLaporanKeuangan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PelaporanKeuanganIndexResource::collection($data);
  }

  public function validasi(PesertaLaporanKeuangan $model, Request $request)
  {
    // $this->authorize('Cek Perizinan PTSP Sendiri');

    $model->fill(
      $request->only(
        'status'
      )
    );

    // $saved = $this->laporan_keuangan->save($laporan_keuangan, $request->input());
    $saved = $model->save();

    if ($saved && $request->status == 'tervalidasi') {
      $this->peserta_tahapan->inputTahapan(6, $model->peserta_id, $model->peserta_kelompok_sasaran_id);
    }
    if ($saved && $request->status != 'tervalidasi') {
      $pemodalan = PesertaLaporanKeuangan::where('peserta_id',$model->peserta_id)->where('status','tervalidasi')->first();
      if (!$pemodalan) $this->peserta_tahapan->removeTahapan(6, $model->peserta_id, $model->peserta_kelompok_sasaran_id);
    }

    return $saved ? response()->json(['status' => true, 'data' => new PelaporanKeuanganIndexResource($model), 'message' => 'Update Status Validasi Laporan Keuangan BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Update Status Validasi Laporan Keuangan GAGAL disimpan!'], 504);
  }

  /**
   * @param PesertaLaporanKeuangan $laporan_keuangan
   *
   * @return PesertaLaporanKeuangan
   */
  public function show($laporan_keuangan)
  {
    return PesertaLaporanKeuangan::findBySlug($laporan_keuangan);
  }

  /**
   * @param StorePesertaLaporanKeuanganRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    // $this->authorize('Cek Perizinan PTSP Sendiri');

    $laporan_keuangan = $this->laporan_keuangan->make(
      $request->only(
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'bulan',
        'tahun',
        'nilai_aset',
        'nilai_kewajiban',
        'nilai_modal',
        'saldo_laba_total',
        'keterangan'
      )
    );

    $saved = $laporan_keuangan->save();
    // $saved = $this->laporan_keuangan->save($laporan_keuangan, $request->input());

    return $saved ? response()->json(['status' => true, 'data' => new PelaporanKeuanganResource($laporan_keuangan), 'message' => 'Input Laporan Keuangan BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Input Laporan Keuangan GAGAL disimpan!'], 504);

    // return $saved ? $this->redirectResponse($request, 'Laporan Keuangan BERHASIL disimpan.')
    //   : $this->redirectResponse($request, 'Laporan Keuangan GAGAL disimpan.', 'error');
  }

  /**
   * @param PesertaLaporanKeuangan              $laporan_keuangan
   * @param UpdatePesertaLaporanKeuanganRequest $request
   *
   * @return mixed
   */
  public function update($laporan_keuangan, Request $request)
  {
    // $this->authorize('Cek Perizinan PTSP Sendiri');

    $laporan_keuangan = PesertaLaporanKeuangan::findBySlug($laporan_keuangan);
    $laporan_keuangan->fill(
      $request->only(
        'bulan',
        'tahun',
        'nilai_aset',
        'nilai_kewajiban',
        'nilai_modal',
        'saldo_laba_total',
        'keterangan'
      )
    );

    // $saved = $this->laporan_keuangan->save($laporan_keuangan, $request->input());
    $saved = $laporan_keuangan->save();

    return $saved ? response()->json(['status' => true, 'data' => new PelaporanKeuanganResource($laporan_keuangan), 'message' => 'Update Laporan Keuangan BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Update Laporan Keuangan GAGAL disimpan!'], 504);

    // return $saved ? $this->redirectResponse($request, 'Laporan Keuangan BERHASIL disimpan.')
    //   : $this->redirectResponse($request, 'Laporan Keuangan GAGAL disimpan.', 'error');
  }

  /**
   * @param PesertaLaporanKeuangan    $laporan_keuangan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($laporan_keuangan, Request $request)
  {
    // $this->authorize('Cek Perizinan PTSP Sendiri');
    $laporan_keuangan = PesertaLaporanKeuangan::findBySlug($laporan_keuangan);

    $deleted = $this->laporan_keuangan->destroy($laporan_keuangan);
    return $deleted ? response()->json(['status' => true, 'data' => new PelaporanKeuanganResource($laporan_keuangan), 'message' => 'Data Laporan Keuangan BERHASIL dihapus!'], 200) : response()->json(['status' => false, 'message' => 'Data Laporan Keuangan GAGAL dihapus!'], 504);
    // return $this->redirectResponse($request, 'Laporan Keuangan telah dihapus!');
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    // $this->authorize('Cek Perizinan PTSP Sendiri');

    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->laporan_keuangan->batchDestroy($ids);

        return $this->redirectResponse($request, 'Laporan Keuangan terpilih telah dihapus!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
