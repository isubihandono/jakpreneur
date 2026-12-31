<?php namespace App\Services;

class SipkdApi extends ApiHttpBasic
{

  protected $url;
  protected $key;

  public function __construct($url='',$key='tahun')
  {
    $this->url = $url;
    $this->key = $key;
    // http://soadev.jakarta.go.id/rest/gov/dki/sipkd/ref_realisasiblapbd/ws/getRealisasiBlapbd?tahun=2018&kode_skpd=11601000&kode_kegiatan=1.16.02.007    
    parent::__construct(env('SIPKD_API_URI','http://soadev.jakarta.go.id/rest/gov/dki/sipkd/ref_realisasiblapbd/ws/getRealisasiBlapbd'),env('SIPKD_API_USERNAME','perekonomian'),env('SIPKD_API_PASSWORD','perekonomian'));
  }

  public function getData($tahun)
  {
    $params = '';
    $args = ['tahun'=>$tahun];
    return parent::connect('',$args);
  }

  /**
   * Data kegiatan SIPKD
   *
   * @param $args['tahun','kode_skpd','kode_kegiatan']
   * @return sikd
   */
  public function getKegiatan($args)
  {
    $result = parent::connect('',$args);
    $out = $result['data'];
    $respon = ['status'=>false, 'data'=>'', 'message'=>'DATA Tidak Tersedia'];
    if ($result['status'] == 'success' && isset($out->results[0]))
    {
      $data = $out->results[0];
      $respon = ['status'=>true, 'data'=>$data, 'message'=> 'DATA Tersedia'];      
    }

    return $respon;
  }

}
