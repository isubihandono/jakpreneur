<?php namespace App\Services;

class PjlpApi extends ApiHttpBasic
{

  protected $url;
  protected $key;

  public function __construct($url='',$key='nik')
  {
    $this->url = $url;
    $this->key = $key;
    //http://soadev.jakarta.go.id/rest/gov/dki/epjlp/ws/pkt?nik=3172020203640005
    parent::__construct(env('PJLP_API_URI','http://soadev.jakarta.go.id/rest/gov/dki/epjlp/ws/pkt'),env('PJLP_API_USERNAME','perekonomian'),env('PJLP_API_PASSWORD','p3r3k0n0m14n!!'));
  }

  public function getData($nik)
  {
    $params = '';
    $args = ['nik'=>$nik];
    return parent::connect('',$args);
  }

  public function getAnggota($nik)
  {
    $args = ['nik'=>$nik];
    $result = parent::connect('',$args);
    $out = $result['data'];
    $output = ['status'=>0, 'data'=>'', 'message'=>'NIK Tidak Terdaftar'];
    if ($result['status'] == 'success' && isset($out->results[0]))
    {
      $data = $out->results[0];
      $output = ['status'=>1, 'data'=>$data, 'message'=> 'NIK Terdaftar'];
    }

    return $output;
  }

  public function getPegawai($idphl)
  {
    $args = ['id'=>$idphl];
    $result = parent::connect('',$args);
    $out = $result['data'];
    $output = ['status'=>0, 'data'=>'', 'message'=>'IDPHL Tidak Terdaftar'];
    if ($result['status'] == 'success' && isset($out->results[0]))
    {
      $data = $out->results[0];
      $output = ['status'=>1, 'data'=>$data, 'message'=> 'IDPHL Terdaftar'];
    }

    return $output;
  }

}
