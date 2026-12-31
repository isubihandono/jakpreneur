<?php

namespace App\Http\Controllers\Backend\Peserta;

use Carbon\Carbon;
use App\Models\UsersOtp;
use Illuminate\Http\Request;
use App\Services\WhatsappApi;
use App\Models\UserReaktivasi;
use App\Models\ClickOTP;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
class OTPController extends Controller
{
  public function whatsappOTP(Request $request){
    //Resend
    $reSend = $request->resend;

    //Create OTP
    $Number = $request->ponsel;
    $OTP = random_int(100000, 999999);
    $ExpiredAt = Carbon::now()->addMinutes(5)->toDateTimeString();
    $reSend= UsersOtp::wherePonsel($Number)->first();
    if(!empty($reSend)){
      //Update if Resend
      $userotp = $reSend;
      $userotp                  = UsersOtp::wherePonsel($Number)->first();
      $userotp->token           = $OTP;
      $userotp->expired_at      = $ExpiredAt;
      $userotp->update();
    } else {
      //Insert
      $userotp                  = new UsersOtp();
      $userotp->ponsel          = $Number;
      $userotp->token           = $OTP;
      $userotp->expired_at      = $ExpiredAt;
      $userotp->expired_second  = env('OTP_WHATSAPP_EXPIRED', 300);
      $userotp->save();
    }

    // return response()->json(["valid" => true, "message"=> "Success Send OTP"]);

    //Send
    // untuk menghindari limit message, whatsapp service bisa di setting via env masing2
    // DEFAULT ENABLE
    if(env('ENABLE_WHATSAPP_SERVICE', true)) {
      $whatsAppService = new WhatsappApi();
      $post = [
        'phone'   => $request->ponsel,
        'message' => '*JAKPRENEUR* Kode OTP Anda adalah *'.$OTP.'*. Berlaku selama 5 Menit.',
        'spintax' => true
      ];
      $whatsAppService->sendMessage($post);

      if($whatsAppService){
        return response()->json(["valid" => true, "message"=> "Success Send OTP Whatsapp", "otp" => $OTP]);
      } else {
        return response()->json(["valid" => false, "message"=> "Error"]);
      }
    }
    else {
      return response()->json(["valid" => true, "message"=> "Success Send OTP Whatsapp"]);
    }
  }

  public function whatsappOTPVerify($ponsel, $token){
    $OTP = UsersOtp::wherePonsel($ponsel)->whereToken($token)->first();
    $DatePost = Carbon::now()->timestamp;

    try {
      if($OTP){
        if($DatePost > Carbon::parse($OTP->expired_at)->timestamp){
          $OTP->delete();
          Log::notice('OTP expired: ' . $ponsel);
          return response()->json(["valid" => 'expired', "message" => "OTP sudah melewati batas waktu. Silakan klik tombol resend OTP"]);
        } else {
          $OTP->delete();
          Log::notice('OTP Berhasil: ' . $ponsel);
          return response()->json(["valid" => 'success', "message" => "Berhasil"]);
        }
      } else {
        Log::notice('OTP Tidak Valid: ' . $ponsel);
        return response()->json(["valid" => 'invalid', "message" => "OTP tidak valid. Silakan cek kembali kode OTP"]);
      }
    } catch (\Throwable $th) {
      $message = $th->getMessage() . ' / ' . $th->getLine();
      Log::error("Error Verify OTP:", ['ponsel' => $ponsel, 'message' => $message]);
    }
  }

  public function whatsappOTPVerifyLogin($nik, $ponsel, $token){
    $OTP = UsersOtp::wherePonsel($ponsel)->whereToken($token)->first();
    $REAKTIVASI = UserReaktivasi::whereNomorWhatsapp($ponsel)->where('nik', $nik)->first();
    $DatePost = Carbon::now()->timestamp;

    if($OTP){
      if($DatePost > Carbon::parse($OTP->expired_at)->timestamp){
        $OTP->delete();
        return response()->json(["valid" => 'expired', "message" => "OTP sudah melewati batas waktu. Silakan klik tombol resend OTP"]);
      } else {
        $REAKTIVASI->update([
          'aktivasi_whatsapp' => true,
        ]);
        $OTP->delete();
        return response()->json(["valid" => 'success', "message" => "Berhasil", "data"=>$REAKTIVASI]);
      }
    } else {
      return response()->json(["valid" => 'invalid', "message" => "OTP tidak valid. Silakan cek kembali kode OTP"]);
    }
  }

  public function notifPemasaran(Request $request)
  {
    $user = $request->user;
    $status = $request->status;
    $ponsel = $request->ponsel;
    $profil_usaha = $request->toko;
    $jadwal = date("d-m-Y", strtotime($request->jadwal_pelaksanaan));
    $event = $request->nama_event;
    $penanggung_jawab = $request->penanggung_jawab;
    $phone_penanggung_jawab = $request->phone_penanggung_jawab;
    // dd($jadwal);

    if ($status == 1) {
      $whatsAppService = new WhatsappApi();
      $post = [
        'phone'   => $ponsel,
        // 'phone'   => '089512502018',
        'message' => 'Selamat! . *' . $user .'* - *' . $profil_usaha. '* anda *LOLOS* verifikasi bazar *'. $event. '* yang diselenggarakan pada tanggal *' .$jadwal. '* silahkan hubungi *' .$penanggung_jawab. '* - *' . $phone_penanggung_jawab. '* atau pendamping anda. <br><br> Check sekarang di https://jakpreneur.jakarta.go.id',
          'spintax' => true
        ];
        $whatsAppService->sendMessage($post);

        if ($whatsAppService) {
          return response()->json(["valid" => true, "message" => "Success Send verifikasi Whatsapp"]);
        } else {
          return response()->json(["valid" => false, "message" => "Error"]);
        }
      } else {
        return response()->json(["valid" => true, "message" => "Success Send verifikasi Whatsapp"]);
      }
    }


    public function clickWhatsappOTP(Request $request){
      $nik = $request->nik;
      $otpClick = new ClickOTP;
      $otpClick->nik = !empty($nik) ? $nik : '';
      $otpClick->ponsel = $request->ponsel;
      $otpClick->number = 1;
      $otpClick->type = $request->type;
      $otpClick->date_click = Carbon::now()->format('Y/m/d H:i:s');
      $otpClick->save();

      return response()->json([
        'type' => 'success',
        'message' => 'berhasil'
      ], 201);
    }

    public function tesWhatsapp($ponsel)
    {
      $whatsAppService = new WhatsappApi();
      $now = now();
      $post = [
        'phone'   => phone_format($ponsel),
        'message' => "Tes kirim whatsapp - {$now}",
        'spintax' => true
      ];
      $res = $whatsAppService->sendMessage($post);

      return response()->json($res);
    }

    public function manualOTPVerify(Request $request, $ponsel){
      $OTP = UsersOtp::wherePonsel($ponsel)->first();
      if ($OTP) {
        return response()->json([
          'data' => $OTP->token,
          'message' => 'token is ready',
          'type' => 'success'
        ], 200);
      }else{
        return response()->json([
          'type' => 'error',
          'messgae' => 'token invalid'
        ], 402);
      }
    }

  }
