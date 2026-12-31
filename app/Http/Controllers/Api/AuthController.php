<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use Illuminate\Support\Facades\Hash;

class AuthController extends BaseApiController
{
  public function login (Request $request) {

    $user = User::where('username', $request->username)->first();

    if ($user) {

        if (Hash::check($request->password, $user->password)) {
            $token = $user->createToken('PKT Client')->accessToken;
            return jsend_success(['token' => $token,'user_type'=>$user->user_type]);
        } else {
            return jsend_fail(null,'Password missmatch!',422);
        }

    } else {
        return jsend_fail(null,'User does not exist!',422);
    }

  }

  public function logout (Request $request) {

    $token = $request->user()->token();
    $token->revoke();

    return jsend_success(null,'You have been succesfully logged out!');

  }

  public function profil(){
    if (! auth()->check())
    {
      return jsend_fail(null,'Not logged in!');
    }
    $user = auth()->user();
    $profil = $user->profil;
    $peserta = auth()->user()->profil;
    // $profilPeserta = [
    //   'id' => $profil->id,
    // ];
    $profilPeserta = $profil;
    if ( $peserta instanceof ProfilPeserta )
    {
      $pks = $peserta->kelompokSasarans()->actives()->first();
      if (! $pks) $pks = $peserta->kelompokSasarans()->where('periode',date('Y'))->orderBy('created_at','desc')->first();
      $profilPeserta['pks_id'] = optional($pks)->id;
    }

    $out = [
      'id' => $profil->id,
      'nama' => $profil->nama,
      'username' => $user->username,
      'email' => $user->email,
      'ponsel' => $user->ponsel,
      'avatar' => $user->avatar,
      'user_type' => $user->user_type,
      'slug_path' => $profil->slug_path,
      'profil' => $profilPeserta,
    ];
    return  jsend_success($out);
  }

  public function user(){
    if (! auth()->check())
    {
      return jsend_fail(null,'Not logged in!');
    }
    $user = auth()->user();
    return  jsend_success($user);
  }
}
