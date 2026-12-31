<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Models\RefPertanyaanUmkmHijau;
use App\Models\RefBank;
use App\Models\UmkmHijau;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Symfony\Component\Console\Question\Question;

class UmkmHijauController extends Controller
{

  public function getUmkmExist(){
    $umkm = UmkmHijau::where('user_id', auth()->user()->id)
    ->get();

    // $umkm = UmkmHijau::join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'umkm_hijau.user_id')
    // ->where('users_reaktivasi.user_id', auth()->user()->id)
    // ->where('users_reaktivasi.aktivasi_whatsapp', 1)
    // ->where('users_reaktivasi.form_reaktivasi', 0)
    // ->get();

    if (count($umkm) > 0) {
      return response()->json([
        'valid' => true
      ], 200);
    } else {
      return response()->json([
        'valid' => false
      ], 200);
    }

  }

  public function getPertanyaan(){
    $pertanyaan = RefPertanyaanUmkmHijau::where('visible', 1)
    ->orderBy('urutan', 'asc')
    ->get();

    $result = $pertanyaan->map(function($row){
      return [
        'id' => $row->id,
        'urutan' => $row->urutan,
        'pertanyaan' =>  $row->pertanyaan,
        'jenis_jawaban' => $row->jenis_jawaban,
        'opsiJawaban' => explode(",",$row->pilihan),
        'options' => json_decode($row->options)
      ];
    });

    return $result;
  }

  public function getBank(){
    $list_bank = RefBank::orderBy('ref_bank.nama_komersil', 'ASC')->get();
    $result = $list_bank->map(function($row){
      return [
        'id' => $row->id,
        'nama_bank' => $row->nama_bank,
        'nama_komersil' => $row->nama_komersil
      ];
    });

    return $result;
  }

  public function store(Request $request){

    foreach ($request['question'] as $key => $value) {
      if ($request->ans[$key] == 'YA') {
        $result = 1;
      }elseif($request->ans[$key] == 'TIDAK') {
        $result = 0;
      }else{
        if ($request['ans'][7] == 'YA atas nama pribadi') {
          $result = 1;
          $jawaban_desc = $request['ans'][7];
        }else{
          $result = 0;
          $jawaban_desc = $request['ans'][7];
        }

        if (!empty($request['ans'][8])) {
          $result = 1;
          $soal8 = $request['ans'][8];
          $jawaban_desc = collect($soal8)->pluck('nama_komersil');
        }else{
          $result = 0;
          $jawaban_desc = null;
        }

        if ($request['ans'][10] == 'Pernah Mengajukan Namun Ditolak') {
          $result = 1;
          $jawaban_desc = $request['ans'][10];
        } else {
          $result = 0;
          $jawaban_desc = $request['ans'][10];
        }

        if (!empty($request['ans'][11])) {
          $result = 1;
          $jawaban_desc = $request['ans'][11];
        }

        if ($request['ans'][12]) {
          $result = 1;
          $soal12 = $request['ans'][12];
          $jawaban_desc = collect($soal12)->pluck('nama_komersil');
        }else{
          $result = 0;
          $jawaban_desc = null;
        }

      }

      $umkm = new UmkmHijau;
      $umkm->pertanyaan_id = $request->question[$key];
      $umkm->jawaban = $result;
      $umkm->jawaban_desc = !empty($jawaban_desc) ? $jawaban_desc : null;
      $umkm->user_id = $request->user_id;
      $umkm->nik = $request->nik;
      $umkm->save();
    }

    return response()->json([
      'status' => 'success',
      'message' => 'Terima Kasih, Data Berhasil Dikirim'
    ], 200);

  }


  public function searchBank(Request $request)
  {
    $cari = \DB::table('ref_bank');
    // if ($request->search) {
      //   $cari = $cari->where('nama_penyelenggara', $request->search);
      // }

      if ($request->search) {
        $request->search = explode(' ', $request->search);
        $cari = $cari->whereIn('id', $request->search);
      }
      return [
        'items' => $cari->get(),
      ];
    }

  }
