<?php

namespace App\Http\Controllers\Backend\Event;

use Gate;
use Carbon\Carbon;
use App\Models\Skpd;
use App\Models\Events;
use App\Models\JenisUsaha;
use App\Models\PesertaEvent;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\EventStakeholder;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Models\PesertaKelompokSasaran;
use App\Http\Resources\EventsAkanResource;
use App\Http\Resources\PesertaEventListResource;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Resources\PesertaEventShortResource;
use App\Http\Resources\PesertaEventSudahResource;
use App\Http\Resources\ProfilPesertaUsahaResource;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PesertaEventListResource2;
use App\Http\Resources\ProductUsahasInfoResource;
use App\Http\Resources\ProfilUsahaResource;
use App\Http\Resources\UserProfilUsahaResource;
use App\Models\ProdukUsaha;
use App\Models\UsersQris;
use App\Models\V2\ProfilUsaha;
use App\Repositories\Contracts\EventPesertaRepository;
use App\Repositories\Contracts\PesertaTahapanRepository;
use DB;

class EventPesertaController extends BackendController
{
  /**
   * @var EventPesertaRepository
   */
  protected $repo;
  protected $peserta_tahapan;

  /**
   * Create a new controller instance.
   *
   * @param EventPesertaRepository $repo
   */
  public function __construct(EventPesertaRepository $repo, PesertaTahapanRepository $peserta_tahapan)
  {
    $this->repo = $repo;
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function getEventAkan(Request $request)
  {
    $search = $request->get('search');
    $jenis = $request->get('jenis');  //jenis pendampingan (offline/online) dari pilihan filter
    $skpd_id =  $request->get('skpd');  //id skpd
    $date = \Carbon\Carbon::now();
    $year = $date->format('Y');
    $today = $date->format('Y-m-d');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_events.pendaftaran_mulai',
      'nama_event' => 'ref_events.nama_event',
      'nama_penyelenggara' => 'ref_events.nama_penyelenggara',
      'penanggung_jawab' => 'ref_events.penanggung_jawab',
      'jadwal' => 'ref_events.jadwal_pelaksanaan_mulai',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_events.pendaftaran_mulai' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = Events::select([
      'ref_events.id',
      'ref_events.nama_event',
      'ref_events.nama_penyelenggara',
      'ref_events.lokasi',
      'ref_events.pembiayaan',
      'ref_events.jadwal_pelaksanaan_mulai',
      'ref_events.jadwal_pelaksanaan_selesai',
      'ref_events.pendaftaran_mulai',
      'ref_events.pendaftaran_selesai',
      'ref_events.deskripsi_event',
      'ref_events.penanggung_jawab',
      'ref_events.phone_penanggung_jawab',
      'ref_events.jumlah_tenan',
      'ref_events.jumlah_pengunjung',
      'ref_events.omset_per_event',
      'ref_events.jumlah_transaksi',
      'ref_events.coverage_media',
      'ref_events.created_by',
      'ref_events.updated_by',
      'ref_events.kasatpel',
      'ref_events.pendamping',
      'ref_events.is_validated',
      'ref_events.validated_by',
      'ref_events.catatan_validasi',
      'ref_events.jenis_pemasaran_id',
      'ref_events.active'
    ])
      ->join('profil_admin', 'profil_admin.nrk', '=', 'ref_events.created_by')
      ->leftJoin('ref_general', 'ref_general.id', '=', 'ref_events.jenis_pemasaran_id')
      // ->join('event_stakeholder', 'event_stakeholder.event_id', '=', 'ref_events.id')
      ->join('ref_skpd', function ($join) use ($year) {
        $join->on('ref_skpd.kode', '=', 'profil_admin.kode_skpd')
        ->where('ref_skpd.tahun_aktif', $year);
      })
      ->where("ref_events.active", true)
      ->where('ref_events.pendaftaran_selesai', '>=', date('Y-m-d H:i:s'))
      ->whereRaw("(ref_events.jenis_pemasaran_id IS NULL OR (ref_general.jenis_referensi = 13 AND ref_general.code = 0))")
      // ->where('ref_events.pendaftaran_mulai', '<=', date('Y-m-d H:i:s'))
      // ->where('ref_events.pendaftaran_selesai', '>=', date('Y-m-d H:i:s'))
      // ->where('ref_events.jenis_pemasaran_id', NULL)
      // ->orWhere('ref_events.jenis_pemasaran_id', 444)
      // ->whereDate("ref_events.pendaftaran_selesai", '<', $today)

      // ->when($skpd_id, function ($query, $skpd_id) {
      //   $skpd = Skpd::find($skpd_id);
      //   $skpd_ids = $this->mappingSkpd($skpd->kode);
      //   return $query->whereIn('ref_skpd.id', $skpd_ids);
      // })

      // ******* DIHILANGKAN DIKARENAKAN PESERTA SKPD LAIN DARI PEMBUAT EVENT BOLEH JOIN ************ //
      //
      //
      // ->when($skpd_id, function ($query, $skpd_id) {
      //   $skpd = Skpd::find($skpd_id);
      //   $skpd_ids = $this->mappingSkpd($skpd->kode);
      //   return $query->whereIn('event_stakeholder.stakeholder', $skpd_ids);
      // })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_events.nama_event) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_events.lokasi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_events.nama_penyelenggara) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);
    $request->merge(['req_today' => $today]);
    $cache_key = Events::CACHE_TAG . '-listakan-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [Events::CACHE_TAG, EventStakeholder::CACHE_TAG];
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return EventsAkanResource::collection($data);
  }

  public function getEventSudah($peserta_id, Request $request)
  {
   // dd('getEventSudah');
    $peserta = ProfilPeserta::find($peserta_id);

    $search = $request->get('search');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_events.created_at',
      'nama_event' => 'ref_events.nama_event',
      'nama_penyelenggara' => 'ref_events.nama_penyelenggara',
      'penanggung_jawab' => 'ref_events.penanggung_jawab',
      'jadwal' => 'ref_events.jadwal_pelaksanaan_mulai',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_events.jadwal_pelaksanaan_mulai' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaEvent::select([
      'peserta_events.id',
      'peserta_events.nik',
      'peserta_events.nama',
      'peserta_events.ponsel',
      'peserta_events.jenis_kelamin',
      'peserta_events.tempat_lahir',
      'peserta_events.tgl_lahir',
      'peserta_events.agama',
      'peserta_events.status_kawin',
      'peserta_events.status_keluarga',
      'peserta_events.pendidikan',
      'peserta_events.pekerjaan',
      'peserta_events.alamat',
      'peserta_events.alamat_usaha',
      'peserta_events.nama_usaha',
      'peserta_events.jenis_usaha',
      'peserta_events.skpd_pembina',
      'peserta_events.event_id',
      'peserta_events.terdaftar_pkt',
      'peserta_events.created_by',
      'peserta_events.stakeholder_id',
      'peserta_events.profil_usaha_id',
      'peserta_events.is_validated',
      'peserta_events.catatan_validasi',
      'peserta_events.validated_by',
    ])
      ->join('ref_events', 'ref_events.id', '=', 'peserta_events.event_id')
      ->where("peserta_events.nik", $peserta->nik)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_events.nama_event) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_events.lokasi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_events.nama_penyelenggara) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);
      // return getQueries($out);
      // // return $user->username;
      // die();

    $request->merge(['req_peserta' => $peserta->nik]);
    $cache_key = PesertaEvent::CACHE_TAG . '-sudah-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaEvent::CACHE_TAG . $peserta->nik, Events::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PesertaEventSudahResource::collection($data);
  }


  public function getEventSetelah($profilUsahaID, Request $request)
  {
   // dd('getEventSudah');
   $getPesertaID = ProfilUsaha::select([
    'users.profil_id as peserta_id'
  ])
  ->join('users', 'users_profil_usaha.user_id','=','users.id')
  ->where('users_profil_usaha.id', $profilUsahaID)->first();
// dd($request);
$idSaya = $getPesertaID->peserta_id;

    $peserta = ProfilPeserta::find($idSaya);

    $search = $request->get('search');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_events.created_at',
      'nama_event' => 'ref_events.nama_event',
      'nama_penyelenggara' => 'ref_events.nama_penyelenggara',
      'penanggung_jawab' => 'ref_events.penanggung_jawab',
      'jadwal' => 'ref_events.jadwal_pelaksanaan_mulai',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_events.jadwal_pelaksanaan_mulai' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaEvent::select([
      'peserta_events.id',
      'peserta_events.nik',
      'peserta_events.nama',
      'peserta_events.ponsel',
      'peserta_events.jenis_kelamin',
      'peserta_events.tempat_lahir',
      'peserta_events.tgl_lahir',
      'peserta_events.agama',
      'peserta_events.status_kawin',
      'peserta_events.status_keluarga',
      'peserta_events.pendidikan',
      'peserta_events.pekerjaan',
      'peserta_events.alamat',
      'peserta_events.alamat_usaha',
      'peserta_events.nama_usaha',
      'peserta_events.jenis_usaha',
      'peserta_events.skpd_pembina',
      'peserta_events.event_id',
      'peserta_events.terdaftar_pkt',
      'peserta_events.created_by',
      'peserta_events.stakeholder_id',
      'peserta_events.profil_usaha_id',
      'peserta_events.is_validated',
      'peserta_events.catatan_validasi',
      'peserta_events.validated_by',
    ])
      ->join('ref_events', 'ref_events.id', '=', 'peserta_events.event_id')
      ->where("peserta_events.nik", $peserta->nik)


      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_events.nama_event) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_events.lokasi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_events.nama_penyelenggara) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

      // return getQueries($out);
      // die();
    $request->merge(['req_peserta' => $peserta->nik]);
    $cache_key = PesertaEvent::CACHE_TAG . '-sudah-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaEvent::CACHE_TAG . $peserta->nik, Events::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PesertaEventSudahResource::collection($data);
  }



  public function mendaftarEvent(Request $request)
  {

    $skpd_pembina = auth()->user()->profil->skpd->id;

    $data = request()->validate([
      'peserta_id' => 'required',
      'event_id' => 'required',
      'stakeholder_id' => 'nullable',
      'profil_usaha_id' => 'required',
    ]);

    $peserta = ProfilPeserta::find($request->peserta_id);

    //cek apakah sedang mengikuti pemasaran tersebut
    $pemasaran = PesertaEvent::query()
      ->where('nik', $peserta->nik)
      ->where('event_id', $request->event_id)
      ->first();
    if ($pemasaran) return response()->json(['status' => false, 'message' => 'Pendaftaran Event Pemasaran Tidak Dapat Diproses! Peserta sedang mengikuti event pemasaran tersebut.'], 504);

    //cek apakah jadwal masih belum lewat
    $event = Events::find($request->event_id);
    $mulai = \Carbon\Carbon::parse($event->jadwal_pelaksanaan_mulai);
    if ($mulai->lte(\Carbon\Carbon::now())) return response()->json(['status' => false, 'message' => 'Pendaftaran Event Pemasaran Tidak Dapat Diproses! Jadwal Event sudah dimulai.'], 504);

    //cek apakah quota masih tersedia
    // $stakeholder = EventStakeholder::find($request->stakeholder_id); Dihilangkan karena membaca kouta langsung dari REF_Events
    $stakeholder = Events::find($request->event_id);
    $jumlahpeserta = PesertaEvent::where('event_id', $request->event_id)
    ->where('is_validated', 1)->count();
    $quota = $stakeholder ? $stakeholder->jumlah_tenan - $jumlahpeserta : 0;
    // dd($quota);
    if ($quota <= 0)  return response()->json(['status' => false, 'message' => 'Pendaftaran Event Pemasaran Tidak Dapat Diproses! Quota peserta/tenant sudah penuh.'], 504);

    try {
      $user_id = auth()->user()->id;
      $in = [
        'nik' => $peserta->nik,
        'nama' => $peserta->nama,
        'ponsel' => $peserta->ponsel,
        'jenis_kelamin' => $peserta->jenis_kelamin,
        'tempat_lahir' => $peserta->tempat_lahir,
        'tgl_lahir' => $peserta->tgl_lahir,
        'agama' => $peserta->agama,
        'status_kawin' => $peserta->status_kawin,
        'status_keluarga' => $peserta->status_keluarga,
        'pendidikan' => $peserta->pendidikan,
        'pekerjaan' => $peserta->pekerjaan,
        'alamat' => $peserta->alamat,
        'alamat_usaha' => $request->alamat_usaha,
        'nama_usaha' => $request->nama_usaha,
        'jenis_usaha' => $request->jenis_usaha,
        'skpd_pembina' => $skpd_pembina,
        'event_id' => $request->event_id,
        'terdaftar_pkt' => true,
        'created_by' => $user_id,
        'stakeholder_id' => $request->stakeholder_id,
        'profil_usaha_id' => $request->profil_usaha_id
      ];
      $saved = PesertaEvent::create($in);
    } catch (\Exception $ex) {
      // \Log::debug('Error Saving data Pendaftaran Pendampingan! ' . $ex->getMessage());
      return response()->json(['status' => false, 'message' => 'Pendaftaran Pendampingan Peserta GAGAL disimpan! ' . $ex->getMessage()], 504);
    }

    return $saved ? response()->json(['status' => true, 'message' => 'Pendaftaran Pendampingan Peserta BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Pendaftaran Pendampingan Peserta GAGAL disimpan!'], 504);
  }

  public function destroyPendaftaran(PesertaEvent $model)
  {
    // $this->authorize('Manage Event Pendamping');

    try {
      $hapus = $model->delete();
    } catch (\Exception $ex) {
      return response()->json(['status' => false, 'message' => 'Pendaftaran Event Peserta GAGAL dihapus! ' . $ex->getMessage()], 504);
    }

    return $hapus ? response()->json(['status' => true, 'data' => new PesertaEventShortResource($model), 'message' => 'Pendaftaran Event Pemasaran BERHASIL dihapus!'], 200) : response()->json(['status' => false, 'message' => 'Pendaftaran Event Pemasaran GAGAL dihapus!'], 504);
  }


  /**
   * Search list event.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function search(Request $request) //Daftar Peserta di pendamping / admin skpd
  {
    $skpd = optional(auth()->user()->profil)->skpd;

    $profil_id = auth()->user()->profil_id;
    $profil = auth()->user()->profil;

    if ($request->has('column')) {
      $column = $request->column;
      if ($column == 'nama_skpd') {
        $request->merge(['column' => 'ref_skpd.nama']);
      } else {
        $request->merge(['column' => 'peserta_events.' . $column]);
      }
    }

    $event = Events::findBySlug($request->slug);
    $stakeholder = EventStakeholder::where('event_id', $event->id)->first();
    if (!empty(optional($skpd)->kode)) {
      $cek_pendamping = Events::whereRaw("FIND_IN_SET($profil_id,pendamping) > 0")->first();
    }
    $now = date('Y-m-d');
    $query = PesertaEvent::select([
      'peserta_events.id',
      'peserta_events.nik',
      'peserta_events.nama',
      'peserta_events.ponsel',
      'peserta_events.jenis_kelamin',
      'peserta_events.tempat_lahir',
      'peserta_events.tgl_lahir',
      'peserta_events.agama',
      'peserta_events.status_kawin',
      'peserta_events.status_keluarga',
      'peserta_events.pendidikan',
      'peserta_events.pekerjaan',
      'peserta_events.alamat',
      'peserta_events.alamat_usaha',
      'peserta_events.nama_usaha',
      'peserta_events.jenis_usaha',
      'peserta_events.skpd_pembina',
      'peserta_events.event_id',
      'peserta_events.terdaftar_pkt',
      'peserta_events.created_by',
      'peserta_events.stakeholder_id',
      'peserta_events.created_at',
      'peserta_events.is_validated',
      'peserta_events.profil_usaha_id',
      \DB::raw("SUM(DISTINCT event_peserta_indikators.omset) as omset"),
      \DB::raw("COUNT(DISTINCT event_peserta_indikators.jumlah_transaksi) as jumlah_transaksi")
    ])
    // ->with('skpd')
    ->join('profil_peserta', 'profil_peserta.nik', '=', 'peserta_events.nik')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('users','users.username','=','peserta_events.nik')
    ->join('users_profil_usaha','users_profil_usaha.user_id','=','users.id')
    ->leftJoin('event_peserta_indikators', 'event_peserta_indikators.peserta_event_id', '=', 'peserta_events.id')
    ->join('ref_events', 'ref_events.id', '=', 'peserta_events.event_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->join('ref_skpd as skpd_penyelenggara',\DB::raw( 'skpd_penyelenggara.kode'), '=', 'ref_events.nama_penyelenggara')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('event_stakeholder', 'event_stakeholder.event_id', '=', 'peserta_events.event_id')
    ->where('peserta_events.event_id', $event->id)
    ->whereHas('pesertaIndikators');

    if (!empty(optional($skpd)->kode)) {
      if (!$cek_pendamping) {
        if (auth()->user()->is_pendamping) {
          $query = $query->where('peserta_events.skpd_pembina', $skpd->id)
            ->orWhere('ref_skpd.id_induk', $skpd->id);
        }
      }
    }

    $query = $query->where('event_stakeholder.id', $stakeholder ? $stakeholder->id : null);
    if($request->has('verified')) {
      $query = $query->whereNotNull('peserta_events.is_validated')
      ->where('peserta_events.is_validated', $request->verified);
    }

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    // if(auth()->user()->is_admin_skpd){
    //   $query = $query->where('event_stakeholder.is_confirmed', 1);
    // }

    $query = $query->groupBy([
      'peserta_events.id',
      'peserta_events.nik',
      'peserta_events.nama',
      'peserta_events.ponsel',
      'peserta_events.jenis_kelamin',
      'peserta_events.tempat_lahir',
      'peserta_events.tgl_lahir',
      'peserta_events.agama',
      'peserta_events.status_kawin',
      'peserta_events.status_keluarga',
      'peserta_events.pendidikan',
      'peserta_events.pekerjaan',
      'peserta_events.alamat',
      'peserta_events.alamat_usaha',
      'peserta_events.nama_usaha',
      'peserta_events.jenis_usaha',
      'peserta_events.skpd_pembina',
      'peserta_events.event_id',
      'peserta_events.terdaftar_pkt',
      'peserta_events.created_by',
      'peserta_events.stakeholder_id',
      'peserta_events.created_at',
      'peserta_events.is_validated',
      'peserta_events.profil_usaha_id',
      'event_peserta_indikators.id'
    ]);

    if ($request->get('exportData')) {
      $mapping = $query->get()->map(function ($row) {
        return [
          'nik' => "" . $row->nik . " ",
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'ponsel' => $row->ponsel,
          'jenis_kelamin' => $row->jenis_kelamin,
          'tempat_lahir' => $row->tempat_lahir . " ",
          'tgl_lahir' => $row->tgl_lahir,
          'alamat' => $row->alamat,
          'nama_usaha' => $row->nama_usaha,
          'alamat_usaha' => $row->alamat_usaha,
          'skpd' => $row->skpd,
          'omset' => $row->omset,
          'jumlah_transaksi' => $row->jumlah_transaksi,
        ];
      });

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'peserta_events.nik',
        'peserta_events.nama',
        'peserta_events.ponsel'
      ]);

      return $requestSearchQuery->fastExport(
        $mapping,
        'peserta_event_'
      );
    }

    //$cache_key = PesertaEvent::CACHE_TAG . '-search-' . md5(json_encode($request->all()));
    //$cache_time = config('cache.timeout', 60 * 24 * 7);
    //$data = cache()->tags([PesertaEvent::CACHE_TAG, Events::CACHE_TAG, EventStakeholder::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'peserta_events.nik',
        'peserta_events.nama',
        'peserta_events.ponsel'
      ]);
      $result = $requestSearchQuery->result([]);
      return PesertaEventListResource::collection($result);
    //});
    //return $data;
  }

  public function searchPesertaPKT(Request $request)
  {
    $id_event = Events::findBySlug($request->event);
    if ($request->has('column') && $request->column == 'created_at') {
      $request->merge(['column' => 'users_profil_usaha.created_at']);
    }

    // $skpd = optional(auth()->user()->profil)->skpd;
    // $profil = auth()->user()->profil;
    // $stakeholder = json_decode($request->stakeholder);
    // //dd($stakeholder);
    // $event = Events::findBySlug($request->event);
    // $peserta = PesertaEvent::select('nik', 'nama')->where('event_id', $event->id)->get();

    $query = ProfilUsaha::select([
      'profil_peserta.id as peserta_id',
      'users_profil_usaha.id',
      'users_profil_usaha.user_id',
      'users_profil_usaha.jenis_usaha',
      'users_profil_usaha.status_badan_usaha',
      'users_profil_usaha.nama_lengkap_perusahaan',
      'users_profil_usaha.nama_komersil',
      'users_profil_usaha.alamat_usaha',
      'users_profil_usaha.nib',
      'users_profil_usaha.modal_usaha',
      'users_profil_usaha.email',
      'users_profil_usaha.ponsel',
      'users_profil_usaha.tempat_usaha',
      'users_profil_usaha.npwp',
      'users_profil_usaha.no_rt',
      'users_profil_usaha.no_rw',
      'users_profil_usaha.operasional_usaha',
      'users_profil_usaha.verifikasi',
      'users_profil_usaha.created_at',
      'users.username',
       'data_kurasi.rating',
       DB::raw("(SELECT COUNT(ID) AS IKUT_PEMASARAN FROM PESERTA_EVENTS WHERE NIK=USERS.USERNAME) as ikut_pemasaran")
    ])
    ->join('users', 'users.id', '=', 'users_profil_usaha.user_id')
    ->join('profil_peserta', 'profil_peserta.nik', '=', 'users.username')
    ->join('users_qris', 'users_qris.profil_usaha_id', '=', 'users_profil_usaha.id')
    ->leftJoin('data_kurasi', 'users.username', '=', 'data_kurasi.nik')
    ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.profil_id', '=', 'profil_peserta.id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->groupBy(
      [
        'profil_peserta.id',
        'users_profil_usaha.id',
        'users_profil_usaha.user_id',
        'users_profil_usaha.jenis_usaha',
        'users_profil_usaha.status_badan_usaha',
        'users_profil_usaha.nama_lengkap_perusahaan',
        'users_profil_usaha.nama_komersil',
        'users_profil_usaha.alamat_usaha',
        'users_profil_usaha.nib',
        'users_profil_usaha.modal_usaha',
        'users_profil_usaha.email',
        'users_profil_usaha.ponsel',
        'users_profil_usaha.tempat_usaha',
        'users_profil_usaha.npwp',
        'users_profil_usaha.no_rt',
        'users_profil_usaha.no_rw',
        'users_profil_usaha.operasional_usaha',
        'users_profil_usaha.verifikasi',
        'users_profil_usaha.created_at',
        'users.username',
        'data_kurasi.rating'
        
      ]

    );


    $query = $query->where('users_profil_usaha.verifikasi', 1)
              ->where('users_qris.verified', 1)
              ->whereRaw("users.username not in(select nik from peserta_events where event_id = $id_event->id)");

    // dd($query->toSql(), $query->getBindings());

    // if ($request->search) {
    //   $query = $query->where('users.username', $request->search);
    // }

    //$cache_key = ProfilUsaha::CACHE_TAG . '-searchpeserta-' . md5(json_encode($request->all()));
    //$cache_time = config('cache.timeout', 60 * 24 * 7);
    //$tags = [ProfilUsaha::CACHE_TAG];
    //$data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'users.username',
        'users.name',
        'users_profil_usaha.nama_komersil'
      ]);

      $result = $requestSearchQuery->result(['*']);
      return UserProfilUsahaResource::collection($result);
    //});
    //return $data;
  }

  public function getJenisUsaha(Request $request)
  {
    $profil = auth()->user()->profil;
    $query = JenisUsaha::select(['id', 'nama', 'keterangan'])
      ->actives();
    if ($request->search) $query = $query->where('id', $request->search);
    return [
      'items' => $query->get(),
    ];
  }

  public function show($slug)
  {
    $skpd = auth()->user()->profil->skpd;
    $peserta = PesertaEvent::findBySlug($slug);

    if ($peserta) {
      $peserta = PesertaEvent::query()->with('pesertaIndikator')->with('skpd')->with('jenisUsaha')->find($peserta->id);
    }
    // if($peserta){
    //   $peserta = PesertaEvent::query()->with('pesertaIndikator')
    //  ->with(['skpd' => function ($query) use ($skpd){
    //     $query->where('id', $skpd->id);
    //   }])->with('jenisUsaha')->find($peserta->id);
    // }

    return $peserta;
  }

  public function showPeserta($slug)
  {
    $peserta = PesertaEvent::findBySlug($slug);

    if ($peserta) {
      $peserta = PesertaEvent::where('id', $peserta->id)->get();
    }
    return PesertaEventListResource::collection($peserta)->first();
  }

  public function showPeserta2($slug)
  {
    $peserta = PesertaEvent::findBySlug($slug);

    if ($peserta) {
      $peserta = PesertaEvent::where('id', $peserta->id)->get();
    }
    return PesertaEventListResource2::collection($peserta)->first();
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Event Pendamping');
    $skpd = optional(auth()->user()->profil)->skpd;

    if (empty(optional($skpd)->kode)) return $this->redirectResponse($request, 'Anda tidak mempunyai SKPD. Hanya admin SKPD yang dapat membuat Peserta!', 'error');
    $request->merge(['kode_skpd' => optional($skpd)->kode]);
    $record = $this->repo->make([
      'nik',
      'nama',
      'ponsel',
      'jenis_kelamin',
      'tempat_lahir',
      'tgl_lahir',
      'agama',
      'status_kawin',
      'status_keluarga',
      'pendidikan',
      'pekerjaan',
      'alamat',
      'alamat_usaha',
      'jenis_usaha',
      'skpd_pembina',
      'event_id',
      'terdaftar_pkt',
      'created_by',
      'profil_usaha_id'
    ]);

    $result = $this->repo->savePKT($record, $request->input());

    if ($result->status == 429) {
      return json_encode($result);
    }

    return $this->redirectResponse($request, 'Peserta berhasil diinput.', 'success', $result);
  }

  public function destroy($event, Request $request)
  {
    $this->authorize('Manage Event Pendamping');

    try {
      $event = PesertaEvent::findBySlug($event);
      $this->repo->destroy($event);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Peserta Event tersebut tidak bisa dihapus!', 'error');
    }

    return $this->redirectResponse($request, 'Peserta Event telah dihapus!');
  }

  public function checkNikAndDate(Request $request)
  {
  }

  public function checkExist(Request $request)
  {
    $find = Events::findBySlug($request->slug);
    $exist = PesertaEvent::where('event_id', $find->id)->where('nik', $request->nik)->with('skpd')->first();
    if ($exist) {
      return response()->json(['valid' => false, 'data' => [
        'message' => 'Maaf NIK tersebut sudah mengikuti event',
        'data' => [
          'nama_event' => $find->nama_event,
          'skpd' => $exist->skpd ? $exist->skpd->nama : null
        ]
      ]]);
    }
    return response()->json(['valid' => true, 'data' => ['message' => 'Belum mengikuti event.']]);
  }

  // KURASI
  public function verifikasiPeserta($peserta, Request $request)
  {
    // $this->authorize('Manage Event Kasatpel');
    $pesertaEvent = PesertaEvent::findBySlug($peserta);

    if ($request->is_validated == 1) {
      //cek apakah quota masih tersedia
      // $stakeholder = EventStakeholder::find($pesertaEvent->stakeholder_id); Diganti ke REF_EVENTS
      $kuotaTenan = Events::find($pesertaEvent->event_id);
      $jumlahpeserta = PesertaEvent::where('event_id', $pesertaEvent->event_id)
      ->where('is_validated', 1)->count();
      $quota = $kuotaTenan ? $kuotaTenan->jumlah_tenan - $jumlahpeserta : 0;

      if ($quota <= 0)  return response()->json(['status' => false, 'message' => 'Verifikasi Peserta Event Pemasaran Tidak Dapat Diproses! Quota peserta/tenant sudah penuh.'], 504);
    }

    $pks = PesertaKelompokSasaran::where('peserta_id', $request->peserta_id)->first();
    try {
      $this->repo->validasi($pesertaEvent, $request);

      if ($request->is_validated == 1) {
        $this->peserta_tahapan->inputTahapan(5, $request->peserta_id, $pks->id);
      } else {
        $this->peserta_tahapan->removeTahapan(5, $request->peserta_id, $pks->id);
      }

    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Validasi peserta gagal!', 'error');
    }

    return $this->redirectResponse($request, 'Peserta Event berhasil di validasi!');
  }

  public function produkUsahas($record)
  {
    $pesertaEvent = PesertaEvent::findBySlug($record);

    $product = ProdukUsaha::select([
      'produk_usaha.id',
      'nama_produk',
      'harga_asli',
      'harga_diskon',
      'diskon_persen'
    ])
    ->join('users_profil_usaha', 'users_profil_usaha.id', 'produk_usaha.profil_usaha_id')
    ->join('users', 'users.id', '=', 'users_profil_usaha.user_id')
    ->join('peserta_events', 'peserta_events.nik', '=', 'users.username')
    ->join('users_qris', 'users_qris.profil_usaha_id', '=', 'users_profil_usaha.id')
    ->where('peserta_events.id', $pesertaEvent->id)->get();

    return ProductUsahasInfoResource::collection($product);
    // return response()->json(['product' => $product] );
  }

  public function checkQris(Request $request){
    $cek = UsersQris::where('user_id', $request->user_id)->first();
    if($cek){
      return response()->json([
        "pendaftaran" => true
      ]);
    }else{
      return response()->json([
        "pendaftaran" => false
      ]);
    }
  }
}
