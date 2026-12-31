<?php

namespace App\Http\Controllers\Backend\Referensi;

use Illuminate\Http\Request;
use App\Models\PendampinganJenis;
use App\Http\Resources\PendampinganJenisResource;
use App\Http\Controllers\Backend\BackendController;

class PendampinganJenisController extends BackendController
{
  
  public function search(Request $request)
  {
    $search = $request->get('search');
    $column = [
      'created_at' => 'pendampingan_jenis.created_at',
      'id' => 'pendampingan_jenis.id',
      'nama' => 'pendampingan_jenis.nama',
      'active' => 'pendampingan_jenis.lokasi',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'pendampingan_jenis.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');

    $query = PendampinganJenis::select([
      'pendampingan_jenis.id',
      'pendampingan_jenis.nama',
      'pendampingan_jenis.active',
      'pendampingan_jenis.created_at',
      'pendampingan_jenis.updated_at',
    ])
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(pendampingan_jenis.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    $cache_key = PendampinganJenis::CACHE_TAG . '-index-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PendampinganJenis::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $page = $request->get('page');
      $perpage = $request->get('perPage', 9);
      if (empty($page)) return $query->get();
      return $query->paginate($perpage);
    });

    return PendampinganJenisResource::collection($data);
  }

  /**
   * @param JenisPelatihan $jenis_pelatihan
   *
   * @return JenisPelatihan
   */
  public function show(PendampinganJenis $model)
  {
    return new PendampinganJenisResource($model);
  }

  public function store(Request $request)
  {
    // $this->authorize('Manage Content');

    $data = request()->validate([
      'nama' => 'required',
      'active' => 'nullable',
    ]);

    try {
      $saved = PendampinganJenis::create($data);
      return $saved ? response()->json(['status' => true, 'data' => new PendampinganJenisResource($saved), 'message' => 'Input jenis pendampingan BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Input jenis pendampingan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Input jenis pendampingan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  /**
   * @param Pendampingan              $model
   * @param UpdatePendampinganJenis $request
   *
   * @return mixed
   */
  public function update(PendampinganJenis $model, Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'nama' => 'required',
      'active' => 'nullable',
    ]);


    try {
      $model->fill(
        $data
      );
      $saved = $model->save();
      return $saved ? response()->json(['status' => $saved, 'data' => new PendampinganJenisResource($model), 'message' => 'Edit jenis pendampingan BERHASIL disimpan!'], 200) : response()->json(['status' => $saved, 'message' => 'Edit jenis pendampingan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Edit jenis pendampingan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  /**
   * @param Pendampingan    $model
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(PendampinganJenis $model, Request $request)
  {
    // $this->authorize('Manage Content');

    $deleted = $model->delete();
    return $deleted ? response()->json(['status' => true, 'data' => new PendampinganJenisResource($model), 'message' => 'Data jenis pendampingan BERHASIL dihapus!'], 200) : response()->json(['status' => false, 'message' => 'Data jenis pendampingan GAGAL dihapus!'], 504);
  }

  public function activeToggle(PendampinganJenis $model)
  {
    // $this->authorize('Manage Content');
    $saved = $model->update(['active' => !$model->active]);
    return $saved ? response()->json(['status' => true, 'data' => new PendampinganJenisResource($model), 'message' => 'Data jenis pendampingan BERHASIL diupdate!'], 200) : response()->json(['status' => false, 'message' => 'Data jenis pendampingan GAGAL diupdate!'], 504);
  }
}
