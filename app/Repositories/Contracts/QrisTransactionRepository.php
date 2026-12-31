<?php

namespace App\Repositories\Contracts;

use App\Models\QrisTransaction;

/**
 * Interface QrisTransaction
 */
interface QrisTransactionRepository extends BaseRepository
{   
    public function activate($id);

    public function deactivate($id);

    public function nextUrutan();

    public function batchDestroy(array $ids);

    public function batchActivate(array $ids);

    public function batchDeactivate(array $ids);

    /**
     * @param array $input
     *
     * @return mixed|QrisTransaction
     */
    public function store(array $input);

    /**
     * @param QrisTransaction $qrisTrx
     * @param array $input
     *
     * @return mixed|QrisTransaction
     */
    public function update(QrisTransaction $qrisTrx, array $input);

    /**
     * @param QrisTransaction $qrisTrx
     *
     * @return mixed
     */
    public function destroy(QrisTransaction $qrisTrx); 
}
