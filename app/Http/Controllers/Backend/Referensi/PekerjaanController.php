<?php

namespace App\Http\Controllers\Backend\Referensi;

use Illuminate\Http\Request;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PekerjaanRepository;

class PekerjaanController extends BackendController
{
  /**
   * @var PekerjaanRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param PekerjaanRepository $repo
   */
  public function __construct(PekerjaanRepository $repo)
  {
    $this->repo = $repo;
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->repo
      ->select(['id', 'nama'])
      ->orWhereRaw(
        "UPPER(nama) like " . "'%" . strtoupper($query) . "%'"
      );

    return [
      'items' => $cari->get(),
    ];
  }
}
