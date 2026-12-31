<?php

namespace App\Http\Controllers\Backend\Rekrutmen;

use Illuminate\Http\Request;
use App\Models\TahapanSeleksi;
use App\Models\RekrutmenSeleksi;
use App\Utils\RequestSearchQuery;
use App\Models\RekrutmenPendaftar;
use App\Http\Resources\PesertaRekrutmenResource;
use App\Http\Resources\RekrutmenTahapanResource;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\RekrutmenSeleksiRepository;

class RekrutmenSeleksiController extends BackendController
{
  /**
   * @var RekrutmenSeleksiRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param RekrutmenSeleksiRepository $repo
   */
  public function __construct(RekrutmenSeleksiRepository $repo)
  {
    $this->repo = $repo;
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->repo->select(['id', 'nama', 'keterangan']);
    return $query->orderBy('created_at', 'desc')->limit($limit)->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $skpd = optional(optional(auth()->user())->profil)->skpd;
    $cari = $this->repo
      ->select(['id', 'nama', 'isi', 'keterangan', 'created_at'])
      ->where("nama", 'like', "%$query%");
    if (!empty(optional($skpd)->kode)) {
      $cari = $cari->where('kode_skpd', optional($skpd)->kode);
    }
    return [
      'items' => $cari->get(),
    ];
  }

  //hanya pengumuman yang sedang tayang
  public function listPublished()
  {
    $skpd = optional(optional(auth()->user())->profil)->skpd;
    $cari = $this->repo
      ->select([
        'id',
        'kode_skpd',
        'nama',
        'tgl_published',
        'tgl_unpublished',
        'published',
        'catatan',
      ])
      ->where('tgl_published', '<=', date('Y-m-d H:i:s'))
      ->where('tgl_unpublished', '>=', date('Y-m-d H:i:s'))
      ->where('published', true);
    if (!empty(optional($skpd)->kode)) {
      $cari = $cari->where('kode_skpd', optional($skpd)->kode);
    }
    return $cari->get();
  }

  //hanya pengumuman yang sedang tayang
  public function searchPublished(Request $request)
  {
    $query = $this->repo->query()
      ->where('tgl_published', '<=', date('Y-m-d H:i:s'))
      ->where('tgl_unpublished', '>=', date('Y-m-d H:i:s'))
      ->where('published', true);


    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama',
      'keterangan',
    ]);

    // if ($request->get('exportData')) {
    //   return $requestSearchQuery->export(
    //     [
    //       'nama',
    //       'keterangan',
    //     ],
    //     [
    //       'Nama Dokumen',
    //       'Keterangan',
    //     ],
    //     'repo'
    //   );
    // }

    return $requestSearchQuery->result([
      'id',
      'kode_skpd',
      'nama',
      'isi',
      'keterangan',
      'tgl_published',
      'tgl_unpublished',
      'published',
      'created_at',
      'updated_at',
      'catatan',
    ]);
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
    $skpd = optional(auth()->user()->profil)->skpd;
    $query = $this->repo->query();
    if ($skpd && !auth()->user()->isAdminUmkm()) {
      $query = $query->where('kode_skpd', optional($skpd)->kode);
    }

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama',
    ]);

    // if ($request->get('exportData')) {
    //   return $requestSearchQuery->export(
    //     [
    //       'nama',
    //       'keterangan',
    //     ],
    //     [
    //       'Nama Dokumen',
    //       'Keterangan',
    //     ],
    //     'repo'
    //   );
    // }

    return $requestSearchQuery->result([
      'id',
      'kode_skpd',
      'nama',
      'isi',
      'keterangan',
      'tgl_published',
      'tgl_unpublished',
      'published',
      'created_at',
      'catatan',
    ]);
  }

  //hanya menampilkan pengumuman yang buka pendaftaran
  public function searchBuka(Request $request)
  {
    $query = $this->repo->query()->select(['rekrutmen_seleksi.id',
      'rekrutmen_seleksi.kode_skpd',
      'rekrutmen_seleksi.nama',
      // 'ref_skpd.nama as nama_skpd',
      'rekrutmen_seleksi.isi',
      'rekrutmen_seleksi.keterangan',
      'rekrutmen_seleksi.tgl_published',
      'rekrutmen_seleksi.tgl_unpublished',
      'rekrutmen_seleksi.published',
      'rekrutmen_seleksi.created_at',
      'rekrutmen_seleksi.updated_at',
      'rekrutmen_seleksi.catatan',
    ])
      // ->join('ref_skpd', 'ref_skpd.kode', 'rekrutmen_seleksi.kode_skpd')
      ->where('tgl_published', '<=', date('Y-m-d H:i:s'))
      ->where('tgl_unpublished', '>=', date('Y-m-d H:i:s'))
      ->where('published', true);

    $request->merge(['paging' => false]);
    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'rekrutmen_seleksi.nama',
      'ref_skpd.nama',
    ]);

    $result = $requestSearchQuery->result([
      'rekrutmen_seleksi.id',
      'rekrutmen_seleksi.kode_skpd',
      'rekrutmen_seleksi.nama',
      'ref_skpd.nama nama_skpd',
      'rekrutmen_seleksi.isi',
      'rekrutmen_seleksi.keterangan',
      'rekrutmen_seleksi.tgl_published',
      'rekrutmen_seleksi.tgl_unpublished',
      'rekrutmen_seleksi.published',
      'rekrutmen_seleksi.created_at',
      'rekrutmen_seleksi.updated_at',
      'rekrutmen_seleksi.catatan',
    ]);

    //karena hasil query masih bercampur antara yang masih buka dan sudah tutup maka perlu difilter
    $buka = [];
    if ($result['data']) {
      $buka = $result['data']->filter(function ($item) {
        $itm = $item->toArray();
        return $itm['status_registrasi'] === 'Buka';
      });

      //tambahkan status saya
      $buka = $buka->map(function ($item) {
        $item->sudah_mendaftar = false;
        $tahapOne = $item->tahapan->sortby('urutan')->first();
        if ($tahapOne) {
          $ada = $tahapOne->partisipan->firstWhere('user_id', auth()->user()->id);
          if ($ada) {
            $item->sudah_mendaftar = true;
          }
        }
        return $item;
      });
    }
    $open = $buka->paginate($request->perPage)->toArray();
    $open['data'] = array_values($open['data']);
    return $open;
  }

  //hanya menampilkan pengumuman yang saya ikuti
  public function searchRekrutmenSaya(Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping Sendiri');

    $tahapan1 = TahapanSeleksi::actives()->orderBy('urutan', 'asc')->first();
    //jika tidak ada tahapan aktif maka berarti kosong
    if (!$tahapan1) return ['data' => null, 'total' => 0];

    $query = $this->repo->select([
      'rekrutmen_seleksi.id',
      'rekrutmen_seleksi.kode_skpd',
      'rekrutmen_seleksi.nama',
      'rekrutmen_seleksi.isi',
      'rekrutmen_seleksi.keterangan',
      'rekrutmen_seleksi.tgl_published',
      'rekrutmen_seleksi.tgl_unpublished',
      'rekrutmen_seleksi.published',
      'rekrutmen_seleksi.catatan',
      'rekrutmen_seleksi.created_at',
      'rekrutmen_seleksi.updated_at',
    ])
      ->join('rekrutmen_tahapan', 'rekrutmen_seleksi.id', '=', 'rekrutmen_tahapan.seleksi_id')
      ->join('rekrutmen_pendaftar', 'rekrutmen_tahapan.id', '=', 'rekrutmen_pendaftar.rekrutmen_tahapan_id')
      ->where('rekrutmen_tahapan.tahapan_seleksi_id', $tahapan1->id)
      ->where('rekrutmen_pendaftar.user_id', auth()->user()->id)
      ->whereYear('rekrutmen_seleksi.created_at', \Carbon\Carbon::now()->format('Y'));

    // $requestSearchQuery = new RequestSearchQuery($request, $query, [
    //   'rekrutmen_seleksi.nama',
    // ]);

    // $result = $requestSearchQuery->result([
    //   'rekrutmen_seleksi.id',
    //   'rekrutmen_seleksi.kode_skpd',
    //   'rekrutmen_seleksi.nama',
    //   'rekrutmen_seleksi.isi',
    //   'rekrutmen_seleksi.keterangan',
    //   'rekrutmen_seleksi.tgl_published',
    //   'rekrutmen_seleksi.tgl_unpublished',
    //   'rekrutmen_seleksi.published',
    //   'rekrutmen_seleksi.created_at',
    //   'rekrutmen_seleksi.updated_at',
    // ]);

    $data = $query->get();
    $data = $data->map(function ($item){
      $tahap = $item->tahapan_aktif;
      $o = $item->toArray();
      $o['status_saya'] = null;
      if (empty($tahap)) {
        return $o;
      }
      $saya = $tahap->partisipan()->where('user_id', auth()->user()->id)->first();
      if ($saya && $tahap->has_upload)
      {
        $o['status_saya'] = $saya->lulus;
      }
      return $o;
    });

    $out = ['data' => $data, 'total' => count($data)];

    return response()->json($out);
  }

  //hanya menampilkan pengumuman yang minta dipublish
  public function searchPublishing(Request $request)
  {
    $query = $this->repo->query()->whereNull('published');

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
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
        'repo'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'nama',
      'isi',
      'keterangan',
      'tgl_published',
      'tgl_unpublished',
      'published',
      'catatan',
      'created_at',
      'updated_at',
    ]);
  }

  /**
   * @param RekrutmenSeleksi $repo
   *
   * @return RekrutmenSeleksi
   */
  public function show($record)
  {
    $record = RekrutmenSeleksi::findBySlug($record);
    if (auth()->guest()) return $record;
    //tambahkan infomasi sudah mendaftar dan status saya di tiap tahapan seleksi jika masyarakat atau pendamping yang request
    $user = auth()->user();
    $out = $record->toArray();
    $out['sudah_mendaftar'] = false;
    $out['ikut_rekrutmen'] = $user->ikut_rekrutmen;
    $out['sedang_rekrutmen'] = $user->sedang_rekrutmen;
    $out['lulus_rekrutmen'] = $user->sudah_lulus_rekrutmen;
    // $record->sudah_mendaftar = false; //sudah mendaftar di seleksi tersebut
    // $record->ikut_rekrutmen = $user->ikut_rekrutmen;  //sudah pernah ikut seleksi
    // $record->sedang_rekrutmen = $user->sedang_rekrutmen;  //sedang mengukuti proses seleksi
    $tahapans = $record->tahapan;
    $tahapOne = $tahapans->sortby('urutan')->first();
    $ada = null;
    if ($tahapOne) {
      $ada = $tahapOne->partisipan()->where('user_id', auth()->user()->id)->first();
      if ($ada) {
        $out['sudah_mendaftar'] = true;
        // $record->sudah_mendaftar = true;
      }
    }
    $tahapans = $tahapans->map(function ($item) use ($ada){
      $first_tahapan = $ada;
      $item->status_saya = null;
      $ada = $item->partisipan()->where('user_id', auth()->user()->id)->first();
      if ($ada && $item->has_upload) { //jika sudah upload pengumuman maka hasilnya bisa diketahui partisipan
        $item['status_saya'] = $ada->lulus;
      }
      //status kelulusan tahapan pertama
      $item['status_tahap_pertama'] =  $first_tahapan ? $first_tahapan->lulus : null;

      return $item;
    });
    // dd($tahapans);
    // $record->tahapan_saya = $tahapans;
    $out['tahapan'] = $tahapans ? RekrutmenTahapanResource::collection($tahapans) : [];
    return response()->json($out);
  }

  /**
   * @param StoreRekrutmenSeleksiRequest $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');
    $skpd = optional(auth()->user()->profil)->skpd;

    if (empty(optional($skpd)->kode)) return $this->redirectResponse($request, 'Anda tidak mempunyai SKPD. Hanya admin SKPD yang dapat membuat pengumuman rekrutmen!', 'error');
    $request->merge(['kode_skpd' => optional($skpd)->kode]);
    $record = $this->repo->make(
      $request->only(
        'kode_skpd',
        'nama',
        'isi',
        'keterangan',
        'tgl_published',
        'tgl_unpublished'
      )
    );

    $result = $this->repo->save($record, $request->input(), $request->file('file_upload'));

    return $this->redirectResponse($request, 'Pengumuman Rekrutmen Pendamping berhasil diinput.', 'success', $result);
  }

  /**
   * @param RekrutmenSeleksi              $repo
   * @param UpdateRekrutmenSeleksiRequest $request
   *
   * @return mixed
   */
  public function update(RekrutmenSeleksi $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');

    $record->fill(
      $request->only(
        'nama',
        'isi',
        'keterangan',
        'catatan',
        'tgl_published',
        'tgl_unpublished',
        'published'
      )
    );

    $result = $this->repo->save($record, $request->input(), $request->file('file_upload'));

    return $this->redirectResponse($request, 'Pengumuman Rekrutmen berhasil diupdate.', 'success', $result);
  }

  public function mendaftar(RekrutmenSeleksi $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping Sendiri');

    if ($record->status_registrasi == 'Tutup') {
      return $this->redirectResponse($request, 'Pendaftaran Seleksi sudah ditutup.', 'warning');
    }

    $pendaftar = auth()->user();

    try {
      $result = $this->repo->mendaftar($record, $pendaftar);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Pendaftaran seleksi tidak bisa diproses! ERROR: ' . $ex->getMessage() . $record->nama, 'error');
    }

    return $this->redirectResponse($request, 'Anda sudah terdaftar di seleksi ' . $record->nama, 'success', $result);
  }


  /**
   * @param RekrutmenSeleksi    $repo
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(RekrutmenSeleksi $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');

    $this->repo->destroy($record);

    return $this->redirectResponse($request, 'Pengumuman Rekrutmen telah dihapus!');
  }

  public function publish(RekrutmenSeleksi $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');
    // $record->update([
    //   'tgl_published' => $request->tgl_published,
    //   'tgl_unpublished' =>  $request->tgl_unpublished,
    //   'published' => true,
    //   'publisher_id' => auth()->user()->id,
    // ]);
    $request->merge(['published' => true, 'publisher_id' => auth()->user()->id]);
    $record->fill(
      $request->only(
        'tgl_published',
        'tgl_unpublished',
        'published',
        'catatan',
        'publisher_id'
      )
    );

    $result = $this->repo->save($record, $request->input());
    return $this->redirectResponse($request, 'Pengumuman Rekrutmen bisa ditampilkan.');
  }

  public function unpublish(RekrutmenSeleksi $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');
    // $record->update(['published' => false, 'publisher_id' => auth()->user()->id]);
    $request->merge(['published' => false, 'publisher_id' => auth()->user()->id]);
    $record->fill(
      $request->only(
        'tgl_published',
        'tgl_unpublished',
        'published',
        'catatan',
        'publisher_id'
      )
    );

    $result = $this->repo->save($record, $request->input());
    return $this->redirectResponse($request, 'Pengumuman Rekrutmen tidak ditampilkan.');
  }

  public function requestPublish(RekrutmenSeleksi $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');
    // $record->update([
    //   'published' => null,
    //   'tgl_published' => $request->tgl_published,
    //   'tgl_unpublished' =>  $request->tgl_unpublished,
    // ]);
    $request->merge(['published' => null]);
    $record->fill(
      $request->only(
        'tgl_published',
        'tgl_unpublished',
        'published'
      )
    );
    $result = $this->repo->save($record, $request->input());
    return $this->redirectResponse($request, 'Permintaan Tampilkan Pengumuman Rekrutmen telah dikirimkan untuk diproses.');
  }

  public function approvePublish(RekrutmenSeleksi $record, Request $request)
  {
    $this->authorize('Manage Rekrutmen Pendamping SKPD');

    $record->fill(
      $request->only(
        'tgl_published',
        'tgl_unpublished',
        'published',
        'catatan'
      )
    );

    $result = $this->repo->save($record, $request->input());

    return $this->redirectResponse($request, 'Pengumuman Rekrutmen telah diupdate.', 'success', $result);
  }

  public function searchPeserta(Request $request)
  {
    $latestStaging = RekrutmenPendaftar::selectRaw("user_id, max(rekrutmen_tahapan_id) tid")->groupBy("user_id");
    $query = RekrutmenPendaftar::
    join('users', 'users.id', 'rekrutmen_pendaftar.user_id')
    ->join('rekrutmen_tahapan', 'rekrutmen_tahapan.id', 'rekrutmen_pendaftar.rekrutmen_tahapan_id')
    ->join('rekrutmen_seleksi', 'rekrutmen_seleksi.id', 'rekrutmen_tahapan.seleksi_id')
    ->join('ref_tahapan_seleksi', 'ref_tahapan_seleksi.id', 'rekrutmen_tahapan.tahapan_seleksi_id')
    ->leftJoin('ref_skpd', 'ref_skpd.kode', 'rekrutmen_seleksi.kode_skpd')
    ->whereIn("rekrutmen_pendaftar.id", function ($query) use ($latestStaging) {
      $query->select("id")
        ->from("rekrutmen_pendaftar")
        ->joinSub($latestStaging, 'latest', function ($join) {
          $join->on('rekrutmen_pendaftar.user_id', '=', 'latest.user_id')
            ->on('rekrutmen_pendaftar.rekrutmen_tahapan_id', '=', 'latest.tid');
        });
    });

    if(auth()->user()->isAdminSkpd()) {
      $skpd = optional(auth()->user()->profil)->skpd;
      $kode_skpd = str_replace('000', '%', $skpd->kode);
      if($skpd->is_skpd){
        $query = $query->where('rekrutmen_seleksi.kode_skpd', 'like', "%$kode_skpd%");
      }
      else {
        $query = $query->where('rekrutmen_seleksi.kode_skpd', $skpd->kode);
      }
    }

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'rekrutmen_pendaftar.nik',
      'users.name',
      'users.email',
      'rekrutmen_seleksi.nama',
      'ref_tahapan_seleksi.nama',
      'ref_skpd.nama'
    ]);

    if ($request->get('exportData')) {
      $mapping = function ($row) {
        return [
          'nik' => "" . $row->nik . " ",
          'name' => "" . $row->name . " ",
          'email' => $row->email,
          'ponsel' => $row->ponsel,
          'seleksi_nama' => $row->seleksi_nama . " ",
          'seleksi_skpd' => $row->seleksi_skpd,
          'tahapan' => $row->tahapan,
        ];
      };
      $formats = [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
        'D' => NumberFormat::FORMAT_TEXT,
        'F' => NumberFormat::FORMAT_TEXT,
        'G' => NumberFormat::FORMAT_TEXT,
      ];

      return $requestSearchQuery->export(
        [
          'rekrutmen_pendaftar.nik',
          'users.name',
          'users.email',
          'users.ponsel',
          'rekrutmen_seleksi.nama as seleksi_nama',
          'ref_skpd.nama as seleksi_skpd',
          'ref_tahapan_seleksi.nama as tahapan',
        ],
        [
          'NIK',
          'Nama Lengkap',
          'Email',
          'Telepon',
          'Seleksi',
          'SKPD',
          'Tahapan',
        ],
        'peserta_seleksi',
        $formats,
        $mapping
      );
    }

    return $requestSearchQuery->result([
      'rekrutmen_pendaftar.*',
    ]);
  }

  public function searchPesertaDetail(Request $request)
  {
    $year = \Carbon\Carbon::now()->format('Y');
    if ($request->has('column')) {
      if ($request->column == 'created_at') $request->merge(['column' => 'rekrutmen_pendaftar.created_at']);
    }
    $latestStaging = RekrutmenPendaftar::selectRaw("user_id, max(rekrutmen_tahapan_id) tid")->groupBy("user_id");
    $query = RekrutmenPendaftar::
    join('users', 'users.id', 'rekrutmen_pendaftar.user_id')
    ->join('rekrutmen_tahapan', 'rekrutmen_tahapan.id', 'rekrutmen_pendaftar.rekrutmen_tahapan_id')
    ->join('rekrutmen_seleksi', 'rekrutmen_seleksi.id', 'rekrutmen_tahapan.seleksi_id')
    ->join('ref_tahapan_seleksi', 'ref_tahapan_seleksi.id', 'rekrutmen_tahapan.tahapan_seleksi_id')
    ->join('ref_skpd', function ($skpd) use ($year) {
      $skpd->on('ref_skpd.kode', '=', 'rekrutmen_seleksi.kode_skpd')
      ->where('ref_skpd.tahun_aktif', $year);
    })
    ->whereIn("rekrutmen_pendaftar.id", function ($query) use ($latestStaging) {
      $query->select("id")
        ->from("rekrutmen_pendaftar")
        ->joinSub($latestStaging, 'latest', function ($join) {
          $join->on('rekrutmen_pendaftar.user_id', '=', 'latest.user_id')
            ->on('rekrutmen_pendaftar.rekrutmen_tahapan_id', '=', 'latest.tid');
        });
    });

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if ($request->jenis == 'tahapan') {
      $query = $query->where('ref_tahapan_seleksi.urutan', $request->param);
    } else {
      $kode = str_replace('000', '%', $request->param);
      $query = $query->where('rekrutmen_seleksi.kode_skpd', 'like', "%$kode%");
    }

    if($request->tahun !== 'all') {
      $query = $query->whereYear('rekrutmen_pendaftar.created_at', $request->tahun);
    }

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'rekrutmen_pendaftar.nik',
      'users.name',
      'users.email',
      'rekrutmen_seleksi.nama',
      'ref_tahapan_seleksi.nama',
      'ref_skpd.nama'
    ]);

    if ($request->get('exportData')) {
      $mapping = function ($row) {
        return [
          'nik' => "" . $row->nik . " ",
          'name' => "" . $row->name . " ",
          'email' => $row->email,
          'ponsel' => $row->ponsel,
          'seleksi_nama' => $row->seleksi_nama . " ",
          'seleksi_skpd' => $row->seleksi_skpd,
          'tahapan' => $row->tahapan,
        ];
      };
      $formats = [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
        'D' => NumberFormat::FORMAT_TEXT,
        'F' => NumberFormat::FORMAT_TEXT,
        'G' => NumberFormat::FORMAT_TEXT,
      ];

      return $requestSearchQuery->export(
        [
          'rekrutmen_pendaftar.nik',
          'users.name',
          'users.email',
          'users.ponsel',
          'rekrutmen_seleksi.nama as seleksi_nama',
          'ref_skpd.nama as seleksi_skpd',
          'ref_tahapan_seleksi.nama as tahapan',
        ],
        [
          'NIK',
          'Nama Lengkap',
          'Email',
          'Telepon',
          'Seleksi',
          'SKPD',
          'Tahapan',
        ],
        'peserta_seleksi',
        $formats,
        $mapping
      );
    }

    $res = $requestSearchQuery->result([
      'rekrutmen_pendaftar.*',
    ]);

    return PesertaRekrutmenResource::collection($res);
  }
}
