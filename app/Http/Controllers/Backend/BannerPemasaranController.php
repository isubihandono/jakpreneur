<?php

namespace App\Http\Controllers\Backend;

use App\Models\BannerPemasaran;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\BannerPemasaranRepository;

class BannerPemasaranController extends BackendController
{
  /**
   * @var BannerPemasaranRepository
   */
  protected $banner;

  public function __construct(BannerPemasaranRepository $banner)
  {
    $this->banner = $banner;
  }

  public function search(Request $request)
  {
    $query = $this->banner->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    return $requestSearchQuery->result([
      'id',
      'title',
      'desc',
      'url',
      'order',
      'active'
    ]);
  }

  public function all(Request $request)
  {
    $cache_key = 'fp-banpem-all-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([BannerPemasaran::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $query = $this->banner->query()
      ->when($request->has('type'), function($q) use ($request){
        $q->where('type', $request->type);
      })
      ->orderBy('order')->actives();
      if($request->has('limit')) {
        $query = $query->limit($request->limit);
      }
      $query = $query->get();

      return [
        'items' => $query
      ];
    });

    return $data;
  }

  public function show($banner)
  {
    $banner = BannerPemasaran::findBySlugOrFail($banner);
    return $banner;
  }

  public function store(Request $request)
  {
    $this->authorize('Manage Content');

    $banner = $this->banner->make(
      $request->only(
        'title',
        'desc',
        'url',
        'type',
        'order'
      )
    );

    $this->banner->save($banner, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Banner berhasil disimpan.');
  }

  public function update($banner_id, Request $request)
  {
    $this->authorize('Manage Content');
    $banner = BannerPemasaran::findBySlug($banner_id);

    $banner->fill(
      $request->only(
        'title',
        'desc',
        'url',
        'type',
        'order'
      )
    );

    $this->banner->save($banner, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Banner berhasil diupdate.');
  }

  public function destroy($banner, Request $request)
  {
    $this->authorize('Manage Content');
    $banner = BannerPemasaran::findBySlugOrFail($banner);

    $this->banner->destroy($banner);

    return $this->redirectResponse($request, 'Banner telah dihapus!');
  }

  public function activeToggle($banner)
  {
    $this->authorize('Manage Content');
    $banner = BannerPemasaran::findBySlugOrFail($banner);
    $banner->update(['active' => !$banner->active]);
  }
}
