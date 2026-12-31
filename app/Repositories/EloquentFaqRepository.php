<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Faq;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\FaqRepository;

/**
 * Class EloquentFaqRepository.
 */
class EloquentFaqRepository extends EloquentBaseRepository implements FaqRepository
{
    /**
     * EloquentUserRepository constructor.
     *
     * @param Faq                                              $faq
     */
    public function __construct(Faq $faq)
    {
        parent::__construct($faq);
    }

    public function activate($id)
    {
      $faq = $this->model->find($id);
      return $faq ? $faq->update(['active',true]) : null;
    }

    public function deactivate($id)
    {
      $faq = $this->model->find($id);
      return $faq ? $faq->update(['active',false]) : null;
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

            /** @var Faq[] $faqs */
            $faqs = $query->get();

            foreach ($faqs as $faq) {
                $this->destroy($faq);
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
     * @return \App\Models\Faq
     */
    public function store(array $input)
    {
        /** @var Faq $faq */
        $faq = $this->make($input);

        if (! $this->save($faq, $input)) {
            throw new GeneralException('Error Create FAQ!');
        }

        return $faq;
    }

    /**
     * @param Faq  $faq
     * @param array $input
     *
     * @throws Exception
     * @throws \Exception|\Throwable
     *
     * @return \App\Models\Faq
     */
    public function update(Faq $faq, array $input)
    {
        $faq->fill($input);

        if (! $this->save($faq, $input)) {
            throw new GeneralException('Error Edit FAQ');
        }

        return $faq;
    }

    /**
     * @param \App\Models\Faq $faq
     * @param array            $input
     *
     * @throws \App\Exceptions\GeneralException
     *
     * @return bool
     */
    private function save(Faq $faq, array $input)
    {
        if (! $faq->save($input)) {
            return false;
        }
        return true;
    }

    /**
     * @param Faq $faq
     *
     * @throws \Exception|\Throwable
     *
     * @return bool|null
     */
    public function destroy(Faq $faq)
    {
        if (! $faq->delete()) {
            throw new GeneralException('Error Delete FAQ');
        }

        return true;
    }    

}
