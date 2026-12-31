<?php

namespace App\Http\Controllers\Backend\Peserta;

use Gate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ProfilPeserta;
use App\Models\UserReaktivasi as UR;
use App\Models\User;
use App\Models\UserReaktivasi;
use App\Models\UsersJenisUsaha;
use App\Services\WhatsappApi;
use App\Models\V2\UserRencanaUsaha;
use App\Repositories\Contracts\ProfilPesertaRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReaktivasiController extends Controller
{
  public function checkReaktivasi(Request $request)
  {
    //Check User by Username
    $user = User::whereUsername($request->username)->first();
   // dd('CHECKREAKTIVASI');
   // dd($user);
    if (!empty($user) && $user->profil_type == "App\Models\ProfilPeserta") {
      //Check Apakah ada reaktivasi
      $CheckReaktivasi = UR::whereUserId($user->id)->first();
      //Jika Gada
      if ($CheckReaktivasi == null) {
        //Generate UR dengan nik dan nomor whatsapp serta email
        //Insert Reaktivasi
        $reaktivasi = UR::create([
          'user_id'           => $user->id,
          'nik'               => $user->username,
          'nomor_whatsapp'    => $request->ponsel,
          'aktivasi_whatsapp' => false,
          'email'             => $user->email,
          'aktivasi_email'    => false,
          'form_reaktivasi'   => true,
        ]);

        return response()->json(["reaktivasi" => false]);
      } else {
        if ($CheckReaktivasi->aktivasi_whatsapp == 1) {
          return response()->json([
            "reaktivasi" => true,
            "data" => $CheckReaktivasi
          ]);
        } else {
          return response()->json(["reaktivasi" => false]);
        }
      }
    } else {
      return response()->json(["reaktivasi" => true]);
    }
  }


  public function updateReaktivasi(Request $request)
  {
    $reaktivasi = UR::where('NIK', $request->username)->first();
    $reaktivasi->nomor_whatsapp = $request->ponsel;
    //manual otp
    $reaktivasi->aktivasi_whatsapp = 1;
    //
    $reaktivasi->update();

    return response()->json(["valid" => true]);
  }


  public function updateFormReaktivasi($user_id)
  {
    //fitur push notif to pendamping
    $reaktivasi = UR::where('user_id', $user_id)->first();

    $detailUser = ProfilPeserta::with('kelompokSasarans.pendamping')->where('nik', $reaktivasi->nik)->first();

    $reaktivasi->form_reaktivasi = 0;
    $reaktivasi->update();

    $pendamping = $detailUser->kelompokSasarans[0]->pendamping;

    if(!empty($pendamping)){
      $ponselPendamping = $pendamping->ponsel;
      if(env('ENABLE_WHATSAPP_SERVICE', true)) {
        $whatsAppService = new WhatsappApi();
        $post = [
          'phone'   => $ponselPendamping,
          'message' => '*Peserta JAKPRENEUR* bernama *'.$detailUser->nama.'* dengan NIK : '.$detailUser->nik.' sudah melakukan reaktivasi.',
          'spintax' => true
        ];
        $whatsAppService->sendMessage($post);
      }
    }

    return response()->json(["valid" => true]);
  }


  public function checkDataReaktivasi($username, $ponsel)
  {
    $userReaktivasi = UserReaktivasi::where(['nomor_whatsapp' => $ponsel, 'aktivasi_whatsapp' => 1])->first();

    if ($userReaktivasi) {
      return response()->json(["valid" => false]);
    } else {
      return response()->json(["valid" => true]);
    }
  }


  // public function checkFormReaktivasi($user_id)
  // {
  //   $user = User::select([
  //     'profil_peserta.nik',
  //     'peserta_kelompok_sasaran.pendamping_id',
  //     'users.id',
  //     'profil_peserta.is_have_usaha'
  //     ])
  //     ->join('profil_peserta', 'profil_peserta.nik', '=', 'users.username')
  //     ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
  //     ->where('users.id', $user_id)
  //     ->first();

  //     if ($user->is_have_usaha == 0) {
  //       return response()->json([
  //         "data" => $user,
  //         "valid" => true
  //       ]);
  //     } else {
  //       return response()->json([
  //         "data" => $user,
  //         "valid" => false
  //       ]);
  //     }

  //   }

  //   public function checkPendampingExist($nik){
  //     $peserta = ProfilPeserta::where('nik', $nik)
  //     ->where('pendamping_id', '!=', null)
  //     ->first();

  //     if (!empty($peserta)) {
  //       return response()->json([
  //         "data" => $peserta,
  //         "valid" => true
  //       ]);
  //     } else {
  //       return response()->json([
  //         "data" => $peserta,
  //         "valid" => false
  //       ]);
  //     }
  //   }

  public function updateDataReaktivasi($username, $ponsel, $nopassword = null)
  {
    $user = User::whereUsername($username)->first();
    $user->ponsel = $ponsel;
    if (empty($nopassword)) {
      $user->password = bcrypt('1234567890'); //reset password default
    }
    $user->update();

    // update juga profil peserta
    $profilPeserta = ProfilPeserta::where('nik', $username)->first();
    $profilPeserta->ponsel = $ponsel;
    $profilPeserta->save();

    //Send
    if ($nopassword) {
      if(env('ENABLE_WHATSAPP_SERVICE', true)) {
        $whatsAppService = new WhatsappApi();
        $post = [
          'phone'   => $ponsel,
          'message' => '*JAKPRENEUR* Password Baru Anda adalah *1234567890*.',
          'spintax' => true
        ];
        $whatsAppService->sendMessage($post);
      }
    }

    return response()->json(["valid" => true, "nopassword" => $nopassword]);
  }

  public function rencanaUsaha(Request $request)
  {
    try {
      $rencanaUsaha = Carbon::parse($request->rencana_usaha)->format('Y-m-d');
      \DB::beginTransaction();
      UserRencanaUsaha::create([
        'user_id' => $request->user_id,
        'jenis_usaha_kbli_id' => $request->jenis_usaha['id'],
        'rencana_usaha' => $rencanaUsaha,
        'pernyataan' => $request->pernyataan,
        'active' => 1
      ]);
      $reaktivasi = UR::where('user_id', $request->user_id)->first();
      $reaktivasi->form_reaktivasi = 0;
      $reaktivasi->update();
      \DB::commit();
      return response()->json(['success' => true]);
    } catch (\Exception $e) {
      \DB::rollback();
      return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
    }
  }

  public function getDataUserRekativasi(Request $request)
  {
    try {
      $user = UR::where(['nik' => $request->nik, 'aktivasi_whatsapp' => 1])->first();
      if(!$user) {
        return response()->json([
          'status' => false,
          'message' => 'Data was not found',
          'data' => null
        ], 404);
      }
      return response()->json([
        'status' => true,
        'message' => 'Data was found',
        'data' => $user
      ]);
    } catch (\Throwable $th) {
      return response()->json([
        'status' => false,
        'message' => $th->getMessage(),
        'data' => null
      ], 500);
    }
  }

  public function getDataUserJenisUsaha(Request $request)
  {
    try {
      $userJenisUsaha = UsersJenisUsaha::whereUserId($request->user_id)->first();
      if(!$userJenisUsaha){
        return response()->json([
          'status' => false,
          'message' => 'data not found'
          ,'data' => null
        ], 404);
      }
      return response()->json([
        'status' => true,
        'data' => json_decode($userJenisUsaha->jenis_usaha)[0],
        'message' => 'Data found'
      ]);
    } catch (\Throwable $th) {
      return response()->json([
        'status' => false,
        'message' => $th->getMessage()
        ,'data' => null
      ], 500);
    }
  }

  public function checkPhoneNotExist(Request $request)
  {
    $ponsel = $request->ponsel;
    $exist = UserReaktivasi::where('nomor_whatsapp', $ponsel)->first();
    if ($exist) {
      return response()->json(['valid' => false, 'data' => ['message' => 'Maaf ponsel tersebut sudah terdaftar sebelumnya.']]);
    }
    return response()->json(['valid' => true, 'data' => ['message' => 'Belum ada yang mendaftarkan ponsel tersebut.']]);
  }

  public function updateUmkmHijau(Request $request)
  {
    // dd($request);
  }

}
