<?php

namespace App\Repositories\Contracts;

use App\Models\V2\JenisUsahaKbli;

/**
 * Interface JenisUsahatory.
 */
interface KbliJenisUsahaRepository extends BaseRepository
{

  public function store(array $input);
  public function save(JenisUsahaKbli $jenisUsahaKbli, array $input);

  public function update(JenisUsahaKbli $JenisUsahaKbli, array $input);

  public function destroy(JenisUsahaKbli $JenisUsahaKbli, array $input);
}
