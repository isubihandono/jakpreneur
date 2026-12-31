<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Models\PesertaKurasiDetail;
use Gate;
use Carbon\Carbon;
use App\Models\Skpd;
use App\Models\User;
use App\Models\V2PilihWilayahPendamping;
use App\Models\ProfilKasatpel;
use App\Http\Resources\KasatpelIndexResource;
use App\Models\Kecamatan;
use Hashids\Hashids;
use App\Models\Tahapan;
use Illuminate\Http\Request;
use App\Models\PesertaPraPkt;
use App\Models\ProfilPeserta;
use App\Services\WhatsappApi;
use App\Models\PesertaDokumen;
use App\Models\PesertaTahapan;
use App\Models\PesertaIndikator;
use App\Models\PesertaPelatihan;
use App\Models\ProfilMulaiUsaha;
use App\Models\ProfilPendamping;
use App\Models\V2\ProfilUsaha;
use Illuminate\Support\Facades\DB;
use App\Models\PengajuanPindahSkpd;
use App\Models\PesertaAktifHistory;
use App\Exceptions\GeneralException;
use function GuzzleHttp\json_encode;
use App\Models\PesertaKelompokSasaran;
use App\Models\ProfilMeningkatkanUsaha;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\PesertaIndexResource;
use App\Http\Resources\PesertaGantiSkpdResource;
use App\Http\Resources\PesertaIndikatorResource;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\ProfilPesertaNonDkiResource;
use App\Http\Resources\PesertaSetPendampingResource;
use App\Http\Resources\ProfilPesertaMinimumResource;
use App\Http\Resources\ProfilPesertaAndUsahaResource;
use App\Repositories\Contracts\ProfilPesertaRepository;
use App\Repositories\Contracts\PengajuanPindahSkpdRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;


class PesertaController extends BackendController
{
  /*
    |--------------------------------------------------------------------------
    | PesertaController
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new peserta as well as their
    | validation and creation.
   */

  protected $peserta, $pindah_skpd;

  private $cc = [ //custom column search
    'pendamping' => 'profil_pendamping.nama',
    'kasatpel' => 'profil_kasatpel.nama'
  ];
  /**
   * PesertaController constructor.
   *
   * @param AccountRepository $peserta
   */
  public function __construct(ProfilPesertaRepository $peserta, PengajuanPindahSkpdRepository $pindah_skpd)
  {
    $this->peserta = $peserta;
    $this->pindah_skpd = $pindah_skpd;
  }


  public function getActiveCounter()
  {
    return $this->peserta->query()->actives()->count();
  }

  public function show($peserta)
  {
    if (
      Gate::check('Manage Peserta Pendamping')
      || Gate::check('Lihat Peserta Pendamping')
      || Gate::check('Manage Peserta SKPD')
      || Gate::check('Lihat Peserta SKPD')
      || auth()->user()->profil->slug_path == $peserta
    ) {
      return ProfilPeserta::findBySlug($peserta);
    }

    abort(403, 'Unauthorized action.');
  }

  public function showMinimum($peserta)
  {
    if (
      Gate::check('Manage Peserta Pendamping')
      || Gate::check('Lihat Peserta Pendamping')
      || Gate::check('Manage Peserta SKPD')
      || Gate::check('Lihat Peserta SKPD')
      || auth()->user()->profil->slug_path == $peserta
    ) {
      $pp = ProfilPeserta::findBySlug($peserta);
      return new ProfilPesertaMinimumResource($pp);
    }

    abort(403, 'Unauthorized action.');
  }

  public function showMinimumByNik($peserta)
  {
    $pp = ProfilPeserta::where('nik', $peserta)->first();
    return $pp ? new ProfilPesertaAndUsahaResource($pp) : ['data' => null];
  }

  public function checkPhone(Request $request)
  {
    $nik = $request->nik;
    $phone = $request->phone;
    $exist = DB::connection(config('database.replica'))->table('profil_peserta')
    ->where('ponsel', $phone)
    ->where('nik', '!=', $nik)
    ->where('active', 1)
    ->first();

    if ($exist) {
      return response()->json(['valid' => false, 'data' => ['message' => 'Maaf ponsel tersebut sudah terdaftar sebelumnya.']]);
    }
    return response()->json(['valid' => true, 'data' => ['message' => 'Belum ada yang mendaftarkan ponsel tersebut.']]);

    return $result;
  }

  public function checkMail(Request $request)
  {
    $nik = $request->nik;
    $email = $request->email;
    $exist = DB::connection(config('database.replica'))->table('profil_peserta')
    ->where('email', $email)
    ->where('nik', '!=', $nik)
    ->first();

    if ($exist) {
      return response()->json(['valid' => false, 'data' => ['message' => 'Maaf email tersebut sudah terdaftar sebelumnya.']]);
    }
    return response()->json(['valid' => true, 'data' => ['message' => 'Belum ada yang mendaftarkan email tersebut.']]);

    return $result;
  }

  public function exist(Request $request)
  {
    $ada_pra = PesertaPraPkt::query()->where('nik', $request->nik)->first();

    if ($ada_pra) {
      $result = [
        'status' => true,
        'location' => 'prapkt',
        'data' => $ada_pra
      ];
    } else {
      $ada_user = User::query()->where('username', $request->nik)->first();
      if ($ada_user) {
        $result = [
          'status' => true,
          'location' => 'user',
          'data' => $ada_user->profil
        ];
      } else {
        $result = [
          'status' => false,
          'location' => null,
          'data' => null
        ];
      }
    }

    return $result;
  }

  public function searchPivot($params, Request $request)
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($params);
    $params = collect(json_decode(pack("H*", $decode)));
    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');
    // dd($params);
    $tahun = $params->firstWhere('tipe', 'tahun');
    $skpd = $params->firstWhere('tipe', 'skpd');
    $lokasi = $params->firstWhere('tipe', 'lokasi');
    $tahapan = $params->firstWhere('tipe', 'tahapan');
    $gender = $params->firstWhere('tipe', 'gender');
    $stat_profUsaha = $params->firstWhere('tipe', 'status');
    $kelompok_sasaran = $params->firstWhere('tipe', 'kelompok_sasaran');

    if ($tahapan) {
      $tahapan = Tahapan::where('urutan', $tahapan->kode)->first();
    }
    $tahun = $tahun->kode;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    } else {
      $skpd = optional(auth()->user()->profil)->skpd;
      $kode_skpd = optional($skpd)->kode;
    }

    if (!empty($kode_skpd)) {
      $id_skpd = Skpd::where('kode', $kode_skpd)->first();
      $ukpd = ProfilPeserta::join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=','profil_peserta.id')
      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->where('ref_skpd.id_induk', $id_skpd->id)->count();
    }

    $pks = $this->getPKS($kode_skpd, $tahun);
    $tahapan_terakhir = config('rawquery.dashboard.tahapan_terakhir');

    $query = ProfilPeserta::query()
    ->select([
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'profil_peserta.active',
      'profil_peserta.registered_by',
      'profil_peserta.created_at',
      'peserta_kelompok_sasaran.periode'
    ]);

    $query = $query
      ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_tahapan', 'peserta_tahapan.peserta_kelompok_sasaran_id', '=', 'peserta_kelompok_sasaran.id');

    // if (!$stat_profUsaha) {
    //   $query = $query->join('peserta_tahapan', 'peserta_tahapan.peserta_kelompok_sasaran_id', '=', 'peserta_kelompok_sasaran.id');
    // }

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $query = $query->whereIn('ref_skpd.id', $skpd_ids);
    }

    if ($tahapan) {
      $query = $query->where('peserta_tahapan.tahapan_id', $tahapan->id);
    }

    if ($gender) {
      $query = $query->where('profil_peserta.jenis_kelamin', $gender->kode);
    }

    if ($kelompok_sasaran) {
      $query = $query->where('peserta_kelompok_sasaran.kelompok_sasaran_id', $kelompok_sasaran->kode);
    }

    if ($lokasi) {
      if ($lokasi->kode == 'prop') {
        $query = $query->where('profil_peserta.provinsi', $lokasi->filter);
      }
      if ($lokasi->kode == 'kab') {
        $query = $query->where('profil_peserta.kabupaten', $lokasi->filter);
      }
      if ($lokasi->kode == 'kec') {
        $query = $query->where('profil_peserta.kecamatan', $lokasi->filter);
      }
      if ($lokasi->kode == 'kel') {
        $query = $query->where('profil_peserta.kelurahan', $lokasi->filter);
      }
    }

    if ($stat_profUsaha) {
      if ($stat_profUsaha->kode == "sudah") {
        $query = $query->where('profil_peserta.is_have_usaha', 1);
      } else if ($stat_profUsaha->kode == "tidak") {
        $query = $query->where('profil_peserta.is_have_usaha', 0);
      } else if ($stat_profUsaha->kode == "belum") {
        $query = $query->whereNull('profil_peserta.is_have_usaha');
      }

      $query = $query->where('ref_kelompok_sasaran.active', true)
        ->whereRaw(clean_and_trim($tahapan_terakhir) . ' = 1')
        ->groupBy([
          'profil_peserta.id',
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.alamat',
          'profil_peserta.kecamatan',
          'profil_peserta.active',
          'profil_peserta.registered_by',
          'profil_peserta.created_at',
          'peserta_kelompok_sasaran.periode'
        ]);
    }

    // export excel
    if ($request->get('exportData')) {
      $query = ProfilPeserta::query()
        ->select([
          'profil_peserta.id',
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.kecamatan',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_pendamping.nama as pendamping_nama',
          'profil_pendamping.idphl',
          'profil_kasatpel.nama as kasatpel_nama',
          'profil_kasatpel.nrk',
          'profil_peserta.created_at as tgl_dibuat',
          'profil_peserta.active as profil_aktif',
          'ref_skpd.nama as skpd',
          'ref_pelatihan.nama as pelatihan',
          'ref_tahapan.nama as tahapan',
          'ref_pelatihan_angkatan.nama as angkatan',
        ])
        ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
          $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
        })
        ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

        //   if (!$stat_profUsaha) {
          // }
      $query = $query->join('peserta_tahapan', 'peserta_tahapan.peserta_kelompok_sasaran_id', '=', 'peserta_kelompok_sasaran.id')->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
      ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->leftJoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

      if (!empty($kode_skpd)) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }

      // if (!empty($kode_skpd)) {
      //   $skpd_ids = $this->mappingSkpd($kode_skpd);
      //   $query = $query->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id');
      //   if ($lokasi) {
      //     $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      //   } else {
      //     $query = $query->where(function ($skpd) use ($lokasi, $kode_skpd, $ukpd, $id_skpd) {
      //       $skpd = $skpd->where('ref_skpd.kode', $kode_skpd);
      //       if (!$lokasi) {
      //         if ($ukpd > 0) {
      //           $skpd = $skpd->orWhere('ref_skpd.id_induk', $id_skpd->id);
      //         }
      //       }
      //     });
      //   }
      // } else {
      //   $query = $query->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id');
      // }

      if ($tahapan) {
        $query = $query->where('peserta_tahapan.tahapan_id', $tahapan->id);
      }

      if ($gender) {
        $query = $query->where('profil_peserta.jenis_kelamin', $gender->kode);
      }

      if ($kelompok_sasaran) {
        $query = $query->where('peserta_kelompok_sasaran.kelompok_sasaran_id', $kelompok_sasaran->kode);
      }

      if ($lokasi) {
        if ($lokasi->kode == 'prop') {
          $query = $query->where('profil_peserta.provinsi', $lokasi->filter);
        }
        if ($lokasi->kode == 'kab') {
          $query = $query->where('profil_peserta.kabupaten', $lokasi->filter);
        }
        if ($lokasi->kode == 'kec') {
          $query = $query->where('profil_peserta.kecamatan', $lokasi->filter);
        }
        if ($lokasi->kode == 'kel') {
          $query = $query->where('profil_peserta.kelurahan', $lokasi->filter);
        }
      }

      $query = $query->whereRaw(clean_and_trim($tahapan_terakhir) . ' = 1');

      if ($stat_profUsaha) {
        if ($stat_profUsaha->kode == "sudah") {
          $query = $query->where('profil_peserta.is_have_usaha', 1);
        } else if ($stat_profUsaha->kode == "tidak") {
          $query = $query->where('profil_peserta.is_have_usaha', 0);
        } else if ($stat_profUsaha->kode == "belum") {
          $query = $query->whereNull('profil_peserta.is_have_usaha');
        }
      }

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.kecamatan',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
        'ref_skpd.nama as skpd',
        'ref_pelatihan.nama as pelatihan',
        'ref_tahapan.nama as tahapan',
        'ref_pelatihan_angkatan.nama as angkatan',
      ]);

     // dd(getQueries($query));

      $mapping = $query->get()->map(function ($row) {
        $idphl = $row->idphl ? " (" . $row->idphl . ")" : "";
        $nrk = $row->nrk ? " (" . $row->nrk . ")" : "";

        return [
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'nik' => "" . $row->nik . " ",
          'kecamatan' => $row->kecamatan,
          'email' => $row->email,
          'ponsel' => $row->ponsel . " ",
          'skpd' => "" . $row->skpd . " ",
          'pelatihan' => "" . $row->pelatihan . " ",
          'angkatan' => "" . $row->angkatan . " ",
          'tahapan' => "" . $row->tahapan . " ",
          'kasatpel_nama' => $row->kasatpel_nama . $nrk,
          'pendamping_nama' => $row->pendamping_nama . $idphl,
        ];
      });

      return $requestSearchQuery->fastExport(
        $mapping,
        'peserta_pkt_pivot'
      );
    }

    $request->merge(['params' => $params]);
    $cache_key = ProfilPeserta::CACHE_TAG . '-spivot-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG, PesertaKelompokSasaran::CACHE_TAG, PesertaPelatihan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.kecamatan',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
      ]);

      $result = $requestSearchQuery->result();
      return PesertaIndexResource::collection($result);
    });
    return $data;
  }

  public function pesertaCapaianIndikator($params, Request $request)
  {
    $hashids = new Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($params);
    $params = collect(json_decode(pack("H*", $decode)));
    if ($params->isEmpty()) return abort(403, 'Data yang tidak ditemukan!');
    $skpd = $params['skpd'];
    $tahun = $params['tahun'];
    $jenis = $params['jenis'];
    $status = $params['status'];
    $user_id = optional(auth()->user()->profil)->id;

    if ($tahun == '2018') {
      return $this->pesertaCapaianIndikator2018($params, $request);
    }

    if ($skpd) {
      $kode_skpd = $skpd;
    } else {
      $skpd = optional(auth()->user()->profil)->skpd;
      $kode_skpd = optional($skpd)->kode;
    }
    $skpd_ids = $this->mappingSkpd($kode_skpd);

    if (!empty($kode_skpd)) {
      $id_skpd = DB::connection(config('database.replica'))->table('ref_skpd')
      ->where('kode', $kode_skpd)->first();
      $ukpd = DB::connection(config('database.replica'))->table('profil_peserta')->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
        ->where('ref_skpd.id', $id_skpd->id)->count();
    }

    $indikator = \DB::connection(config('database.replica'))->table('peserta_indikators')
    ->select('peserta_id', 'jenis_indikator')
    ->where('is_validated', 1)
    ->where('jenis_indikator', $jenis)->distinct();

    $query = ProfilPeserta::query()
    ->select([
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'profil_peserta.active',
      'profil_peserta.registered_by',
      'profil_peserta.created_at',
      'profil_peserta.skpd_id',
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

    if ($jenis != 'semua' && $status) {
      $query = $query->joinSub($indikator, 'peserta_indikators', function ($join) {
        $join->on('profil_peserta.id', '=', 'peserta_indikators.peserta_id');
      })
      ->where('peserta_indikators.jenis_indikator', $jenis);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', true)
    ->where('profil_peserta.is_have_usaha', 1)
    ->where(function ($q) use ($tahun) {
      foreach ($tahun as $key => $value) {
        $where = $key == 0 ? 'where' : 'orWhere';
        $q->$where('peserta_kelompok_sasaran.periode', $value);
      }
    })->whereNotIn('profil_peserta.id',
      function ($q) {
        $q->select('peserta_id')->from('peserta_pelatihan_antrians');
      }
    );

    if (!empty($kode_skpd)) {
      $query = $query->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');
      $query = $query->where(function ($skpd) use ($skpd_ids) {
        $skpd = $skpd->whereIn('ref_skpd.id', $skpd_ids);
      });
      $query = $query->where('ref_skpd.active', true);
    }

    if ($jenis != 'semua' && !$status) {
      $jenis_indikator = [$jenis];
      if ($jenis == 'belum') {
        $jenis_indikator = ['omset', 'aset', 'tenaga_kerja'];
      }
      $query = $query->whereNotIn('profil_peserta.id', function ($q) use ($jenis_indikator) {
        $q->select(\DB::raw('DISTINCT peserta_id'))->from('peserta_indikators')
        ->where('is_validated', 1)
        ->whereIn('jenis_indikator', $jenis_indikator);
      });
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    $query = $query->groupBy([
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'profil_peserta.active',
      'profil_peserta.registered_by',
      'profil_peserta.created_at',
      'profil_peserta.skpd_id',
    ]);

    // export excel
    if ($request->get('exportData')) {
      $aset = config('rawquery.peserta_indikator.aset');
      $tenaga_kerja = config('rawquery.peserta_indikator.tenaga_kerja');

      $query = ProfilPeserta::select([
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.kecamatan',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_pendamping.nama as pendamping_nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama as kasatpel_nama',
        'profil_kasatpel.nrk',
        'profil_peserta.created_at as tgl_dibuat',
        'profil_peserta.active as profil_aktif',
        'ref_skpd.nama as skpd',
        \DB::raw("sum((CASE WHEN peserta_indikators.jenis_indikator = 'omset' THEN peserta_indikators.nilai ELSE NULL END)) as omset"),
        \DB::raw('MAX(' . clean_and_trim($aset) . ') as aset'),
        \DB::raw('MAX(' . clean_and_trim($tenaga_kerja) . ') as tenaga_kerja')
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->leftJoin('peserta_indikators', function ($skpd) use ($jenis, $status) {
        $skpd->on('peserta_indikators.peserta_id', '=', 'profil_peserta.id')
        ->where('peserta_indikators.is_validated', 1);
        if($jenis !== 'semua' && $status) {
          $skpd->where('peserta_indikators.jenis_indikator', $jenis);
        }
      });

      if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }

      $query = $query
        ->where('ref_kelompok_sasaran.active', true)
        ->where('profil_peserta.is_have_usaha', 1)
        ->where(function ($q) use ($tahun) {
          foreach ($tahun as $key => $value) {
            $where = $key == 0 ? 'where' : 'orWhere';
            $q->$where('peserta_kelompok_sasaran.periode', $value);
          }
        })->whereNotIn('profil_peserta.id',
          function ($q) {
            $q->select('peserta_id')->from('peserta_pelatihan_antrians');
          }
        );

      $query = $query->groupBy(['profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.kecamatan',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
        'profil_peserta.created_at',
        'profil_peserta.active',
        'ref_skpd.nama',
      ]);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.kecamatan',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
        'ref_skpd.nama',
        'ref_pelatihan.nama',
        'ref_tahapan.nama',
        'ref_pelatihan_angkatan.nama',
      ]);

      $cache_key = PesertaIndikator::CACHE_TAG . '-export-' . implode('-', $tahun) . '-' . md5($user_id.$params.json_encode($request->all()));
      $cache_time = config('cache.timeout', 60 * 24 * 7);
      $data = cache()->tags([PesertaIndikator::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $jenis, $query) {
        $mapping = $query->get()->map(function ($row) use ($jenis) {
          $idphl = $row->idphl ? " (" . $row->idphl . ")" : "";
          $nrk = $row->nrk ? " (" . $row->nrk . ")" : "";

          $result = [
            'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
            'nik' => "" . $row->nik . " ",
            'kecamatan' => $row->kecamatan,
            'email' => $row->email,
            'ponsel' => $row->ponsel . " ",
            'skpd' => "" . $row->skpd . " ",
            'kasatpel' => $row->kasatpel_nama . $nrk,
            'pendamping' => $row->pendamping_nama . $idphl,
          ];

          if ($jenis !== 'semua') {
            if ($jenis == 'omset') {
              $result['nilai_omset'] = $row->omset ? $row->omset : 0;
            } else if ($jenis == 'aset') {
              $result['nilai_aset'] = $row->aset ? $row->aset : 0;
            } else if ($jenis == 'tenaga_kerja') {
              $result['nilai_tenaga_kerja'] = $row->tenaga_kerja ? $row->tenaga_kerja : 0;
            }
          } else {
            $result['nilai_omset'] = $row->omset ? $row->omset : 0;
            $result['nilai_aset'] = $row->aset ? $row->aset : 0;
            $result['nilai_tenaga_kerja'] = $row->tenaga_kerja ? $row->tenaga_kerja : 0;
          }

          return $result;
        });
        return $mapping;
      });
      $filename = 'peserta_dashboard_indikator_'.($jenis != 'semua' ? $jenis : 'semua_indikator');
      return $requestSearchQuery->fastExport(
        $data,
        $filename
      );
    }

    $cache_key = PesertaIndikator::CACHE_TAG . md5($user_id.$params.json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaIndikator::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query,[
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.kecamatan',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
      ]);
      $result = $requestSearchQuery->result([
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
        'profil_peserta.active',
        'profil_peserta.registered_by',
        'profil_peserta.created_at',
      ]);
      return PesertaIndikatorResource::collection($result);
    });
    return $data;
  }

  public function pesertaCapaianIndikator2018($params, Request $request)
  {
    $skpd = $params['skpd'];
    $tahun = $params['tahun'];
    $jenis = $params['jenis'];
    $status = $params['status'];

    if ($skpd) {
      $kode_skpd = $skpd;
    } else {
      $skpd = optional(auth()->user()->profil)->skpd;
      $kode_skpd = optional($skpd)->kode;
    }

    if (!empty($kode_skpd)) {
      $id_skpd = Skpd::where('kode', $kode_skpd)->first();
      // $ukpd = ProfilPeserta::join('ref_skpd', 'ref_skpd.kode', '=', 'profil_peserta.skpd_id')
      // ->where('ref_skpd.id_induk', $id_skpd->id)->count();
    }

    // $indikator = \DB::connection('mysql_replica')->table('peserta_indikator_pra')
    $indikator = \DB::connection(config('database.replica'))->table('peserta_indikator_pra')
    ->select('peserta_id', 'jenis_indikator')
    ->where('is_validated', 1)
    ->where('jenis_indikator', $jenis)->distinct();

    $query = PesertaPraPkt::query()
    ->select([
      'peserta_pra_pkt.id',
      'peserta_pra_pkt.nama',
      'peserta_pra_pkt.nik',
      'peserta_pra_pkt.email',
      'peserta_pra_pkt.ponsel',
      'peserta_pra_pkt.kode_skpd',
      'peserta_pra_pkt.nama_kec',
      'peserta_pra_pkt.kelompok_sasaran_id',
      'peserta_pra_pkt.urutan_tahapan',
      'peserta_pra_pkt.created_at',
      \DB::raw("'2018' as tahun")
    ])
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
    ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
    ->where('ref_tahapan.active', true);

    if($jenis != 'semua' && $status) {
      $query = $query->joinSub($indikator, 'peserta_indikator_pra', function ($join) {
        $join->on('peserta_indikator_pra.peserta_id', '=', 'peserta_pra_pkt.id');
      })
      ->where('peserta_indikator_pra.jenis_indikator', $jenis);
    }

    $query = $query
    ->where('ref_kelompok_sasaran.active', true)
    ->where('peserta_pra_pkt.is_have_usaha', 1)
    ->where('peserta_pra_pkt.terdaftar_pkt', 0);

    if (!empty($kode_skpd)) {
      $query = $query->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd');
      $query = $query->where('ref_skpd.kode', $kode_skpd)
      ->where('ref_skpd.tahun_aktif', 2019)
      ->where('ref_skpd.active', true);
    }

    if ($jenis != 'semua' && !$status) {
      $jenis_indikator = [$jenis];
      if($jenis == 'belum') {
        $jenis_indikator = ['omset','aset','tenaga_kerja'];
      }
      $query = $query->whereNotIn('peserta_pra_pkt.id', function ($q) use ($jenis_indikator){
        $q->select(\DB::raw('DISTINCT peserta_id'))->from('peserta_indikator_pra')
        ->where('is_validated', 1)
        ->whereIn('jenis_indikator', $jenis_indikator);
      });
    }

    // $query = $query->groupBy('peserta_pra_pkt.id');
    $query = $query->groupBy([
      'peserta_pra_pkt.id',
      'peserta_pra_pkt.nama',
      'peserta_pra_pkt.nik',
      'peserta_pra_pkt.email',
      'peserta_pra_pkt.ponsel',
      'peserta_pra_pkt.kode_skpd',
      'peserta_pra_pkt.nama_kec',
      'peserta_pra_pkt.kelompok_sasaran_id',
      'peserta_pra_pkt.urutan_tahapan',
      'peserta_pra_pkt.created_at',
    ]);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'peserta_pra_pkt.nama',
      'peserta_pra_pkt.nik',
      'peserta_pra_pkt.email',
      'peserta_pra_pkt.ponsel',
      'peserta_pra_pkt.nama_kec',
    ]);

    // export excel
    if ($request->get('exportData')) {
      $query = new PesertaPraPkt;
      $query = $query->setConnection('mysql_replica');
      $query = $query->select([
        'peserta_pra_pkt.id',
        'peserta_pra_pkt.nama',
        'peserta_pra_pkt.nik',
        'peserta_pra_pkt.nama_kec as kecamatan',
        'peserta_pra_pkt.email',
        'peserta_pra_pkt.ponsel',
        'ref_skpd.nama as skpd',
        'ref_kelompok_sasaran.nama as kelompok_sasaran',
        'ref_tahapan.nama as tahapan',
      ])
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_pra_pkt.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
      ->leftJoin('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan');

      if ($jenis !== 'semua' && $status) {
        $query = $query->joinSub($indikator, 'peserta_indikator_pra', function ($join) {
          $join->on('peserta_pra_pkt.id', '=', 'peserta_indikator_pra.peserta_id');
        })
        ->where('peserta_indikator_pra.jenis_indikator', $jenis);
      }

      if (!empty($kode_skpd)) {
        $query = $query->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
        ->where('ref_skpd.kode', $kode_skpd);
      }

      $query = $query
      ->where('ref_kelompok_sasaran.active', true)
      ->where('peserta_pra_pkt.is_have_usaha', 1)
      ->where('peserta_pra_pkt.terdaftar_pkt', 0);

      if ($jenis !== 'semua' && !$status) {
        $jenis_indikator = [$jenis];
        if ($jenis === 'belum') {
          $jenis_indikator = ['omset', 'aset', 'tenaga_kerja'];
        }
        $query = $query->whereNotIn('peserta_pra_pkt.id', function ($q) use ($jenis_indikator) {
          $q->select(\DB::raw('DISTINCT peserta_id'))->from('peserta_indikator_pra')
          ->where('is_validated', 1)
          ->whereIn('jenis_indikator', $jenis_indikator);
        });
      }

      $query = $query->groupBy('peserta_pra_pkt.id');

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'peserta_pra_pkt.nama',
        'peserta_pra_pkt.nik',
        'peserta_pra_pkt.email',
        'peserta_pra_pkt.ponsel',
        'peserta_pra_pkt.nama_kec',
        'ref_skpd.nama as skpd',
        'ref_tahapan.nama as tahapan',
      ]);

      $mapping = $query->get()->map(function ($row) use ($jenis){
        $indikator = \DB::connection('mysql_replica')->table('peserta_indikator_pra')
        ->select([
          \DB::raw('DISTINCT peserta_id as peserta_id'),
          'jenis_indikator',
          \DB::raw('IF(jenis_indikator="omset", sum(nilai), nilai) as nilai'),
          \DB::raw('IF(jenis_indikator="omset", tanggal_input, GREATEST(tanggal_input, jenis_input)) as tanggal_input')
        ])
        ->where('peserta_id', $row->id)
        ->where('is_validated', 1)
        ->groupBy('jenis_indikator')->get();

        $omset = $indikator->firstWhere('jenis_indikator', 'omset');
        $aset = $indikator->firstWhere('jenis_indikator', 'aset');
        $tenaga_kerja = $indikator->firstWhere('jenis_indikator', 'tenaga_kerja');

        // $idphl = $row->idphl ? " (" . $row->idphl . ")" : "";
        // $nrk = $row->nrk ? " (" . $row->nrk . ")" : "";

        $result = [
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'nik' => "" . $row->nik . " ",
          'kecamatan' => $row->kecamatan,
          'email' => $row->email,
          'ponsel' => $row->ponsel . " ",
          'kelompok_sasaran' => "" . $row->kelompok_sasaran . " ",
          'tahapan' => "" . $row->tahapan . " ",
          'skpd' => "" . $row->skpd . " ",
        ];

        if($jenis !== 'semua') {
          if($jenis == 'omset') {
            $result['nilai_omset'] = $omset ? $omset->nilai : 0;
          } else if ($jenis == 'aset') {
            $result['nilai_aset'] = $aset ? $aset->nilai : 0;
          } else if ($jenis == 'tenaga_kerja') {
            $result['nilai_tenaga_kerja'] = $tenaga_kerja ? $tenaga_kerja->nilai : 0;
          }
        }
        else {
          $result['nilai_omset'] = $omset ? $omset->nilai : 0;
          $result['nilai_aset'] = $aset ? $aset->nilai : 0;
          $result['nilai_tenaga_kerja'] = $tenaga_kerja ? $tenaga_kerja->nilai : 0;
        }

        return $result;
      });

      return $requestSearchQuery->fastExport(
        $mapping,
        'peserta_pra_pkt_dashboard_indikator'
      );
    }

    return $requestSearchQuery->result([
      'peserta_pra_pkt.id',
      'peserta_pra_pkt.nama',
      'peserta_pra_pkt.nik',
      'peserta_pra_pkt.email',
      'peserta_pra_pkt.ponsel',
      // 'peserta_pra_pkt.alamat',
      'peserta_pra_pkt.nama_kec',
      // 'peserta_pra_pkt.active',
      // 'peserta_pra_pkt.registered_by',
      'peserta_pra_pkt.created_at',
    ]);
  }

  public function mergeR(LengthAwarePaginator $collection1, LengthAwarePaginator $collection2, Request $request)
  {
    $page = Input::get('page', 1);
    $total = $collection1->total() + $collection2->total();

    $perPage = $collection1->perPage() + $collection2->perPage();

    $items = array_merge($collection1->items(), $collection2->items());

    // usort($items, array($this, 'cmp'));

    // $paginator = new LengthAwarePaginator($items, $total, $perPage);
    return new LengthAwarePaginator(array_slice($items, $perPage, true), $total, $perPage, $page, ['path' => $request->url()]);
    // return $paginator;
  }

  /**
   * hanya mengampilkan peserta yang sudah mendaftar pelatihan namun belum dialokasikan pendamping
   *
   * @param Request $request
   * @return void
   */
  public function searchAll(Request $request)
  {
    //hanya menampilkan peserta yg skpd pelatihannya sama dengan skpd kasatpel (user yg login)
    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    $query = $request->get('q');
    $cari = $this->peserta
      ->select([
        'profil_peserta.id',
        'profil_peserta.nik',
        'profil_peserta.kk',
        'profil_peserta.nama',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.active',
        'peserta_kelompok_sasaran.id as pks_id',
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      // ->join('ref_jenis_pelatihan', 'ref_jenis_pelatihan.id', '=', 'ref_pelatihan.jenis_pelatihan_id')
      ->where("profil_peserta.active", true)
      // ->where("ref_jenis_pelatihan.skpd_id", $skpd_id)
      ->where("ref_pelatihan.skpd_id", $skpd_id)
      ->whereNull("peserta_kelompok_sasaran.pendamping_id")
      ->where(function ($q) use ($query) {
        $q->where("profil_peserta.nama", 'like', "%$query%")
          ->orWhere("profil_peserta.nik", 'like', "%$query%");
      });
    $rows = $cari->get();
    $result = $rows->map(function ($row) {
      return [
        'id' => $row->id,
        'nik' => $row->nik,
        'kk' => $row->kk,
        'nama' => $row->nama,
        'email' => $row->email,
        'ponsel' => $row->ponsel,
        'peserta_kelompok_sasaran_id' => $row->pks_id,
      ];
    });
    return [
      'items' => $result,
    ];
  }

  public function eachExport($data)
  {
    foreach ($data as $row) {
      yield $row;
    }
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
    if (!Gate::check('Manage Peserta SKPD')) {
      abort(403, 'Unauthorized action.');
    }
    //karena admin peserta juga di tampilkan di kasatpel dan admin skpd maka perlu difilter
    //tampilkan hanya peserta yg ikut pelatihan dimana jenis pelatihan yg diikuti itu skdpnya sama dengan skpd kasatpel/admin skpd
    if ($request->has('column')) {
      $column = $request->get('column');
      $search = isset($this->cc[$column]) ? $this->cc[$column] : $column;
      $search = ($search == 'tahapan_terakhir') ? 'tahapan.urutan' : $search;
      $request->merge(['column' => $search]);
    }

    if ($request->has('umur')) {
      $umur = $request->get('umur');
      $umur = decrypt_params($umur);
      $umurMin = $umur->has('min') ? $umur['min'] : null;
      $umurMax = $umur->has('max') ? $umur['max'] : null;
    }

    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
      $request->merge(['req_kode_skpd' => $kode_skpd]);
    }

    // EXPORT EXCEL
    if ($request->get('exportData')) {
      if(auth()->user()->is_admin_bank_dki) {
        return $this->exportBankDki($request, $skpd_id);
      }
      $query = \DB::table('profil_peserta')
        ->select([
          'profil_peserta.id',
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.alamat',
          \DB::raw('trunc((sysdate - profil_peserta.tgl_lahir) / 365.25) as umur'),
          'profil_peserta.no_rt',
          'profil_peserta.no_rw',
          'profil_peserta.kelurahan',
          'profil_peserta.kecamatan',
          'profil_peserta.kabupaten',
          'profil_peserta.ponsel',
          'profil_peserta.email',
          'profil_peserta.pendidikan',
          'profil_peserta.active AS profil_aktif',
          'ref_skpd.nama AS skpd',
          'profil_kasatpel.nama AS nama_kasatpel',
          'profil_kasatpel.nrk',
          'profil_pendamping.nama AS nama_pendamping',
          'profil_pendamping.idphl',
          'ref_kelompok_sasaran.nama AS kelompok_sasaran',
          'peserta_kelompok_sasaran.created_at AS tgl_daftar',
          'peserta_kelompok_sasaran.periode',
          'profil_peserta.is_have_usaha',
          'profil_peserta.id',
        ]);

      //perlu digrouping terkait peserta yang memiliki lebih dari 1 pks maka datanya akan redudant
      $query = $query
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id');

      if ($skpd_id && !auth()->user()->isAdminWilayah()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
          if ($skpd_id == '757') {
            $query = $query->orWhere('ref_skpd.kode', 'like', '40160%');
          }
        }
      }

      if (auth()->user()->isAdminWilayah()) {
        $wil = optional(auth()->user()->profil)->skpd->wilayah;
        $wilayah = collect([
          ['kode' => '1', 'nama' => 'Pusat'],
          ['kode' => '2', 'nama' => 'Utara'],
          ['kode' => '3', 'nama' => 'Barat'],
          ['kode' => '4', 'nama' => 'Selatan'],
          ['kode' => '5', 'nama' => 'Timur'],
          ['kode' => '6', 'nama' => 'Kepulauan Seribu'],
        ]);
        $wilayah = $wilayah->where('kode', $wil)->first();
        $wilayah = (object) $wilayah;
        $query = $query->where("profil_peserta.kabupaten", 'like', '%' . $wilayah->nama . '%');
      }

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }

      if (auth()->user()->isAdminBankDki() && ($request->startDate && $request->endDate)) {
        $from = $request->startDate;
        $to = $request->endDate;
        $query = $query->where('peserta_kelompok_sasaran.created_at', '>=', $from)
          ->where('peserta_kelompok_sasaran.created_at', '<=', $to);
      }

      if ($request->has('umur')) {
        $query = $query
        ->where('profil_peserta.active', true)
        ->where(\DB::raw('trunc((sysdate - profil_peserta.tgl_lahir) / 365.25)'), '>=', $umurMin);

        if ($umurMax) {
          $query = $query->where(\DB::raw('trunc((sysdate - profil_peserta.tgl_lahir) / 365.25)'), '<=', $umurMax);
        }
      }

      $query = $query->where('ref_kelompok_sasaran.active', true)->orderBy('profil_peserta.id');
      // return getQueries($query);
      // die();


      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.kecamatan',
        'profil_peserta.kelurahan',
        'profil_peserta.email',
        'profil_peserta.alamat',
        'profil_peserta.ponsel',
        'ref_skpd.nama',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
      ]);

     // dd(getQueries($query));

      $map = $query->get()->map(function ($row) use ($request){
        $idphl = $row->idphl ? " (" . $row->idphl . ")" : "";
        $nrk = $row->nrk ? " (" . $row->nrk . ")" : "";

        $fields = [
          'Nama Lengkap' => "" . $row->nama . " ",
          'NIK' => "" . $row->nik . " ",
          'UMUR' => "" . $row->umur . " ",
          'Alamat' => $row->alamat,
          'RT' => $row->no_rt,
          'RW' => $row->no_rw,
          'Kelurahan' => $row->kelurahan,
          'Kecamatan' => $row->kecamatan,
          'Kabupaten' => $row->kabupaten,
          'Ponsel' => $row->ponsel . " ",
          'Email' => $row->email,
          'Pendidikan' => $row->pendidikan,
          'SKPD' => "" . $row->skpd . " ",
          'Kasatpel (NRK)' => $row->nama_kasatpel . $nrk,
          'Pendamping (IDPHL)' => $row->nama_pendamping . $idphl,
          'Kelompok Sasaran' => $row->kelompok_sasaran,
          'Tanggal Daftar' => Carbon::parse($row->tgl_daftar)->format('d-m-Y'),
          'Periode' => $row->periode,
          'Profil Usaha' => $row->is_have_usaha == '0' ? 'BELUM PUNYA USAHA' : ($row->is_have_usaha == '1' ? 'PUNYA USAHA' : 'BELUM INPUT'),
          'Aktif' => $row->profil_aktif ? 'Ya' : 'Tidak'
        ];

        // if($request->has('umur')) {
        //   $umur= ['Umur' => $row->umur.' tahun'];
        //   $fields = array_splice_after_key($fields, 'Alamat', $umur);
        // }

        return $fields;
      });

    //  return $requestSearchQuery->fastExport($map, 'peserta');
      return $this->exportExcel($map,'peserta');
    }

    $query = $this->peserta->select([
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.tgl_lahir',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.active',
      'profil_peserta.registered_by',
      'profil_peserta.skpd_id',
      'profil_peserta.created_at'
    ]);

    //perlu digrouping terkait peserta yang memiliki lebih dari 1 pks maka datanya akan redudant
    $query = $query->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ;

    if ($skpd_id && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
        if ($skpd_id == '757') {
          $query = $query->orWhere('ref_skpd.kode', 'like', '40160%');
        }
      }
    }

    if (auth()->user()->isAdminWilayah()) {
      $wil = optional(auth()->user()->profil)->skpd->wilayah;
      $wilayah = collect([
        ['kode' => '1', 'nama' => 'Pusat'],
        ['kode' => '2', 'nama' => 'Utara'],
        ['kode' => '3', 'nama' => 'Barat'],
        ['kode' => '4', 'nama' => 'Selatan'],
        ['kode' => '5', 'nama' => 'Timur'],
        ['kode' => '6', 'nama' => 'Kepulauan Seribu'],
      ]);
      $wilayah = $wilayah->where('kode', $wil)->first();
      $wilayah = (object) $wilayah;
      $query = $query->where("profil_peserta.kabupaten", 'like', '%' . $wilayah->nama . '%');
      $request->merge(['req_kabupaten' => $wilayah->nama]);
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      $request->merge(['req_kasatpel_id' => $kasatpel_id]);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      $request->merge(['req_pendamping_id' => $pendamping_id]);
    }

    if (auth()->user()->isAdminBankDki() && ($request->startDate && $request->endDate)) {
      $from = $request->startDate;
      $to = $request->endDate;
      $query = $query->where('peserta_kelompok_sasaran.created_at', '>=', $from)
        ->where('peserta_kelompok_sasaran.created_at', '<=', $to);
      $request->merge(['req_adminbankdki_id' => auth()->user()->id]);
    }

    $query = $query->where('ref_kelompok_sasaran.active', true);
    // ->whereNotIn('profil_peserta.id', function ($q) {
    //   $q->select('peserta_id')->from('peserta_pelatihan_antrians');
    // });

    if ($request->has('umur')) {
      $query = $query
      ->where('profil_peserta.active', true)
      ->where(\DB::raw('trunc((sysdate - profil_peserta.tgl_lahir) / 365.25)'), '>=' , $umurMin);

      if($umurMax) {
        $query = $query->where(\DB::raw('trunc((sysdate - profil_peserta.tgl_lahir) / 365.25)'), '<=' , $umurMax);
      }
    }

    $cache_key = ProfilPeserta::CACHE_TAG . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.tgl_lahir',
        'profil_peserta.kecamatan',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
        // 'ref_tahapan.nama',
      ]);
      $result = $requestSearchQuery->result();
      return PesertaIndexResource::collection($result);
    });
    return $data;
  }

  public function searchPasarJaya(Request $request)
  {
    //karena admin peserta juga di tampilkan di kasatpel dan admin skpd maka perlu difilter
    //tampilkan hanya peserta yg ikut pelatihan dimana jenis pelatihan yg diikuti itu skdpnya sama dengan skpd kasatpel/admin skpd
    if ($request->has('column')) {
      $column = $request->get('column');
      $search = isset($this->cc[$column]) ? $this->cc[$column] : $column;
      $search = ($search == 'tahapan_terakhir') ? 'tahapan.urutan' : $search;
      $request->merge(['column' => $search]);
    }

    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    $peserta_tahapan = \DB::table('peserta_tahapan')
      ->select([
        'peserta_tahapan.peserta_id',
        \DB::raw('max(tahapan_id) as tid')
      ]);

    $peserta_tahapan = $peserta_tahapan->groupBy('peserta_tahapan.peserta_id');
    //berikutnya kita cari tahu tahapan terakhir itu apa
    $tahapan_terakhir = \DB::table('ref_tahapan')
      ->joinSub(
        $peserta_tahapan,
        'pt',
        function ($join) {
          $join->on('pt.tid', '=', 'ref_tahapan.id');
        }
      )
      ->where('active', true);

    // EXPORT EXCEL
    if ($request->get('exportData')) {
      $get_nomor_perizinan = \DB::table('peserta_perizinan')
        ->select([
          'peserta_perizinan.peserta_id',
          'peserta_perizinan.alamat_usaha as alamat_usaha_perizinan',
          'peserta_perizinan.nomor as nomor_usaha_perizinan'
        ])
        ->leftJoin('profil_peserta', 'profil_peserta.id', '=', 'peserta_perizinan.peserta_id')
        ->groupBy('peserta_perizinan.id');

      $get_omset = \DB::table('peserta_indikators')
        ->select([
          'peserta_id',
          'jenis_indikator',
          \DB::raw('max(peserta_indikators.nilai) as nilai_omset')
        ])
        ->where('is_validated', 1)
        ->where('jenis_indikator', '=', 'omset')
        ->groupBy('peserta_id', 'jenis_indikator');

      $get_aset = \DB::table('peserta_indikators')
        ->select([
          'peserta_id',
          'jenis_indikator',
          \DB::raw('max(peserta_indikators.created_at) as created_at'),
          \DB::raw('max(peserta_indikators.jenis_input) as jenis_input'),
          \DB::raw('max(peserta_indikators.nilai) as nilai_aset')
        ])
        ->where('is_validated', 1)
        ->where('jenis_indikator', '=', 'aset')
        ->groupBy('peserta_id', 'jenis_indikator');

      $get_tenaga_kerja = \DB::table('peserta_indikators')
        ->select([
          'peserta_id',
          'jenis_indikator',
          \DB::raw('max(peserta_indikators.created_at) as created_at'),
          \DB::raw('max(peserta_indikators.jenis_input) as jenis_input'),
          \DB::raw('max(peserta_indikators.nilai) as nilai_tenaga_kerja')
        ])
        ->where('is_validated', 1)
        ->where('jenis_indikator', '=', 'tenaga_kerja')
        ->groupBy('peserta_id', 'jenis_indikator');

      $get_general = \DB::table('ref_general')
        ->select([
          'id',
          'nama'
        ])
        ->where('jenis_referensi', 2)
        ->where('active', 1)
        ->groupBy('id');

      $peserta_profil_usaha = \DB::table('peserta_profil_usaha')
        ->select([
          'peserta_profil_usaha.id',
          'peserta_profil_usaha.peserta_id AS peserta_id',
          'peserta_profil_usaha.nama_usaha AS nama_usaha',
          'ref_jenis_usaha.nama as jenis_usaha',
          'peserta_profil_usaha.email AS email_usaha',
          'peserta_profil_usaha.ponsel AS ponsel_usaha',
          'peserta_profil_usaha.alamat_rumah AS alamat_usaha_dirumah',
          'peserta_profil_usaha.alamat_usaha AS alamat_usaha',
          'peserta_profil_usaha.no_rt AS no_rt_usaha',
          'peserta_profil_usaha.no_rw AS no_rw_usaha',
          'ref_kelurahan.nama AS kelurahan_usaha',
          'ref_kecamatan.nama as kecamatan_usaha',
          'ref_kabupaten.nama AS kabupaten_usaha',
          'ref_provinsi.nama AS provinsi_usaha',
          'peserta_profil_usaha.mulai_beroperasi as mulai_beroperasi_usaha',
          'peserta_profil_usaha.created_at AS tanggal_input_profil_usaha',
          'peserta_profil_usaha.bantuan_id AS bantuan_id',
          \DB::raw('GROUP_CONCAT(ref_gen.nama) AS bantuan_nama')
        ])
        ->leftJoin('ref_provinsi', 'ref_provinsi.id', '=', 'peserta_profil_usaha.provinsi_id')
        ->leftJoin('ref_kabupaten', 'ref_kabupaten.id', '=', 'peserta_profil_usaha.kabupaten_id')
        ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'peserta_profil_usaha.kecamatan_id')
        ->leftJoin('ref_kelurahan', 'ref_kelurahan.id', '=', 'peserta_profil_usaha.kelurahan_id')
        ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_profil_usaha.jenis_usaha')
        ->leftJoinSub($get_general, 'ref_gen', function ($join) {
          $join->on(\DB::raw('FIND_IN_SET(ref_gen.id, peserta_profil_usaha.bantuan_id )'), '>', \DB::raw('0'));
        })
        ->groupBy('peserta_profil_usaha.id');

      $profil_mulai_usaha = ProfilMulaiUsaha::select([
        'profil_mulai_usaha.id as profil_usaha_id',
        \DB::raw('"MulaiUsaha" AS tipe'),
        'profil_mulai_usaha.alamat_usaha',
        'profil_mulai_usaha.jenis_usaha_id',
        'profil_mulai_usaha.nama_usaha'
      ]);
      $meningkatkan_usaha = ProfilMeningkatkanUsaha::select([
        'profil_meningkatkan_usaha.id as profil_usaha_id',
        \DB::raw('"MeningkatkanUsaha" AS tipe'),
        'profil_meningkatkan_usaha.alamat_usaha',
        'profil_meningkatkan_usaha.jenis_usaha_id',
        'profil_meningkatkan_usaha.nama_usaha'
      ]);
      $profil_usaha = $profil_mulai_usaha->union($meningkatkan_usaha);

      $query = $this->peserta->query()
        ->select([
          'profil_peserta.id',
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.alamat',
          'profil_peserta.no_rt',
          'profil_peserta.no_rw',
          'profil_peserta.kelurahan',
          'profil_peserta.kecamatan',
          'profil_peserta.kabupaten',
          'profil_peserta.provinsi',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.is_have_usaha',
          'ref_skpd.nama as SKPD',
          'peserta_kelompok_sasaran.created_at',
          'profil_peserta.is_have_usaha',
          'nomor_izin_usaha.alamat_usaha_perizinan',
          'nomor_izin_usaha.nomor_usaha_perizinan',
          'nilai_omset AS omset',
          'nilai_aset AS aset',
          'nilai_tenaga_kerja AS tenaga_kerja',
          'peserta_profil_usahas.nama_usaha AS nama_usaha',
          'peserta_profil_usahas.alamat_usaha_dirumah AS alamat_usaha_dirumah',
          'peserta_profil_usahas.jenis_usaha AS jenis_usaha',
          'peserta_profil_usahas.email_usaha AS email_usaha',
          'peserta_profil_usahas.ponsel_usaha AS ponsel_usaha',
          'peserta_profil_usahas.alamat_usaha AS alamat_usaha',
          'peserta_profil_usahas.no_rt_usaha AS no_rt_usaha',
          'peserta_profil_usahas.no_rw_usaha AS no_rw_usaha',
          'peserta_profil_usahas.kelurahan_usaha AS kelurahan_usaha',
          'peserta_profil_usahas.kecamatan_usaha AS kecamatan_usaha',
          'peserta_profil_usahas.kabupaten_usaha AS kabupaten_usaha',
          'peserta_profil_usahas.provinsi_usaha AS provinsi_usaha',
          'peserta_profil_usahas.mulai_beroperasi_usaha AS mulai_beroperasi_usaha'
        ]);

      //perlu digrouping terkait peserta yang memiliki lebih dari 1 pks maka datanya akan redudant
      $query = $query
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('peserta_tahapan', 'peserta_tahapan.peserta_kelompok_sasaran_id', '=', 'peserta_kelompok_sasaran.id')
        ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
          $join->on('tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id');
        })

        // ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'tahapan.peserta_id')
        // ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        // ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
        // ->join('ref_skpd', function ($skpd) {
        //   $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
        //   ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
        // })
        ->leftJoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->leftJoin('peserta_perizinan', 'peserta_perizinan.peserta_id', '=', 'profil_peserta.id')
        // ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
        // ->leftJoin('peserta_pelatihan_kolaborasi', 'peserta_pelatihan_kolaborasi.peserta_id', '=', 'profil_peserta.id')
        // ->leftJoin('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
        ->leftJoinSub($profil_usaha, 'profil_usaha', function ($join) {
          $join->on('peserta_kelompok_sasaran.profil_id', '=', 'profil_usaha.profil_usaha_id')
            ->on(\DB::raw('substr(peserta_kelompok_sasaran.profil_type, 18)'), '=', 'profil_usaha.tipe');
        })
        ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'profil_usaha.jenis_usaha_id')
        ->leftJoinSub($peserta_profil_usaha, 'peserta_profil_usahas', function ($join) {
          $join->on('peserta_profil_usahas.peserta_id', '=', 'profil_peserta.id');
        })->leftJoinSub($get_nomor_perizinan, 'nomor_izin_usaha', function ($join) {
          $join->on('nomor_izin_usaha.peserta_id', '=', 'profil_peserta.id');
        })
        ->leftJoinSub($get_omset, 'omset', function ($join) {
          $join->on('omset.peserta_id', '=', 'profil_peserta.id');
        })
        ->leftJoinSub($get_aset, 'aset', function ($join) {
          $join->on('aset.peserta_id', '=', 'profil_peserta.id');
        })
        ->leftJoinSub($get_tenaga_kerja, 'tenaga_kerja', function ($join) {
          $join->on('tenaga_kerja.peserta_id', '=', 'profil_peserta.id');
        });

      if ($skpd_id && !auth()->user()->isAdminWilayah()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
          if ($skpd_id === 757) {
            $query = $query->orWhere('ref_skpd.kode', 'like', '40160%');
          }
        }
      }

      if ($request->start_date && $request->end_date) {
        $from = $request->start_date;
        $to = $request->end_date;
        $query = $query->where('peserta_kelompok_sasaran.created_at', '>=', $from)
          ->where('peserta_kelompok_sasaran.created_at', '<=', $to);
      }

      $query = $query->whereNotNull('peserta_perizinan.nomor')
        ->whereNotNull('profil_peserta.skpd_id')
        ->where('ref_kelompok_sasaran.active', true)
        ->where("profil_peserta.is_have_usaha", 1)
        ->groupBy('profil_peserta.id')
        ->orderBy('profil_peserta.id');

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.alamat',
        'profil_peserta.no_rt',
        'profil_peserta.no_rw',
        'profil_peserta.kelurahan',
        'profil_peserta.kecamatan',
        'profil_peserta.kabupaten',
        'profil_peserta.provinsi',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.is_have_usaha',
        'ref_skpd.nama as SKPD',
        'peserta_kelompok_sasaran.created_at',
        'profil_peserta.is_have_usaha',
        'nomor_izin_usaha.alamat_usaha_perizinan',
        'nomor_izin_usaha.nomor_usaha_perizinan',
        'nilai_omset AS omset',
        'nilai_aset AS aset',
        'nilai_tenaga_kerja AS tenaga_kerja',
        'peserta_profil_usahas.nama_usaha AS nama_usaha',
        'peserta_profil_usahas.alamat_usaha_dirumah AS alamat_usaha_dirumah',
        'peserta_profil_usahas.jenis_usaha AS jenis_usaha',
        'peserta_profil_usahas.email_usaha AS email_usaha',
        'peserta_profil_usahas.ponsel_usaha AS ponsel_usaha',
        'peserta_profil_usahas.alamat_usaha AS alamat_usaha',
        'peserta_profil_usahas.no_rt_usaha AS no_rt_usaha',
        'peserta_profil_usahas.no_rw_usaha AS no_rw_usaha',
        'peserta_profil_usahas.kelurahan_usaha AS kelurahan_usaha',
        'peserta_profil_usahas.kecamatan_usaha AS kecamatan_usaha',
        'peserta_profil_usahas.kabupaten_usaha AS kabupaten_usaha',
        'peserta_profil_usahas.provinsi_usaha AS provinsi_usaha',
        'peserta_profil_usahas.mulai_beroperasi_usaha AS mulai_beroperasi_usaha'
      ]);

      $map = $query->get()->map(function ($row, $no) {

        if ($row->alamat_usaha_dirumah === 1) {
          $alamatRumah = 'YA';
        } else if ($row->alamat_usaha_dirumah === 0) {
          $alamatRumah = 'TIDAK';
        } else if ($row->alamat_usaha_dirumah === null) {
          $alamatRumah = '';
        }

        if ($row->is_have_usaha === 0) {
          $statProfilUsaha = 'BELUM PUNYA USAHA';
        } else if ($row->is_have_usaha === 1) {
          $statProfilUsaha = 'PUNYA USAHA';
        } else if ($row->is_have_usaha === null) {
          $statProfilUsaha = 'BELUM INPUT';
        }

        return [
          'Nama Lengkap' => "" . $row->nama . " ",
          'NIK' => "" . $row->nik . " ",
          'ALAMAT' => "" . $row->alamat . " ",
          'RT' => "" . $row->no_rt . " ",
          'RW' => "" . $row->no_rw . " ",
          'KELURAHAN' => $row->kelurahan,
          'KECAMATAN' => $row->kecamatan,
          'KABUPATEN' => $row->kabupaten,
          'EMAIL' => $row->email,
          'PONSEL' => $row->ponsel . " ",
          'SKPD' => "" . $row->SKPD . " ",
          'TANGGAL HARAPAN BERGABUNG' => $row->created_at ? Carbon::parse($row->created_at)->format('d-m-Y') : '',
          'PROFIL USAHA' => $statProfilUsaha,
          'ALAMAT USAHA PERIZINAN' => $row->alamat_usaha_perizinan,
          'NOMOR IZIN USAHA' => "" . $row->nomor_usaha_perizinan . " ",
          'OMSET' => $row->omset,
          'ASET' => $row->aset,
          'TENAGA KERJA' => $row->tenaga_kerja,
          'NAMA USAHA' => $row->nama_usaha,
          'JENIS USAHA' => $row->jenis_usaha,
          'EMAIL USAHA' => $row->email_usaha,
          'PONSEL USAHA' => $row->ponsel_usaha,
          'ALAMAT USAHA' => $row->alamat_usaha_dirumah === 1 ? $row->alamat : $row->alamat_usaha,
          'RT USAHA' => $row->alamat_usaha_dirumah === 1 ? $row->no_rt : $row->no_rt_usaha,
          'RW USAHA' => $row->alamat_usaha_dirumah === 1 ? $row->no_rw : $row->no_rw_usaha,
          'KELURAHAN USAHA' => $row->alamat_usaha_dirumah === 1 ? $row->kelurahan : $row->kelurahan_usaha,
          'KECAMATAN USAHA' => $row->alamat_usaha_dirumah === 1 ? $row->kecamatan : $row->kecamatan_usaha,
          'KABUPATEN USAHA' => $row->alamat_usaha_dirumah === 1 ? $row->kabupaten : $row->kabupaten_usaha,
          'PROVINSI USAHA' => $row->alamat_usaha_dirumah === 1 ? $row->provinsi : $row->provinsi_usaha,
          'MULAI BEROPERASI USAHA' => $row->mulai_beroperasi_usaha ? Carbon::parse($row->mulai_beroperasi_usaha)->format('d-m-Y') : '',
        ];
        // $no++;
      });

      return $requestSearchQuery->fastExport($map, 'peserta');
    }

    $query = $this->peserta->query();

    //perlu digrouping terkait peserta yang memiliki lebih dari 1 pks maka datanya akan redudant
    $query = $query->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('peserta_tahapan', 'peserta_tahapan.peserta_kelompok_sasaran_id', '=', 'peserta_kelompok_sasaran.id')
      // ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      // ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
        $join->on('tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id');
      })
      // ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'tahapan.peserta_id')
      // ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->leftJoin('peserta_perizinan', 'peserta_perizinan.peserta_id', '=', 'profil_peserta.id');
    // ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');
    // ->join('ref_skpd', function ($skpd) {
    //   $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
    //   ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
    // });

    if ($skpd_id && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        if ($skpd_id === 757) {
          $query = $query->orWhere('ref_skpd.kode', 'like', '40160%');
        }
      }
    }

    $query = $query->whereNotNull('peserta_perizinan.nomor')
      ->whereNotNull('profil_peserta.skpd_id')
      ->where('ref_kelompok_sasaran.active', true)
      ->Where("profil_peserta.is_have_usaha", 1)
      ->groupBy('profil_peserta.id');

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'tahapan.nama',
    ]);

    return $requestSearchQuery->result([
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.active',
      'profil_peserta.registered_by',
      'profil_peserta.skpd_id',
      'profil_peserta.created_at',
    ]);
  }

  public function searchProfilUsaha(Request $request)
  {
    //karena admin peserta juga di tampilkan di kasatpel dan admin skpd maka perlu difilter
    //tampilkan hanya peserta yg ikut pelatihan dimana jenis pelatihan yg diikuti itu skdpnya sama dengan skpd kasatpel/admin skpd
    if ($request->has('column')) {
      $column = $request->get('column');
      $search = isset($this->cc[$column]) ? $this->cc[$column] : $column;
      $search = ($search == 'tahapan_terakhir') ? 'tahapan.urutan' : $search;
      $request->merge(['column' => $search]);
    }

    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    //kita perlu mengetahui tahapan terakhir dari peserta pkt
    //pertama kita cari tahapan peserta terakhir
    $peserta_tahapan = \DB::table('peserta_tahapan')
      ->select([
        'peserta_tahapan.peserta_id',
        \DB::raw('max(tahapan_id) as tid')
      ]);

    $peserta_tahapan = $peserta_tahapan->groupBy('peserta_tahapan.peserta_id');
    //berikutnya kita cari tahu tahapan terakhir itu apa
    $tahapan_terakhir = \DB::table('ref_tahapan')
      ->joinSub($peserta_tahapan, 'pt', function ($join) {
        $join->on('pt.tid', '=', 'ref_tahapan.id');
      })
      ->where('active', true);

    // EXPORT EXCEL
    if ($request->get('exportData')) {
      $get_nomor_perizinan = \DB::table('peserta_perizinan')
        ->select([
          'peserta_perizinan.peserta_id',
          'peserta_perizinan.alamat_usaha as alamat_usaha_perizinan',
          'peserta_perizinan.nomor as nomor_usaha_perizinan'
        ])
        ->leftJoin('profil_peserta', 'profil_peserta.id', '=', 'peserta_perizinan.peserta_id')
        ->groupBy('peserta_perizinan.id');

      $get_omset = \DB::table('peserta_indikators')
        ->select([
          'peserta_id',
          'jenis_indikator',
          \DB::raw('max(peserta_indikators.nilai) as nilai_omset')
        ])
        ->where('is_validated', 1)
        ->where('jenis_indikator', '=', 'omset')
        ->groupBy('peserta_id', 'jenis_indikator');

      $get_aset = \DB::table('peserta_indikators')
        ->select([
          'peserta_id',
          'jenis_indikator',
          \DB::raw('max(peserta_indikators.created_at) as created_at'),
          \DB::raw('max(peserta_indikators.jenis_input) as jenis_input'),
          \DB::raw('max(peserta_indikators.nilai) as nilai_aset')
        ])
        ->where('is_validated', 1)
        ->where('jenis_indikator', '=', 'aset')
        ->groupBy('peserta_id', 'jenis_indikator');

      $get_tenaga_kerja = \DB::table('peserta_indikators')
        ->select([
          'peserta_id',
          'jenis_indikator',
          \DB::raw('max(peserta_indikators.created_at) as created_at'),
          \DB::raw('max(peserta_indikators.jenis_input) as jenis_input'),
          \DB::raw('max(peserta_indikators.nilai) as nilai_tenaga_kerja')
        ])
        ->where('is_validated', 1)
        ->where('jenis_indikator', '=', 'tenaga_kerja')
        ->groupBy('peserta_id', 'jenis_indikator');

      $get_general = \DB::table('ref_general')
        ->select([
          'id',
          'nama'
        ])
        ->where('jenis_referensi', 2)
        ->where('active', 1)
        ->groupBy('id');

      $peserta_profil_usaha = \DB::table('peserta_profil_usaha')
        ->select([
          'peserta_profil_usaha.id',
          'peserta_profil_usaha.peserta_id AS peserta_id',
          'peserta_profil_usaha.nama_usaha AS nama_usaha',
          'ref_jenis_usaha.nama as jenis_usaha',
          'peserta_profil_usaha.email AS email_usaha',
          'peserta_profil_usaha.ponsel AS ponsel_usaha',
          'peserta_profil_usaha.alamat_rumah AS alamat_usaha_dirumah',
          'peserta_profil_usaha.alamat_usaha AS alamat_usaha',
          'peserta_profil_usaha.no_rt AS no_rt_usaha',
          'peserta_profil_usaha.no_rw AS no_rw_usaha',
          'ref_kelurahan.nama AS kelurahan_usaha',
          'ref_kecamatan.nama as kecamatan_usaha',
          'ref_kabupaten.nama AS kabupaten_usaha',
          'ref_provinsi.nama AS provinsi_usaha',
          'peserta_profil_usaha.mulai_beroperasi as mulai_beroperasi_usaha',
          'peserta_profil_usaha.created_at AS tanggal_input_profil_usaha',
          'peserta_profil_usaha.bantuan_id AS bantuan_id',
          \DB::raw('GROUP_CONCAT(ref_gen.nama) AS bantuan_nama')
        ])
        ->leftJoin('ref_provinsi', 'ref_provinsi.id', '=', 'peserta_profil_usaha.provinsi_id')
        ->leftJoin('ref_kabupaten', 'ref_kabupaten.id', '=', 'peserta_profil_usaha.kabupaten_id')
        ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'peserta_profil_usaha.kecamatan_id')
        ->leftJoin('ref_kelurahan', 'ref_kelurahan.id', '=', 'peserta_profil_usaha.kelurahan_id')
        ->leftJoin(
          'ref_jenis_usaha',
          'ref_jenis_usaha.id',
          '=',
          'peserta_profil_usaha.jenis_usaha'
        )
        ->leftJoinSub($get_general, 'ref_gen', function ($join) {
          $join->on(\DB::raw('FIND_IN_SET(ref_gen.id, peserta_profil_usaha.bantuan_id )'), '>', \DB::raw('0'));
        })
        ->groupBy('peserta_profil_usaha.id');

      $profil_mulai_usaha = ProfilMulaiUsaha::select([
        'profil_mulai_usaha.id as profil_usaha_id',
        \DB::raw('"MulaiUsaha" AS tipe'),
        'profil_mulai_usaha.alamat_usaha',
        'profil_mulai_usaha.jenis_usaha_id',
        'profil_mulai_usaha.nama_usaha'
      ]);
      $meningkatkan_usaha = ProfilMeningkatkanUsaha::select([
        'profil_meningkatkan_usaha.id as profil_usaha_id',
        \DB::raw('"MeningkatkanUsaha" AS tipe'),
        'profil_meningkatkan_usaha.alamat_usaha',
        'profil_meningkatkan_usaha.jenis_usaha_id',
        'profil_meningkatkan_usaha.nama_usaha'
      ]);
      $profil_usaha = $profil_mulai_usaha->union($meningkatkan_usaha);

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
          'profil_peserta.is_have_usaha',
          'profil_peserta.created_at AS tgl_daftar',
          'profil_peserta.active AS profil_aktif',
          'ref_skpd.nama AS skpd',
          'profil_pendamping.nama AS nama_pendamping',
          'profil_pendamping.idphl',
          'profil_kasatpel.nama AS nama_kasatpel',
          'profil_kasatpel.nrk',
          'nomor_izin_usaha.alamat_usaha_perizinan',
          'nomor_izin_usaha.nomor_usaha_perizinan',
          'nilai_omset AS omset',
          'nilai_aset AS aset',
          'nilai_tenaga_kerja AS tenaga_kerja',
          'peserta_profil_usahas.nama_usaha AS nama_usaha',
          'peserta_profil_usahas.jenis_usaha AS jenis_usaha',
          'peserta_profil_usahas.email_usaha AS email_usaha',
          'peserta_profil_usahas.ponsel_usaha AS ponsel_usaha',
          'peserta_profil_usahas.alamat_usaha_dirumah AS alamat_usaha_dirumah',
          'peserta_profil_usahas.alamat_usaha AS alamat_usaha',
          'peserta_profil_usahas.no_rt_usaha AS no_rt_usaha',
          'peserta_profil_usahas.no_rw_usaha AS no_rw_usaha',
          'peserta_profil_usahas.kelurahan_usaha AS kelurahan_usaha',
          'peserta_profil_usahas.kecamatan_usaha AS kecamatan_usaha',
          'peserta_profil_usahas.kabupaten_usaha AS kabupaten_usaha',
          'peserta_profil_usahas.provinsi_usaha AS provinsi_usaha',
          'peserta_profil_usahas.mulai_beroperasi_usaha AS mulai_beroperasi_usaha',
          'peserta_profil_usahas.tanggal_input_profil_usaha AS tanggal_input_profil_usaha',
          'peserta_profil_usahas.bantuan_id AS bantuan_id',
          'peserta_profil_usahas.bantuan_nama AS bantuan_nama',
        ]);

      //perlu digrouping terkait peserta yang memiliki lebih dari 1 pks maka datanya akan redudant
      $query = $query
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
        ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
          $join->on('tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id');
        })
        ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'tahapan.peserta_id')
        ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', function ($skpd) {
          $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
            ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
        })
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
        ->leftJoinSub($profil_usaha, 'profil_usaha', function ($join) {
          $join->on('peserta_kelompok_sasaran.profil_id', '=', 'profil_usaha.profil_usaha_id')
            ->on(\DB::raw('substr(peserta_kelompok_sasaran.profil_type, 18)'), '=', 'profil_usaha.tipe');
        })
        ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'profil_usaha.jenis_usaha_id')
        ->leftJoinSub($peserta_profil_usaha, 'peserta_profil_usahas', function ($join) {
          $join->on('peserta_profil_usahas.peserta_id', '=', 'profil_peserta.id');
        })->leftJoinSub($get_nomor_perizinan, 'nomor_izin_usaha', function ($join) {
          $join->on('nomor_izin_usaha.peserta_id', '=', 'profil_peserta.id');
        })
        ->leftJoinSub($get_omset, 'omset', function ($join) {
          $join->on(
            'omset.peserta_id',
            '=',
            'profil_peserta.id'
          );
        })
        ->leftJoinSub($get_aset, 'aset', function ($join) {
          $join->on('aset.peserta_id', '=', 'profil_peserta.id');
        })
        ->leftJoinSub($get_tenaga_kerja, 'tenaga_kerja', function ($join) {
          $join->on('tenaga_kerja.peserta_id', '=', 'profil_peserta.id');
        });

      if ($skpd_id && !auth()->user()->isAdminWilayah()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        }
      }

      if (auth()->user()->isAdminWilayah()) {
        $wil = optional(auth()->user()->profil)->skpd->wilayah;
        $wilayah = collect([
          ['kode' => '1', 'nama' => 'Pusat'],
          ['kode' => '2', 'nama' => 'Utara'],
          ['kode' => '3', 'nama' => 'Barat'],
          ['kode' => '4', 'nama' => 'Selatan'],
          ['kode' => '5', 'nama' => 'Timur'],
          ['kode' => '6', 'nama' => 'Kepulauan Seribu'],
        ]);
        $wilayah = $wilayah->where('kode', $wil)->first();
        $wilayah = (object) $wilayah;
        $query = $query->where("profil_peserta.kabupaten", 'like', '%' . $wilayah->nama . '%');
      }

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }

      // filter punya usaha
      if ($request->usaha == 'SUDAH') {
        $query = $query->where("profil_peserta.is_have_usaha", 1);
      } else if ($request->usaha == 'BELUM') {
        $query = $query->where("profil_peserta.is_have_usaha", 0);
      }

      // filter input profil usaha
      if ($request->profil_usaha == 'SUDAH') {
        $query = $query->where('profil_peserta.is_have_usaha', 1);
      } else if ($request->profil_usaha == 'BELUM') {
        $query = $query->whereNull('profil_peserta.is_have_usaha');
      }

      $query = $query->where('ref_kelompok_sasaran.active', true)
        ->orderBy('profil_peserta.id');

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.kecamatan',
        'profil_peserta.kelurahan',
        'profil_peserta.email',
        'profil_peserta.alamat',
        'profil_peserta.ponsel',
        'profil_peserta.is_have_usaha',
        'profil_peserta.created_at',
        'profil_peserta.active',
        'ref_skpd.nama',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
        'nomor_izin_usaha.alamat_usaha_perizinan',
        'nomor_izin_usaha.nomor_usaha_perizinan',
        'nilai_omset',
        'nilai_aset',
        'nilai_tenaga_kerja',
        'peserta_profil_usahas.nama_usaha',
        'peserta_profil_usahas.jenis_usaha',
        'peserta_profil_usahas.email_usaha',
        'peserta_profil_usahas.ponsel_usaha',
        'peserta_profil_usahas.alamat_usaha_dirumah',
        'peserta_profil_usahas.alamat_usaha',
        'peserta_profil_usahas.no_rt_usaha',
        'peserta_profil_usahas.no_rw_usaha',
        'peserta_profil_usahas.kelurahan_usaha',
        'peserta_profil_usahas.kecamatan_usaha',
        'peserta_profil_usahas.kabupaten_usaha',
        'peserta_profil_usahas.provinsi_usaha',
        'peserta_profil_usahas.mulai_beroperasi_usaha',
        'peserta_profil_usahas.tanggal_input_profil_usaha',
        'peserta_profil_usahas.bantuan_id',
        'peserta_profil_usahas.bantuan_nama',
      ]);

      $map = $query->get()->map(function ($row, $no) {

        if ($row->alamat_usaha_dirumah === 1) {
          $alamatRumah = 'YA';
        } else if ($row->alamat_usaha_dirumah === 0) {
          $alamatRumah = 'TIDAK';
        } else if ($row->alamat_usaha_dirumah === null) {
          $alamatRumah = '';
        }

        if ($row->is_have_usaha === 0) {
          $statProfilUsaha = 'BELUM PUNYA USAHA';
        } else if ($row->is_have_usaha === 1) {
          $statProfilUsaha = 'PUNYA USAHA';
        } else if ($row->is_have_usaha === null) {
          $statProfilUsaha = 'BELUM INPUT';
        }

        $idphl = $row->idphl ? " (" . $row->idphl . ")" : "";
        $nrk = $row->nrk ? " (" . $row->nrk . ")" : "";


        return [
          // 'No' => $no + 1,
          'Nama Lengkap' => "" . $row->nama . " ",
          'NIK' => "" . $row->nik . " ",
          'Kecamatan' => $row->kecamatan,
          'Kelurahan' => $row->kelurahan,
          'Alamat' => $row->alamat,
          'Email' => $row->email,
          'Ponsel' => $row->ponsel . " ",
          'SKPD' => "" . $row->skpd . " ",
          'Kasatpel (NRK)' => $row->nama_kasatpel . $nrk,
          'Pendamping (IDPHL)' => $row->nama_pendamping . $idphl,
          'Tanggal Daftar' => Carbon::parse($row->tgl_daftar)->format('d-m-Y'),
          'Profil Usaha' => $statProfilUsaha,
          'Alamat Usaha Perizinan' => $row->alamat_usaha_perizinan,
          'Nomor Perizinan' => "" . $row->nomor_usaha_perizinan . " ",
          'Omset' => $row->omset,
          'Aset' => $row->aset,
          'Tenaga Kerja' => $row->tenaga_kerja,
          'Nama Usaha' => $row->nama_usaha,
          'Jenis Usaha' => $row->jenis_usaha,
          'Email Usaha' => $row->email_usaha,
          'Ponsel Usaha' => $row->ponsel_usaha,
          'Alamat Usaha Dirumah' => $alamatRumah,
          'Alamat Usaha' => $row->alamat_usaha,
          'No RT Usaha' => $row->no_rt_usaha,
          'No RW Usaha' => $row->no_rw_usaha,
          'kelurahan Usaha' => $row->kelurahan_usaha,
          'Kecamatan Usaha' => $row->kecamatan_usaha,
          'Kabupaten Usaha' => $row->kabupaten_usaha,
          'Provinsi Usaha' => $row->provinsi_usaha,
          'Mulai Beroperasi Usaha' => $row->mulai_beroperasi_usaha ? Carbon::parse($row->mulai_beroperasi_usaha)->format('d-m-Y') : '',
          'Tanggal Input Profil Usaha' => $row->tanggal_input_profil_usaha ? Carbon::parse($row->tanggal_input_profil_usaha)->format('d-m-Y') : '',
          'Bantuan ID' => $row->bantuan_id,
          'Bantuan Nama' => $row->bantuan_nama
        ];
        // $no++;
      });

      return $requestSearchQuery->fastExport($map, 'peserta');
    }

    $query = $this->peserta->query();

    //perlu digrouping terkait peserta yang memiliki lebih dari 1 pks maka datanya akan redudant
    $query = $query->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      // ->join('users', 'users.username', '=', 'profil_peserta.nik')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
        $join->on('tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id');
      })
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'tahapan.peserta_id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      // ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id');
      ->leftJoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('katalog_usaha', 'katalog_usaha.profil_usaha_id', '=', 'peserta_profil_usaha.id')
      ->join('ref_skpd', function ($skpd) {
        $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
          ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
      });

    if ($skpd_id && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()->isAdminWilayah()) {
      $wil = optional(auth()->user()->profil)->skpd->wilayah;
      $wilayah = collect([
        ['kode' => '1', 'nama' => 'Pusat'],
        ['kode' => '2', 'nama' => 'Utara'],
        ['kode' => '3', 'nama' => 'Barat'],
        ['kode' => '4', 'nama' => 'Selatan'],
        ['kode' => '5', 'nama' => 'Timur'],
        ['kode' => '6', 'nama' => 'Kepulauan Seribu'],
      ]);
      $wilayah = $wilayah->where('kode', $wil)->first();
      $wilayah = (object) $wilayah;
      $query = $query->where("profil_peserta.kabupaten", 'like', '%' . $wilayah->nama . '%');
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    // filter punya usaha
    if ($request->usaha == 'SUDAH') {
      $query = $query->where("profil_peserta.is_have_usaha", 1);
    } else if ($request->usaha == 'BELUM') {
      $query = $query->where("profil_peserta.is_have_usaha", 0);
    }

    // filter input profil usaha
    if ($request->profil_usaha == 'SUDAH') {
      $query = $query->where("profil_peserta.is_have_usaha", 1);
    } else if ($request->profil_usaha == 'BELUM') {
      $query = $query->whereNull('profil_peserta.is_have_usaha');
    }

    $query = $query->where('ref_kelompok_sasaran.active', true)
      ->groupBy('profil_peserta.id')
      // ->orderBy('mulai_usahas.punya_usaha', 'asc');
      ->orderBy(\DB::raw('profil_peserta.is_have_usaha IS NULL'), 'desc');

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'profil_pendamping.nama',
      'profil_pendamping.idphl',
      'profil_kasatpel.nama',
      'profil_kasatpel.nrk',
      'tahapan.nama',
    ]);

    return $requestSearchQuery->result([
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.active',
      'profil_peserta.registered_by',
      'profil_peserta.created_at',
      'profil_peserta.skpd_id',
      'profil_peserta.is_have_usaha',
      // 'users.id'
    ]);
  }

  public function pesertaGantiSkpd(Request $request)
  {
    if ($request->has('column')) {
      $column = $request->get('column');
      $search = ($column == 'created_at') ? 'created_at' : $column;
      $request->merge(['column' => $search]);
    }
    $skpd = optional(auth()->user()->profil)->skpd;
    $id_peserta = optional(auth()->user()->profil)->id;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
      $request->merge(['req_kode_skpd' => $kode_skpd]);
    }

    // Export Data
    if ($request->get('exportData')) {
      $query = $this->peserta->select([
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
        'profil_peserta.kabupaten',
        'profil_peserta.active',
        'profil_peserta.skpd_id',
        'profil_peserta.created_at',
        'skpd_baru.nama as skpd_baru',
        'skpd_lama.nama as skpd_lama',
        'log_pengajuan_pindah_skpd.tipe_pengajuan',
        'log_pengajuan_pindah_skpd.status_menyetujui',
        'log_pengajuan_pindah_skpd.validated_at',
        config('database.default') == 'mysql' ? 'log_pengajuan_pindah_skpd.pindah_skpd as status_pindah' :\DB::raw('TO_CHAR(log_pengajuan_pindah_skpd.status_pindah) as status_pindah'),
        config('database.default') == 'mysql' ? 'log_pengajuan_pindah_skpd.alasan as alasan' :\DB::raw('TO_CHAR(log_pengajuan_pindah_skpd.alasan) as alasan')
      ]);

      $query = $query->join('log_pengajuan_pindah_skpd', 'log_pengajuan_pindah_skpd.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_skpd as SKPD_BARU', 'SKPD_BARU.id', '=', 'log_pengajuan_pindah_skpd.skpd_baru')
        ->join('ref_skpd as SKPD_LAMA', 'SKPD_LAMA.id', '=', 'log_pengajuan_pindah_skpd.skpd_lama');

      if ($skpd_id) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          if ($request->type === 'verifikasi') {
            $query = $query->whereIn('log_pengajuan_pindah_skpd.skpd_baru', $skpd_ids)
              ->where(function ($q) {
                $q->where('log_pengajuan_pindah_skpd.tipe_pengajuan', 1)
                  ->orWhere('log_pengajuan_pindah_skpd.tipe_pengajuan', 2);
              });
          }
          if ($request->type === 'persetujuan') {
            $query = $query->whereIn('log_pengajuan_pindah_skpd.skpd_lama', $skpd_ids)
              ->where('log_pengajuan_pindah_skpd.tipe_pengajuan', 2);
          }
          $request->merge(['req_skpd_ids' => $skpd_ids]);
        }
      }

      if ($request->year) {
        $query = $query->whereYear('log_pengajuan_pindah_skpd.created_at', $request->year);
      }

      $query = $query
        ->whereNotNull('profil_peserta.skpd_id')
        ->groupBy([
          'profil_peserta.id',
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.alamat',
          'profil_peserta.kecamatan',
          'profil_peserta.kabupaten',
          'profil_peserta.active',
          'profil_peserta.skpd_id',
          'profil_peserta.created_at',
          'skpd_baru.nama',
          'skpd_lama.nama',
          'log_pengajuan_pindah_skpd.tipe_pengajuan',
          'log_pengajuan_pindah_skpd.status_menyetujui',
          'log_pengajuan_pindah_skpd.validated_at',
          config('database.default') == 'mysql' ? 'log_pengajuan_pindah_skpd.pindah_skpd' :\DB::raw('TO_CHAR(log_pengajuan_pindah_skpd.status_pindah)'),
          config('database.default') == 'mysql' ? 'log_pengajuan_pindah_skpd.alasan' :\DB::raw('TO_CHAR(log_pengajuan_pindah_skpd.alasan)')
        ]);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
        'profil_peserta.kabupaten',
        'profil_peserta.active',
        'profil_peserta.skpd_id',
        'profil_peserta.created_at',
        'skpd_lama.nama',
        'skpd_baru.nama',
      ]);

      $mapping = $query->get()->map(function ($row) {
        if ($row->status_menyetujui == 1) $status = 'Diterima';
        if ($row->status_menyetujui == 0) $status = 'Ditolak';
        if ($row->status_menyetujui == null) $status = 'Menunggu';

        return [
          'Nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'NIK' => "" . $row->nik . " ",
          'Email' => $row->email,
          'Ponsel' => $row->ponsel . " ",
          'Alamat' => $row->alamat,
          'Kecamatan' => $row->kecamatan,
          'Kabupaten' => $row->kabupaten,
          'SKPD Lama' => $row->skpd_lama,
          'SKPD Baru' => $row->skpd_baru,
          'Tahun Pengajuan Pindah' =>  $row->created_at ? Carbon::parse($row->created_at)->format('Y') : '',
          'Tipe Pengajuan' =>  $row->tipe_pengajuan,
          'Status Menyetujui SKPD Lama' =>  $row->tipe_pengajuan == 2 ? $status : '',
          'Alasan' =>  $row->alasan,
          'Status Pengajuan' =>  $row->status_pindah,
          'Tanggal Peserta Disetujui Pindah' =>  $row->validated_at  ? Carbon::parse($row->validated_at)->format('d-m-Y') : '',
        ];
      });

      return $requestSearchQuery->fastExport(
        $mapping,
        'ganti-skpd-peserta'
      );
    }

    $query = $this->peserta->select([
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.active',
      'profil_peserta.skpd_id',
      'profil_peserta.created_at',
      // 'ref_kecamatan.nama',
      // 'jenis_usaha_kbli.jenis_usaha',
    ]);

    $query = $query->join('log_pengajuan_pindah_skpd', 'log_pengajuan_pindah_skpd.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_skpd as SKPD_BARU', 'SKPD_BARU.id', '=', 'log_pengajuan_pindah_skpd.skpd_baru')
      ->join('ref_skpd as SKPD_LAMA', 'SKPD_LAMA.id', '=', 'log_pengajuan_pindah_skpd.skpd_lama')
      ->join('ref_kecamatan as KECAMATAN', 'KECAMATAN.id', '=', 'log_pengajuan_pindah_skpd.kecamatan_usaha')
      ->join('jenis_usaha_kbli as KBLI', 'KBLI.id', '=', 'log_pengajuan_pindah_skpd.jenis_usaha_tujuan');

    if ($skpd_id) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        if ($request->type === 'verifikasi') {
          $query = $query->whereIn('log_pengajuan_pindah_skpd.skpd_baru', $skpd_ids)
                         ->where(function ($q) {
                            $q->where('log_pengajuan_pindah_skpd.tipe_pengajuan', 1)
                            ->orWhere('log_pengajuan_pindah_skpd.tipe_pengajuan', 2);
                         });
        }

        if ($request->type === 'persetujuan') {
          $query = $query->whereIn('log_pengajuan_pindah_skpd.skpd_lama', $skpd_ids)
                         ->where('log_pengajuan_pindah_skpd.tipe_pengajuan', 2);
        }
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }

    if ($request->year) {
      $query = $query->whereYear('log_pengajuan_pindah_skpd.created_at', $request->year);
    }

    $query = $query
      ->whereNotNull('profil_peserta.skpd_id')
      ->groupBy([
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
        'profil_peserta.kabupaten',
        'profil_peserta.active',
        'profil_peserta.skpd_id',
        'profil_peserta.created_at',
        // 'ref_kecamatan.nama',
        // 'jenis_usaha_kbli.jenis_usaha',
      ]);

    // return getQueries($query);
    $cache_key = PengajuanPindahSkpd::CACHE_TAG . '-' . $id_peserta . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PengajuanPindahSkpd::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request,
        $query,
        [
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.alamat',
          'profil_peserta.kecamatan',
        ]
      );


      $result = $requestSearchQuery->result();
      return PesertaGantiSkpdResource::collection($result);
    });
    return $data;
  }

  public function pindahSkpd(Request $request)
  {
    try {
      // DB::transaction(function () use ($request) {
        $check = PengajuanPindahSkpd::where('peserta_id', $request->id_peserta)->orderBy('created_at', 'DESC')->first();
        if ($check) {
          if ($check->status_pindah == 'menunggu') {
            return $this->redirectResponse($request, 'Pengajuan Pindah SKPD tidak dapat dilakukan. Anda Sudah Mengajukan Pindah SKPD', 'error');
          }
        }

        if ($request->pendamping_id || $request->fasilitas_terakhir > 1) {
          $request->merge([
            'tipe_pengajuan' => 2,
          ]);
        }

        if ($request->pendamping_id == null && $request->fasilitas_terakhir == 1) {
          $request->merge([
            'tipe_pengajuan' => 1,
          ]);
        }

        $request->merge([
          'status_pindah' => 'menunggu',
          'peserta_id' => $request->id_peserta,
        ]);

        $only = $this->pindah_skpd->make(
          $request->only(
            'peserta_id',
            'nama_peserta',
            'nik',
            'alamat_usaha',
            'jenis_usaha',
            'skpd_baru',
            'skpd_lama',
            'alasan',
            'status_pindah',
            'tipe_pengajuan',
            'kecamatan_usaha',
            'kabupaten_usaha',
            'jenis_usaha_tujuan'
          )
        );

        $this->pindah_skpd->save($only, $request->input(), $request->file('upload'));

        return $this->redirectResponse($request, 'Pengajuan Berhasil disimpan.', 'success');
      // });
    } catch (\Throwable $th) {
      return $this->redirectResponse($request, 'Pengajuan Pindah SKPD tidak dapat dilakukan.', 'error');
    }
  }


  // new function get user id
  public function getPesertaGantiSkpd(Request $request){

    $data = PengajuanPindahSkpd::orderBy('created_at', 'desc')
    ->where('peserta_id', $request->peserta)
    ->with('jenisUsaha','refKec', 'skpdLama', 'skpdBaru')
    ->first();
    $datas = [
      'all' => $data,
      'jenis_usaha_tujuan_nama' => $data->jenisUsaha->jenis_usaha,
      'jenis_usaha_tujuan_kategori' => $data->jenisUsaha->kategori,
      'jenis_usaha_tujuan_id' => $data->jenisUsaha->id,
      'nik' => $data->nik,
      'nama_peserta' => $data->nama_peserta,
      'skpd_lama' => $data->skpdLama->nama,
      'kecamatan_usaha_nama' => $data->refKec->nama,
      'kecamatan_usaha_id' => $data->refKec->id,
      'kabupaten_usaha_id' => $data->refKec->kabupaten_id,
      'alasan' => $data->alasan,
      'skpd_baru' => $data->skpdBaru->nama
    ];

    return $datas;
  }

  public function pengajuanPindahSkpd(Request $request)
  {
    if ($request->type == 'persetujuan') {
      try {
        $check = PengajuanPindahSkpd::where('peserta_id', $request->peserta_id)->orderBy('created_at', 'DESC')->first();

        if ($check) {
          PengajuanPindahSkpd::where('id', $check->id)
            ->update([
                'status_menyetujui' => $request->status,
                'catatan_skpd' => $request->catatan,
                'verified_by' => auth()->user()->username,
                'verified_at' => Carbon::now()
            ]);

          return $this->redirectResponse($request, 'Data Berhasil Disimpan.', 'success');
        }
      } catch (\Throwable $th) {
        return $this->redirectResponse($request, 'Proses Tidak Dapat Dilakukan.', 'error');
      }
    }
    if ($request->type == 'verifikasi') {
      try {
        DB::transaction(function () use ($request) {
          $check = PengajuanPindahSkpd::where('peserta_id', $request->peserta_id)->orderBy('created_at', 'DESC')->first();
          if ($request->status == 'diterima') {
            if ($check->status_pindah == 'menunggu') {
              PengajuanPindahSkpd::where('id', $check->id)
                ->update([
                  'status_pindah' => $request->status,
                  'catatan' => $request->catatan,
                  'validated_by' => auth()->user()->username,
                  'validated_at' => Carbon::now()
                ]);

              PesertaKelompokSasaran::where('peserta_id', $request->peserta_id)
                ->update(['pendamping_id' => null]);

                $peserta = ProfilPeserta::where('id', $request->peserta_id)->first();
                $user = User::where('profil_id', $peserta->id)->first();

                // update pilih wilayah pendamping
                $updateOrNew = V2PilihWilayahPendamping::firstOrNew([
                    'user_id' => $user->id
                ]);
                $updateOrNew->user_id = $user->id;
                $updateOrNew->kecamatan_id = $request->kecamatan_usaha_id;
                $updateOrNew->kabupaten_id = $request->kabupaten_usaha_id;
                $updateOrNew->save();

                $profilUsaha = ProfilUsaha::where('user_id', $user->id)->get();
                // cek dulu nya. apakah doi punya banyak usaha, kalo banyak update flag verifikasi dan activenya kemudian tambah baru
                $countUsaha = count($profilUsaha);
                if ($countUsaha > 0) {
                  // update user profil usaha
                  foreach ($profilUsaha as $value) {
                    ProfilUsaha::where('user_id', $user->id)->update([
                      'verifikasi' => NULL,
                      'active' => 0,
                    ]);
                  }
                  // updated lagi yg pertamanya
                  $updated2 = ProfilUsaha::where('user_id', $user->id)->first();
                  $updated2->jenis_usaha = $request->jenis_usaha_tujuan_nama;
                  $updated2->verifikasi = NULL;
                  $updated2->active = 1;
                  $updated2->save();
                }
              $peserta = ProfilPeserta::findBySlugOrFail($request->slug_peserta);
              $peserta->fill(
                $request->only(
                  'skpd_id'
                )
              );
              $this->peserta->save($peserta, $request->input());
            }
          } else {
            PengajuanPindahSkpd::where('id', $check->id)->update(['status_pindah' => $request->status, 'catatan' => $request->catatan]);
          }
        });
        return $this->redirectResponse($request, 'Pengajuan Berhasil disimpan.', 'success');
      } catch (\Throwable $th) {
        return $this->redirectResponse($request, 'Pengajuan Pindah SKPD tidak dapat dilakukan.', 'error');
      }
    }
  }

  public function searchNonDki(Request $request)
  {
    //karena admin peserta juga di tampilkan di kasatpel dan admin skpd maka perlu difilter
    //tampilkan hanya peserta yg ikut pelatihan dimana jenis pelatihan yg diikuti itu skdpnya sama dengan skpd kasatpel/admin skpd
    if ($request->has('column')) {
      $column = $request->get('column');
      $search = isset($this->cc[$column]) ? $this->cc[$column] : $column;
      $search = ($search == 'tahapan_terakhir') ? 'tahapan.urutan' : $search;
      $request->merge(['column' => $search]);
    }

    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    //kita perlu mengetahui tahapan terakhir dari peserta pkt
    //pertama kita cari tahapan peserta terakhir
    $peserta_tahapan = \DB::table('peserta_tahapan')
      ->select([
        'peserta_tahapan.peserta_id',
        \DB::raw('max(tahapan_id) as tid')
      ])
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', function ($skpd) {
        $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
          ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
      })
      ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'ref_pelatihan.jenis_usaha_id');

    if (!empty($kode_skpd) && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $peserta_tahapan = $peserta_tahapan->whereIn('ref_skpd.id', $skpd_ids);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $peserta_tahapan = $peserta_tahapan->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      $request->merge(['req_kasatpel_id' => $kasatpel_id]);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $peserta_tahapan = $peserta_tahapan->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      $request->merge(['req_pendamping_id' => $pendamping_id]);
    }

    $peserta_tahapan = $peserta_tahapan->groupBy('peserta_tahapan.peserta_id');
    //berikutnya kita cari tahu tahapan terakhir itu apa
    $tahapan_terakhir = \DB::table('ref_tahapan')
      ->joinSub($peserta_tahapan, 'pt', function ($join) {
        $join->on('pt.tid', '=', 'ref_tahapan.id');
      })
      ->where('active', true);

    // EXPORT EXCEL
    if ($request->get('exportData')) {
      $profil_mulai_usaha = ProfilMulaiUsaha::select([
        'profil_mulai_usaha.id as profil_usaha_id',
        \DB::raw('"MulaiUsaha" AS tipe'),
        'profil_mulai_usaha.alamat_usaha',
        'profil_mulai_usaha.jenis_usaha_id',
        'profil_mulai_usaha.nama_usaha'
      ]);
      $meningkatkan_usaha = ProfilMeningkatkanUsaha::select([
        'profil_meningkatkan_usaha.id as profil_usaha_id',
        \DB::raw('"MeningkatkanUsaha" AS tipe'),
        'profil_meningkatkan_usaha.alamat_usaha',
        'profil_meningkatkan_usaha.jenis_usaha_id',
        'profil_meningkatkan_usaha.nama_usaha'
      ]);
      $profil_usaha = $profil_mulai_usaha->union($meningkatkan_usaha);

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
          'profil_peserta.active as profil_aktif',
          'ref_skpd.kode as kode_skpd',
          'ref_skpd.nama as skpd',
          'ref_pelatihan.nama as pelatihan',
          'tahapan.nama as tahapan',
          'ref_pelatihan_angkatan.nama as angkatan',
          'ref_kelompok_sasaran.nama as kelompok_sasaran',
          'ref_jenis_usaha.nama as jenis_usaha',
          'profil_usaha.nama_usaha'
        ]);

      //perlu digrouping terkait peserta yang memiliki lebih dari 1 pks maka datanya akan redudant
      $query = $query
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
        ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
          $join->on('tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id');
        })
        ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'tahapan.peserta_id')
        ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', function ($skpd) {
          $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
            ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
        })
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
        ->leftJoinSub($profil_usaha, 'profil_usaha', function ($join) {
          $join->on('peserta_kelompok_sasaran.profil_id', '=', 'profil_usaha.profil_usaha_id')
            ->on(\DB::raw('substr(peserta_kelompok_sasaran.profil_type, 18)'), '=', 'profil_usaha.tipe');
        })
        ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'profil_usaha.jenis_usaha_id');

      if ($skpd_id && !auth()->user()->isAdminWilayah()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        }
      }

      // if (auth()->user()->isAdminWilayah()) {
      //   $wil = optional(auth()->user()->profil)->skpd->wilayah;
      //   $wilayah = collect([
      //     ['kode' => '1', 'nama' => 'Pusat'],
      //     ['kode' => '2', 'nama' => 'Utara'],
      //     ['kode' => '3', 'nama' => 'Barat'],
      //     ['kode' => '4', 'nama' => 'Selatan'],
      //     ['kode' => '5', 'nama' => 'Timur'],
      //     ['kode' => '6', 'nama' => 'Kepulauan Seribu'],
      //   ]);
      //   $wilayah = $wilayah->where('kode', $wil)->first();
      //   $wilayah = (object) $wilayah;
      //   $query = $query->where("profil_peserta.kabupaten", 'like', '%' . $wilayah->nama . '%');
      // }

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
      $query = $query->where('profil_peserta.ktp_jakarta', false)
        ->where('ref_kelompok_sasaran.active', true);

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
        'ref_pelatihan_angkatan.nama',
        'ref_kelompok_sasaran.nama',
        'ref_jenis_usaha.nama',
        'profil_usaha.nama_usaha'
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
          'Tahapan' => "" . $row->tahapan . " ",
          'Angkatan' => "" . $row->angkatan . " ",
          'Kasatpel (NRK)' => $row->kasatpel_nama . $nrk,
          'Pendamping (IDPHL)' => $row->pendamping_nama . $idphl,
          'Tanggal Daftar' => Carbon::parse($row->tgl_daftar)->format('d-m-Y'),
          'Kelompok Sasaran' => "" . $row->kelompok_sasaran . " ",
          'Jenis Usaha' => "" . $row->jenis_usaha . " ",
          'Nama Usaha' => "" . $row->nama_usaha . " ",
          'Tahun' => "" . Carbon::parse($row->tgl_daftar)->format('Y') . " ",
        ];
      });

      return $requestSearchQuery->fastExport($map, 'peserta');
    }

    $query = $this->peserta->select([
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.active',
      'profil_peserta.registered_by',
      'profil_peserta.created_at',
    ]);

    //perlu digrouping terkait peserta yang memiliki lebih dari 1 pks maka datanya akan redudant
    $query = $query->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
        $join->on('tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id');
      })
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'tahapan.peserta_id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      // ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id');
      ->join('ref_skpd', function ($skpd) {
        $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
          ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
      });

    if ($skpd_id && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }

    // if (auth()->user()->isAdminWilayah()) {
    //   $wil = optional(auth()->user()->profil)->skpd->wilayah;
    //   $wilayah = collect([
    //     ['kode' => '1', 'nama' => 'Pusat'],
    //     ['kode' => '2', 'nama' => 'Utara'],
    //     ['kode' => '3', 'nama' => 'Barat'],
    //     ['kode' => '4', 'nama' => 'Selatan'],
    //     ['kode' => '5', 'nama' => 'Timur'],
    //     ['kode' => '6', 'nama' => 'Kepulauan Seribu'],
    //   ]);
    //   $wilayah = $wilayah->where('kode', $wil)->first();
    //   $wilayah = (object) $wilayah;
    //   $query = $query->where("profil_peserta.kabupaten", 'like', '%' . $wilayah->nama . '%');
    // }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      $request->merge(['req_kasatpel_id' => $kasatpel_id]);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      $request->merge(['req_pendamping_id' => $pendamping_id]);
    }

    $query = $query
      ->where('profil_peserta.ktp_jakarta', false)
      ->where('ref_kelompok_sasaran.active', true)
      ->groupBy([
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
        'profil_peserta.kabupaten',
        'profil_peserta.active',
        'profil_peserta.registered_by',
        'profil_peserta.created_at',
      ]);

    $cache_key = ProfilPeserta::CACHE_TAG . '-searchnondki-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG, PesertaPelatihan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
        'tahapan.nama',
      ]);

      $result = $requestSearchQuery->result([]);
      return ProfilPesertaNonDkiResource::collection($result);
    });
    return $data;
  }

  public function cekPeserta(Request $request)
  {
    $query = \DB::table('profil_peserta')->select(['id', 'nama'])->where('nik', $request->peserta)->first();
    return response()->json($query);
  }

  public function searchNonDkiNoPendamping(Request $request)
  {
    //karena admin peserta juga di tampilkan di kasatpel dan admin skpd maka perlu difilter
    //tampilkan hanya peserta yg ikut pelatihan dimana jenis pelatihan yg diikuti itu skdpnya sama dengan skpd kasatpel/admin skpd
    $skpd = optional(auth()->user()->profil)->skpd;
    $kecamatans = optional(auth()->user()->profil)->kecamatan_id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    if ($request->get('exportData')) {
      $lastTahapan = PesertaTahapan::select('peserta_id', \DB::raw('MAX(tahapan_id) as tid'))
        ->groupBy('peserta_tahapan.peserta_id');

      $query = $this->peserta->query()
        ->select([
          'profil_peserta.id',
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.kecamatan',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.created_at as tgl_dibuat',
          'profil_peserta.active as profil_aktif',
          'ref_kelompok_sasaran.nama as kelompok_sasaran',
          'ref_skpd.nama as skpd',
          'ref_tahapan.nama as tahapan',
        ]);

      //perlu digrouping terkait peserta yang memiliki lebih dari 1 pks maka datanya akan redudant
      $query = $query
        ->joinSub($lastTahapan, 'tahapan_peserta', function ($join) {
          $join->on('profil_peserta.id', '=', 'tahapan_peserta.peserta_id');
        })
        ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->leftJoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
        ->leftJoin('ref_tahapan', 'ref_tahapan.id', '=', 'tahapan_peserta.tid')
        // ->where('profil_peserta.ktp_jakarta', false)
        ->whereNull('peserta_kelompok_sasaran.pendamping_id');

      if (!empty($kode_skpd)) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        }
      }

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.kecamatan',
        'profil_peserta.skpd_id',
        'ref_skpd.nama as skpd',
        'ref_kelompok_sasaran.nama as kelompok_sasaran',
        'ref_tahapan.nama as tahapan',
      ]);

      $mapping = $query->get()->map(function ($row) {
        return [
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'nik' => "" . $row->nik . " ",
          'kecamatan' => $row->kecamatan,
          'email' => $row->email,
          'ponsel' => $row->ponsel . " ",
          'skpd' => "" . $row->skpd . " ",
          'kelompok_sasaran' => "" . $row->kelompok_sasaran . " ",
          'tahapan' => "" . $row->tahapan . " ",
        ];
      });

      return $requestSearchQuery->fastExport(
        $mapping,
        'peserta_belum_punya_pendamping'
      );
    }

    $query = $this->peserta->select([
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'profil_peserta.active',
      'profil_peserta.registered_by',
      'profil_peserta.created_at',
      'profil_peserta.skpd_id',
      'profil_peserta.ktp_jakarta',
      // 'wil_kec.nama as wil_kec',
      // 'wil_kab.nama as wil_kab'
    ])->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id');

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
        ->whereIn('ref_skpd.id', $skpd_ids);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }

      if (auth()->user()->is_kasatpel) {
        $query = $query->join('users', 'users.username', '=', 'profil_peserta.nik')
          ->join('pilih_wilayah_pendamping', 'pilih_wilayah_pendamping.user_id', '=', 'users.id')
          // ->join('ref_kecamatan wil_kec', 'wil_kec.id', '=', 'pilih_wilayah_pendamping.kecamatan_id')
          // ->join('ref_kabupaten wil_kab', 'wil_kab.id', '=', 'pilih_wilayah_pendamping.kabupaten_id')
          ->join('ref_kecamatan','ref_kecamatan.id', '=', 'pilih_wilayah_pendamping.kecamatan_id')
          ->join('ref_kabupaten', 'ref_kabupaten.id', '=', 'pilih_wilayah_pendamping.kabupaten_id')
          ->whereIn('pilih_wilayah_pendamping.kecamatan_id', explode(',', $kecamatans));
      }
    }

    $query = $query->whereNull('peserta_kelompok_sasaran.pendamping_id');

    $cache_key = ProfilPeserta::CACHE_TAG . '-searchndnp-'. md5($kecamatans) . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG, PesertaTahapan::CACHE_TAG, PesertaKelompokSasaran::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
        'ref_kelompok_sasaran.nama'
      ]);

      $result = $requestSearchQuery->result();
      return PesertaSetPendampingResource::collection($result);
    });
    return $data;
  }

  public function count(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }
    $kode_lama = optional($skpd)->kode_lama;
    $query = $this->peserta->query();

    //kita perlu mengetahui tahapan terakhir dari peserta pkt
    //pertama kita cari tahapan peserta terakhir
    //select peserta_kelompok_sasaran_id, max(tahapan_id) as tid from peserta_tahapan GROUP BY peserta_id
    $peserta_tahapan = \DB::table('peserta_tahapan')
      ->select([
        'peserta_tahapan.peserta_id',
        \DB::raw('max(tahapan_id) as tid')
      ])
      ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id');

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $kode_skpd = str_replace('000', '%', $kode_skpd);
        $peserta_tahapan = $peserta_tahapan->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
          ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
          ->where('ref_skpd.kode', 'like', $kode_skpd);

        // cek kode lama
        if ($kode_lama) {
          $kodes = explode(',', $kode_lama);
          foreach ($kodes as $kode) {
            $kode_l = str_replace('000', '%', $kode);
            $peserta_tahapan = $peserta_tahapan->orWhere('ref_skpd.kode', 'like', $kode_l);
          }
        }
      }
    }

    $peserta_tahapan = $peserta_tahapan->groupBy('peserta_tahapan.peserta_id');
    //berikutnya kita cari tahu tahapan terakhir itu apa
    $tahapan_terakhir = \DB::table('ref_tahapan')
      ->joinSub($peserta_tahapan, 'pt', function ($join) {
        $join->on('pt.tid', '=', 'ref_tahapan.id');
      });
    // ->where('active', true);

    $query = $query->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
        $join->on('tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id');
      });

    // $query = $query->where('profil_peserta.ktp_jakarta', false)
    return $query->whereNull('peserta_kelompok_sasaran.pendamping_id')->count();
  }

  /**
   * Get a validator for an incoming registration request.
   *
   * @param array $data
   *
   * @return \Illuminate\Contracts\Validation\Validator
   */
  protected function validator(array $data)
  {
    return Validator::make($data, [
      'nik' => 'required|string|max:24',
      // 'kk' => 'required|string|max:24',
      'email' => 'required|string|email|max:191',
      // 'ponsel' => 'required|string|max:32',
    ]);
  }

  public function store(Request $request)
  {
    $this->authorize('Manage Peserta SKPD');

    $save = $this->peserta->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Peserta baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'Peserta baru TIDAK BISA ditambahkan!', 'error');
  }

  public function setPendamping($pks, Request $request)
  {
    $this->authorize('Manage Peserta SKPD');
    $pks = PesertaKelompokSasaran::findBySlug($pks);
    if (!$pks) abort(403, 'Data yang anda maksud tidak ada!');

    // get profil data pendamping
    $profilPendamping = ProfilPendamping::find($request->pendamping_id);
    $namaPendamping = $profilPendamping->nama;
    $telpPendamping = $profilPendamping->ponsel;

    $pks->pendamping_id = $request->pendamping_id;
    $save = $this->peserta->setPendamping($pks, $request->input());
    if ($save) {
      //Send wa
      $whatsAppService = new WhatsappApi();
      $post = [
        'phone'   => $request->ponsel,
        'message' => "Selamat anda telah mendapatkan pendamping dengan Nama {$namaPendamping} dan No telp {$telpPendamping}, silahkan menghubungi pendamping anda untuk mendapatkan fasilitasi dan pemdampingan lebih lanjut",
        'spintax' => true
      ];
      $whatsAppService->sendMessage($post);
      return $this->redirectResponse($request, 'Set Pendamping Peserta berhasil disimpan!');
    }

    return $this->redirectResponse($request, 'Set Pendamping Peserta  TIDAK BISA disimpan!', 'error');
  }

  /**
   * @param User              $user
   * @param UpdateUserRequest $request
   *
   * @throws \Illuminate\Database\Eloquent\MassAssignmentException
   *
   * @return mixed
   */
  public function update($peserta, Request $request)
  {
    $this->authorize('Manage Peserta SKPD');
    $peserta = ProfilPeserta::findBySlug($peserta);
    $this->peserta->save($peserta, $request->input());

    return $this->redirectResponse($request, 'Peserta berhasil diupdate!');
  }

  public function gantiSkpd($peserta, Request $request)
  {
    $peserta = ProfilPeserta::findBySlugOrFail($peserta);

    $peserta->fill(
      $request->only(
        'skpd_id'
      )
    );

    $this->peserta->save($peserta, $request->input());

    return $this->redirectResponse($request, 'SKPD Peserta Berhasil Diubah.');
  }

  /**
   * @param User    $user
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($peserta, Request $request)
  {
    $this->authorize('Manage Peserta SKPD');

    try {
      $peserta = ProfilPeserta::findBySlug($peserta);
      $this->peserta->destroy($peserta);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Peserta tersebut tidak bisa dihapus!', 'error');
    }

    return $this->redirectResponse($request, 'Peserta telah dihapus!');
  }

  public function activeToggle($peserta)
  {
    $this->authorize('Manage Peserta SKPD');

    $peserta = ProfilPeserta::findBySlug($peserta);

    $toggle = !$peserta->active;
    if ($peserta->update(['active' => $toggle])) {
      //sync active status with related user
      $user = $peserta->user;
      if ($user) {
        $user = $user->update(['active' => $toggle]);
      }

      if ($user) {
        $inset = PesertaAktifHistory::create([
          'peserta_id' => $peserta->id,
          'kategori_id' => null,
          'status_aktif' => $peserta->active,
          'status_desc' => null,
        ]);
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
    $this->authorize('Manage Peserta SKPD');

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

  public function trackingByQr($slug)
  {
    $record = ProfilPeserta::findBySlug($slug);
    $result = null;
    if ($record) {
      $query = ProfilPeserta::select([
        'profil_peserta.id',
        'profil_peserta.registrasi_id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',  //map to user->email
        'profil_peserta.ponsel', //map to user->ponsel
        'profil_peserta.jenis_kelamin',
        'profil_peserta.tempat_lahir',
        'profil_peserta.tgl_lahir',
        'profil_peserta.agama',
        'profil_peserta.status_kawin',
        'profil_peserta.status_keluarga',
        'profil_peserta.pendidikan',
        'profil_peserta.pekerjaan',
        'profil_peserta.kewarganegaraan',
        'profil_peserta.alamat', //map to user->alamat
        'profil_peserta.no_rt',
        'profil_peserta.no_rw',
        'profil_peserta.kelurahan',
        'profil_peserta.kecamatan',
        'profil_peserta.kabupaten',
        'profil_peserta.provinsi',
        'profil_peserta.kode_pos',
        'profil_peserta.domisili_ktp',
        'profil_peserta.domisili_alamat',
        'profil_peserta.domisili_rt',
        'profil_peserta.domisili_rw',
        'profil_peserta.domisili_kelurahan',
        'profil_peserta.domisili_kecamatan',
        'profil_peserta.domisili_kabupaten',
        'profil_peserta.domisili_provinsi',
        'profil_peserta.domisili_kodepos',
        'ref_kelompok_sasaran.nama as nama_kelompok_sasaran',
        'ref_skpd.nama as skpd',
        'profil_kasatpel.nama as kasatpel_nama',
        'profil_pendamping.nama as pendamping_nama',
        'ref_pelatihan.nama as pelatihan',
        'ref_pelatihan_angkatan.nama as angkatan',
      ])
        ->leftjoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftjoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->leftjoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->leftjoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
        ->leftjoin('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

      $query->where('profil_peserta.id', $record->id);

      $result = $query->get();
      // die($result);
    }
    $out = $result ? $result->map(function ($item) {
      return [
        // 'id'=>$item->id,
        'nama' => $item->nama,
        // 'nik'=>$item->nik,
        'email' => $item->email,
        'ponsel' => $item->ponsel,
        'alamat' => $item->alamat,
        'photo' => $item->photo,
        'tempat_lahir' => $item->tempat_lahir,
        'tgl_lahir' => optional($item->tgl_lahir)->format('d F Y'),
        'jenis_kelamin' => $item->jenis_kelamin == 1 ? 'Laki-laki' : 'Perempuan',
        'kelompok_sasaran' => $item->nama_kelompok_sasaran,
        // 'pelatihan_peserta'=>$item->pelatihan_peserta,
        'tahapan_peserta' => $item->tahapan_peserta,
        'skpd' => $item->skpd,
        'kasatpel' => $item->kasatpel_nama,
        'pendamping' => $item->pendamping_nama,
        'pelatihan' => $item->pelatihan,
        'angkatan' => $item->angkatan,
      ];
    }) : [];
    return [
      'items' => $out
    ];
  }

  public function trackingByQrKurasi($slug)
  {
    $record = PesertaKurasiDetail::findBySlug($slug);
    $peserta = $record->pesertaKurasi->peserta;
    $pesertaId = $peserta->id;
    if ($pesertaId) {
      $query = ProfilPeserta::select([
        'profil_peserta.id',
        'profil_peserta.registrasi_id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',  //map to user->email
        'profil_peserta.ponsel', //map to user->ponsel
        'profil_peserta.jenis_kelamin',
        'profil_peserta.tempat_lahir',
        'profil_peserta.tgl_lahir',
        'profil_peserta.agama',
        'profil_peserta.status_kawin',
        'profil_peserta.status_keluarga',
        'profil_peserta.pendidikan',
        'profil_peserta.pekerjaan',
        'profil_peserta.kewarganegaraan',
        'profil_peserta.alamat', //map to user->alamat
        'profil_peserta.no_rt',
        'profil_peserta.no_rw',
        'profil_peserta.kelurahan',
        'profil_peserta.kecamatan',
        'profil_peserta.kabupaten',
        'profil_peserta.provinsi',
        'profil_peserta.kode_pos',
        'profil_peserta.domisili_ktp',
        'profil_peserta.domisili_alamat',
        'profil_peserta.domisili_rt',
        'profil_peserta.domisili_rw',
        'profil_peserta.domisili_kelurahan',
        'profil_peserta.domisili_kecamatan',
        'profil_peserta.domisili_kabupaten',
        'profil_peserta.domisili_provinsi',
        'profil_peserta.domisili_kodepos',
        'ref_kelompok_sasaran.nama as nama_kelompok_sasaran',
        'ref_skpd.nama as skpd',
        'profil_kasatpel.nama as kasatpel_nama',
        'profil_pendamping.nama as pendamping_nama'
      ])
        ->leftjoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftjoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->leftjoin('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

      $query->where('profil_peserta.id', $pesertaId);

      $result = $query->get();
    }

    $out = $result ? $result->map(function ($item) use ($record) {
      return [
        'nama' => $item->nama,
        'email' => $item->email,
        'ponsel' => $item->ponsel,
        'alamat' => $item->alamat,
        'photo' => $item->photo,
        'tempat_lahir' => $item->tempat_lahir,
        'tgl_lahir' => optional($item->tgl_lahir)->format('d F Y'),
        'jenis_kelamin' => $item->jenis_kelamin == 1 ? 'Laki-laki' : 'Perempuan',
        'kelompok_sasaran' => $item->nama_kelompok_sasaran,
        'tahapan_peserta' => $item->tahapan_peserta,
        'skpd' => $item->skpd,
        'kasatpel' => $item->kasatpel_nama,
        'pendamping' => $item->pendamping_nama,
        'nama_usaha' => $record->produk->nama_produk,
        'foto_produk' => $record->produk->image_url
      ];
    }) : [];
    return [
      'items' => $out
    ];
  }

  public function updateBiodata($peserta, Request $request)
  {
    $this->authorize('Edit Profil Sendiri');
    if ($request->pendidikan == 'Pilih Pendidikan') {
      return $this->redirectResponse($request, 'Update profil gagal harap pilih jenis pendidikan.', 'error');
    } else {
      $peserta = ProfilPeserta::findBySlug($peserta);
      $request->merge(['npwp' => str_replace(['.', '-'], '', $request->npwp)]);
      $only = $request->only([
        'pendidikan',
        'npwp'
      ]);
      $peserta->update($only);

      return $this->redirectResponse($request, 'Update profil telah berhasil disimpan.', 'success', $only);
    }
  }

  public function activityHistory(Request $request) {
    $nik = auth()->user()->username;
    $peserta = ProfilPeserta::where('nik', $nik)->first();

    $pelatihan = \DB::table('peserta_pelatihan')->select([
      'peserta_id',
      \DB::raw("'pelatihan_APBD' AS aktifitas"),
      \DB::raw("'2' AS aktifitas_id"),
      'ref_pelatihan.nama as nama_pelatihan',
      'ref_pelatihan_angkatan.nama as nama_angkatan',
      'peserta_pelatihan.created_at',
    ])
    ->join('ref_pelatihan', 'ref_pelatihan.id', 'peserta_pelatihan.pelatihan_id')
    ->join('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', 'peserta_pelatihan.pelatihan_angkatan_id')
    ->where('peserta_id', $peserta->id)->get()->map(function ($data) {
      return [
        'peserta_id' => $data->peserta_id,
        'aktifitas' => $data->aktifitas,
        'aktifitas_id' => $data->aktifitas_id,
        'created_at' => $data->created_at,
        'details' => [
          'nama_pelatihan' => $data->nama_pelatihan,
          'nama_angkatan' => $data->nama_angkatan,
        ],
      ];
    });

    $pelatihan_kolaborasi = \DB::table('peserta_pelatihan_kolaborasi')->select([
      'peserta_id',
      \DB::raw("'pelatihan_kolaborasi' AS aktifitas"),
      \DB::raw("'2' AS aktifitas_id"),
      'ref_pelatihan_kolaborator.nama_pelatihan',
      'peserta_pelatihan_kolaborasi.status_validasi',
      'peserta_pelatihan_kolaborasi.created_at',
    ])
    ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
    ->where('peserta_id', $peserta->id)->get()->map(function ($data) {
      return [
        'peserta_id' => $data->peserta_id,
        'aktifitas' => $data->aktifitas,
        'aktifitas_id' => $data->aktifitas_id,
        'created_at' => $data->created_at,
        'details' => [
          'nama_pelatihan' => $data->nama_pelatihan,
          'status_validasi' => $data->status_validasi === null ? 'Belum Validasi' : ($data->status_validasi == 0 ? 'Ditolak' : 'Tervalidasi'),
        ],
      ];
    });

    // $pendampingan = PesertaPendampingan::where('peserta_id', $peserta->id)->get();

    $perizinan = \DB::table('peserta_perizinan')->select([
      'peserta_id',
      \DB::raw("'perizinan' AS aktifitas"),
      \DB::raw("'4' AS aktifitas_id"),
      'peserta_perizinan.nama_usaha',
      // 'peserta_perizinan.alamat_usaha',
      'peserta_perizinan.nomor',
      'peserta_perizinan.tanggal_sk',
      'peserta_perizinan.masa_berlaku',
      'peserta_perizinan.keterangan',
      'peserta_perizinan.created_at',
    ])
    ->where('peserta_id', $peserta->id)->get()->map(function ($data) {
      return [
        'peserta_id' => $data->peserta_id,
        'aktifitas' => $data->aktifitas,
        'aktifitas_id' => $data->aktifitas_id,
        'created_at' => $data->created_at,
        'details' => [
          'nama_usaha' => $data->nama_usaha,
          'nomor' => $data->nomor,
          'tanggal_sk' => $data->tanggal_sk,
          'masa_berlaku' => $data->masa_berlaku,
          'keterangan' => $data->keterangan,
        ],
      ];
    });

    $pemasaran = \DB::table('peserta_pemasaran')->select([
      'peserta_id',
      \DB::raw("'pemasaran' AS aktifitas"),
      \DB::raw("'5' AS aktifitas_id"),
      'peserta_pemasaran.nama',
      'peserta_pemasaran.penyelenggara',
      'peserta_pemasaran.mulai',
      'peserta_pemasaran.selesai',
      'peserta_pemasaran.keterangan',
      'peserta_pemasaran.created_at',
    ])
    ->where('peserta_id', $peserta->id)->get()->map(function ($data) {
      return [
        'peserta_id' => $data->peserta_id,
        'aktifitas' => $data->aktifitas,
        'aktifitas_id' => $data->aktifitas_id,
        'created_at' => $data->created_at,
        'details' => [
          'nama' => $data->nama,
          'penyelenggara' => $data->penyelenggara,
          'mulai' => $data->mulai,
          'selesai' => $data->selesai,
          'keterangan' => $data->keterangan,
        ],
      ];
    });

    $laporan_keuangan = \DB::table('peserta_laporan_keuangan')->select([
      'peserta_id',
      \DB::raw("'laporan_keuangan' AS aktifitas"),
      \DB::raw("'6' AS aktifitas_id"),
      'peserta_laporan_keuangan.nilai_aset',
      'peserta_laporan_keuangan.nilai_kewajiban',
      'peserta_laporan_keuangan.nilai_modal',
      'peserta_laporan_keuangan.saldo_laba_total',
      'peserta_laporan_keuangan.keterangan',
      'peserta_laporan_keuangan.bulan',
      'peserta_laporan_keuangan.tahun',
      'peserta_laporan_keuangan.created_at',
    ])
    ->where('peserta_id', $peserta->id)->get()->map(function ($data) {
      return [
        'peserta_id' => $data->peserta_id,
        'aktifitas' => $data->aktifitas,
        'aktifitas_id' => $data->aktifitas_id,
        'created_at' => $data->created_at,
        'details' => [
          'nilai_aset' => $data->nilai_aset,
          'nilai_kewajiban' => $data->nilai_kewajiban,
          'nilai_modal' => $data->nilai_modal,
          'saldo_laba_total' => $data->saldo_laba_total,
          'keterangan' => $data->keterangan,
          'bulan' => $data->bulan,
          'tahun' => $data->tahun,
        ],
      ];
    });

    $pemodalan = \DB::table('peserta_pemodalan')->select([
      'peserta_id',
      \DB::raw("'pemodalan' AS aktifitas"),
      \DB::raw("'7' AS aktifitas_id"),
      'peserta_pemodalan.asal_modal',
      'peserta_pemodalan.nilai_modal',
      'peserta_pemodalan.keterangan',
      'peserta_pemodalan.bulan',
      'peserta_pemodalan.tahun',
      'peserta_pemodalan.created_at',
    ])
    ->where('peserta_id', $peserta->id)->get()->map(function ($data) {
      return [
        'peserta_id' => $data->peserta_id,
        'aktifitas' => $data->aktifitas,
        'aktifitas_id' => $data->aktifitas_id,
        'created_at' => $data->created_at,
        'details' => [
          'asal_modal' => $data->asal_modal,
          'nilai_modal' => $data->nilai_modal,
          'keterangan' => $data->keterangan,
          'bulan' => $data->bulan,
          'tahun' => $data->tahun,
        ],
      ];
    });

    $peserta_indikator = \DB::table('peserta_indikators')->select([
      'peserta_id',
      \DB::raw("'peserta_indikator' AS aktifitas"),
      \DB::raw("'8' AS aktifitas_id"),
      'peserta_indikators.jenis_indikator',
      'peserta_indikators.jenis_input',
      'peserta_indikators.is_validated',
      'peserta_indikators.nilai',
      'peserta_indikators.details as keterangan',
      'peserta_indikators.created_at',
    ])
    ->where('peserta_id', $peserta->id)->get()->map(function ($data) {
      return [
        'peserta_id' => $data->peserta_id,
        'aktifitas' => $data->aktifitas,
        'aktifitas_id' => $data->aktifitas_id,
        'created_at' => $data->created_at,
        'details' => [
          'jenis_indikator' => $data->jenis_indikator,
          'jenis_input' => $data->jenis_input,
          'status_validasi' => $data->is_validated === null ? 'Belum Validasi' : ($data->is_validated == 0 ? 'Ditolak' : 'Tervalidasi'),
          'nilai' => $data->nilai,
          'keterangan' => $data->keterangan,
        ],
      ];
    });

    $collect = [
      $pelatihan_kolaborasi,
      // $pendampingan,
      $perizinan,
      $pemasaran,
      $laporan_keuangan,
      $pemodalan,
      $peserta_indikator,
    ];

    $query = collect($collect)->reduce(function($data, $item) {
      if (empty($item) || $item->isEmpty())
        return $data;
      return $data->merge($item);
    }, $pelatihan)->sortByDesc($request->get('column'));

    $paging = $request->get('paging', "true") || $request->has('page');
    if ($paging == "true") {
      $result = $query->paginate($request->get('perPage'))->toArray();
      $result['data'] = array_values($result['data']);
      return $result;
    }

    return $query;
  }

  public function exportBankDki($request, $skpd_id)
  {
      $perizinan = \DB::table('peserta_perizinan')
        ->select([
          'peserta_perizinan.peserta_id',
          'peserta_perizinan.nomor as nomor_perizinan',
          'peserta_perizinan.tanggal_sk as tanggal_sk',
        ])
        ->where('peserta_perizinan.created_at', \DB::raw("(select max(pp.created_at) from peserta_perizinan pp where pp.peserta_id = peserta_perizinan.peserta_id)"))
        ->where('peserta_perizinan.tanggal_sk', \DB::raw("(select max(pp.tanggal_sk) from peserta_perizinan pp where pp.peserta_id = peserta_perizinan.peserta_id)"));

      $ppu = \DB::table('peserta_profil_usaha')
        ->select([
          'peserta_profil_usaha.peserta_id',
          'peserta_profil_usaha.nama_usaha',
          \DB::raw("(CASE WHEN peserta_profil_usaha.alamat_rumah = 1 THEN profil_peserta.alamat ELSE peserta_profil_usaha.alamat_usaha END) as alamat_usaha"),
          'ref_jenis_usaha.nama as jenis_usaha',
          \DB::raw("sum((CASE WHEN peserta_indikators.jenis_indikator = 'omset' THEN peserta_indikators.nilai ELSE NULL END)) as omset"),
        ])
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_profil_usaha.peserta_id')
      ->join('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_profil_usaha.jenis_usaha')
      ->join('peserta_indikators', function ($indikator) {
        $indikator->on('peserta_indikators.peserta_id', '=', 'profil_peserta.id')
        ->where('peserta_indikators.is_validated', 1);
      })
      ->where('peserta_profil_usaha.created_at', \DB::raw("(select max(ppu.created_at) from peserta_profil_usaha ppu where ppu.peserta_id = peserta_profil_usaha.peserta_id)"))
      ->groupBy([
          'peserta_profil_usaha.peserta_id',
          'peserta_profil_usaha.nama_usaha',
          'ref_jenis_usaha.nama',
          \DB::raw("CASE WHEN peserta_profil_usaha.alamat_rumah = 1 THEN profil_peserta.alamat ELSE peserta_profil_usaha.alamat_usaha END")
      ]);

      $tahapan = \DB::table('ref_tahapan')
        ->select([
          'id',
          'nama'
        ]);

      $query = \DB::table('profil_peserta')
        ->select([
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.alamat',
          'profil_peserta.no_rt',
          'profil_peserta.no_rw',
          'profil_peserta.kelurahan',
          'profil_peserta.kecamatan',
          'profil_peserta.kabupaten',
          'profil_peserta.ponsel',
          'profil_peserta.email',
          'profil_peserta.pendidikan',
          'profil_peserta.active AS profil_aktif',
          'ref_skpd.nama AS skpd',
          'profil_kasatpel.nama AS nama_kasatpel',
          'profil_kasatpel.nrk',
          'profil_pendamping.nama AS nama_pendamping',
          'profil_pendamping.idphl',
          'ref_kelompok_sasaran.nama AS kelompok_sasaran',
          'peserta_kelompok_sasaran.created_at AS tgl_daftar',
          'peserta_kelompok_sasaran.periode',
          'profil_peserta.is_have_usaha',
          'izin.nomor_perizinan',
          'izin.tanggal_sk',
          'peserta_profil_usaha.nama_usaha',
          'peserta_profil_usaha.alamat_usaha',
          'peserta_profil_usaha.jenis_usaha',
          'peserta_profil_usaha.omset',
          \DB::raw("LISTAGG(ref_tahapan.NAMA, ', ') WITHIN GROUP(ORDER BY ref_tahapan.ID) AS tahapan")
        ]);

      //perlu digrouping terkait peserta yang memiliki lebih dari 1 pks maka datanya akan redudant
      $query = $query
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
        ->leftJoinSub($perizinan, 'izin', function ($join) {
          $join->on('izin.peserta_id', '=', 'profil_peserta.id');
        })
        ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
        ->leftJoinSub($tahapan, 'ref_tahapan', function ($join) {
          $join->on(\DB::raw('INSTR ( peserta_tahapan.tahapan_id, ref_tahapan.ID )'), '>', \DB::raw('0'));
        })
        ->leftJoinSub($ppu, 'peserta_profil_usaha', function ($join) {
          $join->on('peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id');
        });

      if ($skpd_id && !auth()->user()->isAdminWilayah()) {
        $skpd_ids = $this->mappingSkpd($skpd_id);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
          if ($skpd_id == '757') {
            $query = $query->orWhere('ref_skpd.kode', 'like', '40160%');
          }
        }
      }

      if (auth()->user()->isAdminWilayah()) {
        $wil = optional(auth()->user()->profil)->skpd->wilayah;
        $wilayah = collect([
          ['kode' => '1', 'nama' => 'Pusat'],
          ['kode' => '2', 'nama' => 'Utara'],
          ['kode' => '3', 'nama' => 'Barat'],
          ['kode' => '4', 'nama' => 'Selatan'],
          ['kode' => '5', 'nama' => 'Timur'],
          ['kode' => '6', 'nama' => 'Kepulauan Seribu'],
        ]);
        $wilayah = $wilayah->where('kode', $wil)->first();
        $wilayah = (object) $wilayah;
        $query = $query->where("profil_peserta.kabupaten", 'like', '%' . $wilayah->nama . '%');
      }

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }

      if (auth()->user()->isAdminBankDki() && ($request->startDate && $request->endDate)) {
        $from = $request->startDate;
        $to = $request->endDate;
        $query = $query->where('peserta_kelompok_sasaran.created_at', '>=', $from)
          ->where('peserta_kelompok_sasaran.created_at', '<=', $to);
      }

      $query = $query->where('ref_kelompok_sasaran.active', true)
      ->whereNotIn('profil_peserta.id', function ($q) {
        $q->select('peserta_id')->from('peserta_pelatihan_antrians');
      })
      ->groupBy([
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.alamat',
        'profil_peserta.no_rt',
        'profil_peserta.no_rw',
        'profil_peserta.kelurahan',
        'profil_peserta.kecamatan',
        'profil_peserta.kabupaten',
        'profil_peserta.ponsel',
        'profil_peserta.email',
        'profil_peserta.pendidikan',
        'profil_peserta.active',
        'ref_skpd.nama',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'ref_kelompok_sasaran.nama',
        'peserta_kelompok_sasaran.created_at',
        'peserta_kelompok_sasaran.periode',
        'profil_peserta.is_have_usaha',
        'izin.nomor_perizinan',
        'izin.tanggal_sk',
        'peserta_profil_usaha.nama_usaha',
        'peserta_profil_usaha.alamat_usaha',
        'peserta_profil_usaha.jenis_usaha',
        'peserta_profil_usaha.omset',
      ])
      ->orderBy('profil_peserta.id');

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.kecamatan',
        'profil_peserta.kelurahan',
        'profil_peserta.email',
        'profil_peserta.alamat',
        'profil_peserta.ponsel',
        'ref_skpd.nama',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
      ]);

      $map = $query->get()->map(function ($row) {
        $idphl = $row->idphl ? " (" . $row->idphl . ")" : "";
        $nrk = $row->nrk ? " (" . $row->nrk . ")" : "";

        return [
          'Nama Lengkap' => "" . $row->nama . " ",
          'NIK' => "" . $row->nik . " ",
          'Alamat' => $row->alamat,
          'RT' => $row->no_rt,
          'RW' => $row->no_rw,
          'Kelurahan' => $row->kelurahan,
          'Kecamatan' => $row->kecamatan,
          'Kabupaten' => $row->kabupaten,
          'Ponsel' => $row->ponsel . " ",
          'Email' => $row->email,
          'Pendidikan' => $row->pendidikan,
          'SKPD' => "" . $row->skpd . " ",
          'Kasatpel (NRK)' => $row->nama_kasatpel . $nrk,
          'Pendamping (IDPHL)' => $row->nama_pendamping . $idphl,
          'Kelompok Sasaran' => $row->kelompok_sasaran,
          'Tanggal Daftar' => Carbon::parse($row->tgl_daftar)->format('d-m-Y'),
          'Periode' => $row->periode,
          'Profil Usaha' => $row->is_have_usaha == '0' ? 'BELUM PUNYA USAHA' : ($row->is_have_usaha == '1' ? 'PUNYA USAHA' : 'BELUM INPUT'),
          'Nomor Perizinan' => "" . preg_replace("/\r|\n/", "", $row->nomor_perizinan) . " ",
          'Alamat Usaha Perizinan' => "" . preg_replace("/\r|\n/", "", $row->alamat_usaha) . " ",
          'Tanggal SK' => Carbon::parse($row->tanggal_sk)->format('d-m-Y'),
          'Nama Usaha' => $row->nama_usaha,
          'Alamat Usaha' => $row->alamat_usaha,
          'Jenis Usaha' => $row->jenis_usaha,
          'Omset' => $row->omset,
          'Tahapan' => $row->tahapan,
          'Aktif' => $row->profil_aktif ? 'Ya' : 'Tidak'
        ];
      });

      return $requestSearchQuery->fastExport($map, 'peserta');
  }

  public function pesertaDokumen($peserta_id){
    $peserta = ProfilPeserta::findBySlug($peserta_id);
    if (!$peserta) {
      throw new GeneralException('Peserta tersebut tidak ditemukan!');
    }
    $pesertaDokumen = PesertaDokumen::where('peserta_id', $peserta->id)->get();
    return $pesertaDokumen;
    // return response()->json([
    //   'ok'
    // ]);
  }

  public function updateDomisili($peserta, Request $request)
  {
    $peserta = ProfilPeserta::findBySlug($peserta);
    if (!$peserta) abort(403, 'Data yang dimaksud tidak ada!');
    //return $request;
    $peserta->fill($request->only(
      'domisili_ktp',
      'domisili_alamat',
      'domisili_rt',
      'domisili_rw',
      'domisili_kelurahan',
      'domisili_kecamatan',
      'domisili_kabupaten',
      'domisili_provinsi',
      'domisili_kodepos'
    ));

    $this->peserta->save($peserta, $request->input());

    return $this->redirectResponse($request, 'Alamat Domisili Peserta berhasil diupdate!');
  }


}
