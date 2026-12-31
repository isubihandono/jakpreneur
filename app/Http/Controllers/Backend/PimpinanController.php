<?php

namespace App\Http\Controllers\Backend;

use Gate;
use App\Models\User;
use App\Models\ProfilAdmin;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Exceptions\GeneralException;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use App\Models\Role;
use App\Repositories\Contracts\ProfilAdminRepository;
use Carbon\Carbon;

class PimpinanController extends BackendController
{
  /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new kasatpel as well as their
    | validation and creation.
   */

  protected $pimpinan;

  public function __construct(ProfilAdminRepository $pimpinan)
  {
    // $this->middleware('auth');

    $this->pimpinan = $pimpinan;
  }


  public function getActiveCounter()
  {
    return $this->pimpinan->query()->actives()->count();
  }

  public function show(User $pimpinan)
  {
    return $pimpinan;
  }

  public function exist(Request $request)
  {
    // $ada = $this->pimpinan->query()->where('nrk',$request->nrk)->first();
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
    if ($request->has('column') && $request->column == 'created_at') {
      $request->merge(['column' => 'users.created_at']);
    }
    $query = User::query()
      ->select([
        'users.id',
        'users.username',
        'users.name',
        'users.email',
        'users.ponsel',
        'users.created_at',
        'users.active'
      ])
      ->join('role_user', 'role_user.user_id', '=', 'users.id')
      ->join('roles', 'roles.id', '=', 'role_user.role_id')
      ->where('roles.name', 'pimpinan');

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'users.name',
      'users.username',
      'users.email',
      'users.ponsel',
      'users.alamat',
      // 'ref_skpd.nama',
    ]);

    if ($request->get('exportData')) {
      $mapping = $query->get()->map(function ($row) {
        return [
          'Nama Lengkap' => $row->name,
          'Username' => $row->username,
          'Email' => $row->email,
          'Ponsel' => $row->ponsel,
          'Alamat' => $row->alamat,
          'Tanggal Didaftarkan' => $row->created_at ? \Carbon\Carbon::parse($row->created_at)->format('d-m-Y') : '',
          'Aktif' => $row->active ? 'ya':'tidak',
        ];
      });

      return $requestSearchQuery->fastExport($mapping, 'pimpinan_list');
    }

    return $requestSearchQuery->result([
      'users.id',
      'users.username',
      'users.name',
      'users.email',
      'users.ponsel',
      'users.created_at',
      'users.active'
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
    $save = $this->pimpinan->storePimpinan($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Pimpinan baru berhasil ditambahkan!');
    }
    // return $this->redirectResponse($request, 'Pimpinan baru TIDAK BISA ditambahkan!', 'error');
  }

  public function update(User $pimpinan, Request $request)
  {
    // dd($request->nrk);
    $input = [
      'username' => $request->nrk,
      'email' => $request->email,
      'ponsel' => $request->ponsel,
      'alamat' => $request->alamat
    ];
    // dd($input);
    User::whereId('username', $request->nrk)->update($pimpinan, $input);

    return $this->redirectResponse($request, 'Pimpinan berhasil diupdate!');
  }

  /**
   * @param Kasatpel    $user
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(User $pimpinan, Request $request)
  {
    // $admin_skpdRole = Role::where('name', config('pkt.role_pimpinan', 'pimpinan'))->first();

    // dd($request);
    $delete = \DB::table('role_user')->where('user_id', $pimpinan->id)->delete();

    if ($delete) {
      $this->pimpinan->destroyPimpinan($pimpinan);
    }

    return $delete ? $this->redirectResponse($request, 'Pimpinan telah dihapus!', 'success') :
    $this->redirectResponse($request, 'Pimpinan gagal dihapus!', 'error');
  }

  public function activeToggle(User $pimpinan)
  {
    // $pimpinan->update(['active' => !$pimpinan->active]);
    $toggle = !$pimpinan->active;
    if ($pimpinan->update(['active' => $toggle])) {
      //sync active status with related user
      $user = $pimpinan->user;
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
        $this->pimpinan->batchDestroy($ids);

        return $this->redirectResponse($request, 'Hapus masal data Admin SKPD telah berhasil dilakukan!');
        break;
      case 'activate':
        $this->pimpinan->batchActivate($ids);

        return $this->redirectResponse($request, 'Admin SKPD terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->pimpinan->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Admin SKPD terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
