<?php

namespace App\Http\Controllers\Backend;

use Gate;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\ProfilKasatpel;
use App\Models\KasatpelPengganti;
use App\Utils\RequestSearchQuery;
use App\Exceptions\GeneralException;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\ProfilKasatpelRepository;
use App\Repositories\Contracts\KasatpelPenggantiRepository;

class KasatpelPltController extends BackendController
{
  /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new kasatpel as well as their
    | validation and creation.
   */

  protected $kasatpel;

  protected $plt;

  public function __construct(ProfilKasatpelRepository $kasatpel, KasatpelPenggantiRepository $plt)
  {
    // $this->middleware('auth');

    $this->kasatpel = $kasatpel;
    $this->plt = $plt;
  }

  public function show(KasatpelPengganti $plt)
  {
    return $plt;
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
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    $kasatpel = ProfilKasatpel::query();

    $query = $this->plt->select([
      'kasatpel_pengganti.id',
      'kasatpel_pengganti.sampai',
      config('database.default') == 'mysql' ? 'kasatpel_pengganti.keterangan' : \DB::raw('TO_CHAR(kasatpel_pengganti.keterangan) keterangan'),
      'kasatpel_pengganti.created_at',
      'definitif.id as def_id',
      'definitif.nrk as def_nrk',
      'definitif.nama as def_nama',
      'definitif.email as def_email',
      'definitif.ponsel as def_ponsel',
      'definitif.created_at as def_created_at',
      'definitif.kode_skpd as def_kode_skpd',
      'plt.id as plt_id',
      'plt.nrk as plt_nrk',
      'plt.nama as plt_nama',
      'plt.email as plt_email',
      'plt.ponsel as plt_ponsel',
      'plt.created_at as plt_created_at',
      'plt.kode_skpd as plt_kode_skpd',
    ])
      ->joinSub($kasatpel, 'definitif', function ($join) {
        $join->on('kasatpel_pengganti.kasatpel_awal', '=', 'definitif.id');
      })
      ->joinSub($kasatpel, 'plt', function ($join) {
        $join->on('kasatpel_pengganti.kasatpel_baru', '=', 'plt.id');
      })
      ->join('ref_skpd', 'ref_skpd.kode', '=', 'definitif.kode_skpd')
      ->groupBy([
        'kasatpel_pengganti.id',
        'kasatpel_pengganti.sampai',
        config('database.default') == 'mysql' ? 'kasatpel_pengganti.keterangan' : \DB::raw('TO_CHAR(kasatpel_pengganti.keterangan)'),
        'kasatpel_pengganti.created_at',
        'definitif.id',
        'definitif.nrk',
        'definitif.nama',
        'definitif.email',
        'definitif.ponsel',
        'definitif.created_at',
        'definitif.kode_skpd',
        'plt.id',
        'plt.nrk',
        'plt.nama',
        'plt.email',
        'plt.ponsel',
        'plt.created_at',
        'plt.kode_skpd',
      ]);

    // if (auth()->user()->isAdminSkpd()) {
    //   $skpd = optional(auth()->user()->profil)->skpd;
    //   $query = $query->where('plt.kode_skpd', optional($skpd)->kode);
    // }
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }

    $cache_key = KasatpelPengganti::CACHE_TAG . '-search-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([KasatpelPengganti::CACHE_TAG, ProfilKasatpel::CACHE_TAG.$kode_skpd])->remember($cache_key, $cache_time, function () use ($request, $query) {

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'definitif.nama',
        'definitif.nrk',
        'definitif.email',
        'plt.nama',
        'plt.nrk',
        'plt.email',
      ]);

      return $requestSearchQuery->result([]);
    });
    return $data;
  }

  public function searchAll(Request $request)
  {
    $kode_skpd = $request->get('skpd');
    $query = $request->get('q');
    $cari = $this->kasatpel->query()
      ->where("active", true)
      ->where("kode_skpd", $kode_skpd)
      ->where(function ($q) use ($query) {
        $q->where("nama", 'like', "%$query%")
          ->orWhere("nrk", 'like', "%$query%");
      });
    $rows = $cari->get();
    $result = $rows->map(function ($row) {
      return [
        'id' => $row->id,
        'slug_path' => $row->slug_path,
        'nrk' => $row->nrk,
        'nama' => $row->nama,
        'email' => $row->email,
        'ponsel' => $row->ponsel,
        'jabatan' => $row->jabatan,
        'nama_skpd' => $row->nama_skpd,
        'photo' => $row->photo,
      ];
    });
    return [
      'items' => $result,
    ];
  }

  /**
   * Get a validator for an incoming registration request.
   *
   * @param array $data
   *
   * @return \Illuminate\Contracts\Validation\Validator
   */
  protected function validator(array $data)
  {
    return Validator::make($data, [
      'kasatpel_diganti' => 'required',
      'kasatpel_pengganti' => 'required',
      'sampai' => 'required',
    ]);
  }

  public function store(Request $request)
  {
    $this->authorize('Manage Kasatpel SKPD');

    $request->merge(['sampai' => \Carbon\Carbon::parse($request->sampai)]);

    $plt = $this->plt->make(
      $request->only(
        'kasatpel_awal',
        'kasatpel_baru',
        'sampai',
        'keterangan'
      )
    );

    $save = $this->plt->save($plt, $request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Kasatpel pengganti berhasil disimpan!');
    }

    return $this->redirectResponse($request, 'Kasatpel pengganti TIDAK BISA ditambahkan!', 'error');
  }

  /**
   * @param Kasatpel              $user
   * @param UpdateKasatpelRequest $request
   *
   * @throws \Illuminate\Database\Eloquent\MassAssignmentException
   *
   * @return mixed
   */
  public function update(KasatpelPengganti $kasatpel_plt, Request $request)
  {
    $this->authorize('Manage Kasatpel SKPD');

    $request->merge(['sampai' => \Carbon\Carbon::parse($request->sampai)]);
    $kasatpel_plt->fill($request->only(
      'kasatpel_awal',
      'kasatpel_baru',
      'sampai',
      'keterangan'
    ));

    $this->plt->save($kasatpel_plt, $request->input());

    return $this->redirectResponse($request, 'Kasatpel pengganti berhasil diupdate!');
  }

  /**
   * @param Kasatpel    $user
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(KasatpelPengganti $kasatpel_plt, Request $request)
  {
    $this->authorize('Manage Kasatpel SKPD');

    try {
      $this->plt->destroy($kasatpel_plt);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Kasatpel pengganti tidak bisa dihapus!', 'error');
    }

    return $this->redirectResponse($request, 'Kasatpel pengganti telah dihapus!');
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Kasatpel SKPD');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->kasatpel->batchDestroy($ids);

        return $this->redirectResponse($request, 'Hapus masal data Kasatpel Pengganti telah berhasil dilakukan!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
