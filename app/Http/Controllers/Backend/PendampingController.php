<?php

namespace App\Http\Controllers\Backend;

use App\Models\Kecamatan;
use Carbon\Carbon;
use App\Models\Skpd;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\ProfilKasatpel;
use App\Models\ProfilPendamping;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\PendampingIndexResource;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PendampingInfoResource;
use App\Repositories\Contracts\ProfilPendampingRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class PendampingController extends BackendController
{

  protected $pendamping;

  private $cc = [ //custom column search
    'nama_skpd' => 'ref_skpd.nama',
    'kasatpel' => 'profil_kasatpel.nama'
  ];

  public function __construct(ProfilPendampingRepository $pendamping)
  {
    $this->pendamping = $pendamping;
  }


  public function getActiveCounter()
  {
    return $this->pendamping->query()->actives()->count();
  }

  public function statistik($pendamping)
  {
    $pendamping = ProfilPendamping::findBySlug($pendamping);
    return $this->pendamping->statistik($pendamping);
  }

  public function show($pendamping)
  {
    $pendamping = ProfilPendamping::findBySlug($pendamping);

    return $pendamping;
  }

  public function exist(Request $request)
  {
    $slug = null;
    $kode_skpd = null;
    $tahun_aktif = null;
    $ada = User::query()->where('username', $request->idphl)->first();
    if ($ada) {
      $ada = User::query()->where('username', $request->idphl)
        ->with(['profilPendamping' => function ($query) {
          $query->with('skpd');
        }])
        ->first();
      $slug = $ada->profilPendamping->slug_path;
      $kode_skpd = $ada->profilPendamping->kode_skpd;
      $tahun_aktif = $ada->profilPendamping->skpd->tahun_aktif;
    }

    return $ada ? [
      'status' => true,
      'data' => [
        'slug_path' => $slug,
        'kode' => $kode_skpd,
        'tahun' => $tahun_aktif
      ]
    ] : [
      'status' => false,
      'data' => [
        'slug_path' => null,
        'kode' => null,
        'tahun' => null
      ]
    ];
  }

  public function history($id)
  {
    $ada = ProfilPendamping::where('idphl', $id)->get();
    // if ($ada) {
    //   $ada = User::query()->where('username', $request->idphl)->with('profilPendamping')->first();
    // }

    return $ada ? [
      'items' => $ada
    ] : [
      'items' => null
    ];
  }

  public function listBySkpd($skpd)
  {
    $skpd = Skpd::findBySlug($skpd);
    // dd($skpd);
    if (!$skpd) {
      abort(403, 'SKPD yang dimaksud tidak ada!');
    }

    $maxYear = \DB::table('profil_pendamping')
    ->select(\DB::raw("max(to_char(created_at, 'yyyy')) year"))
    ->first();
    $currentYear = Carbon::now()->format('Y');
    $currentYear = $currentYear == $maxYear->year ? $currentYear : $maxYear->year;

    $query = $this->pendamping->select([
      'profil_pendamping.id',
      'profil_pendamping.idphl',
      'profil_pendamping.skpd_id',
      'profil_pendamping.nama',   //map to user->name
      'profil_pendamping.email',  //map to user->email
      'profil_pendamping.ponsel', //map to user->ponsel
      'profil_pendamping.alamat', //map to user->alamat
      'profil_pendamping.tgl_mulai',  //tanggal mulai kontrak diinput dari api epjlp
      'profil_pendamping.tgl_selesai', //tanggal selesai kontrak diinput dari api epjlp
      'profil_pendamping.kuota_peserta',
      'profil_pendamping.active',    //reserved for future need. if inactive then only can access personal data
      'profil_pendamping.kasatpel_id',  //diset saat kasatpel mencreate atau edit pendamping tersebut
      'profil_pendamping.ktp_jakarta',  //memiliki ktp jakarta?
      'profil_pendamping.nik',
      'profil_pendamping.kk',
      'profil_pendamping.jenis_kelamin',
      'profil_pendamping.tempat_lahir',
      'profil_pendamping.tgl_lahir',
      'profil_pendamping.agama',
      'profil_pendamping.status_kawin',
      'profil_pendamping.status_keluarga',
      'profil_pendamping.pendidikan',
      'profil_pendamping.pekerjaan',
      'profil_pendamping.kewarganegaraan',
      'profil_pendamping.no_rt',
      'profil_pendamping.no_rw',
      'profil_pendamping.kelurahan',
      'profil_pendamping.kecamatan',
      'profil_pendamping.kabupaten',
      'profil_pendamping.provinsi',
      'profil_pendamping.kode_pos',
      'profil_pendamping.domisili_ktp',
      'profil_pendamping.domisili_alamat',
      'profil_pendamping.domisili_rt',
      'profil_pendamping.domisili_rw',
      'profil_pendamping.domisili_kelurahan',
      'profil_pendamping.domisili_kecamatan',
      'profil_pendamping.domisili_kabupaten',
      'profil_pendamping.domisili_provinsi',
      'profil_pendamping.domisili_kodepos',
    ])
      ->where('profil_pendamping.active', true)
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id');


    $cc = [];
    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $query = $query->where('profil_pendamping.kasatpel_id', $kasatpel_id);
      $cc['req_kasatpel_id'] = $kasatpel_id;
    }

    $query = $query->where('ref_skpd.tahun_aktif', $currentYear);

    $cache_key = ProfilPendamping::CACHE_TAG . '-listskpdactive-' . $skpd->kuota_peserta . $skpd->id . Carbon::now() . md5(json_encode($cc));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPendamping::CACHE_TAG. $skpd->id])->remember($cache_key, $cache_time, function () use ($query) {
      $result = $query->get();
      return PendampingInfoResource::collection($result);
    });
    return response()->json($data);
  }

  public function searchAll(Request $request)
  {

    $skpd_id = $request->get('skpd_id');
    $cek_skpd = Skpd::find($skpd_id);
    $query = $request->get('q');

    $cari = $this->pendamping->select([
        'profil_pendamping.idphl',
        'profil_pendamping.active',
        'profil_pendamping.skpd_id',
        'profil_pendamping.email',  //map to user->email
        'profil_pendamping.ponsel', //map to user->ponsel
        'profil_pendamping.nama as nama_pendamping',
        'profil_pendamping.id as id_pendamping',
        'ref_skpd.tahun_aktif',
      ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id');

    $skpd_ids = $this->mappingSkpd($cek_skpd->kode);
    $cari = $cari->whereIn('ref_skpd.id', $skpd_ids);

    $cari = $cari->where(function ($q) use ($query) {
      $q->whereRaw("UPPER(profil_pendamping.nama) like '%" . strtoupper($query) . "%'")
        ->orWhere("profil_pendamping.idphl", 'like', "%$query%");
    });

    if ($request->has('pengganti')) {
      $currentYear = Carbon::now()->format('Y');
      $cari = $cari->whereYear('profil_pendamping.created_at', $currentYear);
    }
    $rows = $cari->get();
    $result = $rows->map(function ($row) {
      return [
        'id' => $row->id_pendamping,
        'slug_path' => $row->slug_path,
        'idphl' => $row->idphl,
        'nama' => $row->nama_pendamping,
        'email' => $row->email,
        'ponsel' => $row->ponsel,
        'skpd_id' => $row->skpd_id,
        'kode_skpd' => $row->kode_skpd,
        'nama_skpd' => $row->nama_skpd,
        'tahun_aktif' => $row->tahun_aktif,
        'photo' => $row->photo,
      ];
    });

    return [
      'items' => $result,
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
  public function search(Request $request, $kasatpel = null)
  {
    // return $request;
    // die();

    if ($kasatpel) {
      $kasatpel = ProfilKasatpel::findBySlug($kasatpel);
    }

    if ($request->has('column')) {
      $column = $request->get('column');
      $search = isset($this->cc[$column]) ? $this->cc[$column] : $column;
      $request->merge(['column' => $search]);
    }

    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = optional($skpd)->kode;
    $kode_lama = optional($skpd)->kode_lama;

    if ($request->exportData == 'true') {
      $query = $this->pendamping->query()
        ->select([
          'profil_pendamping.id',
          'profil_pendamping.idphl',
          'ref_skpd.nama as skpd_nama',
          'profil_pendamping.nama',
          'profil_pendamping.alamat',
          'profil_pendamping.email',
          'profil_pendamping.ponsel',
          'profil_kasatpel.kecamatan_id',
          'profil_kasatpel.nama as kasatpel_nama',
          'profil_pendamping.created_at as tgl_dibuat',
          'profil_pendamping.active as profil_aktif'
        ])
        ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id')
        ->join('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where('profil_pendamping.kasatpel_id', $kasatpel_id);
      }

      // if (auth()->user()->isAdminSkpd() && !auth()->user()->isAdminUmkm()) {
      //   $skpd_id = optional(optional(auth()->user()->profil)->skpd)->id;
      //   $query = $query->where('profil_pendamping.skpd_id', '=', $skpd_id);
      //   if (!empty($kode_lama)) {
      //     $kodes = explode(",", $kode_lama);
      //     $query = $query->orWhereIn('ref_skpd.kode', $kodes);
      //   }
      // }

      if (auth()->user()->isAdminSkpd() && !auth()->user()->isAdminUmkm()) {
        $skpd_id = optional(optional(auth()->user()->profil)->skpd)->id;
        $request->merge(['req_skpd_id' => $skpd_id]);

        // cek kode lama
        if ($kode_lama) {
          $skpd_ids = $this->mappingSkpd($kode_skpd);
          $request->merge(['req_skpd_ids' => $skpd_ids]);
          $query = $query->where(function ($q) use ($skpd_id, $skpd_ids) {
            $q = $q->where('profil_pendamping.skpd_id', '=', $skpd_id)
              ->orWhereIn('ref_skpd.id', $skpd_ids);
          });
        } else {
          $query = $query->where('profil_pendamping.skpd_id', '=', $skpd_id);
        }
      }

      if (isset($kasatpel->id)) {
        $query = $query->where('profil_pendamping.kasatpel_id', $kasatpel->id);
      }

      if ($request->year) {
        $query = $query->whereYear('profil_pendamping.created_at', $request->year);
      }

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_pendamping.email',
        'profil_pendamping.ponsel',
        'profil_pendamping.alamat',
        'profil_kasatpel.nama',
        'ref_skpd.nama',
      ]);

      $mapping = $query->get()->map(function ($row) {
        $kec = explode(',', $row->kecamatan_id);
        $cek = Kecamatan::whereIn('id', $kec)->get();
        $data['kecamatan_nama'] = $cek;
        $kecamatan = !empty($data['kecamatan_nama']) ? $data['kecamatan_nama']->pluck('nama')->implode(", ") : '';

        return [
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'idphl' => "" . $row->idphl . " ",
          'email' => $row->email,
          'ponsel' => $row->ponsel . " ",
          'alamat' => $row->alamat,
          'kecamatan' => $kecamatan,
          'skpd_nama' => $row->skpd_nama,
          'kasatpel_nama' => $row->kasatpel_nama,
          'tgl_dibuat' => $row->tgl_dibuat,
          'profil_aktif' => $row->profil_aktif ? 'ya' : 'tidak'
        ];
      });

      return $this->exportExcel(
        $mapping,
        'pendamping_pkt'
      );
    }

    $query = $this->pendamping->select([
      'profil_pendamping.id',
      'profil_pendamping.idphl',
      'profil_pendamping.skpd_id',
      'profil_pendamping.kasatpel_id',
      'profil_pendamping.nama',
      'profil_pendamping.email',
      'profil_pendamping.ponsel',
      'profil_pendamping.created_at',
      'profil_pendamping.kuota_peserta',
      'profil_pendamping.active'
    ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id')
      ->join('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $request->merge(['req_kasatpel_id' => $kasatpel_id]);
      $query = $query->where('profil_pendamping.kasatpel_id', $kasatpel_id);
    }

    if (auth()->user()->isAdminSkpd() && !auth()->user()->isAdminUmkm()) {
      $skpd_id = optional(optional(auth()->user()->profil)->skpd)->id;
      $request->merge(['req_skpd_id' => $skpd_id]);

      // cek kode lama
      if ($kode_lama) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
        $query = $query->where(function ($q) use ($skpd_id, $skpd_ids) {
          $q = $q->where('profil_pendamping.skpd_id', '=', $skpd_id)
            ->orWhereIn('ref_skpd.id', $skpd_ids);
        });
      } else {
        $query = $query->where('profil_pendamping.skpd_id', '=', $skpd_id);
      }
    }

    if (isset($kasatpel->id)) {
      $request->merge(['req_kasatpel_id' => $kasatpel->id]);
      $query = $query->where('profil_pendamping.kasatpel_id', $kasatpel->id);
    }

    if ($request->year) {
      $request->merge(['req_year' => $request->year]);
      $query = $query->whereYear('profil_pendamping.created_at', $request->year);
    }

    if ($request->bulan) {
      $request->merge(['req_month' => $request->bulan]);
      $bulan = substr($request->bulan, 0, 2);
      $tahun = substr($request->bulan, 2, 4);
      $query = $query->whereMonth('profil_pendamping.created_at', $bulan)
                      ->whereYear('profil_pendamping.created_at', $tahun)
                      ->orderBy('profil_pendamping.nama', 'ASC');
    }

    $cache_key = ProfilPendamping::CACHE_TAG . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPendamping::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_pendamping.email',
        'profil_pendamping.ponsel',
        'profil_pendamping.alamat',
        'profil_kasatpel.nama',
        'ref_skpd.nama',
      ]);
      $result = $requestSearchQuery->result();
      return PendampingIndexResource::collection($result);
    });
    return $data;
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
      'idphl' => 'required|string|max:24',
      // 'kk' => 'required|string|max:24',
      'email' => 'required|string|email|max:191',
      // 'ponsel' => 'required|string|max:32',
    ]);
  }

  public function store(Request $request)
  {
    // $this->authorize('Manage Pendamping SKPD');

    //jika skpd di set dari api maka gunakan skpd tersebut
    if (isset($request->skpd['kode'])) {
      $skpd = Skpd::where('kode', $request->skpd['kode'])->orderBy('id', 'desc')->first();
      $request->merge(['skpd_id' => optional($skpd)->id]);
    } else {  //jika skpd tidak diset maka ambil skpd dari user yg input
      //jika yg input kasatpel maka set skpd pendamping sama dengan skpd kasatpel
      $profil = auth()->user()->profil;
      $skpd = $profil->skpd;
      $request->merge(['skpd_id' => optional($skpd)->id]);
    }
    if (isset($request->kasatpel['id'])) {
      $request->merge(['kasatpel_id' => $request->kasatpel['id']]);
    }
    $save = $this->pendamping->store($request->input());
    if ($save['status']) {
      return $this->redirectResponse($request, 'Pendamping baru berhasil ditambahkan!');
    }
    return $this->redirectResponse($request, 'Pendamping baru TIDAK BISA ditambahkan! ' . $save['message'], 'error');
  }

  /**
   * @param Pendamping              $user
   * @param UpdatePendampingRequest $request
   *
   * @throws \Illuminate\Database\Eloquent\MassAssignmentException
   *
   * @return mixed
   */
  public function update($pendamping, Request $request)
  {
    $pendamping = ProfilPendamping::findBySlug($pendamping);
    $pendamping_created = Carbon::parse($pendamping->created_at)->format('Y');

    if (!$pendamping) abort(403, 'Data yang dimaksud tidak ada!');
    if (isset($request->skpd['kode'])) {
      // ditambahkan tahun dari created at nya pendamping
      // untuk menyesuaikan dengan skpd dan pendanmping berdasarkan tahun aktif skpd
      $skpd = Skpd::where('kode', $request->skpd['kode'])
        ->where('tahun_aktif', $pendamping_created)
        ->orderBy('id', 'desc')->first();

      $request->merge(['skpd_id' => optional($skpd)->id]);
    } else {  //jika skpd tidak diset maka ambil skpd dari user yg input
      //jika yg input kasatpel maka set skpd pendamping sama dengan skpd kasatpel
      $profil = auth()->user()->profil;
      $skpd = $profil->skpd;
      $request->merge(['skpd_id' => optional($skpd)->id]);
    }
    if (isset($request->kasatpel['id'])) {
      $request->merge(['kasatpel_id' => $request->kasatpel['id']]);
    }
    $pendamping->fill($request->only(
      'email',
      'ponsel',
      'kuota_peserta',
      'skpd_id',
      'kasatpel_id',
      'password'
    ));
    $this->pendamping->save($pendamping, $request->input());

    return $this->redirectResponse($request, 'Pendamping berhasil diupdate!');
  }

  public function updateDomisili($pendamping, Request $request)
  {
    $pendamping = ProfilPendamping::findBySlug($pendamping);
    if (!$pendamping) abort(403, 'Data yang dimaksud tidak ada!');

    $pendamping->fill($request->only(
      'domisili_ktp',
      'domisili_alamat',
      'domisili_rt',
      'domisili_rw',
      'domisili_kelurahan',
      'domisili_kecamatan',
      'domisili_kabupaten',
      'domisili_provinsi',
      'domisili_kodepos'
    ));

    $this->pendamping->save($pendamping, $request->input());

    return $this->redirectResponse($request, 'Alamat Domisili Pendamping berhasil diupdate!');
  }

  /**
   * update profil pendamping via api epjlp and dukcapil
   *
   * @param [type] $pendamping
   * @param Request $request
   * @return void
   */
  public function updateProfil($pendamping, Request $request)
  {
    $pendamping = ProfilPendamping::findBySlug($pendamping);
    if (!$pendamping) abort(403, 'Data yang dimaksud tidak ada!');

    // try {
    $this->pendamping->saveProfil($pendamping, $request->input());
    // } catch (\Exception $ex) {
    //   return $this->redirectResponse($request, $ex->getMessage(), 'error');
    // }

    return $this->redirectResponse($request, 'Profil Pendamping berhasil diupdate!', 'success', $pendamping);
  }

  /**
   * @param Pendamping    $user
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($pendamping, Request $request)
  {
    $pendamping = ProfilPendamping::findBySlug($pendamping);
    if (!$pendamping) abort(403, 'Data yang dimaksud tidak ada!');

    try {
      $this->pendamping->destroy($pendamping);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Pendamping tidak bisa dihapus! Jika Pendamping tersebut terdapat Peserta yang didampingi maka tidak bisa dihapus.', 'error');
    }

    return $this->redirectResponse($request, 'Pendamping telah dihapus!');
  }

  public function activeToggle($pendamping)
  {
    $pendamping = ProfilPendamping::findBySlug($pendamping);
    if (!$pendamping) abort(403, 'Data yang dimaksud tidak ada!');

    $toggle = !$pendamping->active;
    if ($pendamping->update(['active' => $toggle])) {
      //sync active status with related user
      $user = $pendamping->user;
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
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->pendamping->batchDestroy($ids);

        return $this->redirectResponse($request, 'Hapus masal data Pendamping telah berhasil dilakukan!');
        break;
      case 'activate':
        $this->pendamping->batchActivate($ids);

        return $this->redirectResponse($request, 'Pendamping terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->pendamping->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Pendamping terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function filter(Request $request)
  {
    $year = \DB::table('profil_pendamping')
      ->select([\DB::raw('extract(year from created_at) as tahun'), \DB::raw('extract(year from created_at) as text')])->groupBy(\DB::raw('extract(year from created_at)'));
    $year = $year->get();

    return $year;
  }
}
