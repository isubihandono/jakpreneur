<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Models\PesertaPemasaran;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Models\PesertaKelompokSasaran;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PesertaPemasaranRepository;

class PesertaPemasaranController extends BackendController
{
  /**
   * @var PesertaPemasaranRepository
   */
  protected $pemasaran;

  /**
   * Create a new controller instance.
   *
   * @param PesertaPemasaranRepository $pemasaran
   */
  public function __construct(PesertaPemasaranRepository $pemasaran)
  {
    $this->pemasaran = $pemasaran;
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->pemasaran->select(['id', 'nama', 'keterangan'])->actives();
    return $query->orderBy('created_at', 'desc')->limit($limit)->get();
  }

  public function searchAll($pks = null, Request $request)
  {
    $query = $request->get('q');
    $cari = $this->pemasaran
      ->select([
        'id',
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'nama',
        'lokasi',
        'mulai',
        'selesai',
        'penyelenggara',
        'keterangan',
        'created_at',
        'updated_at',
      ])
      ->where("nama", 'like', "%$query%");

    $pks = $pks ? PesertaKelompokSasaran::findBySlug($pks) : null;
    if ($pks) {
      $cari = $cari->where('peserta_kelompok_sasaran_id', $pks->id);
    }

    return [
      'items' => $cari->get(),
    ];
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
  public function search($pks, Request $request)
  {
    $pks = PesertaKelompokSasaran::findBySlug($pks);
    if (!$pks) {
      throw new GeneralException('Parameter Peserta Kelompok Sasaran tidak ada/tidak ditemukan.');
    }

    $query = $this->pemasaran
      ->query()
      ->where('peserta_id', auth()->user()->profil->id)
      ->where('peserta_kelompok_sasaran_id', $pks->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'peserta_id',
          'peserta_kelompok_sasaran_id',
          'nama',
          'lokasi',
          'mulai',
          'selesai',
          'penyelenggara',
          'keterangan',
        ],
        [
          'Nama Peserta',
          'Kelompok Sasaran',
          'Event',
          'Lokasi',
          'Mulai',
          'Selesai',
          'Penyelenggara',
          'Keterangan',
        ],
        'pemasaran'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'peserta_id',
      'peserta_kelompok_sasaran_id',
      'nama',
      'lokasi',
      'mulai',
      'selesai',
      'penyelenggara',
      'keterangan',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param PesertaPemasaran $pemasaran_usaha
   *
   * @return PesertaPemasaran
   */
  public function show($pemasaran_usaha)
  {
    return PesertaPemasaran::findBySlug($pemasaran_usaha);
  }

  /**
   * @param StorePesertaPemasaranRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Pemasaran Sendiri');

    $mulai = \Carbon\Carbon::parse($request->mulai);
    $selesai = \Carbon\Carbon::parse($request->selesai);
    $request->merge(['mulai' => $mulai, 'selesai' => $selesai]);

    $pemasaran = $this->pemasaran->make(
      $request->only(
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'nama',
        'lokasi',
        'mulai',
        'selesai',
        'penyelenggara',
        'keterangan'
      )
    );

    $saved = $this->pemasaran->save($pemasaran, $request->input(), $request->file('foto'));

    return $saved ? $this->redirectResponse($request, 'Pemasaran Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Pemasaran Usaha GAGAL disimpan!', 'error');
  }

  /**
   * @param PesertaPemasaran              $pemasaran
   * @param UpdatePesertaPemasaranRequest $request
   *
   * @return mixed
   */
  public function update($pemasaran_usaha, Request $request)
  {
    $this->authorize('Manage Pemasaran Sendiri');

    $pemasaran_usaha = PesertaPemasaran::findBySlug($pemasaran_usaha);

    $mulai = \Carbon\Carbon::parse($request->mulai);
    $selesai = \Carbon\Carbon::parse($request->selesai);
    $request->merge(['mulai' => $mulai, 'selesai' => $selesai]);

    if ($request->has('gambarEvent')) {  //needed for pkt mobile
      $request->merge(['gambar' => (array) json_decode($request->gambarEvent)]);
    }

    $pemasaran_usaha->fill(
      $request->only(
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'nama',
        'lokasi',
        'mulai',
        'selesai',
        'penyelenggara',
        'keterangan'
      )
    );

    $saved = $this->pemasaran->save($pemasaran_usaha, $request->input(), $request->file('foto'));

    return $saved ? $this->redirectResponse($request, 'Pemasaran Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Pemasaran Usaha GAGAL disimpan!', 'error');
  }

    /**
   * @param PesertaPemasaran              $pemasaran
   * @param UpdatePesertaPemasaranRequest $request
   *
   * @return mixed
   */
  public function post($pemasaran_usaha, Request $request)
  {
    $this->authorize('Manage Pemasaran Sendiri');

    $pemasaran_usaha = PesertaPemasaran::findBySlug($pemasaran_usaha);

    $mulai = \Carbon\Carbon::parse($request->mulai);
    $selesai = \Carbon\Carbon::parse($request->selesai);
    $request->merge(['mulai' => $mulai, 'selesai' => $selesai]);

    if ($request->has('gambarEvent')) {  //needed for pkt mobile
      $request->merge(['gambar' => (array) json_decode($request->gambarEvent)]);
    }

    $pemasaran_usaha->fill(
      $request->only(
        'peserta_id',
        'peserta_kelompok_sasaran_id',
        'nama',
        'lokasi',
        'mulai',
        'selesai',
        'penyelenggara',
        'keterangan'
      )
    );

    $saved = $this->pemasaran->save($pemasaran_usaha, $request->input(), $request->file('foto'));

    return $saved ? $this->redirectResponse($request, 'Pemasaran Usaha BERHASIL disimpan.')
      : $this->redirectResponse($request, 'Pemasaran Usaha GAGAL disimpan!', 'error');
  }

  /**
   * @param PesertaPemasaran    $pemasaran
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($pemasaran_usaha, Request $request)
  {
    $this->authorize('Manage Pemasaran Sendiri');
    $pemasaran_usaha = PesertaPemasaran::findBySlug($pemasaran_usaha);

    $this->pemasaran->destroy($pemasaran_usaha);

    return $this->redirectResponse($request, 'Pemasaran Usaha telah dihapus!');
  }

  public function activeToggle($pemasaran_usaha)
  {
    $this->authorize('Manage Pemasaran Sendiri');
    $pemasaran_usaha = PesertaPemasaran::findBySlug($pemasaran_usaha);
    $pemasaran_usaha->update(['active' => !$pemasaran_usaha->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Pemasaran Sendiri');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->pemasaran->batchDestroy($ids);

        return $this->redirectResponse($request, 'Pemasaran Usaha terpilih telah dihapus!');
        break;
      case 'activate':
        $this->pemasaran->batchActivate($ids);

        return $this->redirectResponse($request, 'Pemasaran Usaha terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->pemasaran->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Pemasaran Usaha terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
