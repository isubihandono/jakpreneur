<?php

namespace App\Http\Controllers\Backend;

use App\Models\Acara;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Repositories\Contracts\AcaraRepository;
use App\Models\Skpd;

class AcaraController extends BackendController
{
  /**
   * @var AcaraRepository
   */
  protected $repos;

  /**
 * Create a new controller instance.
 *
 * @param AcaraRepository $repos
 */

  public function __construct(AcaraRepository $repos)
  {
    $this->repos = $repos;
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 12;
    $sort = $request->sort;
    $query = $this->repos->select([
      'id',
      'nama_acara',
      'deskripsi_acara',
      'nama_penyelenggara',
      'jadwal_pelaksanaan_mulai',
      'jadwal_pelaksanaan_selesai',
      'lokasi',
      'penanggung_jawab',
      'no_hp_penanggung_jawab',
      'status_terlaksana',
      'active',
      'created_at'
      ])->actives();

      if ($sort == 'JanToMar') {
        $query->whereMonth('jadwal_pelaksanaan_mulai',1)
              ->orWhereMonth('jadwal_pelaksanaan_mulai',2)
              ->orWhereMonth('jadwal_pelaksanaan_mulai',3);
    } else if ($sort == 'AprToJun') {
      $query->whereMonth('jadwal_pelaksanaan_mulai', 4)
            ->orWhereMonth('jadwal_pelaksanaan_mulai', 5)
            ->orWhereMonth('jadwal_pelaksanaan_mulai', 6);
    } else if ($sort == 'JulToSep') {
      $query->whereMonth('jadwal_pelaksanaan_mulai', 7)
            ->orWhereMonth('jadwal_pelaksanaan_mulai', 8)
            ->orWhereMonth('jadwal_pelaksanaan_mulai', 9);
    } else if ($sort == 'OctToDec') {
      $query->whereMonth('jadwal_pelaksanaan_mulai', 10)
            ->orWhereMonth('jadwal_pelaksanaan_mulai', 11)
            ->orWhereMonth('jadwal_pelaksanaan_mulai', 12);
    } else if ($sort == 'newest') {
      $query->orderBy('created_at', 'DESC');
    } else if ($sort == date('m')) {
      $query->whereMonth('jadwal_pelaksanaan_mulai', date('m'));
    } else if ($sort == 'semua') {
      $query->get();
    }
    return $query->paginate($limit);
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
    $query = $this->repos->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama_acara',
          'status_terlaksana',
        ],
        [
          'Nama Acara',
          'Status terlaksana',
        ],
        'repos'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'nama_acara',
      'status_terlaksana',
      'active',
      'created_at',
      'updated_at',
    ]);
  }

  public function searchSKPD(Request $request)
  {
   $cari = Skpd::whereNotNull('id_induk');
    if ($request->search) {
      $cari = $cari->where('kode', $request->search);
    }

    return [
      'items' => $cari->get(),
    ];
  }

  /**
   * @param Acara
   *
   * @return Acara
   */
  public function show($acara)
  {
    $acara = Acara::findBySlugOrFail($acara);
    return $acara;
  }

  /**
   * @param StoreAcara Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Content');
    $acara = $this->repos->make(
      $request->only(
        'nama_acara',
        'deskripsi_acara',
        'nama_penyelenggara',
        'jadwal_pelaksanaan_mulai',
        'jadwal_pelaksanaan_selesai',
        'lokasi',
        'penanggung_jawab',
        'no_hp_penanggung_jawab',
        'status_terlaksana',
        'active'
      )
    );

    // dd($request->file('logo_image'));
    $this->repos->save($acara, $request->input(), $request->file('logo_image'));
    // $request->merge(['urutan'=>$this->repos->nextUrutan()]);
    // $this->repos->store($request->input());

    return $this->redirectResponse($request, 'Acara berhasil disimpan.');
  }

  /**
   * @param Acara
   * @param UpdateAcaraRequest
   *
   * @return mixed
   */
  public function update($acara, Request $request)
  {
    $this->authorize('Manage Content');
    $acara = Acara::findBySlugOrFail($acara);

    $acara->fill(
      $request->only('nama_acara',
        'deskripsi_acara',
        'nama_penyelenggara',
        'jadwal_pelaksanaan_mulai',
        'jadwal_pelaksanaan_selesai',
        'lokasi',
        'penanggung_jawab',
        'no_hp_penanggung_jawab',
        'status_terlaksana',
        'active')
    );

    $this->repos->save($acara, $request->input(), $request->file('logo_image'));

    return $this->redirectResponse($request, 'Acara berhasil diupdate.');
  }

  /**
   * @param Acara
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($acara, Request $request)
  {
    $this->authorize('Manage Content');
    $acara = Acara::findBySlugOrFail($acara);

    $this->repos->destroy($acara);

    return $this->redirectResponse($request, 'Acara telah dihapus!');
  }

  public function activeToggle($acara)
  {
    $this->authorize('Manage Content');
    $acara = Acara::findBySlugOrFail($acara);

    $acara->update(['active' => !$acara->active]);
  }


  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $action = $request->get('action');
    $id = $request->get('id');

    switch ($action) {
      case 'destroy':
        $this->authorize('Manage Content');

        $this->repos->batchDestroy($id);

        return $this->redirectResponse($request, 'Acara terpilih telah dihapus!');
        break;
      case 'activate':
        $this->authorize('Manage Content');

        $this->repos->batchActivate($id);

        return $this->redirectResponse($request, 'Acara terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->authorize('Manage Content');

        $this->repos->batchDeactivate($id);

        return $this->redirectResponse($request, 'Acara terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
