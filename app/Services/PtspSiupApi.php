<?php namespace App\Services;

class PtspSiupApi extends ApiHttpBasic
{

  protected $url;
  protected $key;

  public function __construct($url='',$key='nik')
  {
    $this->url = $url;
    $this->key = $key;
    // http://soadev.jakarta.go.id/rest/gov/dki/izinSIUPTDP/ws/izinSIUPTDP?nomor_sk=981/AC.1.7/31.74/-1.824.27/e/2018
    parent::__construct(env('PTSPSIUP_API_URI','http://soadev.jakarta.go.id/rest/gov/dki/izinSIUPTDP/ws/izinSIUPTDP'),env('PTSPSIUP_API_USERNAME','perekonomian'),env('PTSPSIUP_API_PASSWORD','perekonomian'));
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

  public function getPerijinanBySk($sk)
  {
    $app_env = 'PKT';
    // $app_env = env('APP_ENV')=='production' ? 'PKT' : 'PKTDev';
    $user = auth()->user() ? auth()->user()->username : $app_env;

    $args = ['app'=>$app_env,'pget'=>$app_env,'pusr'=>$user,'nomor_sk'=>$sk];
    $result = parent::connect('',$args);
    $out = $result['data'];
    $output = ['status'=>0, 'data'=>null, 'message'=>'Nomor SK Tidak Terdaftar'];
    if ($result['status'] == 'success' && isset($out->result[0]))
    {
      $data = $out->result;
      $output = ['status'=>1, 'data'=>$data, 'message'=> 'Nomor SK Terdaftar'];
    }

    return $output;
  }

  public function getPerijinanByNik($nik)
  {
    $app_env = 'PKT';
    // $app_env = env('APP_ENV')=='production' ? 'PKT' : 'PKTDev';
    $user = auth()->user() ? auth()->user()->username : $app_env;

    $args = ['app'=>$app_env,'pget'=>$app_env,'pusr'=>$user,'nik'=>$nik];
    $result = parent::connect('',$args);
    $out = $result['data'];
    $output = ['status'=>0, 'data'=>null, 'message'=>'Nomor SK Tidak Terdaftar'];
    if ($result['status'] == 'success' && isset($out->result[0]))
    {
      $data = $out->result;
      $output = ['status'=>1, 'data'=>$data, 'message'=> 'Nomor SK Terdaftar'];
    }

    return $output;
  }

}
