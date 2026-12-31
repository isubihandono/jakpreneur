<?php

namespace App\Http\Controllers\Backend;

use App\Models\User;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Resources\UserResource;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Repositories\Contracts\RoleRepository;
use App\Repositories\Contracts\UserRepository;

class UserController extends BackendController
{
  /**
   * @var UserRepository
   */
  protected $users;

  /**
   * @var RoleRepository
   */
  protected $roles;

  /**
   * Create a new controller instance.
   *
   * @param UserRepository                             $users
   * @param \App\Repositories\Contracts\RoleRepository $roles
   */
  public function __construct(UserRepository $users, RoleRepository $roles)
  {
    $this->users = $users;
    $this->roles = $roles;
  }

  public function getActiveUserCounter()
  {
    return $this->users->query()->whereActive(true)->count();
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
    $requestSearchQuery = new RequestSearchQuery($request, $this->users->query(), [
      'name',
      'username',
      'alamat',
      'email',
      'ponsel',
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'name',
          'email',
          'active',
          'last_access_at',
          'created_at',
          'updated_at',
        ],
        [
          __('validation.attributes.name'),
          __('validation.attributes.email'),
          __('validation.attributes.active'),
          __('labels.last_access_at'),
          __('labels.created_at'),
          __('labels.updated_at'),
        ],
        'users'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'username',
      'name',
      'email',
      'active',
      'last_access_at',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param User $user
   *
   * @return User
   */
  public function show(User $user)
  {
    if (!$user) {
      throw new GeneralException("User Account yang anda maksud tidak ada!");
    }

    if (!$user->can_edit) {
            // Only Super admin can access himself
      abort(403);
    }
    $res = new UserResource($user);
    return collect($res);
  }

  public function getRoles()
  {
    return $this->roles->getAllowedRoles();
  }

  /**
   * set flag on session to indicate if user login as rekrutmen or normal login
   *
   * @param string $login
   * @return void
   */
  public function setLoginView($login='normal')
  {
    \Log::notice('Set Login View: '.$login);
    session()->put('login_view',$login);
    return redirect()->route('home');
  }

  /**
   * @param StoreUserRequest $request
   *
   * @return mixed
   */
  public function store(StoreUserRequest $request)
  {
    $this->authorize('Manage User');

    $this->users->store($request->input());

    return $this->redirectResponse($request, __('alerts.backend.users.created'));
  }

  /**
   * @param User              $user
   * @param UpdateUserRequest $request
   *
   * @throws \Illuminate\Database\Eloquent\MassAssignmentException
   *
   * @return mixed
   */
  public function update(User $user, UpdateUserRequest $request)
  {
    $this->authorize('Manage Peserta SKPD') || $this->authorize('Manage User');

    $data = $this->users->update($user, $request->input());

    // if ($this->authorize('Manage Peserta SKPD')) {
    //   return redirect('/backend/peserta');
    // } else if ($this->authorize('Manage User')) {
      return $this->redirectResponse($request, __('alerts.backend.users.updated'));
    // }
      // return $data;
  }

  public function resetPassword(Request $request)
  {
    $this->users->resetPassword($request->input());

    return $this->redirectResponse($request, __('alerts.backend.users.updated'));
  }

  /**
   * @param User    $user
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(User $user, Request $request)
  {
    $this->authorize('Manage User');

    //jika user punya profil maka profil terlebih dahulu dihapus baru user tersebut bisa dihapus
    $profil = $user->profil;
    if ($profil)
    {
      try
      {
        $profil->delete();
      }catch(\Exception $ex)
      {
        return $this->redirectResponse($request, 'User tidak bisa dihapus karena profil terkait user tersebut gagal dihapus!','error');
      }
    }

    try
    {
      $this->users->destroy($user);

    }catch(\Exception $ex)
    {
      return $this->redirectResponse($request, 'User tidak bisa dihapus! '. $ex->getMessage(),'error');
    }

    return $this->redirectResponse($request, 'User telah dihapus!');
  }

  /**
   * @param User $user
   *
   * @return mixed
   */
  public function impersonate(User $user)
  {
    $this->authorize('Manage User');

    return $this->users->impersonate($user);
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
        $this->authorize('Manage User');

        $this->users->batchDestroy($ids);

        return $this->redirectResponse($request, __('alerts.backend.users.bulk_destroyed'));
        break;
      case 'enable':
        $this->authorize('Manage User');

        $this->users->batchEnable($ids);

        return $this->redirectResponse($request, __('alerts.backend.users.bulk_enabled'));
        break;
      case 'disable':
        $this->authorize('Manage User');

        $this->users->batchDisable($ids);

        return $this->redirectResponse($request, __('alerts.backend.users.bulk_disabled'));
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function activeToggle(User $user)
  {
    $this->authorize('Manage User');
    //sync profil and user active status
    $toggle = !$user->active;
    if ($user->update(['active' => $toggle]))
    {
      $profil = $user->profil;
      if ($profil && isset($profil->active))
      {
        $profil->update(['active' => $toggle]);
      }
    }
  }
}
