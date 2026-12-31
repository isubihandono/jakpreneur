<?php

namespace App\Repositories;

use DB;
use App\Models\PesertaIndikator;
use App\Exceptions\GeneralException;
use App\Models\PesertaIndikatorPra;
use App\Repositories\Contracts\IndikatorValidasiRepository;

/**
 * Class EloquentIndikatorValidasiRepository.
 */
class EloquentIndikatorValidasiRepository extends EloquentBaseRepository implements IndikatorValidasiRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PesertaIndikator                                              $peserta_indikator
   */
  public function __construct(PesertaIndikator $peserta_indikator)
  {
    parent::__construct($peserta_indikator);
  }

  public function validasi(PesertaIndikator $indikator, array $input)
  {
    $indikator = $indikator->update($input);

    if (!$indikator) {
      throw new GeneralException('Validasi gagal!');
    }
  }

  public function validasiPra(PesertaIndikatorPra $indikator, array $input)
  {
    $indikator = $indikator->update($input);

    if (!$indikator) {
      throw new GeneralException('Validasi gagal!');
    }
  }
}
