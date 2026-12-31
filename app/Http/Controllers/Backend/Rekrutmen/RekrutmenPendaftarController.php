<?php

namespace App\Http\Controllers\Backend\Rekrutmen;

use Illuminate\Http\Request;
use App\Models\RekrutmenTahapan;
use App\Utils\RequestSearchQuery;
use App\Models\RekrutmenPendaftar;
use App\Http\Resources\PesertaRekrutmenResource;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\RekrutmenPendaftarRepository;

class RekrutmenPendaftarController extends BackendController
{
  /**
   * @var RekrutmenPendaftarRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param RekrutmenPendaftarRepository $repo
   */
  public function __construct(RekrutmenPendaftarRepository $repo)
  {
    $this->repo = $repo;
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->repo->select(['id', 'urutan', 'nama', 'keterangan', 'active'])->actives();
    return $query->orderBy('urutan', 'asc')->limit($limit)->get();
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
  public function search(RekrutmenTahapan $record, Request $request)
  {
    $query = $this->repo->query()
      ->select([
        'rekrutmen_pendaftar.id',
        'user_id',
        'nik',
        'rekrutmen_tahapan_id',
        'lulus',
        'penilai_id',
        'catatan',
        'rekrutmen_pendaftar.created_at',
        // \DB::raw('"" as nama'),
        // \DB::raw('"" as kecamatan'),
        // \DB::raw('"" as email'),
        // \DB::raw('"" as ponsel'),
        'users.name',
        'users.email',
        'users.ponsel',
        \DB::raw('NULL as status'),
      ])
      ->join('users', 'users.id', '=', 'rekrutmen_pendaftar.user_id')
      ->where('rekrutmen_tahapan_id', $record->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'users.name',
      'users.email',
    ]);

    if ($request->get('exportData')) {
      $mapping = function ($row) {
        $profil = $row->pendaftar->profil;
        // $pendaftar = $row->pendaftar;
        $status = $row->lulus ? 'LULUS' : 'TIDAK LULUS';
        if ($row->lulus === null) $status = 'BELUM DINILAI';
        return [
          'nama' => "" . $row->name . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'nik' => "" . $profil->nik . " ",
          'kecamatan' => $profil->kecamatan,
          'email' => $row->email,
          'ponsel' => $row->ponsel . " ",
          'tanggal_daftar' => $row->created_at . " ",
          'status' => $status,
        ];
      };

      $formats =         [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
        'D' => NumberFormat::FORMAT_TEXT,
        'E' => NumberFormat::FORMAT_TEXT,
        'F' => NumberFormat::FORMAT_TEXT,
      ];

      return $requestSearchQuery->export(
        [
          'nama',
          'nik',
          'kecamatan',
          'email',
          'ponsel',
          'tanggal_daftar',
          'status',
        ],
        [
          'Nama Lengkap',
          'NIK',
          'Kecamatan',
          'Email',
          'Ponsel',
          'Tanggal Daftar',
          'Status',
        ],
        'partisipan_seleksi',
        $formats,
        $mapping
      );
    }

    $result = $requestSearchQuery->result([
      'rekrutmen_pendaftar.id',
      'user_id',
      'nik',
      'rekrutmen_tahapan_id',
      'lulus',
      'rekrutmen_pendaftar.created_at',
      'penilai_id',
      'catatan',
    ]);

    $res = PesertaRekrutmenResource::collection($result);
    return $res;
  }

  /**
   * @param RekrutmenPendaftar $tahapan
   *
   * @return RekrutmenPendaftar
   */
  public function show(RekrutmenPendaftar $record)
  {
    return $record;
  }

  /**
   * @param StoreRekrutmenPendaftarRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $record = $this->repo->make(
      $request->only(
        'user_id',
        'nik',
        'rekrutmen_tahapan_id',
        'lulus',
        'catatan'
      )
    );

    try {
      $this->repo->save($record, $request->input());
    } catch (\Exception $ex) {
      //throw $th;
    }

    return $this->redirectResponse($request, 'Pendaftaran Seleksi berhasil disimpan.');
  }

  /**
   * @param RekrutmenPendaftar              $tahapan
   * @param UpdateRekrutmenPendaftarRequest $request
   *
   * @return mixed
   */
  public function update(RekrutmenPendaftar $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');
    $request->merge(['penilai_id' => auth()->user()->id]);
    $record->fill(
      $request->only(
        'user_id',
        'nik',
        'rekrutmen_tahapan_id',
        'lulus',
        'penilai_id',
        'catatan'
      )
    );

    $this->repo->save($record, $request->input());

    return $this->redirectResponse($request, 'Partisipan Seleksi berhasil diupdate.');
  }

  /**
   * @param RekrutmenPendaftar    $tahapan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(RekrutmenPendaftar $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD') || $this->authorize('Manage Referensi');

    $this->repo->destroy($record);

    return $this->redirectResponse($request, 'Partisipan Seleksi telah dihapus!');
  }

  public function activeToggle(RekrutmenPendaftar $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');
    $lulus = $this->repo->lulusToggle($record);
    return $this->redirectResponse($request, 'Status lulus partisipan', 'success', $lulus);
  }

  public function fail(RekrutmenPendaftar $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');
    $lulus = $this->repo->failed($record);
    return $this->redirectResponse($request, 'TIDAK LULUS');
  }

  public function pass(RekrutmenPendaftar $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');
    $lulus = $this->repo->passed($record);
    return $this->redirectResponse($request, 'LULUS');
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD') || $this->authorize('Manage Referensi');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->repo->batchDestroy($ids);

        return $this->redirectResponse($request, 'Partisipan Seleksi terpilih telah dihapus!');
        break;
      case 'activate':
        $this->repo->batchActivate($ids);

        return $this->redirectResponse($request, 'Partisipan Seleksi terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->repo->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Partisipan Seleksi terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
