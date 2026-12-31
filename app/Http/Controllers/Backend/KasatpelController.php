<?php

namespace App\Http\Controllers\Backend;

use Gate;
use Carbon\Carbon;
use App\Models\Skpd;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\ProfilKasatpel;
use Illuminate\Support\Optional;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Exceptions\GeneralException;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\KasatpelIndexResource;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use App\Models\Kecamatan;
use App\Repositories\Contracts\ProfilKasatpelRepository;
use Illuminate\Support\Facades\DB;

class KasatpelController extends BackendController
{
  /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new kasatpel as well as their
    | validation and creation.
   */

  protected $kasatpel;

  public function __construct(ProfilKasatpelRepository $kasatpel)
  {
    // $this->middleware('auth');

    $this->kasatpel = $kasatpel;
  }

  public function getAvatar($kasatpel)
  {
    $kasatpel = ProfilKasatpel::find($kasatpel);
    return response(optional($kasatpel)->photo, 200)->header('Content-Type', 'text/plain');
  }

  public function getActiveCounter()
  {
    return $this->kasatpel->query()->actives()->count();
  }

  public function show(ProfilKasatpel $kasatpel)
  {
    return $kasatpel;
  }

  public function exist(Request $request)
  {
    // $ada = $this->kasatpel->query()->where('nrk',$request->nrk)->first();
    $cek = User::query()->where('username', $request->nrk)->orderBy('id', 'asc')->first();
    $ada = null;
    $kode_skpd = null;
    $tahun_aktif = null;

    if ($cek) {
      $cek = $cek->toArray();
      if ($cek['is_admin_skpd']) {
        $ada = User::query()->where('username', $request->nrk)
          ->with(['profilAdminSkpd' => function ($query) {
            $query->with('skpd');
          }])
          ->first();
        $kode_skpd = $ada->profilAdminSkpd->kode_skpd;
        $tahun_aktif = $ada->profilAdminSkpd->created_at;
      } else if ($cek['is_kasatpel']) {
        $ada = User::query()->where('username', $request->nrk)
          ->with(['profilKasatpel' => function ($query) {
            $query->with('skpd');
          }])
          ->first();
        $kode_skpd = $ada->profilKasatpel->kode_skpd;
        $tahun_aktif = $ada->profilKasatpel->created_at;
      }
    }

    return $ada ? [
      'status' => true,
      'data' =>
      [
        'kode' => $kode_skpd,
        'tahun' => Carbon::parse($tahun_aktif)->format('Y'),
      ]
    ] :
      [
        'status' => false,
        'data' => [
          'kode' => null,
          'tahun' => null
        ]
      ];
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
    if ($request->has('column') && $request->column == 'nama_skpd') {
      $request->merge(['column' => 'ref_skpd.nama']);
    }
    if ($request->has('column') && $request->column == 'created_at') {
      $request->merge(['column' => 'profil_kasatpel.created_at']);
    }

    $is_tugas = $request->is_tugas;
    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = '';
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }
    $kode_lama = optional($skpd)->kode_lama;

    $query = $this->kasatpel->query()
      ->select([
        'profil_kasatpel.id',
        'profil_kasatpel.nrk',
        'ref_skpd.nama as skpd_nama',
        'profil_kasatpel.kode_skpd',
        'profil_kasatpel.nama',
        'profil_kasatpel.alamat',
        'profil_kasatpel.email',
        'profil_kasatpel.ponsel',
        'profil_kasatpel.created_at as tgl_dibuat',
        'profil_kasatpel.active',
        'profil_kasatpel.is_tugas',
        'profil_kasatpel.kecamatan_id',
        'ref_general.nama as general_name'
      ])
      ->join('ref_skpd', 'ref_skpd.kode', '=', 'profil_kasatpel.kode_skpd')
      ->leftjoin('ref_general', function($s){
        $s->on(
          \DB::raw("TRIM(ref_general.code)"),\DB::raw("TRIM(profil_kasatpel.is_tugas)")
          )
        ->on('ref_general.jenis_referensi',12);
      });
      // ->leftJoin(\DB::raw("( SELECT id_induk FROM ref_skpd WHERE id_induk != 0 ) AS b"), 'a.id_induk', '=', 'b.id_induk')

    if (!empty($kode_skpd)) {
      if (auth()->user()->isAdminSkpd() && !auth()->user()->isAdminUmkm()) {
        // $kodes = explode(', ', $kode_lama);
        // $query = $query->where(function ($q) use ($kodes, $kode_skpd) {
        //   $q = $q->where('profil_kasatpel.kode_skpd', 'like', $kode_skpd);

        //   foreach ($kodes as $r) {
        //     $kode_l = str_replace('000', '%', $r);
        //     $q = $q->orWhere('profil_kasatpel.kode_skpd', 'like', $kode_l);
        //   }
        // });
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $request->merge(['req_skpd'=>$skpd_ids]);
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);

      }
    }

    $query = $query->groupBy([
      'profil_kasatpel.id',
      'profil_kasatpel.nrk',
      'ref_skpd.nama',
      'profil_kasatpel.kode_skpd',
      'profil_kasatpel.nama',
      'profil_kasatpel.alamat',
      'profil_kasatpel.email',
      'profil_kasatpel.ponsel',
      'profil_kasatpel.created_at',
      'profil_kasatpel.active',
      'profil_kasatpel.is_tugas',
      'profil_kasatpel.kecamatan_id',
      'ref_general.nama'
    ]);

    if ($is_tugas != null) {
      $query = $query->where(DB::raw('TRIM(profil_kasatpel.is_tugas)'), $is_tugas);
    }

    if ($request->get('exportData')) {
      $query = $query->orderBy('profil_kasatpel.kode_skpd', 'asc')->orderBy('profil_kasatpel.nama', 'asc');

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
        'profil_kasatpel.email',
        'profil_kasatpel.ponsel',
        'profil_kasatpel.alamat',
        'ref_skpd.nama',
      ]);
      $mapping = $query->get()->map(function ($row) {
        $kec = explode(',', $row->kecamatan_id);
        $cek = Kecamatan::whereIn('id', $kec)->get();
        $data['kecamatan_nama'] = $cek;
        $kecamatan = !empty($data['kecamatan_nama']) ? $data['kecamatan_nama']->pluck('nama')->implode(", ") : '';
        
        return [
          'Nama Lengkap' => $row->nama,
          'NRK' => $row->nrk,
          'SKPD' => $row->skpd_nama,
          'Email' => $row->email,
          'Ponsel' => $row->ponsel,
          'Alamat' => $row->alamat,
          'Tanggal Didaftarkan' => $row->tgl_dibuat,
          'kecamatan' => $kecamatan,
          'Aktif' => $row->profil_aktif ? 'Ya' : 'Tidak',
        ];
      });

      return $requestSearchQuery->fastExport($mapping, 'kasatpel_jakpreneur');
    }
    // return getQueries($query);
    // die();

    $cache_key = ProfilKasatpel::CACHE_TAG.'-list-'. md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilKasatpel::CACHE_TAG.$kode_skpd])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
        'profil_kasatpel.email',
        'profil_kasatpel.ponsel',
        'profil_kasatpel.alamat',
        'ref_skpd.nama',
      ]);
      $result = $requestSearchQuery->result();
      return KasatpelIndexResource::collection($result);
    });
    return $data;
  }

  public function searchAll(Request $request)
  {
    $kode_skpd = $request->get('skpd');
    $cek_skpd = Skpd::query()->where('kode', $kode_skpd)->orderBy('id', 'desc')->first();
    $query = $request->get('q');

    $cari = $this->kasatpel->query()
      ->select([
        'profil_kasatpel.id',
        'profil_kasatpel.nama as nama_kasatpel',
        'profil_kasatpel.nrk',
        'profil_kasatpel.email',  //map to user->email
        'profil_kasatpel.ponsel', //map to user->ponsel
        'profil_kasatpel.alamat', //map to user->alamat
        'profil_kasatpel.kode_skpd',
        'profil_kasatpel.active',
        'profil_kasatpel.jabatan',
        'profil_kasatpel.eselon',
        'profil_kasatpel.pangkat',
        'profil_kasatpel.created_at',
      ])
      ->join('ref_skpd', 'ref_skpd.kode', '=', 'profil_kasatpel.kode_skpd');

    if ($request->active) {
      $cari = $cari->where('profil_kasatpel.active', true);
    }

    if ($request->year) {
      $cari = $cari->whereYear('profil_kasatpel.created_at', $request->year);
    }

    if ($cek_skpd->kode_lama) {
      $cari = $cari->where(function ($q) use ($query, $kode_skpd, $cek_skpd) {
        $kodes = explode(',', $cek_skpd->kode_lama);
        $q->where("profil_kasatpel.kode_skpd", $kode_skpd);
        foreach ($kodes as $val) {
          $q->orWhereRaw('FIND_IN_SET(' . $val . ', ref_skpd.kode) > 0');
        }
      });
    }

    $cari = $cari->where(function ($q) use ($query) {
      $q->where("profil_kasatpel.nama", 'like', "%$query%")
        ->orWhere("profil_kasatpel.nrk", 'like', "%$query%");
    });

    $cari = $cari->groupBy([
      'profil_kasatpel.id',
      'profil_kasatpel.nama',
      'profil_kasatpel.nrk',
      'profil_kasatpel.email',  //map to user->email
      'profil_kasatpel.ponsel', //map to user->ponsel
      'profil_kasatpel.alamat', //map to user->alamat
      'profil_kasatpel.kode_skpd',
      'profil_kasatpel.active',
      'profil_kasatpel.jabatan',
      'profil_kasatpel.eselon',
      'profil_kasatpel.pangkat',
      'profil_kasatpel.created_at',
    ]);

    $rows = $cari
    ->orderBy('profil_kasatpel.nama', 'ASC')
    ->get();
    $result = $rows->map(function ($row) {
      return [
        'id' => $row->id,
        'slug_path' => $row->slug_path,
        'nrk' => $row->nrk,
        'nama' => $row->nama_kasatpel,
        'email' => $row->email,
        'ponsel' => $row->ponsel,
        'jabatan' => $row->jabatan,
        'nama_skpd' => $row->nama_skpd,
        'kode_skpd' => $row->kode_skpd,
        'sedang_digantikan' => $row->sedang_digantikan,
        'photo' => $row->photo,
        'tahun' => Carbon::parse($row->created_at)->format('Y'),
      ];
    });
    return [
      'items' => $result,
    ];
  }

  /**
   * Get a validator for an incoming registration request.
   *
   * @param array $data
   *
   * @return \Illuminate\Contracts\Validation\Validator
   */
  protected function validator(array $data)
  {
    return Validator::make($data, [
      'nrk' => 'required|string|max:24',
      // 'kk' => 'required|string|max:24',
      'email' => 'required|string|email|max:191',
      // 'ponsel' => 'required|string|max:32',
    ]);
  }

  public function store(Request $request)
  {
    $this->authorize('Manage Kasatpel SKPD');

    //admin skpd hanya bisa menambahkan kasatpel di skpdnya saja
    // if (auth()->user()->isAdminSkpd())
    // {
    //   $skpd = optional(auth()->user()->profil)->skpd;
    //   $skpd_kode = optional($skpd)->kode;
    //   if ($request->kode_skpd != $skpd_kode)
    //   {
    //     throw new GeneralException("Kasatpel baru TIDAK BISA ditambahkan! Admin SKPD hanya boleh menambahkan Kasatpel dari SKPD nya saja!");
    //   }
    // }

    $kecamatan = array();
    $kecam = $request->input('kecamatan');
    // dd($kecam);
    if($kecam!=null ){
      if(count($kecam)!=0){
        foreach($kecam as $kec){
          array_push($kecamatan,$kec['id']);
        }
        $kecamatan = implode(",",$kecamatan);
        $kecamatan = $kecamatan;
      }else{
        $kecamatan = null;
      }
    }else{
      $kecamatan = null;
    }
    $request->merge(['kecamatan_id' => $kecamatan]);
    $request->request->remove('kecamatan');
    $save = $this->kasatpel->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Kasatpel baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'Kasatpel baru TIDAK BISA ditambahkan!', 'error');
  }

  /**
   * @param Kasatpel              $user
   * @param UpdateKasatpelRequest $request
   *
   * @throws \Illuminate\Database\Eloquent\MassAssignmentException
   *
   * @return mixed
   */
  public function update(ProfilKasatpel $kasatpel, Request $request)
  {

    $this->authorize('Manage Kasatpel SKPD');

    if (isset($request->skpd['kode'])) {
      $request->merge(['kode_skpd' => $request->skpd['kode']]);
    }

    $kecamatan = array();
    $kecam = $request->input('kecamatan');
    // dd($kecam);
    if($kecam!=null ){
      if(count($kecam)!=0){
        foreach($kecam as $kec){
          array_push($kecamatan,$kec['id']);
        }
        $kecamatan = implode(",",$kecamatan);
        $kecamatan = $kecamatan;
      }else{
        $kecamatan = null;
      }
    }else{
      $kecamatan = null;
    }
    $request->merge(['kecamatan_id' => $kecamatan]);
    if (auth()->user()->isAdminSkpd()) {
      $kasatpel->fill($request->only(
        'email',
        'ponsel',
        'alamat',
        'kode_skpd',
        'password',
        'is_tugas',
        'kecamatan_id'
      ));
    } else {
      $kasatpel->fill($request->only(
        'email',
        'ponsel',
        'alamat',
        'kode_skpd'
      ));
    }

    $this->kasatpel->save($kasatpel, $request->input());
    // $this->kasatpel->update($kasatpel, $request->input());

    return $this->redirectResponse($request, 'Kasatpel berhasil diupdate!');
  }

  /**
   * @param Kasatpel    $user
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(ProfilKasatpel $kasatpel, Request $request)
  {
    $this->authorize('Manage Kasatpel SKPD');

    try {
      $this->kasatpel->destroy($kasatpel);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Kasatpel tidak bisa dihapus! Jika Kasatpel tersebut terdapat Masyarakat yang didampingi maka tidak bisa dihapus.', 'error');
    }

    return $this->redirectResponse($request, 'Kasatpel telah dihapus!');
  }

  public function activeToggle(ProfilKasatpel $kasatpel)
  {
    $this->authorize('Manage Kasatpel SKPD');
    // $kasatpel->update(['active' => !$kasatpel->active]);
    $toggle = !$kasatpel->active;
    if ($kasatpel->update(['active' => $toggle])) {
      //sync active status with related user
      $user = $kasatpel->user;
      if ($user) $user->update(['active' => $toggle]);
    }
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Kasatpel SKPD');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->kasatpel->batchDestroy($ids);

        return $this->redirectResponse($request, 'Hapus masal data Kasatpel telah berhasil dilakukan!');
        break;
      case 'activate':
        $this->kasatpel->batchActivate($ids);

        return $this->redirectResponse($request, 'Kasatpel terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->kasatpel->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Kasatpel terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function sync(Request $request)
  {
    $this->authorize('Manage Kasatpel SKPD');

    $save = $this->kasatpel->sync($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Kasatpel baru berhasil diubah!');
    }

    return $this->redirectResponse($request, 'Kasatpel baru TIDAK BISA ditambahkan!', 'error');
  }

  public function randomKasatpel($skpd_id)
  {
    $skpd = Skpd::find($skpd_id);

    $kasatpel = ProfilKasatpel::query()
      ->select([
        'nrk',
        'nama',
        'email',
        'ponsel',
        'kode_skpd',
      ])
      ->where('kode_skpd', $skpd->kode)
      ->orWhereIn('kode_skpd', [$skpd->kode_baru])
      // ->inRandomOrder()
      ->orderByRaw(config('database.default') == 'mysql' ? 'RANDOM()' : 'DBMS_RANDOM.VALUE')
      ->actives()
      ->first();

    return $kasatpel;
  }

  public function getKasatpelSkpd(Request $request)
  {
    if ($request->skpd) {
      $skpd_ids = $this->mappingSkpd($request->skpd);
      $data = $this->kasatpel->select([
          'profil_kasatpel.id',
          'profil_kasatpel.nrk',
          'profil_kasatpel.nama',
          'profil_kasatpel.ponsel',
          'profil_kasatpel.kode_skpd',
          'profil_kasatpel.kecamatan_id',
          'profil_kasatpel.is_tugas',
        ])
        ->leftJoin('ref_skpd', 'ref_skpd.kode', '=', 'profil_kasatpel.kode_skpd')
        ->whereIn('ref_skpd.id', $skpd_ids)
        ->where('profil_kasatpel.active', true)
        ->where(DB::raw('TRIM(profil_kasatpel.is_tugas)'), 0)
        ->when($request->has('kecamatan_id') && $request->kecamatan_id != null, function($query) use($request){
          return $query->where('profil_kasatpel.kecamatan_id', 'like', '%'.substr($request->kecamatan_id, 0, 8).'%');
      })
        ->groupBy([
            'profil_kasatpel.id',
            'profil_kasatpel.nrk',
            'profil_kasatpel.nama',
            'profil_kasatpel.ponsel',
            'profil_kasatpel.kode_skpd',
            'profil_kasatpel.kecamatan_id',
            'profil_kasatpel.is_tugas',
        ])
        ->limit(1)
        ->get();

      return $data;
    }
  }

}
