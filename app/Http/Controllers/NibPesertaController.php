<?php

namespace App\Http\Controllers;

use App\Models\PesertaPerizinan;
use App\Models\PesertaTahapan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NibPesertaController extends Controller
{
  /**
   * Use trait
   */
  protected $db;
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    // $this->tahun = $tahun;
    $this->db = DB::connection('oracle');
  }

  /**
   * Do updating if exist or insert when not exist
   *
   * @param String $tablename
   * @param Array $value
   * @return mixed
   */

  public function updateOrInsertTahapan($request)
  {
   /*  
    $insert_tahapan = PesertaTahapan::firstOrNew(
      [
        'peserta_id' => $request['peserta_id'],
        'peserta_kelompok_sasaran_id' => $request['peserta_kelompok_sasaran'],
        'tahapan_id' => 7
      ]
    );

    $insert_tahapan->status_verifikasi = 'verifikasi_diterima'; 
    $insert_tahapan->tgl_verifikasi = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
    $insert_tahapan->status_validasi = 'validasi_diterima'; 
    $insert_tahapan->tgl_validasi = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
    $insert_tahapan->active = 'false'; 
    $insert_tahapan->status = 'tervalidasi'; 
    $insert_tahapan->selesai = 'true'; 
    $insert_tahapan->updated_at = \Carbon\Carbon::now(); 
    $insert_tahapan->save();

    if ($insert_tahapan->exists) {
      // user already exists and was pulled from database.
      $status = 'Updated';
    } else {
        // user created from 'new'; does not exist in database.
      $status = 'Inserted';  
    }
  
     return $status; 
   */ 
    
    $data = [];
    try {
      $match= [
        'peserta_id' => $request['peserta_id'],
        'peserta_kelompok_sasaran_id' => $request['peserta_kelompok_sasaran'],
        'tahapan_id' => 7,
      ];
      $data = [
        'status_verifikasi' => 'verifikasi_diterima',
        'tgl_verifikasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        'status_validasi' => 'validasi_diterima',
        'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        'active' => false,
        'status' => 'tervalidasi',
        'selesai' => true,
        'updated_at' => \Carbon\Carbon::now()
      ];
      return $this->db->table('peserta_tahapan')
      ->updateOrInsert($match, $data);
      // dd($match);
    } catch (\Throwable $th) {
      //throw $th;
      Log::error($th->getMessage(), $data);
      // dd($data);
      return false;
    }
   
  }

  public function updateOrInsertPeserta($request)
  {
    // dd($request);

    $insertPeserta = PesertaPerizinan::firstOrNew(
      [
        'nik' => $request['nik'],
        'jenis_perizinan_id' => 12,
        'nomor' => $request['nomor'],
        'no_permohonan' => $request['no_permohonan']
      ]
    );
    $insertPeserta->nik = $request['nik']; 
    $insertPeserta->peserta_id = $request['peserta_id']; 
    $insertPeserta->peserta_kelompok_sasaran_id = $request['peserta_kelompok_sasaran']; 
    $insertPeserta->jenis_perizinan_id = '12';
    $insertPeserta->status = 'terverifikasi';
    $insertPeserta->peserta_id = $request['peserta_id']; 
    $insertPeserta->nomor = $request['nomor']; 
    $insertPeserta->no_permohonan = $request['no_permohonan']; 
    $insertPeserta->nama_usaha = $request['nama_usaha'];
    $insertPeserta->alamat_usaha = substr($request['alamat_usaha'],0,185); 
    $insertPeserta->keterangan = implode(' - ', [$request['uraian_jenis_perusahaan'],$request['uraian_resiko_proyek'],$request['uraian_skala_usaha']]);
    $insertPeserta->tanggal_sk = substr($request['tanggal_sk'],-4) . '-01-01';
    $insertPeserta->masa_berlaku =  null; 
    $insertPeserta->lat =  $request['lat']; 
    $insertPeserta->long =  $request['long']; 
    $insertPeserta->jenis_usaha =  $request['jenis_usaha']; 
    $insertPeserta->kode_kbli =  $request['kode_kbli']; 
    $insertPeserta->created_at =  \Carbon\Carbon::now(); 
    $insertPeserta->updated_at =  \Carbon\Carbon::now(); 
    $insertPeserta->save();

  // dd($insertPeserta);

  if ($insertPeserta->exists) {
    // user already exists and was pulled from database.
    $status = 'Updated';
  } else {
      // user created from 'new'; does not exist in database.
    $status = 'Inserted';  
  }

   return $status; 
   /*
    $data = [];
    try {
      $match = [
        'nik' => $request['nik'],
        'jenis_perizinan_id' => 12,
        'nomor' => $request['nomor'],
        'no_permohonan' => $request['no_permohonan']
      ];
      $data = [
        'nik' => $request['nik'],
        'jenis_perizinan_id' => 12,
        'peserta_id' => $request['peserta_id'],
        'peserta_kelompok_sasaran_id' => $request['peserta_kelompok_sasaran'],
        'nama_usaha' => $request['nama_usaha'],
        'alamat_usaha' => $request['alamat_usaha'],
        'nomor' => $request['nomor'],
        // 'status' => $request['status'],
        'status' => 'terverifikasi',
        'keterangan' => implode(', ', [
          $request['uraian_jenis_perusahaan'],
          $request['uraian_resiko_proyek'],
          $request['uraian_skala_usaha']
        ]),
        'tanggal_sk' => $request['tanggal_sk'] . '-01-01',  // tgl_sk hanya tersedia tahun
        'masa_berlaku' => null,
        'lat' => $request['lat'],
        'long' => $request['long'],
        'no_permohonan' => $request['no_permohonan'],
        'jenis_usaha' => $request['jenis_usaha'],
        'kode_kbli' => $request['kode_kbli'],
        'created_at' => \Carbon\Carbon::now(),
        'updated_at' => \Carbon\Carbon::now()

      ];
      
    dd($data);
    $insertPeserta = PesertaPerizinan::firstOrNew($match, $data);
    $insertPeserta->save();
    return $insertPeserta;
    
     // return $status;
    } catch (\Exception $e) {
      Log::error($e->getMessage(), $data);
      // dd($data);
      return false;
     // $status = false;
    }
   */
  }

}
