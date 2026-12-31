<?php

namespace App\Http\Controllers\Backend;

use App\Models\Slider;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Repositories\Contracts\SliderRepository;

class SliderController extends BackendController
{
  /**
   * @var SliderRepository
   */
  protected $slides;

  /**
   * Create a new controller instance.
   *
   * @param SliderRepository $slides
   */
  public function __construct(SliderRepository $slides)
  {
    $this->slides = $slides;
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->slides->select(['id', 'title', 'description','active'])->actives();
    return $query->orderBy('created_at', 'desc')->limit($limit)->get();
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

    $requestSearchQuery = new RequestSearchQuery($request, $query);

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
      'title',
      'description',
      'active',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param Slider $slide
   *
   * @return Slider
   */
  public function show(Slider $slide)
  {
    return $slide;
  }

  /**
   * @param StoreSliderRequest $request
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

    $this->slides->save($slide, $request->input(), $request->file('slide_image'));
    // $request->merge(['urutan'=>$this->slides->nextUrutan()]);
    // $this->slides->store($request->input());

    return $this->redirectResponse($request, 'Slide berhasil disimpan.');
  }

  /**
   * @param Slider              $slide
   * @param UpdateSliderRequest $request
   *
   * @return mixed
   */
  public function update(Slider $slide, Request $request)
  {
    $this->authorize('Manage Content');

    $slide->fill(
      $request->only('title', 'description', 'active')
    );

    $this->slides->save($slide, $request->input(), $request->file('slide_image'));

    // $this->slides->update($slide, $request->input());

    return $this->redirectResponse($request, 'Slide berhasil diupdate.');
  }

  /**
   * @param Slider    $slide
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(Slider $slide, Request $request)
  {
    $this->authorize('Manage Content');

    $this->slides->destroy($slide);

    return $this->redirectResponse($request, 'Slide telah dihapus!');
  }

  public function activeToggle(Slider $slide)
  {
    $this->authorize('Manage Content');
    $slide->update(['active' => !$slide->active]);
  }

  public function up(Slider $slide, Slider $prev)
  {
    $this->authorize('Manage Content');
    $urutan = $slide->urutan;
    $slide->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down(Slider $slide, Slider $next)
  {
    $this->authorize('Manage Content');
    $urutan = $slide->urutan;
    $slide->update(['urutan' => $next->urutan]);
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
