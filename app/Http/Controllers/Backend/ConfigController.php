<?php

namespace App\Http\Controllers\Backend;


class ConfigController extends BackendController
{

  public function pkt($config='')
  {
    $config = empty($config) ? 'pkt' : 'pkt.'.$config;
    return response()->json(config($config));
  }

}
