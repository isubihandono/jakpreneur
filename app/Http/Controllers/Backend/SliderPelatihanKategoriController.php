<?php

namespace App\Http\Controllers\Backend;

// use App\Models\SliderPelatihan;
use Illuminate\Http\Request;
use App\Repositories\Contracts\SliderPelatihanKategoriRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Models\SliderPelatihanKategori;

class SliderPelatihanKategoriController extends BackendController
{
  /**
   * @var SliderPelatihanKategoriRepository
   */
  protected $slides;

  /**
   * Create a new controller instance.
   *
   * @param SliderPelatihanRepository $slides
   */
  public function __construct(SliderPelatihanKategoriRepository $slides)
  {
    $this->slides = $slides;
  }

  public function index(Request $request)
  {
    $idCms = $request->id;
    $cache_key = 'fp-slide-pelatihan-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([SliderPelatihanKategori::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $idCms) {
      $limit = $request->has('limit') ? $request->limit : 10;
      $query = $this->slides->select(['id', 'url', 'title', 'description', 'active','id_cms_pelatihan'])->actives();
      return $query->where('id_cms_pelatihan', $idCms)->orderBy('created_at', 'desc')->limit($limit)->get();
    });

    return response()->json([
      'data' => $data,
    ], 200);
  }

    // kategori
  public function kategori(Request $request)
  {
    $query = SliderPelatihanKategori::query();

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
   * @param SliderPelatihan $slide_pelatihan_kategori
   *
   * @return SliderPelatihan
   */
  public function show($slide_pelatihan_kategori)
  {
    $slide_pelatihan_kategori = SliderPelatihanKategori::findBySlugOrFail($slide_pelatihan_kategori);
    return $slide_pelatihan_kategori;
  }

  /**
   * @param StoreSliderPelatihanRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    // return $request;
    // die();
    $this->authorize('Manage Content');

    $slide = $this->slides->make(
      $request->only(
        'title',
        'description',
        'url',
        'active'
      )
    );

    $this->slides->save($slide, $request->input(), $request->file('slide_image'), $request->file('slide_image_mobile'));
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
  public function update($slide_pelatihan_kategori, Request $request)
  {
    $this->authorize('Manage Content');

    $slide_pelatihan_kategori = SliderPelatihanKategori::findBySlugOrFail($slide_pelatihan_kategori);
    $slide_pelatihan_kategori->fill(
      $request->only('title', 'description', 'active')
    );

    $this->slides->save($slide_pelatihan_kategori, $request->input(), $request->file('slide_image'), $request->file('slide_image_mobile'));

    return $this->redirectResponse($request, 'Slide berhasil diupdate.');
  }

  /**
   * @param SliderPelatihan    $slide
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($slide_pelatihan_kategori, Request $request)
  {
    $this->authorize('Manage Content');
    $slide_pelatihan_kategori = SliderPelatihanKategori::findBySlugOrFail($slide_pelatihan_kategori);

    $this->slides->destroy($slide_pelatihan_kategori);

    return $this->redirectResponse($request, 'Slide telah dihapus!');
  }

  public function activeToggle($slide_pelatihan_kategori)
  {
    $this->authorize('Manage Content');
    $slide_pelatihan_kategori = SliderPelatihanKategori::findBySlugOrFail($slide_pelatihan_kategori);
    $slide_pelatihan_kategori->update(['active' => !$slide_pelatihan_kategori->active]);
  }

  public function up($slide_pelatihan_kategori, $prev)
  {
    $this->authorize('Manage Content');
    $slide_pelatihan_kategori = SliderPelatihanKategori::findBySlugOrFail($slide_pelatihan_kategori);
    $prev = SliderPelatihanKategori::findBySlugOrFail($prev);

    $urutan = $slide_pelatihan_kategori->urutan;
    $slide_pelatihan_kategori->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down($slide_pelatihan_kategori, $next)
  {
    $this->authorize('Manage Content');
    $slide_pelatihan_kategori = SliderPelatihanKategori::findBySlugOrFail($slide_pelatihan_kategori);
    $next = SliderPelatihanKategori::findBySlugOrFail($next);
    $urutan = $slide_pelatihan_kategori->urutan;
    $slide_pelatihan_kategori->update(['urutan' => $next->urutan]);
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
