<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\UsersQris;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\UsersQrisRepository;
use Illuminate\Http\UploadedFile;

/**
 * Class EloquentPesertaPemodalanRepository.
 */
class EloquentUsersQrisRepository extends EloquentBaseRepository implements UsersQrisRepository
{

  public function __construct(UsersQris $qris)
  {
    parent::__construct($qris);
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

  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      try {
        $query = $this->batchQuery($ids);

        $qris = $query->get();

        foreach ($qris as $row) {
          $this->destroy($row);
        }

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Delete Error! ' . $ex->getMessage());
      }
    });

    return true;
  }


  public function save(UsersQris $qris, array $input, UploadedFile $ktp = null, UploadedFile $selfie = null, UploadedFile $product = null)
  {
    DB::transaction(function () use ($qris, $input, $ktp, $selfie, $product) {
      if (!$qris->save($input)) {
        throw new GeneralException('Send QRIS Fail!');
      }

      return true;
    });

    return true;
  }

  public function destroy(UsersQris $qris)
  {
    if (!$qris->delete()) {
      throw new GeneralException('Error Delete QRIS');
    }

    return true;
  }
}
