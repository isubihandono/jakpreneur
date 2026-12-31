<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\BackendController;
use App\Models\ProfilAdmin;
use App\Models\User;
use App\Repositories\Contracts\ProfilAdminWilayahRepository;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AdminWilayahController extends BackendController
{
  protected $admin_wilayah;

  public function __construct(ProfilAdminWilayahRepository $admin_wilayah)
  {
    $this->admin_wilayah = $admin_wilayah;
  }

  public function search(Request $request)
  {
    if ($request->has('column') && $request->column == 'nama_skpd') {
      $request->merge(['column' => 'ref_skpd.nama']);
    }
    if ($request->has('column') && $request->column == 'created_at') {
      $request->merge(['column' => 'profil_admin.created_at']);
    }

    $query = $this->admin_wilayah->query()
      ->select([
        'profil_admin.id',
        'profil_admin.nrk',
        'ref_skpd.kode as kode_skpd',
        'ref_skpd.nama as nama_skpd',
        'profil_admin.nama',
        'profil_admin.alamat',
        'profil_admin.email',
        'profil_admin.ponsel',
        'profil_admin.created_at',
        'profil_admin.active'
      ])
      ->join('ref_skpd', 'ref_skpd.kode', '=', 'profil_admin.kode_skpd')
      ->join('users', 'users.username', '=', 'profil_admin.nrk')
      ->join('role_user', 'role_user.user_id', '=', 'users.id')
      ->join('roles', 'roles.id', '=', 'role_user.role_id')
      ->where('roles.name', 'adminwilayah');

    if (auth()->user()->isAdminSkpd()) {
      $skpd = optional(auth()->user()->profil)->skpd;
      $query = $query->where('kode_skpd', optional($skpd)->kode);
    }

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'profil_admin.nama',
      'profil_admin.nrk',
      'profil_admin.email',
      'profil_admin.ponsel',
      'profil_admin.alamat',
      'ref_skpd.nama',
    ]);

    if ($request->get('exportData')) {
      $mapping = $query->get()->map(function ($row) {
        return [
          'Nama Lengkap' => $row->nama,
          'NRK' => $row->nrk,
          'SKPD' => $row->nama_skpd,
          'Email' => $row->email,
          'Ponsel' => $row->ponsel,
          'Alamat' => $row->alamat,
          'Tanggal Didaftarkan' => $row->created_at,
          'Aktif' => $row->active ? 'Ya' : 'Tidak',
        ];
      });
      return $requestSearchQuery->fastExport($mapping, 'admin_umkm');
    }

    return $requestSearchQuery->result([
      'profil_admin.id',
      'profil_admin.nrk',
      'profil_admin.kode_skpd',
      'profil_admin.nama',
      'profil_admin.email',
      'profil_admin.ponsel',
      'profil_admin.created_at',
      'profil_admin.active'
    ]);
  }

  public function exist(Request $request)
  {
    $ada = User::query()->where('username', $request->nrk)->first();
    return $ada ? ['status' => true] : ['status' => false];
  }

  public function show(ProfilAdmin $admin_wilayah)
  {
    return $admin_wilayah;
  }

  public function store(Request $request)
  {
    $save = $this->admin_wilayah->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Admin Wilayah baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'Admin Wilayah baru TIDAK BISA ditambahkan!', 'error');
  }

  public function destroy(ProfilAdmin $admin_wilayah, Request $request)
  {
    $this->admin_wilayah->destroy($admin_wilayah);

    return $this->redirectResponse($request, 'Admin Wilayah telah dihapus!');
  }
}
