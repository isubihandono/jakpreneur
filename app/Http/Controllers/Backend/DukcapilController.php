<?php

namespace App\Http\Controllers\Backend;

use App\Services\DukcapilApi;

class DukcapilController extends BackendController
{
  protected $dukcapil;

    public function __construct(DukcapilApi $dukcapil)
    {
      $this->dukcapil = $dukcapil;
    }

    public function cek($nik)
    {
      $ref = request()->ref ? request()->ref : 'PKT';
      return response()->json($this->dukcapil->getAnggota($nik, $ref));
    }
}
