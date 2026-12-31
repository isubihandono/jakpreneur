<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\BackendController;
use App\Models\DataKurasi;
//use App\Models\User;
use App\Http\Resources\DataKurasiResource;
use App\Repositories\Contracts\DataKurasiRepository;
use App\Utils\RequestSearchQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class DataKurasiController extends BackendController
{
  protected $data_kurasi;

  public function __construct(DataKurasiRepository $data_kurasi)
  {
    $this->data_kurasi = $data_kurasi;
  }

  public function search(Request $request)
  {
    if ($request->get('exportData')) {
      $query = $this->data_kurasi->query()
        ->select([
          'nik',
          'nama',
          'tanggal_kurasi',
          'jenis_kelamin',
          'usia',
          'wilayah',
          'nama_produk',
          'kategori_produk',
          'jenis_produk',
          'mulai_usaha',
          'ponsel',
          'instagram',
          'penilaian',
          'rating',
          'catatatan',
          'nama_reaktivasi',
          'nama_komersil'
          //'pameran',
          // 'kualitas_produk'
          // 'active as profil_aktif'
        ]);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'nik',
        'nama',
        'tanggal_kurasi',
        'jenis_kelamin',
        'usia',
        'wilayah',
        'nama_produk',
        'kategori_produk',
        'jenis_produk',
        'mulai_usaha',
        'ponsel',
        'instagram',
        'penilaian',
        'rating',
        'catatatan',
        'nama_reaktivasi',
        'nama_komersil'
        // 'pameran'
        // 'kualitas_produk'
      ]);

      $mapping = function ($row) {
        return [
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'nik' => "" . $row->nik . " ",
          'tanggal_kurasi' => $row->tanggal_kurasi,
          'jenis_kelamin' => $row->jenis_kelamin,
          'usia' => $row->jenis_kelamin,
          'wilayah' => $row->wilayah,
          'nama_produk' => $row->nama_produk,
          'kategori_produk' => $row->kategori_produk,
          'jenis_produk' => $row->jenis_produk,
          'mulai_usaha' => $row->mulai_usaha,
          'ponsel' => $row->ponsel . " ",
          'instagram' => $row->instagram,
          'penilaian' => $row->penilaian,
          'rating' => $row->rating,
          'catatatan' => $row->catatatan,
          'nama_reaktivasi' => $row->nama_reaktivasi,
          'nama_komersil' => $row->nama_komersil,
          // 'pameran' => $row->pameran,
          // 'kualitas_produk' => $row->kualitas_produk,
          // 'profil_aktif' => $row->profil_aktif ? 'tidak' : 'ya',
        ];
      };
      $formats =         [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_DATE_DATETIME,
        'D' => NumberFormat::FORMAT_TEXT,
        'E' => NumberFormat::FORMAT_TEXT,
        'F' => NumberFormat::FORMAT_TEXT,
        'G' => NumberFormat::FORMAT_TEXT,
        'H' => NumberFormat::FORMAT_TEXT,
        'I' => NumberFormat::FORMAT_TEXT,
        'J' => NumberFormat::FORMAT_TEXT,
        'K' => NumberFormat::FORMAT_TEXT,
        'L' => NumberFormat::FORMAT_TEXT,
        'M' => NumberFormat::FORMAT_TEXT,
        'N' => NumberFormat::FORMAT_TEXT,
        'O' => NumberFormat::FORMAT_TEXT,
        'P' => NumberFormat::FORMAT_TEXT,
        'Q' => NumberFormat::FORMAT_TEXT,
        'R' => NumberFormat::FORMAT_TEXT,
        // 'S' => NumberFormat::FORMAT_TEXT,

      ];

      // export($columns, $headings, $fileName, $formats=[],$mapping=false)
      return $requestSearchQuery->export(
        [
        'nik',
        'nama',
        'tanggal_kurasi',
        'jenis_kelamin',
        'usia',
        'wilayah',
        'nama_produk',
        'kategori_produk',
        'jenis_produk',
        'mulai_usaha',
        'ponsel',
        'instagram',
        'penilaian',
        'rating',
        'catatatan',
        'nama_reaktivasi',
        'nama_komersil',
        // 'pameran',
        // 'kualitas_produk',
        
        // 'profil_aktif',
        ],
        [
          'NAMA LENGKAP',
          'NIK',
          'TANGGAL KURASI',
          'JENIS KELAMIN',
          'USIA',
          'WILAYAH',
          'NAMA PRODUK',
         'KATEGORI PRODUK',
         'JENIS PRODUK',
          'MULAI USAHA',
          'PONSEL',
          'INSTAGRAM',
          'PENILAIAN',
          'RATING',
          'CATATAN',
          'NAMA REAKTIVASI',
          'NAMA KOMERSIL',
        ],
        'data_kurasi',
        $formats,
        $mapping
      );
    }

    $query = $this->data_kurasi->query()
      ->select([
        'id',
        'nama',
        'nik',
        'tanggal_kurasi',
        'jenis_kelamin',
        'usia',
        'wilayah',
        'nama_produk',
        'kategori_produk',
        'jenis_produk',
        'mulai_usaha',
        'ponsel',
        'instagram',
        'penilaian',
        'rating',
        'catatatan',
        'nama_reaktivasi',
        'nama_komersil'
        // 'pameran'
        // 'kualitas_produk'
        // 'active as profil_aktif'
      ]);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nik',
      'nama',
        'tanggal_kurasi',
        'jenis_kelamin',
        'usia',
        'wilayah',
        'nama_produk',
        'kategori_produk',
        'jenis_produk',
        'mulai_usaha',
        'ponsel',
        'instagram',
        'penilaian',
        'rating',
        'catatatan',
        'nama_reaktivasi',
        'nama_komersil',
        // 'pameran',
        // 'kualitas_produk',
    ]);

    return $requestSearchQuery->result([
      'id',
      'nik',
      'nama',
        'tanggal_kurasi',
        'jenis_kelamin',
        'usia',
        'wilayah',
        'nama_produk',
        'kategori_produk',
        'jenis_produk',
        'mulai_usaha',
        'ponsel',
        'instagram',
        'penilaian',
        'rating',
        'catatatan',
        'nama_reaktivasi',
        'nama_komersil'
        // 'pameran'
        // 'kualitas_produk',
      // 'active'
    ]);
  }

  public function exist(Request $request)
  {
    $ada = User::query()->where('username', $request->nrk)->first();
    return $ada ? ['status' => true] : ['status' => false];
  }

  public function store(Request $request)
  {
    $save = $this->data_kurasi->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'baru TIDAK BISA ditambahkan!', 'error');
  }

  public function show(DataKurasi $data_kurasi)
  {
    return $data_kurasi;
  }

  public function destroy(DataKurasi $data_kurasi, Request $request)
  {
    $this->data_kurasi->destroy($data_kurasi);

    return $this->redirectResponse($request, 'telah dihapus!');
  }

}
