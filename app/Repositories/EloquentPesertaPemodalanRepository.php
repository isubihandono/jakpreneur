<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PesertaPemodalan;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PesertaPemodalanRepository;
use App\Services\BankDKIApi;

/**
 * Class EloquentPesertaPemodalanRepository.
 */
class EloquentPesertaPemodalanRepository extends EloquentBaseRepository implements PesertaPemodalanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PesertaPemodalan                                              $pemodalan_usaha
   */
  public function __construct(PesertaPemodalan $pemodalan_usaha)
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

        /** @var PesertaPemodalan[] $pemodalan_usahas */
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


  public function save(PesertaPemodalan $pemodalan_usaha, array $input)
  {
    DB::transaction(function () use ($pemodalan_usaha, $input) {
      if (!$pemodalan_usaha->save()) {
        throw new GeneralException('Simpan Pemodalan Usaha GAGAL!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param PesertaPemodalan $pemodalan_usaha
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PesertaPemodalan $pemodalan_usaha)
  {
    if (!$pemodalan_usaha->delete()) {
      throw new GeneralException('Error Delete Pemodalan Usaha');
    }

    return true;
  }

  public function checkNasabah($data)
  {
    $post = json_encode($data);
    $bankdki = new BankDKIApi();
    $response = $bankdki->checkNasabah($post);

    return $response;
  }

  public function pengajuanProcess($data)
  {
    $post = json_encode($data);
    $bankdki = new BankDKIApi();
    $response = $bankdki->sendData($post);

    return $response;
  }
}
