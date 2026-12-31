<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Hashids\Hashids;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ProfilPeserta;
use App\Services\WhatsappApi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Password;
use Illuminate\Foundation\Auth\ResetsPasswords;

class ResetPasswordController extends Controller
{
  /*
  |--------------------------------------------------------------------------
  | Password Reset Controller
  |--------------------------------------------------------------------------
  |
  | This controller is responsible for handling password reset requests
  | and uses a simple trait to include this behavior. You're free to
  | explore this trait and override any methods you wish to tweak.
  |
   */

  use ResetsPasswords;

  /**
   * Create a new controller instance.
   */
  public function __construct()
  {
    $this->middleware('guest');

    $this->redirectTo = home_route();
  }

  public function reset(Request $request)
  {
      $request->validate($this->rules(), $this->validationErrorMessages());

      // Here we will attempt to reset the user's password. If it is successful we
      // will update the password on an actual user model and persist it to the
      // database. Otherwise we will parse the error and return the response.
      $response = $this->broker()->reset(
          $this->credentials($request), function ($user, $password) {
              $this->resetPassword($user, $password);
          }
      );

      // If the password was successfully reset, we will redirect the user back to
      // the application's home authenticated view. If there is an error we can
      // redirect them back to where they came from with their error message.
      return $response == Password::PASSWORD_RESET
                  ? $this->sendResetResponse($request, $response)
                  : $this->sendResetFailedResponse($request, $response);
  }

  /**
   * Get the response for a successful password reset.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  string  $response
   * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
   */
  protected function sendResetResponse(Request $request, $response)
  {
    return ['status' => 'success', 'message' => 'Password anda telah berhasil diganti. Tunggu, anda akan diarahkan ke halaman backend.'];
  }

  /**
   * Get the response for a failed password reset.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  string  $response
   * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
   */
  protected function sendResetFailedResponse(Request $request, $response)
  {
    return ['status' => 'failed', 'message' => 'Reset password tidak bisa dilakukan karena username dan reset token tidak sesuai! Coba periksa username yang anda input sudah benar.'];
  }

  protected function rules()
  {
      return [
          'token' => 'required',
          'username' => 'required',
          'password' => 'required|confirmed|min:6',
      ];
  }

  /**
   * Get the password reset credentials from the request.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  protected function credentials(Request $request)
  {
      return $request->only(
          'username', 'password', 'password_confirmation', 'token'
      );
  }

  public function resetRecruitmenPassword(Request $request)
  {
    $hashids = new Hashids(csrf_token());
    $decode = $hashids->decodeHex($request->token_);
    $token = collect(json_decode(pack("H*", $decode)));
    if ($token->isEmpty()) return abort(403, 'Token missmatch!');

    $user = new User();
    if ($token['nik']) {
      $user->where('username', $token['nik'])
      ->update(['password' => bcrypt($token['password'])]);

      return ['status' => 'success', 'message' => 'Password anda telah berhasil diubah.'];
    }
    else {
      return ['status' => 'failed', 'message' => 'Reset password tidak bisa dilakukan karena nik dan reset token tidak sesuai! Coba periksa username yang anda input sudah benar.'];
    }
  }

  public function validasiNikKk(Request $request)
  {
    $user = new ProfilPeserta();
    $user = $user->where('nik', $request->nik)
    ->first();

    if ($user) {
      if($request->nomor_kk != $user->kk) {
        return response()->json(['status' => 'failed', 'message' => 'Nomor KK anda tidak sesuai. Mohon periksa kembali.'], 500);
      }
      return response()->json(['status' => 'success', 'message' => 'Data ditemukan.'], 200);
    }
    else {
      return response()->json(['status' => 'failed', 'message' => 'Data anda tidak ditemukan. Silahkan periksa kembali nik dan no kk anda.'], 500);
    }
  }

  public function newResetPassword(Request $request){
    $nik = $request->nik;
    $no_kk = $request->no_kk;
    $phone = $request->phone;
    try{
      $updated = User::whereUsername($nik)->update(['password' => bcrypt($request->password), 'ponsel' => $phone, 'updated_at' => date('Y-m-d H:i:s')]);
      //update profile peserta
      $updatedPeserta = ProfilPeserta::whereNik($nik)->update(['ponsel' => $phone, 'updated_at' => date('Y-m-d H:i:s')]);
      if($updated){
        return response()->json(['status' => 'success', 'message' => 'Password anda berhasil diubah.'], 200);
      }
    }catch(\Exception $e){
      return response()->json(['status' => 'failed', 'message' => 'Gagal mengubah password.'], 500);
    }

  }
  public function autoResetPassword(Request $request){
    $nik = $request->nik;
    $phone = $request->phone;
    try{
      $updated = User::whereUsername($nik);
      $updatedPeserta = ProfilPeserta::whereNik($nik);
      $row = $updatedPeserta;
      $peserta = $row->first();
      $phone = substr($phone, -3);
      $tanggalLahir = \Carbon\Carbon::parse($peserta->tgl_lahir)->format('Ymd');
      $defaultPassword = $tanggalLahir.''.$phone;

      $updated->update(['password' => bcrypt($defaultPassword), 'ponsel' => $request->phone, 'updated_at' => date('Y-m-d H:i:s')]);
      //update profile peserta
      $updatedPeserta->update(['ponsel' => $request->phone, 'updated_at' => date('Y-m-d H:i:s')]);
      $result = [
        'token' => $phone,
        'birth' => $tanggalLahir
      ];
      //push notifikasi WA default password
      if(env('ENABLE_WHATSAPP_SERVICE', true)) {
        $whatsAppService = new WhatsappApi();
        $post = [
          'phone'   => $request->phone,
          'message' => '*JAKPRENEUR* Password Baru Anda adalah *'.$defaultPassword.'*.',
          'spintax' => true
        ];
        $whatsAppService->sendMessage($post);
      }

      if($updated){
        return response()->json(['status' => 'success', 'message' => 'Password anda berhasil diubah.', 'data' => $result], 200);
      }
    }catch(\Exception $e){
      return response()->json(['status' => 'failed', 'message' => 'Gagal mengubah password.', 'data' => []], 500);
    }

  }
}
