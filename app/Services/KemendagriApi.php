<?php namespace App\Services;

class KemendagriApi extends ApiHttpBasic
{

  protected $url;
  protected $key;

  public function __construct($url='',$key='nik')
  {
    $this->url = $url;
    $this->key = $key;
    parent::__construct(env('KEMENDAGRI_API_URI',''),env('KEMENDAGRI_API_USERNAME',''),env('KEMENDAGRI_API_PASSWORD',''));
  }

  public function getAnggota($params)
  {
   
    
    $connect = parent::connect($params,'', 'POST', true);
    $result = $connect['data'];
    $content = !empty((array)$result) && $connect['status'] == 'success' ? array_pop($result->content) : null;

    //$output = ['status' => 'error', 'data' => $connect['status'], 'code' => $connect, 'message' => $params];
    if($connect['status'] == "success") {
      if($content) {
        if($connect['status'] && !property_exists($content, 'RESPONSE_CODE')) {
          $output = ['status'=>'success', 'data'=> $content, 'message'=> 'NIK Terdaftar'];
        }
        else {
          $output = ['status'=>'error', 'data'=> null, 'code' => $content->RESPONSE_CODE, 'message'=> $content->RESPONSE_DESC];
        }
      }
      else {
        $output = ['status'=>'error', 'data'=> null, 'code' => NULL, 'message'=> 'Data tidak ditemukan'];
      }
    }
    else {
      $output = ['status' => 'error', 'data' => null, 'code' => NULL, 'message' => 'Service sedang bermasalah, silahkan coba beberapa saat lagi'];
    }

    return $output;
  }

}
