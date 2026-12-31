<?php

namespace App\Http\Controllers\Backend;

use Gate;
use Carbon\Carbon;
use App\Models\Skpd;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\PesertaPraPkt;
use App\Models\ProfilPeserta;
use App\Models\ProfilMulaiUsaha;
use App\Models\PesertaIndikatorPra;
use App\Exceptions\GeneralException;
use App\Models\ProfilMeningkatkanUsaha;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Resources\PesertaPrapktIndexResource;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PesertaPraPktRepository;
use App\Http\Resources\PesertaProfilUsahaPraIndexResource;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class PesertaPraPktController extends BackendController
{
  /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new kasatpel as well as their
    | validation and creation.
   */

  protected $peserta;

  public function __construct(PesertaPraPktRepository $peserta)
  {
    // $this->middleware('auth');

    $this->peserta = $peserta;
  }

  public function show(PesertaPraPkt $peserta)
  {
    return $peserta;

    // $data = PesertaPraPkt::findBySlug('bnP5OZm2QP4l3qB0');
    // dd($data);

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
    if ($request->has('column')) {
      if ($request->column == 'nama_skpd') $request->merge(['column' => 'ref_skpd.nama']);
      if ($request->column == 'nama_kelompok_sasaran') $request->merge(['column' => 'ref_kelompok_sasaran.nama']);
      if ($request->column == 'nama_tahapan') $request->merge(['column' => 'ref_tahapan.nama']);
      if ($request->column == 'created_at') $request->merge(['column' => 'peserta_pra_pkt.created_at']);
    }

    $skpd = optional(auth()->user()->profil)->skpd;

    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    if ($request->get('exportData')) {
      $aset = config('rawquery.peserta_indikator_2018.aset');
      $tenaga_kerja = config('rawquery.peserta_indikator_2018.tenaga_kerja');

      $peserta_profil_usaha = \DB::table('peserta_pra_pkt_profil_usaha')
        ->select([
          'peserta_pra_pkt_profil_usaha.id',
          'peserta_pra_pkt_profil_usaha.peserta_id AS peserta_id',
          'peserta_pra_pkt_profil_usaha.nama_usaha AS nama_usaha',
          'ref_jenis_usaha.nama as jenis_usaha',
          'peserta_pra_pkt_profil_usaha.email AS email_usaha',
          'peserta_pra_pkt_profil_usaha.ponsel AS ponsel_usaha',
          'peserta_pra_pkt_profil_usaha.alamat_rumah AS alamat_usaha_dirumah',
          'peserta_pra_pkt_profil_usaha.alamat_usaha AS alamat_usaha',
          'peserta_pra_pkt_profil_usaha.no_rt AS no_rt_usaha',
          'peserta_pra_pkt_profil_usaha.no_rw AS no_rw_usaha',
          'ref_kelurahan.nama AS kelurahan_usaha',
          'ref_kecamatan.nama as kecamatan_usaha',
          'ref_kabupaten.nama AS kabupaten_usaha',
          'ref_provinsi.nama AS provinsi_usaha',
          'peserta_pra_pkt_profil_usaha.mulai_beroperasi as mulai_beroperasi_usaha',
          'peserta_pra_pkt_profil_usaha.created_at AS tanggal_input_profil_usaha',
        ])
        ->leftJoin('ref_provinsi', 'ref_provinsi.id', '=', 'peserta_pra_pkt_profil_usaha.provinsi_id')
        ->leftJoin('ref_kabupaten', 'ref_kabupaten.id', '=', 'peserta_pra_pkt_profil_usaha.kabupaten_id')
        ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'peserta_pra_pkt_profil_usaha.kecamatan_id')
        ->leftJoin('ref_kelurahan', 'ref_kelurahan.id', '=', 'peserta_pra_pkt_profil_usaha.kelurahan_id')
        ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_pra_pkt_profil_usaha.jenis_usaha')
        ->whereRaw('peserta_pra_pkt_profil_usaha.created_at = (select max(created_at) from peserta_pra_pkt_profil_usaha ppupra where ppupra.peserta_id = peserta_pra_pkt_profil_usaha.peserta_id)')
        ->groupBy([
          'peserta_pra_pkt_profil_usaha.id',
          'peserta_pra_pkt_profil_usaha.peserta_id',
          'peserta_pra_pkt_profil_usaha.nama_usaha',
          'ref_jenis_usaha.nama',
          'peserta_pra_pkt_profil_usaha.email',
          'peserta_pra_pkt_profil_usaha.ponsel',
          'peserta_pra_pkt_profil_usaha.alamat_rumah',
          'peserta_pra_pkt_profil_usaha.alamat_usaha',
          'peserta_pra_pkt_profil_usaha.no_rt',
          'peserta_pra_pkt_profil_usaha.no_rw',
          'ref_kelurahan.nama',
          'ref_kecamatan.nama',
          'ref_kabupaten.nama',
          'ref_provinsi.nama',
          'peserta_pra_pkt_profil_usaha.mulai_beroperasi',
          'peserta_pra_pkt_profil_usaha.created_at'
        ]);

        $query = $this->peserta->query()
        ->select([
          'peserta_pra_pkt.id',
          'peserta_pra_pkt.nama',
          'peserta_pra_pkt.nik',
          'peserta_pra_pkt.nama_kec',
          'peserta_pra_pkt.nama_kel',
          'peserta_pra_pkt.alamat_ktp',
          'peserta_pra_pkt.ponsel',
          'peserta_pra_pkt.is_have_usaha',
          'peserta_pra_pkt.is_active',
          \DB::raw('TO_CHAR(peserta_pra_pkt.keterangan) as keterangan'),
          'peserta_pra_pkt.created_at AS tgl_daftar',
          'ref_skpd.nama AS skpd',
          \DB::raw("sum((CASE WHEN peserta_indikator_pra.jenis_indikator = 'omset' THEN peserta_indikator_pra.nilai ELSE NULL END)) as nilai_omset"),
          \DB::raw('MAX(' . clean_and_trim($aset) . ') as nilai_aset'),
          \DB::raw('MAX(' . clean_and_trim($tenaga_kerja) . ') as nilai_tenaga_kerja'),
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
        ])
        ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
        ->join('ref_skpd', function ($join) {
          $join->on('ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
          ->on('ref_skpd.tahun_aktif', 2019);
        })
        ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_pra_pkt.jenis_usaha_id')
        ->leftJoin('peserta_indikator_pra', function ($skpd) {
          $skpd->on('peserta_indikator_pra.peserta_id', '=', 'peserta_pra_pkt.id')
          ->where('peserta_indikator_pra.is_validated', 1);
        })
        ->leftJoinSub($peserta_profil_usaha, 'peserta_profil_usahas', function ($join) {
          $join->on('peserta_profil_usahas.peserta_id', '=', 'peserta_pra_pkt.id');
        });

      if (!empty($kode_skpd)) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        }
      }

      $query = $query->where('peserta_pra_pkt.terdaftar_pkt', 0)
      ->where('ref_kelompok_sasaran.active', true)
      ->groupBy([
        'peserta_pra_pkt.id',
        'peserta_pra_pkt.nama',
        'peserta_pra_pkt.nik',
        'peserta_pra_pkt.nama_kec',
        'peserta_pra_pkt.nama_kel',
        'peserta_pra_pkt.alamat_ktp',
        'peserta_pra_pkt.ponsel',
        'peserta_pra_pkt.is_have_usaha',
        'peserta_pra_pkt.created_at',
        'peserta_pra_pkt.is_active',
        \DB::raw('TO_CHAR(peserta_pra_pkt.keterangan)'),
        'ref_skpd.nama',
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
        'peserta_profil_usahas.tanggal_input_profil_usaha'
      ])
      ->orderBy('peserta_pra_pkt.created_at','asc');

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'peserta_pra_pkt.nama',
        'peserta_pra_pkt.nik',
        'peserta_pra_pkt.nama_kec',
        'peserta_pra_pkt.nama_kel',
        'peserta_pra_pkt.alamat_ktp',
        'peserta_pra_pkt.ponsel',
        'peserta_pra_pkt.is_have_usaha',
        'peserta_pra_pkt.created_at',
        'peserta_pra_pkt.is_active',
        'peserta_pra_pkt.keterangan',
        'ref_skpd.nama',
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
      ]);

      $mapping = $query->get()->map(function ($row) {
        if ($row->alamat_usaha_dirumah === '1') {
          $alamatRumah = 'YA';
        } else if ($row->alamat_usaha_dirumah === '0') {
          $alamatRumah = 'TIDAK';
        } else if ($row->alamat_usaha_dirumah === null) {
          $alamatRumah = '';
        }

        if ($row->is_have_usaha === '0') {
          $statProfilUsaha = 'BELUM PUNYA USAHA';
        } else if ($row->is_have_usaha === '1') {
          $statProfilUsaha = 'PUNYA USAHA';
        } else if ($row->is_have_usaha === null) {
          $statProfilUsaha = 'BELUM INPUT';
        }

        return [
          'Nama Lengkap' => "" . $row->nama . " ",
          'NIK' => "" . $row->nik . " ",
          'Kecamatan' => $row->nama_kec,
          'Kelurahan' => $row->nama_kel,
          'Alamat' => $row->alamat_ktp,
          'Ponsel' => $row->ponsel . " ",
          'SKPD' => "" . $row->skpd . " ",
          'Tanggal Daftar' => Carbon::parse($row->tgl_daftar)->format('d-m-Y'),
          'Profil Usaha' => $statProfilUsaha,
          'Omset' => $row->nilai_omset,
          'Aset' => $row->nilai_aset,
          'Tenaga Kerja' => $row->nilai_tenaga_kerja,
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
          'Aktif' => $row->is_active == 1 ? 'Aktif' : 'Tidak',
          'Keterangan' => $row->keterangan,
          'Mulai Beroperasi Usaha' => $row->mulai_beroperasi_usaha ? Carbon::parse($row->mulai_beroperasi_usaha)->format('d-m-Y') : '',
          'Tanggal Input Profil Usaha' => $row->tanggal_input_profil_usaha ? Carbon::parse($row->tanggal_input_profil_usaha)->format('d-m-Y') : '',
        ];
      });

      return $requestSearchQuery->fastExport($mapping, 'peserta_prapkt');
    }

    $query = $this->peserta->select([
      'peserta_pra_pkt.*',
    ])
    ->join('ref_skpd', function ($join) {
      $join->on('ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
      ->on('ref_skpd.tahun_aktif', 2019);
    })
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
    ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan');

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $request->merge(['req_skpd_ids' => $skpd_ids]);
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $query = $query->where('peserta_pra_pkt.terdaftar_pkt', 0)
    ->where('ref_kelompok_sasaran.active', true);

    $cache_key = PesertaPraPkt::CACHE_TAG . '-search-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaPraPkt::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'peserta_pra_pkt.nama',
        'peserta_pra_pkt.nik',
        'peserta_pra_pkt.email',
        'peserta_pra_pkt.ponsel',
        'peserta_pra_pkt.nama_kab',
        'peserta_pra_pkt.nama_kec',
        'peserta_pra_pkt.nama_kel',
        'ref_skpd.nama',
        'ref_kelompok_sasaran.nama',
        'ref_tahapan.nama',
      ]);
      $result = $requestSearchQuery->result();
      return PesertaPrapktIndexResource::collection($result);
    });
    return $data;
  }

  public function searchPraIndikator(Request $request)
  {
    if ($request->has('column')) {
      if ($request->column == 'nama_skpd') $request->merge(['column' => 'ref_skpd.nama']);
      if ($request->column == 'nama_kelompok_sasaran') $request->merge(['column' => 'ref_kelompok_sasaran.nama']);
      if ($request->column == 'nama_tahapan') $request->merge(['column' => 'ref_tahapan.nama']);
    }

    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = $skpd->kode;

    // if ($request->get('exportData')) {
    // }

    $query = $this->peserta->query()
      ->select([
        'peserta_pra_pkt.*',
      ])
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
      ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
      ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
      // ->join('ref_skpd', function ($skpd) {
      //   $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      //   ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
      // })

      ->with('indikatorKeberhasilan');

    if (auth()->user()->isPendamping()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd, true, true);
      $query = $query->whereIn('ref_skpd.id', $skpd_ids);
    }

    $query = $query->where('ref_kelompok_sasaran.id', '!=', 1)
      ->where('peserta_pra_pkt.urutan_tahapan', '>=', 4);
      // ->groupBy('peserta_pra_pkt.id');

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'peserta_pra_pkt.nama',
      'peserta_pra_pkt.nik',
      'peserta_pra_pkt.email',
      'peserta_pra_pkt.ponsel',
      'peserta_pra_pkt.nama_kab',
      'peserta_pra_pkt.nama_kec',
      'peserta_pra_pkt.nama_kel',
      'ref_skpd.nama',
      'ref_kelompok_sasaran.nama',
      'ref_tahapan.nama',
    ]);
    return $requestSearchQuery->result([
      'peserta_pra_pkt.*',
    ]);
  }

  public function searchProfilUsahaPra(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    if (!auth()->user()->is_super_admin && !auth()->user()->is_admin_umkm && !auth()->user()->is_pimpinan) {
      $cek_skpd = Skpd::where('kode', $kode_skpd)->latest('id')->first();
      $skpd_old = optional($cek_skpd)->kode_lama;
      $skpd_old = array_map('trim', explode(",", $skpd_old));
      $wilayah = Skpd::whereIn('kode', $skpd_old)->get();
    }

    // EXPORT EXCEL
    if ($request->get('exportData')) {
      $aset = config('rawquery.peserta_indikator_2018.aset');
      $tenaga_kerja = config('rawquery.peserta_indikator_2018.tenaga_kerja');

      $get_general = \DB::table('ref_general')
        ->select([
          'id',
          'nama'
        ])
        ->where('jenis_referensi', 2)
        ->where('active', 1)
        ->groupBy('id', 'nama');

      $peserta_profil_usaha = \DB::table('peserta_pra_pkt_profil_usaha')
        ->select([
          'peserta_pra_pkt_profil_usaha.id',
          'peserta_pra_pkt_profil_usaha.peserta_id AS peserta_id',
          'peserta_pra_pkt_profil_usaha.nama_usaha AS nama_usaha',
          'ref_jenis_usaha.nama as jenis_usaha',
          'peserta_pra_pkt_profil_usaha.email AS email_usaha',
          'peserta_pra_pkt_profil_usaha.ponsel AS ponsel_usaha',
          'peserta_pra_pkt_profil_usaha.alamat_rumah AS alamat_usaha_dirumah',
          'peserta_pra_pkt_profil_usaha.alamat_usaha AS alamat_usaha',
          'peserta_pra_pkt_profil_usaha.no_rt AS no_rt_usaha',
          'peserta_pra_pkt_profil_usaha.no_rw AS no_rw_usaha',
          'ref_kelurahan.nama AS kelurahan_usaha',
          'ref_kecamatan.nama as kecamatan_usaha',
          'ref_kabupaten.nama AS kabupaten_usaha',
          'ref_provinsi.nama AS provinsi_usaha',
          'peserta_pra_pkt_profil_usaha.mulai_beroperasi as mulai_beroperasi_usaha',
          'peserta_pra_pkt_profil_usaha.created_at AS tanggal_input_profil_usaha',
          'peserta_pra_pkt_profil_usaha.bantuan_id AS bantuan_id',
          \DB::raw("LISTAGG(REF_GEN.NAMA, ', ') WITHIN GROUP(ORDER BY REF_GEN.ID) AS BANTUAN_NAMA")
        ])
        ->leftJoin('ref_provinsi', 'ref_provinsi.id', '=', 'peserta_pra_pkt_profil_usaha.provinsi_id')
        ->leftJoin('ref_kabupaten', 'ref_kabupaten.id', '=', 'peserta_pra_pkt_profil_usaha.kabupaten_id')
        ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'peserta_pra_pkt_profil_usaha.kecamatan_id')
        ->leftJoin('ref_kelurahan', 'ref_kelurahan.id', '=', 'peserta_pra_pkt_profil_usaha.kelurahan_id')
        ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_pra_pkt_profil_usaha.jenis_usaha')
        ->leftJoinSub($get_general, 'ref_gen', function ($join) {
          $join->on(\DB::raw('INSTR ( PESERTA_PRA_PKT_PROFIL_USAHA.BANTUAN_ID, REF_GEN.ID )'), '>', \DB::raw('0'));
        })
        ->groupBy([
          'peserta_pra_pkt_profil_usaha.id',
          'peserta_pra_pkt_profil_usaha.peserta_id',
          'peserta_pra_pkt_profil_usaha.nama_usaha',
          'ref_jenis_usaha.nama',
          'peserta_pra_pkt_profil_usaha.email',
          'peserta_pra_pkt_profil_usaha.ponsel',
          'peserta_pra_pkt_profil_usaha.alamat_rumah',
          'peserta_pra_pkt_profil_usaha.alamat_usaha',
          'peserta_pra_pkt_profil_usaha.no_rt',
          'peserta_pra_pkt_profil_usaha.no_rw',
          'ref_kelurahan.nama',
          'ref_kecamatan.nama',
          'ref_kabupaten.nama',
          'ref_provinsi.nama',
          'peserta_pra_pkt_profil_usaha.mulai_beroperasi',
          'peserta_pra_pkt_profil_usaha.created_at',
          'peserta_pra_pkt_profil_usaha.bantuan_id',
        ]);

      $query = $this->peserta->query()
        ->select([
          'peserta_pra_pkt.id',
          'peserta_pra_pkt.nama',
          'peserta_pra_pkt.nik',
          'profil_peserta.kk',
          'profil_peserta.status_keluarga',
          'profil_peserta.jenis_kelamin',
          'peserta_pra_pkt.no_rt',
          'peserta_pra_pkt.no_rw',
          'peserta_pra_pkt.nama_kec',
          'peserta_pra_pkt.nama_kel',
          'peserta_pra_pkt.alamat_ktp',
          'peserta_pra_pkt.ponsel',
          'peserta_pra_pkt.is_have_usaha',
          'peserta_pra_pkt.created_at AS tgl_daftar',
          'ref_skpd.nama AS skpd',
          \DB::raw("sum((CASE WHEN peserta_indikator_pra.jenis_indikator = 'omset' THEN peserta_indikator_pra.nilai ELSE NULL END)) as nilai_omset"),
          \DB::raw('MAX(' . clean_and_trim($aset) . ') as nilai_aset'),
          \DB::raw('MAX(' . clean_and_trim($tenaga_kerja) . ') as nilai_tenaga_kerja'),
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
      $query = $query->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
      ->leftJoin('PROFIL_PESERTA', 'PROFIL_PESERTA.NIK', '=', 'peserta_pra_pkt.nik')
      ->join('ref_skpd', function ($join) {
        $join->on('ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
        ->on('ref_skpd.tahun_aktif', 2019);
      })
      ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_pra_pkt.jenis_usaha_id')
      
      ->leftJoin('peserta_indikator_pra', function ($skpd) {
        $skpd->on('peserta_indikator_pra.peserta_id', '=', 'peserta_pra_pkt.id')
        ->where('peserta_indikator_pra.is_validated', 1);
      })
      ->leftJoinSub($peserta_profil_usaha, 'peserta_profil_usahas', function ($join) {
        $join->on('peserta_profil_usahas.peserta_id', '=', 'peserta_pra_pkt.id');
      });

      if ($skpd_id && !auth()->user()->isAdminWilayah()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        }
      }

      if (auth()->user()->is_pendamping) {
        if ($cek_skpd || $wilayah) {
          if ($cek_skpd->wilayah || $wilayah[0]->wilayah == 1) {
            $query = $query->where('peserta_pra_pkt.wilayah', 'like', '%jakarta pusat%');
          } else if ($cek_skpd->wilayah || $wilayah[0]->wilayah == 2) {
            $query = $query->where('peserta_pra_pkt.wilayah', 'like', '%jakarta utara%');
          } else if ($cek_skpd->wilayah || $wilayah[0]->wilayah == 3) {
            $query = $query->where('peserta_pra_pkt.wilayah', 'like', '%jakarta barat%');
          } else if ($cek_skpd->wilayah || $wilayah[0]->wilayah == 4) {
            $query = $query->where('peserta_pra_pkt.wilayah', 'like', '%jakarta selatan%');
          } else if ($cek_skpd->wilayah || $wilayah[0]->wilayah == 5) {
            $query = $query->where('peserta_pra_pkt.wilayah', 'like', '%jakarta timur%');
          } else if ($cek_skpd->wilayah || $wilayah[0]->wilayah == 6) {
            $query = $query->where('peserta_pra_pkt.wilayah', 'like', '%kepulauan seribu%');
          }
        }
      }

      $query = $query->where('ref_kelompok_sasaran.active', true)
        ->where('ref_tahapan.active', true)
        ->where('peserta_pra_pkt.terdaftar_pkt', 0)
        ->groupBy([
          'peserta_pra_pkt.id',
          'peserta_pra_pkt.nama',
          'peserta_pra_pkt.nik',
          'profil_peserta.kk',
          'profil_peserta.status_keluarga',
          'profil_peserta.jenis_kelamin',
          'peserta_pra_pkt.no_rt',
          'peserta_pra_pkt.no_rw',
          'peserta_pra_pkt.nama_kec',
          'peserta_pra_pkt.nama_kel',
          'peserta_pra_pkt.alamat_ktp',
          'peserta_pra_pkt.ponsel',
          'peserta_pra_pkt.is_have_usaha',
          'peserta_pra_pkt.created_at',
          "REF_SKPD.NAMA",
          "PESERTA_PROFIL_USAHAS.NAMA_USAHA",
          "PESERTA_PROFIL_USAHAS.JENIS_USAHA",
          "PESERTA_PROFIL_USAHAS.EMAIL_USAHA",
          "PESERTA_PROFIL_USAHAS.PONSEL_USAHA",
          "PESERTA_PROFIL_USAHAS.ALAMAT_USAHA_DIRUMAH",
          "PESERTA_PROFIL_USAHAS.ALAMAT_USAHA",
          "PESERTA_PROFIL_USAHAS.NO_RT_USAHA",
          "PESERTA_PROFIL_USAHAS.NO_RW_USAHA",
          "PESERTA_PROFIL_USAHAS.KELURAHAN_USAHA",
          "PESERTA_PROFIL_USAHAS.KECAMATAN_USAHA",
          "PESERTA_PROFIL_USAHAS.KABUPATEN_USAHA",
          "PESERTA_PROFIL_USAHAS.PROVINSI_USAHA",
          "PESERTA_PROFIL_USAHAS.MULAI_BEROPERASI_USAHA",
          "PESERTA_PROFIL_USAHAS.TANGGAL_INPUT_PROFIL_USAHA",
          "PESERTA_PROFIL_USAHAS.BANTUAN_ID",
          "PESERTA_PROFIL_USAHAS.BANTUAN_NAMA"
        ]);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'peserta_pra_pkt.id',
        'peserta_pra_pkt.nama',
        'peserta_pra_pkt.nik',
        'peserta_pra_pkt.kk',
        'profil_peserta.tgl_lahir',
        'profil_peserta.status_keluarga',
        'profil_peserta.jenis_kelamin',
        'peserta_pra_pkt.no_rt',
        'peserta_pra_pkt.no_rw',
        'peserta_pra_pkt.nama_kec',
        'peserta_pra_pkt.nama_kel',
        'peserta_pra_pkt.alamat_ktp',
        'peserta_pra_pkt.ponsel',
        'peserta_pra_pkt.is_have_usaha',
        'peserta_pra_pkt.created_at',
        'ref_skpd.nama',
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

    //  dd(getQueries($query));

      $map = $query->get()->map(function ($row) {
        if ($row->alamat_usaha_dirumah == '1') {
          $alamatRumah = 'YA';
        } else if ($row->alamat_usaha_dirumah == '0') {
          $alamatRumah = 'TIDAK';
        } else if ($row->alamat_usaha_dirumah == '') {
          $alamatRumah = '';
        }

        if ($row->is_have_usaha == '0') {
          $statProfilUsaha = 'BELUM PUNYA USAHA';
        } else if ($row->is_have_usaha == '1') {
          $statProfilUsaha = 'PUNYA USAHA';
        } else if ($row->is_have_usaha == '') {
          $statProfilUsaha = 'BELUM INPUT';
        }

        if($row->jenis_kelamin == '1'){
           $gender = 'Laki-laki';
        }else {
           $gender = 'Perempuan';
        }

        return [
          'Nama Lengkap' => "" . $row->nama . " ",
          'Jenis Kelamin' => "" . $gender . " ",
          'Tanggal Lahir' => Carbon::parse($row->tgl_lahir)->format('d-m-Y'),
          'NIK' => "" . $row->nik . " ",
          'No KK' => "" . $row->kk . " ",
          'Status KK' => "" . $row->status_keluarga . " ",
          'Kecamatan' => $row->nama_kec,
          'Kelurahan' => $row->nama_kel,
          'Alamat' => $row->alamat_ktp,
          'Ponsel' => $row->ponsel . " ",
          'SKPD' => "" . $row->skpd . " ",
          'Tanggal Daftar' => Carbon::parse($row->tgl_daftar)->format('d-m-Y'),
          'Profil Usaha' => $statProfilUsaha,
          'Omset' => $row->nilai_omset,
          'Aset' => $row->nilai_aset,
          'Tenaga Kerja' => $row->nilai_tenaga_kerja,
          'Nama Usaha' => $row->nama_usaha,
          'Jenis Usaha' => $row->jenis_usaha,
          'Email Usaha' => $row->email_usaha,
          'Ponsel Usaha' => $row->ponsel_usaha,
          'Alamat Usaha Dirumah' => $alamatRumah,
          'Alamat Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->alamat_ktp : $row->alamat_usaha,
          'No RT Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->no_rt : $row->no_rt_usaha,
          'No RW Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->no_rw : $row->no_rw_usaha,
          'kelurahan Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->nama_kel : $row->kelurahan_usaha,
          'Kecamatan Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->nama_kec : $row->kecamatan_usaha,
          'Kabupaten Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->kabupaten : $row->kabupaten_usaha,
          'Provinsi Usaha' => $row->alamat_usaha_dirumah == 1 ? $row->provinsi : $row->provinsi_usaha,
          'Mulai Beroperasi Usaha' => $row->mulai_beroperasi_usaha ? Carbon::parse($row->mulai_beroperasi_usaha)->format('d-m-Y') : '',
          'Tanggal Input Profil Usaha' => $row->tanggal_input_profil_usaha ? Carbon::parse($row->tanggal_input_profil_usaha)->format('d-m-Y') : '',
          'Bantuan ID' => $row->bantuan_id,
          'Bantuan Nama' => $row->bantuan_nama
        ];
      });

      return $requestSearchQuery->fastExport($map, 'profil-usaha-2018');
    }

    $query = $this->peserta->select(['peserta_pra_pkt.*']);
    $query = $query->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
      ->join('ref_skpd', function ($join) {
        $join->on('ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
        ->on('ref_skpd.tahun_aktif', 2019);
      })
      ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_pra_pkt.jenis_usaha_id');

    if (!auth()->user()->is_admin_umkm) {
      if ($skpd_id ) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (!auth()->user()->is_super_admin && !auth()->user()->is_admin_umkm && !auth()->user()->is_pimpinan) {
      if (auth()->user()->is_pendamping || $wilayah[0]->is_ukpd == 1){
        if ($cek_skpd || $wilayah) {
          $request->merge(['req_skpd_wilayah' => $cek_skpd->wilayah]);
          $request->merge(['req_wilayah' => $wilayah[0]->wilayah]);
          if ($cek_skpd->wilayah || $wilayah[0]->wilayah == 1) {
            $query = $query->where('peserta_pra_pkt.nama_kab', 'like', '%jakarta pusat%');
          } else if ($cek_skpd->wilayah || $wilayah[0]->wilayah == 2) {
            $query = $query->where('peserta_pra_pkt.nama_kab', 'like', '%jakarta utara%');
          } else if ($cek_skpd->wilayah || $wilayah[0]->wilayah == 3) {
            $query = $query->where('peserta_pra_pkt.nama_kab', 'like', '%jakarta barat%');
          } else if ($cek_skpd->wilayah || $wilayah[0]->wilayah == 4) {
            $query = $query->where('peserta_pra_pkt.nama_kab', 'like', '%jakarta selatan%');
          } else if ($cek_skpd->wilayah || $wilayah[0]->wilayah == 5) {
            $query = $query->where('peserta_pra_pkt.nama_kab', 'like', '%jakarta timur%');
          } else if ($cek_skpd->wilayah || $wilayah[0]->wilayah == 6) {
            $query = $query->where('peserta_pra_pkt.nama_kab', 'like', '%kepulauan seribu%');
          }
        }
      }
    }

    $query = $query->where('ref_kelompok_sasaran.active', true)
      ->where('ref_tahapan.active', true)
      ->where('peserta_pra_pkt.terdaftar_pkt', 0);

    $cache_key = PesertaPraPkt::CACHE_TAG . '-searchpupra-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaPraPkt::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'peserta_pra_pkt.nik',
        'peserta_pra_pkt.no_kk',
        'peserta_pra_pkt.nama',
        'peserta_pra_pkt.email',
        'peserta_pra_pkt.ponsel',
        'ref_tahapan.nama',
        'peserta_pra_pkt.alamat_ktp',
        'peserta_pra_pkt.alamat_usaha',
        'peserta_pra_pkt.nama_kec',
        'peserta_pra_pkt.nama_kab',
      ]);
      $result = $requestSearchQuery->result();
      return PesertaProfilUsahaPraIndexResource::collection($result);
    });
    return $data;
  }

  public function searchAll(Request $request)
  {
    $kode_skpd = $request->get('skpd');
    $query = $request->get('q');
    $cari = $this->peserta->query()
      ->where("active", true)
      ->where("kode_skpd", $kode_skpd)
      ->where(function ($q) use ($query) {
        $q->where("nama", 'like', "%$query%")
          ->orWhere("nrk", 'like', "%$query%");
      });
    $rows = $cari->get();
    $result = $rows->map(function ($row) {
      return [
        'id' => $row->id,
        'slug_path' => $row->slug_path,
        'nrk' => $row->nrk,
        'nama' => $row->nama,
        'email' => $row->email,
        'ponsel' => $row->ponsel,
      ];
    });
    return [
      'items' => $result,
    ];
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

    //admin skpd hanya bisa menambahkan kasatpel di skpdnya saja
    // if (auth()->user()->isAdminSkpd())
    // {
    //   $skpd = optional(auth()->user()->profil)->skpd;
    //   $skpd_kode = optional($skpd)->kode;
    //   if ($request->kode_skpd != $skpd_kode)
    //   {
    //     throw new GeneralException("Peserta baru TIDAK BISA ditambahkan! Admin SKPD hanya boleh menambahkan Peserta dari SKPD nya saja!");
    //   }
    // }

    $save = $this->peserta->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Peserta baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'Peserta baru TIDAK BISA ditambahkan!', 'error');
  }

  /**
   * @param Peserta              $user
   * @param UpdatePesertaRequest $request
   *
   * @throws \Illuminate\Database\Eloquent\MassAssignmentException
   *
   * @return mixed
   */
  public function update(PesertaPraPkt $peserta_prapkt, Request $request)
  {
    $this->authorize('Manage Peserta SKPD');
    if (isset($request->skpd['kode'])) {
      $request->merge(['kode_skpd' => $request->skpd['kode']]);
    }
    $peserta_prapkt->fill($request->only(
      'email',
      'ponsel',
      'alamat',
      'kode_skpd'
    ));
    $this->peserta->save($peserta_prapkt, $request->input());
    // $this->peserta->update($peserta, $request->input());

    return $this->redirectResponse($request, 'Peserta berhasil diupdate!');
  }

  /**
   * @param Peserta    $user
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy(PesertaPraPkt $peserta_prapkt, Request $request)
  {
    $this->authorize('Manage Peserta SKPD');

    try {
      $this->peserta->destroy($peserta_prapkt);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Peserta tidak bisa dihapus!', 'error');
    }

    return $this->redirectResponse($request, 'Peserta telah dihapus!');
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
      case 'up':  //naik tahapan
        $this->peserta->batchUp($ids);

        return $this->redirectResponse($request, 'Naik tahapan masal data Peserta Pra PKT telah berhasil dilakukan!');
        break;
      case 'down':  //turun tahapan
        $this->peserta->batchDown($ids);

        return $this->redirectResponse($request, 'Turun tahapan masal data Peserta Pra PKT telah berhasil dilakukan!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
