<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\BackendController;
use App\Models\StatusFasilitas;
use App\Models\User;
use App\Repositories\Contracts\StatusFasilitasRepository;
use App\Utils\RequestSearchQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class StatusFasilitasController extends BackendController
{
  protected $status_fasilitas;

  public function __construct(StatusFasilitasRepository $status_fasilitas)
  {
    $this->status_fasilitas = $status_fasilitas;
  }

  public function search(Request $request)
  {
    //return 'ibnu';
    if ($request->get('exportData')) {
      $query = $this->status_fasilitas->query()
        ->select([
          'fasilitas_usaha.no_kios',
          'fasilitas_usaha.nik',
          'fasilitas_usaha.nama_penyewa',
          'fasilitas_usaha.kode_lokasi',
          'fasilitas_usaha.ponsel',
          'fasilitas_usaha.lokasi_usaha',
          'fasilitas_usaha.kota_administrasi',
          'fasilitas_usaha.keterangan',
          'fasilitas_usaha.status_sewa'
         
        ]);
        // ->join('users', 'users.username', '=', 'fasilitas_usaha.nik')
        // ->join('users_profil_usaha', 'users_profil_usaha.id', '=', 'users.id');
        

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'no_kios',
        'nik',
        'nama_penyewa',
        'ponsel',
        'kode_lokasi',
        'lokasi_usaha',
        'kota_administrasi',
        'keterangan',
        'status_sewa'
      ]);

      $mapping = function ($row) {
        return [
          'no_kios' => "" . $row->no_kios . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'nik' => "" . $row->nik ."",
          'nama_penyewa' => $row->nama_penyewa,
          'ponsel' => $row->ponsel,
          //'nama_komersil' => $row->nama_komersil,
          'kode_lokasi' => $row->kode_lokasi,
          'lokasi_usaha' => $row->lokasi_usaha,
          'kota_administrasi' => $row->kota_administrasi,
          'keterangan' => $row->keterangan,
          'status_sewa' => $row->status_sewa,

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
        'I' => NumberFormat::FORMAT_TEXT,
        //'J' => NumberFormat::FORMAT_TEXT,

      ];

      // export($columns, $headings, $fileName, $formats=[],$mapping=false)
      return $requestSearchQuery->export(
        [
        'no_kios',
        'nik',
        'nama_penyewa',
        //'nama_komersil',
        'ponsel',
        'kode_lokasi',
        'lokasi_usaha',
        'kota_administrasi',
        'keterangan',
        'status_sewa',

        ],
        [
          'No. Kios',
          'NIK',
          'Nama Penyewa',
          //'nama komersil',
          'Ponsel',
          'Kode Lokasi',
          'Lokasi Usaha',
          'Kota Administrasi',
          'Ketereangan',
          'Status Sewa',

        ],
        'status_fasilitas',
        $formats,
        $mapping
      );
    }

    $query = $this->status_fasilitas->query()
      ->select([
       'fasilitas_usaha.no_kios',
      'fasilitas_usaha.nik',
      'fasilitas_usaha.nama_penyewa',
      'fasilitas_usaha.ponsel',
      'fasilitas_usaha.kode_lokasi',
      'fasilitas_usaha.lokasi_usaha',
      'fasilitas_usaha.kota_administrasi',
      'fasilitas_usaha.keterangan',
      'fasilitas_usaha.status_sewa',
      'users.username',
      'users.created_at',
      'users.id',
      'users_profil_usaha.user_id',
      'users_profil_usaha.nama_komersil'

      ])
      ->join('users', 'users.username', '=', 'fasilitas_usaha.nik')
      ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id');

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'fasilitas_usaha.no_kios',
      'fasilitas_usaha.nik',
      'fasilitas_usaha.nama_penyewa',
      'fasilitas_usaha.ponsel',
      'fasilitas_usaha.kode_lokasi',
      'fasilitas_usaha.lokasi_usaha',
      'fasilitas_usaha.kota_administrasi',
      'fasilitas_usaha.keterangan',
      'fasilitas_usaha.status_sewa',
      'users.username',
      'users.created_at',
      'users.id',
      'users_profil_usaha.user_id',
      'users_profil_usaha.nama_komersil'
    ]);

    return $requestSearchQuery->result([
     'no_kios',
      'nik',
      'nama_penyewa',
      'nama_komersil',
      'ponsel',
      'kode_lokasi',
      'lokasi_usaha',
      'kota_administrasi',
      'keterangan',
      'status_sewa',

    ]);
    }

  public function exist(Request $request)
  {
    $ada = User::query()->where('username', $request->nrk)->first();
    return $ada ? ['status' => true] : ['status' => false];
  }

  public function store(Request $request)
  {
    $save = $this->status_fasilitas->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'TIDAK BISA ditambahkan!', 'error');
  }

  public function show(StatusFasilitas $status_fasilitas)
  {
    return $status_fasilitas;
  }

  public function destroy(StatusFasilitas $status_fasilitas, Request $request)
  {
    $this->status_fasilitas->destroy($status_fasilitas);

    return $this->redirectResponse($request, 'telah dihapus!');
  }

}
