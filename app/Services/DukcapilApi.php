<?php namespace App\Services;

class DukcapilApi extends ApiHttpBasic
{

  protected $url;
  protected $key;

  public function __construct($url='',$key='nik')
  {
    $this->url = $url;
    $this->key = $key;
    // http://soadev.jakarta.go.id/nikpktdev?app=PKTdev&pget=PKTdev&pusr=PKTdev&nik=3171030107780007
    parent::__construct(env('DUKCAPIL_API_URI','http://soadev.jakarta.go.id/nikpktdev'),env('DUKCAPIL_API_USERNAME','perekonomian'),env('DUKCAPIL_API_PASSWORD','perekonomian'));
  }

  public function getData($nik)
  {
    $app_env = 'PKT';
    // $app_env = env('APP_ENV')=='production' ? 'PKT' : 'PKTDev';
    $user = auth()->user() ? auth()->user()->username : $app_env;
    $params = '';

    $args = ['app'=>$app_env,'pget'=>$app_env,'pusr'=>$user,'nik'=>$nik];
    return parent::connect('',$args);
  }

  public function getAnggota($nik, $ref="PKT")
  {
    $app_env = 'PKT';
    // $app_env = env('APP_ENV')=='production' ? 'PKT' : 'PKTDev';
    $user = auth()->user() ? auth()->user()->username : $app_env;

    $args = ['app'=>$app_env,'pget'=>$ref,'pusr'=>$user,'nik'=>$nik];
    $result = parent::connect('',$args);
    $out = $result['data'];
    if ($result['status'] == 'success' && isset($out->DATA) && isset($out->DATA->ANGGOTA) && isset($out->DATA->ANGGOTA->NIK))
    {
      $data = $out->DATA->ANGGOTA;
      $output = ['status'=>1, 'data'=>$data, 'message'=> 'NIK Terdaftar'];
    }
    else if(!$out || ($result['status'] == 'success' && isset($out->errorCode))){
      $data = $out;
      $output = ['status'=>'error', 'data'=>$data, 'message'=> 'Service dengan Dukcapil sedang bermasalah, silahkan coba beberapa saat lagi'];
    }
    else {
      $output = ['status'=>0, 'data'=>$result, 'message'=>'NIK Tidak Terdaftar'];
    }

    return $output;
  }

}
