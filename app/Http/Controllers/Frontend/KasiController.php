<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\KasiResource;
use App\Models\Kasi;
use App\Repositories\Contracts\KasiRepository;

class KasiController extends FrontendController
{
  /**
   * @var KasiRepository
   */
  protected $repos;

  /**
 * Create a new controller instance.
 *
 * @param KasiRepository $repos
 */

  public function __construct(KasiRepository $repos)
  {
    $this->repos = $repos;
  }

  public function kasiIndex(Request $request)
  {

    // \DB::enableQueryLog(); // Enable query log
    // $limit = $request->has('perPage') ? $request->perPage : 12;
    // $kasi = Kasi::whereMonth('created_at', date('m'))
    // ->whereHas('media', function ($q) {
    //   $q->where('active', 1);
    // })
    // ->paginate($limit);
    // // Your Eloquent query executed by using get()
    // dd(\DB::getQueryLog()); // Show results of log

    $limit = $request->has('perPage') ? $request->perPage : 12;

    $kasi = Kasi::where('active', 1)
    ->paginate($limit);

    return KasiResource::collection($kasi);
  }

  public function kasiRelated(Request $request)
  {

    $limit = $request->has('perPage') ? $request->perPage : 12;

    $kasi = Kasi::where('active', 1)
    ->paginate($limit);

    return KasiResource::collection($kasi);
  }

  public function showKasi($slug)
  {
    $kasi = Kasi::findBySlug($slug);

    return new KasiResource($kasi);
  }
}
