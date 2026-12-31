<?php

namespace App\Http\Controllers\Kblis;

use App\Models\RefKbli;
use Illuminate\Http\Request;
use App\Http\Resources\KbliResource;
use App\Http\Controllers\Controller;
use Auth;

class KbliController extends Controller
{

  public function index(Request $request){
    $kbli = RefKbli::all();
    return KbliResource::collection($kbli->paginate());
  }

  public function search(Request $request)
  {
    $digit = $request->digit;
    $search = $request->search;
    $kbli = RefKbli::select('kode','judul','deskripsi')->where('digit', $digit);
    if(!empty($search)){
      $kbli->whereRaw("LOWER(judul) LIKE '%".strtolower($search)."%'");
    }
    return KbliResource::collection($kbli->paginate());
  }
}
