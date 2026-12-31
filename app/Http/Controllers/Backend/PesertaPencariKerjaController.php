<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Models\PesertaPencariKerja;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PesertaPencariKerjaRepository;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PesertaPencariKerjaController extends BackendController
{
  protected $peserta;

  public function __construct(PesertaPencariKerjaRepository $peserta)
  {
    $this->peserta = $peserta;
  }

  public function show(PesertaPencariKerja $peserta)
  {
    return $peserta;
  }

  public function search(Request $request)
  {
    if ($request->has('column')) {
      if ($request->column == 'nama_skpd') $request->merge(['column' => 'ref_skpd.nama']);
      if ($request->column == 'nama_kelompok_sasaran') $request->merge(['column' => 'ref_kelompok_sasaran.nama']);
      if ($request->column == 'nama_tahapan') $request->merge(['column' => 'ref_tahapan.nama']);
    }

    if ($request->get('exportData')) {
      $query = $this->peserta->query()
        ->select([
          'peserta_pencari_kerja.id',
          'peserta_pencari_kerja.nik',
          'ref_skpd.nama as nama_skpd',
          'ref_kelompok_sasaran.nama as nama_kelompok_sasaran',
          'ref_tahapan.nama as nama_tahapan',
          'peserta_pencari_kerja.nama',
          'peserta_pencari_kerja.email',
          'peserta_pencari_kerja.ponsel',
        ])
        ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pencari_kerja.kode_skpd')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pencari_kerja.kelompok_sasaran_id')
        ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pencari_kerja.urutan_tahapan');

      if ((auth()->user()->isAdminSkpd() || auth()->user()->isKasatpel()) && !auth()->user()->isAdminUmkm()) {
        $skpd = optional(auth()->user()->profil)->skpd;
        $query = $query->where('peserta_pencari_kerja.kode_skpd', optional($skpd)->kode);
      }

      $query = $query->orderBy('peserta_pencari_kerja.kode_skpd', 'asc')->orderBy('peserta_pencari_kerja.nama', 'asc');

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'peserta_pencari_kerja.nama',
        'peserta_pencari_kerja.nik',
        'peserta_pencari_kerja.email',
        'peserta_pencari_kerja.ponsel',
        'peserta_pencari_kerja.nama_kab',
        'peserta_pencari_kerja.nama_kec',
        'peserta_pencari_kerja.nama_kel',
        'ref_skpd.nama',
        'ref_kelompok_sasaran.nama',
        'ref_tahapan.nama',
      ]);

      $mapping = function ($row) {
        return [
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'nik' => "" . $row->nik . " ",
          'email' => $row->email,
          'ponsel' => $row->ponsel . " ",
          'nama_kab' => $row->nama_kab,
          'nama_kec' => $row->nama_kec,
          'nama_kel' => $row->nama_kel,
          'nama_skpd' => $row->nama_skpd,
          'nama_kelompok_sasaran' => $row->nama_kelompok_sasaran,
          'nama_tahapan' => $row->nama_tahapan,
        ];
      };

      $formats =         [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
        'D' => NumberFormat::FORMAT_TEXT,
        'F' => NumberFormat::FORMAT_TEXT,
      ];

      return $requestSearchQuery->export(
        [
          'nama',
          'nik',
          'email',
          'ponsel',
          'nama_kab',
          'nama_kec',
          'nama_kel',
          'nama_skpd',
          'nama_kelompok_sasaran',
          'nama_tahapan',
        ],
        [
          'Nama Lengkap',
          'NIK',
          'Email',
          'Ponsel',
          'Kodya',
          'Kecamatan',
          'Kelurahan',
          'SKPD',
          'Kelompok Sasaran',
          'Status Tahapan',
        ],
        'peserta_prapkt',
        $formats,
        $mapping
      );
    }

    $query = $this->peserta->query()
      ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pencari_kerja.kode_skpd')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pencari_kerja.kelompok_sasaran_id')
      ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pencari_kerja.urutan_tahapan');

    if ((auth()->user()->isAdminSkpd() || auth()->user()->isKasatpel()) && !auth()->user()->isAdminUmkm()) {
      $skpd = optional(auth()->user()->profil)->skpd;
      $query = $query->where('peserta_pencari_kerja.kode_skpd', optional($skpd)->kode);
    }

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'peserta_pencari_kerja.nama',
      'peserta_pencari_kerja.nik',
      'peserta_pencari_kerja.email',
      'peserta_pencari_kerja.ponsel',
      'peserta_pencari_kerja.nama_kab',
      'peserta_pencari_kerja.nama_kec',
      'peserta_pencari_kerja.nama_kel',
      'ref_skpd.nama',
      'ref_kelompok_sasaran.nama',
      'ref_tahapan.nama',
    ]);

    return $requestSearchQuery->result([
      'peserta_pencari_kerja.*',
    ]);
  }
}
