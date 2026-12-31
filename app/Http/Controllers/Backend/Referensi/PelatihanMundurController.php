<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\Pelatihan;
use Illuminate\Http\Request;
use App\Models\PesertaTahapan;
use App\Models\PelatihanMundur;
use App\Models\PesertaPelatihan;
use App\Utils\RequestSearchQuery;
use App\Models\PelatihanPemberkasan;
use App\Models\PelatihanMundurPeserta;
use App\Http\Resources\PesertaTahapanResource;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Resources\PesertaTahapanInfoResource;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PesertaPelatihanInfoResource;
use App\Repositories\Contracts\PelatihanMundurRepository;
use App\Http\Resources\PesertaPelatihanMundurResource;

class PelatihanMundurController extends BackendController
{
  /**
   * @var PelatihanMundurRepository
   */
  protected $pelatihan_mundur;

  /**
   * Create a new controller instance.
   *
   * @param PelatihanMundurRepository $pelatihan_mundur
   */
  public function __construct(PelatihanMundurRepository $pelatihan_mundur)
  {
    $this->pelatihan_mundur = $pelatihan_mundur;
  }

  public function all(Request $request)
  {
    return $this->pelatihan_mundur->select(['id', 'lokasi', 'nama', 'keterangan'])->actives()->orderBy('created_at')->get();
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->pelatihan_mundur
      ->select(['id', 'nama'])
      ->actives()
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
  public function search(Request $request)
  {
    $query = PelatihanMundur::select([
      'pelatihan_mundur.id',
      'pelatihan_mundur.pelatihan_id',
      'pelatihan_mundur.pelatihan_angkatan_id',
      'pelatihan_mundur.jenis_tanggal',
      'pelatihan_mundur.pelatihan_mulai',
      'pelatihan_mundur.pelatihan_selesai',
      'pelatihan_mundur.pemberkasan_mulai',
      'pelatihan_mundur.pemberkasan_selesai',
      'pelatihan_mundur.pelatihan_mulai_new',
      'pelatihan_mundur.pelatihan_selesai_new',
      'pelatihan_mundur.pemberkasan_mulai_new',
      'pelatihan_mundur.pemberkasan_selesai_new',
      'pelatihan_mundur.created_at',
    ])
      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'pelatihan_mundur.pelatihan_id')
      ->join('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'pelatihan_mundur.pelatihan_angkatan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      // ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'pelatihan_mundur.pelatihan_dari')
      // ->join(\DB::raw('ref_pelatihan AS pelatihan_ke'), 'pelatihan_ke.id', '=', 'pelatihan_mundur.pelatihan_ke')
      ->where('ref_pelatihan.nama', 'like', '%' . $request->get('search') . '%');

    if (auth()->user()->isAdminSkpd()) {
      $skpd = optional(auth()->user()->profil)->skpd;
      $query = $query->where('ref_skpd.kode', optional($skpd)->kode);
    }
    $query = $query->orderBy('pelatihan_mundur.id', 'ASC');

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    if ($request->get('exportData')) {
      $mapping = function ($row) {
        return [
          // 'id' => "" . $row->id . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'nama_pelatihan' => $row->pelatihan['nama'],
          'nama_angkatan' => $row->pelatihanangkatan['nama'],
          // 'jenis_tanggal_pelatihan' => $row->jenis_tanggal_pelatihan,
          'pemberkasan_mulai' => $row->pemberkasan_mulai . ' => ' . $row->pemberkasan_mulai_new,
          'pemberkasan_selesai' => $row->pemberkasan_selesai . ' => ' . $row->pemberkasan_selesai_new,
          'pelatihan_mulai' => $row->pelatihan_mulai . ' => ' . $row->pelatihan_mulai_new,
          'pelatihan_selesai' => $row->pelatihan_selesai . ' => ' . $row->pelatihan_selesai_new,
          'tgl_dibuat' => $row->created_at,
        ];
      };

      $formats =         [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
        'D' => NumberFormat::FORMAT_TEXT,
        'E' => NumberFormat::FORMAT_DATE_DATETIME,
        'F' => NumberFormat::FORMAT_DATE_DATETIME,
        'G' => NumberFormat::FORMAT_DATE_DATETIME,
      ];

      return $requestSearchQuery->export(
        [
          'nama_pelatihan',
          'nama_angkatan',
          'pemberkasan_mulai',
          'pemberkasan_selesai',
          'pelatihan_mulai',
          'pelatihan_selesai',
          'tgl_dibuat',
        ],
        [
          'Nama Pelatihan',
          'Angkatan',
          'Pemberkasan Mulai',
          'Pemberkasan Selesai',
          'Pelatihan Mulai',
          'Pelatihan Selesai',
          'Tgl Dibuat',
        ],
        'pelatihan_mundur',
        $formats,
        $mapping
      );
    }

    return $requestSearchQuery->result([]);
  }

  /**
   * @param PelatihanMundur $pelatihan_mundur
   *
   * @return Pelatihan
   */
  public function show(PelatihanMundur $pelatihan_mundur)
  {
    return $pelatihan_mundur;
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Pelatihan SKPD');
    // Tanggal Asal
    $pelatihan_mulai = \Carbon\Carbon::parse($request->pelatihan_mulai);
    $pelatihan_selesai = \Carbon\Carbon::parse($request->pelatihan_selesai);
    $pemberkasan_mulai = \Carbon\Carbon::parse($request->pemberkasan_mulai);
    $pemberkasan_selesai = \Carbon\Carbon::parse($request->pemberkasan_selesai);
    // Tanggal Baru
    $pelatihan_mulai_new = \Carbon\Carbon::parse($request->pelatihan_mulai_new);
    $pelatihan_selesai_new = \Carbon\Carbon::parse($request->pelatihan_selesai_new);
    $pemberkasan_mulai_new = \Carbon\Carbon::parse($request->pemberkasan_mulai_new);
    $pemberkasan_selesai_new = \Carbon\Carbon::parse($request->pemberkasan_selesai_new);

    $pelatihan_mundur = $this->pelatihan_mundur->make([
      'pelatihan_id' => $request->pelatihan['id'],
      'pelatihan_angkatan_id' => $request->pelatihan_angkatan['id'],
      'jenis_tanggal' => NULL,
      // 'jenis_tanggal' => $request->jenis_tanggal['id'],

      'pelatihan_mulai' => $pelatihan_mulai->format('Y-m-d H:i'),
      'pelatihan_selesai' => $pelatihan_selesai->format('Y-m-d H:i'),
      'pemberkasan_mulai' => $pemberkasan_mulai->format('Y-m-d H:i'),
      'pemberkasan_selesai' => $pemberkasan_selesai->format('Y-m-d H:i'),

      'pelatihan_mulai_new' => $pelatihan_mulai_new->format('Y-m-d H:i'),
      'pelatihan_selesai_new' => $pelatihan_selesai_new->format('Y-m-d H:i'),
      'pemberkasan_mulai_new' => $pemberkasan_mulai_new->format('Y-m-d H:i'),
      'pemberkasan_selesai_new' => $pemberkasan_selesai_new->format('Y-m-d H:i')
    ]);

    // dd($pelatihan_mundur);

    // $saved = $this->pelatihan_mundur->save($pelatihan_mundur, $request->input());
    $saved = $this->pelatihan_mundur->savePelatihanMundur($pelatihan_mundur, $request->input());

    if ($saved) {
      return response()->json([
        'status' => 'success',
        'message' => 'Pelatihan Mundur BERHASIL disimpan!',
        'model' => $pelatihan_mundur
      ]);
    }
    return response()->json([
      'status' => 'error',
      'message' => 'Pelatihan Mundur GAGAL disimpan!',
      'model' => null
    ]);

    // return $saved ? $this->redirectResponse($request, 'Pelatihan MundurBERHASIL disimpan!')
    //   : $this->redirectResponse($request, 'Pelatihan MundurGAGAL disimpan!');
  }

  /**
   * @param Pelatihan Mundur             $pelatihan_mundur
   * @param UpdatePelatihanRequest $request
   *
   * @return mixed
   */
  public function update(PelatihanMundur $pelatihan_mundur, Request $request)
  {
    $this->authorize('Manage Pelatihan MundurSKPD');
    $mulai = \Carbon\Carbon::parse($request->tanggal1);
    $selesai = \Carbon\Carbon::parse($request->tanggal2);
    $pelatihan_mundur->fill([
      'skpd_id' => $request->skpd['id'],
      // 'pelatihan_dokumen_id' => $request->dokumen['id'],
      'nama' => $request->nama,
      'lokasi' => $request->lokasi,
      'keterangan' => $request->keterangan,
      'tanggal1' => $mulai->format('Y-m-d H:i'),
      'tanggal2' => $selesai->format('Y-m-d H:i'),
      'berkas_lokasi' => $request->berkas_lokasi,
      'berkas_keterangan' => $request->berkas_keterangan,
      // 'validator' => $request->validator,
    ]);

    $saved = $this->pelatihan_mundur->save($pelatihan_mundur, $request->input());

    if ($saved) {
      return response()->json([
        'status' => 'success',
        'message' => 'Pelatihan Mundur BERHASIL disimpan!',
        'model' => $pelatihan_mundur
      ]);
    }
    return response()->json([
      'status' => 'error',
      'message' => 'Pelatihan Mundur GAGAL disimpan!',
      'model' => null
    ]);

    // return $saved ? $this->redirectResponse($request, 'Pelatihan Mundur BERHASIL diupdate.')
    //   : $this->redirectResponse($request, 'Pelatihan Mundur GAGAL diupdate!');
  }

  /**
   * @param PelatihanMundur   $pelatihan_mundur
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(PelatihanMundur $pelatihan_mundur, Request $request)
  {
    $this->authorize('Manage Pelatihan SKPD');

    try {
      $this->pelatihan_mundur->destroy($pelatihan_mundur);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Pelatihan Mundur tersebut tidak bisa dihapus! Jika Pelatihan Mundur tersebut terdapat Jadwal Pelatihan Mundur atau terdapat peserta yang mendaftar pelatihan tersebut dengan status belum diverifikasi berkasnya maka pelatihan tersebut tidak bisa dihapus.', 'error');
    }

    return $this->redirectResponse($request, 'Pelatihan Mundurtelah dihapus!');
  }

  public function activeToggle(PelatihanMundur $pelatihan_mundur)
  {
    $this->authorize('Manage Pelatihan SKPD');
    $pelatihan_mundur->update(['active' => !$pelatihan_mundur->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Manage Pelatihan SKPD');

    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->pelatihan_mundur->batchDestroy($ids);

        return $this->redirectResponse($request, 'Pelatihan Mundur terpilih telah dihapus!');
        break;
      case 'activate':
        $this->pelatihan_mundur->batchActivate($ids);

        return $this->redirectResponse($request, 'Pelatihan Mundur terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->pelatihan_mundur->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Pelatihan Mundur terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function pesertaAll(Request $request)
  {
    $pa_id = $request->get('search') ?? '';
    $jenis_tanggal_id = $request->get('search_jenis_tanggal') ?? '';

    $lastTahapan = PesertaTahapan::select('peserta_id', \DB::raw('MAX(tahapan_id) as t_id'))
      ->groupBy('peserta_tahapan.peserta_id');
    // if ($jenis_tanggal_id == 1){// Tanggal Pemberkasan
    $query = PesertaPelatihan::select('peserta_pelatihan.id', 'peserta_pelatihan.peserta_id')
      ->joinSub($lastTahapan, 'tahapan_peserta', function ($join) {
        $join->on('peserta_pelatihan.peserta_id', '=', 'tahapan_peserta.peserta_id');
      })
      // ->where('peserta_pelatihan.pelatihan_angkatan_id', $pa_id)
      ->when($pa_id, function ($q) use ($pa_id) {
        return $q->where('peserta_pelatihan.pelatihan_angkatan_id', $pa_id);
      })
      ->orderBy('peserta_pelatihan.id', 'ASC');

    $cache_key = PesertaPelatihan::CACHE_TAG . '-pesertaall-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaPelatihan::CACHE_TAG, PesertaTahapan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {

      $requestSearchQuery = new RequestSearchQuery($request, $query);

      $result = $requestSearchQuery->result([]);

      return PesertaPelatihanMundurResource::collection($result);
    });
    return $data;

    // }
    // } else if ($jenis_tanggal_id == 2){// Tanggal Verifikasi Berkas
    //   $query = PesertaPelatihan::select(
    //     'peserta_pelatihan.id',
    //     'peserta_pelatihan.peserta_id',
    //     'pelatihan_pemberkasan.tgl_verifikasi'
    //   )
    //   ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_pelatihan.peserta_kelompok_sasaran_id')
    //   ->join('pelatihan_pemberkasan', 'pelatihan_pemberkasan.peserta_pelatihan_id', '=', 'peserta_pelatihan.id')
    //   ->where('peserta_pelatihan.pelatihan_angkatan_id', $pa_id)
    //   ->where('peserta_kelompok_sasaran.kelompok_sasaran_id', '!=', '1')
    //   ->orderBy('peserta_pelatihan.id','ASC');

    //   $requestSearchQuery = new RequestSearchQuery($request, $query);

    //   return $requestSearchQuery->result([
    //     'peserta_pelatihan.id',
    //     'peserta_pelatihan.peserta_id',
    //     'pelatihan_pemberkasan.tgl_verifikasi'
    //     ]);

    // } else if ($jenis_tanggal_id == 3){// Tanggal Verifikasi Pelatihan Pendamping
    //   $query = PesertaPelatihan::select(
    //     'peserta_pelatihan.id',
    //     'peserta_pelatihan.peserta_id',
    //     'pelatihan_pemberkasan.tgl_verifikasi'
    //   )
    //   ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_pelatihan.peserta_kelompok_sasaran_id')
    //   ->join('pelatihan_pemberkasan', 'pelatihan_pemberkasan.peserta_pelatihan_id', '=', 'peserta_pelatihan.id')
    //   ->where('peserta_pelatihan.pelatihan_angkatan_id', $pa_id)
    //   ->where('peserta_kelompok_sasaran.kelompok_sasaran_id', '!=', '1')
    //   ->orderBy('peserta_pelatihan.id','ASC');

    //   $requestSearchQuery = new RequestSearchQuery($request, $query);

    //   return $requestSearchQuery->result([
    //     'peserta_pelatihan.id',
    //     'peserta_pelatihan.peserta_id',
    //     'pelatihan_pemberkasan.tgl_verifikasi'
    //     ]);

    // } else if ($jenis_tanggal_id == 4){// Tanggal Validasi Pelatihan Kasatpel
    //   $query = PesertaPelatihan::select(
    //     'peserta_pelatihan.id',
    //     'peserta_pelatihan.peserta_id',
    //     'pelatihan_pemberkasan.tgl_validasi'
    //   )
    //   ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_pelatihan.peserta_kelompok_sasaran_id')
    //   ->join('pelatihan_pemberkasan', 'pelatihan_pemberkasan.peserta_pelatihan_id', '=', 'peserta_pelatihan.id')
    //   ->where('peserta_pelatihan.pelatihan_angkatan_id', $pa_id)
    //   ->orderBy('peserta_pelatihan.id','ASC');

    //   $requestSearchQuery = new RequestSearchQuery($request, $query);

    //   return $requestSearchQuery->result([
    //     'peserta_pelatihan.id',
    //     'peserta_pelatihan.peserta_id',
    //     'pelatihan_pemberkasan.tgl_validasi'
    //     ]);

    // } else if ($jenis_tanggal_id == 5){// Tanggal Verifikasi Pendampingan Pendamping
    //   $query = PesertaPelatihan::select(
    //     'peserta_pelatihan.id',
    //     'peserta_pelatihan.peserta_id',
    //     'peserta_verifikasi_tahapan.tgl_verifikasi'
    //   )
    //   ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_pelatihan.peserta_kelompok_sasaran_id')
    //   ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'peserta_pelatihan.peserta_id')
    //   ->join('peserta_verifikasi_tahapan', 'peserta_verifikasi_tahapan.peserta_tahapan_id', '=', 'peserta_tahapan.id')
    //   ->where('peserta_pelatihan.pelatihan_angkatan_id', $pa_id)
    //   ->where('peserta_tahapan.tahapan_id', '6') // Tahapan pendampingan
    //   ->orderBy('peserta_pelatihan.id','ASC');

    //   $requestSearchQuery = new RequestSearchQuery($request, $query);

    //   return $requestSearchQuery->result([
    //     'peserta_pelatihan.id',
    //     'peserta_pelatihan.peserta_id',
    //     'pelatihan_pemberkasan.tgl_validasi'
    //     ]);

    // } else if ($jenis_tanggal_id == 6){// Tanggal Validasi Pendampingan Kasatpel
    //   $query = PesertaPelatihan::select(
    //     'peserta_pelatihan.id',
    //     'peserta_pelatihan.peserta_id',
    //     'peserta_validasi_tahapan.tgl_validasi'
    //   )
    //   ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_pelatihan.peserta_kelompok_sasaran_id')
    //   ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'peserta_pelatihan.peserta_id')
    //   ->join('peserta_validasi_tahapan', 'peserta_validasi_tahapan.peserta_tahapan_id', '=', 'peserta_tahapan.id')
    //   ->where('peserta_pelatihan.pelatihan_angkatan_id', $pa_id)
    //   ->where('peserta_tahapan.tahapan_id', '6') // Tahapan pendampingan
    //   ->orderBy('peserta_pelatihan.id','ASC');

    //   $requestSearchQuery = new RequestSearchQuery($request, $query);

    //   return $requestSearchQuery->result([
    //     'peserta_pelatihan.id',
    //     'peserta_pelatihan.peserta_id',
    //     'pelatihan_pemberkasan.tgl_validasi'
    //     ]);

    // }


  }

  public function searchTanggal(Request $request)
  {
    $pelatihan_id = $request->input('pelatihan_id') ?? '';
    $pelatihan_angkatan_id = $request->input('pelatihan_angkatan_id') ?? '';

    // if ($pelatihan_id && $pelatihan_angkatan_id){
    $pelatihan = Pelatihan::join('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.pelatihan_id', '=', 'ref_pelatihan.id')
      ->where('ref_pelatihan.id', $pelatihan_id)
      ->where('ref_pelatihan_angkatan.id', $pelatihan_angkatan_id)
      ->first();

    $berkas_mulai = \Carbon\Carbon::parse($pelatihan->berkas_mulai);
    $berkas_selesai = \Carbon\Carbon::parse($pelatihan->berkas_selesai);
    $pelatihan_mulai = \Carbon\Carbon::parse($pelatihan->mulai);
    $pelatihan_selesai = \Carbon\Carbon::parse($pelatihan->selesai);

    $status = 'success';
    $data = [
      'pelatihan_mulai' => $pelatihan_mulai->format('d-m-Y H:i'),
      'pelatihan_selesai' => $pelatihan_selesai->format('d-m-Y H:i'),
      'pemberkasan_mulai' => $berkas_mulai->format('d-m-Y H:i'),
      'pemberkasan_selesai' => $berkas_selesai->format('d-m-Y H:i')
    ];
    // }

    $result = [
      'status' => $status,
      'result' => $data
    ];

    return response()->json($result);
  }
}
