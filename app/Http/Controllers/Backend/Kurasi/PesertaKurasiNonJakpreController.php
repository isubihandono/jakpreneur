<?php

namespace App\Http\Controllers\Backend\Kurasi;

use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\KurasiPremierClass;
use App\Http\Resources\KurasiPremierClassResource;
use App\Models\PenilaianKurasi;
use App\Models\PesertaKurasiDetailNonJp;
use App\Models\PesertaKurasiNonJp;
use App\Models\ProfilPeserta;
use App\Utils\RequestSearchQuery;
use Illuminate\Http\Request;

class PesertaKurasiNonJakpreController extends BackendController{
  
  public function search(Request $request){
    $query = PesertaKurasiNonJp::select([
      'id',
      'nik',
      'nama',
      'nama_lengkap_perusahaan',
      'alamat_usaha',
      'status',
    ]);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'peserta_kurasi_non_jp.nama',
    ]);

    $result = $requestSearchQuery->result([]);
    return KurasiPremierClassResource::collection($result);
  }

  public function gradePesertaKurasi($pesertaKurasi, Request $request)
  {
    
    $peserta = PesertaKurasiNonJp::select([
      'nik',
      'nama',
      'ponsel',
      'nama_produk'
    ])->where('id', $pesertaKurasi)->first();
    $wawancara = $request->nilai_wawancara ? $request->nilai_wawancara * 0.65 : 0; //65%
    $findCountable = PenilaianKurasi::where('countable', 1)
    ->when(!$request->is_food, function ($when) {
      $when->whereNull('kategori');
    })->pluck('field');

    $average = $findCountable->map(function($item) use ($request){
      return $request[$item];
    })->avg();

    $non_wawancara = $average * 0.35; //35%
    $nilai_keseluruhan = $wawancara + $non_wawancara;
    $nilai_akhir = $this->getGrade($nilai_keseluruhan);

    return response()->json([
      'nilai' => $nilai_akhir,
      'nama_peserta' => $peserta->nama,
      'produk' => $peserta->nama_produk,
    ], 200);
  }

  public function prosesPesertaKurasiPremierClass($pesertaKurasi, Request $request){
    $id = optional(auth()->user()->profil)->id;

    $wawancara = $request->nilai_wawancara ? $request->nilai_wawancara * 0.65 : 0; //65%
    $findCountable = PenilaianKurasi::where('countable', 1)
    ->when(!$request->is_food, function ($when) {
      $when->whereNull('kategori');
    })->pluck('field');

    $average = $findCountable->map(function($item) use ($request){
      return $request[$item];
    })->avg();

    $non_wawancara = $average * 0.35; //35%
    $nilai_keseluruhan = $wawancara + $non_wawancara;
    $nilai_akhir = $this->getGrade($nilai_keseluruhan);

    $request->merge([
      'legalitas_usaha' => implode(';', $request->legalitas_usaha),
      'branding_storage_pemasaran' => implode(';', $request->branding_storage_pemasaran),
      'tgl_kurasi' => now(),
      'dikurasi_oleh' => $id,
    ]);

    $createKurasi = new PesertaKurasiDetailNonJp;
    $createKurasi->peserta_kurasi_id = $pesertaKurasi;
    $createKurasi->kualitas_produk = $request->kualitas_produk;
    $createKurasi->catatan_kualitas_produk = $request->catatan_kualitas_produk;
    $createKurasi->penampilan_produk = $request->penampilan_produk;
    $createKurasi->catatan_penampilan_produk = $request->catatan_penampilan_produk;
    $createKurasi->packaging = $request->packaging;
    $createKurasi->catatan_packaging = $request->catatan_packaging;
    $createKurasi->bahan_baku = $request->bahan_baku;
    $createKurasi->ramah_lingkungan = $request->ramah_lingkungan;
    $createKurasi->konsep_produk = $request->konsep_produk;
    $createKurasi->kontinuitas_produksi = $request->kontinuitas_produksi;
    $createKurasi->legalitas_usaha = $request->legalitas_usaha;
    $createKurasi->branding_storage_pemasaran = $request->branding_storage_pemasaran;
    $createKurasi->aktivitas_medsos = $request->aktivitas_medsos;
    $createKurasi->pernah_jumat_beli_lokal = $request->pernah_jumat_beli_lokal;
    $createKurasi->catatan_khusus = $request->catatan_khusus;
    $createKurasi->dikurasi_oleh = $request->dikurasi_oleh;
    $createKurasi->tgl_kurasi = $request->tgl_kurasi;
    $createKurasi->nilai_wawancara = $wawancara;
    $createKurasi->nilai_keseluruhan = $nilai_keseluruhan;
    $createKurasi->nilai_akhir = $nilai_akhir;
    $createKurasi->save();

    $updateStatus = PesertaKurasiNonJp::where('id', $pesertaKurasi)->first();
    $updateStatus->status = 1;
    $updateStatus->update();
    
    return $this->redirectResponse($request, 'Peserta telah dikurasi.', 'success');


  }

  public function getGrade($nilai)
  {
    if($nilai > 90 && $nilai <= 100) {
      return 'A';
    } else if($nilai > 80 && $nilai <= 90) {
      return 'B';
    } else if($nilai > 70 && $nilai <= 80) {
      return 'C';
    } else {
      return 'D';
    }
  }
}
