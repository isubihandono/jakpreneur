<?php

namespace App\Http\Controllers\Backend\Referensi;

use Gate;
use App\Models\Skpd;
use App\Models\Tahapan;
use App\Models\Pelatihan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Utils\RequestSearchQueryOracle;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaTahapan;
use App\Models\PesertaPelatihan;
use App\Models\PelatihanAngkatan;
use App\Utils\RequestSearchQuery;
use App\Http\Resources\PelatihanAngkatanResource;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PesertaPelatihanInfoResource;
use App\Http\Resources\PesertaPelatihanApbdListResource;
use App\Repositories\Contracts\PesertaTahapanRepository;
use App\Repositories\Contracts\PelatihanAngkatanRepository;

class PelatihanAngkatanController extends BackendController
{
  /**
   * @var PelatihanAngkatanRepository
   */
  protected $pelatihan_angkatan;
  protected $peserta_tahapan;

  /**
   * Create a new controller instance.
   *
   * @param PelatihanAngkatanRepository $pelatihan_angkatan
   */
  public function __construct(PelatihanAngkatanRepository $pelatihan_angkatan, PesertaTahapanRepository $peserta_tahapan)
  {
    $this->pelatihan_angkatan = $pelatihan_angkatan;
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function all(Request $request)
  {
    return $this->pelatihan_angkatan->select(['id', 'pelatihan_id', 'nama', 'keterangan'])->actives()->orderBy('created_at')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->pelatihan_angkatan
      ->select(['id', 'pelatihan_id', 'nama'])
      ->actives()
      ->where("nama", 'like', "%$query%");

    return [
      'items' => $cari->get(),
    ];
  }

  public function jadwalOpen(Pelatihan $pelatihan)
  {
    $cari = $this->pelatihan_angkatan
      ->query()
      ->actives()
      ->orderBy('mulai', 'ASC')
      ->where('pelatihan_id', $pelatihan->id)
      ->get();
    $jadwal = $cari->filter(function ($item, $key) {
      return $item->sisa_kuota > 0 && $item->mulai->gt(\Carbon\Carbon::now());
    });

    return response()->json($jadwal);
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
  public function search(Pelatihan $pelatihan, Request $request)
  {
   // $query = $this->pelatihan_angkatan->query()
    $query = DB::table('ref_pelatihan_angkatan')
      ->select(
        'ref_pelatihan.nama as nama_pelatihan',
        'ref_pelatihan.lokasi as lokasi_pelatihan',
        'REF_PELATIHAN_ANGKATAN.NAMA',
        'REF_PELATIHAN_ANGKATAN.MULAI',
        'REF_PELATIHAN_ANGKATAN.SELESAI',
        'REF_PELATIHAN_ANGKATAN.KUOTA',
        'REF_PELATIHAN_ANGKATAN.KETERANGAN',
        'REF_PELATIHAN_ANGKATAN.CREATED_AT as CREATED_AT', 
        DB::raw(' (select count(PESERTA_PELATIHAN.PESERTA_ID) from PESERTA_PELATIHAN WHERE PESERTA_PELATIHAN.PELATIHAN_ANGKATAN_ID = REF_PELATIHAN_ANGKATAN.ID) as sum_peserta'),
        DB::raw(' (select count(PESERTA_PELATIHAN_ANTRIANS.PESERTA_ID) from PESERTA_PELATIHAN_ANTRIANS where PESERTA_PELATIHAN_ANTRIANS.PELATIHAN_ANGKATAN_ID = REF_PELATIHAN_ANGKATAN.ID) as sum_antrian')
      )
      ->leftJoin('ref_pelatihan','ref_pelatihan.id','=','ref_pelatihan_angkatan.pelatihan_id')
      ->where('ref_pelatihan_angkatan.pelatihan_id', optional($pelatihan)->id);
    // ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'ref_pelatihan_angkatan.pelatihan_id')
    // ->where('ref_pelatihan.skpd_id', optional($pelatihan->skpd)->id);

    // //jika yg login kasatpel maka hanya tampilkan yg jenis pelatihanya di skpd kasatpel tersebut
    // if (auth()->user()->isKasatpel()) {
    //   $profil = auth()->user()->profil;
    //   $query = $this->pelatihan_angkatan->query()
    //     ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'ref_pelatihan_angkatan.pelatihan_id')
    //     ->where('ref_pelatihan.skpd_id', optional($profil->skpd)->id);
    //     // ->join('ref_jenis_pelatihan', 'ref_jenis_pelatihan.id', '=', 'ref_pelatihan.jenis_pelatihan_id')
    //     // ->where('ref_jenis_pelatihan.skpd_id', optional($profil->skpd)->id);
    // } elseif (auth()->user()->isAdminSkpd()) {
    //   $query = $this->pelatihan_angkatan->query()
    //     ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'ref_pelatihan_angkatan.pelatihan_id')
    //     ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id');
    //     // ->join('ref_jenis_pelatihan', 'ref_jenis_pelatihan.id', '=', 'ref_pelatihan.jenis_pelatihan_id')
    //     // ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_jenis_pelatihan.skpd_id');
    //   if (auth()->user()->isAdminSkpd()) {
    //     $skpd = optional(auth()->user()->profil)->skpd;
    //     $query = $query->where('skpd_id', optional($skpd)->id);
    //   }
    // } else {
    //   $query = $this->pelatihan_angkatan->query()
    //     ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'ref_pelatihan_angkatan.pelatihan_id');
    // }
  // dd(getQueries($query));
    $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
      'ref_pelatihan_angkatan.nama',
      'ref_pelatihan_angkatan.keterangan'
    ]);
  
    if ($request->get('exportData')) {

      $report_name = 'Pelatihan Angkatan';
     //  dd($report_name);
      $mapping = $query->get()->map(function ($row) {
       //   dd($row);exit();
          return [
            'NAMA PELATIHAN' => $row->nama_pelatihan,
            'LOKASI PELATIHAN' => $row->lokasi_pelatihan,
            'NAMA ANGKATAN' => $row->nama,
            'JADWAL' => Carbon::parse($row->mulai).' - '.Carbon::parse($row->selesai),
            'KUOTA' => $row->kuota,
            'JML PESERTA' => $row->sum_peserta,
            'JML ANTRIAN' => $row->sum_antrian
          ];
        });

        return $this->exportExcel(
          $mapping, $report_name
        );

    
    }

   // return $requestSearchQuery; die();

    return $requestSearchQuery->result([
      'ref_pelatihan.nama as nama_pelatihan',
      'ref_pelatihan.lokasi as lokasi_pelatihan',
      'ref_pelatihan_angkatan.id',
      'ref_pelatihan_angkatan.pelatihan_id',
      'ref_pelatihan_angkatan.nama',
      'ref_pelatihan_angkatan.mulai',
      'ref_pelatihan_angkatan.selesai',
      'ref_pelatihan_angkatan.kuota',
      'ref_pelatihan_angkatan.active',
      'ref_pelatihan_angkatan.created_at',
      'sum_peserta',
      'sum_antrian'
    ]);
  }

  public function listPeserta(PelatihanAngkatan $model, Request $request)
  {
    $search = $request->get('search');
    // $skpd_id = $request->get('skpd_id', optional(optional(auth()->user()->profil)->skpd)->id);
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'peserta_pelatihan.created_at',
      'nama' => 'profil_peserta.nama',
      'status' => 'peserta_pelatihan.status',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'profil_peserta.nama' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaPelatihan::select([
      'peserta_pelatihan.id',
      'peserta_pelatihan.peserta_id',
      'peserta_pelatihan.pelatihan_id',
      'peserta_pelatihan.pelatihan_angkatan_id',
      'peserta_pelatihan.peserta_kelompok_sasaran_id',
      'peserta_pelatihan.penilaian',
      'peserta_pelatihan.status',
      'peserta_pelatihan.tgl_verifikasi',
      'peserta_pelatihan.verified_by',
      'peserta_pelatihan.catatan_verifikasi',
      'peserta_pelatihan.tgl_validasi',
      'peserta_pelatihan.validated_by',
      'peserta_pelatihan.catatan_validasi',
      'peserta_pelatihan.created_at',
      'peserta_pelatihan.updated_at',
    ])
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan.peserta_id')
      // ->join('users', 'users.username', '=', 'profil_peserta.nik')
      // ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      // ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->where('peserta_pelatihan.pelatihan_angkatan_id', $model->id)
      // ->when($skpd_id, function ($query, $skpd_id) use (&$request) {
      //  $skpd = Skpd::find($skpd_id);
      //  $skpd_ids = $this->mappingSkpd($skpd->kode);
      //   if (!auth()->user()->isAdminUmkm()) {
      //     $request->merge(['req_skpd_ids' => $skpd_ids]);
      //     return $query->whereIn('ref_pelatihan.skpd_id', $skpd_ids);
      //   }
      //   return $query;
      // })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(profil_peserta.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.alamat) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    $cache_key = PesertaPelatihan::CACHE_TAG . '-listpeserta-' . $model->id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaPelatihan::CACHE_TAG . $model->id])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PesertaPelatihanApbdListResource::collection($data);
  }

  public function list(Request $request)
  {
    $search = $request->get('search');
    $skpd_id = $request->get('skpd_id', optional(optional(auth()->user()->profil)->skpd)->id);
    $orderColumn = $request->get('column', 'ref_pelatihan.created_at');
    $orderDirection = $request->get('direction', 'ASC');
    $tahun = $request->get('tahun', date('Y'));

    $query = PelatihanAngkatan::select([
      'ref_pelatihan_angkatan.id',
      'ref_pelatihan_angkatan.pelatihan_id',
      'ref_pelatihan_angkatan.mulai',
      'ref_pelatihan_angkatan.selesai',
      'ref_pelatihan_angkatan.kuota',
      'ref_pelatihan_angkatan.nama',
      'ref_pelatihan_angkatan.keterangan',
      'ref_pelatihan_angkatan.active',
      'ref_pelatihan_angkatan.created_at',
    ])
      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'ref_pelatihan_angkatan.pelatihan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->when($tahun, function ($query, $tahun) {
        return $query->whereRaw(config('database.default') == 'mysql' ?
          \DB::raw('YEAR(ref_pelatihan_angkatan.mulai) = ' . $tahun) : \DB::raw('EXTRACT(YEAR FROM ref_pelatihan_angkatan.mulai) = ' . $tahun));
      })
      ->when($skpd_id, function ($query, $skpd_id) use (&$request) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        if (!auth()->user()->isAdminUmkm()) {
          $request->merge(['req_skpd_ids' => $skpd_ids]);
          return $query->whereIn('ref_pelatihan.skpd_id', $skpd_ids);
        }
        return $query;
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_pelatihan.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pelatihan.lokasi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pelatihan_angkatan.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    $cache_key = PelatihanAngkatan::CACHE_TAG . '-listskpd-' . $skpd_id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PelatihanAngkatan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $page = $request->get('page');
      $perpage = $request->get('perPage', 9);
      if (empty($page)) return $query->get();
      return $query->paginate($perpage);
    });

    return PelatihanAngkatanResource::collection($data);
  }

  public function addPeserta(Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'peserta_id' => 'required',
      'pelatihan_id' => 'required',
      'pelatihan_angkatan_id' => 'required',
      'peserta_kelompok_sasaran_id' => 'required',
      'status' => 'nullable',
    ]);

    try {
      $saved = PesertaPelatihan::create($data);

      // if ($saved && $data['status'] == 'hadir') {
      //   $this->peserta_tahapan->inputTahapan(2, $saved->peserta_id, $saved->peserta_kelompok_sasaran_id);
      // }

      return $saved ? response()->json(['status' => true, 'data' => new PesertaPelatihanApbdListResource($saved), 'message' => 'Tambah peserta pelatihan BERHASIL disimpan!'], 200)
        : response()->json(['status' => false, 'message' => 'Tambah peserta pelatihan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Tambah peserta pelatihan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  public function addPesertaMulti(Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'peserta_id' => 'required',
      'pelatihan_id' => 'required',
      'pelatihan_angkatan_id' => 'required',
      'status' => 'nullable',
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
              'pelatihan_id' => $data['pelatihan_id'],
              'pelatihan_angkatan_id' => $data['pelatihan_angkatan_id'],
              'peserta_kelompok_sasaran_id' => $pks->id,
              'status' => 'menunggu',
            ];
            $exist = PesertaPelatihan::where([
              'peserta_id' => $peserta->id,
              'pelatihan_id' => $data['pelatihan_id'],
              'pelatihan_angkatan_id' => $data['pelatihan_angkatan_id'],
              'peserta_kelompok_sasaran_id' => $pks->id,
            ])->first();
            if ($exist) continue; //sudah terdaftar, skip aja
            $saved = PesertaPelatihan::create($in);
            if ($saved) {
              // $this->peserta_tahapan->inputTahapan(2, $saved->peserta_id, $saved->peserta_kelompok_sasaran_id);
              $add[] = new PesertaPelatihanApbdListResource($saved);
            }
          }
        }
      }

      return response()->json(['status' => true, 'data' => $add, 'message' => 'Tambah peserta pelatihan BERHASIL disimpan!'], 200);

      // return count($add) > 0 ? response()->json(['status' => true, 'data' => $add, 'message' => 'Tambah peserta pelatihan BERHASIL disimpan!'], 200)
      //   : response()->json(['status' => false, 'message' => 'Tambah peserta pelatihan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      $checkAgain = PesertaPelatihan::where([
        'peserta_id' => $peserta->id,
        'pelatihan_id' => $data['pelatihan_id'],
        'peserta_kelompok_sasaran_id' => $pks->id,
      ])->first();
      if ($checkAgain) {
        $pelatihan = Pelatihan::find($data['pelatihan_id']);
        if (!$checkAgain->pelatihan_angkatan_id) {
          return response()->json(['status' => false, 'message' => 'Peserta tersebut sudah terdaftar di pelatihan <br>"<strong>'.$pelatihan->nama. '</strong>", tapi belum di set jadwal oleh kasatpel'], 504);
        } else if ($checkAgain->pelatihan_angkatan_id != $data['pelatihan_angkatan_id']) {
          $angkatan = PelatihanAngkatan::find($data['pelatihan_angkatan_id']);
          return response()->json(['status' => false, 'message' => 'Peserta tersebut sudah terdaftar di pelatihan <br>"<strong>'.$pelatihan->nama. '</strong>", <br>angkatan "<strong>'. $angkatan->nama. '</strong>"'], 504);
        }
      }
      return response()->json(['status' => false, 'message' => 'Tambah peserta pelatihan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  public function absensiPeserta(PesertaPelatihan $model, Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'status' => 'required',
    ]);

    try {
      $model->status = $data['status'];
      $model->tgl_verifikasi = \Carbon\Carbon::now();
      $model->verified_by = auth()->user()->id;
      $model->catatan_verifikasi = 'ABSENSI PESERTA';
      $saved = $model->save();
      //tambahkan tahapan pelatihan jika status_absensi=hadir
      //hapus tahapan pelatihan jika status_absensi=absen
      if (!$saved) return response()->json(['status' => false, 'message' => 'Absensi peserta pelatihan GAGAL disimpan!'], 504);
      if ($data['status'] == 'hadir') {
        $this->peserta_tahapan->inputTahapan(2, $model->peserta_id, $model->peserta_kelompok_sasaran_id);
      } else {
        $pelatihan = PesertaPelatihan::where('peserta_id', $model->peserta_id)->where('status', 'hadir')->first();
        if (!$pelatihan) $this->peserta_tahapan->removeTahapan(2, $model->peserta_id, $model->peserta_kelompok_sasaran_id);
      }
      return response()->json(['status' => true, 'data' => new PesertaPelatihanApbdListResource($model), 'message' => 'Absensi peserta pelatihan BERHASIL disimpan!'], 200);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Absensi peserta pelatihan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  public function deletePeserta(PesertaPelatihan $model)
  {
    // $this->authorize('Manage Content');

    $deleted = $model->delete();
    //hapus peserta tahapan jika ternyata tidak ada pelatihan lainya yg dihadiri
    $data = PesertaPelatihan::where('peserta_id', $model->peserta_id)->where('status', 'hadir')->first();
    if (!$data) {
      $this->peserta_tahapan->removeTahapan(2, $model->peserta_id, $model->peserta_kelompok_sasaran_id);
    }

    return $deleted ? response()->json(['status' => true, 'data' => new PesertaPelatihanInfoResource($model), 'message' => 'Data pendaftaran pelatihan BERHASIL dihapus!'], 200) : response()->json(['status' => false, 'message' => 'Data pendaftaran pelatihan GAGAL dihapus!'], 504);
  }

  /**
   * @param PelatihanAngkatan $pelatihan_angkatan
   *
   * @return PelatihanAngkatan
   */
  public function show(PelatihanAngkatan $pelatihan_angkatan)
  {
    return $pelatihan_angkatan;
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    if (!(Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD'))) {
      abort(403, "Unauthorized access!");
    }

    $mulai = \Carbon\Carbon::parse($request->mulai);
    $selesai = \Carbon\Carbon::parse($request->selesai);

    $pelatihan_angkatan = $this->pelatihan_angkatan->make([
      'pelatihan_id' => $request->pelatihan['id'],
      'nama' => $request->nama,
      'mulai' => $mulai,
      'selesai' => $selesai,
      // 'mulai' => \Carbon\Carbon::createFromFormat('d M Y', $request->mulai)->format('Y-m-d'),
      // 'selesai' => \Carbon\Carbon::createFromFormat('d M Y', $request->selesai)->format('Y-m-d'),
      'kuota' => $request->kuota,
      'keterangan' => $request->keterangan
    ]);

    $saved = $this->pelatihan_angkatan->save($pelatihan_angkatan, $request->input());

    return $saved ? $this->redirectResponse($request, 'Jadwal Pelatihan BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Jadwal Pelatihan GAGAL disimpan!');
  }

  /**
   * @param PelatihanAngkatan              $pelatihan_angkatan
   * @param UpdatePelatihanAngkatanRequest $request
   *
   * @return mixed
   */
  public function update(PelatihanAngkatan $pelatihan_angkatan, Request $request)
  {
    if (!(Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD'))) {
      abort(403, "Unauthorized access!");
    }

    $mulai = \Carbon\Carbon::parse($request->mulai);
    $selesai = \Carbon\Carbon::parse($request->selesai);

    $pelatihan_angkatan->fill([
      'pelatihan_id' => $request->pelatihan['id'],
      'nama' => $request->nama,
      'mulai' => $mulai,
      'selesai' => $selesai,
      // 'mulai' => \Carbon\Carbon::createFromFormat('d-m-Y H:i', $request->mulai)->format('Y-m-d H:i'),
      // 'selesai' => \Carbon\Carbon::createFromFormat('d-m-Y H:i', $request->selesai)->format('Y-m-d H:i'),
      'kuota' => $request->kuota,
      'keterangan' => $request->keterangan
    ]);

    $saved = $this->pelatihan_angkatan->save($pelatihan_angkatan, $request->input());

    return $saved ? $this->redirectResponse($request, 'Jadwal Pelatihan BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Jadwal Pelatihan GAGAL diupdate!');
  }

  /**
   * @param PelatihanAngkatan    $pelatihan_angkatan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(PelatihanAngkatan $pelatihan_angkatan, Request $request)
  {
    if (!(Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD'))) {
      abort(403, "Unauthorized access!");
    }

    try {
      $this->pelatihan_angkatan->destroy($pelatihan_angkatan);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Jadwal Pelatihan tersebut tidak bisa dihapus! Jika Jadwal Pelatihan tersebut terdapat Peserta Pelatihan maka tidak bisa dihapus.', 'error');
    }
    return $this->redirectResponse($request, 'Jadwal Pelatihan telah dihapus!');
  }

  public function activeToggle(PelatihanAngkatan $pelatihan_angkatan)
  {
    if (!(Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD'))) {
      abort(403, "Unauthorized access!");
    }
    $pelatihan_angkatan->update(['active' => !$pelatihan_angkatan->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    if (!(Gate::check('Manage Referensi') || Gate::check('Manage Pelatihan SKPD'))) {
      abort(403, "Unauthorized access!");
    }

    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->pelatihan_angkatan->batchDestroy($ids);

        return $this->redirectResponse($request, 'Jadwal Pelatihan terpilih telah dihapus!');
        break;
      case 'activate':
        $this->pelatihan_angkatan->batchActivate($ids);

        return $this->redirectResponse($request, 'Jadwal Pelatihan terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->pelatihan_angkatan->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Jadwal Pelatihan terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
