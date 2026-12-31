<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\BackendController;
use App\Models\ProfilKurator;
use App\Models\User;
use App\Repositories\Contracts\ProfilKuratorRepository;
use App\Utils\RequestSearchQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class KuratorController extends BackendController
{
  protected $kurator;

  public function __construct(ProfilKuratorRepository $kurator)
  {
    $this->kurator = $kurator;
  }

  public function search(Request $request)
  {
    if ($request->get('exportData')) {
      $query = $this->kurator->query()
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
        'kurator',
        $formats,
        $mapping
      );
    }

    $query = $this->kurator->query()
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
    $save = $this->kurator->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Kurator baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'Kurator baru TIDAK BISA ditambahkan!', 'error');
  }

  public function show(ProfilKurator $kurator)
  {
    return $kurator;
  }

  public function destroy(ProfilKurator $kurator, Request $request)
  {
    $this->kurator->destroy($kurator);

    return $this->redirectResponse($request, 'Kurator telah dihapus!');
  }

}
