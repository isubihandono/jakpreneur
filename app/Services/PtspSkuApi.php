<?php namespace App\Services;

class PtspSkuApi extends ApiHttpBasic
{

  protected $url;
  protected $key;
  protected $app_env = 'PKT';

  public function __construct($url='',$key='no_sk')
  {
    $this->url = $url;
    $this->key = $key;
    //http://soadev.jakarta.go.id/rest/gov/dki/pelayananSKU/ws/pelayananSKU?no_sk=3/AG.2/31.71.02.1005/-071.562/2019
    parent::__construct(env('PTSPSKU_API_URI','http://soadev.jakarta.go.id/rest/gov/dki/pelayananSKU/ws/pelayananSKU'),env('PTSPSKU_API_USERNAME','perekonomian'),env('PTSPSKU_API_PASSWORD','perekonomian'));
  }

  public function getData($sk)
  {
    // $app_env = env('APP_ENV')=='production' ? 'PKT' : 'PKTDev';
    $user = auth()->user() ? auth()->user()->username : $this->app_env;

    $params = '';
    $args = ['app'=>$this->app_env,'pget'=>$this->app_env,'pusr'=>$user,'no_sk'=>$sk];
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
