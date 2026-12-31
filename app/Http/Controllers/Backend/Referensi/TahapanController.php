<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\Tahapan;
use Illuminate\Http\Request;
use App\Models\TahapanMundur;
use App\Utils\RequestSearchQuery;
use App\Models\TahapanMundurPeserta;
use App\Utils\RequestSearchQueryOracle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Repositories\Contracts\TahapanRepository;
use App\Http\Controllers\Backend\BackendController;

class TahapanController extends BackendController
{
  /**
   * @var TahapanRepository
   */
  protected $tahapans;

  /**
   * Create a new controller instance.
   *
   * @param TahapanRepository $tahapans
   */
  public function __construct(TahapanRepository $tahapans)
  {
    $this->tahapans = $tahapans;
  }

  public function all()
  {
    return $this->tahapans->select(['id', 'urutan', 'nama'])->actives()->orderBy('urutan', 'asc')->get();
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->tahapans->select(['id', 'urutan', 'nama', 'keterangan', 'active'])->actives();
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
    $query = $this->tahapans->query()->orderBy('urutan', 'ASC');

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'urutan',
          'nama',
        ],
        [
          'Urutan',
          'Nama',
        ],
        'tahapan'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'urutan',
      'nama',
      'active',
      'created_at',
    ]);
  }

  /**
   * @param Tahapan $tahapan
   *
   * @return Tahapan
   */
  public function show(Tahapan $tahapan)
  {
    return $tahapan;
  }

  public function tahap($urutan)
  {
    return $this->tahapans->query()->where('urutan', decrypt_hashid($urutan))->first();
  }

  /**
   * @param StoreTahapanRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi');

    $tahapan = $this->tahapans->make(
      $request->only(
        'urutan',
        'nama'
      )
    );

    $this->tahapans->save($tahapan, $request->input());

    return $this->redirectResponse($request, 'Tahapan berhasil disimpan.');
  }

  /**
   * @param Tahapan              $tahapan
   * @param UpdateTahapanRequest $request
   *
   * @return mixed
   */
  public function update(Tahapan $tahapan, Request $request)
  {
    $this->authorize('Manage Referensi');

    $tahapan->fill(
      $request->only('urutan', 'nama')
    );

    $this->tahapans->save($tahapan, $request->input());

    return $this->redirectResponse($request, 'Tahapan berhasil diupdate.');
  }

  /**
   * @param Tahapan    $tahapan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(Tahapan $tahapan, Request $request)
  {
    $this->authorize('Manage Referensi');

    $this->tahapans->destroy($tahapan);

    return $this->redirectResponse($request, 'Tahapan telah dihapus!');
  }

  public function activeToggle(Tahapan $tahapan)
  {
    $this->authorize('Manage Referensi');
    $tahapan->update(['active' => !$tahapan->active]);
  }

  public function up(Tahapan $tahapan, Tahapan $prev)
  {
    $this->authorize('Manage Referensi');
    $urutan = $tahapan->urutan;
    $tahapan->update(['urutan' => $prev->urutan]);
    $prev->update(['urutan' => $urutan]);
  }

  public function down(Tahapan $tahapan, Tahapan $next)
  {
    $this->authorize('Manage Referensi');
    $urutan = $tahapan->urutan;
    $tahapan->update(['urutan' => $next->urutan]);
    $next->update(['urutan' => $urutan]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Referensi');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->tahapans->batchDestroy($ids);

        return $this->redirectResponse($request, 'Tahapan terpilih telah dihapus!');
        break;
      case 'activate':
        $this->tahapans->batchActivate($ids);

        return $this->redirectResponse($request, 'Tahapan terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->tahapans->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Tahapan terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function searchTahapanMundur(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $nrk = optional(auth()->user()->profil)->nrk;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    if ($request->has('column')) {
      $column = $request->get('column');
      if (in_array($column, ['pelatihan_id', 'pelatihan_angkatan_id', 'jenis_tahapan', 'created_at'])) {
        $request->merge(['column' => 'tahapan_mundur.' . $column]);
      }
      if (in_array($column, ['peserta_id', 'tahapan_mundur_id', 'tahapan_dari', 'tahapan_ke'])) {
        $request->merge(['column' => 'tahapan_mundur_peserta.' . $column]);
      }
      if (in_array($column, ['nama', 'nik'])) {
        $request->merge(['column' => 'profil_peserta.' . $column]);
      }
      if ($column == 'pelatihan') $request->merge(['column' => 'ref_pelatihan.nama']);
      if ($column == 'pelatihanangkatan') $request->merge(['column' => 'ref_pelatihan_angkatan.nama']);
      if ($column == 'created_by') $request->merge(['column' => 'profil_admin.nama']);
    }

    $query = TahapanMundurPeserta::query()
      ->select([
        'tahapan_mundur.id',
        'tahapan_mundur.pelatihan_id',
        'tahapan_mundur.pelatihan_angkatan_id',
        'tahapan_mundur.jenis_tahapan',
        'tahapan_mundur_peserta.peserta_id',
        'tahapan_mundur_peserta.tahapan_mundur_id',
        // 'tahapan_mundur_peserta.tahapan_dari',
        // 'tahapan_mundur_peserta.tahapan_ke',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'ref_pelatihan.nama as pelatihan',
        'ref_pelatihan_angkatan.nama as pelatihanangkatan',
        'tahapan_mundur.created_at as tanggal_ditambahkan',
        'ref_tahapan.nama as tahapan_dari',
        'tahapan_ke.nama as tahapan_ke',
        'profil_admin.nama as created_by'
      ])
      ->join('tahapan_mundur', 'tahapan_mundur.id', '=', 'tahapan_mundur_peserta.tahapan_mundur_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'tahapan_mundur_peserta.peserta_id')
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.pelatihan_id', '=', 'ref_pelatihan.id')
      ->join('ref_tahapan', 'ref_tahapan.id', '=', 'tahapan_mundur_peserta.tahapan_dari')
      ->join('profil_admin', 'profil_admin.nrk', '=', 'tahapan_mundur.created_by')
      ->join('ref_skpd', 'ref_skpd.kode', '=', 'profil_admin.kode_skpd')
      // ->leftJoin('ref_skpd', function ($skpd) {
      //   $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      //     ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
      // })
      ->join(\DB::raw('ref_tahapan tahapan_ke'), 'tahapan_ke.id', '=', 'tahapan_mundur_peserta.tahapan_ke');

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query->groupBy([
      'tahapan_mundur_peserta.peserta_id',
      'tahapan_mundur_peserta.tahapan_mundur_id',
      // 'tahapan_mundur_peserta.tahapan_dari',
      // 'tahapan_mundur_peserta.tahapan_ke',
      // 'tahapan_mundur_peserta.created_at',
      'tahapan_mundur.id',
      'tahapan_mundur.pelatihan_id',
      'tahapan_mundur.pelatihan_angkatan_id',
      'tahapan_mundur.jenis_tahapan',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'ref_pelatihan.nama',
      'ref_pelatihan_angkatan.nama',
      'tahapan_mundur.created_at',
      'ref_tahapan.nama',
      'tahapan_ke.nama',
      'profil_admin.nama'
    ]);



    if ($request->get('exportData')) {
      $map = $query->get()->map(function ($row, $no) {
        return [
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'nik' => "" . $row->nik . " ",
          'nama_pelatihan' => "" . $row->pelatihan . " ",
          'nama_angkatan' => $row->pelatihanangkatan . " ",
          'nama_tahapan_dari' => $row->tahapan_dari . " ",
          'nama_tahapan_ke' => $row->tahapan_ke . " ",
          'tgl_dibuat' => $row->created_at,
        ];
      });

      // $mapping = function ($row) {
      //   return [
      //     'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
      //     'nik' => "" . $row->nik . " ",
      //     'nama_pelatihan' => "" . $row->pelatihan . " ",
      //     'nama_angkatan' => $row->pelatihanangkatan . " ",
      //     'nama_tahapan_dari' => $row->tahapan_dari . " ",
      //     'nama_tahapan_ke' => $row->tahapan_ke . " ",
      //     'tgl_dibuat' => $row->created_at,
      //   ];
      // };

      // $formats =         [
      //   'A' => NumberFormat::FORMAT_TEXT,
      //   'B' => NumberFormat::FORMAT_TEXT,
      //   'C' => NumberFormat::FORMAT_TEXT,
      //   'D' => NumberFormat::FORMAT_TEXT,
      //   'E' => NumberFormat::FORMAT_TEXT,
      //   'F' => NumberFormat::FORMAT_TEXT,
      //   'G' => NumberFormat::FORMAT_TEXT,
      // ];

      $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'ref_pelatihan.nama',
        'ref_pelatihan_angkatan.nama'
      ]);

      return $requestSearchQuery->fastExport($map, 'tahapan_mundur');

      // return $requestSearchQuery->export(
      //   [
      //     'nama',
      //     'nik',
      //     'nama_pelatihan',
      //     'nama_angkatan',
      //     'nama_tahapan_dari',
      //     'nama_tahapan_ke',
      //     'tgl_dibuat',
      //   ],
      //   [
      //     'Nama',
      //     'NIK',
      //     'Pelatihan',
      //     'Pelatihan Angkatan',
      //     'Tahapan Dari',
      //     'Tahapan Ke',
      //     'Tgl Dibuat',
      //   ],
      //   'tahapan_mundur',
      //   $formats,
      //   $mapping
      // );
    }

    $cache_key = TahapanMundurPeserta::CACHE_TAG . '-searchtahmun-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([TahapanMundurPeserta::CACHE_TAG, TahapanMundur::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'ref_pelatihan.nama',
        'ref_pelatihan_angkatan.nama'
      ]);
      return $requestSearchQuery->result([]);
    });
    return $data;
  }
}
