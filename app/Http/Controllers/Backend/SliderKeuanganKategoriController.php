<?php

namespace App\Http\Controllers\Backend;

// use App\Models\SliderKeuangan;
use Illuminate\Http\Request;
use App\Repositories\Contracts\SliderKeuanganKategoriRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Models\SliderKeuanganKategori;

class SliderKeuanganKategoriController extends BackendController
{
  /**
   * @var SliderKeuanganKategoriRepository
   */
  protected $slides;

  /**
   * Create a new controller instance.
   *
   * @param SliderKeuanganRepository $slides
   */
  public function __construct(SliderKeuanganKategoriRepository $slides)
  {
    $this->slides = $slides;
  }

  public function index(Request $request)
  {
    $idCms = $request->id;
    $cache_key = 'fp-slide-keuangan-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([SliderKeuanganKategori::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $idCms) {
      $limit = $request->has('limit') ? $request->limit : 10;
      $query = $this->slides->select(['id', 'url', 'title', 'description', 'active','id_cms_keuangan'])->actives();
      return $query->where('id_cms_keuangan', $idCms)->orderBy('created_at', 'desc')->limit($limit)->get();
    });

    return response()->json([
      'data' => $data,
    ], 200);
  }

    // kategori
  public function kategori(Request $request)
  {
    $query = SliderKeuanganKategori::query();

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
   * @param SliderKeuangan $slide_keuangan_kategori
   *
   * @return SliderKeuangan
   */
  public function show($slide_keuangan_kategori)
  {
    $slide_keuangan_kategori = SliderKeuanganKategori::findBySlugOrFail($slide_keuangan_kategori);
    return $slide_keuangan_kategori;
  }

  /**
   * @param StoreSliderKeuanganRequest $request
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
   * @param SliderKeuangan              $slide
   * @param UpdateSliderKeuanganRequest $request
   *
   * @return mixed
   */
  public function update($slide_keuangan_kategori, Request $request)
  {
    $this->authorize('Manage Content');

    $slide_keuangan_kategori = SliderKeuanganKategori::findBySlugOrFail($slide_keuangan_kategori);
    $slide_keuangan_kategori->fill(
      $request->only('title', 'description', 'active')
    );

    $this->slides->save($slide_keuangan_kategori, $request->input(), $request->file('slide_image'), $request->file('slide_image_mobile'));

    return $this->redirectResponse($request, 'Slide berhasil diupdate.');
  }

  /**
   * @param SliderKeuangan    $slide
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($slide_keuangan_kategori, Request $request)
  {
    $this->authorize('Manage Content');
    $slide_keuangan_kategori = SliderKeuanganKategori::findBySlugOrFail($slide_keuangan_kategori);

    $this->slides->destroy($slide_keuangan_kategori);

    return $this->redirectResponse($request, 'Slide telah dihapus!');
  }

  public function activeToggle($slide_keuangan_kategori)
  {
    $this->authorize('Manage Content');
    $slide_keuangan_kategori = SliderKeuanganKategori::findBySlugOrFail($slide_keuangan_kategori);
    $slide_keuangan_kategori->update(['active' => !$slide_keuangan_kategori->active]);
  }

  public function up($slide_keuangan_kategori, $prev)
  {
    $this->authorize('Manage Content');
    $slide_keuangan_kategori = SliderKeuanganKategori::findBySlugOrFail($slide_keuangan_kategori);
    $prev = SliderKeuanganKategori::findBySlugOrFail($prev);

    $urutan = $slide_keuangan_kategori->urutan;
    $slide_keuangan_kategori->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down($slide_keuangan_kategori, $next)
  {
    $this->authorize('Manage Content');
    $slide_keuangan_kategori = SliderKeuanganKategori::findBySlugOrFail($slide_keuangan_kategori);
    $next = SliderKeuanganKategori::findBySlugOrFail($next);
    $urutan = $slide_keuangan_kategori->urutan;
    $slide_keuangan_kategori->update(['urutan' => $next->urutan]);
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
