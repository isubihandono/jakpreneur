<?php

namespace App\Http\Controllers\Backend;

use App\Models\SliderHero;
use Illuminate\Http\Request;
use App\Repositories\Contracts\SliderHeroRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class SliderHeroController extends BackendController
{
  /**
   * @var SliderHeroRepository
   */
  protected $slides;

  /**
   * Create a new controller instance.
   *
   * @param SliderHeroRepository $slides
   */
  public function __construct(SliderHeroRepository $slides)
  {
    $this->slides = $slides;
  }

  public function index(Request $request)
  {
    $cache_key = 'fp-slide-hero-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([SliderHero::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('limit') ? $request->limit : 10;
      $query = $this->slides->select(['id', 'url', 'title', 'description', 'active'])->actives();
      return $query->orderBy('created_at', 'desc')->limit($limit)->get();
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
      'url',
      'title',
      'description',
      'active',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param SliderHero $slide_hero
   *
   * @return SliderHero
   */
  public function show($slide_hero)
  {
    $slide_hero = SliderHero::findBySlugOrFail($slide_hero);
    return $slide_hero;
  }

  /**
   * @param StoreSliderHeroRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Content');

    $slide = $this->slides->make(
      $request->only(
        'title',
        'description',
        'active'
      )
    );

    $this->slides->save($slide, $request->input(), $request->file('slide_image'), $request->file('slide_image_mobile'));
    // $request->merge(['urutan'=>$this->slides->nextUrutan()]);
    // $this->slides->store($request->input());

    return $this->redirectResponse($request, 'Slide berhasil disimpan.');
  }

  /**
   * @param SliderHero              $slide
   * @param UpdateSliderHeroRequest $request
   *
   * @return mixed
   */
  public function update($slide_hero, Request $request)
  {
    $this->authorize('Manage Content');

    $slide_hero = SliderHero::findBySlugOrFail($slide_hero);
    $slide_hero->fill(
      $request->only('title', 'description', 'active')
    );

    $this->slides->save($slide_hero, $request->input(), $request->file('slide_image'), $request->file('slide_image_mobile'));

    return $this->redirectResponse($request, 'Slide berhasil diupdate.');
  }

  /**
   * @param SliderHero    $slide
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($slide_hero, Request $request)
  {
    $this->authorize('Manage Content');
    $slide_hero = SliderHero::findBySlugOrFail($slide_hero);

    $this->slides->destroy($slide_hero);

    return $this->redirectResponse($request, 'Slide telah dihapus!');
  }

  public function activeToggle($slide_hero)
  {
    $this->authorize('Manage Content');
    $slide_hero = SliderHero::findBySlugOrFail($slide_hero);
    $slide_hero->update(['active' => !$slide_hero->active]);
  }

  public function up($slide_hero, $prev)
  {
    $this->authorize('Manage Content');
    $slide_hero = SliderHero::findBySlugOrFail($slide_hero);
    $prev = SliderHero::findBySlugOrFail($prev);

    $urutan = $slide_hero->urutan;
    $slide_hero->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down($slide_hero, $next)
  {
    $this->authorize('Manage Content');
    $slide_hero = SliderHero::findBySlugOrFail($slide_hero);
    $next = SliderHero::findBySlugOrFail($next);
    $urutan = $slide_hero->urutan;
    $slide_hero->update(['urutan' => $next->urutan]);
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
