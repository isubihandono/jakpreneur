<?php

namespace App\Http\Controllers\Backend;

use App\Models\Kolaborator;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Repositories\Contracts\KolaboratorRepository;

class KolaboratorController extends BackendController
{
  /**
   * @var KolaboratorRepository
   */
  protected $repos;

  /**
   * Create a new controller instance.
   *
   * @param KolaboratorRepository $repos
   */
  public function __construct(KolaboratorRepository $repos)
  {
    $this->repos = $repos;
  }

  public function index(Request $request)
  {
    $cache_key = 'fp-slide-kolab-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Kolaborator::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('limit') ? $request->limit : null;
      $query = $this->repos->select(['id', 'url', 'title', 'description', 'active'])->actives();
      // return $query->orderBy('created_at', 'asc')->get();
      return $query->orderBy('created_at', 'asc')->limit($limit)->get();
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
    $query = $this->repos->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'title',
      'description',
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'title',
          'description',
        ],
        [
          'Title',
          'Description',
        ],
        'repos'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'url',
      'title',
      'description',
      'active',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param Kolaborator $kolaborator
   *
   * @return Kolaborator
   */
  public function show($kolaborator)
  {
    $kolaborator = Kolaborator::findBySlugOrFail($kolaborator);
    return $kolaborator;
  }

  /**
   * @param StoreKolaboratorRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Content');

    $kolaborator = $this->repos->make(
      $request->only(
        'url',
        'title',
        'description',
        'active'
      )
    );

    $this->repos->save($kolaborator, $request->input(), $request->file('image'));
    // $request->merge(['urutan'=>$this->repos->nextUrutan()]);
    // $this->repos->store($request->input());

    return $this->redirectResponse($request, 'Kolaborator berhasil disimpan.');
  }

  /**
   * @param Kolaborator              $kolaborator
   * @param UpdateKolaboratorRequest $request
   *
   * @return mixed
   */
  public function update($kolaborator, Request $request)
  {
    $this->authorize('Manage Content');
    $kolaborator = Kolaborator::findBySlugOrFail($kolaborator);

    $kolaborator->fill(
      $request->only('url', 'title', 'description', 'active')
    );

    $this->repos->save($kolaborator, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Kolaborator berhasil diupdate.');
  }

  /**
   * @param Kolaborator    $kolaborator
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($kolaborator, Request $request)
  {
    $this->authorize('Manage Content');
    $kolaborator = Kolaborator::findBySlugOrFail($kolaborator);

    $this->repos->destroy($kolaborator);

    return $this->redirectResponse($request, 'Kolaborator telah dihapus!');
  }

  public function activeToggle($kolaborator)
  {
    $this->authorize('Manage Content');
    $kolaborator = Kolaborator::findBySlugOrFail($kolaborator);

    $kolaborator->update(['active' => !$kolaborator->active]);
  }

  public function up($kolaborator,  $prev)
  {
    $this->authorize('Manage Content');
    $kolaborator = Kolaborator::findBySlugOrFail($kolaborator);
    $prev = Kolaborator::findBySlugOrFail($prev);

    $urutan = $kolaborator->urutan;
    $kolaborator->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down($kolaborator,  $next)
  {
    $this->authorize('Manage Content');
    $kolaborator = Kolaborator::findBySlugOrFail($kolaborator);
    $next = Kolaborator::findBySlugOrFail($next);

    $urutan = $kolaborator->urutan;
    $kolaborator->update(['urutan' => $next->urutan]);
    $next->update(['urutan' => $urutan]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->authorize('Manage Content');

        $this->repos->batchDestroy($ids);

        return $this->redirectResponse($request, 'Kolaborator terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Content');

        $this->repos->batchActivate($ids);

        return $this->redirectResponse($request, 'Kolaborator terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Content');

        $this->repos->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Kolaborator terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
