<?php

use Illuminate\Database\Seeder;

class JenisUsahaSkpdPengampu extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    private function data(){
      return '{
        "Sheet2": [
            {
                "Kode KBLI": "10792",
                "PPKUKM": "V",
                "KPKP": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "10590",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10614",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10710",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10761",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10793",
                "PPKUKM": "V",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10794",
                "PPKUKM": "V",
                "KPKP": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "10796",
                "PPKUKM": "V",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10799",
                "PPKUKM": "V",
                "KPKP": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "14131",
                "PPKUKM": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "14132",
                "PPKUKM": "V"
            },
            {
                "Kode KBLI": "47112",
                "PPKUKM": "V",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "47112",
                "PPKUKM": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "47192",
                "PPKUKM": "V",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "47595",
                "PPKUKM": "V"
            },
            {
                "Kode KBLI": "47640",
                "PPKUKM": "V"
            },
            {
                "Kode KBLI": "47782",
                "PPKUKM": "V"
            },
            {
                "Kode KBLI": "47783",
                "PPKUKM": "V"
            },
            {
                "Kode KBLI": "47784",
                "PPKUKM": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "47785",
                "PPKUKM": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "56101",
                "PPKUKM": "V",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "56102",
                "PPKUKM": "V",
                "KPKP": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "56103",
                "PPKUKM": "V",
                "KPKP": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "56104",
                "PPKUKM": "V",
                "KPKP": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "56109",
                "PPKUKM": "V",
                "KPKP": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "56210",
                "PPKUKM": "V",
                "KPKP": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "56303",
                "PPKUKM": "V",
                "KPKP": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "56304",
                "PPKUKM": "V",
                "KPKP": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "56305",
                "PPKUKM": "V",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "56306",
                "PPKUKM": "V",
                "KPKP": "V",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "95120"
            },
            {
                "Kode KBLI": "95220",
                "Sosial": "V"
            },
            {
                "Kode KBLI": "96112"
            },
            {
                "Kode KBLI": "96200"
            },
            {
                "Kode KBLI": "01301",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10313",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10330",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10391",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10392",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10732",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10740",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10763",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "10772",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "11040",
                "KPKP": "V"
            },
            {
                "Kode KBLI": "47781",
                "PPKUKM": "V"
            }
        ]
    }';
    }
    public function run()
    {
      //convert string json to array

      $data = json_decode($this->data(), true);
      foreach($data['Sheet2'] as $val => $tes){
        $kode = '';
        $ppkukm= '';
        $kpkp = '';
        $sosial = '';
          foreach($tes as $column => $value){
              if($column == 'Kode KBLI'){
                  $kode = $value;
              }
              if($column == 'PPKUKM'){
                  $ppkukm = $value;
              }
              if($column == 'KPKP'){
                  $kpkp = $value;
              }
              if($column == 'Sosial'){
                  $sosial = $value;
              }
            } //end foreach

            if($ppkukm == 'V'){
                $id = $arrayId['PPKUKM'];
            }
            if($kpkp == 'V'){
                $id = $arrayId['KPKP'];
            }
            if($sosial == 'V'){
                $id = $arrayId['Sosial'];
            }
            //get ID from ref kbli
            $row = DB::table('jenis_usaha_kbli')->where('kode_kbli','LIKE','%'.$kode.'%')->select('id')->first();
            if(!empty($row)){
              $jenisUsahaKbli = $row->id;
              $skpdId = $id;
              //insert to jenis_usaha_skpd_pengampu
              DB::table('jenis_usaha_skpd_pengampu')->insert([
                'jenis_usaha_kbli_id' => $jenisUsahaKbli,
                'skpd_id' => $skpdId,
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
              ]);
            }
      }
    }
}
