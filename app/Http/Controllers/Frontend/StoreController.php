<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Models\PesertaProfilUsaha;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProfilUsahaAndOwnerResource;

class StoreController extends Controller
{
  public function getDetailToko($slug)
  {
    $profil_usaha = PesertaProfilUsaha::findBySlug($slug);
    $result = new ProfilUsahaAndOwnerResource($profil_usaha);
    return $profil_usaha ? jsend_success($result) : jsend_error(null);
  }
}
