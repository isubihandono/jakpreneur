<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\Skpd;
use App\Models\Tahapan;
use App\Models\Pendampingan;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaTahapan;
use App\Models\PesertaPendampingan;
use App\Http\Resources\PendampinganResource;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PesertaPendampinganIndexResource;
use App\Repositories\Contracts\PesertaTahapanRepository;

class PendampinganController extends BackendController
{

  protected $peserta_tahapan;

  public function __construct(PesertaTahapanRepository $peserta_tahapan)
  {
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function index(Request $request)
  {
    $search = $request->get('search');
    $cara = $request->get('cara');
    $skpd_id = $request->get('skpd_id', optional(optional(auth()->user()->profil)->skpd)->id);
    $column = [
      'created_at' => 'ref_pendampingan.created_at',
      'nama' => 'ref_pendampingan.nama',
      'lokasi' => 'ref_pendampingan.lokasi',
      'jadwal' => 'ref_pendampingan.mulai',
      'skpd' => 'ref_skpd.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_pendampingan.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $tahun = $request->get('tahun', date('Y'));

    $query = Pendampingan::select([
      'ref_pendampingan.id',
      'ref_pendampingan.nama',
      'ref_pendampingan.cara', //offline: tatap muka, online: video conference
      'ref_pendampingan.lokasi',
      'ref_pendampingan.keterangan',
      'ref_pendampingan.mulai',
      'ref_pendampingan.selesai',
      'ref_pendampingan.quota',
      'ref_pendampingan.skpd_id',
      'ref_pendampingan.active',
      'ref_pendampingan.created_by',
      'ref_pendampingan.created_at',
      'ref_pendampingan.updated_at',
    ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pendampingan.skpd_id')
      ->when($tahun, function ($query, $tahun) {
        return $query->whereRaw(config('database.default') == 'mysql' ?
          \DB::raw('YEAR(ref_pendampingan.mulai) = ' . $tahun) : \DB::raw('EXTRACT(YEAR FROM ref_pendampingan.mulai) = ' . $tahun));
      })
      ->when($cara, function ($query, $cara) {
        return $query->where('ref_pendampingan.cara', $cara);
      })
      ->when($skpd_id, function ($query, $skpd_id) use (&$request) {
      $skpd = Skpd::find($skpd_id);
      $skpd_ids = $this->mappingSkpd($skpd->kode);
        if (!auth()->user()->isAdminUmkm()) {
          $request->merge(['req_skpd_ids' => $skpd_ids]);
          return $query->whereIn('ref_pendampingan.skpd_id', $skpd_ids);
        }
        return $query;
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_pendampingan.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pendampingan.lokasi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pendampingan.keterangan) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    $cache_key = Pendampingan::CACHE_TAG . '-index-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Pendampingan::CACHE_TAG.$skpd_id])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $page = $request->get('page');
      $perpage = $request->get('perPage', 9);
      if (empty($page)) return $query->get();
      return $query->paginate($perpage);
    });

    return PendampinganResource::collection($data);
  }

  public function indexPeserta(Pendampingan $model, Request $request)
  {
    $search = $request->get('search');
    $skpd_id = $request->get('skpd_id', optional(optional(auth()->user()->profil)->skpd)->id);
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'peserta_pendampingan.created_at',
      'nama' => 'profil_peserta.nama',
      'status_absensi' => 'peserta_pendampingan.status_absensi',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'profil_peserta.nama' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaPendampingan::select([
      'peserta_pendampingan.id',
      'peserta_pendampingan.peserta_id',
      'peserta_pendampingan.pendampingan_id',
      'peserta_pendampingan.status_absensi', //menunggu,hadir,absen
      'peserta_pendampingan.catatan',
      'peserta_pendampingan.created_by',
      'peserta_pendampingan.created_at',
      'peserta_pendampingan.updated_at',
    ])
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pendampingan.peserta_id')
      // ->join('users', 'users.username', '=', 'profil_peserta.nik')
      ->join('ref_pendampingan', 'ref_pendampingan.id', '=', 'peserta_pendampingan.pendampingan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pendampingan.skpd_id')
      ->where('peserta_pendampingan.pendampingan_id', $model->id)
      ->when($skpd_id, function ($query, $skpd_id) use (&$request) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        if (!auth()->user()->isAdminUmkm()) {
          $request->merge(['req_skpd_ids' => $skpd_ids]);
          return $query->whereIn('ref_pendampingan.skpd_id', $skpd_ids);
        }
        return $query;
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(profil_peserta.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.alamat) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    $cache_key = PesertaPendampingan::CACHE_TAG . '-list-' . $model->id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaPendampingan::CACHE_TAG.$model->id])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PesertaPendampinganIndexResource::collection($data);
  }

  public function addPeserta(Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'peserta_id' => 'required',
      'peserta_kelompok_sasaran_id' => 'required',
      'pendampingan_id' => 'required',
      'status_absensi' => 'nullable',
    ]);

    try {
      $in = [
        'peserta_id' => $data['peserta_id'],
        'pendampingan_id' => $data['pendampingan_id'],
        'peserta_kelompok_sasaran_id' => $data['peserta_kelompok_sasaran_id'],
        'status_absensi' => 'menunggu',
        'created_by' => auth()->user()->id,
      ];
      $saved = PesertaPendampingan::create($data);
      return $saved ? response()->json(['status' => true, 'data' => new PesertaPendampinganIndexResource($saved), 'message' => 'Tambah peserta pendampingan BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Tambah peserta pendampingan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Tambah peserta pendampingan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  public function addPesertaMulti(Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'peserta_id' => 'required',
      'pendampingan_id' => 'required',
      'status_absensi' => 'nullable',
    ]);

    try {
      $add = [];
      foreach ($data['peserta_id'] as $peserta_id) {
        $peserta = ProfilPeserta::find($peserta_id);
        if ($peserta) {
          $pks = $peserta->kelompok_sasaran_active;
          if ($pks) {
            $in = [
              'peserta_id' => $peserta->id,
              'pendampingan_id' => $data['pendampingan_id'],
              'peserta_kelompok_sasaran_id' => $pks->id,
              'status_absensi' => 'menunggu',
              'created_by' => auth()->user()->id,
            ];
            $exist = PesertaPendampingan::where([
              'peserta_id' => $peserta->id,
              'pendampingan_id' => $data['pendampingan_id'],
              'peserta_kelompok_sasaran_id' => $pks->id,
            ])->first();
            if ($exist) continue; //sudah terdaftar, skip aja
            $saved = PesertaPendampingan::create($in);
            if ($saved) {
              // $this->peserta_tahapan->inputTahapan(4, $saved->peserta_id, $saved->peserta_kelompok_sasaran_id);
              $add[] = new PesertaPendampinganIndexResource($saved);
            }
          }
        }
      }

      return response()->json(['status' => true, 'data' => $add, 'message' => 'Tambah peserta pendampingan BERHASIL disimpan!'], 200);

      // return $saved ? response()->json(['status' => true, 'data' => new PesertaPendampinganIndexResource($saved), 'message' => 'Tambah peserta pendampingan BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Tambah peserta pendampingan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Tambah peserta pendampingan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  public function absensiPeserta(PesertaPendampingan $model, Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'status_absensi' => 'required',
    ]);

    try {
      $model->status_absensi = $data['status_absensi'];
      $saved = $model->save();
      if (!$saved) return response()->json(['status' => false, 'message' => 'Absensi peserta pendampingan GAGAL disimpan!'], 504);
      //tambahkan tahapan pendampingan jika status_absensi=hadir
      //hapus tahapan pendampingan jika status_absensi=absen
      if ($data['status_absensi'] == 'hadir') {
        $this->peserta_tahapan->inputTahapan(3, $model->peserta_id, $model->peserta_kelompok_sasaran_id);
      } else {
        $this->peserta_tahapan->removeTahapan(3, $model->peserta_id, $model->peserta_kelompok_sasaran_id);
      }
      return response()->json(['status' => true, 'data' => new PesertaPendampinganIndexResource($model), 'message' => 'Absensi peserta pendampingan BERHASIL disimpan!'], 200);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Absensi peserta pendampingan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  public function destroyPeserta(PesertaPendampingan $model)
  {
    // $this->authorize('Manage Content');

    $deleted = $model->delete();
    //hapus peserta tahapan jika ternyata tidak ada pendampingan lainya yg dihadiri
    $pendampingan = PesertaPendampingan::where('peserta_id',$model->peserta_id)->where('status_absensi','hadir')->first();
    if (!$pendampingan)
    {
      $this->peserta_tahapan->removeTahapan(3, $model->peserta_id, $model->peserta_kelompok_sasaran_id);
    }

    return $deleted ? response()->json(['status' => true, 'data' => new PesertaPendampinganIndexResource($model), 'message' => 'Data pendaftaran pendampingan BERHASIL dihapus!'], 200) : response()->json(['status' => false, 'message' => 'Data pendaftaran pendampingan GAGAL dihapus!'], 504);
  }

  public function showPeserta(PesertaPendampingan $model)
  {
    return new PesertaPendampinganIndexResource($model);
  }

  /**
   * @param Pendampingan $model
   *
   * @return Pendampingan
   */
  public function show(Pendampingan $model)
  {
    return new PendampinganResource($model);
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
      'nama' => 'required',
      'cara' => 'required',
      'lokasi' => 'nullable',
      'keterangan' => 'nullable',
      'mulai' => 'required',
      // 'selesai' => 'nullable',
      'quota' => 'required',
      'skpd_id' => 'required',
    ]);

    try {
      $in = array_merge($data, ['created_by' => auth()->user()->id]);
      $saved = Pendampingan::create($in);
      return $saved ? response()->json(['status' => true, 'data' => new PendampinganResource($saved), 'message' => 'Input data pendampingan BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Input data pendampingan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Input data pendampingan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  /**
   * @param Pendampingan              $model
   * @param UpdatePendampinganRequest $request
   *
   * @return mixed
   */
  public function update(Pendampingan $model, Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'nama' => 'required',
      'cara' => 'required',
      'lokasi' => 'required',
      'keterangan' => 'nullable',
      'mulai' => 'required',
      // 'selesai' => 'nullable',
      'quota' => 'required',
      // 'skpd_id' => 'required',
    ]);
    //fix date mixing with datetime
    $mulai = \Carbon\Carbon::parse($data['mulai']);
    $data['mulai'] = $mulai->format('Y-m-d');
    $model->fill(
      $data
    );

    try {
      $saved = $model->save();
      return $saved ? response()->json(['status' => $saved, 'data' => new PendampinganResource($model), 'message' => 'Edit data pendampingan BERHASIL disimpan!'], 200) : response()->json(['status' => $saved, 'message' => 'Edit data pendampingan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Edit data pendampingan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  /**
   * @param Pendampingan    $model
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(Pendampingan $model, Request $request)
  {
    // $this->authorize('Manage Content');

    $deleted = $model->delete();

    return $deleted ? response()->json(['status' => true, 'data' => new PendampinganResource($model), 'message' => 'Data pendampingan BERHASIL dihapus!'], 200) : response()->json(['status' => false, 'message' => 'Data pendampingan GAGAL dihapus!'], 504);
  }

  public function activeToggle(Pendampingan $model)
  {
    // $this->authorize('Manage Content');
    $saved = $model->update(['active' => !$model->active]);
    return $saved ? response()->json(['status' => true, 'data' => new PendampinganResource($model), 'message' => 'Data pendampingan BERHASIL diaktifkan!'], 200) : response()->json(['status' => false, 'message' => 'Data pendampingan GAGAL diaktifkan!'], 504);
  }
}
