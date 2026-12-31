<?php

namespace App\Http\Controllers\Backend;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Resources\RoleResource;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Repositories\Contracts\RoleRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class RoleController extends BackendController
{
  /**
   * @var RoleRepository
   */
  protected $roles;

  /**
   * Create a new controller instance.
   *
   * @param RoleRepository $roles
   */
  public function __construct(RoleRepository $roles)
  {
    $this->roles = $roles;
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
    if ($request->has('column') && $request->column == 'order') {
      $request->merge(['column' => 'order_']);
    }

    $query = $this->roles->select([
      'roles.id',
      'name',
      'order_',
      'display_name',
      'description',
      'created_at',
      'updated_at',
    ]);


    if ($request->get('exportData')) {
      $requestSearchQuery = new RequestSearchQuery($request, $query);
      return $requestSearchQuery->export(
        [
          'name',
          'order_',
          'display_name',
          'description',
          'created_at',
          'updated_at',
        ],
        [
          __('validation.attributes.name'),
          __('validation.attributes.order'),
          __('validation.attributes.display_name'),
          __('validation.attributes.description'),
          __('labels.created_at'),
          __('labels.updated_at'),
        ],
        'roles'
      );
    }

    $cache_key = Role::CACHE_TAG . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Role::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query);
      $result = $requestSearchQuery->result();
      return RoleResource::collection($result);
    });
    return $data;
    // return $requestSearchQuery->result();
  }

  /**
   * @param Role $role
   *
   * @return Role
   */
  public function show(Role $role)
  {
    return $role;
    // return new RoleResource($role);
  }

  public function getPermissions()
  {
    return config('permissions');
  }

  /**
   * @param StoreRoleRequest $request
   *
   * @return mixed
   */
  public function store(StoreRoleRequest $request)
  {
    $this->authorize('Manage User');

    $this->roles->store($request->input());

    return $this->redirectResponse($request, __('alerts.backend.roles.created'));
  }

  /**
   * @param Role              $role
   * @param UpdateRoleRequest $request
   *
   * @return mixed
   */
  public function update(Role $role, UpdateRoleRequest $request)
  {
    $this->authorize('Manage User');

    $this->roles->update($role, $request->input());

    return $this->redirectResponse($request, __('alerts.backend.roles.updated'));
  }

  /**
   * @param Role    $role
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(Role $role, Request $request)
  {
    $this->authorize('Manage User');

    $this->roles->destroy($role);

    return $this->redirectResponse($request, __('alerts.backend.roles.deleted'));
  }
}
