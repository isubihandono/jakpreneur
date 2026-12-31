<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaIndikator;
use App\Models\PesertaIndikatorPra;

interface IndikatorValidasiRepository extends BaseRepository
{
  public function validasi(PesertaIndikator $peserta_indikator, array $input);
  public function validasiPra(PesertaIndikatorPra $peserta_indikator, array $input);
}
