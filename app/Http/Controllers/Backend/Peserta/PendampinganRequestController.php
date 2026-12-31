<?php

namespace App\Http\Controllers\Backend\Peserta;

use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PendampinganRequest;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PendampinganRequestListResource;
use App\Repositories\Contracts\PesertaTahapanRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Models\V2\ProfilUsaha;

class PendampinganRequestController extends BackendController
{

  protected $peserta_tahapan;

  public function __construct(PesertaTahapanRepository $peserta_tahapan)
  {
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function list(Request $request)
  {
    
    $peserta = ProfilPeserta::findBySlug($request->peserta);
  
   /*
    $getPesertaID = ProfilUsaha::select([
      'users.profil_id as peserta_id'
    ])
    ->join('users', 'users_profil_usaha.user_id','=','users.id')
    ->where('users_profil_usaha.user_id', $profilUsahaID)->first();
   */
  
   $idSaya = $peserta->id;
   
    $search = $request->get('search');
    $jenis = $request->get('jenis');
    $column = [
      'created_at' => 'pendampingan_requests.created_at',
      'id' => 'pendampingan_requests.id',
      'jenis' => 'pendampingan_jenis.nama',
      'status' => 'pendampingan_requests.status',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'pendampingan_requests.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');

    $query = PendampinganRequest::select([
      'pendampingan_requests.id',
      'pendampingan_requests.peserta_id',
      'pendampingan_requests.pendampingan_jenis_id',
      'pendampingan_requests.jenis_lainnya',
      'pendampingan_requests.deskripsi',
      'pendampingan_requests.status',
      'pendampingan_requests.created_at',
      'pendampingan_requests.updated_at',
      'pendampingan_jenis.nama as jenis_pengajuan'
    ])
      ->join('pendampingan_jenis', 'pendampingan_jenis.id', '=', 'pendampingan_requests.pendampingan_jenis_id')
      ->where('pendampingan_requests.peserta_id', $idSaya)
      ->when($jenis, function ($query, $jenis) {
        return $query->where('pendampingan_requests.pendampingan_jenis_id', $jenis);
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(pendampingan_requests.deskripsi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_requests.status) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_requests.jenis_lainnya) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_jenis.nama) like '%" . strtoupper($search) . "%'");
        });
      })
     ->orderBy($orderColumn, $orderDirection);

    //  return getQueries($query);
    //  die();

    $cache_key = PendampinganRequest::CACHE_TAG . '-index-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PendampinganRequest::CACHE_TAG . $request->peserta_id])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $page = $request->get('page');
      $perpage = $request->get('perPage', 9);
      if (empty($page)) return $query->get(); 
      return $query->paginate($perpage);   
    });

    return PendampinganRequestListResource::collection($data);
  }

  public function listRekomendasi($peserta, Request $request)
  {
    
   // dd($peserta);
    $search = $request->get('search');
    $jenis = $request->get('jenis');
    $column = [
      'created_at' => 'pendampingan_requests.created_at',
      'id' => 'pendampingan_requests.id',
      'jenis' => 'pendampingan_jenis.nama',
      'status' => 'pendampingan_requests.status',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'pendampingan_requests.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');

    $query = PendampinganRequest::select([
      'pendampingan_requests.id',
      'pendampingan_requests.peserta_id',
      'pendampingan_requests.pendampingan_jenis_id',
      'pendampingan_requests.jenis_lainnya',
      'pendampingan_requests.deskripsi',
      'pendampingan_requests.status',
      'pendampingan_requests.created_at',
      'pendampingan_requests.updated_at',
    ])
      ->join('pendampingan_jenis', 'pendampingan_jenis.id', '=', 'pendampingan_requests.pendampingan_jenis_id')
      ->where('pendampingan_requests.peserta_id', $peserta)
      ->when($jenis, function ($query, $jenis) {
        return $query->where('pendampingan_requests.pendampingan_jenis_id', $jenis);
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(pendampingan_requests.deskripsi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_requests.status) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_requests.jenis_lainnya) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_jenis.nama) like '%" . strtoupper($search) . "%'");
        });
      })
     ->orderBy($orderColumn, $orderDirection);

     

    $cache_key = PendampinganRequest::CACHE_TAG . '-index-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PendampinganRequest::CACHE_TAG . $peserta])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $page = $request->get('page');
      $perpage = $request->get('perPage', 9);
      if (empty($page)) return $query->get();
      return $query->paginate($perpage);
    });

    return PendampinganRequestListResource::collection($data);
  }
   
  

  /**
   * @param Pendampingan $model
   *
   * @return Pendampingan
   */
  public function show(PendampinganRequest $model)
  {
    return new PendampinganRequestListResource($model);
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    // $this->authorize('Manage Content');

    $data = request()->validate([
      'peserta_id' => 'required',
      'pendampingan_jenis_id' => 'required',
      'jenis_lainnya' => 'nullable',
      'deskripsi' => 'required',
    ]);

    try {
      //hanya boleh satu pendampingan yg diajukan
       $sedang = PendampinganRequest::where('peserta_id', $data['peserta_id'])
       ->where('status', '!=', 'selesai')
       ->where('status', '!=', 'ditindaklanjuti')
       ->count();
      
      if ($sedang > 0) return response()->json(['status' => false, 'message' => 'Input pengajuan pendampingan tidak bisa diproses! Tunggu pengajuan pendampingan sebelumnya selesai terlebih dahulu.'], 504);

      $data['status'] = 'menunggu';
      $saved = PendampinganRequest::create($data);

      if ($saved) {
        $peserta = ProfilPeserta::find($data['peserta_id']);
        $pks = $peserta->kelompok_sasaran_active;
        $this->peserta_tahapan->inputTahapan(3, $peserta->id, $pks->id);
      }

      return $saved ? response()->json(['status' => true, 'data' => new PendampinganRequestListResource($saved), 'message' => 'Input pengajuan pendampingan BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Input pengajuan pendampingan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Input pengajuan pendampingan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  /**
   * @param Pendampingan              $model
   * @param UpdatePendampinganRequest $request
   *
   * @return mixed
   */
  public function update(PendampinganRequest $model, Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'pendampingan_jenis_id' => 'required',
      'jenis_lainnya' => 'nullable',
      'deskripsi' => 'required',
    ]);


    try {
      //bisa diupdate jika status masih menunggu
      if ($model->status != 'menunggu') return response()->json(['status' => false, 'message' => 'Edit pengajuan pendampingan tidak bisa dilakukan! Pengajuan pendampingan tersebut sedang/sudah diproses.'], 504);
      $model->fill(
        $data
      );
      $saved = $model->save();
      if ($saved) {
        $model = PendampinganRequest::find($model->id);
        return response()->json(['status' => $saved, 'data' => new PendampinganRequestListResource($model), 'message' => 'Edit pengajuan pendampingan BERHASIL disimpan!'], 200);
      }
      return response()->json(['status' => $saved, 'message' => 'Edit pengajuan pendampingan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Edit pengajuan pendampingan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  /**
   * @param Pendampingan    $model
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(PendampinganRequest $model, Request $request)
  {
    // $this->authorize('Manage Content');

    $deleted = $model->delete();

    //jika tidak ada request pendampingan maka hapus peserta_tahapan
    $pendampingan = PendampinganRequest::where('peserta_id', $model->peserta_id)->first();
    if (!$pendampingan) {
      $peserta = ProfilPeserta::find($model->peserta_id);
      $pks = $peserta->kelompok_sasaran_active;
      $this->peserta_tahapan->removeTahapan(3, $peserta->id, $pks->id);
    }
    return $deleted ? response()->json(['status' => true, 'data' => new PendampinganRequestListResource($model), 'message' => 'Data pendampingan BERHASIL dihapus!'], 200) : response()->json(['status' => false, 'message' => 'Data pendampingan GAGAL dihapus!'], 504);
  }

  public function statusSelesai(PendampinganRequest $model, Request $request)
  {
    // $this->authorize('Manage Content');

    $saved = \DB::transaction(function () use ($model, $request) {
      try {
        $reply = $model->response;
        if ($reply) {
          $reply->update([
            'rating' => $request->rating,
            'saran' => $request->saran,
          ]);
        }
        $saved = $model->update([
          'status' => 'selesai',
        ]);

        return $saved;
      } catch (\Exception $ex) {
        return false;
      }
    });
    if ($saved) {
      $model = PendampinganRequest::find($model->id);
      return response()->json(['status' => true, 'data' => new PendampinganRequestListResource($model), 'message' => 'Data pendampingan BERHASIL diupdate!'], 200);
    }
    return response()->json(['status' => false, 'message' => 'Data pendampingan GAGAL diupdate!'], 504);
  }
}
