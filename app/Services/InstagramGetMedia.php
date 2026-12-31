<?php

namespace App\Services;

use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InstagramGetMedia
{
  protected $url, $key, $proxy, $client;

  public function __construct()
  {
    $this->url = env('INSTAGRAM_API_URI', 'https://graph.instagram.com/');
    $this->key = env('INSTAGRAM_TOKEN', null);
    $this->proxy = env('HTTP_PROXY','10.15.3.21:80');

    $this->client = new Client(
      [
        'base_uri' => $this->url,
        'proxy' => $this->proxy,
        'http_errors' => false,
      ]
    );
  }

  public function checkToken()
  {
    $token = DB::table('stored_tokens')
      ->where('app', 'instagram')
      ->where('active', 1)
      ->first();

    if ($token) {
      $this->key = $token->access_tokens;
      $today = Carbon::now();
      $last_update = Carbon::parse($token->updated_at);
      $diff = $last_update->diffInDays($today);

      if($diff >= env('INSTAGRAM_DAY_RESET', 10)) {
        $this->refreshToken();
      }

      return [
        'status' => 1,
        'message' => 'Success',
      ];
    }

    $output = [
      'status' => 0,
      'message' => 'Invalid token',
    ];
    return $output;
  }

  public function getMedia($limit)
  {
    $token = $this->checkToken();
    if($token['status'] == 0) return $token;

    //lets get media
    try {
      $url = "{$this->url}me/media";
      $response = $this->client->request(
        'GET',
        $url,
        [
          'query' => [
            'fields' => env('INSTAGRAM_FIELDS', 'id,media_type,media_url,permalink,caption,username,timestamp'),
            'limit'  => $limit,
            'access_token' => $this->key
          ]
        ]
      );
      $code = $response->getStatusCode();
      $response = json_decode($response->getBody());

      if(in_array($code, [200, 201, 203])) {
        $output = [
          'status' => 1,
          'message' => 'Success',
          'data' => $response ? $response->data : null
        ];
        return $output;
      }
      else {
        Log::error('get_media', [$response]);
        $output = [
          'status' => 0,
          'message' => 'Error connection',
          'data' => null
        ];
        return $output;
      }
    } catch (\Throwable $th) {
      Log::error('catch_get_media', [$th->getMessage()]);
      $output = [
        'status' => 0,
        'message' => 'Error connection',
        'messageAPI' => $th->getMessage(),
        'data' => null
      ];
      return $output;
    }
  }

  public function refreshToken()
  {
    try {
      $url = "{$this->url}refresh_access_token";
      $response = $this->client->request(
        'GET',
        $url,
        [
          'query' => [
            'grant_type' => 'ig_refresh_token',
            'access_token' => $this->key
          ]
        ]
      );
      $code = $response->getStatusCode();
      $response = json_decode($response->getBody());

      if (in_array($code, [200, 201, 203])) {
        $this->updateToken($response);
        $output = [
          'status' => 1,
          'message' => 'Success',
          'data' => $response
        ];
        return $output;
      } else {
        Log::error('refresh_token_failed', [$response]);
        $output = [
          'status' => 0,
          'message' => 'Error connection',
          'data' => null
        ];
        return $output;
      }
    } catch (\Throwable $th) {
      Log::error('catch_refresh_token_failed', [$th->getMessage()]);
      $output = [
        'status' => 0,
        'message' => 'Error refresh token',
        'messageAPI' => $th->getMessage(),
        'data' => null
      ];
      return $output;
    }
  }

  public function updateToken($data)
  {
    try {
      DB::table('stored_tokens')->updateOrInsert([
        'app' => 'instagram',
        'token_type' => $data->token_type,
      ], [
        'access_tokens' => $data->access_token,
        'expires_in' => $data->expires_in,
        'updated_at' => now()
      ]);
    } catch (\Throwable $th) {
      Log::error('update_token_failed', [$th->getMessage()]);
      $output = [
        'status' => 0,
        'message' => 'Gagal update token',
        'messageAPI' => $th->getMessage(),
        'data' => null
      ];
      return $output;
    }
  }

  public function generateToken($code)
  {
    try {
      $url = "https://api.instagram.com/oauth/access_token";
      $response = $this->client->request(
        'POST',
        $url,
        [
          'form_params' => [
            'client_id' => (int)env('INSTAGRAM_APP_ID', ''),
            'client_secret' => env('INSTAGRAM_APP_SECRET', ''),
            'grant_type' => 'authorization_code',
            'redirect_uri' => env('INSTAGRAM_SUCCESS_REDIRECT', ''),
            'code' => $code
          ]
        ]
      );
      $responseCode = $response->getStatusCode();
      $response = json_decode($response->getBody());

      if (in_array($responseCode, [200, 201, 203])) {
        $resp = (object)[
          'app' => 'instagram',
          'token_type' => 'bearer',
          'access_token' => $response->access_token,
          'expires_in' => 5180028,
          'updated_at' => now()
        ];

        $this->updateToken($resp);
        $output = [
          'status' => 1,
          'message' => 'Token Berhasil di Generate',
          'data' => $response
        ];
        return $output;
      } else {
        Log::error('generateToken_failed', [$response]);
        $output = [
          'status' => 0,
          'message' => 'Error generate token',
          'messageAPI' => $response ? $response->error_message : null,
          'data' => null
        ];
        return $output;
      }
    } catch (\Throwable $th) {
      Log::error('catch_generateToken_failed', [$th->getMessage()]);
      $output = [
        'status' => 0,
        'message' => 'Error generate token',
        'messageAPI' => $th->getMessage(),
        'data' => null
      ];
      return $output;
    }
  }
}
