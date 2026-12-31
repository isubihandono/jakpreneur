<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaRegistrasi;
use App\Models\RekrutmenSeleksi;

/**
 * Interface TagRepository.
 */
interface PesertaRegistrasiRepository extends BaseRepository
{
  //registrasi oleh masyarakat
  public function register(array $input);

  //registrasi partisipan seleksi pendamping
  public function registrasiSeleksi(RekrutmenSeleksi $seleksi, array $input);

  public function destroy(PesertaRegistrasi $reg);

  public function batchProcess(array $ids);

  public function batchDestroy(array $ids);

  public function validasiRegistrasi(PesertaRegistrasi $reg, $data);
  public function validasiRegistrasiNonDki(PesertaRegistrasi $reg, array $input);
  public function validasiRegistrasiSeleksi(PesertaRegistrasi $reg, RekrutmenSeleksi $seleksi, $input);

  //cek nik oleh admin pada proses manual approval
  // public function cekNik(PesertaRegistrasi $reg);

  //reject manual
  // public function reject(PesertaRegistrasi $reg);

  //approve with data from cekNik
  // public function approve(array $input);
}
