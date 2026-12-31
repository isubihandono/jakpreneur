<?php

namespace App\Http\Controllers\Backend;

use App\Models\SliderPeserta;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Repositories\Contracts\SliderPesertaRepository;

class SliderPesertaController extends BackendController
{
  /**
   * @var SliderPesertaRepository
   */
  protected $slides;

  /**
   * Create a new controller instance.
   *
   * @param SliderPesertaRepository $slides
   */
  public function __construct(SliderPesertaRepository $slides)
  {
    $this->slides = $slides;
  }

  public function index(Request $request)
  {
    $cache_key = 'fp-slide-peserta-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([SliderPeserta::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('limit') ? $request->limit : 10;
      $query = $this->slides->select(['id', 'peserta_id', 'title', 'description', 'active'])->actives();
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
      'peserta_id',
      'title',
      'description',
      'active',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param SliderPeserta $slide_peserta
   *
   * @return SliderPeserta
   */
  public function show($slide_peserta)
  {
    $slide_peserta = SliderPeserta::findBySlugOrFail($slide_peserta);
    return $slide_peserta;
  }

  /**
   * @param StoreSliderPesertaRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Content');

    $request->merge(['peserta_id' => $request->peserta['id']]);
    $slide = $this->slides->make(
      $request->only(
        'peserta_id',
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
   * @param SliderPeserta              $slide
   * @param UpdateSliderPesertaRequest $request
   *
   * @return mixed
   */
  public function update($slide_peserta, Request $request)
  {
    $this->authorize('Manage Content');
    $slide_peserta = SliderPeserta::findBySlugOrFail($slide_peserta);

    $request->merge(['peserta_id' => $request->peserta['id']]);
    $slide_peserta->fill(
      $request->only('peserta_id', 'title', 'description', 'active')
    );

    $this->slides->save($slide_peserta, $request->input(), $request->file('slide_image'));

    // $this->slides->update($slide, $request->input());

    return $this->redirectResponse($request, 'Slide berhasil diupdate.');
  }

  /**
   * @param SliderPeserta    $slide
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($slide_peserta, Request $request)
  {
    $this->authorize('Manage Content');
    $slide_peserta = SliderPeserta::findBySlugOrFail($slide_peserta);

    $this->slides->destroy($slide_peserta);

    return $this->redirectResponse($request, 'Slide telah dihapus!');
  }

  public function activeToggle($slide_peserta)
  {
    $this->authorize('Manage Content');
    $slide_peserta = SliderPeserta::findBySlugOrFail($slide_peserta);

    $slide_peserta->update(['active' => !$slide_peserta->active]);
  }

  public function up($slide_peserta,  $prev)
  {
    $this->authorize('Manage Content');
    $slide_peserta = SliderPeserta::findBySlugOrFail($slide_peserta);
    $prev = SliderPeserta::findBySlugOrFail($prev);

    $urutan = $slide_peserta->urutan;
    $slide_peserta->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down($slide_peserta,  $next)
  {
    $this->authorize('Manage Content');
    $slide_peserta = SliderPeserta::findBySlugOrFail($slide_peserta);
    $next = SliderPeserta::findBySlugOrFail($next);

    $urutan = $slide_peserta->urutan;
    $slide_peserta->update(['urutan' => $next->urutan]);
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
