<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Hashids\Hashids;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaRegistrasi;
use App\Models\RekrutmenPendaftar;
use Laravel\Socialite\AbstractUser;
use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use Arcanedev\NoCaptcha\Rules\CaptchaRule;
use App\Repositories\Contracts\AccountRepository;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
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

    protected $supportedProviders = [
        'bitbucket',
        'facebook',
        'google',
        'github',
        'linkedin',
        'twitter',
    ];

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

    public function checkEmailExist(Request $request)
    {
      $email = $request->email;
      $exist = User::actives()->where('email',$email)->count() > 0;
      return response()->json(['valid'=>$exist, 'data'=>['message'=>$exist ? '' : 'Maaf email tersebut tidak terdaftar di sistem kami atau belum diaktifkan.']]);
    }

    public function checkUsernameExist(Request $request)
    {
      $username = $request->username;
      $exist = User::actives()->where('username',$username)->count() > 0;
      return response()->json(['valid'=>$exist, 'data'=>['message'=> $exist ? 'Username tersebut telah terdaftar di sistem informasi PKT' : 'Maaf username tersebut tidak terdaftar di sistem informasi PKT atau belum diaktifkan.']]);
    }

    public function checkNikKKExist(Request $request)
    {
      $nik = $request->nik;
      $kk = $request->kk;
      $hashids = new Hashids(csrf_token());
      $decode = $hashids->decodeHex($request->token_);
      $token = collect(json_decode(pack("H*", $decode)));
      if ($token->isEmpty()) return abort(403, 'Token tidak cocok!');
      $nik_ = $token['nik'];
      $kk_ = $token['kk'];
      if($nik == $nik_ && $kk == $kk_ ) {
        $existPeserta = ProfilPeserta::where('profil_peserta.nik', $nik)->where('profil_peserta.kk', $kk)
        ->count() > 0;

        if(!$existPeserta) {
          return response()->json(['valid' => false, 'data' => ['message' => 'Maaf NIK dan KK tidak cocok']]);
        } else {
          $exist = User::actives()->where('username', $nik)->count() > 0;
          return response()->json(['valid'=>$exist, 'data'=>['message'=> $exist ? 'NIK '.$nik.' ditemukan' : 'NIK tidak ditemukan']]);
        }
      } else {
        return abort(403, 'Token tidak cocok!');
      }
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

    protected function checkRecruitmentStatus(Request $request)
    {
      $tahun = \Carbon\Carbon::now()->format('Y');
      $username = $request->username;
      $exist = RekrutmenPendaftar::where('nik', $username)
      ->whereYear('created_at', $tahun)
      ->count() > 0;

      return $exist ? true : false;
    }

    protected function checkJenisUser(Request $request)
    {
      $username = $request->username;
      $user = User::where('username', $username)
      ->first();

      if(!$user) {
        return false;
      }
      else {
        if($user->profil_type == null || !$user->profil instanceof ProfilPeserta) {
          return false;
        }
        else {
          $profil = ProfilPeserta::where('id', $user->profil->id)->where('ktp_jakarta', 1)->first();
          return $profil ? true : false;
        }
      }
      return false;
    }

    /**
     * Overide Login to enable login from ajax call
     *
     * @param Request $request
     * @return void
     */

    public function reloadCaptcha()
    {
      return response()->json(['captcha'=> captcha_img('math')]);
    }
    public function login(Request $request)
    {
        $this->validateLogin($request);

        if($request->has('recruitment') && $request->recruitment) {
          $cek = $this->checkJenisUser($request);

          if(!$cek) return response()->json(['status' => 'error', 'message' => 'User tidak ditemukan!']);
        }

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Response when user was authenticated
     *
     * @param Request $request
     * @param User $user
     * @return void
     */
    protected function authenticated(Request $request, $user)
    {
      if ($request->ajax())
      {
        return response()->json(['status'=>'success','data'=>$user]);
      }
    }

    /**
     * Show the application's login form.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm(Request $request)
    {
        return view('auth.login')
            ->withIsLocked($this->hasTooManyLoginAttempts($request))
            ->withSocialiteLinks(self::getSocialLinks());
    }

    /**
     * Show the application's login form.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function showAdminLoginForm(Request $request)
    {
        return view('auth.admin.login')
            ->withIsLocked($this->hasTooManyLoginAttempts($request));
    }

    /**
     * Generates social login links based on what is enabled.
     *
     * @return string
     */
    private static function getSocialLinks()
    {
        $socialiteLinks = [];
        $socialiteHtml = '';

        foreach (config('services') as $name => $service) {
            if (isset($service['client_id'])) {
                $route = route('social.login', $name);
                $icon = ucfirst($name);

                $socialiteLinks[] = "<a href=\"{$route}\" class=\"btn btn-default btn-{$name}\"><font-awesome-icon :icon=\"['fab', '{$name}']\"></font-awesome-icon> {$icon}</a>";
            }
        }

        foreach ($socialiteLinks as $socialiteLink) {
            $socialiteHtml .= ('' !== $socialiteHtml ? '&nbsp;' : '')
                .$socialiteLink;
        }

        return $socialiteHtml;
    }

    /**
     * Get the throttle key for the given request.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return string
     */
    protected function throttleKey(Request $request)
    {
        return Str::lower($request->ip());
    }

    // public function username()
    // {
    //     return 'username';
    // }

    /**
     * Validate the user login request.
     *
     * @param \Illuminate\Http\Request $request
     */
    protected function validateLogin(Request $request)
    {

      if($request->captcha == null || $request->captcha == '' ){
        $rules = [
          $this->username() => 'required|string',
          'password'        => 'required|string',
      ];
      }else{
        $rules = [
          $this->username() => 'required|string',
          'password'        => 'required|string',
          'captcha' => 'required|captcha',
      ];
      }
      // if ($this->hasTooManyLoginAttempts($request)) {
        
      // }     

        $this->validate($request, $rules);

        if ($this->hasTooManyLoginAttempts($request)) {
            $this->clearLoginAttempts($request);
        }
    }

    private function flushSession(Request $request, $redirectTo = 'home')
    {
        if ($admin_id = session()->get('admin_user_id')) {
            // Impersonate mode, back to original User
            session()->forget('admin_user_id');
            session()->forget('admin_user_name');
            session()->forget('temp_user_id');

            auth()->loginUsingId((int) $admin_id);

            return redirect()->route('admin.home');
        }

        // Normal logout
        $this->guard()->logout();

        $request->session()->invalidate();

        return redirect()->route($redirectTo);
    }

    /**
     * Log the user out of the application.
     *
     * @param Request $request
     *
     * @throws \RuntimeException
     *
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        \Cookie::queue(\Cookie::forget('RedirectTo'));
        \Cookie::queue(\Cookie::forget('LoginView'));
        return $this->flushSession($request);
    }

    /**
     * Log the user out of the application.
     *
     * @param Request $request
     *
     * @throws \RuntimeException
     *
     * @return \Illuminate\Http\Response
     */
    public function adminLogout(Request $request)
    {
      \Cookie::queue(\Cookie::forget('RedirectTo'));
      \Cookie::queue(\Cookie::forget('LoginView'));
      return $this->flushSession($request, 'home');
    }

    protected function redirectTo()
    {
        return home_route();
    }

    /**
     * @param                          $provider
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function redirectToProvider($provider, Request $request)
    {
        if (! \in_array($provider, $this->supportedProviders, true)) {
            return redirect()->route('home')->withFlashError(__('auth.socialite.unacceptable', ['provider' => $provider]));
        }

        return Socialite::driver($provider)->redirect();
    }

    /**
     * @param                          $provider
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function handleProviderCallback($provider, Request $request)
    {
        /** @var AbstractUser $user */
        $data = Socialite::driver($provider)->user();

        try {
            /** @var User $user */
            $user = $this->account->findOrCreateSocial($provider, $data);
        } catch (GeneralException $e) {
            return redirect()->route('login')->withFlashError($e->getMessage());
        }

        if (! $user->active) {
            return redirect()->route('login')->withFlashError(__('labels.auth.disabled'));
        }

        auth()->login($user, true);

        return redirect()->intended(home_route());
    }
}
