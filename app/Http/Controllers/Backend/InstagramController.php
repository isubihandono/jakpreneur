<?php

namespace App\Http\Controllers\Backend;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\InstagramGetMedia;

class InstagramController extends BackendController
{
  public function index(Request $request)
  {
    return view('auth.instagram', compact('request'));
  }

  public function generate(Request $request)
  {
    $ig = new InstagramGetMedia();
    $response = $ig->generateToken($request->code);

    return redirect(route('admin.setup-instagram.done'))->with('status', $response);
  }

  public function done(Request $request)
  {
    return view('auth.instagram_done', compact('request'));
  }

  public function currentToken(Request $request)
  {
    $query = DB::table('stored_tokens')
    ->select([
      'app',
      'access_tokens as access_token',
      'updated_at as last_update'
    ])
    ->where([
      'app' => 'instagram',
      'token_type' => 'bearer',
      'active' => 1
    ])->first();

    return $query ? json_encode([
      'status' => 1,
      'data' => [
        'app' => $query->app,
        'access_token' => substr($query->access_token, 0, 25).'...',
        'last_update' => Carbon::parse($query->last_update)->format('d F Y, H:i'),
      ],
      'message' => 'Token ditemukan'
    ]) : [
      'status' => 0,
      'data' => null,
      'message' => 'Token Tidak ditemukan'
    ];
  }
}
