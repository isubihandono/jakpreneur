<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PendampingHistori;
use App\Models\PenilaianPendamping;
use App\Exceptions\GeneralException;
use App\Models\PenilaianPertanyaan;
use App\Repositories\Contracts\PenilaianPendampingRepository;

/**
 * Class EloquentPenilaianPendampingRepository.
 */
class EloquentPenilaianPendampingRepository extends EloquentBaseRepository implements PenilaianPendampingRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PenilaianPendamping                                              $penilaian
   */
  public function __construct(PenilaianPendamping $penilaian)
  {
    parent::__construct($penilaian);
  }

  public function getPenilaianPendamping(PendampingHistori $pendampingan)
  {
    $pertanyaan = PenilaianPertanyaan::where('active', true)->orderBy('urutan', 'ASC')->get();
    $result = $pertanyaan->map(function ($item) use ($pendampingan) {
      $penilaian = PenilaianPendamping::where('histori_id', $pendampingan->id)
        ->where('pertanyaan_id', $item->id)->first();
      $out = [
        'id' => $penilaian ? $penilaian->id : null,
        'slug_path' => $penilaian ? $penilaian->slug_path : null,
        'pendamping_id' => $penilaian ? $penilaian->pendamping_id : $pendampingan->pendamping_id,
        'histori_id' => $penilaian ? $penilaian->histori_id : $pendampingan->id,
        'nilai' => $penilaian ? $penilaian->nilai : null,
        'catatan' => $penilaian ? $penilaian->catatan : null,
        'pertanyaan_id' => $item->id,
        'pertanyaan' => $item->pertanyaan,
        'keterangan' => $item->keterangan,
        'urutan' => $item->urutan,
      ];

      return $out;
    });

    return $result;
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
      $query = $this->batchQuery($ids);

      $penilaians = $query->get();

      foreach ($penilaians as $p) {
        $this->destroy($p);
      }

      return true;
    });

    return true;
  }

  /**
   * @param PenilaianPendamping  $penilaian
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\PenilaianPendamping
   */
  public function save(PenilaianPendamping $penilaian, array $input)
  {
    $saved = DB::transaction(function () use ($penilaian, $input) {
      if (!$penilaian->save()) {
        // throw new GeneralException('PenilaianPendamping tersebut tidak bisa disimpan!');
        return false;
      }

      return true;
    });

    return $saved;
  }

  /**
   * @param PenilaianPendamping $penilaian
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PenilaianPendamping $penilaian)
  {
    if (!$penilaian->delete()) {
      throw new GeneralException('Error Delete Penilaian Pendamping');
    }

    return true;
  }
}
