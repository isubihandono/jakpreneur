<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Password;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
   */

  use SendsPasswordResetEmails;

  /**
   * Create a new controller instance.
   */
  public function __construct()
  {
    $this->middleware('guest');
  }

  protected function validateEmail(Request $request)
  {
      $request->validate(['email' => 'required']);
  }

  /**
   * Display the form to request a password reset link.
   *
   * @return \Illuminate\Http\Response
   */
  public function showAdminLinkRequestForm()
  {
    return view('auth.admin.email');
  }

  public function sendResetLinkEmail(Request $request)
  {
    // jika yg dikirim username maka gunakan sebagai isi email dari user tersebut
    if ($request->has('username')) {
      // $user = User::where('username', $request->username)->first();
      // $email = $user ? $user->email : null;
      // $request->merge(['email' => $email]);
      $request->merge(['email' => $request->username]);
    }

    $this->validateEmail($request);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
    $response = $this->broker()->sendResetLink(
      $request->only('username')
    );

    return $response == Password::RESET_LINK_SENT
      ? $this->sendResetLinkResponse($request, $response)
      : $this->sendResetLinkFailedResponse($request, $response);
  }

  /**
   * Get the response for a successful password reset link.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  string  $response
   * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
   */
  protected function sendResetLinkResponse(Request $request, $response)
  {
    return response()->json(['status' => 'password.sent', 'message' => 'Kami telah mengirimkan link untuk reset password ke alamat email anda. Cek email masuk di Inbox atau folder spam.']);
  }

  /**
   * Get the response for a failed password reset link.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  string  $response
   * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
   */
  protected function sendResetLinkFailedResponse(Request $request, $response)
  {
    return ['status' => 'password.sent_failed', 'message' => trans($response)];
  }
}
