<?php

namespace App\Http\Controllers\Backend\Rekrutmen;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResetPasswordResource;
use App\Http\Controllers\Backend\BackendController;

class ResetPasswordPesertaController extends BackendController
{

  public function search(Request $request)
  {
    $peserta = optional(auth()->user()->profil)->kode_skpd;
    $tahun = \Carbon\Carbon::now()->format('Y');

    $query = User::query()
        ->select([
          'profil_peserta.id',
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.kk',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.jenis_kelamin',
          'profil_peserta.tgl_lahir',
          'profil_peserta.alamat',
          'ref_skpd.kode',
          'ref_skpd.nama as skpd',
        ])
        ->join('rekrutmen_pendaftar', 'rekrutmen_pendaftar.user_id', '=', 'users.id')
        ->join('profil_peserta', 'profil_peserta.nik', '=', 'rekrutmen_pendaftar.nik')
        ->join('rekrutmen_tahapan', 'rekrutmen_tahapan.id', '=', 'rekrutmen_pendaftar.rekrutmen_tahapan_id')
        ->join('rekrutmen_seleksi', 'rekrutmen_seleksi.id', '=', 'rekrutmen_tahapan.seleksi_id')
        ->leftJoin('ref_skpd', 'ref_skpd.kode', '=', 'rekrutmen_seleksi.kode_skpd')

        ->whereYear('rekrutmen_pendaftar.created_at', '=', $tahun)
        ->orderByRaw("case when kode = ".$peserta." then kode end desc")
        ->groupBy([
          'profil_peserta.id',
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.kk',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.jenis_kelamin',
          'profil_peserta.tgl_lahir',
          'profil_peserta.alamat',
          'ref_skpd.kode',
          'ref_skpd.nama',
        ]);


    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'profil_peserta.nik',
      'profil_peserta.kk',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.jenis_kelamin',
      'profil_peserta.tgl_lahir',
      'profil_peserta.alamat',
    ]);

    $result = $requestSearchQuery->result([
      'profil_peserta.id',
      'profil_peserta.nik',
      'profil_peserta.kk',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.jenis_kelamin',
      'profil_peserta.tgl_lahir',
      'profil_peserta.alamat',
    ]);

    // return $result;
    return UserResetPasswordResource::collection($result);
  }
}
