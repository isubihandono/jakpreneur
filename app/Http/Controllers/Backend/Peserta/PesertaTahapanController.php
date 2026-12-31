<?php

namespace App\Http\Controllers\Backend\Peserta;

use Carbon\Carbon;
use App\Models\Tahapan;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaTahapan;
use App\Utils\RequestSearchQuery;
use App\Utils\RequestSearchQueryOracle;
use App\Http\Resources\PesertaIndexResource;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PesertaTahapanRepository;

class PesertaTahapanController extends BackendController
{
  /**
   * @var PesertaTahapanRepository
   */
  protected $peserta_tahapan;

  /**
   * Create a new controller instance.
   *
   * @param PesertaTahapanRepository $peserta_tahapan
   */
  public function __construct(PesertaTahapanRepository $peserta_tahapan)
  {
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function all(Request $request)
  {
    return $this->peserta_tahapan->select(['id', 'lokasi', 'nama', 'keterangan'])->actives()->orderBy('created_at')->get();
  }

  public function tahapanPesertaActive($peserta)
  {
    $peserta = ProfilPeserta::findBySlug($peserta);
    if (!$peserta) abort(403,'Peserta yang dimaksud tidak ada!');
    return $this->peserta_tahapan->query()->actives()->where('peserta_id',$peserta->id)->get();
  }

  public function tahapanPesertaPendaftaran($peserta)
  {
    $peserta = ProfilPeserta::findBySlug($peserta);
    if (!$peserta) abort(403,'Peserta yang dimaksud tidak ada!');
    return $this->peserta_tahapan->query()
    ->where('tahapan_id', 1)
    ->where('status', 'tervalidasi')
    ->where('peserta_id',$peserta->id)->first();
  }

  public function searchPesertaByTahapan($urutan, Request $request)
  {
    $tahapan = Tahapan::where('urutan', $urutan)->first();
    if (!$tahapan) abort(403, 'Tahapan yang dimaksud tidak ada!');
    $tahun = $request->tahun;
    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = optional($skpd)->kode;
    $id_skpd = optional($skpd)->id;

    $last_tahapan = PesertaTahapan::select('peserta_id',\DB::raw('MAX(tahapan_id) as tid'));
    if($tahun!='all'){
      $last_tahapan = $last_tahapan->whereYear('peserta_tahapan.created_at', $tahun);
    }
    $last_tahapan = $last_tahapan->groupBy('peserta_tahapan.peserta_id');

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
      ])
      ->joinSub($last_tahapan, 'tahapan_peserta', function ($join) {
        $join->on('profil_peserta.id', '=', 'tahapan_peserta.peserta_id');
      })
      ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

    if (!empty($kode_skpd)) {
      $kode_skpd = str_replace('000','%',$kode_skpd);
      $query = $query->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
        ->where('ref_skpd.kode','like', $kode_skpd);
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    $query = $query->where('tahapan_peserta.tid', $tahapan->id);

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

    //Export Excel
    if ($request->get('exportData')) {
      $tahapan = Tahapan::where('urutan', $urutan)->first();
      if (!$tahapan) abort(403, 'Tahapan yang dimaksud tidak ada!');
      $tahun = $request->tahun;
      $skpd = optional(auth()->user()->profil)->skpd;
      $kode_skpd = optional($skpd)->kode;
      $id_skpd = optional($skpd)->id;

      $last_tahapan = PesertaTahapan::select('peserta_id', \DB::raw('MAX(tahapan_id) as tid'));
      if ($tahun != 'all') {
        $last_tahapan = $last_tahapan->whereYear('peserta_tahapan.created_at', $tahun);
      }
      $last_tahapan = $last_tahapan->groupBy('peserta_tahapan.peserta_id');

      $query = ProfilPeserta::query()
        ->select([
          'profil_peserta.id',
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.kecamatan',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.alamat',
          'profil_peserta.active',
          'profil_peserta.registered_by',
          'profil_peserta.created_at',
          'profil_pendamping.nama as pendamping_nama',
          'profil_pendamping.idphl',
          'profil_kasatpel.nama as kasatpel_nama',
          'profil_kasatpel.nrk',
          'ref_skpd.nama as skpd',
          'ref_pelatihan.nama as pelatihan',
          'ref_pelatihan_angkatan.nama as angkatan',
          'ref_tahapan.nama as tahapan'
        ])
        ->joinSub($last_tahapan, 'tahapan_peserta', function ($join) {
          $join->on('profil_peserta.id', '=', 'tahapan_peserta.peserta_id');
        })
        ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
        ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
        ->leftJoin('ref_tahapan', 'ref_tahapan.id', '=', 'tahapan_peserta.tid')
        ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id');

      if (!empty($kode_skpd)) {
        $kode_skpd = str_replace('000', '%', $kode_skpd);
        $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
      }

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }

      $query = $query->where('tahapan_peserta.tid', $tahapan->id);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.kecamatan',
        'pendamping_nama',
        'profil_pendamping.idphl',
        'kasatpel_nama',
        'profil_kasatpel.nrk',
        'ref_skpd.nama',
        'pelatihan',
        'angkatan',
        'tahapan',
      ]);

      $mapping = function ($row) {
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
          'tahapan' => "" . $row->tahapan . " ",
          'angkatan' => "" . $row->angkatan . " ",
          'kasatpel_nama' => $row->kasatpel_nama . $nrk,
          'pendamping_nama' => $row->pendamping_nama . $idphl,
          // 'tgl_dibuat' => $row->tgl_dibuat,
          // 'profil_aktif' => $row->profil_aktif ? 'ya':'tidak',
        ];
      };

      $formats =         [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
        'D' => NumberFormat::FORMAT_TEXT,
        'E' => NumberFormat::FORMAT_TEXT,
        'F' => NumberFormat::FORMAT_TEXT,
        'G' => NumberFormat::FORMAT_TEXT,
        'H' => NumberFormat::FORMAT_TEXT,
        'I' => NumberFormat::FORMAT_TEXT,
        'J' => NumberFormat::FORMAT_TEXT,
        'K' => NumberFormat::FORMAT_TEXT,
      ];

      return $requestSearchQuery->export(
        [
          'nama',
          'nik',
          'kecamatan',
          'email',
          'ponsel',
          'skpd',
          'pelatihan',
          'tahapan',
          'angkatan',
          'kasatpel_nama',
          'pendamping_nama',
        ],
        [
          'Nama Lengkap',
          'NIK',
          'Kecamatan',
          'Email',
          'Ponsel',
          'SKPD',
          'Pelatihan',
          'Tahapan',
          'Angkatan',
          'Kasatpel (NRK)',
          'Pendamping (IDPHL)',
        ],
        'peserta_per_tahapan_' . $tahapan->nama,
        $formats,
        $mapping
      );
    }

    return $requestSearchQuery->result([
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
  }

  public function searchPesertaByTahapanV2($urutan, Request $request)
  {
    $tahapan = Tahapan::where('urutan', $urutan)->first();
    if (!$tahapan) abort(403, 'Tahapan yang dimaksud tidak ada!');
    $tahun = $request->tahun;
    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = optional($skpd)->kode;

    if($urutan == 1){
      $tahapan_persiapan = PesertaTahapan::select(
        'peserta_tahapan.peserta_id',
        \DB::raw('MAX(tahapan_id) as tid, "persiapan" as status')
      )
        ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
        ->where('peserta_tahapan.status', 'persiapan');
      if ($tahun != 'all') {
        $tahapan_persiapan = $tahapan_persiapan->whereYear('peserta_kelompok_sasaran.created_at', $tahun);
      }
      $tahapan_persiapan = $tahapan_persiapan->groupBy('peserta_tahapan.peserta_id');
    }

    $tahapan_validasi = PesertaTahapan::select(
      'peserta_tahapan.peserta_id',
      \DB::raw('MAX(tahapan_id) as tid, "tervalidasi" as status')
    )
    ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
    ->where('peserta_tahapan.status', 'tervalidasi');
    if ($tahun != 'all') {
      $tahapan_validasi = $tahapan_validasi->whereYear('peserta_kelompok_sasaran.created_at', $tahun);
    }
    $tahapan_validasi = $tahapan_validasi->groupBy('peserta_tahapan.peserta_id');

    $last_tahapan = $urutan == 1 ? $tahapan_validasi->union($tahapan_persiapan) : $tahapan_validasi;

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
    ])
    ->joinSub($last_tahapan, 'tahapan_peserta', function ($join) {
      $join->on('profil_peserta.id', '=', 'tahapan_peserta.peserta_id');
    })
    ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $query = $query->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
        ->whereIn('ref_skpd.id', $skpd_ids);
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    $query = $query->where('ref_kelompok_sasaran.active', true)
    ->where('tahapan_peserta.tid', $tahapan->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query,
    [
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

    //Export Excel
    if ($request->get('exportData')) {
      $tahapan = Tahapan::where('urutan', $urutan)->first();
      if (!$tahapan) abort(403, 'Tahapan yang dimaksud tidak ada!');

      $query = ProfilPeserta::query()
      ->select([
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.kecamatan',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.active',
        'profil_peserta.registered_by',
        'profil_peserta.created_at',
        'profil_pendamping.nama as pendamping_nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama as kasatpel_nama',
        'profil_kasatpel.nrk',
        'ref_skpd.nama as skpd',
        'ref_pelatihan.nama as pelatihan',
        'ref_pelatihan_angkatan.nama as angkatan',
        'ref_tahapan.nama as tahapan'
      ])
      ->joinSub($last_tahapan, 'tahapan_peserta', function ($join) {
        $join->on('profil_peserta.id', '=', 'tahapan_peserta.peserta_id');
      })
      ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
      ->leftJoin('ref_tahapan', 'ref_tahapan.id', '=', 'tahapan_peserta.tid')
      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id');

      if (!empty($kode_skpd)) {
        $kode_skpd = str_replace('000', '%', $kode_skpd);
        $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
      }

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }

      $query = $query->where('ref_kelompok_sasaran.active', true)
      ->where('tahapan_peserta.tid', $tahapan->id);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.kecamatan',
        'pendamping_nama',
        'profil_pendamping.idphl',
        'kasatpel_nama',
        'profil_kasatpel.nrk',
        'ref_skpd.nama',
        'pelatihan',
        'angkatan',
        'tahapan',
      ]);

      $mapping = $query->get()->map(function ($row) {
        $idphl = $row->idphl ? " (" . $row->idphl . ")" : "";
        $nrk = $row->nrk ? " (" . $row->nrk . ")" : "";

        return [
          'Nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'NIK' => "" . $row->nik . " ",
          'Kecamatan' => $row->kecamatan,
          'Email' => $row->email,
          'Ponsel' => $row->ponsel . " ",
          'SKPD' => "" . $row->skpd . " ",
          'Pelatihan' => "" . $row->pelatihan . " ",
          'Tahapan' => "" . $row->tahapan . " ",
          'Angkatan' => "" . $row->angkatan . " ",
          'Kasatpel' => $row->kasatpel_nama . $nrk,
          'Pendamping' => $row->pendamping_nama . $idphl,
          'Tanggal Didaftarkan' => Carbon::parse($row->created_at)->format('d-m-Y'),
        ];
      });

      return $requestSearchQuery->fastExport(
         $mapping,
        'peserta_per_tahapan_' . $tahapan->nama
      );
    }

    return $requestSearchQuery->result([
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
  }

  public function searchPesertaByTahapanV3($urutan, Request $request)
  {
    $tahapan = Tahapan::where('urutan', $urutan)->first();
    if (!$tahapan) abort(403, 'Tahapan yang dimaksud tidak ada!');
    $tahun = $request->tahun;
    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = optional($skpd)->kode;
    $tahapan_terakhir = config('rawquery.dashboard.tahapan_terakhir');

    $query = ProfilPeserta::select([
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.kecamatan',
        'profil_peserta.active',
        'profil_peserta.registered_by',
        'profil_peserta.created_at'
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    // jika filter selain all/semua
    if ($tahun != 'all') {
      $query = $query->where('peserta_kelompok_sasaran.periode', $tahun);
    }

    $query = $query->where('ref_tahapan.active', true)
      ->where('profil_peserta.active', true)
      ->where('ref_kelompok_sasaran.active', true)
      ->where('ref_tahapan.id', $tahapan->id);

    $query = $query->whereNotIn('profil_peserta.id', function ($q) {
      $q->select('peserta_id')->from('peserta_pelatihan_antrians');
    });

    $query = $query->whereRaw(clean_and_trim($tahapan_terakhir).' = 1');

    if ($request->get('exportData')) {
      $query = ProfilPeserta::select(['profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.kecamatan',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.active',
        'profil_peserta.registered_by',
        'profil_peserta.created_at',
        'profil_pendamping.nama as pendamping_nama',
        'profil_pendamping.idphl as pendamping_idphl',
        'profil_kasatpel.nama as kasatpel_nama',
        'profil_kasatpel.nrk as kasatpel_nrk',
        'ref_skpd.nama as skpd',
        'ref_pelatihan.nama as pelatihan',
        'ref_pelatihan_angkatan.nama as angkatan',
        'ref_tahapan.nama as tahapan'
      ])
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

      if (!empty($kode_skpd)) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        }
      }

      if (auth()->user()) {
        if (auth()->user()->isKasatpel()) {
          $kasatpel_id = optional(auth()->user()->profil)->id;
          $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
        }

        if (auth()->user()->isPendamping()) {
          $pendamping_id = optional(auth()->user()->profil)->id;
          $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
        }
      }

      // jika filter selain all/semua
      if ($tahun != 'all') {
        $query = $query->where('peserta_kelompok_sasaran.periode', $tahun);
      }

      $query = $query->where('ref_tahapan.active', true)
        ->where('profil_peserta.active', true)
        ->where('ref_kelompok_sasaran.active', true)
        ->where('ref_tahapan.id', $tahapan->id);

      $query = $query->whereNotIn('profil_peserta.id', function ($q) {
        $q->select('peserta_id')->from('peserta_pelatihan_antrians');
      });

      $query = $query->whereRaw(clean_and_trim($tahapan_terakhir) . ' = 1');

      $requestSearchQuery = new RequestSearchQueryOracle(
        $request,
        $query,
        [
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.kecamatan',
          'pendamping_nama',
          'profil_pendamping.idphl',
          'kasatpel_nama',
          'profil_kasatpel.nrk',
          'ref_skpd.nama',
          'pelatihan',
          'angkatan',
          'tahapan',
        ]
      );

      $mapping = $query->get()->map(function ($row) {
        $idphl = $row->pendamping_idphl ? " (" . $row->pendamping_idphl . ")" : "";
        $nrk = $row->kasatpel_nrk ? " (" . $row->kasatpel_nrk . ")" : "";

        return [
          'Nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'NIK' => "" . $row->nik . " ",
          'Kecamatan' => $row->kecamatan,
          'Email' => $row->email,
          'Ponsel' => $row->ponsel . " ",
          'SKPD' => "" . $row->skpd . " ",
          'Pelatihan' => "" . $row->pelatihan . " ",
          'Tahapan' => "" . $row->tahapan . " ",
          'Angkatan' => "" . $row->angkatan . " ",
          'Kasatpel' => $row->kasatpel_nama . $nrk,
          'Pendamping' => $row->pendamping_nama . $idphl,
          'Tanggal Didaftarkan' => Carbon::parse($row->created_at)->format('d-m-Y'),
        ];
      });

      return $requestSearchQuery->fastExport(
        $mapping,
        'peserta_per_tahapan_' . $tahapan->nama.'_'.$tahun
      );
    }

    $cache_key = ProfilPeserta::CACHE_TAG . '-pesertatahapandetailv3-' .$tahun. md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQueryOracle(
        $request,
        $query,
        [
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.kecamatan',
          'profil_pendamping.nama',
          'profil_pendamping.idphl',
          'profil_kasatpel.nama',
          'profil_kasatpel.nrk',
        ]
      );

      $result = $requestSearchQuery->result();
      return PesertaIndexResource::collection($result);
    });
    return $data;
  }

  public function searchPesertaByRealisasiV2($urutan, Request $request)
  {
    $tahapan = Tahapan::where('urutan', $urutan)->first();
    if (!$tahapan) abort(403, 'Tahapan yang dimaksud tidak ada!');
    $tahun = $request->tahun;
    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = optional($skpd)->kode;

    $pks = $this->getPKS($kode_skpd, $tahun);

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
    ])
    ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
      $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
    })
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_kelompok_sasaran_id', '=', 'peserta_kelompok_sasaran.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (!empty($kode_skpd)) {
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

    $query = $query->where('ref_kelompok_sasaran.active', true)
    ->where('profil_peserta.active', true)
    ->where('peserta_tahapan.tahapan_id', $tahapan->id);

    if($tahun != 'all') {
      $query = $query->where('peserta_kelompok_sasaran.periode', $tahun);
    }

    //Export Excel
    if ($request->get('exportData')) {
      $tahapan = Tahapan::where('urutan', $urutan)->first();
      if (!$tahapan) abort(403, 'Tahapan yang dimaksud tidak ada!');

      $query = ProfilPeserta::query()
      ->select([
        'profil_peserta.id',
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.kecamatan',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'profil_peserta.active',
        'profil_peserta.registered_by',
        'profil_peserta.created_at',
        'profil_pendamping.nama as pendamping_nama',
        'profil_pendamping.idphl',
        'profil_kasatpel.nama as kasatpel_nama',
        'profil_kasatpel.nrk',
        'ref_skpd.nama as skpd',
        'ref_pelatihan.nama as pelatihan',
        'ref_pelatihan_angkatan.nama as angkatan',
        'ref_tahapan.nama as tahapan'
      ])
      ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
      ->join('peserta_tahapan', 'peserta_tahapan.peserta_kelompok_sasaran_id', '=', 'peserta_kelompok_sasaran.id')
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
      ->leftJoin('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

      if (!empty($kode_skpd)) {
        $kode_skpd = str_replace('000', '%', $kode_skpd);
        $query = $query->where('ref_skpd.kode', 'like', $kode_skpd);
      }

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }

      $query = $query->where('ref_kelompok_sasaran.active', true)
      ->where('profil_peserta.active', true)
      ->where('peserta_tahapan.tahapan_id', $tahapan->id);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.kecamatan',
        'pendamping_nama',
        'profil_pendamping.idphl',
        'kasatpel_nama',
        'profil_kasatpel.nrk',
        'ref_skpd.nama',
        'pelatihan',
        'angkatan',
        'tahapan',
      ]);

      $mapping = $query->get()->map(function ($row) {
        $idphl = $row->idphl ? " (" . $row->idphl . ")" : "";
        $nrk = $row->nrk ? " (" . $row->nrk . ")" : "";

        return [
          'Nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'NIK' => "" . $row->nik . " ",
          'Kecamatan' => $row->kecamatan,
          'Email' => $row->email,
          'Ponsel' => $row->ponsel . " ",
          'SKPD' => "" . $row->skpd . " ",
          'Pelatihan' => "" . $row->pelatihan . " ",
          'Tahapan' => "" . $row->tahapan . " ",
          'Angkatan' => "" . $row->angkatan . " ",
          'Kasatpel' => $row->kasatpel_nama . $nrk,
          'Pendamping' => $row->pendamping_nama . $idphl,
          'Tanggal Didaftarkan' => Carbon::parse($row->created_at)->format('d-m-Y'),
        ];
      });

      return $requestSearchQuery->fastExport(
         $mapping,
        'peserta_realisasi_per_tahapan_' . $tahapan->nama
      );
    }

    // return $requestSearchQuery->result([
    //   'profil_peserta.id',
    //   'profil_peserta.nama',
    //   'profil_peserta.nik',
    //   'profil_peserta.email',
    //   'profil_peserta.ponsel',
    //   'profil_peserta.alamat',
    //   'profil_peserta.kecamatan',
    //   'profil_peserta.active',
    //   'profil_peserta.registered_by',
    //   'profil_peserta.created_at',
    // ]);
    $cache_key = ProfilPeserta::CACHE_TAG . '-pesertarealisasidetailv2-' . $tahun . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQueryOracle(
        $request,
        $query,
        [
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.kecamatan',
          'profil_pendamping.nama',
          'profil_pendamping.idphl',
          'profil_kasatpel.nama',
          'profil_kasatpel.nrk',
        ]
      );

      $result = $requestSearchQuery->result();
      return PesertaIndexResource::collection($result);
    });
    return $data;
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('q');
    $cari = $this->peserta_tahapan
      ->select([
        'id',
        'jenis_pelatihan_id',
        'pelatihan_dokumen_id',
        'lokasi',
        'nama',
        'active',
        'created_at',
      ])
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
    $query = $this->peserta_tahapan->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama',
      'lokasi',
      'keterangan'
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'nama',
          'lokasi',
          'keterangan',
        ],
        [
          'Nama PesertaTahapan',
          'Lokasi PesertaTahapan',
          'Keterangan',
        ],
        'pelatihan'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'jenis_pelatihan_id',
      'pelatihan_dokumen_id',
      'lokasi',
      'nama',
      'active',
      'created_at',
    ]);
  }

  /**
   * @param PesertaTahapan $peserta_tahapan
   *
   * @return PesertaTahapan
   */
  public function show($peserta_tahapan)
  {
    return PesertaTahapan::findBySlug($peserta_tahapan);
  }

  /**
   * @param Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    // $this->authorize('Input Aktifitas Tahapan Sendiri');

    // [
    //   'peserta_tahapan_id' => $request->peserta_tahapan_id,
    //   'aktifitas_tahapan_id' => $request->aktifitas_tahapan_id,
    //   'rencana' => $request->rencana,
    //   'realisasi' => $request->realisasi,
    //   'keterangan' => $request->keterangan,
    //   'status' => $request->status
    // ]

    if ($request->has('status') && $request->status == 'selesai') {
      $request->merge(['selesai' => true]);
    }

    $peserta_tahapan = $this->peserta_tahapan->make(
      $request->only(
        'peserta_tahapan_id',
        'aktifitas_tahapan_id',
        'rencana',
        'realisasi',
        'keterangan',
        'status',
        'selesai'
      )
    );

    $saved = $this->peserta_tahapan->save($peserta_tahapan, $request->input(), $request->file('upload'));

    return $saved ? $this->redirectResponse($request, 'Aktifitas Peserta BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Aktifitas Peserta GAGAL disimpan!');
  }

  /**
   * @param PesertaTahapan              $peserta_tahapan
   * @param UpdatePesertaTahapanRequest $request
   *
   * @return mixed
   */
  public function update($peserta_tahapan, Request $request)
  {
    // $this->authorize('Input Aktifitas Tahapan Sendiri');
    $peserta_tahapan = PesertaTahapan::findBySlug($peserta_tahapan);
    if ($request->has('status') && $request->status == 'selesai') {
      $request->merge(['selesai' => true]);
    }
    $peserta_tahapan->fill(
      $request->only(
        'rencana',
        'realisasi',
        'keterangan',
        'status',
        'selesai'
      )
    );

    $saved = $this->peserta_tahapan->save($peserta_tahapan, $request->input(), $request->file('upload'));

    return $saved ? $this->redirectResponse($request, 'Aktifitas Peserta BERHASIL diupdate.')
      : $this->redirectResponse($request, 'Aktifitas Peserta GAGAL diupdate!');
  }

  /**
   * @param PesertaTahapan    $peserta_tahapan
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($peserta_tahapan, Request $request)
  {
    $this->authorize('Input Aktifitas Tahapan Sendiri');

    $peserta_tahapan = PesertaTahapan::findBySlug($peserta_tahapan);

    $this->peserta_tahapan->destroy($peserta_tahapan);

    return $this->redirectResponse($request, 'Aktifitas Peserta telah dihapus!');
  }

  public function activeToggle($peserta_tahapan)
  {
    $this->authorize('Input Aktifitas Tahapan Sendiri');

    $peserta_tahapan = PesertaTahapan::findBySlug($peserta_tahapan);

    $peserta_tahapan->update(['active' => !$peserta_tahapan->active]);
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $this->authorize('Input Aktifitas Tahapan Sendiri');
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        $this->peserta_tahapan->batchDestroy($ids);

        return $this->redirectResponse($request, 'Aktifitas Peserta terpilih telah dihapus!');
        break;
      case 'activate':
        $this->peserta_tahapan->batchActivate($ids);

        return $this->redirectResponse($request, 'Aktifitas Peserta terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        $this->peserta_tahapan->batchDeactivate($ids);

        return $this->redirectResponse($request, 'Aktifitas Peserta terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }
}
