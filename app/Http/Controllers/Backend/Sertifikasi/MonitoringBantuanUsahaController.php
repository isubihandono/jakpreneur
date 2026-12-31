<?php

namespace App\Http\Controllers\Backend\Sertifikasi;

use App\Http\Resources\MonitoringBantuanUsahaInfoResource;
use App\Models\PenilaianMonitoring;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\MonitoringFormResource;
use App\Models\bantuanUsaha;
use App\Models\MonitoringBantuanUsaha;
use App\Models\PesertaBantuanUsaha;
use App\Models\refPertanyaanFasilitas;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use PhpParser\Node\Stmt\TryCatch;

class MonitoringBantuanUsahaController extends BackendController
{
  /**
   * this get peserta bantuan usaha
   *
   * @param $kode_bantuan
   * @param $kode_barang
   *
   **/
  public function peserta($kode_bantuan, $kode_barang, Request $request)
  {
    $this->authorize('Manage Monitoring Bantuan Usaha');

    $bantuan = bantuanUsaha::where('kode_bantuan_usaha', $kode_bantuan)->first();

    if (empty($bantuan)) {
      return $this->redirectResponse($request,
        'Error! data yang anda masukan tidak valid!', 'error', 'valid'
      );
    }

    $query = PesertaBantuanUsaha::select([
      'peserta_bantuan_usahas.id',
      'peserta_bantuan_usahas.bantuan_usaha_id',
      'peserta_bantuan_usahas.nik',
      'peserta_bantuan_usahas.kk',
      'peserta_bantuan_usahas.nama',
      'peserta_bantuan_usahas.ponsel',
      'peserta_bantuan_usahas.nama_usaha',
      'peserta_bantuan_usahas.jenis_usaha',
      'peserta_bantuan_usahas.kode_barang',
    ])
    ->join('ref_bantuan_usaha', 'peserta_bantuan_usahas.bantuan_usaha_id', '=', 'ref_bantuan_usaha.id')
    ->join('ref_general', 'ref_bantuan_usaha.jenis_barang', '=', 'ref_general.id')
    ->join('ref_skpd', 'ref_bantuan_usaha.nama_penyelenggara', '=', 'ref_skpd.kode')
    ->join('ref_pelatihan', 'ref_bantuan_usaha.nama_pelatihan', '=', 'ref_pelatihan.id')
    ->join('users', 'users.username', '=', 'peserta_bantuan_usahas.nik')
    ->join('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id')
    ->where('peserta_bantuan_usahas.bantuan_usaha_id', $bantuan->id)
    ->where('peserta_bantuan_usahas.kode_barang', $kode_barang)
    ->groupBy(
      'peserta_bantuan_usahas.id',
      'peserta_bantuan_usahas.bantuan_usaha_id',
      'peserta_bantuan_usahas.nik',
      'peserta_bantuan_usahas.kk',
      'peserta_bantuan_usahas.nama',
      'peserta_bantuan_usahas.ponsel',
      'peserta_bantuan_usahas.nama_usaha',
      'peserta_bantuan_usahas.jenis_usaha',
      'peserta_bantuan_usahas.kode_barang'
    )->get();

    $result = collect($query);
    return MonitoringFormResource::collection($result);

  }

   /**
    * Summary of getPertanyaan
    * @return void
    *
    */

  public function getPertanyaan()
  {
    $pertanyaan = refPertanyaanFasilitas::select([
      'ref_pertanyaan_fasilitas.id',
      'ref_pertanyaan_fasilitas.pertanyaan',
      'ref_pertanyaan_fasilitas.kategori',
      'ref_pertanyaan_fasilitas.jenis_jawaban',
      'ref_pertanyaan_fasilitas.pilihan',
      'ref_pertanyaan_fasilitas.is_catatan',
    ])
    ->where('kategori', 491)->whereRaw("id != 44")->get();

    $result = $pertanyaan->map(function($row){
      return [
        'id' => $row->id,
        'kategori' => $row->kategori,
        'pertanyaan' =>  $row->pertanyaan,
        'jenis_jawaban' => $row->jenis_jawaban,
        'is_catatan' => $row->is_catatan,
        'opsiJawaban' => explode(",",$row->pilihan)

      ];
    });

      return $result;
  }

  public function getPertanyaanBarang()
  {
    $pertanyaan = refPertanyaanFasilitas::select([
      'ref_pertanyaan_fasilitas.id',
      'ref_pertanyaan_fasilitas.pertanyaan',
      'ref_pertanyaan_fasilitas.kategori',
      'ref_pertanyaan_fasilitas.pilihan',
    ])
    ->where('id', 44)->get();
    $result = $pertanyaan->map(function($row){
      return explode(",",$row->pilihan);
    })
    ->collapse();

      return $result;
  }

   /**
    * Summary of prosesMonitoring
    * @param  $slug_path
    * @param Request $request
    *
    */

  public function prosesMonitoring($slug_path, Request $request)
  {

    $this->authorize('Manage Monitoring Bantuan Usaha');

    $bantuan = PesertaBantuanUsaha::findBySlug($slug_path);
    $forms = $request[0];
    $jawaban = $request[1];
    $catatan = $request[2];
    $file = $request->file('image_hasil_monitoring');
    $user = optional(auth()->user()->profil);
    $hasil_monitoring = collect($jawaban)->map(function ($wk, $key) use ($catatan, $jawaban) {
      return [
        'jawaban' => isset($jawaban[$key]) ? $jawaban[$key] : null,
        'catatan' => isset($catatan[$key]) ? $catatan[$key] : null,
      ];
      });

    try {
      DB::beginTransaction();

    $monitoring = MonitoringBantuanUsaha::create([
      'bantuan_usaha_id' => $bantuan->bantuan_usaha_id,
      'peserta_bantuan_usaha_id' => $bantuan->id,
      'nama_petugas' => $forms['nama_petugas'],
      'ponsel_petugas' => $forms['ponsel_petugas'],
      'unit_kerja' => $forms['unit_kerja'],
      'gelombang_monitoring' => $forms['gelombang_monitoring'],
      'tanggal_kunjungan' => $forms['tanggal_kunjungan'],
      'jumlah' => $forms['jumlah'],
      'kode_barang' => $bantuan->kode_barang,
      'created_by' => $user->nrk
    ]);

    if ($file) {
        $monitoring->addMedia($file)->toMediaCollection('foto monitoring');
    }

    collect($hasil_monitoring->map(function ($hasil, $key) use ($bantuan, $monitoring, $user, $forms) {
      $penilaian = new PenilaianMonitoring;
      $data = [
        'monitoring_bantuan_usaha_id' => $monitoring->id,
        'ref_pertanyaan_fasilitas_id' => $key,
        'hasil_monitoring' => $hasil['jawaban'],
        'catatan' => $hasil['catatan'],
      ];
      $penilaian = PenilaianMonitoring::create($data);
    }));

    DB::commit();
      $hasil = [
        'status' => 'success',
        'message' => 'Berhasil simpan hasil monitoring '
      ];
    } catch (\Throwable $th) {
      Log::error($th->getMessage());
      DB::rollBack();
      $hasil = [
        'status' => 'error',
        'message' => 'Error gagal simpan hasil monitoring',
      ];
    }
    return json_encode($hasil);
  }

  /**
   * Summary of searchMonitoring
   * @return void
   */

  public function searchMonitoring(Request $request)
  {

    $this->authorize('Manage Monitoring Bantuan Usaha');

    $user = optional(auth()->user()->profil);

    $query = MonitoringBantuanUsaha::select([
      'monitoring_bantuan_usaha.id',
      'monitoring_bantuan_usaha.bantuan_usaha_id',
      'monitoring_bantuan_usaha.peserta_bantuan_usaha_id',
      'monitoring_bantuan_usaha.nama_petugas',
      'monitoring_bantuan_usaha.ponsel_petugas',
      'monitoring_bantuan_usaha.unit_kerja',
      'monitoring_bantuan_usaha.gelombang_monitoring',
      'monitoring_bantuan_usaha.tanggal_kunjungan',
      'monitoring_bantuan_usaha.kode_barang',
      'monitoring_bantuan_usaha.jumlah',
      'monitoring_bantuan_usaha.created_by',
    ])
    ->leftJoin('ref_bantuan_usaha', 'monitoring_bantuan_usaha.bantuan_usaha_id', '=', 'ref_bantuan_usaha.id')
    ->leftJoin('ref_barang', 'ref_bantuan_usaha.id', '=', 'ref_barang.bantuan_usaha_id')
    ->join('ref_general', 'ref_bantuan_usaha.jenis_barang', '=', 'ref_general.id')
    ->join('peserta_bantuan_usahas', 'monitoring_bantuan_usaha.peserta_bantuan_usaha_id', '=', 'peserta_bantuan_usahas.id')
    ->join('users', 'users.username', '=', 'peserta_bantuan_usahas.nik')
    ->join('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id')

    ->where('monitoring_bantuan_usaha.created_by', $user->nrk)
    ->groupBy(
       'monitoring_bantuan_usaha.id',
        'monitoring_bantuan_usaha.bantuan_usaha_id',
      'monitoring_bantuan_usaha.peserta_bantuan_usaha_id',
        'monitoring_bantuan_usaha.nama_petugas',
        'monitoring_bantuan_usaha.ponsel_petugas',
        'monitoring_bantuan_usaha.unit_kerja',
        'monitoring_bantuan_usaha.gelombang_monitoring',
        'monitoring_bantuan_usaha.tanggal_kunjungan',
        'monitoring_bantuan_usaha.kode_barang',
        'monitoring_bantuan_usaha.jumlah',
        'monitoring_bantuan_usaha.created_by'
      )->get();

      $result = collect($query);
    // dd($result);

      return MonitoringBantuanUsahaInfoResource::collection($result);


  }

  public function checkPengajuanMonitoring(Request $request){
    $cekPengajuan = MonitoringBantuanUsaha::where('peserta_bantuan_usaha_id', $request->peserta_id)
    ->where('kode_barang', $request->kode_barang)
    ->where('gelombang_monitoring', $request->gelombang_monitoring)->first();

    if($cekPengajuan){
      return response()->json([
        "pengajuan" => false,
        "message" => "Peserta ini sudah mengisi monitoring pada gelombang $request->gelombang_monitoring"
      ]);
    }else{
      return response()->json([
        "pengajuan" => true
      ]);
    }
  }

}
