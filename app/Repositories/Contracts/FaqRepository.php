<?php

namespace App\Repositories\Contracts;

use App\Models\Faq;

/**
 * Interface Faqtory.
 */
interface FaqRepository extends BaseRepository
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
     * @return mixed|Faq
     */
    public function store(array $input);

    /**
     * @param Faq  $faq
     * @param array $input
     *
     * @return mixed|Faq
     */
    public function update(Faq $faq, array $input);

    /**
     * @param Faq $faq
     *
     * @return mixed
     */
    public function destroy(Faq $faq);    
}
