<?php

namespace App\Http\Controllers\Backend\Referensi;

use Illuminate\Http\Request;
use App\Models\InkubasiUsaha;
use App\Utils\RequestSearchQuery;
use App\Http\Resources\InkubasiUsahaResource;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\InkubasiUsahaRepository;

class InkubasiUsahaController extends BackendController
{
  /**
   * @var InkubasiUsahaRepository
   */
  protected $repos;

  /**
 * Create a new controller instance.
 *
 * @param InkubasiUsahaRepository $repos
 */

  public function __construct(InkubasiUsahaRepository $repos)
  {
    $this->repos = $repos;
  }

  public function index(Request $request)
  {
    $limit = $request->has('perPage') ? $request->perPage : 4;
    $query = $this->repos->select([
      'id',
      'nama',
      'keterangan',
      'penyelenggara',
      'tanggal_mulai',
      'tanggal_selesai',
      'lokasi',
      'active'
      ])->actives();

    return InkubasiUsahaResource::collection($query->paginate($limit));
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
    $query = $this->repos->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'id',
          'nama',
          'keterangan',
          'tanggal_mulai',
          'tanggal_selesai',
          'lokasi',
          'active'
        ],
        [
          'Nama',
          'Keterangan',
          'Tanggal Mulai',
          'Tanggal Selesai',
          'Lokasi',
          'Active'
        ],
        'repos'
      );
    }

    $result = $requestSearchQuery->result([
      'id',
      'nama',
      'keterangan',
      'tanggal_mulai',
      'tanggal_selesai',
      'lokasi',
      'active'
    ]);

    return InkubasiUsahaResource::collection($result);
  }

  /**
   * @param InkubasiUsaha
   *
   * @return InkubasiUsaha
   */
  public function show($inkubasiUsaha)
  {
    $inkubasiUsaha = InkubasiUsaha::findBySlugOrFail($inkubasiUsaha);
    return $inkubasiUsaha ? new InkubasiUsahaResource($inkubasiUsaha) : null;
  }

  /**
   * @param StoreInkubasiUsaha Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Content');
    $inkubasiUsaha = $this->repos->make(
      $request->only(
        'nama',
        'keterangan',
        'penyelenggara',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'active'
      )
    );

    $this->repos->save($inkubasiUsaha, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Inkubasi Usaha berhasil disimpan.');
  }

  /**
   * @param InkubasiUsaha
   * @param UpdateInkubasiUsahaRequest
   *
   * @return mixed
   */
  public function update($slug, Request $request)
  {
    $this->authorize('Manage Content');
    $inkubasiUsaha = InkubasiUsaha::findBySlugOrFail($slug);

    $inkubasiUsaha->fill(
      $request->only(
        'nama',
        'keterangan',
        'penyelenggara',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'active'
      )
    );

    $this->repos->save($inkubasiUsaha, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Inkubasi Usaha berhasil diupdate.');
  }

  /**
   * @param InkubasiUsaha
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($slug, Request $request)
  {
    $this->authorize('Manage Content');
    $inkubasiUsaha = InkubasiUsaha::findBySlugOrFail($slug);

    $this->repos->destroy($inkubasiUsaha);

    return $this->redirectResponse($request, 'Inkubasi Usaha telah dihapus!');
  }

  public function activeToggle($slug)
  {
    $this->authorize('Manage Content');
    $inkubasiUsaha = inkubasiUsaha::findBySlugOrFail($slug);

    $inkubasiUsaha->update(['active' => !$inkubasiUsaha->active]);
  }
}
