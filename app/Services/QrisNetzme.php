<?php

namespace App\Services;

use CURLFile;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Log;

class QrisNetzme
{
  protected $url;
  protected $auth;

  public function __construct($url = null, $auth = null)
  {
    $this->url = $url ?? env('NETZME_API_URI', "https://api-toko-netzme-stg.netzme.com/api/v1/");
    $this->auth = $auth ?? env('NETZME_API_TOKEN', "7ec7fa6c-79d1-4b5b-8adc-a511fcf6dd68");
    $this->proxy = env('HTTP_PROXY', "http://10.15.3.20:80");

    //$this->proxy = "";
    $this->client = new Client(
      [
        'base_uri' => $this->url,
        'proxy' => $this->proxy,
        'http_errors' => false,
        'headers' => [
          'Authorization' => 'Bearer ' . $this->auth,
        ],
      ]
    );
  }

  public function get(string $path, array $body = null)
  {
    $response = $this->client->get($path . '?' . http_build_query($body));
    return $this->generateResponse($response);
  }

  public function post(string $path, array $body = null)
  {
    //format json
    $response = $this->client->post($path, ['json' => $body]);
    return $this->generateResponse($response);
  }

  public function createMerchant(string $path, array $body = null)
  {
    Log::info('construct', [$this->url, $this->auth, $this->proxy]);
    Log::info('client', [$this->client]);

    $postData = [];
    foreach($body as $key => $post) {
      $tempPostData = [
        'name'     => $key,
        'contents' => $post,
      ];
      array_push($postData, $tempPostData);
    }

    $response = $this->client->request('POST', $path, [
      'multipart' => $postData
    ]);

    $result = $this->generateResponse($response);
    return $result;
  }

  private function generateResponse($response)
  {
    $content = $response->getBody()->getContents();
    $headers = $response->getHeaders();

    if (in_array($response->getStatusCode(), [200, 201, 203])) {

      if ($headers['Content-Type'][0] == 'application/pdf') {
        return response($content)->header('Content-Type', 'application/pdf');
      }

      return response()->json(json_decode($content));
    }
    return response()->json(json_decode($content), $response->getStatusCode());
  }

  public function registrasi($dataPost)
  {
    $post = array(
      'ktp' => new CURLFile($dataPost['ktp']),
      'owner_provinsi_id' => $dataPost['owner_provinsi_id']['id'],
      'owner_kabupaten_id' => $dataPost['owner_kabupaten_id']['id'],
      'owner_kecamatan_id' => $dataPost['owner_kecamatan_id']['id'],
      'owner_desa_id' => $dataPost['owner_desa_id']['id'],
      'owner_phone_number' => $dataPost['owner_phone_number'],
      'owner_full_name' => $dataPost['owner_full_name'],
      'owner_email' => $dataPost['owner_email'],
      'owner_address' => $dataPost['owner_address'],
      'owner_identification_number' => $dataPost['owner_identification_number'],
      'owner_npwp' => $dataPost['owner_npwp'],

      'merchant_provinsi_id' => $dataPost['merchant_provinsi_id']['id'],
      'merchant_kabupaten_id' => $dataPost['merchant_kabupaten_id']['id'],
      'merchant_kecamatan_id' => $dataPost['merchant_kecamatan_id']['id'],
      'merchant_desa_id' => $dataPost['merchant_desa_id']['id'],
      'merchant_name' => $dataPost['merchant_name'],
      'merchant_address' => $dataPost['merchant_address'],
      'merchant_phone_number' => $dataPost['merchant_phone_number'],
      'merchant_email' => $dataPost['merchant_email'],

      'ms_identification_number_type_id' => '1',
      'ms_bank_id' => $dataPost['ms_bank_id']['id'],
      'ms_business_type_id' => $dataPost['ms_business_type_id'],
      'ms_business_criteria_id' => $dataPost['ms_business_criteria_id']['id'],
      'business_description' => $dataPost['business_description'],
      'ms_ownership_status_id' => '1',
      'account_holder_info' => $dataPost['account_holder_info'],
      'account_holder_name' => $dataPost['account_holder_name'],
      'account_number' => $dataPost['account_number'],
      'photo' => new CURLFILE($dataPost['selfie']),
      'product' => new CURLFILE($dataPost['product']),
      'email_confirmation' => '0'
    );
    $curl = curl_init();
    $defaultCurlOpt = [
      CURLOPT_URL => $this->url . "register/create/merchant",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_PROXY => $this->proxy,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => json_encode($post),
      CURLOPT_HTTPHEADER => [
        "Authorization: Bearer " . $this->auth,
        "Content-Type: multipart/form-data"
      ],
    ];
    curl_setopt_array($curl, $defaultCurlOpt);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    $jsonData = json_decode($response);

    curl_close($curl);
    return $err ? $err : $jsonData;
  }
  public function registrasidummy()
  {
    $curl = curl_init();

    $defaultCurlOpt = [
      CURLOPT_URL => "{$$this->url}/register/create/merchant",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => [
        'ktp' => new CURLFile('path/ktp'),
        'owner_provinsi_id' => '31',
        'owner_kabupaten_id' => '3171',
        'owner_kecamatan_id' => '3171080',
        'owner_desa_id' => '25430',
        'merchant_provinsi_id' => '31',
        'merchant_kabupaten_id' => '3171',
        'merchant_kecamatan_id' => '3171080',
        'merchant_desa_id' => '25431',
        'merchant_name' => 'Toko Sinar Bhakti',
        'owner_phone_number' => '08997756352',
        'owner_full_name' => 'Amirudin',
        'owner_email' => 'aamirudinkom@gmail.com',
        'ms_identification_number_type_id' => '1',
        'owner_address' => 'kalibata',
        'owner_idenfitication_number' => '1',
        'ms_bank_id' => '1',
        'account_holder_info' => 'kalibata',
        'account_holder_name' => 'amirudin',
        'ms_business_type_id' => '5',
        'ms_business_criteria_id' => '1',
        'merchant_address' => 'kalibata',
        'business_description' => 'taxi',
        'account_number' => '12121',
        'ms_ownership_status_id' => '1',
        'photo' => new CURLFILE('path/photo'),
        'product' => new CURLFILE('path/product'),
        'merchant_phone_number' => '0971818',
        'merchant_email' => 'email@merchat.id',
        'email_confirmation' => '0',
        'owner_npwp' => '321323123'
      ],
      CURLOPT_HTTPHEADER => [
        "Authorization: Bearer {$this->auth}"
      ],
    ];
    curl_setopt_array($curl, $defaultCurlOpt);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    $jsonData = json_decode($response);

    curl_close($curl);
    return $err ? $err : $jsonData;
  }

  public function getDesa($path, $query) {
    $client = new Client([
      'proxy' => $this->proxy
    ]);
    $headers = [
      'Authorization' => 'Bearer ' . $this->auth,
      'Content-Type' => 'application/json'
    ];
    $body = '{
      "query": [
        [
          "ms_kecamatan_id",
          "=", "' .
          $query['ms_kecamatan_id'] .
        '"],
        [
          "nama_desa",
          "like", "' .
          $query['nama_desa'] .
        '"]
      ]
    }';
    $requestDesa = new Request('POST', $this->url . $path, $headers, $body);
    $res = $client->sendAsync($requestDesa)->wait();
    return json_decode($res->getBody());
  }

  public function checkStatus($path) {
    $client = new Client([
      'proxy' => $this->proxy
    ]);
    $headers = [
      'Authorization' => 'custom ' . env('NETZME_API_TOKEN', "d0b166ef-0638-4a1a-8005-cf80bcdb1f5a")
    ];
    $request = new Request('GET', $this->url . $path, $headers);
    $res = $client->sendAsync($request)->wait();
    return json_decode($res->getBody());
  }

  public function getDataRegistration(string $path, array $body = null)
  {
    $response = $this->client->request('POST', $path, ['form_params' => $body]);
    return $this->generateResponse($response);
  }

  public function getQrisTransaction($date) 
  {
    $body = [
      'date' => $date, 
    ];
    
    $client = new Client([
        'proxy' => $this->proxy
    ]);
    $headers = [
      'Authorization' => 'Bearer ' . env('NETZME_API_TOKEN', "lkhd8938@jjfs09#82UKJLhfks723igjlakfh1-34sdf384"),
      'Content-Type' => 'application/json'
    ];
    $request = new Request('POST', $this->url . 'pkt/transaction/qris', $headers, json_encode($body));
    $res = $client->sendAsync($request)->wait();
    return json_decode($res->getBody());
  }

  public function getMerchantByNik($nik = '', $regSource)
  {
      $pathUrl =  'merchant/nik/'.$regSource.'/'.$nik;
      return $this->checkStatus($pathUrl);
  }

}
