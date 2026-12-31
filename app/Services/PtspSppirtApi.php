<?php namespace App\Services;

class PtspSppirtApi extends ApiHttpBasic
{

  protected $url;
  protected $key;
  protected $app_env = 'PKT';

  public function __construct($url='',$key='no_sk')
  {
    $this->url = $url;
    $this->key = $key;
    // http://soadev.jakarta.go.id/rest/gov/dki/pelayananSPPIRT/ws/pelayananSPPIRT?no_sk=5/B.56.0/31.73.01/-1.779.3/2019
    parent::__construct(env('PTSPSPPIRT_API_URI','http://soadev.jakarta.go.id/rest/gov/dki/pelayananSPPIRT/ws/pelayananSPPIRT'),env('PTSPSPPIRT_API_USERNAME','perekonomian'),env('PTSPSPPIRT_API_PASSWORD','perekonomian'));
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
      $data = $out->result;
      $output = ['status'=>1, 'data'=>$data, 'message'=> 'Nomor SK Terdaftar'];
    }

    return $output;
  }

  public function getPerijinanByNik($nik)
  {
    // $app_env = env('APP_ENV')=='production' ? 'PKT' : 'PKTDev';
    $user = auth()->user() ? auth()->user()->username : $this->app_env;

    $args = ['app'=>$this->app_env,'pget'=>$this->app_env,'pusr'=>$user,'nik_pemilik'=>$nik];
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
