<?php

namespace App\Http\Controllers\Backend;

use App\Models\Skpd;
use App\Models\Elearning;
use Illuminate\Http\Request;
use App\Http\Resources\ElearningVideoResource;
use App\Http\Resources\ElearningMateriResource;
use App\Repositories\Contracts\ElearningRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class ElearningController extends BackendController
{
  /**
   * @var ElearningRepository
   */
  protected $slides;

  /**
   * Create a new controller instance.
   *
   * @param ElearningRepository $slides
   */
  public function __construct(ElearningRepository $slides)
  {
    $this->slides = $slides;
  }

  public function index(Request $request)
  {
    $cache_key = 'fp-elearning-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Elearning::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('limit') ? $request->limit : 10;
      $query = $this->slides->select(['id', 'watch_id', 'title', 'description', 'active','nama_penyelenggara', 'type'])->actives();
      return $query->orderBy('created_at', 'desc')->limit($limit)->get();
    });

    return $data;
  }

  public function video(Request $request)
  {
    $cache_key = 'fp-video-elearning-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Elearning::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('perPage') ? $request->perPage : 10;
      $query = $this->slides->select(['id', 'watch_id', 'title', 'description', 'active','nama_penyelenggara', 'type'])
      ->videos()->actives();
      return $query->orderBy('created_at', 'desc')->paginate($limit);
    });

    return ElearningVideoResource::collection($data);
  }

  public function materi(Request $request)
  {
    $cache_key = 'fp-materi-elearning-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Elearning::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('limit') ? $request->limit : 10;
      $query = $this->slides->select(['id', 'watch_id', 'title', 'description', 'active','nama_penyelenggara', 'type'])
      ->materi()->actives();
      return $query->orderBy('created_at', 'desc')->limit($limit)->get();
    });

    return ElearningMateriResource::collection($data);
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
        'slides'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'watch_id',
      'title',
      'description',
      'active',
      'created_at',
      'updated_at',
      'nama_penyelenggara',
      'type',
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
   * @param Elearning $elearning
   *
   * @return Elearning
   */
  public function show($elearning)
  {
    $elearning = Elearning::findBySlugOrFail($elearning);
    return $elearning;
  }

  /**
   * @param StoreElearningRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Elearning');

    $elearning = $this->slides->make(
      $request->only(
        'watch_id',
        'title',
        'description',
        'active',
        'nama_penyelenggara',
        'type'
      )
    );
    $file = $request->type == 1 ? $request->file('slide_image') : $request->file('file_materi');

    $this->slides->save($elearning, $request->input(), $file);

    return $this->redirectResponse($request, 'Elearning berhasil disimpan.');
  }

  /**
   * @param Elearning              $slide
   * @param UpdateElearningRequest $request
   *
   * @return mixed
   */
  public function update($elearning, Request $request)
  {
    $this->authorize('Manage Elearning');
    $elearning = Elearning::findBySlugOrFail($elearning);

    $elearning->fill(
      $request->only('watch_id', 'title', 'description', 'nama_penyelenggara', 'type','active')
    );
    $file = $request->type == 1 ? $request->file('slide_image') : $request->file('file_materi');

    $this->slides->save($elearning, $request->input(), $file);

    return $this->redirectResponse($request, 'Elearning berhasil diupdate.');
  }

  /**
   * @param Elearning    $slide
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($elearning, Request $request)
  {
    $this->authorize('Manage Elearning');
    $elearning = Elearning::findBySlugOrFail($elearning);

    $this->slides->destroy($elearning);

    return $this->redirectResponse($request, 'Elearning telah dihapus!');
  }

  public function activeToggle($elearning)
  {
    $this->authorize('Manage Elearning');
    $elearning = Elearning::findBySlugOrFail($elearning);

    $elearning->update(['active' => !$elearning->active]);
  }

  public function up($elearning,  $prev)
  {
    $this->authorize('Manage Elearning');
    $elearning = Elearning::findBySlugOrFail($elearning);
    $prev = Elearning::findBySlugOrFail($prev);

    $urutan = $elearning->urutan;
    $elearning->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down($elearning,  $next)
  {
    $this->authorize('Manage Elearning');
    $elearning = Elearning::findBySlugOrFail($elearning);
    $next = Elearning::findBySlugOrFail($next);

    $urutan = $elearning->urutan;
    $elearning->update(['urutan' => $next->urutan]);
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
        $this->authorize('Manage Elearning');

        $this->slides->batchDestroy($ids);

        return $this->redirectResponse($request, 'Slide terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Elearning');

        $this->slides->batchActivate($ids);

        return $this->redirectResponse($request, 'Slide terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Elearning');

        $this->slides->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Slide terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
