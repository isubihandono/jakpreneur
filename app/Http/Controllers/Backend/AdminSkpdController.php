<?php

namespace App\Http\Controllers\Backend;

use Gate;
use Carbon\Carbon;
use App\Models\User;
use App\Models\ProfilAdmin;
use Illuminate\Http\Request;
use App\Exceptions\GeneralException;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\AdminSkpdIndexResource;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\ProfilAdminRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class AdminSkpdController extends BackendController
{
  /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new kasatpel as well as their
    | validation and creation.
   */

  protected $admin_skpd;

  public function __construct(ProfilAdminRepository $admin_skpd)
  {
    // $this->middleware('auth');

    $this->admin_skpd = $admin_skpd;
  }


  public function getActiveCounter()
  {
    return $this->admin_skpd->query()->actives()->count();
  }

  public function show(ProfilAdmin $admin_skpd)
  {
    return $admin_skpd;
  }

  public function exist(Request $request)
  {
    // $ada = $this->admin_skpd->query()->where('nrk',$request->nrk)->first();
    $cek = User::query()->where('username', $request->nrk)->first();
    $ada = null;
    $kode_skpd = null;
    $tahun_aktif = null;

    if ($cek) {
      $cek = $cek->toArray();
      if ($cek['is_admin_skpd']) {
        $ada = User::query()->where('username', $request->nrk)
          ->with(['profilAdminSkpd' => function ($query) {
            $query->with('skpd');
          }])
          ->first();
        $kode_skpd = $ada->profilAdminSkpd['kode_skpd'];
        $tahun_aktif = $ada->profilAdminSkpd['created_at'];
        
      } else if ($cek['is_kasatpel']) {
        
        $ada = User::query()->where('username', $request->nrk)
          ->with(['profilKasatpel' => function ($query) {
            $query->with('skpd');
          }])
          ->first();
        $kode_skpd = $ada->profilKasatpel['kode_skpd'];
        $tahun_aktif = $ada->profilKasatpel['created_at'];
      }
    }

    return $ada ? [
      'status' => true,
      'data' =>
      [
        'kode' => $kode_skpd,
        'tahun' => Carbon::parse($tahun_aktif)->format('Y'),
      ]
    ] :
      [
        'status' => false,
        'data' => [
          'kode' => null,
          'tahun' => null
        ]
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
    if ($request->has('column') && $request->column == 'nama_skpd') {
      $request->merge(['column' => 'ref_skpd.nama']);
    }

    if ($request->get('exportData')) {

      $query = $this->admin_skpd->query()
        ->select([
          'profil_admin.id',
          'profil_admin.nrk',
          'ref_skpd.nama as skpd_nama',
          'profil_admin.nama',
          'profil_admin.alamat',
          'profil_admin.email',
          'profil_admin.ponsel',
          'profil_admin.created_at as tgl_dibuat',
          'profil_admin.active as profil_aktif'
        ])
        ->join('ref_skpd', 'ref_skpd.kode', '=', 'profil_admin.kode_skpd')
        ->join('users', 'users.username', '=', 'profil_admin.nrk')
        ->join('role_user', 'role_user.user_id', '=', 'users.id')
        ->join('roles', 'roles.id', '=', 'role_user.role_id')
        ->where('roles.name', 'admin');

      if (auth()->user()->isAdminSkpd() && !auth()->user()->isAdminUmkm()) {
        $skpd = optional(auth()->user()->profil)->skpd;
        $query = $query->where('kode_skpd', optional($skpd)->kode);
      }

      $query = $query->groupBy([
        'profil_admin.id',
        'profil_admin.nrk',
        'ref_skpd.nama',
        'profil_admin.nama',
        'profil_admin.alamat',
        'profil_admin.email',
        'profil_admin.ponsel',
        'profil_admin.created_at',
        'profil_admin.active'
      ]);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_admin.nama',
        'profil_admin.nrk',
        'profil_admin.email',
        'profil_admin.ponsel',
        'profil_admin.alamat',
        'ref_skpd.nama',
      ]);

      $map = $query->get()->map(function ($row, $no) {
        return [
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'nrk' => "" . $row->nrk . " ",
          'skpd_nama' => $row->skpd_nama,
          'email' => $row->email,
          'ponsel' => $row->ponsel . " ",
          'alamat' => $row->alamat,
          'tgl_dibuat' => $row->tgl_dibuat,
          'profil_aktif' => $row->profil_aktif ? 'ya' : 'tidak',
        ];
      });

      return $requestSearchQuery->fastExport($map, 'admin_skpd_pkt');

    }

    $query = $this->admin_skpd->select([
      'profil_admin.id',
      'profil_admin.nrk',
      'profil_admin.kode_skpd',
      'profil_admin.nama',
      'profil_admin.email',
      'profil_admin.ponsel',
      'profil_admin.created_at',
      'profil_admin.active',
    ])
    ->join('ref_skpd', 'ref_skpd.kode', '=', 'profil_admin.kode_skpd')
        ->join('users', 'users.username', '=', 'profil_admin.nrk')
        ->join('role_user', 'role_user.user_id', '=', 'users.id')
        ->join('roles', 'roles.id', '=', 'role_user.role_id')
        ->where('roles.name', 'admin');
    //return $request;
    if (auth()->user()->isAdminSkpd() && !auth()->user()->isAdminUmkm()) {
      $skpd = optional(auth()->user()->profil)->skpd;
      $query = $query->where('kode_skpd', optional($skpd)->kode);
    }
    // $a = auth()->user()->profil;
    // return $skpd;
    // die();

    $query = $query->groupBy([
      'profil_admin.id',
      'profil_admin.nrk',
      'profil_admin.kode_skpd',
      'profil_admin.nama',
      'profil_admin.email',
      'profil_admin.ponsel',
      'profil_admin.created_at',
      'profil_admin.active',
      'ref_skpd.nama'
    ]);
    $cache_key = ProfilAdmin::CACHE_TAG . '-search-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilAdmin::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_admin.nama',
        'profil_admin.nrk',
        'profil_admin.email',
        'profil_admin.ponsel',
        'profil_admin.alamat',
        'ref_skpd.nama',
      ]);
      $result = $requestSearchQuery->result();
      return AdminSkpdIndexResource::collection($result);
    });
    return $data;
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
      'nrk' => 'required|string|max:24',
      // 'kk' => 'required|string|max:24',
      'email' => 'required|string|email|max:191',
      // 'ponsel' => 'required|string|max:32',
    ]);
  }

  public function store(Request $request)
  {
    $save = $this->admin_skpd->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Admin SKPD baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'Admin SKPD baru TIDAK BISA ditambahkan!', 'error');
  }

  public function update(ProfilAdmin $admin_skpd, Request $request)
  {
    $this->admin_skpd->update($admin_skpd, $request->input());

    return $this->redirectResponse($request, 'Admin SKPD berhasil diupdate!');
  }

  /**
   * @param Kasatpel    $user
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(ProfilAdmin $admin_skpd, Request $request)
  {
    $this->admin_skpd->destroy($admin_skpd);

    return $this->redirectResponse($request, 'Admin SKPD telah dihapus!');
  }

  public function activeToggle(ProfilAdmin $admin_skpd)
  {
    // $admin_skpd->update(['active' => !$admin_skpd->active]);
    $toggle = !$admin_skpd->active;
    if ($admin_skpd->update(['active' => $toggle])) {
      //sync active status with related user
      $user = $admin_skpd->user;
      if ($user) $user->update(['active' => $toggle]);
    }
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->admin_skpd->batchDestroy($ids);

        return $this->redirectResponse($request, 'Hapus masal data Admin SKPD telah berhasil dilakukan!');
        break;
      case 'activate':
        $this->admin_skpd->batchActivate($ids);

        return $this->redirectResponse($request, 'Admin SKPD terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->admin_skpd->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Admin SKPD terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
