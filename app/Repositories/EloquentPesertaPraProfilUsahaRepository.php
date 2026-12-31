<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\PesertaPraProfilUsaha;
use App\Exceptions\GeneralException;
use App\Models\LinkPemasaranUsahaPra;
use App\Repositories\Contracts\PesertaPraProfilUsahaRepository;

/**
 * Class EloquentPesertaProfilUsahaRepository.
 */
class EloquentPesertaPraProfilUsahaRepository extends EloquentBaseRepository implements PesertaPraProfilUsahaRepository
{
  /**
   * EloquentPesertaProfilUsahaRepository constructor.
   *
   * @param PesertaPraProfilUsaha                                              $pesertaUsaha
   */
  public function __construct(PesertaPraProfilUsaha $profilUsahaPra)
  {
    parent::__construct($profilUsahaPra);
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

  public function save(PesertaPraProfilUsaha $profilUsahaPra, array $input)
  {
    DB::transaction(function () use ($profilUsahaPra, $input) {
      if (!$profilUsahaPra->save()) {
        throw new GeneralException('Simpan Profil Usaha GAGAL!');
      }

      $currentWebsite = LinkPemasaranUsahaPra::where('profil_usaha_id', $profilUsahaPra->id);
      if ($currentWebsite->count() > 0) {
        $currentWebsite = $currentWebsite->delete();
      }

      if ($input['websites'] && $input['websites'][0]['jenis'] && count($input['websites']) > 0) {  //simpan marketplace
        foreach ($input['websites'] as $web) {
          $webs = new LinkPemasaranUsahaPra();
          $webs->profil_usaha_id = $profilUsahaPra->id;
          $webs->jenis = $web["jenis"]["id"];
          // $webs->nama = $web["nama"];
          $webs->url = $web["url"];
          $webs->save();
        }
      }

      return true;
    });

    return true;
  }

  public function destroy(PesertaPraProfilUsaha $profilUsahaPra)
  {
    if (!$profilUsahaPra->delete()) {
      throw new GeneralException('Error Delete Profil Usaha');
    }

    return true;
  }
}
