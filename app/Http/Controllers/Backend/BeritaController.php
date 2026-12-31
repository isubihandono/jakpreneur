<?php

namespace App\Http\Controllers\Backend;

use App\Models\Berita;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\BeritaRepository;

class BeritaController extends BackendController
{
  /**
   * @var BeritaRepository
   */
  protected $berita;

  public function __construct(BeritaRepository $berita)
  {
    $this->berita = $berita;
  }

  public function search(Request $request)
  {
    $query = $this->berita->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    return $requestSearchQuery->result([
      'id',
      'title',
      'desc',
      'active'
    ]);
  }

  public function all(Request $request)
  {
    $cache_key = 'fp-berita-all-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Berita::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $query = $this->berita->query()->orderBy('order')->actives();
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

  public function show($berita)
  {
    $berita = Berita::findBySlugOrFail($berita);
    return $berita;
  }

  public function store(Request $request)
  {
    $this->authorize('Manage Content');

    $berita = $this->berita->make(
      $request->only(
        'title',
        'desc'
      )
    );

    $this->berita->save($berita, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Berita berhasil disimpan.');
  }

  public function update($berita_id, Request $request)
  {
    $this->authorize('Manage Content');
    $berita = Berita::findBySlug($berita_id);

    $berita->fill(
      $request->only(
        'title',
        'desc'
      )
    );

    $this->berita->save($berita, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Berita berhasil diupdate.');
  }

  public function destroy($berita, Request $request)
  {
    $this->authorize('Manage Content');
    $berita = Berita::findBySlugOrFail($berita);

    $this->berita->destroy($berita);

    return $this->redirectResponse($request, 'Berita telah dihapus!');
  }

  public function activeToggle($berita)
  {
    $this->authorize('Manage Content');
    $berita = Berita::findBySlugOrFail($berita);
    $berita->update(['active' => !$berita->active]);
  }
}
