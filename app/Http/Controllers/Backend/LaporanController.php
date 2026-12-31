<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Repositories\LaporanRepository;
use App\Utils\RequestSearchQueryCustom;
use App\Models\Skpd;

class LaporanController extends BackendController
{
  /**
   * @var LaporanRepository
   */
  protected $laporan;

  /**
   * Create a new controller instance.
   *
   * @param \App\Repositories\LaporanRepository $laporan
   */
  public function __construct(LaporanRepository $laporan)
  {
    $this->laporan = $laporan;
  }

  public function byWilayah(Request $request)
  {
    if($request->input()){
      $data = $this->laporan->LaporanByWilayah($request);
      $requestSearchQuery = new RequestSearchQueryCustom($request, $data);

      return $requestSearchQuery->export([
        'lokasi',
        'jumlah',
      ],
      [
        'Kecamatan',
        'Tahapan',
        'Jumlah Peserta',
      ],
        'laporan_peserta_by_wilayah');
    }
  }

  public function byPelatihan(Request $request)
  {
    if($request->input()){
      $data = $this->laporan->laporanByPelatihan($request);
      $requestSearchQuery = new RequestSearchQueryCustom($request, $data);

      return $requestSearchQuery->export([
        'kode_skpd',
        'skpd',
        'pelatihan',
        'angkatan',
        'jumlah',
      ],
      [
        'Kode SKPD',
        'Nama SKPD',
        'Pelatihan',
        'Angkatan',
        'Jumlah Peserta',
      ],
        'laporan_peserta_by_pelatihan');
    }
  }

  public function byFilter(Request $request)
  {
    $data = $this->laporan->laporanFilter($request);
    $requestSearchQuery = new RequestSearchQueryCustom($request, $data);

    $jenis = $request->input('jenis');
    if($jenis=='tahapan'){
      $header= ['Kode SKPD','Nama SKPD', 'Tahapan','Jumlah Peserta',];
    }
    else if($jenis == 'harapan_bergabung'){
      $header= ['Kode SKPD','Nama SKPD','Kelompok Sasaran','Jumlah Peserta'];
    }
    else if($jenis == 'gender'){
      $header= ['Kode SKPD','Nama SKPD','Jenis Kelamin','Jumlah Peserta'];
    }
    else if($jenis == 'pendamping'){
      $header= ['Kode SKPD','Nama SKPD','IDPHL', 'Nama Pendamping','Jumlah Peserta'];
    }
    else if($jenis == 'kasatpel'){
      $header= ['Kode SKPD','Nama SKPD','NRK', 'Nama Kasatpel','Jumlah Peserta'];
    }
    else {
      $header= ['Kode SKPD', 'Nama SKPD','Jenis Kelamin','Kelompok Sasaran','Tahapan','Jumlah Peserta'];
    }

    return $requestSearchQuery->export([
      'lokasi',
      'jumlah',
    ],
    $header,
      'laporan_peserta_by_'.$jenis);
  //  return response()->json($data);
  }

  public function searchSKPD(Request $request)
  {
    $query = $request->get('q');
    $cari = Skpd::with('sudinSkpd')->limit(105)->whereNotNull('id_induk')->get();
    // $cari = \DB::table('ref_skpd as a')
    // ->leftJoin(\DB::raw("( SELECT id_induk FROM ref_skpd WHERE id_induk != 0 ) AS b"), 'a.id_induk', '=', 'b.id_induk')
    // ->whereNotNull('a.id_induk')
    // // ->where("a.kode", 'like', "%$query%")
    // // ->orWhere("a.nama", 'like', "%$query%")
    // ->groupBy('a.kode')->get();

    // dd($cari);
    return [
      'items' => $cari,
    ];
  }


  public function reportPendaftaran(Request $request) {
    $data = $this->laporan->reportPendaftaran($request);
    return $this->exportExcel(
      $data,
      'berita_acara_pendaftaran_form_1'
    );
  }

  public function reportRincianTerdaftar(Request $request) {
    $data = $this->laporan->reportRincianTerdaftar($request);
    return $this->exportExcel(
      $data,
      'rincian_peserta_terdaftar_form_2'
    );
  }

  public function reportPelatihan(Request $request) {
    $data = $this->laporan->reportPelatihan($request);
    return $this->exportExcel(
      $data,
      'berita_acara_pelatihan_form_3'
    );
  }

  public function reportRincianPelatihan(Request $request)
  {
    $data = $this->laporan->reportRincianPelatihan($request);
    return $this->exportExcel(
      $data,
      'rincian_peserta_pelatihan_form_4'
    );
  }

  public function reportPendampingan (Request $request)
  {
    $data = $this->laporan->reportPendampingan($request);
    return $this->exportExcel(
      $data,
      'berita_acara_pendampingan_form_5'
    );
  }

  public function reportRincianPendampingan(Request $request)
  {
    $data = $this->laporan->reportRincianPendampingan($request);
    return $this->exportExcel(
      $data,
      'rincian_peserta_pendampingan_form_6'
    );
  }

  public function reportPerizinan(Request $request)
  {
    $data = $this->laporan->reportPerizinan($request);
    return $this->exportExcel(
      $data,
      'berita_acara_perizinan_form_7'
    );
  }

  public function reportRincianPerizinan(Request $request)
  {
    $data = $this->laporan->reportRincianPerizinan($request);
    return $this->exportExcel(
      $data,
      'rincian_peserta_perizinan_form_8'
    );
  }

  public function reportPemasaran(Request $request)
  {
    $data = $this->laporan->reportPemasaran($request);
    return $this->exportExcel(
      $data,
      'berita_acara_pemasaran_form_9'
    );
  }

  public function reportRincianPemasaran(Request $request)
  {
    $data = $this->laporan->reportRincianPemasaran($request);
    return $this->exportExcel(
      $data,
      'rincian_peserta_pemasaran_form_10'
    );
  }

  public function reportPelaporanKeuangan(Request $request)
  {
    $data = $this->laporan->reportPelaporanKeuangan($request);
    return $this->exportExcel(
      $data,
      'berita_acara_pelaporan_keuangan_form_11'
    );
  }

  public function reportRincianPelaporanKeuangan(Request $request)
  {
    $data = $this->laporan->reportRincianPelaporanKeuangan($request);
    return $this->exportExcel(
      $data,
      'rincian_peserta_pelaporan_keuangan_form_12'
    );
  }

  public function reportPemodalan(Request $request)
  {
    $data = $this->laporan->reportPemodalan($request);
    return $this->exportExcel(
      $data,
      'berita_acara_pemodalan_form_13'
    );
  }

  public function reportRincianPemodalan(Request $request)
  {
    $data = $this->laporan->reportRincianPemodalan($request);
    return $this->exportExcel(
      $data,
      'rincian_peserta_pemodalan_form_14'
    );
  }

  public function reportPindahSkpd(Request $request)
  {
    $data = $this->laporan->reportPindahSkpd($request);
    return $this->exportExcel(
      $data,
      'berita_acara_pindah_skpd_form_15'
    );
  }

  public function reportRincianPindahSkpd(Request $request)
  {
    $data = $this->laporan->reportRincianPindahSkpd($request);
    return $this->exportExcel(
      $data,
      'rincian_peserta_pindah_skpd_form_16'
    );
  }
}
