<?php

namespace App\Http\Controllers\Backend\Event;

use Gate;
use Carbon\Carbon;
use App\Models\Skpd;
use App\Models\Events;
use Illuminate\Http\Request;
use App\Models\EventStakeholder;
use App\Utils\RequestSearchQuery;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\EventStakeholderRepository;

class EventStakeholderController extends BackendController
{
  /**
   * @var EventStakeholderRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param EventStakeholderRepository $repo
   */
  public function __construct(EventStakeholderRepository $repo)
  {
    $this->repo = $repo;
  }

  /**
   * Search list stakeholder.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function search(Request $request)
  {
    if ($request->has('column') && $request->column == 'created_at') {
      $request->merge(['column' => 'event_stakeholder.created_at']);
    }

    $event = Events::findBySlug($request->event);
    $query = EventStakeholder::select([
      'event_stakeholder.id',
      'event_stakeholder.stakeholder',
      'event_stakeholder.kuota',
      'event_stakeholder.jenis',
      'ref_skpd.id as id_skpd',
      'ref_skpd.kode as kode_skpd',
      'ref_skpd.nama as nama_skpd',
    ])
    ->leftJoin('ref_skpd', DB::raw(config('database.default') == 'mysql' ? 'ref_skpd.id' : 'CAST("REF_SKPD"."ID" as VARCHAR2(191))'), '=', 'event_stakeholder.stakeholder')
    // ->with('skpd')
    ->where('event_id', $event->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_skpd.nama',
      'ref_skpd.kode',
    ]);

    if ($request->get('exportData')) {
      $mapping = function ($row) {
        return [
          'stakeholder' => "" . $row->stakeholder . " ",
          'kuota' => $row->kuota,
          'jenis' => $row->jenis == 1 ? 'Internal' : 'Eksternal',
        ];
      };

      $formats =         [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
      ];

      return $requestSearchQuery->export(
        [
          'stakeholder',
          'kuota',
          'jenis',
        ],
        [
          'Stakeholder',
          'Kuota',
          'Jenis Stakeholder',
        ],
        'stakeholder_event_',
        $formats,
        $mapping
      );
    }

    return $requestSearchQuery->result([
      'ref_events.nama_event',
      'ref_events.nama_penyelenggara',
      'ref_events.lokasi',
      'ref_events.pembiayaan',
    ]);
  }

  public function searchStakeholder($slug, Request $request)
  {
    $event = Events::findBySlug($slug);
    $query = Events::where('ref_events.id', $event->id);
    return [
      'items' => $query->get(),
    ];
    // ========================================================
    // DIHILANGKAN KARENA TIDAK MEMBACA STAKEHOLDER
    // ========================================================
    // $query = EventStakeholder::select([
    //   'event_stakeholder.id',
    //   'event_stakeholder.stakeholder',
    //   'event_stakeholder.kuota',
    //   'event_stakeholder.jenis',
    //   'ref_skpd.id as id_skpd',
    //   'ref_skpd.kode as kode_skpd',
    //   'ref_skpd.nama as nama_skpd',
    //   'ref_skpd.id_induk as id_induk',
    //   'ref_skpd.is_skpd',
    // ])
    // ->leftJoin('ref_skpd', DB::raw(config('database.default') == 'mysql' ? 'ref_skpd.id' : 'CAST("REF_SKPD"."ID" as VARCHAR2(191))'), '=', 'event_stakeholder.stakeholder')
    // // ->with('skpd')
    // ->where('event_id', $event->id);

    // $cache_key = EventStakeholder::CACHE_TAG . '-search-stkhldr-' . $slug . md5(json_encode($request->all()));
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $data = cache()->tags([Events::CACHE_TAG, EventStakeholder::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
    //   if ($request->stakeholder) {
    //     return $query = $query->where('stakeholder', $request->stakeholder)->first();
    //   }
    //   return [
    //     'items' => $query->get(),
    //   ];
    // });
    // return $data;
  }

  public function searchSKPD(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }
    // $kode_lama = array_map(function ($s) {
    //   return trim($s);
    // }, explode(",", optional($skpd)->kode_lama));
    // dd($kode_skpd);

    $year = Carbon::now()->year;
    $search = $request->search;
    $cari = Skpd::where('tahun_aktif', $year)
    ->where('is_organizer', 1)
    ->where('ref_skpd.kode', $kode_skpd)
    ->when($search, function ($query, $search) {
      return $query->where(function ($q) use ($search) {
        $q->whereRaw("UPPER(ref_skpd.kode) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
      });
    });

    // $cache_key = Skpd::CACHE_TAG . '-penyelenggara-opt-' . $year . md5(json_encode($request->all()));
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $tags = [Skpd::CACHE_TAG];
      return [
        'items' => $cari->get(),
      ];
    // };

    // return $data ;
  }

  public function searchAllSkpd(Request $request)
  {

    $year = Carbon::now()->year;
    $search = $request->search;
    $cari = Skpd::where('tahun_aktif', $year)
    ->where('is_organizer', 1)
    ->when($search, function ($query, $search) {
      return $query->where(function ($q) use ($search) {
        $q->whereRaw("UPPER(ref_skpd.kode) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
      });
    });

    $cache_key = Skpd::CACHE_TAG . '-penyelenggara-opt-get-all' . $year . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [Skpd::CACHE_TAG];
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($cari) {
      return [
        'items' => $cari->get(),
      ];
    });

    return $data;
  }

  public function searchDinasSkpd(Request $request)
  {

    $year = Carbon::now()->year;
    $search = $request->search;
    $cari = Skpd::where('tahun_aktif', $year)
      ->where('is_organizer', 1)
      ->where('is_ukpd', 0)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_skpd.kode) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
        });
      });

    $cache_key = Skpd::CACHE_TAG . '-penyelenggara-opt-get-dinas' . $year . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [Skpd::CACHE_TAG];
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($cari) {
      return [
        'items' => $cari->get(),
      ];
    });

    return $data;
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
    $cek_kuota = Events::where('id', $request->event_id)->first();
    $jumlah_tenan = $cek_kuota->jumlah_tenan;
    $kuota_terpakai = $cek_kuota->kuota_tenan_terpakai;
    $sisa = "$cek_kuota->sisa_kuota_tenan";

    if($request->kuota > $sisa){
      return $this->redirectResponse($request, 'Error! Jumlah kuota melebihi kuota yang tersisa!', 'error', 'quota');
    }

    if (empty(optional($skpd)->kode)) return $this->redirectResponse($request, 'Anda tidak mempunyai SKPD. Hanya admin SKPD yang dapat membuat Stakeholder!', 'error');
    $request->merge(['kode_skpd' => optional($skpd)->kode]);
    $record = EventStakeholder::make(
      $request->only(
        'stakeholder',
        'kuota',
        'jenis',
        'event_id'
      )
    );

    $result = $this->repo->save($record, $request->input());

    return $this->redirectResponse($request, 'Stakeholder berhasil diinput.', 'success', $result);
  }

    /**
     * Display the specified resource.
     *
     * @param  slug  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
      $event = EventStakeholder::findBySlug($slug);
      if($event){
        $event = EventStakeholder::select('*')->with('skpd')->find($event->id);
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
      $event = EventStakeholder::findBySlug($event);

      $result = $this->repo->update($event, $request->input(), $request->file('file_upload'));

      return $this->redirectResponse($request, 'Stakeholder berhasil diubah.', 'success', $result);
    }

    public function confirm(Request $request)
    {
      $this->authorize('Manage Event Pendamping');
      $event = Events::findBySlug($request->slug);
      $stakeholder = EventStakeholder::where('event_id', $event->id)->first();

      try {
        $this->repo->confirm($stakeholder);
      } catch (\Exception $ex) {
        return $this->redirectResponse($request, 'Konfirmasi peserta gagal!','error');
      }

      return $this->redirectResponse($request, 'Peserta Event di konfirmasi!');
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
      $event = EventStakeholder::findBySlug($event);

      try {
        $this->repo->destroy($event);
      } catch (\Exception $ex) {
        return $this->redirectResponse($request, 'Stakeholder tersebut tidak bisa dihapus karena sudah ada peserta yang mendaftar!','error');
      }

      return $this->redirectResponse($request, 'Stakeholder telah dihapus!');
    }

    public function cekKuotaPeserta($slug) {
      $skpd = optional(auth()->user()->profil)->skpd;
      try {
        $event = Events::findBySlug($slug);
        $stakeholder = EventStakeholder::where('event_id', $event->id)
        ->where('stakeholder', $skpd->id)
        ->first();
      } catch (\Exception $ex) {
        return $this->redirectResponse($slug, 'Cek kuota gagal!','error');
      }
      $data = [
        'id' => $stakeholder->id,
        'slug_path' => $stakeholder->slug_path,
        'kuota' => $stakeholder->kuota,
        'sisa_kuota' => $stakeholder->sisa_kuota,
      ];
      return $event ? $data : null;
    }

}
