<?php namespace App\Services;

class DjpApi extends ApiHttpBasic
{

  protected $url;
  protected $key;

  public function __construct($url='',$key='npwp')
  {
    $this->url = $url;
    $this->key = $key;
    //https://soadev.jakarta.go.id/rest/gov/dki/simpeg/ws/getPegawaiAll?nrk=181168
    parent::__construct(env('DJP_API_URI','https://soadki.jakarta.go.id/rest/gov/dki/djp/api/expose/ws/npwp'),env('DJP_API_USERNAME','perekonomian'),env('DJP_API_PASSWORD','p3r3k0n0m14n!!'));
  }

  public function getPeserta($npwp)
  {
    $args = ['npwp'=>$npwp];
    $result = parent::connect('',$args);

    $out = $result['data'];
    
    if ($result['status'] == 'success' && $out->RespHeader->respCode == 1)
    {
      $data = $out->RespBody;
      $output = ['status'=>1, 'data'=>$data, 'message'=> 'NPWP Valid'];      
    }else{
        $output = ['status'=>0, 'data'=>'', 'message'=>'NPWP Tidak Valid'];
    }
    return $output;
  }


}
