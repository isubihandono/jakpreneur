<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\BackendController;
use App\Models\ProfilPusdiklat;
use App\Models\User;
use App\Repositories\Contracts\ProfilPusdiklatRepository;
use App\Utils\RequestSearchQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PusdiklatController extends BackendController
{
  protected $pusdiklat;

  public function __construct(ProfilPusdiklatRepository $pusdiklat)
  {
    $this->pusdiklat = $pusdiklat;
  }

  public function search(Request $request)
  {
    if ($request->get('exportData')) {
      $query = $this->pusdiklat->query()
        ->select([
          'username',
          'nama',
          'email',
          'ponsel',
          'active as profil_aktif'
        ]);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'nama',
        'username',
        'email',
        'ponsel'
      ]);

      $mapping = function ($row) {
        return [
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'username' => "" . $row->username . " ",
          'email' => $row->email,
          'ponsel' => $row->ponsel . " ",
          'tgl_dibuat' => $row->tgl_dibuat,
          'profil_aktif' => $row->profil_aktif ? 'ya' : 'tidak',
        ];
      };
      $formats =         [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
        'D' => NumberFormat::FORMAT_TEXT,
        'E' => NumberFormat::FORMAT_DATE_DATETIME,
      ];

      // export($columns, $headings, $fileName, $formats=[],$mapping=false)
      return $requestSearchQuery->export(
        [
          'nama',
          'username',
          'email',
          'ponsel',
          'tgl_dibuat',
          'profil_aktif',
        ],
        [
          'Nama Lengkap',
          'Username',
          'Email',
          'Ponsel',
          'Tanggal Didaftarkan',
          'Aktif',
        ],
        'pusdiklat',
        $formats,
        $mapping
      );
    }

    $query = $this->pusdiklat->query()
      ->select([
        'id',
        'username',
        'nama',
        'email',
        'ponsel',
        'active as profil_aktif'
      ]);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama',
      'username',
      'email',
      'ponsel'
    ]);

    return $requestSearchQuery->result([
      'id',
      'username',
      'nama',
      'email',
      'ponsel',
      'created_at',
      'active'
    ]);
  }

  public function exist(Request $request)
  {
    $ada = User::query()->where('username', $request->nrk)->first();
    return $ada ? ['status' => true] : ['status' => false];
  }

  public function store(Request $request)
  {
    $save = $this->pusdiklat->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Akun pusdiklat baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'Akun pusdiklat TIDAK BISA ditambahkan!', 'error');
  }

  public function show(ProfilPusdiklat $pusdiklat)
  {
    return $pusdiklat;
  }

  public function destroy(ProfilPusdiklat $pusdiklat, Request $request)
  {
    $this->pusdiklat->destroy($pusdiklat);

    return $this->redirectResponse($request, 'Akun pusdiklat telah dihapus!');
  }

  


}
