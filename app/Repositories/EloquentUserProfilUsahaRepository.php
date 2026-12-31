<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\V2\ProfilUsaha;
use App\Exceptions\GeneralException;
use App\Models\ProfilPeserta;
use App\Repositories\Contracts\UserProfilUsahaRepository;

/**
 * Class EloquentPesertaProfilUsahaRepository.
 */
class EloquentUserProfilUsahaRepository extends EloquentBaseRepository implements UserProfilUsahaRepository
{
  /**
   * EloquentPesertaProfilUsahaRepository constructor.
   *
  * @param PesertaProfilUsaha                                              $pesertaUsaha
   */
  public function __construct(ProfilUsaha $profilUsaha)
  {
    parent::__construct($profilUsaha);
  }

  public function store(array $input)
  {

  }

  public function activate($id)
  {
    // $peserta = $this->model->find($id);
    // return $peserta ? $peserta->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    // $peserta = $this->model->find($id);
    // return $peserta ? $peserta->update(['active', false]) : null;
  }

  public function save(ProfilUsaha $profilUsaha, array $input)
  {
    DB::transaction(function () use ($profilUsaha, $input) {
      $check = $profilUsaha->where('peserta_id', $input['peserta_id'])->count();
      $checkStatusUsaha = ProfilPeserta::where('id', $input['peserta_id'])->first();

      if (!$profilUsaha->save()) {
        throw new GeneralException('Simpan Profil Usaha GAGAL!');
      }

      if($check == 0 | ($check > 0 && $checkStatusUsaha->is_have_usaha == 0)) {
        ProfilPeserta::where('id', $input['peserta_id'])->update(['is_have_usaha' => 1]);
      }

      return [
        'profil_usaha_id' => $profilUsaha->id,
        'status' => true
      ];
    });

    return [
      'profil_usaha_id' => $profilUsaha->id,
      'status' => true
    ];
  }

  public function destroy(ProfilUsaha $profilUsaha)
  {
    if (!$profilUsaha->delete()) {
      throw new GeneralException('Error Delete Profil Usaha');
    }

    return true;
  }

  public function verify(ProfilUsaha $profil_usaha)
  {
    DB::transaction(function () use ($profil_usaha) {
      try {
        if (!$profil_usaha->save()) {
          throw new GeneralException('Verifikasi Profil Usaha gagal!');
        }
        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Verify Error! ' . $ex->getMessage());
      }
    });

    return true;
  }

}
