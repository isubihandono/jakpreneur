<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use Illuminate\Support\Facades\Hash;

class AuthController extends BaseApiController
{
  use AuthenticatesUsers;

  protected $maxAttempts = 5;
  protected $decayMinutes = 10;

  public function username()
  {
    return 'username';
  }

  protected function checkJenisUser(Request $request)
  {
    $username = $request->username;
    $user = User::where('username', $username)
      ->first();

    if (!$user) {
      return false;
    } else {
      if ($user->profil_type == null || !$user->profil instanceof ProfilPeserta) {
        return false;
      } else {
        $profil = ProfilPeserta::where('id', $user->profil->id)->where('ktp_jakarta', 1)->first();
        return $profil ? true : false;
      }
    }
    return false;
  }

  public function login(Request $request)
  {

    $this->validateLogin($request);

    $cek = $this->checkJenisUser($request);

    if (!$cek) return response()->json(['status' => 'error', 'message' => 'User tidak ditemukan!']);

    // If the class is using the ThrottlesLogins trait, we can automatically throttle
    // the login attempts for this application. We'll key this by the username and
    // the IP address of the client making these requests into this application.
    if ($this->hasTooManyLoginAttempts($request)) {
      $this->fireLockoutEvent($request);

      return $this->sendLockoutResponse($request);
    }

    if ($this->attemptLogin($request)) {
      $token = auth()->user()->createToken('PKT Client')->accessToken;
      return response()->json([
        'valid' => true, 'data' => auth()->user(), 'token' => $token
      ]);
    }

    // If the login attempt was unsuccessful we will increment the number of attempts
    // to login and redirect the user back to the login form. Of course, when this
    // user surpasses their maximum number of attempts they will get locked out.
    $this->incrementLoginAttempts($request);

    return $this->sendFailedLoginResponse($request);

  }

  protected function validateLogin(Request $request)
  {
    $rules = [
      'username' => 'required|string',
      'password' => 'required|string',
    ];

    // if ($this->hasTooManyLoginAttempts($request)) {
    //     $rules['g-recaptcha-response'] = ['required', new CaptchaRule()];
    // }

    $this->validate($request, $rules);

    if ($this->hasTooManyLoginAttempts($request)) {
      $this->clearLoginAttempts($request);
    }
  }
}
