<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\KriteriaKurasiDetailResource;
use App\Http\Resources\KriteriaKurasiResource;
use App\Models\KriteriaKurasi;
use App\Models\KriteriaKurasiDetail;
use App\Repositories\Contracts\KriteriaKurasiRepository;
use App\Utils\RequestSearchQuery;
use Illuminate\Http\Request;

class KriteriaKurasiController extends BackendController
{
  /**
   * @var KriteriaKurasiRepository
   */
  protected $kriteria;

  public function __construct(KriteriaKurasiRepository $kriteria)
  {
    $this->kriteria = $kriteria;
  }

  public function search(Request $request)
  {
    $query = $this->kriteria->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    $result = $requestSearchQuery->result([
      'id',
      'nama',
      'deskripsi',
      'kategori',
      'icon',
      'created_at',
      'active'
    ]);

    return KriteriaKurasiResource::collection($result);
  }

  public function show($kriteria)
  {
    $kriteria = KriteriaKurasi::findBySlugOrFail($kriteria);
    return $kriteria ? new KriteriaKurasiResource($kriteria) : null;
  }

  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $kriteria = $this->kriteria->make(
      $request->only(
        'nama',
        'deskripsi'
      )
    );

    $this->kriteria->save($kriteria, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Kriteria Kurasi berhasil disimpan.');
  }

  public function update($kriteria_id, Request $request)
  {
    $this->authorize('Manage Referensi');
    $kriteria = KriteriaKurasi::findBySlug($kriteria_id);

    $kriteria->fill(
      $request->only(
        'nama',
        'deskripsi'
      )
    );

    $this->kriteria->save($kriteria, $request->input(), $request->file('image'), false);

    return $this->redirectResponse($request, 'Kriteria Kurasi berhasil diupdate.');
  }

  public function destroy($kriteria, Request $request)
  {
    $this->authorize('Manage Referensi');
    $kriteria = KriteriaKurasi::findBySlugOrFail($kriteria);

    $this->kriteria->destroy($kriteria);

    return $this->redirectResponse($request, 'Kriteria Kurasi telah dihapus!');
  }

  // DETAIL
  public function storeDetail($slug, Request $request)
  {
    $this->authorize('Manage Referensi');
    $kriteria = KriteriaKurasi::findBySlug($slug);
    $request->merge([
      'kriteria_id' => $kriteria->id
    ]);

    $detail = KriteriaKurasiDetail::make(
      $request->only(
        'kriteria_id',
        'nama',
        'deskripsi'
      )
    );

    $this->kriteria->saveDetail($detail, $request->input());

    return $this->redirectResponse($request, 'Detail Kriteria Kurasi berhasil disimpan.');
  }

  public function updateDetail($kriteria_id, Request $request)
  {
    $this->authorize('Manage Referensi');
    $detail = KriteriaKurasiDetail::findBySlug($kriteria_id);

    $detail->fill(
      $request->only(
        'nama',
        'deskripsi'
      )
    );

    $this->kriteria->saveDetail($detail, $request->input());

    return $this->redirectResponse($request, 'Detail Kriteria Kurasi berhasil diupdate.');
  }

  public function searchDetail($kriteria, Request $request) {
    $find = KriteriaKurasi::findBySlugOrFail($kriteria);
    $query = KriteriaKurasiDetail::query()->where('kriteria_id', $find->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    $result = $requestSearchQuery->result([
      'id',
      'kriteria_id',
      'nama',
      'deskripsi',
      'created_at',
      'active'
    ]);

    return KriteriaKurasiDetailResource::collection($result);
  }

  public function dropDetail($slug, Request $request)
  {
    $this->authorize('Manage Referensi');
    $detail = KriteriaKurasiDetail::findBySlugOrFail($slug);

    $this->kriteria->dropDetail($detail);

    return $this->redirectResponse($request, 'Detail Kriteria Kurasi telah dihapus!');
  }
}
