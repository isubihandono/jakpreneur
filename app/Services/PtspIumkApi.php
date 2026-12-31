<?php namespace App\Services;

class PtspIumkApi extends ApiHttpBasic
{

  protected $url;
  protected $key;
  protected $app_env = 'PKT';

  public function __construct($url='',$key='no_sk')
  {
    $this->url = $url;
    $this->key = $key;
    //http://soadev.jakarta.go.id/rest/gov/dki/pelayananIUMK/ws/pelayananIUMK?no_sk=116/P.1/31.73.05.1006/-1.828.2/2018
    // http://soadev.jakarta.go.id/rest/gov/dki/pelayananIUMK/ws/pelayananIUMK?nik_pemohon=3173076283740003
    // parent::__construct(env('PTSPIUMK_API_URI','http://soadev.jakarta.go.id/rest/gov/dki/pelayananIUMK/ws/pelayananIUMK'),env('PTSPIUMK_API_USERNAME','perekonomian'),env('PTSPIUMK_API_PASSWORD','perekonomian'));
    parent::__construct(env('PTSPIUMK_API_URI','http://soadev.jakarta.go.id/rest/gov/dki/izinIUMK/ws'),env('PTSPIUMK_API_USERNAME','perekonomian'),env('PTSPIUMK_API_PASSWORD','perekonomian'));
  }

  public function getData($nik)
  {
    // $app_env = env('APP_ENV')=='production' ? 'PKT' : 'PKTDev';
    $user = auth()->user() ? auth()->user()->username : $this->app_env;

    $params = '';
    $args = ['app'=>$this->app_env,'pget'=>$this->app_env,'pusr'=>$user,'nik_pemohon'=>$nik];
    return parent::connect('',$args);
  }

  public function getPerijinanBySk($sk)
  {
    // $app_env = env('APP_ENV')=='production' ? 'PKT' : 'PKTDev';
    $user = auth()->user() ? auth()->user()->username : $this->app_env;

    $args = ['app'=>$this->app_env,'pget'=>$this->app_env,'pusr'=>$user,'no_sk'=>$sk];
    $result = parent::connect('',$args);
    $out = $result['data'];
    $output = ['status'=>0, 'data'=>null, 'message'=>'Nomor SK Tidak Terdaftar'];
    if ($result['status'] == 'success' && isset($out->data))
    {
      $data = $out->data;
      $output = ['status'=>1, 'data'=>$data, 'message'=> 'Nomor SK Terdaftar'];
    }

    return $output;
  }

  public function getPerijinanByNik($nik)
  {
    // $app_env = env('APP_ENV')=='production' ? 'PKT' : 'PKTDev';
    $user = auth()->user() ? auth()->user()->username : $this->app_env;

    $args = ['app'=>$this->app_env,'pget'=>$this->app_env,'pusr'=>$user,'nik_pemohon'=>$nik];
    $result = parent::connect('',$args);
    $out = $result['data'];
    $output = ['status'=>0, 'data'=>null, 'message'=>'Nomor SK Tidak Terdaftar'];
    if ($result['status'] == 'success' && isset($out->data))
    {
      $data = $out->data;
      $output = ['status'=>1, 'data'=>$data, 'message'=> 'Nomor SK Terdaftar'];
    }

    return $output;
  }

}
