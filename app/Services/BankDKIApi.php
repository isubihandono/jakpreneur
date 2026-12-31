<?php namespace App\Services;

class BankDKIApi extends ApiHttpBasic
{
  protected $url;
  protected $key;
  protected $header;

  public function __construct($url='', $key='')
  {
    $this->url = $url;
    $this->key = $key;
    $this->header = ['x-Gateway-APIKey: 7fe144bb-5e3a-4f7f-8c6c-e08d72ea320c'];
    parent::__construct(env('BDKI_API_URI', 'https://ws.jakarta.go.id/gateway/BankDKI_eform2/1.0') . $this->url, env('BDKI_API_USERNAME', 'perekonomian'), env('BDKI_API_PASSWORD', 'p3r3k0n0m14n!!'));
  }

  public function sendData($params)
  {
    try {
      $headers = [
        'x-Gateway-APIKey' => '7fe144bb-5e3a-4f7f-8c6c-e08d72ea320c'
      ];
      $client = new \GuzzleHttp\Client([
        'headers' => $headers
      ]);
      $url = env('BDKI_API_URI', 'https://ws.jakarta.go.id/gateway/BankDKI_eform2/1.0') . $this->url;
      $response = $client->request(
        'POST',
        $url,
        [
          'auth' => [env('BDKI_API_USERNAME', 'perekonomian'), env('BDKI_API_PASSWORD', 'p3r3k0n0m14n!!')],
          'json' => $params
        ]
      );
      $response = json_decode($response->getBody());
      if($response->responseCode == 200) {
        $output = [
          'status' => 1,
          'message' => 'Success',
          'data' => $response->responseData ? $response->responseData : null
        ];
        return $output;
      } else {
        $output = [
          'status' => 0,
          'message' => 'Error connection',
          'data' => null
        ];
        return $output;
      }
    } catch (\Throwable $th) {
      $output = [
        'status' => 0,
        'message' => 'Error connection',
        'messageAPI' => $th->getMessage(),
        'data' => null
      ];
      return $output;
    }
  }

  public function checkNasabah($params)
  {
    $method = 'GET';
    $result = parent::connect('checkNasabah', $params, $method, true, $this->header);
    $resultData = $result['data'];
    if (@$resultData->responseCode == '200') {
      $output = [
        'status' => 1,
        'message' => 'Success',
        'data' => $resultData ? $resultData : null
      ];
    } else {
      $output = [
        'status' => 0,
        'message' => 'Error connection',
        'data' => $resultData ? $resultData : null
      ];
    }

    return $output;
  }

  public function trackingStatus($params)
  {


    try {
      $headers = [
        'x-Gateway-APIKey' => '7fe144bb-5e3a-4f7f-8c6c-e08d72ea320c'
      ];
      $client = new \GuzzleHttp\Client([
        'headers' => $headers
      ]);
      $url = env('BDKI_API_URI', 'https://ws.jakarta.go.id/gateway/BankDKI_eform2/1.0') . $this->url;
      $response = $client->request(
        'GET',
        $url,
        [
          'auth' => [env('BDKI_API_USERNAME', 'perekonomian'), env('BDKI_API_PASSWORD', 'p3r3k0n0m14n!!')],
          'query' => $params
        ]
      );
      $response = json_decode($response->getBody());
      if($response->responseCode == 200) {
        $output = [
          'status' => 1,
          'message' => 'Success',
          'data' => $response->responseData ? $response->responseData : null
        ];
        return $output;
      } else {
        $output = [
          'status' => 0,
          'message' => 'Error connection',
          'data' => null
        ];
        return $output;
      }
    } catch (\Throwable $th) {
      $output = [
        'status' => 0,
        'message' => 'Error connection',
        'messageAPI' => $th->getMessage(),
        'data' => null
      ];
      return $output;
    }
  }
}
