<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\ProfilPeserta;
use App\Models\LinkPemasaraUsaha;
use App\Models\PesertaProfilUsaha;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PesertaProfilUsahaRepository;

/**
 * Class EloquentPesertaProfilUsahaRepository.
 */
class EloquentPesertaProfilUsahaRepository extends EloquentBaseRepository implements PesertaProfilUsahaRepository
{
  /**
   * EloquentPesertaProfilUsahaRepository constructor.
   *
   * @param PesertaProfilUsaha                                              $pesertaUsaha
   */
  public function __construct(PesertaProfilUsaha $profilUsaha)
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

  public function save(PesertaProfilUsaha $profilUsaha, array $input)
  {
    DB::transaction(function () use ($profilUsaha, $input) {
      $check = $profilUsaha->where('peserta_id', $input['peserta_id'])->count();
      $checkStatusUsaha = ProfilPeserta::where('id', $input['peserta_id'])->first();

      if (!$profilUsaha->save()) {
        throw new GeneralException('Simpan Profil Usaha GAGAL!');
      }

      $currentWebsite = LinkPemasaraUsaha::where('profil_usaha_id', $profilUsaha->id);
      if($currentWebsite->count() > 0){
        $currentWebsite = $currentWebsite->delete();
      }

      if($check == 0 | ($check > 0 && $checkStatusUsaha->is_have_usaha == 0)) {
        ProfilPeserta::where('id', $input['peserta_id'])->update(['is_have_usaha' => 1]);
      }

      if ($input['websites'] && $input['websites'][0]['jenis'] && count($input['websites']) > 0) {  //simpan marketplace
        foreach ($input['websites'] as $web) {
          $webs = new LinkPemasaraUsaha();
          $webs->profil_usaha_id = $profilUsaha->id;
          $webs->jenis = $web["jenis"]["id"];
          $webs->nama = $web["nama"];
          $webs->url = $web["url"];
          $webs->save();
        }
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

  public function destroy(PesertaProfilUsaha $profilUsaha)
  {
    if (!$profilUsaha->delete()) {
      throw new GeneralException('Error Delete Profil Usaha');
    }

    return true;
  }

}
