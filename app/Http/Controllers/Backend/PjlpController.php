<?php

namespace App\Http\Controllers\Backend;

use App\Services\PjlpApi;

class PjlpController extends BackendController
{
  protected $pjlp;

  public function __construct(PjlpApi $pjlp)
  {
    $this->pjlp = $pjlp;
  }

  public function cekNik($nik)
  {
    return response()->json($this->pjlp->getAnggota($nik));
  }

  public function cekPhl($idphl)
  {
    return response()->json($this->pjlp->getPegawai($idphl));
  }
}
