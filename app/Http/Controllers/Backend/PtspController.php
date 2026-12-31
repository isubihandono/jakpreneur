<?php

namespace App\Http\Controllers\Backend;

use App\Services\PtspApi;


class PtspController extends BackendController
{
  protected $ptsp;

  public function __construct(PtspApi $ptsp)
  {
    $this->ptsp = $ptsp;
  }

  public function getPerijinanByNik($nik)
  {
    $output = $this->ptsp->getPerijinanByNik($nik);

    return response()->json($output);
  }

  public function getPerijinanLocalByNik($nik)
  {
    $output = $this->ptsp->getPerijinanLocalByNik($nik);

    return response()->json($output);
  }
}
