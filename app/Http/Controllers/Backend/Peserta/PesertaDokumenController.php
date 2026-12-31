<?php

namespace App\Http\Controllers\Backend\Peserta;

use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaDokumen;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Models\JenisDokumen;
use App\Repositories\Contracts\PesertaDokumenRepository;

class PesertaDokumenController extends BackendController
{
  /**
   * @var PesertaDokumenRepository
   */
  protected $peserta_dok;

  /**
   * Create a new controller instance.
   *
   * @param PesertaDokumenRepository $peserta_dok
   */
  public function __construct(PesertaDokumenRepository $peserta_dok)
  {
    $this->peserta_dok = $peserta_dok;
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->peserta_dok->select(['id','jenis_dokumen_id', 'nama', 'keterangan'])->actives();
    return $query->orderBy('created_at', 'desc')->limit($limit)->get();
  }

  public function searchAll($peserta, Request $request)
  {
    $peserta = ProfilPeserta::findBySlugOrFail($peserta);
    $query = $request->get('q');
    $cari = $this->peserta_dok
                      ->select(['id', 'jenis_dokumen_id', 'nama','keterangan','active','created_at'])
                      ->actives()
                      ->where('peserta_id',$peserta->id)
                      ->where("nama", 'like', "%$query%");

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
  public function search($peserta, Request $request)
  {
    $peserta = ProfilPeserta::findBySlug($peserta);
    $query = $this->peserta_dok->query()->where('peserta_id',$peserta->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query,[
      'nama',
      'keterangan',
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama',
          'keterangan',
        ],
        [
          'Nama Dokumen',
          'Keterangan',
        ],
        'peserta_dok'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'jenis_dokumen_id',
      'nama',
      'keterangan',
      'active',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param PesertaDokumen $peserta_dok
   *
   * @return PesertaDokumen
   */
  public function show($peserta_dok)
  {
    return PesertaDokumen::findBySlug($peserta_dok);
  }

  /**
   * @param StorePesertaDokumenRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Upload Dokumen Sendiri');

    $peserta_id = auth()->user()->profil->id;
    if ($request->has('jenisDokumen'))  //from pkt mobile
    {
      $request->merge(['jenis_dokumen'=>(array)json_decode($request->jenisDokumen)]);
    }
    $jenis_dokumen_id = $request->jenis_dokumen['id'];
    $nama_dokumen = empty($request->nama) ? $request->jenis_dokumen['nama'] : $request->nama;
    $request->merge(['peserta_id'=>$peserta_id,'jenis_dokumen_id'=>$jenis_dokumen_id,'nama'=>$nama_dokumen]);
    $peserta_dok = $this->peserta_dok->make(
      $request->only(
        'peserta_id',
        'jenis_dokumen_id',
        'nama',
        'keterangan'
      )
    );

    $this->peserta_dok->save($peserta_dok, $request->input(), $request->file('file'));

    return $this->redirectResponse($request, 'Dokumen berhasil disimpan.');
  }

  /**
   * @param PesertaDokumen              $peserta_dok
   * @param UpdatePesertaDokumenRequest $request
   *
   * @return mixed
   */
  public function update($peserta_dok, Request $request)
  {
    $this->authorize('Upload Dokumen Sendiri');
    $peserta_dok = PesertaDokumen::findBySlug($peserta_dok);

    if ($request->has('jenisDokumen'))  //from pkt mobile
    {
      $request->merge(['jenis_dokumen'=>(array)json_decode($request->jenisDokumen)]);
    }
    $jenis_dokumen_id = $request->jenis_dokumen['id'];
    $nama_dokumen = empty($request->nama) ? $request->jenis_dokumen['nama'] : $request->nama;
    $request->merge(['jenis_dokumen_id'=>$jenis_dokumen_id,'nama'=>$nama_dokumen]);
    $peserta_dok->fill(
      $request->only('jenis_dokumen_id', 'nama', 'keterangan')
    );

    $this->peserta_dok->save($peserta_dok, $request->input(), $request->file('file'));

    return $this->redirectResponse($request, 'Dokumen berhasil diupdate.');
  }

  /**
   * @param PesertaDokumen    $peserta_dok
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($peserta_dok, Request $request)
  {
    $this->authorize('Upload Dokumen Sendiri');

    $peserta_dok = PesertaDokumen::findBySlug($peserta_dok);
    $this->peserta_dok->destroy($peserta_dok);

    return $this->redirectResponse($request, 'Dokumen telah dihapus!');
  }

  public function activeToggle(PesertaDokumen $peserta_dok)
  {
    $this->authorize('Upload Dokumen Sendiri');
    $peserta_dok->update(['active' => !$peserta_dok->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Upload Dokumen Sendiri');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->peserta_dok->batchDestroy($ids);

        return $this->redirectResponse($request, 'Dokumen terpilih telah dihapus!');
        break;
      case 'activate':
        $this->peserta_dok->batchActivate($ids);

        return $this->redirectResponse($request, 'Dokumen terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->peserta_dok->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Dokumen terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function uploadKtp(Request $request)
  {
    $this->authorize('Upload Dokumen Sendiri');

    $peserta_id = auth()->user()->profil->id;
    $jenis_dokumen = JenisDokumen::where('id', $request->jenis_dokumen)->first();
    $jenis_dokumen_id = $jenis_dokumen->id;
    $nama_dokumen = $jenis_dokumen->nama;
    $request->merge(['peserta_id' => $peserta_id, 'jenis_dokumen_id' => $jenis_dokumen_id, 'nama' => $nama_dokumen]);
    $peserta_dok = $this->peserta_dok->make(
      $request->only(
        'peserta_id',
        'jenis_dokumen_id',
        'nama',
        'keterangan'
      )
    );

    // dd($peserta_dok);
    $this->peserta_dok->save($peserta_dok, $request->input(), $request->file('file'));

    return $this->redirectResponse($request, 'KTP berhasil disimpan.');
  }
}
