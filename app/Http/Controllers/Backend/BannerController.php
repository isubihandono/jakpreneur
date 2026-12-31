<?php

namespace App\Http\Controllers\Backend;

use App\Models\Banner;
use Illuminate\Http\Request;
use App\Models\GeneralReferensi;
use App\Utils\RequestSearchQuery;
use App\Repositories\Contracts\BannerRepository;

class BannerController extends BackendController
{
  /**
   * @var BannerRepository
   */
  protected $banner;

  public function __construct(BannerRepository $banner)
  {
    $this->banner = $banner;
  }

  public function index(Request $request)
  {
    $cache_key = 'fp-banner-' . $request->banner . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Banner::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $ref = GeneralReferensi::where('code', $request->banner)->actives()->first();
      if (!$ref) abort(403, 'Referensi tidak ditemukan!');

      $query = $this->banner->select(['id', 'title', 'type', 'description', 'show_start', 'show_end', 'active']);

      if ($request->banner) {
        $query = $query->where('type', $ref->id);
      }
      $query = $query->whereAfterNow()->actives()->orderBy('created_at', 'desc')->get();
      return $query && $query->count() > 0 ? [
        'status' => 'success',
        'data' => $query
      ] : [
        'status' => 'error',
        'data' => null
      ];
      // return !empty($query) ? [
      //   'status' => 'success',
      //   'data' => $query
      // ] : [
      //   'status' => 'error',
      //   'data' => null
      // ];
    });

    return $data;
  }

  public function search(Request $request)
  {
    $query = $this->banner->query()->with('type');

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    // if ($request->get('exportData')) {
    // }

    return $requestSearchQuery->result([
      'id',
      'title',
      'type',
      'description',
      'show_start',
      'show_end',
      'created_at',
      'updated_at',
      'active',
    ]);
  }

  public function all(Request $request)
  {
    $query = $this->banner->query()->get();

    return [
      'items' => $query
    ];
  }

  public function show(Banner $banner)
  {
    return $banner;
  }

  public function store(Request $request)
  {
    $this->authorize('Manage Content');

    $banner = $this->banner->make(
      $request->only(
        'title',
        'type',
        'description',
        'show_start',
        'show_end',
        'active'
      )
    );

    $this->banner->save($banner, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Banner berhasil disimpan.');
  }

  public function update(Banner $banner, Request $request)
  {
    $this->authorize('Manage Content');

    $banner->fill(
      $request->only(
        'title',
        'type',
        'description',
        'show_start',
        'show_end',
        'active'
      )
    );

    $this->banner->save($banner, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Banner berhasil diupdate.');
  }

  public function destroy(Banner $banner, Request $request)
  {
    $this->authorize('Manage Content');

    $this->banner->destroy($banner);

    return $this->redirectResponse($request, 'Banner telah dihapus!');
  }

  public function activeToggle(Banner $banner)
  {
    $this->authorize('Manage Content');
    $banner->update(['active' => !$banner->active]);
  }

  public function batchAction(Request $request)
  {
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->authorize('Manage Content');

        $this->banner->batchDestroy($ids);

        return $this->redirectResponse($request, 'Banner terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Content');

        $this->banner->batchActivate($ids);

        return $this->redirectResponse($request, 'Banner terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Content');

        $this->banner->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Banner terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
