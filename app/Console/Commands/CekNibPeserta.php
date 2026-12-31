<?php

namespace App\Console\Commands;

use App\Http\Controllers\NibPesertaController;
//use App\Traits\HasStatistic;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class CekNibPeserta
 *
 * @category Console_Command
 * @package  App\Console\Commands
 */

class CekNibPeserta extends Command
{
 // use HasStatistic;
  /**
   * Ini Nama Console
   *
   * @var string
   */

  protected $signature =  'nibpeserta:run';

  /**
   * Ini deskripsi perintah console.
   *
   * @var string
   */
  protected $description = 'Melakukan pengecekan NIB peserta ';

  /**
   * Execute perintah console
   *
   * @return mixed
   */

  public function handle()
  {
  //  $this->statistic_start();

    $this->runProcess();

    // finish and print statistic
  //  $this->statistic_finish(true);

  }

  /**
   * Running semua proses
   *
   * @return mixed
   */

   protected function runProcess()
   {
     $this->fetchingData();
   }

   /**
    * Get Fetching Data
    *
    * @return mixed
    */

    protected function fetchingData()
    {
      $this->info('= Start Fetching Data Peserta Have NIB =');
      $this->info('+         Counting rows data           +');
      $haveNib = $this->getHaveNib();

      $count = count($haveNib);
   //   dd($count);
      $this->info('        Peserta Have NIB : '. $count);

      $input_count = 0;
      $update_count = 0;
      foreach ($haveNib as $key => $value) {

        $nik = $value->nik;
        
        $data = array_change_key_case((array) $value);
        $NibPesertaController = new NibPesertaController();

        $input_status = $NibPesertaController->updateOrInsertPeserta($data);
        if($input_status == 'Inserted'){
          $input_count = $input_count + 1;
        }else{
          $update_count = $update_count + 1;
        }
        $NibPesertaController->updateOrInsertTahapan($data);
      
        
        $this->info('processing no '.$key.' : ' . $value->nik. ' -> '.$input_status);
        $key = $key + 1;

       // echo progress_bar(($key + 1), $count, 'default');
      }
      echo PHP_EOL;
      $this->info('finish '.$input_count.' Inserted, '.$update_count.' Updated');
    }

  public function getHaveNib()
  {
    $peserta = DB::connection('oracle')->table('ptsp_perizinan_nib')
    ->select([
      'ptsp_perizinan_nib.id',
      'profil_peserta.id AS peserta_id',
    //  'peserta_tahapan.tahapan_id',
      'peserta_kelompok_sasaran.id AS peserta_kelompok_sasaran',
      'ptsp_perizinan_nib.nama_perusahaan as nama_usaha',
      'ptsp_perizinan_nib.alamat_usaha',
      'ptsp_perizinan_nib.nib AS nomor',
      'ptsp_perizinan_nib.nik',
      'ptsp_perizinan_nib.tahun AS tanggal_sk',
      'ptsp_perizinan_nib.status',
      'ptsp_perizinan_nib.uraian_jenis_perusahaan',
      'ptsp_perizinan_nib.uraian_resiko_proyek',
      'ptsp_perizinan_nib.uraian_skala_usaha',
      'ptsp_perizinan_nib.latitude AS Lat',
      'ptsp_perizinan_nib.longitude AS Long',
      'ptsp_perizinan_nib.id_proyek AS No_Permohonan',
      'ptsp_perizinan_nib.judul_kbli AS jenis_usaha',
      'ptsp_perizinan_nib.kbli AS kode_kbli'
    ])
      ->join('profil_peserta', function ($join) {
        $join->on('profil_peserta.nik', '=', 'ptsp_perizinan_nib.nik');
      })
      ->join('peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
     /* 
      ->join('peserta_tahapan', function ($join){
        $join->on('peserta_tahapan.peserta_id', '=', 'profil_peserta.id');
      })
     */ 
      ->orderBy('ptsp_perizinan_nib.id', 'ASC')
      ->groupBy(
      'ptsp_perizinan_nib.id',
      'profil_peserta.id',
    //  'peserta_tahapan.tahapan_id',
      'peserta_kelompok_sasaran.id',
      'ptsp_perizinan_nib.nama_perusahaan',
      'ptsp_perizinan_nib.alamat_usaha',
      'ptsp_perizinan_nib.nib',
      'ptsp_perizinan_nib.nik',
      'ptsp_perizinan_nib.status',
      'ptsp_perizinan_nib.uraian_jenis_perusahaan',
      'ptsp_perizinan_nib.uraian_resiko_proyek',
      'ptsp_perizinan_nib.uraian_skala_usaha',
      'ptsp_perizinan_nib.tahun',
      'ptsp_perizinan_nib.latitude',
      'ptsp_perizinan_nib.longitude',
      'ptsp_perizinan_nib.id_proyek',
      'ptsp_perizinan_nib.judul_kbli',
      'ptsp_perizinan_nib.kbli'
      )
   
      ->skip(290636)
      ->take(10000);
     //  dd(getQueries($peserta));  
    $peserta = $peserta->get();

    return $peserta;
  }

}
?>
