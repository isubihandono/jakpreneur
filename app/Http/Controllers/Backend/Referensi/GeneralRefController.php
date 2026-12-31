<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Http\Controllers\Backend\BackendController;
use Illuminate\Http\Request;
use App\Models\GeneralReferensi;
use App\Models\RefKategoriUsaha;
use App\Models\RefBahanBppjb;
use App\Models\RefSatuanBppjb;

class GeneralRefController extends BackendController
{
  public function search(Request $request)
  {
    $query = GeneralReferensi::select(['id', 'nama', 'jenis_referensi', 'code']);
    if($request->jenis) {
      $query = $query->where('jenis_referensi', $request->jenis);
    }
    $query = $query->actives();

    return [
      'items' => $query->orderBy('id')->get(),
    ];
  }

  public function searchMulti(Request $request)
  {
    $search = explode(',', $request->jenis);
    $query = GeneralReferensi::select(['id', 'nama', 'jenis_referensi', 'code', 'description']);
    if($request->jenis) {
      $query = $query->whereIn('jenis_referensi', $search);
    }
    $query = $query->actives();

    return [
      'items' => $query->get(),
    ];
  }

  public function search_kategoriNonAktif(Request $request)
  {
    $cari = GeneralReferensi::select(['id', 'nama', 'jenis_referensi', 'code'])->where('jenis_referensi', 6);

    // if ($request->jenis) {
    //   $cari = $cari->where('nama', 'like', '%'. $request->jenis . '%');
    // }
    $cari = $cari->actives();
    return [
      'items' => $cari->get(),
    ];
  }

  public function getKategoriUsaha(){
    $data = RefKategoriUsaha::select([
      'id',
      'nama_kategori'
    ])->where('active', 1)->get();
    return response()->json($data);
  }

  public function getBahanProduk(){
    $data = RefBahanBppjb::select([
      'id',
      'nama_bahan'
    ])->where('active', 1)->get();
    return response()->json($data);
  }

  public function getSatuanProduk(){
    $data = RefSatuanBppjb::select([
      'id',
      'nama_satuan'
    ])->where('active', 1)->get();
    return response()->json($data);
  }

}
