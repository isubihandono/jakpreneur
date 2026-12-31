<?php

namespace App\Http\Controllers\Backend;

use App\Models\SliderPelatihan;
use Illuminate\Http\Request;
use App\Repositories\Contracts\SliderPelatihanRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Models\CmsSliderPelatihan;

class SliderPelatihanController extends BackendController
{
  /**
   * @var SliderPelatihanRepository
   */
  protected $slides;

  /**
   * Create a new controller instance.
   *
   * @param SliderPelatihanRepository $slides
   */
  public function __construct(SliderPelatihanRepository $slides)
  {
    $this->slides = $slides;
  }

  public function index(Request $request)
  {
    visitor()->visit();
    $idCms = $request->id;
    $cache_key = 'fp-slide-pelatihan-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([SliderPelatihan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $idCms) {
      $limit = $request->has('limit') ? $request->limit : 100;
      $query = $this->slides->select(['id', 'url', 'title', 'description', 'active','id_cms_pelatihan'])->actives();
      return $query->where('id_cms_pelatihan', $idCms)->orderBy('created_at', 'desc')->limit($limit)->get();
      
    });

    return response()->json([
      'data' => $data,
    ], 200);
  }

  public function kategori(Request $request)
  {

     // die();
    // $data = CmsSliderPelatihan::select([
    //   'cms_slider_pelatihan.id', 
    //   'cms_slider_pelatihan.url', 
    //   'cms_slider_pelatihan.title', 
    //   'cms_slider_pelatihan.description',
    //   'cms_slider_pelatihan.active',
    //   'slider_pelatihan.id_cms_pelatihan',
    //   'slider_pelatihan.id_cms_pelatihan'
    //   ])
    //   ->join('slider_pelatihan', 'slider_pelatihan.id_cms_pelatihan', '=', 'cms_slider_pelatihan.id')
    //   ->get();

    // $query = $data->groupBy('id_cms_pelatihan')->map(function ($q) {
    //   $cek = 1;
    //     return [
    //       'id' => $q->first()->id,
    //       'url' => $q->first()->url,
    //       'title' => $q->first()->title,
    //       'description' => $q->first()->description,
    //       'active' => $q->first()->active,
    //       'cms' => $q->first()->id_cms_pelatihan,
    //       'flag' => $cek,
    //     ];
    // })
    // ->values();
    $cache_key = 'fp-slide-pelatihan-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([CmsSliderPelatihan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $limit = $request->has('limit') ? $request->limit : 100;
      $query = CmsSliderPelatihan::select(['id', 'url', 'title', 'description', 'active'])->actives();
      return $query->visitor()->visit()->orderBy('created_at', 'desc')->limit($limit)->get();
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
   * @param SliderPelatihan $slide_pelatihan
   *
   * @return SliderPelatihan
   */
  public function show($slide_pelatihan)
  {
    $slide_pelatihan = SliderPelatihan::findBySlugOrFail($slide_pelatihan);
    return $slide_pelatihan;
  }

  /**
   * @param StoreSliderPelatihanRequest $request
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
        'id_cms_pelatihan',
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
   * @param SliderPelatihan              $slide
   * @param UpdateSliderPelatihanRequest $request
   *
   * @return mixed
   */
  public function update($slide_pelatihan, Request $request)
  {
   
    $this->authorize('Manage Content');

    $slide_pelatihan = SliderPelatihan::findBySlugOrFail($slide_pelatihan);
    $slide_pelatihan->fill(
      $request->only('title', 'description', 'active')
    );

    $this->slides->save($slide_pelatihan, $request->input(), $request->file('slide_image'), $request->file('slide_image_mobile'));

    return $this->redirectResponse($request, 'Slide berhasil diupdate.');
  }

  /**
   * @param SliderPelatihan    $slide
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($slide_pelatihan, Request $request)
  {
    $this->authorize('Manage Content');
    $slide_pelatihan = SliderPelatihan::findBySlugOrFail($slide_pelatihan);

    $this->slides->destroy($slide_pelatihan);

    return $this->redirectResponse($request, 'Slide telah dihapus!');
  }

  public function activeToggle($slide_pelatihan)
  {
    $this->authorize('Manage Content');
    $slide_pelatihan = SliderPelatihan::findBySlugOrFail($slide_pelatihan);
    $slide_pelatihan->update(['active' => !$slide_pelatihan->active]);
  }

  public function up($slide_pelatihan, $prev)
  {
    $this->authorize('Manage Content');
    $slide_pelatihan = SliderPelatihan::findBySlugOrFail($slide_pelatihan);
    $prev = SliderPelatihan::findBySlugOrFail($prev);

    $urutan = $slide_pelatihan->urutan;
    $slide_pelatihan->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down($slide_pelatihan, $next)
  {
    $this->authorize('Manage Content');
    $slide_pelatihan = SliderPelatihan::findBySlugOrFail($slide_pelatihan);
    $next = SliderPelatihan::findBySlugOrFail($next);
    $urutan = $slide_pelatihan->urutan;
    $slide_pelatihan->update(['urutan' => $next->urutan]);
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
