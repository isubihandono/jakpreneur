<?php

namespace App\Http\Controllers\Backend\Peserta;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Log;
use App\Models\UsersOtpEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

class OTPmailController extends Controller
{
  public function OtpEmail(Request $request){
    // //Resend
    // $reSend = $request->resend;

    // //Create OTP
    // $Email = $request->email;
    // $OTP = random_int(100000, 999999);
    // $ExpiredAt = Carbon::now()->addMinutes(3)->toDateTimeString();
    // $reSend = UsersOtpEmail::where('email', $Email)->first();
    // if(!empty($reSend)){
    //   //Update if Resend
    //   $otpEmail                  = $reSend;
    //   $otpEmail->token           = $OTP;
    //   $otpEmail->expired_at      = $ExpiredAt;
    //   $otpEmail->update();
    // } else {
    //   //Insert
    //   $otpEmail                  = new UsersOtpEmail();
    //   $otpEmail->email           = $Email;
    //   $otpEmail->token           = $OTP;
    //   $otpEmail->expired_at      = $ExpiredAt;
    //   $otpEmail->expired_second  = 180;
    //   $otpEmail->save();
    // }

    // // send otp in the email
    // $mail_details = [
    //   'subject' => 'Testing Application OTP',
    //   'body' => 'Your OTP is : '. $otp
    // ];

    // \Mail::to($emailTest)->send(new OtpMail($mail_details));

    // return response([
    //   "status" => 200,
    //   "message" => "OTP sent successfully"
    // ]);

  }

  public function VerifiyOtpEmail(Request $request, $email, $token){
  //   $OTP = UsersOtpEmail::where('email', $email)->where('otp', $token)->first();
  //   $DatePost = Carbon::now()->timestamp;

  //   try {
  //     if($OTP){
  //       if($DatePost > Carbon::parse($OTP->expired_at)->timestamp){
  //         $OTP->delete();
  //         // Log::notice('OTP expired: ' . $ponsel);
  //         return response()->json([
  //           "valid" => 'expired',
  //           "message" => "OTP sudah melewati batas waktu. Silakan klik tombol resend OTP"
  //         ]);
  //       } else {
  //         $OTP->delete();
  //         Log::notice('OTP Berhasil: ' . $email);
  //         return response()->json([
  //           "valid" => 'success',
  //           "message" => "Berhasil"
  //         ]);
  //       }
  //     } else {
  //       Log::notice('OTP Tidak Valid: ' . $email);
  //       return response()->json([
  //         "valid" => 'invalid',
  //         "message" => "OTP tidak valid. Silakan cek kembali kode OTP"
  //       ]);
  //     }
  //   } catch (\Throwable $th) {
  //     $message = $th->getMessage() . ' / ' . $th->getLine();
  //     Log::error("Error Verify OTP:", ['email' => $email, 'message' => $message]);
  //   }
  }



}
