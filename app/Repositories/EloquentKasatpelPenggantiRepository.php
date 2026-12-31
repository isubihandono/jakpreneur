<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\KasatpelPengganti;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\KasatpelPenggantiRepository;

/**
 * Class EloquentKasatpelPenggantiRepository.
 */
class EloquentKasatpelPenggantiRepository extends EloquentBaseRepository implements KasatpelPenggantiRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param KasatpelPengganti                                              $kasatpel
   */
  public function __construct(KasatpelPengganti $kasatpel)
  {
    parent::__construct($kasatpel);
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

        /** @var KasatpelPengganti[] $kasatpels */
        $kasatpels = $query->get();

        foreach ($kasatpels as $kasatpel) {
          $this->destroy($kasatpel);
        }

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Delete Error! ' . $ex->getMessage());
      }
    });

    return true;
  }


  public function save(KasatpelPengganti $plt, array $input)
  {
    DB::transaction(function () use ($plt, $input) {
      $plt->diubah_oleh = auth()->id();
      if (!$plt->save()) {
        throw new GeneralException('Simpan Kasatpel Pengganti Sementara (Plt) GAGAL!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param KasatpelPengganti $plt
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(KasatpelPengganti $plt)
  {
    if (!$plt->delete()) {
      throw new GeneralException('Error Delete Kasatpel Pengganti Sementara (Plt)');
    }

    return true;
  }

}
