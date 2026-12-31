<?php

namespace App\Http\Controllers\Backend;

use App\Models\KategoriPilihan;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Repositories\Contracts\KategoriPilihanRepository;

class KategoriPilihanController extends BackendController
{
  /**
   * @var KategoriPilihanRepository
   */
  protected $kategori;

  public function __construct(KategoriPilihanRepository $kategori)
  {
    $this->kategori = $kategori;
  }

  public function search(Request $request)
  {
    $query = $this->kategori->query()->with('jenisUsaha');

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    return $requestSearchQuery->result();
  }

  public function all(Request $request)
  {
    $cache_key = 'fp-katpil-all-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([KategoriPilihan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $query = $this->kategori->query()->orderBy('order')->limit(5)->actives()->get();

      return [
        'items' => $query
      ];
    });

    return $data;
  }

  public function show($kategori)
  {
    $kategori = KategoriPilihan::findBySlugOrFail($kategori);
    return $kategori;
  }

  public function store(Request $request)
  {
    $this->authorize('Manage Content');
    $request->merge([
      'jenis_usaha_id' => $request->jenis_usaha ? $request->jenis_usaha['id'] : null,
    ]);

    $kategori = $this->kategori->make(
      $request->only(
        'jenis_usaha_id',
        'background_color',
        'order'
      )
    );

    $this->kategori->save($kategori, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Kategori berhasil disimpan.');
  }

  public function update($kategori_id, Request $request)
  {
    $this->authorize('Manage Content');
    $kategori = KategoriPilihan::findBySlug($kategori_id);

    $request->merge([
      'jenis_usaha_id' => $request->jenis_usaha ? $request->jenis_usaha['id'] : null,
    ]);

    $kategori->fill(
      $request->only(
        'jenis_usaha_id',
        'background_color',
        'order'
      )
    );

    $this->kategori->save($kategori, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Kategori berhasil diupdate.');
  }

  public function destroy($kategori, Request $request)
  {
    $this->authorize('Manage Content');
    $kategori = KategoriPilihan::findBySlugOrFail($kategori);
    $this->kategori->destroy($kategori);

    return $this->redirectResponse($request, 'Kategori telah dihapus!');
  }

  public function activeToggle($kategori_id, Request $request)
  {
    $this->authorize('Manage Content');
    $kategori = KategoriPilihan::findBySlug($kategori_id);
    $kategori->update(['active' => !$kategori->active]);
  }
}
