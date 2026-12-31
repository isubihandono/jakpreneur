<?php

namespace App\Repositories;

use DB;
use App\Models\PesertaPencariKerja;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PesertaPencariKerjaRepository;

/**
 * Class EloquentPesertaPencariKerjaRepository.
 */
class EloquentPesertaPencariKerjaRepository extends EloquentBaseRepository implements PesertaPencariKerjaRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PesertaPencariKerja                                              $peserta
   */
  public function __construct(PesertaPencariKerja $peserta)
  {
    parent::__construct($peserta);
  }

  /**
   * @param PesertaPencariKerja  $peserta
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\PesertaPencariKerja
   */
  public function save(PesertaPencariKerja $peserta, array $input)
  {
    DB::transaction(function () use ($peserta, $input) {
      if (!$peserta->save()) {
        // throw new GeneralException('PesertaPencariKerja tersebut tidak bisa disimpan!');
        return false;
      }

      return true;
    });

    return true;
  }

  /**
   * @param PesertaPencariKerja $peserta
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PesertaPencariKerja $peserta)
  {
    if (!$peserta->delete()) {
      throw new GeneralException('Error Delete Peserta Pra PKT');
    }

    return true;
  }

  private function batchQuery(array $ids)
  {
    $query = $this->query()->whereIn('id', $ids);

    return $query;
  }

  public function batchUp(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $regs = $query->get();

      foreach ($regs as $reg) {
        $this->naikTahapan($reg);
      }

      return true;
    });

    return true;
  }

  public function batchDown(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      /** @var Post[] $posts */
      $regs = $query->get();

      foreach ($regs as $reg) {
        $this->turunTahapan($reg);
      }

      return true;
    });

    return true;
  }

  private function naikTahapan(PesertaPencariKerja $peserta)
  {
    //jika peserta kelompok sasaran pencari kerja maka maksimum naik tahapan 2
    //selain itu maksimum 7
    if ($peserta->kelompok_sasaran_id == config('pkt.sasaran_pencari_kerja'))
    {
      $peserta->update(['urutan_tahapan' => min(2,$peserta->urutan_tahapan + 1)]);
      return true;
    }
    $peserta->update(['urutan_tahapan' => min(7,$peserta->urutan_tahapan + 1)]);
    return true;
  }

  private function turunTahapan(PesertaPencariKerja $peserta)
  {
    $peserta->update(['urutan_tahapan' => max(1,$peserta->urutan_tahapan - 1)]);
    return true;
  }
}
