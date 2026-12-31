<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PesertaLaporanKeuangan;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PesertaLaporanKeuanganRepository;

/**
 * Class EloquentPesertaLaporanKeuanganRepository.
 */
class EloquentPesertaLaporanKeuanganRepository extends EloquentBaseRepository implements PesertaLaporanKeuanganRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PesertaLaporanKeuangan                                              $laporan_keuangan
   */
  public function __construct(PesertaLaporanKeuangan $laporan_keuangan)
  {
    parent::__construct($laporan_keuangan);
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

        /** @var PesertaLaporanKeuangan[] $laporan_keuangans */
        $laporan_keuangans = $query->get();

        foreach ($laporan_keuangans as $laporan_keuangan) {
          $this->destroy($laporan_keuangan);
        }

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Delete Error! ' . $ex->getMessage());
      }
    });

    return true;
  }


  public function save(PesertaLaporanKeuangan $laporan_keuangan, array $input)
  {
    DB::transaction(function () use ($laporan_keuangan, $input) {
      if (!$laporan_keuangan->save()) {
        throw new GeneralException('Simpan Laporan Keuangan GAGAL!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param PesertaLaporanKeuangan $laporan_keuangan
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PesertaLaporanKeuangan $laporan_keuangan)
  {
    if (!$laporan_keuangan->delete()) {
      throw new GeneralException('Error Delete Laporan Keuangan');
    }

    return true;
  }

}
