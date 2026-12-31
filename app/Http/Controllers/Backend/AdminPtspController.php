<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\BackendController;
use App\Models\PesertaPerizinan;
use App\Models\PesertaProfilUsaha;
use App\Models\ProfilAdminPtsp;
use App\Models\ProfilPeserta;
use App\Models\Skpd;
use App\Models\User;
use App\Models\ViewPesertaIzinPtsp;
use App\Repositories\Contracts\ProfilAdminPtspRepository;
use App\Utils\RequestSearchQuery;
use App\Utils\RequestSearchQueryOracle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AdminPtspController extends BackendController
{
  protected $admin_ptsp;

  public function __construct(ProfilAdminPtspRepository $admin_ptsp)
  {
    $this->admin_ptsp = $admin_ptsp;
  }

  public function search(Request $request)
  {
    if ($request->get('exportData')) {
      $query = $this->admin_ptsp->query()
        ->select([
          'username',
          'nama',
          'email',
          'ponsel',
          'active as profil_aktif'
        ]);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'nama',
        'username',
        'email',
        'ponsel'
      ]);

      $mapping = function ($row) {
        return [
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'username' => "" . $row->username . " ",
          'email' => $row->email,
          'ponsel' => $row->ponsel . " ",
          'tgl_dibuat' => $row->tgl_dibuat,
          'profil_aktif' => $row->profil_aktif ? 'ya' : 'tidak',
        ];
      };
      $formats =         [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
        'D' => NumberFormat::FORMAT_TEXT,
        'E' => NumberFormat::FORMAT_DATE_DATETIME,
      ];

      // export($columns, $headings, $fileName, $formats=[],$mapping=false)
      return $requestSearchQuery->export(
        [
          'nama',
          'username',
          'email',
          'ponsel',
          'tgl_dibuat',
          'profil_aktif',
        ],
        [
          'Nama Lengkap',
          'USERNAME',
          'Email',
          'Ponsel',
          'Tanggal Didaftarkan',
          'Aktif',
        ],
        'admin_ptsp',
        $formats,
        $mapping
      );
    }

    $query = $this->admin_ptsp->query()
      ->select([
        'id',
        'username',
        'nama',
        'email',
        'ponsel',
        'active as profil_aktif'
      ]);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama',
      'username',
      'email',
      'ponsel'
    ]);

    return $requestSearchQuery->result([
      'id',
      'username',
      'nama',
      'email',
      'ponsel',
      'created_at',
      'active'
    ]);
  }

  public function exist(Request $request)
  {
    $ada = User::query()->where('username', $request->nrk)->first();
    return $ada ? ['status' => true] : ['status' => false];
  }

  public function store(Request $request)
  {
    // dd($request);
    $save = $this->admin_ptsp->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'Admin PTSP baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'Admin PTSP baru TIDAK BISA ditambahkan!', 'error');
  }

  public function show(ProfilAdminPtsp $admin_ptsp)
  {
    return $admin_ptsp;
  }

  public function destroy(ProfilAdminPtsp $admin_ptsp, Request $request)
  {
    $this->admin_ptsp->destroy($admin_ptsp);

    return $this->redirectResponse($request, 'Admin PTSP telah dihapus!');
  }


  public function peserta_ptsp(Request $request)
  {
    if ($request->get('exportData')) {
      $query = ViewPesertaIzinPtsp::query()
        ->select([
          'v_ptsp_belumizin.nik',
          'v_ptsp_belumizin.nama',
          'profil_peserta.email',
          'v_ptsp_belumizin.ponsel',
          'v_ptsp_belumizin.alamat_tinggal',
          'v_ptsp_belumizin.no_rt_tinggal',
          'v_ptsp_belumizin.no_rw_tinggal',
          'v_ptsp_belumizin.kelurahan_tinggal',
          'v_ptsp_belumizin.kecamatan_tinggal',
          'v_ptsp_belumizin.kabupaten_tinggal',
          'v_ptsp_belumizin.tahapan_peserta',
          'v_ptsp_belumizin.nomor_perizinan',
          'v_ptsp_belumizin.pekerjaan',
          'v_ptsp_belumizin.skpd',
          'v_ptsp_belumizin.tahun_harapan_bergabung',
          'v_ptsp_belumizin.nama_usaha_profil',
          'v_ptsp_belumizin.jenis_usaha_profil',
          'v_ptsp_belumizin.email_usaha_profil',
          'v_ptsp_belumizin.ponsel_usaha_profil',
          'v_ptsp_belumizin.alamat_usaha_dirumah',
          'v_ptsp_belumizin.alamat_usaha_profil',
          'v_ptsp_belumizin.no_rt_usaha',
          'v_ptsp_belumizin.no_rw_usaha',
          'v_ptsp_belumizin.kelurahan_usaha',
          'v_ptsp_belumizin.kecamatan_usaha',
          'v_ptsp_belumizin.kabupaten_usaha',
          'v_ptsp_belumizin.provinsi_usaha',
          'v_ptsp_belumizin.mulai_beroperasi_usaha',
          'v_ptsp_belumizin.tanggal_input_profil_usaha'
        ])
        ->join('profil_peserta', 'profil_peserta.nik', '=', 'v_ptsp_belumizin.nik')
        ->groupBy('v_ptsp_belumizin.id');

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'v_ptsp_belumizin.nama',
        'v_ptsp_belumizin.nik',
        'profil_peserta.email',
        'v_ptsp_belumizin.skpd',
        'v_ptsp_belumizin.ponsel'
      ]);

      $mapping = $query->get()->map(function ($row) {
        return [
          'nik' => "" . $row->nik . " ",
          'nama' => "" . $row->nama . " ",
          'email' => $row->email,
          'ponsel' => $row->ponsel . " ",
          'alamat_tinggal' => $row->alamat_tinggal . " ",
          'no_rt_tinggal' => $row->no_rt_tinggal . " ",
          'no_rw_tinggal' => $row->no_rw_tinggal . " ",
          'kelurahan_tinggal' => $row->kelurahan_tinggal . " ",
          'kecamatan_tinggal' => $row->kecamatan_tinggal . " ",
          'kabupaten_tinggal' => $row->kabupaten_tinggal . " ",
          'tahapan_peserta' => $row->tahapan_peserta . " ",
          'nomor_perizinan' => $row->nomor_perizinan . " ",
          'pekerjaan' => $row->pekerjaan . " ",
          'skpd' => $row->skpd . " ",
          'tahun_harapan_bergabung' => $row->tahun_harapan_bergabung . " ",
          'nama_usaha_profil' => $row->nama_usaha_profil . " ",
          'jenis_usaha_profil' => $row->jenis_usaha_profil . " ",
          'email_usaha_profil' => $row->email_usaha_profil . " ",
          'ponsel_usaha_profil' => $row->ponsel_usaha_profil . " ",
          'alamat_usaha_dirumah' => $row->alamat_usaha_dirumah . " ",
          'alamat_usaha_profil' => $row->alamat_usaha_profil . " ",
          'no_rt_usaha' => $row->no_rt_usaha . " ",
          'no_rw_usaha' => $row->no_rw_usaha . " ",
          'kelurahan_usaha' => $row->kelurahan_usaha . " ",
          'kecamatan_usaha' => $row->kecamatan_usaha . " ",
          'kabupaten_usaha' => $row->kabupaten_usaha . " ",
          'provinsi_usaha' => $row->provinsi_usaha . " ",
          'mulai_beroperasi_usaha' => $row->mulai_beroperasi_usaha,
          'tanggal_input_profil_usaha' => $row->tanggal_input_profil_usaha,
          // 'profil_aktif' => $row->profil_aktif ? 'ya' : 'tidak',
        ];
      });

      return $requestSearchQuery->fastExport(
        $mapping,
        'peserta_belum_izin_ptsp'
      );
    }

    $query = ViewPesertaIzinPtsp::query()
      ->select([
        'v_ptsp_belumizin.id',
        'v_ptsp_belumizin.nik',
        'v_ptsp_belumizin.nama',
        'profil_peserta.email',
        'v_ptsp_belumizin.ponsel',
        'v_ptsp_belumizin.alamat_tinggal',
        'v_ptsp_belumizin.no_rt_tinggal',
        'v_ptsp_belumizin.no_rw_tinggal',
        'v_ptsp_belumizin.kelurahan_tinggal',
        'v_ptsp_belumizin.kecamatan_tinggal',
        'v_ptsp_belumizin.kabupaten_tinggal',
        'v_ptsp_belumizin.tahapan_peserta',
        'v_ptsp_belumizin.nomor_perizinan',
        'v_ptsp_belumizin.pekerjaan',
        'v_ptsp_belumizin.skpd',
        'v_ptsp_belumizin.tahun_harapan_bergabung',
        'v_ptsp_belumizin.nama_usaha_profil',
        'v_ptsp_belumizin.jenis_usaha_profil',
        'v_ptsp_belumizin.email_usaha_profil',
        'v_ptsp_belumizin.ponsel_usaha_profil',
        'v_ptsp_belumizin.alamat_usaha_dirumah',
        'v_ptsp_belumizin.alamat_usaha_profil',
        'v_ptsp_belumizin.no_rt_usaha',
        'v_ptsp_belumizin.no_rw_usaha',
        'v_ptsp_belumizin.kelurahan_usaha',
        'v_ptsp_belumizin.kecamatan_usaha',
        'v_ptsp_belumizin.kabupaten_usaha',
        'v_ptsp_belumizin.provinsi_usaha',
        'v_ptsp_belumizin.mulai_beroperasi_usaha',
        'v_ptsp_belumizin.tanggal_input_profil_usaha'
      ])
      // ->join('v_ptsp_belumizin', 'v_ptsp_belumizin.nik', '=', 'profil_peserta.nik')
      ->join('profil_peserta', 'profil_peserta.nik', '=', 'v_ptsp_belumizin.nik');


    $kodes = $request->skpd;
    if ($kodes) {
      $skpd_ids = $this->mappingSkpd($kodes);
      $query = $query->join('ref_skpd', 'ref_skpd.kode', '=', 'v_ptsp_belumizin.kode')
        ->whereIn('ref_skpd.id', $skpd_ids);
    }

    if ($request->profil_usaha == 'SUDAH') {
      $query = $query->whereNotNull('nama_usaha_profil');
    } else if ($request->profil_usaha == 'BELUM') {
      $query = $query->whereNull('nama_usaha_profil');
    }

    $cache_key = ProfilPeserta::CACHE_TAG . '-pesertaptsp-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG, PesertaPerizinan::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
        'v_ptsp_belumizin.nama',
        'v_ptsp_belumizin.nik',
        'profil_peserta.email',
        'v_ptsp_belumizin.skpd',
        'v_ptsp_belumizin.ponsel'
      ]);

      return $requestSearchQuery->result([]);
    });
    return $data;
  }

  public function filter_skpd(Request $request)
  {
    $cache_key = Skpd::CACHE_TAG . '-filter-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Skpd::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $skpd = Skpd::query()
        ->select([
          \DB::raw('ref_skpd.kode as skpd'),
          \DB::raw('ref_skpd.nama as text')
        ])
        ->where('ref_skpd.is_skpd', 1)
        ->where('ref_skpd.id_induk', 0)
        ->where('ref_skpd.tahun_aktif', 2020)
        ->groupBy([
          \DB::raw('ref_skpd.kode'),
          \DB::raw('ref_skpd.nama')
        ])->get();;

      return $skpd;
    });
    return $data;
  }
}
