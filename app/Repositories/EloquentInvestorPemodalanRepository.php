<?php

namespace App\Repositories;

use DB, Gate;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\InvestorPemodal;
use App\Repositories\Contracts\InvestorPemodalanRepository;

/**
 * Class EloquentKolaboratorRepository.
 */
class EloquentInvestorPemodalanRepository extends EloquentBaseRepository implements InvestorPemodalanRepository
{
  /**
   * EloquentAcaraRepository constructor.
   *
   * @param InvestorPemodal
   */
  public function __construct(InvestorPemodal $item)
  {
    parent::__construct($item);
  }


  /**
   * @param array $ids
   *
   * @return \Illuminate\Database\Eloquent\Builder
   */
  private function batchQuery(array $id)
  {
    $query = $this->query()->whereIn('id', $id);
    return $query;
  }

  /**
   * @param array $id
   *
   * @throws \Exception|\Throwable
   *
   * @return mixed
   */
  public function batchDestroy(array $id)
  {
    DB::transaction(function () use ($id) {
      $query = $this->batchQuery($id);

      /** @var InvestorPemodal[] $items */
      $items = $query->get();

      foreach ($items as $item) {
        $this->destroy($item);
      }

      return true;
    });

    return true;
  }


  public function save(InvestorPemodal $item, array $input)
  {
    if ($item->exists) {
      if (!Gate::check('Manage Referensi')) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }
    }

    DB::transaction(function () use ($item, $input) {
      if (!$item->save()) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }

      return true;
    });

    return true;
  }

  /**
   * @param InvestorPemodal $item
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(InvestorPemodal $item)
  {
    if (!$item->delete()) {
      throw new GeneralException('Error Delete InvestorPemodal');
    }

    return true;
  }
}
