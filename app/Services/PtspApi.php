<?php namespace App\Services;

use App\Services\PtspSiupApi;
use App\Services\PtspIumkApi;
use App\Services\PtspSppirtApi;
use App\Services\PtspSkuApi;


class PtspApi {
  protected $siup;

  protected $iumk;

  protected $sppirt;

  protected $sku;

  public function __construct(PtspSiupApi $siup, PtspIumkApi $iumk, PtspSppirtApi $sppirt, PtspSkuApi $sku)
  {
    $this->iumk = $iumk;
    $this->sppirt = $sppirt;
    $this->sku = $sku;
    $this->siup = $siup;
  }

  public function getPerijinanByNik($nik, $asArray = false)
  {
    $out = [];
    $iumkTemp = [];
    $iumk = $this->getPerijinanLocalByNik($nik);
    if (isset($iumk) && is_array($iumk)) {
      $dataIumk = $iumk["items"]->toArray();
      $iumkTemp = collect($dataIumk)->map(function ($item) {
        return [
          'kode' => 'IUMK',
          'nama' => 'Izin Usaha Mikro Kecil',
          'sk' => $item['sk'],
          'tanggal_sk' => $item['tanggal_sk'],
          'masa_berlaku' => $item['masa_berlaku'],
          'jenis_usaha' => $item['jenis_usaha'],
          'nama_usaha' => $item['nama_usaha'],
          'alamat_usaha' => $item['alamat_usaha'],
          'keterangan' => $item['keterangan'],
          'lat' => array_key_exists('lat', $item) ? $item['lat'] : null,
          'long' => array_key_exists('long', $item) ? $item['long'] : null,
        ];
      });
    }

    $iumkViaApi = $this->iumk->getPerijinanByNik($nik);
    if (isset($iumkViaApi['data']) && is_array($iumkViaApi['data'])) {
      $out[] = collect($iumkViaApi['data'])->map(function ($item) use ($iumkTemp) {
        if (!$iumkTemp->isEmpty()) {
          foreach ($iumkTemp as $iumkViaView) {
            if ($iumkViaView['sk'] == $item->no_sk_atau_penolakan) {
              return array_merge($iumkViaView, [
                'kode' => 'IUMK',
                'nama' => 'Izin Usaha Mikro Kecil',
                'sk' => $item->no_sk_atau_penolakan,
                'tanggal_sk' => $item->tanggal_sk,
                'masa_berlaku' => $item->tgl_masa_berlaku ?? null,
                'jenis_usaha' => $item->jenis_usaha,
                'nama_usaha' => $item->nama_usaha,
                'alamat_usaha' => $item->alamat_usaha,
                'keterangan' => $item->keterangan,
                'lat' => $item->lat ?? null,
                'long' => $item->long ?? null,
              ]);
            }
          }
        }

        return [
          'kode' => 'IUMK',
          'nama' => 'Izin Usaha Mikro Kecil',
          'sk' => $item->no_sk_atau_penolakan,
          'tanggal_sk' => $item->tanggal_sk,
          'masa_berlaku' => $item->tgl_masa_berlaku ?? null,
          'jenis_usaha' => $item->jenis_usaha,
          'nama_usaha' => $item->nama_usaha,
          'alamat_usaha' => $item->alamat_usaha,
          'keterangan' => $item->keterangan,
          'lat' => $item->lat ?? null,
          'long' => $item->long ?? null,
        ];
      });
    } else {
      $out[] = $iumkTemp;
    }

    $sppirt = $this->sppirt->getPerijinanByNik($nik);
    if (isset($sppirt['data']) && is_array($sppirt['data']))
    {
      $out[]=collect($sppirt['data'])->map(function($item){
        return [
          'kode'=>'PIRT',
          'nama'=>'Sertifikat Produksi Pangan dan Industri Rumah Tangga',
          'sk'=>$item->no_sk_atau_penolakan,
          'jenis_usaha'=>$item->jenis_pangan,
          'tanggal_sk'=>$item->tanggal_sk_terbit,
          'masa_berlaku'=>'',
          'nama_usaha'=>$item->nama_industri_rumah_tangga,
          'alamat_usaha'=>$item->alamat_usaha,
          'keterangan'=>$item->keterangan,
        ];
      });
    }

    $sku = $this->sku->getPerijinanByNik($nik);
    if (isset($sku['data']) && is_array($sku['data']))
    {
      $out[]=collect($sku['data'])->map(function($item){
        return (object) [
          'kode'=>'SKU',
          'nama'=>'Surat Keterangan Usaha',
          'sk'=>$item->{'no_sku_atau_penolakan'},
          'jenis_usaha'=>$item->jenis_usaha,
          'tanggal_sk'=>$item->tgl_sku_terbit,
          'masa_berlaku'=>$item->tgl_masa_berlaku,
          'nama_usaha'=>$item->keperluan,
          'alamat_usaha'=>$item->alamat_usaha,
          'keterangan'=>$item->keterangan,
        ];
      });
    }

    $siup = $this->siup->getPerijinanByNik($nik);
    if (isset($siup['data']) && is_array($siup['data']))
    {
      $data = collect($siup['data']);
      $data_siup = $data->filter(function($item){
        return $item->{'status-izin-usaha'} == 'aktif';
      });

      $out[]=$data_siup->map(function($item){
        return [
          'kode'=>'SIUPTDP',
          'nama'=>'Surat Izin Usaha Perdagangan dan Tanda Daftar Perusahaan',
          'sk'=>$item->{'nomor-SK'},
          'jenis_usaha'=>$item->jenis_usaha,
          'tanggal_sk'=>$item->{'tanggal-SK-terbit'},
          'masa_berlaku'=>$item->{'tanggal-masa-berlaku'},
          'nama_usaha'=>$item->company_name,
          'alamat_usaha'=>$item->alamat_perusahaan,
          'keterangan'=>'',
        ];
      });
    }

    return ['items'=>isset($out[0]) ? $out[0] : []];
  }

  public function getPerijinanLocalByNik($nik) {
    $table = config('auto-perizinan.ptsp.table');

    // $jakevo
    $jakevo = \DB::table($table['jakevo'])->where('nik', $nik)->get();
    if(!$jakevo->isEmpty())  $jakevo = $this->formatResult($jakevo, 'jakevo');

    // $perizinan
    $perizinan = \DB::table($table['perizinan'])->where('nik_pemohon', $nik)->get();
    if(!$perizinan->isEmpty()) $perizinan = $this->formatResult($perizinan, 'perizinan');

    // $pelayanan
    $pelayanan = \DB::table($table['pelayanan'])->where('nik_pemohon', $nik)->get();
    if(!$pelayanan->isEmpty()) $pelayanan = $this->formatResult($pelayanan, 'pelayanan');

    $result = $jakevo->merge($perizinan)->merge($pelayanan);
    return ['items'=>isset($result) ? $result->unique('sk') : []];
  }

  public function formatResult($data, $type)
  {
    $result = $data->map(function($item) use ($type){
      if($type == 'jakevo') {
        $sk = $item->nomor_sk;
        $tanggal_sk = $item->tanggal_terbit;
        $masa_berlaku = NULL;
        $jenis_usaha = $item->jenis_usaha;
        $nama_usaha = $item->nama_usaha;
        $alamat_usaha = $item->alamat_usaha;
        $keterangan = $item->keterangan;
        $lat = $item->lat;
        $long = $item->long;
        $no_permohonan = $item->nomor_permohonan;
      }
      if($type == 'perizinan') {
        $sk = $item->no_sk_atau_penolakan;
        $tanggal_sk = $item->tgl_sk;
        $masa_berlaku = $item->tgl_masa_berlaku;
        $jenis_usaha = $item->jenis_usaha;
        $nama_usaha = $item->nama_usaha;
        $alamat_usaha = $item->alamat_usaha;
        $keterangan = NULL;
        $lat = $item->lat;
        $long = $item->long;
        $no_permohonan = $item->no_permohonan;
      }
      if($type == 'pelayanan') {
        $sk = $item->no_sk;
        $tanggal_sk = $item->tanggal_sk;
        $masa_berlaku = NULL;
        $jenis_usaha = $item->jenis_usaha;
        $nama_usaha = $item->nama_usaha;
        $alamat_usaha = $item->alamat_usaha;
        $keterangan = $item->keterangan;
        $lat = NULL;
        $long = NULL;
        $no_permohonan = $item->id_iumk;
      }

      return [
        'source'=>$type,
        'kode'=>'IUMK',
        'nama'=>'Izin Usaha Mikro Kecil',
        'sk'=>$sk,
        'tanggal_sk'=>$tanggal_sk,
        'masa_berlaku'=>$masa_berlaku,
        'jenis_usaha'=>$jenis_usaha,
        'nama_usaha'=>$nama_usaha,
        'alamat_usaha'=>$alamat_usaha,
        'keterangan'=>$keterangan,
        'lat'=>$lat,
        'long'=>$long,
        '_key'=>$no_permohonan,
      ];
    });

    return isset($result) ? $result : collect([]);
  }
}
