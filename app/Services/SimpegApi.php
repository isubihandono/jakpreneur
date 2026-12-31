<?php namespace App\Services;

class SimpegApi extends ApiHttpBasic
{

  protected $url;
  protected $key;

  public function __construct($url='',$key='nrk')
  {
    $this->url = $url;
    $this->key = $key;
    //https://soadev.jakarta.go.id/rest/gov/dki/simpeg/ws/getPegawaiAll?nrk=181168
    parent::__construct(env('SIMPEG_API_URI','https://soadev.jakarta.go.id/rest/gov/dki/simpeg/ws/getPegawaiAll'),env('SIMPEG_API_USERNAME','perekonomian'),env('SIMPEG_API_PASSWORD','perekonomian'));
  }

  public function getData($nrk)
  {
    $params = '';
    $args = ['nrk'=>$nrk];
    return parent::connect('',$args);
  }

  public function getPegawai($nrk)
  {
    $args = ['nrk'=>$nrk];
    $result = parent::connect('',$args);
    $out = $result['data'];
    $output = ['status'=>0, 'data'=>'', 'message'=>'NRK Tidak Valid'];
    if ($result['status'] == 'success' && isset($out->results[0]))
    {
      $data = $out->results[0];
      $output = ['status'=>1, 'data'=>$data, 'message'=> 'NRK Valid'];      
    }

    return $output;
  }

}
