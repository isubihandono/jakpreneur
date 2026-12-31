<?php

namespace App\Http\Controllers\Backend\Rekrutmen;

use Illuminate\Http\Request;
use App\Models\TahapanSeleksi;
use App\Models\RekrutmenSeleksi;
use App\Models\RekrutmenTahapan;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\RekrutmenTahapanRepository;

class RekrutmenTahapanController extends BackendController
{
  /**
   * @var RekrutmenTahapanRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param RekrutmenTahapanRepository $repo
   */
  public function __construct(RekrutmenTahapanRepository $repo)
  {
    $this->repo = $repo;
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->repo->select(['id', 'nama', 'keterangan']);
    return $query->orderBy('created_at', 'desc')->limit($limit)->get();
  }

  /***
   * ambil tahapan rekrutmen sebelumnya untuk kebutuhan set tgl agar tidak konflik
   */
  public function prevTahapan(RekrutmenSeleksi $record, $urutan)
  {
    $prev = $record->tahapan()->where('urutan', '<', $urutan)->orderBy('urutan','desc')->first();
    return $prev;
  }

  /***
   * ambil tahapan rekrutmen sesudahnya untuk kebutuhan set tgl agar tidak konflik
   */
  public function nextTahapan(RekrutmenSeleksi $record, $urutan)
  {
    $next = $record->tahapan()->where('urutan', '>', $urutan)->orderBy('urutan','asc')->first();
    return $next;
  }

  public function listTahapanSeleksi(RekrutmenSeleksi $record)
  {
    $cari = $this->repo
      ->select([
        'id',
        'seleksi_id',
        'tahapan_seleksi_id',
        'keterangan',
        'tgl_mulai',
        'tgl_selesai',
        'tgl_pengumuman',
        'urutan',
        'inputer_id',
        'created_at',
      ])
      ->where('seleksi_id', $record->id)
      ->orderBy('urutan', 'ASC');

    return $cari->get();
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
  public function search($seleksi_id, Request $request)
  {
    $query = $this->repo->query()->where('seleksi_id', $seleksi_id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama',
      'keterangan',
      'tgl_mulai',
      'tgl_selesai',
      'tgl_pengumuman',
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama',
          'keterangan',
          'tgl_mulai',
          'tgl_selesai',
          'tgl_pengumuman',
        ],
        [
          'Nama Tahapan',
          'Keterangan',
          'Tanggal Mulai',
          'Tanggal Selesai',
          'Tanggal Pengumuman',
        ],
        'tahapan_seleksi'
      );
    }

    return $requestSearchQuery->result([
      'seleksi_id',
      'nama',
      'keterangan',
      'tgl_mulai',
      'tgl_selesai',
      'tgl_pengumuman',
      'urutan',
      'inputer_id',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param RekrutmenTahapan $repo
   *
   * @return RekrutmenTahapan
   */
  public function show(RekrutmenTahapan $record)
  {
    $seleksi = RekrutmenSeleksi::find($record->seleksi_id);
    $record->seleksi = $seleksi;
    return $record;
  }

  /**
   * @param StoreRekrutmenTahapanRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');
    $tid = $request->tahapan_seleksi_id;
    if (empty($tid))
    {
      $tid = $request->tahapan['id'];
    }
    $tahapan = TahapanSeleksi::find($tid);
    $request->merge(['tahapan_seleksi_id'=>$tid, 'inputer_id' => auth()->user()->id, 'urutan' => optional($tahapan)->urutan]);
    $record = $this->repo->make(
      $request->only(
        'seleksi_id',
        'tahapan_seleksi_id',
        'keterangan',
        'tgl_mulai',
        'tgl_selesai',
        'tgl_pengumuman',
        'urutan',
        'inputer_id'
      )
    );

    $this->repo->save($record, $request->input(), $request->file('file_upload'));

    return $this->redirectResponse($request, 'Tahapan Rekrutmen Pendamping berhasil diinput.');
  }

  /**
   * @param RekrutmenTahapan              $repo
   * @param UpdateRekrutmenTahapanRequest $request
   *
   * @return mixed
   */
  public function update(RekrutmenTahapan $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');

    $record->fill(
      $request->only(
        'keterangan',
        'tgl_mulai',
        'tgl_selesai',
        'tgl_pengumuman'
      )
    );

    $this->repo->save($record, $request->input(), $request->file('file_upload'));

    return $this->redirectResponse($request, 'Tahapan Rekrutmen berhasil diupdate.');
  }

  /**
   * @param RekrutmenTahapan    $repo
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(RekrutmenTahapan $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');

    $this->repo->destroy($record);

    return $this->redirectResponse($request, 'Pengumuman Rekrutmen telah dihapus!');
  }
}
