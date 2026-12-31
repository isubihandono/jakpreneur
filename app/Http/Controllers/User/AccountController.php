<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAccountRequest;
use App\Models\ProfilKasatpel;
use App\Models\ProfilPeserta;
use App\Models\ProfilAdmin;
use App\Models\ProfilPendamping;
use App\Repositories\Contracts\AccountRepository;
use Mcamara\LaravelLocalization\LaravelLocalization;

class AccountController extends Controller
{
    /**
     * @var AccountRepository
     */
    protected $account;

    /**
     * @var \Mcamara\LaravelLocalization\LaravelLocalization
     */
    protected $localization;

    /**
     * RegisterController constructor.
     *
     * @param AccountRepository                                $account
     * @param \Mcamara\LaravelLocalization\LaravelLocalization $localization
     */
    public function __construct(AccountRepository $account, LaravelLocalization $localization)
    {
        $this->account = $account;
        $this->localization = $localization;
    }

    protected function redirectResponse(Request $request, $message, $type = 'success')
    {
        if ($request->wantsJson()) {
            return response()->json([
                'status'  => $type,
                'message' => $message,
            ]);
        }

        return redirect()->back()->with("flash_{$type}", $message);
    }

    /**
     * Show profile page.
     *
     * @param Request $request
     *
     * @throws \Mcamara\LaravelLocalization\Exceptions\SupportedLocalesNotDefined
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $locales = collect($this->localization->getSupportedLocales())->map(function ($item) {
            return $item['native'];
        });

        return view('user.account')->withLocales($locales)->withTimezones(\DateTimeZone::listIdentifiers());
    }

    /**
     * @param \App\Http\Requests\UpdateAccountRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateAccountRequest $request)
    {
        // $validate = validate_email($request->email);
        // $email = $validate['value'];
        // $request->merge(['email' => $email]);

        $saved = $this->account->update($request->input());

        if ($request->profil_type == 'App\Models\ProfilKasatpel') {
            $saved = ProfilKasatpel::where('nrk', $request->username)->update([
              "email" => $request->email,
              "ponsel" =>  $request->ponsel
            ]);
        } else if ($request->profil_type == 'App\Models\ProfilAdmin') {
            $saved = ProfilAdmin::where('nrk', $request->username)->update([
              "email" => $request->email,
              "ponsel" =>  $request->ponsel
            ]);
        } else if ($request->profil_type == 'App\Models\ProfilPeserta') {
            $saved = ProfilPeserta::where('nik', $request->username)->update([
              "email" => $request->email,
              "ponsel" =>  $request->ponsel
            ]);
        } else if ($request->profil_type == 'App\Models\ProfilPendamping') {
            $saved = ProfilPendamping::where('idphl', $request->username)->update([
              "email" => $request->email,
              "ponsel" =>  $request->ponsel
            ]);
        }
        // $saved = \

        if($saved) {
          cache()->tags($request->profil_type::CACHE_TAG)->flush();
        }

        return $saved ? $this->redirectResponse($request,'Update profil telah berhasil disimpan.','success')
        : $this->redirectResponse($request,'Update profil tidak bisa disimpan.','error');
    }

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function changePassword(Request $request)
    {
        $request->headers->set('referer', route('user.account').'#password');

        $this->validate($request, [
            'old_password' => 'required',
            'password' => 'required',
        ]);

        $this->account->changePassword(
            $request->get('old_password'),
            $request->get('password')
        );

        return $this->redirectResponse($request,'Password telah berhasil diubah.','success');
        // return redirect()->route('user.account')
        //     ->withFlashSuccess(__('labels.user.password_updated'));
    }

    public function changePhoto(Request $request)
    {
        $saved = $this->account->changePhoto($request->file('file'));

        return $saved ? $this->redirectResponse($request,'Photo profil telah berhasil diubah.','success')
        : $this->redirectResponse($request,'Photo profil tidak bisa diubah.','error');
    }

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @throws \RuntimeException
     *
     * @return mixed
     */
    public function delete(Request $request)
    {
        $this->account->delete();

        auth()->logout();
        $request->session()->flush();
        $request->session()->regenerate();

        return redirect()->route('home')
            ->withFlashSuccess(__('labels.user.account_deleted'));
    }

    public function validateMail(Request $request)
    {
      $validate = validate_email($request->email);

      return response()->json(['valid' => $validate['status'], 'data' => ['message' => !$validate['status'] ? $validate['value'] : 'OK']]);
    }
}
