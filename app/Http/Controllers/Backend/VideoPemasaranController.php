<?php

namespace App\Http\Controllers\Backend;

use App\Models\VideoPemasaran;
use Illuminate\Http\Request;
use App\Http\Resources\VideoPemasaranResource;
use App\Repositories\Contracts\VideoPemasaranRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class VideoPemasaranController extends BackendController
{
  /**
   * @var VideoPemasaranRepository
   */
  protected $slides;

  /**
   * Create a new controller instance.
   *
   * @param VideoPemasaranRepository $slides
   */
  public function __construct(VideoPemasaranRepository $slides)
  {
    $this->slides = $slides;
  }

  public function index(Request $request)
  {
    $cache_key = 'fp-video-pemasaran' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([VideoPemasaran::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('limit') ? $request->limit : 10;
      $query = $this->slides->select(['id', 'watch_id', 'title', 'description', 'active'])->actives();
      return $query->orderBy('created_at', 'desc')->limit($limit)->get();
    });

    return $data;
  }

  public function all(Request $request)
  {
    $cache_key = 'fp-all-video-pemasaran' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([VideoPemasaran::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('perPage') ? $request->perPage : 10;
      $query = $this->slides->select(['id', 'watch_id', 'title', 'description', 'active'])->actives();
      return $query->orderBy('created_at', 'desc')->paginate($limit);
    });

    return VideoPemasaranResource::collection($data);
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
    ]);
  }

  /**
   * @param VideoPemasaran $video_pemasaran
   *
   * @return VideoPemasaran
   */
  public function show($video_pemasaran)
  {
    $video_pemasaran = VideoPemasaran::findBySlugOrFail($video_pemasaran);
    return $video_pemasaran;
  }

  /**
   * @param StoreVideoPemasaranRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Content');

    $slide = $this->slides->make(
      $request->only(
        'watch_id',
        'title',
        'description',
        'active'
      )
    );

    $this->slides->save($slide, $request->input(), $request->file('slide_image'));

    return $this->redirectResponse($request, 'Video berhasil disimpan.');
  }

  /**
   * @param VideoPemasaran              $slide
   * @param UpdateVideoPemasaranRequest $request
   *
   * @return mixed
   */
  public function update($video_pemasaran, Request $request)
  {
    $this->authorize('Manage Content');
    $video_pemasaran = VideoPemasaran::findBySlugOrFail($video_pemasaran);

    $video_pemasaran->fill(
      $request->only('watch_id', 'title', 'description', 'active')
    );

    $this->slides->save($video_pemasaran, $request->input(), $request->file('slide_image'));

    // $this->slides->update($slide, $request->input());

    return $this->redirectResponse($request, 'Slide berhasil diupdate.');
  }

  /**
   * @param VideoPemasaran    $slide
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($video_pemasaran, Request $request)
  {
    $this->authorize('Manage Content');
    $video_pemasaran = VideoPemasaran::findBySlugOrFail($video_pemasaran);

    $this->slides->destroy($video_pemasaran);

    return $this->redirectResponse($request, 'Slide telah dihapus!');
  }

  public function activeToggle($video_pemasaran)
  {
    $this->authorize('Manage Content');
    $video_pemasaran = VideoPemasaran::findBySlugOrFail($video_pemasaran);

    $video_pemasaran->update(['active' => !$video_pemasaran->active]);
  }

  public function up($video_pemasaran,  $prev)
  {
    $this->authorize('Manage Content');
    $video_pemasaran = VideoPemasaran::findBySlugOrFail($video_pemasaran);
    $prev = VideoPemasaran::findBySlugOrFail($prev);

    $urutan = $video_pemasaran->urutan;
    $video_pemasaran->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down($video_pemasaran,  $next)
  {
    $this->authorize('Manage Content');
    $video_pemasaran = VideoPemasaran::findBySlugOrFail($video_pemasaran);
    $next = VideoPemasaran::findBySlugOrFail($next);

    $urutan = $video_pemasaran->urutan;
    $video_pemasaran->update(['urutan' => $next->urutan]);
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

        $this->slides->batchDestroy($ids);

        return $this->redirectResponse($request, 'Slide terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Content');

        $this->slides->batchActivate($ids);

        return $this->redirectResponse($request, 'Slide terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Content');

        $this->slides->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Slide terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
