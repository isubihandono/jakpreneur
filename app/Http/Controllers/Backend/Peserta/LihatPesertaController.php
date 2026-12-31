<?php

namespace App\Http\Controllers\Backend\Peserta;

use Gate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\ProfilPendamping;
use App\Models\PesertaIndikator;
use App\Utils\RequestSearchQuery;
use App\Models\PesertaAktifHistory;
use App\Utils\RequestSearchQueryOracle;
use App\Http\Resources\PesertaIndex2Resource;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PesertaIdentifikasiResource;
use App\Http\Resources\PesertaAndProfilUsahaResource;
use App\Repositories\Contracts\ProfilPesertaRepository;

class LihatPesertaController extends BackendController
{
  /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new peserta as well as their
    | validation and creation.
   */

  protected $peserta;

  /**
   * RegisterController constructor.
   *
   * @param AccountRepository $peserta
   */
  public function __construct(ProfilPesertaRepository $peserta)
  {
    // $this->middleware('auth');

    $this->peserta = $peserta;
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
    $profil = auth()->user()->profil;
    $query = $this->peserta->select([
      'profil_peserta.id',
      'profil_peserta.ktp_jakarta',
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.kecamatan',
      'profil_peserta.created_at',
      'profil_peserta.active',
      'profil_peserta.is_verified'
    ]);

    //hanya tampilkan peserta yang didampingi user tersebut
    if (auth()->user()->isPendamping()) {
      $query = $query->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if ($request->indikator) {
      $query = $query->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
      ->where('profil_peserta.is_have_usaha', 1)
      ->groupBy([
        'profil_peserta.id',
        'profil_peserta.ktp_jakarta',
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.kecamatan',
        'profil_peserta.created_at',
        'profil_peserta.active',
        'profil_peserta.is_verified'
      ]);
    }
    if ($request->get('exportData')) {
      $get_nomor_perizinan = \DB::table('peserta_perizinan')
        ->select([
          'peserta_perizinan.peserta_id',
          'peserta_perizinan.alamat_usaha as alamat_usaha_perizinan',
          'peserta_perizinan.nomor as nomor_usaha_perizinan',
          \DB::raw('max(peserta_perizinan.created_at) as created_at')
        ])
        ->leftJoin('profil_peserta', 'profil_peserta.id', '=', 'peserta_perizinan.peserta_id')
        ->groupBy('peserta_perizinan.peserta_id', 'peserta_perizinan.alamat_usaha', 'peserta_perizinan.nomor');

      // //kita perlu mengetahui tahapan terakhir dari peserta pkt
      // //pertama kita cari tahapan peserta terakhir
      // $peserta_tahapan = \DB::table('peserta_tahapan')
      //   ->select([
      //     'peserta_tahapan.peserta_id',
      //     \DB::raw('max(tahapan_id) as tid')
      //   ])
      //   // ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_tahapan.peserta_id')
      //   ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
      //   ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');

      // if (!empty($kode_skpd)) {
      //   $skpd_ids = $this->mappingSkpd($kode_skpd);
      //   if (!auth()->user()->isAdminUmkm()) {
      //     $peserta_tahapan = $peserta_tahapan->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      //       ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      //       ->whereIn('ref_skpd.id', $skpd_ids);
      //   }
      // }

      // if (auth()->user()->isKasatpel()) {
      //   $kasatpel_id = optional(auth()->user()->profil)->id;
      //   $peserta_tahapan = $peserta_tahapan->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      // }

      // if (auth()->user()->isPendamping()) {
      //   $pendamping_id = optional(auth()->user()->profil)->id;
      //   $peserta_tahapan = $peserta_tahapan->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      // }

      // $peserta_tahapan = $peserta_tahapan->groupBy('peserta_tahapan.peserta_id');
      // //berikutnya kita cari tahu tahapan terakhir itu apa
      // $tahapan_terakhir = \DB::table('ref_tahapan')
      //   ->joinSub($peserta_tahapan, 'pt', function ($join) {
      //     $join->on('pt.tid', '=', 'ref_tahapan.id');
      //   })
      //   ->where('active', true);

      $tahapan_terakhir = config('rawquery.dashboard.tahapan_terakhir');


      $query = $this->peserta->query()
        ->select([
          'profil_peserta.id',
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.kecamatan',
          'profil_peserta.kelurahan',
          'profil_peserta.email',
          'profil_peserta.alamat',
          'profil_peserta.ponsel',
          'profil_peserta.created_at as tgl_daftar',
          'profil_pendamping.nama as pendamping_nama',
          'profil_pendamping.idphl',
          'profil_kasatpel.nama as kasatpel_nama',
          'profil_kasatpel.nrk',
          'profil_peserta.created_at',
          'profil_peserta.is_verified',
          'profil_peserta.active as profil_aktif',
          'ref_skpd.kode as kode_skpd',
          'ref_skpd.nama as skpd',
          'ref_pelatihan.nama as pelatihan',
          // 'tahapan.nama as tahapan',
          'ref_tahapan.nama AS tahapan',
          'ref_pelatihan_angkatan.nama as angkatan',
          'nomor_izin_usaha.alamat_usaha_perizinan',
          'nomor_izin_usaha.nomor_usaha_perizinan',
        ]);

      //perlu digrouping terkait peserta yang memiliki lebih dari 1 pks maka datanya akan redudant
      $query = $query
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
        // ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
        //   $join->on('tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id');
        // })
        // ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'tahapan.peserta_id')
        ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
        ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->leftJoin('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
        ->leftJoinSub($get_nomor_perizinan, 'nomor_izin_usaha', function ($join) {
          $join->on('nomor_izin_usaha.peserta_id', '=', 'profil_peserta.id');
        });

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
      $query = $query->where('ref_kelompok_sasaran.active', true)
        ->whereRaw(clean_and_trim($tahapan_terakhir) . ' = 1');

      if ($request->indikator) {
        $query = $query->where('profil_peserta.is_have_usaha', 1);
      }

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.alamat',
        'profil_peserta.ponsel',
        'profil_peserta.kecamatan',
        'profil_peserta.kelurahan',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
        'ref_skpd.nama',
        'ref_skpd.kode',
        'ref_pelatihan.nama',
        'tahapan.nama',
        'ref_pelatihan_angkatan.nama'
      ]);

      $map = $query->get()->map(function ($row) {
        $idphl = $row->idphl ? " (" . $row->idphl . ")" : "";
        $nrk = $row->nrk ? " (" . $row->nrk . ")" : "";

        return [
          'Nama Lengkap' => "" . $row->nama . " ",
          'NIK' => "" . $row->nik . " ",
          'Kecamatan' => $row->kecamatan,
          'Kelurahan' => $row->kelurahan,
          'Alamat' => $row->alamat,
          'Email' => $row->email,
          'Ponsel' => $row->ponsel . " ",
          'Kode SKPD' => "" . $row->kode_skpd . " ",
          'SKPD' => "" . $row->skpd . " ",
          'Pelatihan' => "" . $row->pelatihan . " ",
          'Nomor Perizinan' => "" . $row->nomor_usaha_perizinan . " ",
          'Alamat Usaha Perizinan' => "" . $row->alamat_usaha_perizinan . " ",
          'Tahapan' => "" . $row->tahapan . " ",
          'Angkatan' => "" . $row->angkatan . " ",
          'Kasatpel (NRK)' => $row->kasatpel_nama . $nrk,
          'Pendamping (IDPHL)' => $row->pendamping_nama . $idphl,
          'Tanggal Daftar' => Carbon::parse($row->tgl_daftar)->format('d-m-Y'),
        ];
      });

      return $requestSearchQuery->fastExport($map, 'peserta');
    }

    $request->merge(['req_profil_id' => $profil->id]);
    $cache_key = ProfilPeserta::CACHE_TAG . '-lihat-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG, PesertaIndikator::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
      ]);

      $result = $requestSearchQuery->result([]);
      return PesertaIndex2Resource::collection($result);
    });
    
    return $data;
   
  }

  public function searchHaveUsahaOnly(Request $request)
  {
    $profil = auth()->user()->profil;

    $query = $this->peserta->select([
      'profil_peserta.id',
      'profil_peserta.ktp_jakarta',
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.provinsi',
      'profil_peserta.kabupaten',
      'profil_peserta.kecamatan',
      'profil_peserta.kelurahan',
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.created_at',
      'profil_peserta.active',
      'profil_peserta.is_verified',
      'profil_peserta.is_have_usaha'
    ]);
    //hanya tampilkan peserta yang didampingi user tersebut
    if (auth()->user()->isPendamping()) {
      $query = $query->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    if ($request->filter == 'all') {
      if (auth()->user()->isKasatpel()) {
        $query = $query->where(function ($q) {
          $q->where('profil_peserta.is_verified', 1)
            ->orWhere('profil_peserta.is_verified', 2)
            ->orWhere('profil_peserta.is_verified', 0);
        });
      }
    } else{
      if ($request->filter == 'verif') {
        $query = $query->where('profil_peserta.is_verified', 2);
      } else
      if ($request->filter == 'ajukan') {
        $query = $query->where('profil_peserta.is_verified', 1);
      } else
      if ($request->filter == 'tolak') {
        $query = $query->where('profil_peserta.is_verified', 0);
      } else
      if ($request->filter == 'belum') {
        $query = $query->whereNull('profil_peserta.is_verified');
      }
    }


    $query = $query
    ->where('profil_peserta.active', 1)
    ->groupBy([
      'profil_peserta.id',
      'profil_peserta.ktp_jakarta',
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.provinsi',
      'profil_peserta.kabupaten',
      'profil_peserta.kecamatan',
      'profil_peserta.kelurahan',
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.created_at',
      'profil_peserta.active',
      'profil_peserta.is_verified',
      'profil_peserta.is_have_usaha'
    ])
    ->orderByRaw(config('database.default') == 'mysql' ? 'profil_peserta.is_have_usaha DESC' : 'profil_peserta.is_have_usaha DESC NULLS LAST');

    // $request->merge(['req_profil_id' => $profil->id]);
    if ($profil) {
      $request->merge(['req_profil_id' => $profil->id]);
    }

    $cache_key = ProfilPeserta::CACHE_TAG . '-lihat-have-usaha-' . $request->filter . $profil->id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG, PesertaIndikator::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
      ]);

      $result = $requestSearchQuery->result([]);
      return PesertaAndProfilUsahaResource::collection($result);
    });
    return $data;
  }

  public function validasiPeserta(Request $request)
  {
    $peserta = ProfilPeserta::findBySlug($request->slug);
    $peserta = $peserta->update(['is_verified' => $request->status]);

    return $this->redirectResponse($request, 'Validasi berhasil tersimpan.', 'success');
  }

  public function activeToggle($peserta)
  {
    $peserta = ProfilPeserta::findBySlug($peserta);
    $toggle = !$peserta->active;
    if ($peserta->update(['active' => $toggle])) {
      //sync active status with related user
      $user = $peserta->user;
      if ($user) {
        $user = $user->update(['active' => $toggle]);

        if ($user) {
          PesertaAktifHistory::create([
            'peserta_id' => $peserta->id,
            'kategori_id' => null,
            'status_aktif' => $peserta->active,
            'status_desc' => null,
          ]);
        }
      }
    }
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->peserta->batchDestroy($ids);

        return $this->redirectResponse($request, 'Hapus masal data peserta telah berhasil dilakukan!');
        break;
      case 'activate':
        $this->peserta->batchActivate($ids);

        return $this->redirectResponse($request, 'Peserta terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->peserta->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Peserta terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function identifikasiProfilPeserta(Request $request)
  {
    $peserta = ProfilPeserta::findBySlugOrFail($request->slug);

    $query = $this->peserta->query()
    ->where('profil_peserta.id', $peserta->id)->first();

    $request->merge(['req_profil_id' => $peserta->id]);
    $cache_key = ProfilPeserta::CACHE_TAG . '-identifikasi-peserta-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      return new PesertaIdentifikasiResource($query);
    });
    return $data;
  }
}
