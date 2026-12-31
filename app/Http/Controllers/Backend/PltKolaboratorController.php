<?php

namespace App\Http\Controllers\Backend;

use Carbon\Carbon;
use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Models\PltKolaborator;
use Illuminate\Support\Facades\Log;
use App\Models\PesertaPltKolaborator;
use App\Models\PltKolaboratorDetails;
use App\Utils\RequestSearchQueryOracle;
use App\Http\Resources\PelatihanKolaborasiMinResource;
use App\Http\Resources\PelatihanKolaborasiInfoResource;
use App\Repositories\Contracts\PltKolaboratorRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use DB;

class PltKolaboratorController extends BackendController
{
  /**
   * @var PltKolaboratorRepository
   */
  protected $repos;

  /**
   * Create a new controller instance.
   *
   * @param PltKolaboratorRepository $repos
   */

  public function __construct(PltKolaboratorRepository $repos)
  {
    $this->repos = $repos;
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
    if (auth()->user()) {
      $skpd = optional(auth()->user()->profil)->skpd;
      if ($skpd) {
        $skpd_id = $skpd->id;
      }
    }

    if ($request->get('exportData')) {
      $get_penyelenggara = \DB::table('ref_penyelenggara')
        ->select([
          'id',
          'nama_penyelenggara'
        ])
        ->where('id', '!=', 99)
        ->groupBy('id', 'nama_penyelenggara');

      $query = $this->repos->select([
        'ref_pelatihan_kolaborator.nama_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
        'profil_peserta.nik',
        'profil_peserta.nama',
        'peserta_pelatihan_kolaborasi.status_absensi',
        'profil_pendamping.nama as nama_pendamping',
        'profil_kasatpel.nama as nama_kasatpel',
        'ref_skpd.nama as skpd',
        \DB::raw("LISTAGG(PENYELENGGARA.NAMA_PENYELENGGARA, ', ' ) WITHIN GROUP ( ORDER BY NULL ) AS kolaborator"),
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.lokasi_pelatihan) as lokasi_pelatihan'),
      ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
      ->leftJoin('peserta_pelatihan_kolaborasi', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id', '=', 'ref_pelatihan_kolaborator.id')
      ->leftJoin('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan_kolaborasi.peserta_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->leftJoinSub($get_penyelenggara, 'PENYELENGGARA', function ($join) {
        $join->on(\DB::raw("INSTR (',' || REF_PELATIHAN_KOLABORATOR.NAMA_PENYELENGGARA || ',',',' || PENYELENGGARA.ID  || ',')"), '>', \DB::raw('0'));
      });


      if (!empty($skpd_id)) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
          $request->merge(['req_skpd_ids' => $skpd_ids]);
        }
      }

      if ($request->year) {
        $query = $query->whereYear('ref_pelatihan_kolaborator.created_at', $request->year);
      }

      $query = $query->groupBy([
        'ref_pelatihan_kolaborator.nama_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
        'profil_peserta.nik',
        'profil_peserta.nama',
        'peserta_pelatihan_kolaborasi.status_absensi',
        'profil_pendamping.nama',
        'profil_kasatpel.nama',
        'ref_skpd.nama',
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.lokasi_pelatihan)'),
      ]);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'ref_pelatihan_kolaborator.nama_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
        'profil_peserta.nik',
        'profil_peserta.nama',
        'peserta_pelatihan_kolaborasi.status_absensi',
        'ref_skpd.nama as skpd',
      ]);

      $map = $query->get()->map(function ($row) {
        return [
          'Nama Pelatihan' => "" . $row->nama_pelatihan . " ",
          'Tanggal Pelatihan Mulai' => $row->tanggal_pelatihan ? Carbon::parse($row->tanggal_pelatihan)->format('d-m-Y') : '',
          'Tanggal Pelatihan Selesai' => $row->tanggal_pelatihan_selesai ? Carbon::parse($row->tanggal_pelatihan_selesai)->format('d-m-Y') : '',
          'NIK' => $row->nik,
          'Nama Perserta' => $row->nama,
          'Status Absen Peserta' => $row->status_absensi,
          'Nama Pendamping' => $row->nama_pendamping,
          'Nama Kasatpel' => $row->nama_kasatpel,
          'SKPD' => $row->skpd,
          'KOLABORATOR' => $row->kolaborator,
          'Lokasi Pelatihan' => $row->lokasi_pelatihan,
        ];
      });

      return $requestSearchQuery->fastExport($map, 'peserta');
    }

    $query = $this->repos->select([
      'ref_pelatihan_kolaborator.id',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.lokasi_pelatihan) lokasi_pelatihan'),
      config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.keterangan_pelatihan) keterangan_pelatihan'),
      'ref_pelatihan_kolaborator.tanggal_pelatihan',
      'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
      'ref_pelatihan_kolaborator.jumlah_kuota',
      'ref_pelatihan_kolaborator.created_by',
      'profil_admin.nama',
      'ref_pelatihan_kolaborator.nama_penyelenggara',
      // 'ref_pelatihan_kolaborator.created_at'
    ])
      ->leftJoin('profil_admin', 'profil_admin.nrk', '=', 'ref_pelatihan_kolaborator.created_by')
      ->leftjoin('ref_skpd', 'ref_skpd.kode', '=', 'profil_admin.kode_skpd')
      ->leftjoin('ref_penyelenggara', 'ref_penyelenggara.nama_penyelenggara', '=', 'ref_pelatihan_kolaborator.nama_penyelenggara');

    if (!empty($skpd_id)) {
      $skpd = Skpd::find($skpd_id);
      $skpd_ids = $this->mappingSkpd($skpd->kode);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }

    if ($request->year) {
      // $request->year
      $query = $query->whereYear('ref_pelatihan_kolaborator.created_at', $request->year);
    }

    $query = $query->groupBy([
      'ref_pelatihan_kolaborator.id',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.lokasi_pelatihan)'),
      config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.keterangan_pelatihan)'),
      'ref_pelatihan_kolaborator.tanggal_pelatihan',
      'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
      'ref_pelatihan_kolaborator.jumlah_kuota',
      'ref_pelatihan_kolaborator.created_by',
      'profil_admin.nama',
      'ref_pelatihan_kolaborator.nama_penyelenggara',
      'ref_pelatihan_kolaborator.created_at',
    ]);

    $cache_key = PltKolaborator::CACHE_TAG . '-search-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PltKolaborator::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
        'ref_pelatihan_kolaborator.nama_pelatihan',
        'ref_pelatihan_kolaborator.lokasi_pelatihan',
        'ref_pelatihan_kolaborator.keterangan_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
        'ref_pelatihan_kolaborator.jumlah_kuota',
        'ref_pelatihan_kolaborator.created_by',
        'profil_admin.nama',
        'ref_penyelenggara.nama_penyelenggara',
      ]);

      return $requestSearchQuery->result([]);
    });
    return $data;
  }

  public function searchWithKsbb(Request $request)
  {
    $date = \Carbon\Carbon::now();
    $today = $date->format('Y-m-d H:i:s');
    $request->merge(['ref_today' => $today]);
    $cache_key = 'fp-pltkolab-onlyksbb-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PltKolaborator::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $today) {
      $query = PltKolaborator::select([
        'ref_pelatihan_kolaborator.id',
        'ref_pelatihan_kolaborator.nama_pelatihan',
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.lokasi_pelatihan) lokasi_pelatihan'),
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.keterangan_pelatihan) keterangan_pelatihan'),
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
        'ref_pelatihan_kolaborator.jumlah_kuota',
        'ref_pelatihan_kolaborator.created_by',
        'ref_pelatihan_kolaborator.nama_penyelenggara',
        'ref_pelatihan_kolaborator.is_pelatihan_ksbb',
      ])
        ->leftjoin('pelatihan_kolaborator_details', 'pelatihan_kolaborator_details.pelatihan_kolaborator_id', '=', 'ref_pelatihan_kolaborator.id')
        ->with('pelatihanKolaboratorDetails')
        ->where(function ($kolaborator) use ($today) {
          $kolaborator
            ->whereDate('tanggal_pelatihan', '>', $today)
            ->where(function ($q) {
              $q->where('is_pelatihan_ksbb', 0)
                ->whereHas('media', function ($media) {
                  $media->where('collection_name', 'Poster Pelatihan Kolaborator');
                });
            })
            ->orWhere(function ($ksbb) use ($today) {
              $ksbb->whereDate('tanggal_pelatihan', '>', $today)
                ->where('is_pelatihan_ksbb', 1);
            })
            ->whereNotNull('pelatihan_kolaborator_details.phone')
            ->whereNotNull('pelatihan_kolaborator_details.url_address');
        })
        ->orderBy('tanggal_pelatihan', 'asc')
        ->groupBy([
          'ref_pelatihan_kolaborator.id',
          'ref_pelatihan_kolaborator.nama_pelatihan',
          config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.lokasi_pelatihan)'),
          config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.keterangan_pelatihan)'),
          'ref_pelatihan_kolaborator.tanggal_pelatihan',
          'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
          'ref_pelatihan_kolaborator.jumlah_kuota',
          'ref_pelatihan_kolaborator.created_by',
          'ref_pelatihan_kolaborator.created_at',
          'ref_pelatihan_kolaborator.nama_penyelenggara',
          'ref_pelatihan_kolaborator.is_pelatihan_ksbb',
        ]);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'ref_pelatihan_kolaborator.nama_pelatihan',
        // 'ref_pelatihan_kolaborator.lokasi_pelatihan',  //tidak bisa search clob column
        // 'ref_pelatihan_kolaborator.keterangan_pelatihan', //tidak bisa search clob column
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        'ref_pelatihan_kolaborator.jumlah_kuota',
        'ref_pelatihan_kolaborator.created_by',
      ]);

      return PelatihanKolaborasiMinResource::collection($requestSearchQuery->result());
    });

    return $data;
  }

  //frontend
  public function searchIdxExceptKsbb(Request $request)
  {
    if ($request->has('column') && $request->column == 'created_at') {
      $request->merge(['column' => 'ref_pelatihan_kolaborator.created_at']);
    }
    $dateNow = \Carbon\Carbon::today()->toDateString();
    $refPelatihan = DB::table('ref_pelatihan')->select([
      'ref_pelatihan.id',
      'ref_pelatihan.nama as nama_pelatihan',
      \DB::raw('TO_CHAR(ref_pelatihan.lokasi) as lokasi_pelatihan'),
      config('database.default') == 'mysql' ? 'ref_pelatihan.keterangan' : \DB::raw('TO_CHAR(ref_pelatihan.keterangan) as keterangan_pelatihan'),
      'ref_pelatihan.berkas_mulai as tanggal_pelatihan',
      'ref_pelatihan.berkas_selesai as tanggal_pelatihan_selesai',
      'ref_pelatihan_angkatan.kuota as jumlah_kuota',
      'ref_pelatihan.skpd_id',
      ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->join('ref_pelatihan_angkatan','ref_pelatihan.id','=','ref_pelatihan_angkatan.pelatihan_id')
      ->whereDate("ref_pelatihan.berkas_mulai", ">=", config('database.default') == 'mysql' ? $dateNow : \DB::raw("TO_DATE('" . $dateNow . "','yyyy-mm-dd')"))
      ->orderBy('ref_pelatihan.berkas_mulai', 'asc');
    $query = $this->repos->select([
      'ref_pelatihan_kolaborator.id',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.lokasi_pelatihan) as lokasi_pelatihan'),
      config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.keterangan_pelatihan)'),
      'ref_pelatihan_kolaborator.tanggal_pelatihan',
      'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
      'ref_pelatihan_kolaborator.jumlah_kuota',
      'ref_pelatihan_kolaborator.skpd_id',
    ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
      ->with('pelatihanKolaboratorDetails', 'skpd')
      ->where('is_pelatihan_ksbb', 0)
      ->whereDate("tanggal_pelatihan", ">=", config('database.default') == 'mysql' ? $dateNow : \DB::raw("TO_DATE('" . $dateNow . "','yyyy-mm-dd')")) 
      ->orderby('tanggal_pelatihan', 'asc')
      ->unionAll($refPelatihan)->get();
      
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_pelatihan_kolaborator.nama_pelatihan',
      'ref_pelatihan_kolaborator.lokasi_pelatihan',
      'ref_pelatihan_kolaborator.keterangan_pelatihan',
      'ref_pelatihan_kolaborator.tanggal_pelatihan',
      'ref_pelatihan_kolaborator.jumlah_kuota',
      'ref_pelatihan_kolaborator.created_by',
    ]);

    return PelatihanKolaborasiInfoResource::collection($requestSearchQuery->result([]));
  }

  public function searchExceptKsbb(Request $request)
  {
    if ($request->has('column') && $request->column == 'created_at') {
      $request->merge(['column' => 'ref_pelatihan_kolaborator.created_at']);
    }
    $dateNow = \Carbon\Carbon::today()->toDateString();
    $peserta_id = optional(auth()->user()->profil)->id;
    $skpd_id =  $request->skpd_id;  //id skpd

    $query = $this->repos->select([
      'ref_pelatihan_kolaborator.id',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.lokasi_pelatihan)'),
      config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.keterangan_pelatihan)'),
      'ref_pelatihan_kolaborator.tanggal_pelatihan',
      'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
      'ref_pelatihan_kolaborator.jumlah_kuota',
      'ref_pelatihan_kolaborator.created_by',
      'ref_pelatihan_kolaborator.nama_penyelenggara',
      'ref_pelatihan_kolaborator.is_pelatihan_ksbb',
      'ref_pelatihan_kolaborator.skpd_id',
    ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
      ->with('pelatihanKolaboratorDetails', 'skpd')
      ->where('is_pelatihan_ksbb', 0)
      ->when($skpd_id, function ($query, $skpd_id) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        return $query->whereIn('ref_skpd.id', $skpd_ids);
      })
      ->whereDate("tanggal_pelatihan", ">=", config('database.default') == 'mysql' ? $dateNow : \DB::raw("TO_DATE('" . $dateNow . "','yyyy-mm-dd')"))
      ->groupBy([
        'ref_pelatihan_kolaborator.id',
        'ref_pelatihan_kolaborator.nama_pelatihan',
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.lokasi_pelatihan)'),
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(ref_pelatihan_kolaborator.keterangan_pelatihan)'),
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
        'ref_pelatihan_kolaborator.jumlah_kuota',
        'ref_pelatihan_kolaborator.created_by',
        'ref_pelatihan_kolaborator.nama_penyelenggara',
        'ref_pelatihan_kolaborator.is_pelatihan_ksbb',
        'ref_pelatihan_kolaborator.skpd_id',
        'ref_pelatihan_kolaborator.created_at',
        ]);

    $query = $query->whereNotIn('ref_pelatihan_kolaborator.id', function ($q) use ($peserta_id) {
      $q->select('pelatihan_kolab_id')->from('peserta_pelatihan_kolaborasi')->where('peserta_id', $peserta_id);
    });

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_pelatihan_kolaborator.nama_pelatihan',
      'ref_pelatihan_kolaborator.lokasi_pelatihan',
      'ref_pelatihan_kolaborator.keterangan_pelatihan',
      'ref_pelatihan_kolaborator.tanggal_pelatihan',
      'ref_pelatihan_kolaborator.jumlah_kuota',
      'ref_pelatihan_kolaborator.created_by',
    ]);

    return $requestSearchQuery->result([]);
  }

  // public function searchAPBD(Request $request) {
  //   return ;
  // }

  /**
   * @param PltKolaborator
   *
   * @return PltKolaborator
   */
  public function show($pltkolaborator, Request $request)
  {
    $pltkolaborator = PltKolaborator::findBySlugOrFail($pltkolaborator);

    $check = PltKolaborator::where('id', $pltkolaborator->id)
      ->with('pelatihanKolaboratorDetails')
      ->first();

    if ($check->pelatihanKolaboratorDetails == null) {
      $request->merge([
        'url_address' => $request->link_pendaftaran,
        'phone' => $request->phone
      ]);
      $this->repos->save($pltkolaborator, $request->input());

      return $pltkolaborator;
    } else {
      return $pltkolaborator;
    }
  }

  /**
   * @param StorePltKolaborator Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Referensi SKPD');
    $request->merge([
      'url_address' => $request->link_pendaftaran,
      'phone' => $request->phone,
      'jenis_usaha_id' => $request->jenis_usaha['id'],
    ]);

    $pltkolaborator = $this->repos->make(
      $request->only(
        'nama_penyelenggara',
        'nama_pelatihan',
        'jenis_usaha_id',
        'lokasi_pelatihan',
        'keterangan_pelatihan',
        'tanggal_pelatihan',
        'tanggal_pelatihan_selesai',
        'jumlah_kuota',
        'created_by',
        'skpd_id'
      )
    );

    $data = $this->repos->save($pltkolaborator, $request->input(), $request->file('poster_image'));

    return $this->redirectResponse($request, 'Pelatihan Kolaborator berhasil disimpan.', 'success', $data);
  }

  public function storeKsbb(Request $request)
  {
    $request->validate([
      'nama_pelatihan' => 'required',
      'lokasi_pelatihan' => 'required',
      'keterangan_pelatihan' => 'required',
      'tanggal_pelatihan' => 'required',
      'jumlah_kuota' => 'required',
      'is_pelatihan_ksbb' => 'required',
      'tanggal_pelatihan_selesai' => 'required',
      'id_pelatihan_ksbb' => 'required',
      'code' => 'required',
      'type' => 'required',
      'wilayah' => 'required',
      'location_detail' => 'required',
      'package_category' => 'required',
      'package_content' => 'required',
      'nama_penanggung_jawab' => 'required', //pic
      'email' => 'required',
      'phone' => 'required',
      'instance' => 'required',
      'mitra_kolaborator' => 'required', //pic2_name
      'pelaksanaan_pelatihan' => 'required',
      'url_address' => 'required',
      'status' => 'required',
      'poster' => 'required',
      'document' => 'required',
      'create_pelatihan_at' => 'required',
    ]);

    $request->merge([
      'is_pelatihan_ksbb' => (int) $request->is_pelatihan_ksbb,
      'lokasi_pelatihan' => $request->lokasi_pelatihan
    ]);

    $pltkolaborator = $this->repos->make(
      $request->only(
        'nama_penyelenggara',
        'nama_pelatihan',
        'lokasi_pelatihan',
        'keterangan_pelatihan',
        'tanggal_pelatihan',
        'jumlah_kuota',
        'created_by',
        'skpd_id',
        'is_pelatihan_ksbb',
        'tanggal_pelatihan_selesai',
        'id_skpd',
        'ket_referensi',
        'desc_pelatihan'
      )
    );

    $this->repos->saveKsbb($pltkolaborator, $request->input());

    return $this->redirectResponse($request, 'Pelatihan Kolaborator berhasil disimpan.', 'success', $request->input());
  }

  /**
   * @param PltKolaborator
   * @param UpdatePltKolaborator Request
   *
   * @return mixed
   */
  public function update($pltkolaborator, Request $request)
  {
    $this->authorize('Manage Referensi SKPD');
    $pltkolaborator = PltKolaborator::findBySlugOrFail($pltkolaborator);
    $request->merge([
      'url_address' => $request->link_pendaftaran,
      'phone' => $request->phone,
      'jenis_usaha_id' => $request->jenis_usaha['id'],
    ]);

    $pltkolaborator->fill(
      $request->only(
        'nama_penyelenggara',
        'nama_pelatihan',
        'lokasi_pelatihan',
        'keterangan_pelatihan',
        'tanggal_pelatihan',
        'tanggal_pelatihan_selesai',
        'jumlah_kuota',
        'jenis_usaha_id',
        'created_at'
      )
    );

    // PltKolaboratorDetails::where('pelatihan_kolaborator_id', $pltkolaborator->id)->update($variable);
    // dd($pltkolaboratos->id);

    $data = $this->repos->ubah($pltkolaborator, $request->input(), $request->file('poster_image'));

    return $this->redirectResponse($request, 'Pelatihan Kolaborator berhasil diUbah.', 'success', $data);
  }

  /**
   * @param PltKolaborator
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($pltkolaborator, Request $request)
  {
    $this->authorize('Manage Referensi SKPD');
    $pltkolaborator = PltKolaborator::findBySlugOrFail($pltkolaborator);

    $check_pltkolab = PesertaPltKolaborator::where(['pelatihan_kolab_id' => $pltkolaborator->id])->get();
    if ($check_pltkolab) {
      $check_pelatihan_kolab_id = $check_pltkolab->toArray();
      if ($check_pelatihan_kolab_id) {
        return $this->redirectResponse($request, 'Pelatihan Kolaborasi Tidak Bisa Dihapus Karena Sudah Ada Peserta Yang Mengikuti Pelatihan Tersebut', 'error');
      } else {

        $pltkolab = $this->repos->destroy($pltkolaborator);
        if ($pltkolab) {
          $pltkolab = PltKolaboratorDetails::where('pelatihan_kolaborator_id', $pltkolaborator->id)->delete();
        }

        return $this->redirectResponse($request, 'Pelatihan Kolaborator telah dihapus!');
      }
    }
  }

  /**
   * @param \Illuminate\Http\Request $request
   *
   * @return array|\Illuminate\Http\RedirectResponse
   */
  public function batchAction(Request $request)
  {
    $action = $request->get('action');
    $id = $request->get('id');

    switch ($action) {
      case 'destroy':
        $this->authorize('Manage Referensi SKPD');

        $this->repos->batchDestroy($id);

        return $this->redirectResponse($request, 'Pelatihan Kolaborator terpilih telah dihapus!');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }


  public function search_penyelenggara(Request $request)
  {
    $cari = \DB::table('ref_penyelenggara')->where('id', '!=', 99);
    // if ($request->search) {
    //   $cari = $cari->where('nama_penyelenggara', $request->search);
    // }

    if ($request->search) {
      $request->search = explode(',', $request->search);
      $cari = $cari->whereIn('id', $request->search);
    }
    return [
      'items' => $cari->get(),
    ];
  }

  public function list_peserta(Request $request)
  {
    $get_id = PltKolaborator::findBySlug($request->slug);

    $query = PesertaPltKolaborator::select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.ponsel',
      'profil_peserta.jenis_kelamin',
      'profil_peserta.alamat',
      'peserta_pelatihan_kolaborasi.status_validasi',
      'peserta_pelatihan_kolaborasi.status_absensi'
    ])
      ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan_kolaborasi.peserta_id')
      ->where('ref_pelatihan_kolaborator.id', $get_id->id)
      ->where(function ($q) {
        $q->whereNull('peserta_pelatihan_kolaborasi.status_validasi')
          ->orWhere('peserta_pelatihan_kolaborasi.status_validasi', '=', 1)
          ->orWhere('peserta_pelatihan_kolaborasi.status_validasi', '=', 2);
      });

    // ->whereNull('peserta_pelatihan_kolaborasi.status_validasi')
    // ->orWhere('peserta_pelatihan_kolaborasi.status_validasi', '=', 1);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'profil_peserta.nik',
      'profil_peserta.nama'
    ]);

    return $requestSearchQuery->result(
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.ponsel',
      'profil_peserta.jenis_kelamin',
      'profil_peserta.alamat',
      'peserta_pelatihan_kolaborasi.status_validasi',
      'peserta_pelatihan_kolaborasi.status_absensi'
    );
  }

  public function show_pelatihan($slug)
  {
    $pltkolab = PltKolaborator::findBySlugOrFail($slug);
    return $pltkolab;
  }

  public function detail($slug)
  {
    $find = PltKolaborator::findBySlug($slug);
    $ksbb = $find ? PltKolaborator::where('id', $find->id)
      ->with('pelatihanKolaboratorDetails')
      ->first() : null;

    // return $ksbb->getPelatihan($slug);
    if ($ksbb) {
      $detail = $ksbb->pelatihanKolaboratorDetails;

      return [
        'status' => 'success',
        'data' => [
          'nama_pelatihan' => $ksbb->nama_pelatihan,
          'code' => $detail->code,
          'type' => $detail->type,
          'wilayah' => $detail->wilayah,
          'location_detail' => $detail->location_detail,
          'amount' => $ksbb->jumlah_kuota,
          'package_category' => $detail->package_category,
          'package_content' => $detail->package_content,
          'date_start' => $ksbb->tanggal_pelatihan,
          'date_end' => $ksbb->tanggal_pelatihan_selesai,
          'poster' => $detail->poster,
          'nama_penanggung_jawab' => $detail->nama_penanggung_jawab,
          'mitra_kolaborator' => $detail->mitra_kolaborator,
          'email' => $detail->email,
          'phone' => $detail->phone,
          'instance' => $detail->instance,
          'pelaksanaan_pelatihan' => $detail->pelaksanaan_pelatihan,
          'url_address' => $detail->url_address,
          'is_pelatihan_ksbb' => $ksbb->is_pelatihan_ksbb,
          'original_image' => $ksbb->original_image,
        ]
      ];
    } else {
      return [
        'status' => 'error',
        'message' => 'Pelatihan tidak ditemukan',
        'data' => null
      ];
    }
  }
}
