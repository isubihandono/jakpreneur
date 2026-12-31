<?php

namespace App\Http\Controllers\Backend\Event;

use Gate;
use App\Models\Skpd;
use App\Models\User;
use App\Models\Events;
use App\Models\PesertaEvent;
use Illuminate\Http\Request;
use App\Models\ProfilKasatpel;
use App\Models\EventStakeholder;
use App\Models\ProfilPendamping;
use App\Models\EventPesertaIndikator;
use App\Http\Resources\EventsResource;
use App\Http\Resources\EventsInfoResource;
use App\Http\Resources\EventsIndexResource;
use App\Http\Resources\KasatpelEventResource;
use App\Http\Resources\PendampingEventResource;
use App\Repositories\Contracts\EventsRepository;
use App\Http\Controllers\Backend\BackendController;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use Illuminate\Support\Facades\DB;

class EventController extends BackendController
{
  /**
   * @var EventsRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param EventsRepository $repo
   */
  public function __construct(EventsRepository $repo)
  {
    $this->repo = $repo;
  }

  public function searchSKPD(Request $request)
  {
    $skpd = Skpd::select(['id', 'kode', 'nama', 'id_induk'])
      ->where('id_induk', 0)
      ->get();

    $ukpd = Skpd::select(['id', 'kode', 'nama', 'id_induk'])
      ->whereNotNull('id_induk')
      ->where('id_induk', '!=', 0)
      ->get()->groupBy('id_induk');

    $all_skpd = $skpd->map(function ($item) use ($ukpd) {
      $parent_id = $item->id;
      $filtered = $ukpd->filter(function ($value, $id) use ($parent_id) {
        return $id == $parent_id;
      });
      $merge = $filtered->flatten(1)->prepend($item);
      $item["sudin_skpd"] = $merge->toArray();
      return $item;
    });

    return [
      'items' => $all_skpd->all(),
    ];
  }


  public function searchKasatpel(Request $request)
  {
    $date = \Carbon\Carbon::now();
    $year = $date->format('Y');
    $search = $request->search;
    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = optional($skpd)->kode;
    $query = ProfilKasatpel::query()
      ->select([
        'profil_kasatpel.id',
        'profil_kasatpel.nrk',
        // 'ref_skpd.nama as skpd_nama',
        // 'ref_skpd.kode as kode_skpd',
        'profil_kasatpel.nama',
        'profil_kasatpel.alamat',
        'profil_kasatpel.email',
        'profil_kasatpel.ponsel',
        'profil_kasatpel.kode_skpd',
        'profil_kasatpel.active'
      ])
      ->join('ref_skpd', function ($join) use ($year) {
        $join->on('ref_skpd.kode', '=', 'profil_kasatpel.kode_skpd')
        ->where('ref_skpd.tahun_aktif', $year);
      })
      ->where('profil_kasatpel.active', 1)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q = $q->whereRaw("UPPER(profil_kasatpel.nama) like '%" . strtoupper($search) . "%'");
        });
      });

    if (auth()->user()->isAdminSkpd()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $request->merge(['req_skpd' => $skpd_ids]);
      $query = $query->whereIn('ref_skpd.id', $skpd_ids);
    }

    $cache_key = ProfilKasatpel::CACHE_TAG . '-event-kasatpel-opt-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [ProfilKasatpel::CACHE_TAG . $kode_skpd];
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($query) {
      return [
        'items' => KasatpelEventResource::collection($query->get()),
      ];
    });

    return $data;
  }

  public function searchPendampingDinas(Request $request)
  {
    $date = \Carbon\Carbon::now();
    $year = $date->format('Y');
    $search = $request->search;
    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = optional($skpd)->kode;
    $query = ProfilKasatpel::query()
      ->select([
        'profil_kasatpel.id',
        'profil_kasatpel.nrk',
        // 'ref_skpd.nama as skpd_nama',
        // 'ref_skpd.kode as kode_skpd',
        'profil_kasatpel.nama',
        'profil_kasatpel.alamat',
        'profil_kasatpel.email',
        'profil_kasatpel.ponsel',
        'profil_kasatpel.kode_skpd',
        'profil_kasatpel.active',
        'profil_kasatpel.is_tugas'
      ])
      ->join('ref_skpd', function ($join) use ($year) {
        $join->on('ref_skpd.kode', '=', 'profil_kasatpel.kode_skpd')
        ->where('ref_skpd.tahun_aktif', $year);
      })
      ->where('profil_kasatpel.active', 1)
      // ->where('profil_kasatpel.is_tugas', 2)
      ->where(DB::raw('TRIM(profil_kasatpel.is_tugas)'), 2)
      ->where('profil_kasatpel.kode_skpd', $kode_skpd);

      // ->when($search, function ($query, $search) {
      //   return $query->where(function ($q) use ($search) {
      //     $q = $q->whereRaw("UPPER(profil_kasatpel.nama) like '%" . strtoupper($search) . "%'");
      //   });
      // });

    if (auth()->user()->isAdminSkpd()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $request->merge(['req_skpd' => $skpd_ids]);
      $query = $query->whereIn('ref_skpd.id', $skpd_ids);
    }


    $cache_key = ProfilKasatpel::CACHE_TAG . '-event-kasatpel-dinas-for-opt-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [ProfilKasatpel::CACHE_TAG . $kode_skpd];
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($query) {
      return [
        'items' => KasatpelEventResource::collection($query->get()),
      ];
    });

    return $data;

    // $date = \Carbon\Carbon::now();
    // $year = $date->format('Y');
    // $search = $request->search;
    // $skpd = optional(auth()->user()->profil)->skpd;
    // $kode_skpd = optional($skpd)->kode;
    // $query = ProfilKasatpel::query()
    //   ->select([
    //     'profil_kasatpel.id',
    //     'profil_kasatpel.nrk',
    //     // 'ref_skpd.nama as skpd_nama',
    //     // 'ref_skpd.kode as kode_skpd',
    //     'profil_kasatpel.nama',
    //     'profil_kasatpel.alamat',
    //     'profil_kasatpel.email',
    //     'profil_kasatpel.ponsel',
    //     'profil_kasatpel.kode_skpd',
    //     'profil_kasatpel.active'
    //   ])
    //   ->join('ref_skpd', function ($join) use ($year) {
    //     $join->on('ref_skpd.kode', '=', 'profil_kasatpel.kode_skpd')
    //       ->where('ref_skpd.tahun_aktif', $year);
    //   })
    //   ->where('profil_kasatpel.active', 1)
    //   ->where('profil_kasatpel.is_tugas', 2)
    //   ->where('profil_kasatpel.kode_skpd', $kode_skpd)
    //   ->when($search, function ($query, $search) {
    //     return $query->where(function ($q) use ($search) {
    //       $q = $q->whereRaw("UPPER(profil_kasatpel.nama) like '%" . strtoupper($search) . "%'");
    //     });
    //   });

    // if (auth()->user()->isAdminSkpd()) {
    //   $skpd_ids = $this->mappingSkpd($kode_skpd);
    //   $request->merge(['req_skpd' => $skpd_ids]);
    //   $query = $query->whereIn('ref_skpd.id', $skpd_ids);
    // }


    // $cache_key = ProfilKasatpel::CACHE_TAG . '-event-kasatpel-pendin-opt-' . md5(json_encode($request->all()));
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $tags = [ProfilKasatpel::CACHE_TAG . $kode_skpd];
    // $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($query) {
    //   return [
    //     'items' => KasatpelEventResource::collection($query->get()),
    //   ];
    // });

    // return $data;
  }

  public function searchKasatpelDinas(Request $request)
  {
    $date = \Carbon\Carbon::now();
    $year = $date->format('Y');
    $search = $request->search;
    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = optional($skpd)->kode;
    $query = ProfilKasatpel::query()
      ->select([
        'profil_kasatpel.id',
        'profil_kasatpel.nrk',
        // 'ref_skpd.nama as skpd_nama',
        // 'ref_skpd.kode as kode_skpd',
        'profil_kasatpel.nama',
        'profil_kasatpel.alamat',
        'profil_kasatpel.email',
        'profil_kasatpel.ponsel',
        'profil_kasatpel.kode_skpd',
        'profil_kasatpel.active',
        'profil_kasatpel.is_tugas'
      ])
      ->join('ref_skpd', function ($join) use ($year) {
        $join->on('ref_skpd.kode', '=', 'profil_kasatpel.kode_skpd')
          ->where('ref_skpd.tahun_aktif', $year);
      })
      ->where('profil_kasatpel.active', 1)
      // ->where('profil_kasatpel.is_tugas', 1)
      ->where(DB::raw('TRIM(profil_kasatpel.is_tugas)'), 1)
      ->where('profil_kasatpel.kode_skpd', $kode_skpd)

      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q = $q->whereRaw("UPPER(profil_kasatpel.nama) like '%" . strtoupper($search) . "%'");
        });
      });

    if (auth()->user()->isAdminSkpd()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $request->merge(['req_skpd' => $skpd_ids]);
      $query = $query->whereIn('ref_skpd.id', $skpd_ids);
    }

    // dd(getQueries($query));


    $cache_key = ProfilKasatpel::CACHE_TAG . '-event-kasatpel-kepsek-opt-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [ProfilKasatpel::CACHE_TAG . $kode_skpd];
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($query) {
      return [
        'items' => KasatpelEventResource::collection($query->get()),
      ];
    });

    return $data;
  }

  public function searchPendamping(Request $request)
  {
    $search = $request->search;
    $date = \Carbon\Carbon::now();
    $year = $date->format('Y');
    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = optional($skpd)->kode;

    $query = ProfilPendamping::query()
      ->select([
        'profil_pendamping.id',
        'profil_pendamping.idphl',
        'profil_pendamping.nama',
        'profil_pendamping.alamat',
        'profil_pendamping.email',
        'profil_pendamping.ponsel',
        // 'ref_skpd.nama as skpd_nama',
        // 'ref_skpd.kode as kode_skpd',
        'profil_pendamping.skpd_id',
        'profil_pendamping.active'
        
      ])
      ->join('ref_skpd', function ($join) use ($year) {
        $join->on('ref_skpd.id', '=', 'profil_pendamping.skpd_id')
          ->where('ref_skpd.tahun_aktif', $year);
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(profil_pendamping.nama) like '%" . strtoupper($search) . "%'");
        });
      });

    if (auth()->user()->isAdminSkpd()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $request->merge(['req_skpd' => $skpd_ids]);
      $query = $query->whereIn('ref_skpd.id', $skpd_ids);
    }

    $cache_key = ProfilPendamping::CACHE_TAG . '-event-pendamping-opt-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [ProfilPendamping::CACHE_TAG . $kode_skpd];
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($query) {
      return [
        'items' => PendampingEventResource::collection($query->get()),
      ];
    });

    return $data;
  }

  public function getJenisPemasaran(Request $request)
  {
    $search = $request->search;


    $table = \DB::table('ref_general');
    $query = $table->select([
      'ref_general.id',
      'ref_general.jenis_referensi',
      'ref_general.nama'
    ])->where('ref_general.jenis_referensi', 13)
      // ->when($search, function ($query, $search) {
      //   return $query->where(function ($q) use ($search) {
      //     $q->whereRaw("UPPER(ref_general.nama) like '%" . strtoupper($search) . "%'");
      //   });
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_general.id) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(ref_general.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->get();

    return response()->json($query);
  }
  /**
   * Search list event.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function search(Request $request)
  {
    if ($request->has('column')) {
      $column = $request->get('column');
      $search = ($column == 'nama_skpd') ? 'ref_skpd.nama' : $column;
      $search = ($column == 'dibuat') ? 'profil_admin.nama' : $column;
      $request->merge(['column' => $search]);
    }
    $date = \Carbon\Carbon::now();
    $dateOnly = $date->format('Y-m-d');
    $year = $date->format('Y');

    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
      $is_skpd = $skpd->is_skpd;
      $is_active = $skpd->active;
    }
    $kode_lama = array_map(function ($s) {
      return trim($s);
    }, explode(",", optional($skpd)->kode_lama));

    // function view all
    if (!auth()->user()->is_super_admin) {
    $nrk = auth()->user()->profil->nrk;
     }
    
    $query = $this->repo
      ->select([
        'ref_events.id',
        'ref_events.nama_event',
        'ref_events.nama_penyelenggara',
        'ref_events.lokasi',
        'ref_events.pembiayaan',
        'ref_events.pendaftaran_mulai',
        'ref_events.pendaftaran_selesai',
        'ref_events.jadwal_pelaksanaan_mulai',
        'ref_events.jadwal_pelaksanaan_selesai',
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
        'ref_general.nama',
        'ref_events.active',
        \DB::raw("CASE WHEN TO_CHAR(ref_events.jadwal_pelaksanaan_selesai, 'yyyy-mm-dd') > '". $dateOnly."' THEN 'belum' ELSE 'selesai' END as status")
      ])
      ->join('profil_admin', 'profil_admin.nrk', '=', 'ref_events.created_by')
      ->leftJoin('ref_general','ref_events.jenis_pemasaran_id' , '=', 'ref_general.id')
      ->join('ref_skpd', function ($join) use ($year) {
        $join->on('ref_skpd.kode', '=', 'profil_admin.kode_skpd')
          ->where('ref_skpd.tahun_aktif', $year);
      });
      // ->whereIn('ref_events.nama_penyelenggara', $kode_lama);
    // ->join('ref_skpd', 'ref_skpd.kode', '=', 'profil_admin.kode_skpd');
    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
        $query = $query->whereIn('ref_events.nama_penyelenggara', $kode_lama)->orWhere('ref_events.created_by', $nrk);
      }
      if ($is_skpd ==  1 && $is_active == 0) {
        $query = $query->whereNotNull('ref_events.jenis_pemasaran_id');
      } else {
        $query = $query->whereNull('ref_events.jenis_pemasaran_id');
      }
    }

    if ($request->has('status')) {
      if($request->status == 'berjalan') {
        $query = $query->where(\DB::raw("TO_CHAR(ref_events.jadwal_pelaksanaan_selesai, 'yyyy-mm-dd')"), '>', $dateOnly);
      }
      else if($request->status == 'selesai') {
        $query = $query->where(\DB::raw("TO_CHAR(ref_events.jadwal_pelaksanaan_selesai, 'yyyy-mm-dd')"), '<', $dateOnly);
      }
    }

    // dd($query->toSql(), $query->getBindings());

    $cache_key = Events::CACHE_TAG . '-search-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Events::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'ref_events.nama_event',
        // 'ref_events.nama_penyelenggara',
        'ref_events.lokasi',
        'ref_events.pembiayaan',
        'ref_skpd.nama',
        // 'profil_admin.nama',
      ]);
      $result = $requestSearchQuery->result([]);
      return EventsInfoResource::collection($result);
    });
    return $data;
  }

  public function searchEvent(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    if ($request->has('column') && $request->column == 'nama_skpd') {
      $request->merge(['column' => 'ref_skpd.nama']);
    }
    $profil_id = auth()->user()->profil_id;

    $query = Events::query();
    $query = $query->with(['stakeholders' => function ($query) use ($skpd) {
      $query->where('stakeholder', $skpd->id);
    }]);

    $query = $query->where(function ($q) use ($skpd, $profil_id) {
      $q->whereRaw("FIND_IN_SET($profil_id,pendamping) > 0")
        ->orWhereHas('stakeholders', function ($stk) use ($skpd) {
          $stk->where('event_stakeholder.stakeholder', $skpd->id);
        });
    });


    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_events.*',
    ]);

    return $requestSearchQuery->result([
      'ref_events.*',
    ]);
  }

  public function searchEventPenyelenggara(Request $request)
  {
    // dd('penyelenggara');
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Event SKPD');
    $skpd = optional(auth()->user()->profil)->skpd;

    $pendamping = collect($request->pendamping)->pluck('id')->toArray() ?? [];
    $pendamping = $pendamping ? implode(",", $pendamping) : '';

    $request->merge([
      'nama_penyelenggara' => is_array($request->nama_penyelenggara) ? $request->nama_penyelenggara['kode'] : $request->nama_penyelenggara,
      'jenis_pemasaran_id' => is_array($request->jenis_pemasaran_id) ? $request->jenis_pemasaran_id['id'] : $request->nama_jenis_pemasaran_id,
      'kasatpel' => is_array($request->kasatpel) ? $request->kasatpel['id'] : $request->kasatpel,
      'pendamping' => $pendamping,
      'created_by' => auth()->user()->username
    ]);

    if (empty(optional($skpd)->kode)) return $this->redirectResponse($request, 'Anda tidak mempunyai SKPD. Hanya admin SKPD yang dapat membuat event!', 'error');
    $request->merge(['kode_skpd' => optional($skpd)->kode]);
    $record = $this->repo->make(
      $request->only(
        'nama_event',
        'nama_penyelenggara',
        'pendaftaran_mulai',
        'pendaftaran_selesai',
        'jadwal_pelaksanaan_mulai',
        'jadwal_pelaksanaan_selesai',
        'jumlah_tenan',
        'lokasi',
        'deskripsi_event',
        'pembiayaan',
        'penanggung_jawab',
        'phone_penanggung_jawab',
        'kasatpel',
        'pendamping',
        'created_by',
        'jenis_pemasaran_id'
      )
    );

    $result = $this->repo->save($record, $request->input(), $request->file('file_upload'), $request->file('image_banner'));

    return $this->redirectResponse($request, 'Event berhasil diinput.', 'success', $result);
  }

  /**
   * Display the specified resource.
   *
   * @param  slug  $slug
   * @return \Illuminate\Http\Response
   */
  public function show($slug)
  {
    // $skpd = optional(auth()->user()->profil->skpd);

    // $cek = EventStakeholder::findBySlug($slug);
    $event = Events::findBySlug($slug);
    return $event;
  }

  public function showIndikator($slug)
  {
    $skpd = auth()->user()->profil->skpd;

    $event = Events::findBySlug($slug);
    if ($event) {
      $events = Events::where('id', $event->id)->first();

      $cache_key = Events::CACHE_TAG . '-indikator-event-show-' . md5(json_encode($slug));
      $cache_time = config('cache.timeout', 60 * 24 * 7);
      $tags = [Events::CACHE_TAG, PesertaEvent::CACHE_TAG, EventPesertaIndikator::CACHE_TAG, EventStakeholder::CACHE_TAG];
      $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($events) {
        return $events;
      });
      return $data;
    }

    return $event;
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update($event, Request $request)
  {
    $this->authorize('Manage Event SKPD');
    $event = Events::findBySlug($event);
    $pendamping = collect($request->pendamping)->pluck('id')->toArray() ?? [];
    $pendamping = $pendamping ? implode(",", $pendamping) : '';
    $request->merge([
      'nama_penyelenggara' => is_array($request->nama_penyelenggara) ? $request->nama_penyelenggara['kode'] : $request->nama_penyelenggara,
      'jenis_pemasaran_id' => is_array($request->jenis_pemasaran_id) ? $request->jenis_pemasaran_id['id'] : $request->nama_jenis_pemasaran_id,
      'kasatpel' => is_array($request->kasatpel) ? $request->kasatpel['id'] : $request->kasatpel,
      'pendamping' => $pendamping,
    ]);

    $event->fill(
      $request->only(
        'nama_event',
        'nama_penyelenggara',
        'pendaftaran_mulai',
        'pendaftaran_selesai',
        'jadwal_pelaksanaan_mulai',
        'jadwal_pelaksanaan_selesai',
        'jumlah_tenan',
        'lokasi',
        'deskripsi_event',
        'pembiayaan',
        'penanggung_jawab',
        'phone_penanggung_jawab',
        'kasatpel',
        'pendamping',
        'created_by',
        'jenis_pemasaran_id'
      )
    );

    $result = $this->repo->save($event, $request->input(), $request->file('file_upload'), $request->file('image_banner'));

    return $this->redirectResponse($request, 'Event berhasil diubah.', 'success', $result);
  }

  public function indikator($slug, Request $request) //update indikator
  {
    $this->authorize('Manage Event Pendamping');
    $event = Events::findBySlug($slug);

    $input = [
      'jumlah_pengunjung' => $request->jumlah_pengunjung,
      'coverage_media' => $request->coverage_media,
      'updated_by' => auth()->user()->id,
      '_method' => $request->_method,
    ];

    $result = $this->repo->updateIndikator($event, $input);

    return $this->redirectResponse($request, 'Event Indikator berhasil diubah.', 'success', $result);
  }

  public function validasiEvent(Request $request)
  {
    $this->authorize('Manage Event Kasatpel');
    $event = Events::findBySlug($request->slug);

    try {
      $this->repo->validasiEvent($event, $request);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Validasi event gagal!', 'error');
    }

    return $this->redirectResponse($request, 'Event indikator di validasi!');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  Event  $event
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function destroy($event, Request $request)
  {
    $this->authorize('Manage Event SKPD');

    try {
      $event = Events::findBySlug($event);
      $this->repo->destroy($event);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Event tersebut tidak bisa dihapus!', 'error');
    }

    return $this->redirectResponse($request, 'Event telah dihapus!');
  }

  public function cekKuota($slug)
  {
    try {
      $event = Events::findBySlug($slug);
    } catch (\Exception $ex) {
      return $this->redirectResponse($slug, 'Cek kuota gagal!', 'error');
    }

    return [
      'status' => 'success',
      'data' => [
        'jumlah_tenan' => $event->jumlah_tenan,
        'kuota_terpakai' => $event->kuota_tenan_terpakai
      ]
    ];
  }

  public function eventList(Request $request)
  {
    if ($request->has('column') && $request->column == 'nama_skpd') {
      $request->merge(['column' => 'ref_skpd.nama']);
    }

    $profil_id = auth()->user()->profil_id;
    // dd($profil_id);

    $query = Events::select('*');
    if (auth()->user()->is_kasatpel) {
      $query = $query->where('ref_events.kasatpel', $profil_id);
    }

    // dd($query->toSql(), $query->getBindings());
    // if ($request->get('exportData')) {

    // }

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_events.nama_event',
      'ref_events.nama_penyelenggara',
      'ref_events.lokasi',
      'ref_events.pembiayaan',
    ]);

    return $requestSearchQuery->result([
      'ref_events.nama_event',
      'ref_events.nama_penyelenggara',
      'ref_events.lokasi',
      'ref_events.pembiayaan',
    ]);
  }
}
