<?php

namespace App\Http\Controllers\Frontend;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Laravel\Socialite\AbstractUser;
use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use Arcanedev\NoCaptcha\Rules\CaptchaRule;
use App\Repositories\Contracts\AccountRepository;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController2 extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    protected $maxAttempts = 5;

    protected $decayMinutes = 10;

    /**
     * @var \App\Repositories\Contracts\AccountRepository
     */
    protected $account;

    /**
     * RegisterController constructor.
     *
     * @param AccountRepository $account
     */
    public function __construct(AccountRepository $account)
    {
        $this->middleware('guest')->except('logout', 'adminLogout');

        $this->account = $account;
    }

    /**
     * set username column
     *
     * @return column for login check
     */
    public function username()
    {
        return 'username';
    }

    /**
     * Get the needed authorization credentials from the request.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    protected function credentials(Request $request)
    {
        return $request->only($this->username(), 'password') + ['active' => 1];
    }

    public function loginAPi(Request $request)
    {
      if ($this->attemptLogin($request)) {
        $vuser = \DB::table('v_eorder_user')
        ->select('username','name','profil')
        ->where('username', $request->input('username'))->get()->toArray();
        if(count($vuser) > 0){
          // $user = User::where('username', $request->input('username'))->first();
          return json_encode($vuser);
        } else {
          return array('result' => false);
        }
        // return $this->sendLoginResponse($request);
      }
      else {
        return array('result' => false);
      }
    }

    public function loginNotif(Request $request)
    {
      if ($this->notifLogin($request)) {
        // dd($request->all());
        $getUser = \DB::table('users')->select([
          'username', 'name'
        ])
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'users.profil_id')
        ->where('users.username', $request->input('username'))->get()->toArray();

        if (count($getUser) > 0) {
          // $user = User::where('usernameget$->toArray()request->input('username'))->first();
          // return json_encode($getUser);
          return response([
            'result' => true,
            'data' => $getUser
          ]);
        } else {
          return array('result' => false);
        }
          // return $this->sendLoginResponse($request);
        } else {
          return array('result' => false);
        }
    }

    protected function notifLogin(Request $request)
    {
      return $this->guard()->attempt(
        $this->credentialsHash($request),
        $request->filled('remember')
      );
    }

    protected function credentialsHash(Request $request)
    {
      $password = $request['password'];
      $decode = base64_decode($password);

      return [
        'username' => $request->username,
        'password' => $decode
      ];
    }


    //new
    public function loginAPiPendamping(Request $request)
    {
      if ($this->attemptLogin($request)) {
        $getUserPendamping = \DB::table('users')
        ->select('username','name')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'users.profil_id')
        ->where('users.username', $request->input('username'))->get()->toArray();

        if(count($getUserPendamping) > 0){

          return json_encode($getUserPendamping);
        } else {
          return array('result' => false);
        }
      }
      else {
        return array('result' => false);
      }
    }

}
