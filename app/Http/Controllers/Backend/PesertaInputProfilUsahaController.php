<?php

namespace App\Http\Controllers\Backend;

use Carbon\Carbon;
use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Models\PesertaPraPkt;
use App\Models\ProfilPeserta;
use App\Models\PesertaProfilUsaha;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PesertaProfilUsahaIndexResource;
use App\Repositories\Contracts\ProfilPesertaRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class PesertaInputProfilUsahaController extends BackendController
{
  protected $peserta;

  public function __construct(ProfilPesertaRepository $peserta)
  {
    $this->peserta = $peserta;
  }


  public function search(Request $request)
  {
    if ($request->has('column')) {
      $column = $request->get('column');
      $search = isset($this->cc[$column]) ? $this->cc[$column] : $column;
      $search = ($search == 'tahapan_terakhir') ? 'tahapan.urutan' : $search;
      $search = ($search == 'skpd') ? 'ref_skpd.nama' : $search;
      $request->merge(['column' => $search]);
    }

    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    // EXPORT EXCEL
    if ($request->get('exportData')) {
      $get_general = \DB::table('ref_general')
        ->select([
          'id',
          'nama'
        ])
        ->where('jenis_referensi', 2)
        ->where('active', 1)
        ->groupBy('id', 'nama');

      $get_nomor_perizinan = \DB::table('peserta_perizinan')
        ->select([
          'peserta_perizinan.peserta_id',
          'peserta_perizinan.alamat_usaha as alamat_usaha_perizinan',
          'peserta_perizinan.nomor as nomor_usaha_perizinan',
          \DB::raw('max(peserta_perizinan.created_at) as created_at')
        ])
        ->groupBy('peserta_perizinan.peserta_id', 'peserta_perizinan.alamat_usaha', 'peserta_perizinan.nomor');

      $aset = config('rawquery.peserta_indikator.aset');
      $tenaga_kerja = config('rawquery.peserta_indikator.tenaga_kerja');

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
        \DB::raw("LISTAGG(REF_GEN.NAMA, ', ') WITHIN GROUP(ORDER BY REF_GEN.ID) AS BANTUAN_NAMA")
      ])
      ->leftJoin('ref_provinsi', 'ref_provinsi.id', '=', 'peserta_profil_usaha.provinsi_id')
      ->leftJoin('ref_kabupaten', 'ref_kabupaten.id', '=', 'peserta_profil_usaha.kabupaten_id')
      ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'peserta_profil_usaha.kecamatan_id')
      ->leftJoin('ref_kelurahan', 'ref_kelurahan.id', '=', 'peserta_profil_usaha.kelurahan_id')
      ->join('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_profil_usaha.jenis_usaha')
      ->leftJoinSub($get_general, 'ref_gen', function ($join) {
        $join->on(\DB::raw('INSTR ( PESERTA_PROFIL_USAHA.BANTUAN_ID, REF_GEN.ID )'), '>', \DB::raw('0'));
      })
      ->groupBy([
        'peserta_profil_usaha.id',
        'peserta_profil_usaha.peserta_id',
        'peserta_profil_usaha.nama_usaha',
        'ref_jenis_usaha.nama',
        'peserta_profil_usaha.email',
        'peserta_profil_usaha.ponsel',
        'peserta_profil_usaha.alamat_rumah',
        'peserta_profil_usaha.alamat_usaha',
        'peserta_profil_usaha.no_rt',
        'peserta_profil_usaha.no_rw',
        'ref_kelurahan.nama',
        'ref_kecamatan.nama',
        'ref_kabupaten.nama',
        'ref_provinsi.nama',
        'peserta_profil_usaha.mulai_beroperasi',
        'peserta_profil_usaha.created_at',
        'peserta_profil_usaha.bantuan_id',
      ]);

      $query = $this->peserta->query()
        ->select([
          'profil_peserta.id',
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.is_have_usaha',
          'ref_skpd.nama AS skpd',
          'profil_pendamping.nama AS nama_pendamping',
          'profil_pendamping.idphl',
          'profil_kasatpel.nama AS nama_kasatpel',
          'profil_kasatpel.nrk',
          'nomor_izin_usaha.alamat_usaha_perizinan',
          'nomor_izin_usaha.nomor_usaha_perizinan',
          \DB::raw("sum((CASE WHEN peserta_indikators.jenis_indikator = 'omset' THEN peserta_indikators.nilai ELSE NULL END)) as omset"),
          \DB::raw('MAX(' . clean_and_trim($aset) . ') as aset'),
          \DB::raw('MAX(' . clean_and_trim($tenaga_kerja) . ') as tenaga_kerja'),
          'peserta_profil_usaha.nama_usaha AS nama_usaha',
          'peserta_profil_usaha.jenis_usaha AS jenis_usaha',
          'peserta_profil_usaha.email_usaha AS email_usaha',
          'peserta_profil_usaha.ponsel_usaha AS ponsel_usaha',
          'peserta_profil_usaha.alamat_usaha_dirumah AS alamat_usaha_dirumah',
          'peserta_profil_usaha.alamat_usaha AS alamat_usaha',
          'peserta_profil_usaha.no_rt_usaha AS no_rt_usaha',
          'peserta_profil_usaha.no_rw_usaha AS no_rw_usaha',
          'peserta_profil_usaha.kelurahan_usaha AS kelurahan_usaha',
          'peserta_profil_usaha.kecamatan_usaha AS kecamatan_usaha',
          'peserta_profil_usaha.kabupaten_usaha AS kabupaten_usaha',
          'peserta_profil_usaha.provinsi_usaha AS provinsi_usaha',
          'peserta_profil_usaha.mulai_beroperasi_usaha AS mulai_beroperasi_usaha',
          'peserta_profil_usaha.tanggal_input_profil_usaha AS tanggal_input_profil_usaha',
          'peserta_profil_usaha.bantuan_id AS bantuan_id',
          'peserta_profil_usaha.bantuan_nama AS bantuan_nama',
        ]);

      $query = $query
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
        ->leftJoinSub($peserta_profil_usaha, 'peserta_profil_usaha', function ($join) {
          $join->on('peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id');
        })
        ->leftJoinSub($get_nomor_perizinan, 'nomor_izin_usaha', function ($join) {
          $join->on('nomor_izin_usaha.peserta_id', '=', 'profil_peserta.id');
        })
        ->leftJoin('peserta_indikators', function ($skpd) {
          $skpd->on('peserta_indikators.peserta_id', '=', 'profil_peserta.id')
          ->where('peserta_indikators.is_validated', 1);
        });

      if ($skpd_id && !auth()->user()->isAdminWilayah()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        }
      }

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }

      if ($request->kec) {
        $query = $query->where('profil_peserta.kecamatan', 'like', '%' . $request->kec . '%');
      }

      if ($request->usaha == 'SUDAH') {
        $query = $query->where("profil_peserta.is_have_usaha", 1);
      } else if ($request->usaha == 'BELUM') {
        $query = $query->where("profil_peserta.is_have_usaha", 0);
      }

      if ($request->profil_usaha == 'SUDAH') {
        $query = $query->where('profil_peserta.is_have_usaha', 1);
      } else if ($request->profil_usaha == 'BELUM') {
        $query = $query->whereNull('profil_peserta.is_have_usaha');
      }

      $query = $query
        ->where('profil_peserta.active', true)
        ->where('ref_kelompok_sasaran.active', true)
        ->groupBy([
          "profil_peserta.id",
          "profil_peserta.nama",
          "profil_peserta.nik",
          "profil_peserta.is_have_usaha",
          "ref_skpd.nama",
          "profil_pendamping.nama",
          "profil_pendamping.idphl",
          "profil_kasatpel.nama",
          "profil_kasatpel.nrk",
          "nomor_izin_usaha.alamat_usaha_perizinan",
          "nomor_izin_usaha.nomor_usaha_perizinan",
          "peserta_profil_usaha.nama_usaha",
          "peserta_profil_usaha.jenis_usaha",
          "peserta_profil_usaha.email_usaha",
          "peserta_profil_usaha.ponsel_usaha",
          "peserta_profil_usaha.alamat_usaha_dirumah",
          "peserta_profil_usaha.alamat_usaha",
          "peserta_profil_usaha.no_rt_usaha",
          "peserta_profil_usaha.no_rw_usaha",
          "peserta_profil_usaha.kelurahan_usaha",
          "peserta_profil_usaha.kecamatan_usaha",
          "peserta_profil_usaha.kabupaten_usaha",
          "peserta_profil_usaha.provinsi_usaha",
          "peserta_profil_usaha.mulai_beroperasi_usaha",
          "peserta_profil_usaha.tanggal_input_profil_usaha",
          "peserta_profil_usaha.bantuan_id",
          "peserta_profil_usaha.bantuan_nama"
        ])
        ->orderBy('profil_peserta.id');

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.kecamatan',
        'profil_peserta.kelurahan',
        'profil_peserta.email',
        'profil_peserta.alamat',
        'profil_peserta.no_rt',
        'profil_peserta.no_rw',
        'profil_peserta.kabupaten',
        'profil_peserta.provinsi',
        'profil_peserta.ponsel',
        'ref_skpd.nama',
        'profil_pendamping.nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama',
        'profil_kasatpel.nrk',
        'nomor_izin_usaha.alamat_usaha_perizinan',
        'nomor_izin_usaha.nomor_usaha_perizinan',
        'peserta_profil_usaha.nama_usaha',
        'peserta_profil_usaha.jenis_usaha',
        'peserta_profil_usaha.email_usaha',
        'peserta_profil_usaha.ponsel_usaha',
        'peserta_profil_usaha.alamat_usaha_dirumah',
        'peserta_profil_usaha.alamat_usaha',
        'peserta_profil_usaha.no_rt_usaha',
        'peserta_profil_usaha.no_rw_usaha',
        'peserta_profil_usaha.kelurahan_usaha',
        'peserta_profil_usaha.kecamatan_usaha',
        'peserta_profil_usaha.kabupaten_usaha',
        'peserta_profil_usaha.provinsi_usaha',
        'peserta_profil_usaha.tanggal_input_profil_usaha',
        'peserta_profil_usaha.bantuan_nama',
      ]);

      $map = $query->get()->map(function ($row, $no) {
        return [
          'Nama Lengkap' => "" . $row->nama . " ",
          'NIK' => "" . $row->nik . " ",
          'Profil Usaha' => $row->is_have_usaha == '0' ? 'BELUM PUNYA USAHA' : ($row->is_have_usaha == '1' ? 'PUNYA USAHA' : 'BELUM INPUT'),
          'Alamat Usaha Perizinan' => preg_replace("/\r|\n/", "", $row->alamat_usaha_perizinan),
          'Nomor Perizinan' => "" . preg_replace("/\r|\n/", "", $row->nomor_usaha_perizinan) . " ",
          'Omset' => $row->omset,
          'Aset' => $row->aset,
          'Tenaga Kerja' => $row->tenaga_kerja,
          'Nama Usaha' => preg_replace("/\r|\n/", "", $row->nama_usaha),
          'Jenis Usaha' => $row->jenis_usaha,
          'Email Usaha' => $row->email_usaha,
          'Ponsel Usaha' => $row->ponsel_usaha,
          'Alamat Usaha Dirumah?' => $row->alamat_usaha_dirumah == '1' ? 'Ya' : ($row->alamat_usaha_dirumah == '0' ? 'Tidak' : ''),
          'Alamat Usaha' => $row->alamat_usaha_dirumah == 1 ? preg_replace("/\r|\n/", "", $row->alamat) : preg_replace("/\r|\n/", "", $row->alamat_usaha),
          'No RT Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->no_rt : $row->no_rt_usaha,
          'No RW Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->no_rw : $row->no_rw_usaha,
          'Kelurahan Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->kelurahan : $row->kelurahan_usaha,
          'Kecamatan Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->kecamatan : $row->kecamatan_usaha,
          'Kabupaten Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->kabupaten : $row->kabupaten_usaha,
          'Provinsi Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->provinsi : $row->provinsi_usaha,
          'Mulai Beroperasi Usaha' => $row->mulai_beroperasi_usaha ? Carbon::parse($row->mulai_beroperasi_usaha)->format('d-m-Y') : '',
          'Tanggal Input Profil Usaha' => $row->tanggal_input_profil_usaha ? Carbon::parse($row->tanggal_input_profil_usaha)->format('d-m-Y') : '',
          'Bantuan ID' => $row->bantuan_id,
          'Bantuan Nama' => $row->bantuan_nama
        ];
      });
      return $requestSearchQuery->fastExport($map, 'peserta-profil-usaha');
    }

    $query = ProfilPeserta::select([
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.is_have_usaha',
      'profil_peserta.created_at',
      'profil_peserta.skpd_id',
      'profil_peserta.active',
    ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if ($skpd_id && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $request->merge(['req_skpd_ids' => $skpd_ids]);
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $request->merge(['req_pendamping_id' => $pendamping_id]);
      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    // filter kecamatan if user sudin
    if ($request->kec) {
      $query = $query->where('profil_peserta.kecamatan', '=', $request->kec);
    }

    // filter sudin
    if ($request->sudin) {
      $query = $query->where('ref_skpd.kode', $request->sudin);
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

    $query = $query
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
      'profil_peserta.is_have_usaha',
      'profil_peserta.created_at',
      'profil_peserta.skpd_id',
      'profil_peserta.active',
    ])
    ->orderByRaw(config('database.default') == 'mysql' ? 'profil_peserta.is_have_usaha DESC' : 'profil_peserta.is_have_usaha DESC NULLS LAST');

    $cache_key = 'pipu-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
        'ref_skpd.nama'
      ]);
      $result = $requestSearchQuery->result();
      return PesertaProfilUsahaIndexResource::collection($result);
    });
    return $data;
  }

  public function filter_kecamatan(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    $filter_kec = \DB::table('profil_peserta')
      ->select([
        \DB::raw('profil_peserta.kecamatan as kecamatan'),
        \DB::raw('profil_peserta.kecamatan as text')
      ])
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', function ($skpd) {
        $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
          ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
      });

    if ($skpd_id) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $filter_kec = $filter_kec->whereIn('ref_skpd.id', $skpd_ids);
    }
    $filter_kec = $filter_kec->groupBy(\DB::raw('profil_peserta.kecamatan'))->get();
    return $filter_kec;
  }

  public function filter_sudin(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    $filter_sudin = Skpd::select([
      \DB::raw('ref_skpd.nama as text'),
      \DB::raw('ref_skpd.kode as sudin')
    ]);

    if ($skpd_id) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $filter_sudin = $filter_sudin->whereIn('ref_skpd.id', $skpd_ids)
        ->where('ref_skpd.is_skpd', 0);
      $request->merge(['req_skpd_ids' => $skpd_ids]);
    }
    $cache_key = Skpd::CACHE_TAG . '-filtersudin-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Skpd::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $filter_sudin) {
      $filter_sudin = $filter_sudin->groupBy([\DB::raw('ref_skpd.nama'), \DB::raw('ref_skpd.kode')])->get();

      return $filter_sudin;
    });
    return $data;
  }

  public function getAllPeserta(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    $pks = $this->getPKS();
    // $tahapan_terakhir = config('rawquery.dashboard.tahapan_terakhir');
    $semua_usaha = config('rawquery.profil_usaha.count_semua_usaha');
   
    $query = \DB::table('profil_peserta')
      
      ->select([
        \DB::raw('COUNT(profil_peserta.id) as semua_peserta'),
        \DB::raw('COUNT(CASE WHEN profil_peserta.is_have_usaha = 1 THEN 1 END) as sudah_input'),
        \DB::raw('COUNT(CASE WHEN profil_peserta.is_have_usaha = 0 THEN 1 END) as tidak_punya'),
        \DB::raw('COUNT(CASE WHEN profil_peserta.is_have_usaha IS NULL THEN 1 END) as belum_input'),
        \DB::raw('SUM(' . clean_and_trim($semua_usaha) . ') as semua_usaha')
      ])
      ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
      // ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      // ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      // ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      // ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');
     

    if ($skpd_id && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $request->merge(['req_skpd_ids' => $skpd_ids]);
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
  
    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $request->merge(['req_pendamping_id' => $pendamping_id]);
      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    $query = $query->where('profil_peserta.active', true)
    ->where('ref_kelompok_sasaran.active', true)
    
   // dd(getQueries($query));
    // ->whereRaw(clean_and_trim($tahapan_terakhir) . ' = 1')
   
   ->first();
  
 
  // dd($query);
    // $cache_key = 'pipu-all' . md5(json_encode($request->all()));
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $data = cache()->tags([PesertaPraPkt::CACHE_TAG, ProfilPeserta::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $map = [
        'semua_peserta' => $query->semua_peserta,
        'semua_usaha' => $query->semua_usaha,
        'sudah_input' => $query->sudah_input,
        'belum_input' => $query->belum_input,
        'tidak_punya' => $query->tidak_punya,
      ];
    //  return getQueries($map);

     // die();
   //  dd($map);
      return $map;
    // });
   
    // return $data;
  }

  // total peserta pra
  public function getAllPesertaPra(Request $request)
  {
     $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    if (!auth()->user()->is_super_admin && !auth()->user()->is_pimpinan) {
      $cek_skpd = Skpd::where('kode', $kode_skpd)->latest('id')->first();
      $skpd_old = optional($cek_skpd)->kode_lama;
      $skpd_old = array_map('trim', explode(",", $skpd_old));
      $wilayah = Skpd::whereIn('kode', $skpd_old)->get();
    }

    $semua_usaha = config('rawquery.profil_usaha.count_semua_usaha_2018');

    $out_pra = \DB::table('peserta_pra_pkt');
    $out_pra = $out_pra
      ->select([
        \DB::raw('COUNT(peserta_pra_pkt.id) as semua_peserta'),
        \DB::raw('COUNT(CASE WHEN peserta_pra_pkt.is_have_usaha = 1 THEN 1 END) as sudah_input'),
        \DB::raw('COUNT(CASE WHEN peserta_pra_pkt.is_have_usaha = 0 THEN 1 END) as tidak_punya'),
        \DB::raw('COUNT(CASE WHEN peserta_pra_pkt.is_have_usaha IS NULL THEN 1 END) as belum_input'),
        \DB::raw('SUM(' . clean_and_trim($semua_usaha) . ') as semua_usaha')
      ])
      ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd');

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $out_pra = $out_pra->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $out_pra = $out_pra->where('ref_kelompok_sasaran.active', true)
      ->where('peserta_pra_pkt.terdaftar_pkt', 0)
      ->where('ref_tahapan.active', true)
      ->where('ref_skpd.tahun_aktif', 2019)
     ->first();

    $kodes_skpd = !empty($kode_skpd) ? $kode_skpd : '';
    $cache_key = 'pipupra-all' . $kodes_skpd . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaPraPkt::CACHE_TAG, ProfilPeserta::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $out_pra) {
      $map = [
        'semua_peserta' => $out_pra->semua_peserta,
        'semua_usaha' => $out_pra->semua_usaha,
        'sudah_input' => $out_pra->sudah_input,
        'belum_input' => $out_pra->belum_input,
        'tidak_punya' => $out_pra->tidak_punya,
      ];

      return $map;
    });
    return $data;
  }
}
