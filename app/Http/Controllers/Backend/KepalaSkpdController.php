<?php

namespace App\Http\Controllers\Backend;

use Gate;
use App\Models\User;
use App\Models\ProfilAdmin;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Exceptions\GeneralException;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\ProfilAdminRepository;
use DB;

class KepalaSkpdController extends BackendController
{
  /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new kasatpel as well as their
    | validation and creation.
   */

  protected $kepala_skpd;

  public function __construct(ProfilAdminRepository $kepala_skpd)
  {
    // $this->middleware('auth');

    $this->kepala_skpd = $kepala_skpd;
  }


  public function getActiveCounter()
  {
    return $this->kepala_skpd->query()->actives()->count();
  }

  public function show(ProfilAdmin $kepala_skpd)
  {
    return $kepala_skpd;
  }

  public function exist(Request $request)
  {
    // $ada = $this->kepala_skpd->query()->where('nrk',$request->nrk)->first();
    $ada = User::query()->where('username', $request->nrk)->first();
    return $ada ? ['status' => true] : ['status' => false];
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

      $query = $this->kepala_skpd->query()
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
        ->where('roles.name', 'kepala');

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
          'profil_aktif' => $row->profil_aktif ? 'ya':'tidak',
        ];
      });

      return $requestSearchQuery->fastExport($map, 'kepala_skpd_pkt');


      // $mapping = function ($row) {
      //   return [
      //     'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
      //     'nrk' => "" . $row->nrk . " ",
      //     'skpd_nama' => $row->skpd_nama,
      //     'email' => $row->email,
      //     'ponsel' => $row->ponsel . " ",
      //     'alamat' => $row->alamat,
      //     'tgl_dibuat' => $row->tgl_dibuat,
      //     'profil_aktif' => $row->profil_aktif ? 'ya':'tidak',
      //   ];
      // };
      // $formats =         [
      //   'A' => NumberFormat::FORMAT_TEXT,
      //   'B' => NumberFormat::FORMAT_TEXT,
      //   'C' => NumberFormat::FORMAT_TEXT,
      //   'D' => NumberFormat::FORMAT_TEXT,
      //   'F' => NumberFormat::FORMAT_TEXT,
      //   'G' => NumberFormat::FORMAT_DATE_DATETIME,
      // ];

      // // export($columns, $headings, $fileName, $formats=[],$mapping=false)
      // return $requestSearchQuery->export(
      //   [
      //     'nama',
      //     'nrk',
      //     'skpd_nama',
      //     'email',
      //     'ponsel',
      //     'alamat',
      //     'tgl_dibuat',
      //     'profil_aktif',
      //   ],
      //   [
      //     'Nama Lengkap',
      //     'NRK',
      //     'SKPD',
      //     'Email',
      //     'Ponsel',
      //     'Alamat',
      //     'Tanggal Didaftarkan',
      //     'Aktif',
      //   ],
      //   'kepala_skpd_pkt',
      //   $formats,
      //   $mapping
      // );
    }

    $query = $this->kepala_skpd->query()
      ->join('ref_skpd', 'ref_skpd.kode', '=', 'profil_admin.kode_skpd')
      ->join('users', 'users.username', '=', 'profil_admin.nrk')
      ->join('role_user', 'role_user.user_id', '=', 'users.id')
      ->join('roles', 'roles.id', '=', 'role_user.role_id')
      ->where('roles.name', 'kepala');

    // dd($query->toSql()); 1955878 || 195587
    if (auth()->user()->isAdminSkpd() && !auth()->user()->isAdminUmkm()) {
      $skpd = optional(auth()->user()->profil)->skpd;
      $query = $query->where('kode_skpd', optional($skpd)->kode);
    }

    $query = $query->groupBy([
      'profil_admin.id',
      'profil_admin.nrk',
      'profil_admin.kode_skpd',
      'profil_admin.nama',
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

    return $requestSearchQuery->result([
      'profil_admin.id',
      'profil_admin.nrk',
      'profil_admin.kode_skpd',
      'profil_admin.nama',
      'profil_admin.email',
      'profil_admin.ponsel',
      'profil_admin.created_at',
      'profil_admin.active'
    ]);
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
    $save = $this->kepala_skpd->storeKepalaSkpd($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Kepala SKPD baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'Kepala SKPD baru TIDAK BISA ditambahkan!', 'error');
  }

  public function update(ProfilAdmin $kepala_skpd, Request $request)
  {
    $this->kepala_skpd->update($kepala_skpd, $request->input());

    return $this->redirectResponse($request, 'Kepala SKPD berhasil diupdate!');
  }

  /**
   * @param Kasatpel    $user
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(ProfilAdmin $kepala_skpd, Request $request)
  {

    $deleteUser = User::where('username', $kepala_skpd->nrk)->where('profil_id', $kepala_skpd->id)->first();
    
    if($deleteUser){
      \DB::table('role_user')->where('user_id', $deleteUser->id)->delete();
      $kepala_skpd->delete();      
      $deleteUser->delete();
      return $this->redirectResponse($request, 'Kepala SKPD telah dihapus!');
    }else{
      return $this->redirectResponse($request, 'Gagal Terhapus');
    }
  }

  public function activeToggle(ProfilAdmin $kepala_skpd)
  {
    // $kepala_skpd->update(['active' => !$kepala_skpd->active]);
    $toggle = !$kepala_skpd->active;
    if ($kepala_skpd->update(['active' => $toggle])) {
      //sync active status with related user
      $user = $kepala_skpd->user;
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
        $this->kepala_skpd->batchDestroy($ids);

        return $this->redirectResponse($request, 'Hapus masal data Kepala SKPD telah berhasil dilakukan!');
        break;
      case 'activate':
        $this->kepala_skpd->batchActivate($ids);

        return $this->redirectResponse($request, 'Kepala SKPD terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->kepala_skpd->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Kepala SKPD terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
