<?php

namespace App\Http\Controllers\Backend\Peserta;

use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaProfilUsaha;
use App\Http\Controllers\Backend\BackendController;
use App\Models\User;

class PesertaVerifikasiController extends BackendController
{
  public function verify(Request $request)
  {
    $peserta = $request->peserta;
    $profil_usaha = collect($request->profil_usaha);
    // try {
      $profil = ProfilPeserta::findBySlug($peserta['slug_path']);
      $nik = $profil->nik;
      $peserta['is_verified'] = 1;
      $profil = $profil->update($peserta);

      if($profil) {
        $user = User::where('username', $nik)->first();
        $user = $user->update([
          'email' => $peserta['email'],
          'ponsel' => $peserta['ponsel']
        ]);

        foreach ($profil_usaha as $data) {
          $ppu = PesertaProfilUsaha::findBySlug($data['slug_path']);
          $data = (object) $data;
          $ppu->update([
            'alamat_rumah' => $data->alamat_rumah,
            'nama_usaha' => $data->nama_usaha,
            'alamat_usaha' => !$data->alamat_rumah ? $data->alamat_usaha : NULL,
            'kabupaten_id' => !$data->alamat_rumah ? $data->kabupaten['id'] : NULL,
            'kecamatan_id' => !$data->alamat_rumah ? $data->kecamatan['id'] : NULL,
            'kelurahan_id' => !$data->alamat_rumah ? $data->kelurahan['id'] : NULL,
            'provinsi_id' => !$data->alamat_rumah ? $data->provinsi['id'] : NULL,
            'no_rt' => !$data->alamat_rumah ? $data->no_rt : NULL,
            'no_rw' => !$data->alamat_rumah ? $data->no_rw : NULL,
            'operasional_usaha' => $data->operasional_usaha,
          ]);
        }
      }

      return $this->redirectResponse($request, 'Verifikasi Peserta Sukses');
    // } catch (\Throwable $th) {
    //   return $this->redirectResponse($request, 'Verifikasi Peserta Gagal', 'error');
    // }
  }
  public function verifyProfil(Request $request)
  {
    try {
      $profil = ProfilPeserta::findBySlug($request->slug_path);
      $peserta['is_verified'] = 1;
      $profil = $profil->update([
        'is_verified' => 1
      ]);

      return $this->redirectResponse($request, 'Verifikasi Peserta Sukses');
    } catch (\Throwable $th) {
      return $this->redirectResponse($request, 'Verifikasi Peserta Gagal', 'error');
    }
  }
}
