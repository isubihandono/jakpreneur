<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\BackendController;
use App\Models\ProfilAdminBankDki;
use App\Models\User;
use App\Repositories\Contracts\ProfilAdminBankDkiRepository;
use App\Utils\RequestSearchQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AdminBankDkiController extends BackendController
{
  protected $admin_bank_dki;

  public function __construct(ProfilAdminBankDkiRepository $admin_bank_dki)
  {
    $this->admin_bank_dki = $admin_bank_dki;
  }

  public function search(Request $request)
  {
    if ($request->get('exportData')) {
      $query = $this->admin_bank_dki->query()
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
          'USERNAME',
          'Email',
          'Ponsel',
          'Tanggal Didaftarkan',
          'Aktif',
        ],
        'admin_bank_dki',
        $formats,
        $mapping
      );
    }

    $query = $this->admin_bank_dki->query()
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
    $save = $this->admin_bank_dki->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Admin Bank DKI baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'Admin Bank DKI baru TIDAK BISA ditambahkan!', 'error');
  }

  public function show(ProfilAdminBankDki $admin_bank_dki)
  {
    return $admin_bank_dki;
  }

  public function destroy(ProfilAdminBankDki $admin_bank_dki, Request $request)
  {
    $this->admin_bank_dki->destroy($admin_bank_dki);

    return $this->redirectResponse($request, 'Admin Bank DKI telah dihapus!');
  }

}
