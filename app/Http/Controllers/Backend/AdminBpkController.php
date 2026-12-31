<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\BackendController;
use App\Models\ProfilAdminBpk;
use App\Models\User;
use App\Repositories\Contracts\ProfilBpkRepository;
use App\Utils\RequestSearchQueryOracle;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AdminBpkController extends BackendController
{
  protected $repos;

  public function __construct(ProfilBpkRepository $repos)
  {
    $this->repos = $repos;
  }

  public function search(Request $request)
  {
    if ($request->get('exportData')) {
      $query = $this->repos->query()
        ->select([
          'username',
          'nama',
          'email',
          'ponsel',
          'active as profil_aktif'
        ]);

      $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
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
          'profil_aktif',
        ],
        [
          'Nama Lengkap',
          'USERNAME',
          'Email',
          'Ponsel',
          'Aktif',
        ],
        'admin_pasarJaya',
        $formats,
        $mapping
      );
    }

    $query = $this->repos->query()
      ->select([
        'id',
        'username',
        'nama',
        'email',
        'ponsel',
        'active as profil_aktif'
      ]);

    $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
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
    $ada = User::query()->where('username', $request->username)->first();
    return $ada ? ['status' => true] : ['status' => false];
  }

  public function store(Request $request)
  {

    $save = $this->repos->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Admin BPK baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'Admin BPK baru TIDAK BISA ditambahkan!', 'error');
  }

  public function show(ProfilAdminBpk $admin_bpk)
  {
    return $admin_bpk;
  }

  public function destroy(ProfilAdminBpk $admin_bpk, Request $request)
  {
    $this->repos->destroy($admin_bpk);

    return $this->redirectResponse($request, 'Admin BPK telah dihapus!');
  }
}
