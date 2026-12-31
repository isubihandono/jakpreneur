<?php

namespace App\Http\Controllers\Backend\Pendamping;

use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PendampinganRequest;
use App\Models\PendampinganResponse;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PendampinganResponseListResource;
use App\Repositories\Contracts\PesertaTahapanRepository;
use App\Http\Resources\PendampinganResponseSudahResource;
use App\Http\Resources\PendampinganRequestPendampingResource;

class PendampinganResponseController extends BackendController
{

  protected $peserta_tahapan;

  public function __construct(PesertaTahapanRepository $peserta_tahapan)
  {
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function list(Request $request)
  {
    $search = $request->get('search');
    $jenis = $request->get('jenis');
    $status = $request->get('status');
    $skpd_id =  $request->get('skpd', optional(auth()->user()->profil->skpd)->id);  //id skpd
    $column = [
      'created_at' => 'pendampingan_requests.created_at',
      'id' => 'pendampingan_requests.id',
      'jenis' => 'pendampingan_jenis.nama',
      'kode' => 'pendampingan_requests.id',
      'status' => 'pendampingan_requests.status',
      'peserta' => 'profil_peserta.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'pendampingan_requests.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $tahun = $request->get('tahun', date('Y'));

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
      ->join('profil_peserta', 'profil_peserta.id', '=', 'pendampingan_requests.peserta_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->when($tahun, function ($query, $tahun) {
        return $query->whereRaw(config('database.default') == 'mysql' ?
          \DB::raw('YEAR(pendampingan_requests.created_at) = ' . $tahun) : \DB::raw('EXTRACT(YEAR FROM pendampingan_requests.created_at) = ' . $tahun));
      })
      ->when($jenis, function ($query, $jenis) {
        return $query->where('pendampingan_requests.pendampingan_jenis_id', $jenis);
      })
      ->when($status, function ($query, $status) {
        return $query->where('pendampingan_requests.status', $status);
      })
      ->when($skpd_id, function ($query, $skpd_id) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        return $query->whereIn('ref_skpd.id', $skpd_ids);
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(pendampingan_requests.deskripsi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_requests.status) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_requests.jenis_lainnya) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_jenis.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

   // dd(getQueries($query));  

    $cache_key = PendampinganRequest::CACHE_TAG . '-listpendamping-' . $skpd_id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PendampinganRequest::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $page = $request->get('page');
      $perpage = $request->get('perPage', 9);
      if (empty($page)) return $query->get();
      return $query->paginate($perpage);
    });

    return PendampinganRequestPendampingResource::collection($data);
  }

  public function listSudah(Request $request)
  {
    $search = $request->get('search');
    $jenis = $request->get('jenis');
    $status = $request->get('status');
    $pendamping = $request->get('pendamping');
    $skpd_id =  $request->get('skpd', optional(auth()->user()->profil->skpd)->id);  //id skpd
    $column = [
      'created_at' => 'pendampingan_requests.created_at',
      'id' => 'pendampingan_requests.id',
      'jenis' => 'pendampingan_jenis.nama',
      'status' => 'pendampingan_requests.status',
      'kode' => 'pendampingan_requests.id',
      'rating' => 'pendampingan_responses.rating',
      'peserta' => 'profil_peserta.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'pendampingan_requests.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $tahun = $request->get('tahun', date('Y'));

    $query = PendampinganResponse::select([
      'pendampingan_responses.id',
      'pendampingan_responses.peserta_id',
      'pendampingan_responses.pendampingan_id',
      'pendampingan_responses.pendamping_id',
      'pendampingan_responses.deskripsi',
      'pendampingan_responses.rating',
      'pendampingan_responses.saran',
      'pendampingan_responses.created_at',
      'pendampingan_responses.updated_at',
    ])
      ->join('pendampingan_requests', 'pendampingan_requests.id', '=', 'pendampingan_responses.pendampingan_id')
      ->join('pendampingan_jenis', 'pendampingan_jenis.id', '=', 'pendampingan_requests.pendampingan_jenis_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'pendampingan_requests.peserta_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->when($tahun, function ($query, $tahun) {
        return $query->whereRaw(config('database.default') == 'mysql' ?
          \DB::raw('YEAR(pendampingan_requests.created_at) = ' . $tahun) : \DB::raw('EXTRACT(YEAR FROM pendampingan_requests.created_at) = ' . $tahun));
      })
      ->when($jenis, function ($query, $jenis) {
        return $query->where('pendampingan_requests.pendampingan_jenis_id', $jenis);
      })
      ->when($status, function ($query, $status) {
        return $query->where('pendampingan_requests.status', $status);
      })
      ->when($pendamping, function ($query, $pendamping) {
        return $query->where('pendampingan_responses.pendamping_id', $pendamping);
      })
      ->when($skpd_id, function ($query, $skpd_id) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        return $query->whereIn('ref_skpd.id', $skpd_ids);
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(pendampingan_requests.deskripsi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_responses.deskripsi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_responses.saran) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_requests.status) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_requests.jenis_lainnya) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(pendampingan_jenis.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

     // dd(getQueries($query));    

    $cache_key = PendampinganResponse::CACHE_TAG . '-listpendampingsudah-' . $skpd_id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PendampinganResponse::CACHE_TAG . $pendamping])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $page = $request->get('page');
      $perpage = $request->get('perPage', 9);
      if (empty($page)) return $query->get();
      return $query->paginate($perpage);
    });

    return PendampinganResponseSudahResource::collection($data);
  }

  /**
   * @param Pendampingan $model
   *
   * @return Pendampingan
   */
  public function show(PendampinganRequest $model)
  {
    return new PendampinganRequestPendampingResource($model);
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
      'pendampingan_id' => 'required',
      'pendamping_id' => 'required',
      'deskripsi' => 'required',
    ]);

    try {
      //hanya boleh satu pendamping yg menjawab
      $reply = PendampinganResponse::where('pendampingan_id', $data['pendampingan_id'])->first();
      if ($reply) return response()->json(['status' => false, 'message' => 'Input response pendampingan tidak bisa diproses! Pengajuan pendampingan tersebut sudah/sedang diproses.'], 504);

      $saved = PendampinganResponse::create($data);
      if ($saved) {
        $pendampingan = $saved->pendampingan;
        $pendampingan->update(['status' => 'ditindaklanjuti']);
        return response()->json(['status' => true, 'data' => new PendampinganResponseSudahResource($saved), 'message' => 'Input response pendampingan BERHASIL disimpan!'], 200);
      }
      return response()->json(['status' => false, 'message' => 'Input response pendampingan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Input response pendampingan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  /**
   * @param Pendampingan              $model
   * @param UpdatePendampinganResponse $request
   *
   * @return mixed
   */
  public function update(PendampinganResponse $model, Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'deskripsi' => 'required',
    ]);


    try {
      //bisa diupdate jika status belum selesai
    $pendampingan = $model->pendampingan;
    if ($model->pendampingan == 'selesai') return response()->json(['status' => false, 'message' => 'Edit response pendampingan tidak bisa dilakukan! Pengajuan pendampingan tersebut sudah dinyatakan selesai.'], 504);
      $model->fill(
        $data
      );
      $saved = $model->save();
      if ($saved) {
        return response()->json(['status' => true, 'data' => new PendampinganResponseSudahResource($model), 'message' => 'Edit pengajuan pendampingan BERHASIL disimpan!'], 200);
      }
      return response()->json(['status' => false, 'message' => 'Edit pengajuan pendampingan GAGAL disimpan!'], 504);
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
  public function destroy(PendampinganResponse $model, Request $request)
  {
    // $this->authorize('Manage Content');
    //bisa dihapus jika status belum selesai
    $pendampingan = $model->pendampingan;
    if ($pendampingan->status == 'selesai') return response()->json(['status' => false, 'message' => 'Hapus response pendampingan tidak bisa dilakukan! Pengajuan pendampingan tersebut sudah dinyatakan selesai.'], 504);

    $deleted = $model->delete();

    if ($deleted) {
      $pendampingan->update(['status' => 'menunggu']);  //kembalikan status request pendampingan jadi menunggu
      return response()->json(['status' => true, 'data' => new PendampinganRequestPendampingResource($pendampingan),'deleted'=>new PendampinganResponseSudahResource($model), 'message' => 'Data response pendampingan BERHASIL dihapus!'], 200);
    }
    return  response()->json(['status' => false, 'message' => 'Data response pendampingan GAGAL dihapus!'], 504);
  }
}
