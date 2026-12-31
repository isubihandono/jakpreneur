<?php

namespace App\Http\Controllers\Backend;

use App\Models\SliderKisah;
use Illuminate\Http\Request;
use App\Http\Resources\KisahResource;
use App\Repositories\Contracts\SliderKisahRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class SliderKisahController extends BackendController
{
  /**
   * @var SliderKisahRepository
   */
  protected $slides;

  /**
   * Create a new controller instance.
   *
   * @param SliderKisahRepository $slides
   */
  public function __construct(SliderKisahRepository $slides)
  {
    $this->slides = $slides;
  }

  public function index(Request $request)
  {
    $cache_key = 'fp-slide-kisah-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([SliderKisah::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('limit') ? $request->limit : 10;
      $query = $this->slides->select(['id', 'watch_id', 'title', 'description', 'active'])->actives();
      return $query->orderBy('created_at', 'desc')->limit($limit)->get();
    });

    return $data;
  }

  public function all(Request $request)
  {
    $cache_key = 'fp-all-slide-kisah-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([SliderKisah::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('perPage') ? $request->perPage : 10;
      $query = $this->slides->select(['id', 'watch_id', 'title', 'description', 'active'])->actives();
      return $query->orderBy('created_at', 'desc')->paginate($limit);
    });
    
    return KisahResource::collection($data);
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
   * @param SliderKisah $slide_kisah
   *
   * @return SliderKisah
   */
  public function show($slide_kisah)
  {
    $slide_kisah = SliderKisah::findBySlugOrFail($slide_kisah);
    return $slide_kisah;
  }

  /**
   * @param StoreSliderKisahRequest $request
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

    return $this->redirectResponse($request, 'Slide berhasil disimpan.');
  }

  /**
   * @param SliderKisah              $slide
   * @param UpdateSliderKisahRequest $request
   *
   * @return mixed
   */
  public function update($slide_kisah, Request $request)
  {
    $this->authorize('Manage Content');
    $slide_kisah = SliderKisah::findBySlugOrFail($slide_kisah);

    $slide_kisah->fill(
      $request->only('watch_id', 'title', 'description', 'active')
    );

    $this->slides->save($slide_kisah, $request->input(), $request->file('slide_image'));

    // $this->slides->update($slide, $request->input());

    return $this->redirectResponse($request, 'Slide berhasil diupdate.');
  }

  /**
   * @param SliderKisah    $slide
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($slide_kisah, Request $request)
  {
    $this->authorize('Manage Content');
    $slide_kisah = SliderKisah::findBySlugOrFail($slide_kisah);

    $this->slides->destroy($slide_kisah);

    return $this->redirectResponse($request, 'Slide telah dihapus!');
  }

  public function activeToggle($slide_kisah)
  {
    $this->authorize('Manage Content');
    $slide_kisah = SliderKisah::findBySlugOrFail($slide_kisah);

    $slide_kisah->update(['active' => !$slide_kisah->active]);
  }

  public function up($slide_kisah,  $prev)
  {
    $this->authorize('Manage Content');
    $slide_kisah = SliderKisah::findBySlugOrFail($slide_kisah);
    $prev = SliderKisah::findBySlugOrFail($prev);

    $urutan = $slide_kisah->urutan;
    $slide_kisah->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down($slide_kisah,  $next)
  {
    $this->authorize('Manage Content');
    $slide_kisah = SliderKisah::findBySlugOrFail($slide_kisah);
    $next = SliderKisah::findBySlugOrFail($next);

    $urutan = $slide_kisah->urutan;
    $slide_kisah->update(['urutan' => $next->urutan]);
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
