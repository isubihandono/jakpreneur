<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PesertaPemodalanIntegrasi;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PesertaPemodalanIntegrasiRepository;
use App\Services\BankDKIApi;

/**
 * Class EloquentPesertaPemodalanRepository.
 */
class EloquentPesertaPemodalanIntegrasiRepository extends EloquentBaseRepository implements PesertaPemodalanIntegrasiRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PesertaPemodalanIntegrasi $pemodalan_usaha
   */
  public function __construct(PesertaPemodalanIntegrasi $pemodalan_usaha)
  {
    parent::__construct($pemodalan_usaha);
  }

  /**
   * @param array $ids
   *
   * @return \Illuminate\Database\Eloquent\Builder
   */
  private function batchQuery(array $ids)
  {
    $query = $this->query()->whereIn('id', $ids);
    return $query;
  }

  /**
   * @param array $ids
   *
   * @throws \Exception|\Throwable
   *
   * @return mixed
   */
  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      try {
        $query = $this->batchQuery($ids);

        /** @var PesertaPemodalanIntegrasi[] $pemodalan_usahas */
        $pemodalan_usahas = $query->get();

        foreach ($pemodalan_usahas as $pemodalan_usaha) {
          $this->destroy($pemodalan_usaha);
        }

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Delete Error! ' . $ex->getMessage());
      }
    });

    return true;
  }


  public function save(PesertaPemodalanIntegrasi $pemodalan_usaha, array $input)
  {
    DB::transaction(function () use ($pemodalan_usaha, $input) {
      if (!$pemodalan_usaha->save($input)) {
        throw new GeneralException('Simpan Pemodalan Usaha GAGAL!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param PesertaPemodalanIntegrasi $pemodalan_usaha
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PesertaPemodalanIntegrasi $pemodalan_usaha)
  {
    if (!$pemodalan_usaha->delete()) {
      throw new GeneralException('Error Delete Pemodalan Usaha');
    }

    return true;
  }

  public function checkNasabah($data)
  {
    $bankdki = new BankDKIApi();
    $response = $bankdki->checkNasabah($data);

    return $response;
  }

  public function pengajuanProcess($data)
  {
    // $post = json_encode($data);
    $bankdki = new BankDKIApi('/inputData');
    $response = $bankdki->sendData($data);

    return $response;
  }

  public function trackingStatus($data)
  {
    $bankdki = new BankDKIApi('/trackingStatus');
    $response = $bankdki->trackingStatus($data);
    return $response;
  }
}
