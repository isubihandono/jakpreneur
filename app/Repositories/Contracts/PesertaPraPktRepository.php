<?php

namespace App\Repositories\Contracts;

use App\Models\PesertaPraPkt;

/**
 * Interface PesertaPraPktRepository.
 */
interface PesertaPraPktRepository extends BaseRepository
{
    public function save(PesertaPraPkt $peserta, array $input);

    public function destroy(PesertaPraPkt $peserta);   
    
    public function batchUp(array $ids);

    public function batchDown(array $ids);
      
}
