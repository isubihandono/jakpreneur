<?php

namespace App\Http\Controllers\Backend\Peserta;

use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\GeneralReferensi;
use App\Models\PesertaKlasifikasi;
use App\Http\Controllers\Controller;
use App\Http\Resources\KlasifikasiResource;

class PesertaKlasifikasiController extends Controller
{
  public function all(Request $request)
  {
    $klasifikasi = GeneralReferensi::where('jenis_referensi', 99)->actives()->where('code', '!=', 4)->get();
    $result = KlasifikasiResource::collection($klasifikasi);
    return $result;
  }

  public function clasification($slug, Request $request)
  {
    $peserta = ProfilPeserta::findBySlugOrFail($slug);
    $pesertaKlasifikasi = PesertaKlasifikasi::where('peserta_id', $peserta->id)
    ->first();

    return response()->json($pesertaKlasifikasi ? $pesertaKlasifikasi : NULL);
  }
}
