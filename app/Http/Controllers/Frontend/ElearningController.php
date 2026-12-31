<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\ElearningResource;
use App\Models\Elearning;
use App\Repositories\Contracts\ElearningRepository;

class ElearningController extends FrontendController
{
  /**
   * @var ElearningRepository
   */
  protected $repos;

  /**
 * Create a new controller instance.
 *
 * @param ElearningRepository $repos
 */

  public function __construct(ElearningRepository $repos)
  {
    $this->repos = $repos;
  }

  public function elearningIndex(Request $request)
  {

    // \DB::enableQueryLog(); // Enable query log
    // $limit = $request->has('perPage') ? $request->perPage : 12;
    // $elearning = Elearning::whereMonth('created_at', date('m'))
    // ->whereHas('media', function ($q) {
    //   $q->where('active', 1);
    // })
    // ->paginate($limit);
    // // Your Eloquent query executed by using get()
    // dd(\DB::getQueryLog()); // Show results of log
    
    $limit = $request->has('perPage') ? $request->perPage : 12;

    $elearning = Elearning::where('active', 1)
    ->paginate($limit);

    return ElearningResource::collection($elearning);
  }

  public function elearningRelated(Request $request)
  {

    $limit = $request->has('perPage') ? $request->perPage : 12;

    $elearning = Elearning::where('active', 1)
    ->paginate($limit);

    return ElearningResource::collection($elearning);
  }

  public function showElearning($slug)
  {
    $elearning = Elearning::findBySlug($slug);

    return new ElearningResource($elearning);
  }
}