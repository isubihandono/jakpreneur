<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\QrisTransaction;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\QrisTransactionRepository;

/**
 * Class EloquentQrisTransactionRepository.
 */
class EloquentQrisTransactionRepository extends EloquentBaseRepository implements QrisTransactionRepository
{
    /**
     * EloquentUserRepository constructor.
     *
     * @param QrisTransaction $qris
     */
    public function __construct(QrisTransaction $qris)
    {
        parent::__construct($qris);
    }

    public function activate($id)
    {
      $qris = $this->model->find($id);
      return $qris ? $qris->update(['active',true]) : null;
    }

    public function deactivate($id)
    {
      $qris = $this->model->find($id);
      return $qris ? $qris->update(['active',false]) : null;
    }

    public function nextUrutan()
    {
      $current = $this->query()->max('urutan');
      return $current + 1;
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

            /** @var QrisTransaction[] $qriss */
            $qriss = $query->get();

            foreach ($qriss as $qris) {
                $this->destroy($qris);
            }

            return true;
        });

        return true;
    }

    /**
     * @param array $ids
     *
     * @throws \Throwable
     * @throws \Exception
     *
     * @return mixed
     */
    public function batchActivate(array $ids)
    {
        DB::transaction(function () use ($ids) {
            $query = $this->batchQuery($ids);

            if (Gate::check('Manage Content')) {
                if ($query->update(['active' => true])) {
                    return true;
                }              
            }

            throw new GeneralException('Batch Activate Error!');
        });
    }
    
    public function batchDeactivate(array $ids)
    {
        DB::transaction(function () use ($ids) {
            $query = $this->batchQuery($ids);

            if (Gate::check('Manage Content')) {
                if ($query->update(['active' => false])) {
                    return true;
                }              
            }

            throw new GeneralException('Batch Deactivate Error!');
        });
    }

    /**
     * @param array $input
     *
     * @throws \Exception|\Throwable
     *
     * @return \App\Models\QrisTransaction
     */
    public function store(array $input)
    {
        /** @var QrisTransaction $qris */
        $qris = $this->make($input);

        if (! $this->save($qris, $input)) {
            throw new GeneralException('Error Create QrisTransaction!');
        }

        return $qris;
    }

    /**
     * @param QrisTransaction  $qris
     * @param array $input
     *
     * @throws Exception
     * @throws \Exception|\Throwable
     *
     * @return \App\Models\QrisTransaction
     */
    public function update(QrisTransaction $qris, array $input)
    {
        $qris->fill($input);

        if (! $this->save($qris, $input)) {
            throw new GeneralException('Error Edit QrisTransaction');
        }

        return $qris;
    }

    /**
     * @param \App\Models\QrisTransaction $qris
     * @param array            $input
     *
     * @throws \App\Exceptions\GeneralException
     *
     * @return bool
     */
    private function save(QrisTransaction $qris, array $input)
    {
        if (! $qris->save($input)) {
            return false;
        }
        return true;
    }

    /**
     * @param QrisTransaction $qris
     *
     * @throws \Exception|\Throwable
     *
     * @return bool|null
     */
    public function destroy(QrisTransaction $qris)
    {
        if (! $qris->delete()) {
            throw new GeneralException('Error Delete QrisTransaction');
        }

        return true;
    }    

}
