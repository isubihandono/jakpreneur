<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\Target;
use App\Models\TargetHistory;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Repositories\Contracts\TargetRepository;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use Carbon\Carbon;

class TargetController extends BackendController
{
  /**
   * @var TargetRepository
   */
  protected $targets;

  /**
   * Create a new controller instance.
   *
   * @param TargetRepository $targets
   */
  public function __construct(TargetRepository $targets)
  {
    $this->targets = $targets;
  }

  public function all()
  {
    return $this->targets->select(['id', 'urutan', 'nama'])->actives()->orderBy('urutan', 'asc')->get();
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->targets->select(['id', 'urutan', 'nama', 'keterangan', 'active'])->actives();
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
  public function search(Request $request)
  {

    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '22';
    // die($this->kode_skpd);

    $query = Target::query()
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_target.skpd_id')
      ->where('ref_skpd.kode', $kode_skpd)
      // ->where('ref_target.tahun', 'like', '%'.$request->get('search').'%')
      // ->orWhere('ref_skpd.nama', 'like', '%'.$request->get('search').'%')
      ->orderBy('ref_target.id', 'ASC');
    // dd($query->toSql());

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, 'target', [
        'ref_target.tahun',
        'ref_target.target'
      ]);

      return $requestSearchQuery->export(
        [
          'tahun',
          'target',
        ],
        [
          'Tahun',
          'Target',
        ]
      );
    }

    return $requestSearchQuery->result([
      'ref_target.id',
      'ref_target.skpd_id',
      'ref_target.tahun',
      'ref_target.target',
      'ref_target.created_at'
    ]);
  }

  /**
   * @param Target $target
   *
   * @return Target
   */
  public function show(Target $target)
  {
    return $target;
  }

  public function tahap($urutan)
  {
    return $this->targets->query()->where('urutan', decrypt_hashid($urutan))->first();
  }

  /**
   * @param StoreTargetRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $dt = new Carbon($request->tahun);
    $tahun = $dt->format('Y');

    $cekData = $this->targets->cekData($request->skpd['id'], $tahun);

    if ($cekData == 0) {
      $targets = $this->targets->make([
        'skpd_id' => $request->skpd['id'],
        'tahun' => $tahun,
        'target' => $request->target,
      ]);

      $saved = $this->targets->save($targets, $request->input());

      if ($saved) {
        $getData = $this->targets->getData($request->skpd['id'], $tahun);
        // dd($getData);
        $history = [
          'jenis' => 'INS',
          'waktu' => Carbon::now(),
          'skpd_id' => $request->skpd['id'],
          'target_sebelumnya' => null,
          'target' => $request->target,
          'tahun' => $tahun,
          'ref_target_id' => $getData ? $getData[0]['id'] : null
        ];

        $this->saveTargetHistory($history);

        return response()->json([
          'status' => 'success',
          'message' => 'Target BERHASIL disimpan!',
          'model' => $targets
        ]);
      }
      return response()->json([
        'status' => 'error',
        'message' => 'Target GAGAL disimpan!',
        'model' => null
      ]);
    } else {
      return response()->json([
        'status' => 'error',
        'message' => 'Target GAGAL disimpan! SKPD dan tahun tidak boleh sama.',
        'model' => null
      ]);
    }
  }

  /**
   * @param Target              $tahapan
   * @param UpdateTargetRequest $request
   *
   * @return mixed
   */
  public function update(Target $target, Request $request)
  {
    $this->authorize('Manage Target');

    $tahun = \Carbon\Carbon::parse($request->tahun);

    $target->fill([
      'skpd_id' => $request->skpd['id'],
      'tahun' => $request->tahun,
      'target' => $request->target,
    ]);

    $getData = $this->targets->getData($request->skpd['id'], $request->tahun);
    $saved = $this->targets->save($target, $request->input());

    if ($saved) {
      $history = [
        'jenis' => 'UPD',
        'waktu' => Carbon::now(),
        'skpd_id' => $request->skpd['id'],
        'target_sebelumnya' => $getData ? $getData[0]['target'] : null,
        'target' => $request->target,
        'tahun' => $tahun->format('Y'),
        'ref_target_id' =>  $getData ? $getData[0]['id'] : null,
      ];
      $this->saveTargetHistory($history);

      return response()->json([
        'status' => 'success',
        'message' => 'Target BERHASIL disimpan!',
        'model' => $target
      ]);
    }
    return response()->json([
      'status' => 'error',
      'message' => 'Target GAGAL disimpan!',
      'model' => null
    ]);
  }

  /**
   * @param Target    $tahapan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(Target $target, Request $request)
  {
    $this->authorize('Manage Target');

    if ($this->targets->destroy($target)) {
      $history = [
        'jenis' => 'DEL',
        'waktu' => Carbon::now(),
        'skpd_id' => $target->skpd['id'],
        'target_sebelumnya' => null,
        'target' => $target->target,
        'tahun' => $target->tahun,
        'ref_target_id' =>  $target->id,
      ];
      $this->saveTargetHistory($history);
    }

    return $this->redirectResponse($request, 'Target telah dihapus!');
  }

  public function activeToggle(Target $target)
  {
    $this->authorize('Manage Target');
    $target->update(['active' => !$target->active]);
  }

  public function up(Target $target, Target $prev)
  {
    $this->authorize('Manage Target');
    $urutan = $target->urutan;
    $target->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down(Target $target, Target $next)
  {
    $this->authorize('Manage Target');
    $urutan = $target->urutan;
    $target->update(['urutan' => $next->urutan]);
    $next->update(['urutan' => $urutan]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Target');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->targets->batchDestroy($ids);

        return $this->redirectResponse($request, 'Target terpilih telah dihapus!');
        break;
      case 'activate':
        $this->targets->batchActivate($ids);

        return $this->redirectResponse($request, 'Target terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->targets->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Target terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function pesertaAll(Request $request)
  {
    $pa_id = $request->get('search') ?? '';

    $query = PesertaPelatihan::query()
      ->where('peserta_pelatihan.pelatihan_angkatan_id', $pa_id)
      ->orderBy('peserta_pelatihan.id', 'ASC');

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    return $requestSearchQuery->result([
      'peserta_pelatihan.id',
      'peserta_pelatihan.peserta_id',
      'peserta_pelatihan.status',
    ]);
  }

  public function saveTargetHistory($data)
  {
    $history = TargetHistory::create($data);
    return $history;
  }

  public function searchHistory(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '22';
    // die($this->kode_skpd);

    $query = TargetHistory::query()
      ->join('ref_skpd', 'ref_skpd.id', '=', 'target_history.skpd_id');
    if ($request->search) {
      $query->where('target_history.ref_target_id', $request->search);
    }
    $query->where('ref_skpd.kode', $kode_skpd)
      ->orderBy('waktu', 'ASC');

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    return $requestSearchQuery->result([
      'target_history.*',
    ]);
  }
}
