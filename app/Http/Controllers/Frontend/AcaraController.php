<?php

namespace App\Http\Controllers\Frontend;

use Carbon\Carbon;
use App\Models\Events;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\AcaraResource;
use App\Http\Resources\PesertaPelatihanResource;
use App\Http\Resources\AcaraOnHomeResource;
use App\Http\Resources\PelatihanOnHomeResource;
use App\Models\Acara;
use App\Models\Pelatihan;
use App\Models\PltKolaborator;
use App\Repositories\Contracts\EventsRepository;

class AcaraController extends FrontendController
{
  /**
   * @var EventsRepository
   */
  protected $repos;

  /**
 * Create a new controller instance.
 *
 * @param EventsRepository $repos
 */

  public function __construct(EventsRepository $repos)
  {
    $this->repos = $repos;
  }

  public function acaraByMonth(Request $request)
  {
    $limit = $request->has('perPage') ? $request->perPage : 12;

    $acara = Events::whereYear('pendaftaran_mulai', date('Y'))
    ->whereMonth('pendaftaran_mulai', date('m'))
    ->whereHas('media', function ($q) {
      $q->where('collection_name', 'banner event');
    })
    ->orderBy('pendaftaran_mulai', 'DESC')
    ->paginate($limit);

    return AcaraResource::collection($acara);
  }

  public function acaraByMonth1(Request $request)
  {
    $limit = $request->has('perPage') ? $request->perPage : 3;

    $acara = Events::whereYear('pendaftaran_mulai', date('Y'))
    ->whereMonth('pendaftaran_mulai', date('m'))
    ->whereHas('media', function ($q) {
      $q->where('collection_name', 'banner event');
    })
    ->orderBy('pendaftaran_mulai', 'DESC')
    ->paginate($limit);

    return AcaraResource::collection($acara);
  }

  public function acaraByYear(Request $request)
  {
    $limit = $request->has('perPage') ? $request->perPage : 12;

    $acara = Events::whereYear('jadwal_pelaksanaan_mulai', date('Y'))
    ->whereHas('media', function ($q) {
      $q->where('collection_name', 'banner event');
    })
    ->orderBy('pendaftaran_mulai', 'DESC')
    ->paginate($limit);
    
    return AcaraResource::collection($acara);
  }

  public function feAcaraByMonth(Request $request)
  {
    $thbl = str_split($request->thbl, 4);
    $acara = DB::table('ref_events')->select([
      DB::raw('count(id) as title'),
      DB::raw("to_char(pendaftaran_mulai, 'YYYY-MM-DD' ) as mulai"),
      
      
    ])
    ->where(\DB::raw("TO_CHAR(ref_events.pendaftaran_mulai, 'yyyy')"), '=', $thbl[0])
    ->where(\DB::raw("TO_CHAR(ref_events.pendaftaran_mulai, 'MM')"), '=', $thbl[1])
    ->groupBy (DB::raw("to_char(pendaftaran_mulai, 'YYYY-MM-DD')"))
    ->get();

     return AcaraOnHomeResource::collection($acara);
  }

  public function fePelatihanByMonth(Request $request)
  {
    $thbl = str_split($request->thbl, 4);
    $acara = DB::table('ref_pelatihan_kolaborator')->select([
      DB::raw('count(id) as title'),
      DB::raw("to_char(tanggal_pelatihan, 'YYYY-MM-DD' ) as mulai"),
      
      
    ])
    ->where(\DB::raw("TO_CHAR(ref_pelatihan_kolaborator.tanggal_pelatihan, 'yyyy')"), '=', $thbl[0])
    ->where(\DB::raw("TO_CHAR(ref_pelatihan_kolaborator.tanggal_pelatihan, 'MM')"), '=', $thbl[1])
    ->groupBy (DB::raw("to_char(tanggal_pelatihan, 'YYYY-MM-DD')"))
    ->get();

     return AcaraOnHomeResource::collection($acara);
  }

  // public function upcomingEvent(Request $request)
  // {
  //   $events = $this->upcomingEvents($request);
  //   $pelatihans = $this->upcomingPelatihans($request);
  //   $result = $events->merge($pelatihans);

  //   return $result;
  // }

  public function upcomingEvent(Request $request)
  {
    $events = $this->upcomingEvents($request);
    //$pelatihans = $this->upcomingPelatihans($request);
    // $result = $events->merge($pelatihans);
    $result = $events;

    return $result;
  }

  public function upcomingEvents(Request $request)
  {
    
    $limit = 2;
    $upcoming = Events::where('pendaftaran_mulai', '>', Carbon::now())->get();

    $newLimit = $limit - $upcoming->count();
    if($newLimit != 0) {
      $last = Events::orderBy('jadwal_pelaksanaan_mulai', 'DESC')->limit($limit)->get();
    }
    $merge = $newLimit != 0 ? collect($last)->merge($upcoming)->take($limit) : $upcoming;
    
    return $merge ? $merge->sortBy('created_at')->map(function ($item) {
      return [
        'nama_event' => $item->nama_event,
        'image' => $item->image_banner,
        'type' => 'event',
        'slug_path' => $item->slug_path,
        'created_at' => $item->created_at,
        'jadwal_pelaksanaan_mulai' => $item->jadwal_pelaksanaan_mulai,
        'nama_penyelenggara' => $item->nama_penyelenggara,
        'image_banner_orig' => $item->image_banner_orig
      ];
    })->values() : [];
  }

  public function upcomingPelatihans(Request $request)
  {
    $limit = 2;
    $upcoming = Pelatihan::where('berkas_selesai', '>', Carbon::now())->get();
    $newLimit = $limit - $upcoming->count();
    if($newLimit != 0) {
      $last = Pelatihan::where('berkas_selesai', '>', Carbon::now())->orderBy('berkas_selesai', 'asc')->limit($limit)->get();
    }
    $merge = $newLimit != 0 ? collect($last)->merge($upcoming)->take($limit) : $upcoming;

    return $merge ? $merge->sortBy('created_at')->map(function ($item) {
      return [
        'nama_pelatihan' => $item->nama,
        'image' => $item->original_image_banner,
        'type' => 'pelatihan',
        'slug_path' => $item->slug_path,
        'tanggal_pelatihan' => $item->berkas_selesai,

        // 'poster' => $item->poster
      ];
    })->values() : [];
  }

  public function showAcara($slug)
  {
    $acara = Events::findBySlug($slug);

    return new AcaraResource($acara);
  }

  public function pelatihanDetail($slug)
  {
    
    $pelatihan = Pelatihan::findBySlug($slug);
    return $pelatihan;
  }
}
