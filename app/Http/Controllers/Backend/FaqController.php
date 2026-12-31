<?php

namespace App\Http\Controllers\Backend;

use App\Models\Faq;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Requests\StoreFaqRequest;
use App\Http\Requests\UpdateFaqRequest;
use App\Repositories\Contracts\FaqRepository;

class FaqController extends BackendController
{
    /**
     * @var FaqRepository
     */
    protected $faqs;

    /**
     * Create a new controller instance.
     *
     * @param FaqRepository $faqs
     */
    public function __construct(FaqRepository $faqs)
    {
        $this->faqs = $faqs;
    }

    public function index(Request $request)
    {
      return $this->faqs->select(['id','question','answer'])->actives()->orderBy('urutan')->get();
    }

    /**
     * Show the application dashboard.
     *
     * @param Request $request
     *
     * @throws \Exception
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function search(Request $request)
    {
        $query = $this->faqs->query();

        $requestSearchQuery = new RequestSearchQuery($request, $query);

        if ($request->get('exportData')) {
            return $requestSearchQuery->export([
                'question',
                'answer',
            ],
                [
                    'Pertanyaan',
                    'Jawaban',
                ],
                'faqs');
        }

        return $requestSearchQuery->result([
            'id',
            'question',
            'answer',
            'active',
            'created_at',
            'updated_at',
        ]);
    }

    /**
     * @param Faq $faq
     *
     * @return Faq
     */
    public function show(Faq $faq)
    {
        return $faq;
    }

    /**
     * @param StoreFaqRequest $request
     *
     * @return mixed
     */
    public function store(StoreFaqRequest $request)
    {
        $this->authorize('Manage Content');

        $request->merge(['urutan'=>$this->faqs->nextUrutan()]);
        $this->faqs->store($request->input());

        return $this->redirectResponse($request, 'FAQs berhasil disimpan.');
    }

    /**
     * @param Faq              $faq
     * @param UpdateFaqRequest $request
     *
     * @return mixed
     */
    public function update(Faq $faq, UpdateFaqRequest $request)
    {
        $this->authorize('Manage Content');

        $this->faqs->update($faq, $request->input());

        return $this->redirectResponse($request, 'FAQs berhasil diupdate.');
    }

    /**
     * @param Faq    $faq
     * @param Request $request
     *
     * @return mixed
     */
    public function destroy(Faq $faq, Request $request)
    {
        $this->authorize('Manage Content');

        $this->faqs->destroy($faq);

        return $this->redirectResponse($request, 'FAQs telah dihapus!');
    }

    public function activeToggle(Faq $faq)
    {
        $this->authorize('Manage Content');
        $faq->update(['active' => ! $faq->active]);
    }

    public function up(Faq $faq, Faq $prev)
    {
        $this->authorize('Manage Content');
        $urutan = $faq->urutan;
        $faq->update(['urutan' => $prev->urutan]);
        $prev->update(['urutan' => $urutan]);
    } 

    public function down(Faq $faq, Faq $next)
    {
        $this->authorize('Manage Content');
        $urutan = $faq->urutan;
        $faq->update(['urutan' => $next->urutan]);
        $next->update(['urutan' => $urutan]);
    }     

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array|\Illuminate\Http\RedirectResponse
     */
    public function batchAction(Request $request)
    {
        $action = $request->get('action');
        $ids = $request->get('ids');

        switch ($action) {
            case 'destroy':
                $this->authorize('Manage Content');

                $this->faqs->batchDestroy($ids);

                return $this->redirectResponse($request, 'FAQs terpilih telah dihapus!');
                break;
            case 'activate':
                $this->authorize('Manage Content');

                $this->faqs->batchActivate($ids);

                return $this->redirectResponse($request, 'FAQs terpilih telah diaktifkan.');
                break;
            case 'deactivate':
                $this->authorize('Manage Content');

                $this->faqs->batchDeactivate($ids);

                return $this->redirectResponse($request, 'FAQs terpilih telah dinonaktifkan.');
                break;
        }

        return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
    }    
}
