<?php

namespace App\Http\Controllers\Backend;

use App\Services\SimpegApi;
use Gate;

class SimpegController extends BackendController
{
  protected $simpeg;

  public function __construct(SimpegApi $simpeg)
  {
    $this->simpeg = $simpeg;
  }

  public function cek($nrk)
  {
    // if (!Gate::check('Manage Kasatpel SKPD') || !Gate::check('Manage User'))
    // {
    //   abort(403, 'Unauthorized access!');
    // }
    return response()->json($this->simpeg->getPegawai($nrk));
  }
}
