<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\BackendController;
use App\Models\DashboardPesertaHalal;
// use App\Repositories\Contracts\DashboardPesertaHalalRepository;
use App\Utils\RequestSearchQuery;
 use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class DashboardPesertaHalalController extends BackendController
{
  protected $dashboard_peserta_halal;

  public function __construct(DashboardPesertaHalal $dashboard_peserta_halal)
  {
    $this->dashboard_peserta_halal = $dashboard_peserta_halal;
  }

  public function search(Request $request)
  {
    if ($request->get('exportData')) {
      $query = $this->dashboard_peserta_halal->query()
        ->select([
          'nama_pu',
          'alamat_pu',
          'kota_pu',
          'prov_pu',
          'nama_pj',
          'no_kontak_pj',
          'merk_dagang',
          'no_sertifikat',
          'tgl_sertifikat',
          'nib',
          'nib_jakpreneur',
          'nama_jenis_produk',
          'nama_skala_usaha'
         ]);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'nama_pu',
          'alamat_pu',
          'kota_pu',
          'prov_pu',
          'nama_pj',
          'no_kontak_pj',
          'merk_dagang',
          'no_sertifikat',
          'tgl_sertifikat',
          'nib',
          'nib_jakpreneur',
          'nama_jenis_produk',
          'nama_skala_usaha'
      ]);

      $mapping = function ($row) {
        return [
          'nama_pu' => $row->nama_pu,  //add space to make it format as string so not rounded 15 digit limit on excel
          'alamat_pu' => $row->alamat_pu,
          'kota_pu' => $row->kota_pu,
          'prov_pu' => $row->prov_pu,
          'nama_pj' => $row->nama_pj,
          'no_kontak_pj' => $row->no_kontak_pj,
          'merk_dagang' => $row->merk_dagang,
          'no_sertifikat' => $row->no_sertifikat,
          'tgl_sertifikat' => $row->tgl_sertifikat,
          'nib' => $row->nib,
          'nib_jakpreneur' => $row->nib_jakpreneur,
          'nama_jenis_produk' => $row->nama_jenis_produk,
          'nama_skala_usaha' => $row->nama_skala_usaha,
        ];
      };
      $formats =         [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
        'D' => NumberFormat::FORMAT_TEXT,
        'E' => NumberFormat::FORMAT_TEXT,
        'F' => NumberFormat::FORMAT_TEXT,
        'G' => NumberFormat::FORMAT_TEXT,
        'H' => NumberFormat::FORMAT_TEXT,
        'I' => NumberFormat::FORMAT_DATE_DATETIME,
        'J' => NumberFormat::FORMAT_TEXT,
        'K' => NumberFormat::FORMAT_TEXT,
        'L' => NumberFormat::FORMAT_TEXT,
        'M' => NumberFormat::FORMAT_TEXT,
      ];

      // export($columns, $headings, $fileName, $formats=[],$mapping=false)
      return $requestSearchQuery->export(
        [
            'nama_pu',
            'alamat_pu',
            'kota_pu',
            'prov_pu',
            'nama_pj',
            'no_kontak_pj',
            'merk_dagang',
            'no_sertifikat',
            'tgl_sertifikat',
            'nib',
            'nib_jakpreneur',
            'nama_jenis_produk',
            'nama_skala_usaha',
        ],
        [
            'NAMA PU',
            'ALAMAT PU',
            'KOTA PU',
            'PROV PU',
            'NAMA PJ',
            'NO KONTAK PJ',
            'MERK DAGANG',
            'NO SERTIFIKAT',
            'TGL SERTIFIKAT',
            'NIB',
            'NIB JAKPRENER',
            'NAMA JENIS USAHA',
            'SKALA USAHA',
        ],
        'dashboard_peserta_halal',
        $formats,
        $mapping
      );
    }

    $query = $this->dashboard_peserta_halal->query()
      ->select([
          'id',
          'nama_pu',
          'alamat_pu',
          'kota_pu',
          'prov_pu',
          'nama_pj',
          'no_kontak_pj',
          'merk_dagang',
          'no_sertifikat',
          'tgl_sertifikat',
          'nib',
          'nib_jakpreneur',
          'nama_jenis_produk',
          'nama_skala_usaha'
      ]);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'id',
        'nama_pu',
        'alamat_pu',
        'kota_pu',
        'prov_pu',
        'nama_pj',
        'no_kontak_pj',
        'merk_dagang',
        'no_sertifikat',
        'tgl_sertifikat',
        'nib',
        'nib_jakpreneur',
        'nama_jenis_produk',
        'nama_skala_usaha'
    ]);

    return $requestSearchQuery->result([
      'id',
      'nama_pu',
      'alamat_pu',
      'kota_pu',
      'prov_pu',
      'nama_pj',
      'no_kontak_pj',
      'merk_dagang',
      'no_sertifikat',
      'tgl_sertifikat',
      'nib',
      'nib_jakpreneur',
      'nama_jenis_produk',
      'nama_skala_usaha'
    ]);
  }

  public function exist(Request $request)
  {
    $ada = User::query()->where('username', $request->nrk)->first();
    return $ada ? ['status' => true] : ['status' => false];
  }

  public function show(DashboardPesertaHalal $dashboard_peserta_halal)
  {
    return $dashboard_peserta_halal;
  }



}