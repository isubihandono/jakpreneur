<?php

namespace App\Http\Controllers\Backend;

use App\Models\SliderKeuangan;
use Illuminate\Http\Request;
use App\Repositories\Contracts\SliderKeuanganRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Models\CmsSliderKeuangan;

class SliderKeuanganController extends BackendController
{
  /**
   * @var SliderKeuanganRepository
   */
  protected $slides;

  /**
   * Create a new controller instance.
   *
   * @param SliderKeuanganRepository $slides
   */
  public function __construct(SliderKeuanganRepository $slides)
  {
    $this->slides = $slides;
  }

  public function index(Request $request)
  {
    $idCms = $request->id;
    $cache_key = 'fp-slide-keuangan-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([SliderKeuangan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $idCms) {
      $limit = $request->has('limit') ? $request->limit : 100;
      $query = $this->slides->select(['id', 'url', 'title', 'description', 'active','id_cms_keuangan'])->actives();
      return $query->where('id_cms_keuangan', $idCms)->orderBy('created_at', 'desc')->limit($limit)->get();
    });

    return response()->json([
      'data' => $data,
    ], 200);
  }

  public function kategori(Request $request)
  {

    // $data = CmsSliderKeuangan::select([
    //   'cms_slider_keuangan.id', 
    //   'cms_slider_keuangan.url', 
    //   'cms_slider_keuangan.title', 
    //   'cms_slider_keuangan.description',
    //   'cms_slider_keuangan.active',
    //   'slider_keuangan.id_cms_keuangan',
    //   'slider_keuangan.id_cms_keuangan'
    //   ])
    //   ->join('slider_keuangan', 'slider_keuangan.id_cms_keuangan', '=', 'cms_slider_keuangan.id')
    //   ->get();

    // $query = $data->groupBy('id_cms_keuangan')->map(function ($q) {
    //   $cek = 1;
    //     return [
    //       'id' => $q->first()->id,
    //       'url' => $q->first()->url,
    //       'title' => $q->first()->title,
    //       'description' => $q->first()->description,
    //       'active' => $q->first()->active,
    //       'cms' => $q->first()->id_cms_keuangan,
    //       'flag' => $cek,
    //     ];
    // })
    // ->values();
    $cache_key = 'fp-slide-keuangan-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([CmsSliderKeuangan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('limit') ? $request->limit : 100;
      $query = CmsSliderKeuangan::select(['id', 'url', 'title', 'description', 'active'])->actives();
      return $query->orderBy('created_at', 'desc')->limit($limit)->get();
    });

    return response()->json([
      'data' => $data,
    ], 200);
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
   * @param SliderKeuangan $slide_keuangan
   *
   * @return SliderKeuangan
   */
  public function show($slide_keuangan)
  {
    $slide_keuangan = SliderKeuangan::findBySlugOrFail($slide_keuangan);
    return $slide_keuangan;
  }

  /**
   * @param StoreSliderKeuanganRequest $request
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
        'active',
        'id_cms_keuangan',
      )
    );

    $this->slides->save(
      $slide, $request->input(), 
      $request->file('slide_image'), 
      $request->file('slide_image_mobile')
    );
    // $request->merge(['urutan'=>$this->slides->nextUrutan()]);
    // $this->slides->store($request->input());

    return $this->redirectResponse($request, 'Slide berhasil disimpan.');
  }

  /**
   * @param SliderKeuangan              $slide
   * @param UpdateSliderKeuanganRequest $request
   *
   * @return mixed
   */
  public function update($slide_keuangan, Request $request)
  {
   
    $this->authorize('Manage Content');

    $slide_keuangan = SliderKeuangan::findBySlugOrFail($slide_keuangan);
    $slide_keuangan->fill(
      $request->only('title', 'description', 'active')
    );

    $this->slides->save($slide_keuangan, $request->input(), $request->file('slide_image'), $request->file('slide_image_mobile'));

    return $this->redirectResponse($request, 'Slide berhasil diupdate.');
  }

  /**
   * @param SliderKeuangan    $slide
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($slide_keuangan, Request $request)
  {
    $this->authorize('Manage Content');
    $slide_keuangan = SliderKeuangan::findBySlugOrFail($slide_keuangan);

    $this->slides->destroy($slide_keuangan);

    return $this->redirectResponse($request, 'Slide telah dihapus!');
  }

  public function activeToggle($slide_keuangan)
  {
    $this->authorize('Manage Content');
    $slide_keuangan = SliderKeuangan::findBySlugOrFail($slide_keuangan);
    $slide_keuangan->update(['active' => !$slide_keuangan->active]);
  }

  public function up($slide_keuangan, $prev)
  {
    $this->authorize('Manage Content');
    $slide_keuangan = SliderKeuangan::findBySlugOrFail($slide_keuangan);
    $prev = SliderKeuangan::findBySlugOrFail($prev);

    $urutan = $slide_keuangan->urutan;
    $slide_keuangan->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down($slide_keuangan, $next)
  {
    $this->authorize('Manage Content');
    $slide_keuangan = SliderKeuangan::findBySlugOrFail($slide_keuangan);
    $next = SliderKeuangan::findBySlugOrFail($next);
    $urutan = $slide_keuangan->urutan;
    $slide_keuangan->update(['urutan' => $next->urutan]);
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
