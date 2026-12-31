<?php

namespace App\Http\Controllers\Backend\Kurasi;

use App\Models\Kurasi;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\KriteriaKurasi;
use App\Models\ProfilKasatpel;
use App\Models\PenilaianKurasi;
use App\Models\PesertaIndikator;
use Illuminate\Support\Facades\DB;
use App\Utils\RequestSearchQueryOracle;
use App\Http\Resources\KurasiInfoResource;
use App\Http\Resources\PesertaIndex2Resource;
use App\Http\Resources\KriteriaKurasiResources;
use App\Repositories\Contracts\KurasiRepository;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\KasatpelKurasiOptionsResource;
use App\Models\PesertaKurasi;
use App\Models\PesertaKurasiDetail;
use App\Models\UserReaktivasi;
use App\Models\UsersQris;
use App\Models\V2\ProfilUsaha;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class KurasiController extends BackendController
{
  /**
   * @var KurasiRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param KurasiRepository $repo
   */
  public function __construct(KurasiRepository $repo)
  {
    $this->repo = $repo;
  }

  public function listPesertaPunyaUsaha(Request $request)
  {
    $profil = auth()->user()->profil;

    $query = ProfilPeserta::select([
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
    ])
    //hanya tampilkan yg sudah reaktivasi
    ->join('users_reaktivasi', function ($join) {
      $join->on('users_reaktivasi.nik', '=', 'profil_peserta.nik')
      ->where('aktivasi_whatsapp', 1);
    })
    ->join('users', 'users.username', '=', 'profil_peserta.nik')
    ->whereHas('users.UserprofilUsaha.produk', function ($q) {
      $q->whereHas('foto', function ($q) {
        $q->where('verifikasi', 1);
      });
    })
    ->whereHas('users.qris', function ($q) {
      $q->where('verified', 1);
    });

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
  }

  /**
   * Search Kasi Or Pendamping Dinas.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function getKasiOrPendamping(Request $request) {
    $date = \Carbon\Carbon::now();
    $year = $date->format('Y');
    $skpd = optional(auth()->user()->profil)->skpd;
    $kode_skpd = optional($skpd)->kode;
    $query = ProfilKasatpel::query()
      ->select([
        'profil_kasatpel.id',
        'profil_kasatpel.nrk',
        'profil_kasatpel.nama',
        'profil_kasatpel.alamat',
        'profil_kasatpel.email',
        'profil_kasatpel.ponsel',
        'profil_kasatpel.kode_skpd',
        'profil_kasatpel.active',
        'profil_kasatpel.is_tugas'
      ])
      ->join('ref_skpd', function ($join) use ($year) {
        $join->on('ref_skpd.kode', '=', 'profil_kasatpel.kode_skpd')
        ->where('ref_skpd.tahun_aktif', $year);
      })
      ->where('profil_kasatpel.active', 1)
      ->where(DB::raw('TRIM(profil_kasatpel.is_tugas)'), $request->tugas_code);

    if (auth()->user()->isAdminSkpd()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $request->merge(['req_skpd' => $skpd_ids]);
      $query = $query->whereIn('ref_skpd.id', $skpd_ids);
    }

    return [
      'items' => KasatpelKurasiOptionsResource::collection($query->get()),
    ];
  }

  /**
   * Get Jenis Usaha.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function getJenisUsaha(Request $request)
  {
    $search = $request->search;
    $table = \DB::table('jenis_usaha_kbli');
    $query = $table->select([
      'jenis_usaha_kbli.id',
      'jenis_usaha_kbli.jenis_usaha as nama',
      'jenis_usaha_kbli.rincian as description',
    ])
    ->when($search, function ($query, $search) {
      return $query->where(function ($q) use ($search) {
        $q->whereRaw("UPPER(jenis_usaha_kbli.rincian) like '%" . strtoupper($search) . "%'")
        ->orWhereRaw("UPPER(jenis_usaha_kbli.jenis_usaha) like '%" . strtoupper($search) . "%'");
      });
    })
    ->get();

    return $query->map(function($item){
      return [
        'id' => $item->id,
        'nama' => Str::title($item->nama),
      ];
    });
  }

  /**
   * Search list kurasi.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function search(Request $request)
  {
    if ($request->has('column')) {
      $column = $request->get('column');
      $search = ($column == 'nama_skpd') ? 'ref_skpd.nama' : $column;
      $search = ($column == 'dibuat') ? 'profil_admin.nama' : $column;
      $request->merge(['column' => $search]);
    }
    $date = \Carbon\Carbon::now();
    $dateOnly = $date->format('Y-m-d');
    $year = $date->format('Y');

    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
      $is_skpd = $skpd->is_skpd;
      $is_active = $skpd->active;
    }
    $kode_lama = array_map(function ($s) {
      return trim($s);
    }, explode(",", optional($skpd)->kode_lama));

    $query = $this->repo
      ->select([
        'ref_kurasi.id',
        'ref_kurasi.nama_kurasi',
        'ref_kurasi.penyelenggara',
        config('database.default') == 'mysql' ? 'ref_kurasi.deskripsi' : \DB::raw('TO_CHAR(ref_kurasi.deskripsi) deskripsi'),
        'ref_kurasi.jenis_usaha_id',
        'ref_kurasi.jadwal_pendaftaran_mulai',
        'ref_kurasi.jadwal_pendaftaran_selesai',
        'ref_kurasi.jadwal_pelaksanaan_mulai',
        'ref_kurasi.jadwal_pelaksanaan_selesai',
        'ref_kurasi.lokasi',
        'ref_kurasi.penanggung_jawab',
        'ref_kurasi.phone_penanggung_jawab',
        'ref_kurasi.kasatpel_id',
        'ref_kurasi.pendamping_id',
        'ref_kurasi.created_by',
        'ref_kurasi.created_at',
        'ref_kurasi.jenis_kurasi',
        'ref_kurasi.active'
      ])
      ->join('profil_admin', 'profil_admin.id', '=', 'ref_kurasi.created_by')
      ->join('ref_skpd', function ($join) use ($year) {
        $join->on('ref_skpd.kode', '=', 'profil_admin.kode_skpd');
      });

    if (!empty($kode_skpd)) {
      // $skpd_ids = $this->mappingSkpd($kode_skpd);
      // if (!auth()->user()->isAdminUmkm()) {
      //   $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      //   $request->merge(['req_skpd_ids' => $skpd_ids]);
      //   $query = $query->whereIn('ref_kurasi.penyelenggara', $skpd_ids);
      // }

      // if kasi dinas
      if(optional(auth()->user()->profil)->is_tugas == 1) {
        $query = $query->where('ref_kurasi.kasatpel_id', optional(auth()->user()->profil)->id);
      }
    }

    $query = $query->groupBy([
      'ref_kurasi.id',
      'ref_kurasi.nama_kurasi',
      'ref_kurasi.penyelenggara',
      config('database.default') == 'mysql' ? 'ref_kurasi.deskripsi' : \DB::raw('TO_CHAR(ref_kurasi.deskripsi)'),
      'ref_kurasi.jenis_usaha_id',
      'ref_kurasi.jadwal_pendaftaran_mulai',
      'ref_kurasi.jadwal_pendaftaran_selesai',
      'ref_kurasi.jadwal_pelaksanaan_mulai',
      'ref_kurasi.jadwal_pelaksanaan_selesai',
      'ref_kurasi.lokasi',
      'ref_kurasi.penanggung_jawab',
      'ref_kurasi.phone_penanggung_jawab',
      'ref_kurasi.kasatpel_id',
      'ref_kurasi.pendamping_id',
      'ref_kurasi.created_by',
      'ref_kurasi.created_at',
      'ref_kurasi.jenis_kurasi',
      'ref_kurasi.active'
    ]);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_kurasi.nama_kurasi',
      'ref_kurasi.lokasi',
      'ref_kurasi.pembiayaan',
      'ref_skpd.nama',
    ]);
    $result = $requestSearchQuery->result([]);
    return KurasiInfoResource::collection($result);
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Kurasi SKPD');
    $skpd = optional(auth()->user()->profil)->skpd;
    $id = optional(auth()->user()->profil)->id;

    $request->merge([
      'penyelenggara' => $request->penyelenggara_id,
      'jenis_usaha_id' => !empty($request->jenis_usaha_id) ? collect($request->jenis_usaha_id)->pluck('id')->implode(',') : $request->jenis_usaha_id,
      'kasatpel_id' => $request->kasatpel ? $request->kasatpel['id'] : $request->kasatpel,
      'pendamping_id' => $request->pendamping ? $request->pendamping['id'] : $request->pendamping,
      'created_by' => $id
    ]);

    if (empty(optional($skpd)->kode)) return $this->redirectResponse($request, 'Anda tidak mempunyai SKPD. Hanya admin SKPD yang dapat membuat event!', 'error');

    $request->merge(['kode_skpd' => optional($skpd)->kode]);
    $record = $this->repo->make(
      $request->only(
        'nama_kurasi',
        'penyelenggara',
        'deskripsi',
        'jenis_usaha_id',
        'jadwal_pendaftaran_mulai',
        'jadwal_pendaftaran_selesai',
        'jadwal_pelaksanaan_mulai',
        'jadwal_pelaksanaan_selesai',
        'lokasi',
        'penanggung_jawab',
        'phone_penanggung_jawab',
        'kasatpel_id',
        'pendamping_id',
        'created_by',
        'updated_by',
        'jenis_kurasi',
        'active'
      )
    );

    $result = $this->repo->save($record, $request->input(), $request->file('image_banner'));

    return $this->redirectResponse($request, 'Kurasi berhasil diinput.', 'success', $result);
  }

  /**
   * Display the specified resource.
   *
   * @param  slug  $slug
   * @return \Illuminate\Http\Response
   */
  public function show($slug)
  {
    $event = Kurasi::findBySlug($slug);
    return new KurasiInfoResource($event);
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update($kurasi, Request $request)
  {
    $this->authorize('Manage Kurasi SKPD');
    $id = optional(auth()->user()->profil)->id;

    $kurasi = Kurasi::findBySlug($kurasi);
    $request->merge([
      'penyelenggara' => $request->penyelenggara_id,
      'jenis_usaha_id' => !empty($request->jenis_usaha_id) ? collect($request->jenis_usaha_id)->pluck('id')->implode(',') : $request->jenis_usaha_id,
      'kasatpel_id' => $request->kasatpel ? $request->kasatpel['id'] : $request->kasatpel,
      'pendamping_id' => $request->pendamping ? $request->pendamping['id'] : $request->pendamping,
      'updated_by' => $id
    ]);

    $kurasi->fill(
      $request->only(
        'nama_kurasi',
        'penyelenggara',
        'deskripsi',
        'jenis_usaha_id',
        'jadwal_pendaftaran_mulai',
        'jadwal_pendaftaran_selesai',
        'jadwal_pelaksanaan_mulai',
        'jadwal_pelaksanaan_selesai',
        'lokasi',
        'penanggung_jawab',
        'phone_penanggung_jawab',
        'kasatpel_id',
        'pendamping_id',
        'updated_by',
        'jenis_kurasi',
        'active'
      )
    );

    $result = $this->repo->save($kurasi, $request->input(), $request->file('file_upload'), $request->file('image_banner'));

    return $this->redirectResponse($request, 'Kurasi berhasil diubah.', 'success', $result);
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  Event  $event
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function destroy($kurasi, Request $request)
  {
    $this->authorize('Manage Kurasi SKPD');

    try {
      $kurasi = Kurasi::findBySlug($kurasi);
      $this->repo->destroy($kurasi);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Kurasi tersebut tidak bisa dihapus!', 'error');
    }

    return $this->redirectResponse($request, 'Kurasi telah dihapus!');
  }

  /**
   * Get kriteria
   *
   */
  public function getKriteria(Request $request)
  {
    $kriteria = KriteriaKurasi::actives()->get();

    return KriteriaKurasiResources::collection($kriteria);
  }

  /**
   * Get PenilaianKurasi
   *
   */
  public function getPenilaianKurasi(Request $request)
  {
    // $result = PenilaianKurasi::actives()
    // ->when(!$request->has('food'), function($when){
    //   $when->whereNull('kategori');
    // })
    if ($request->food == 'food') {
      $result = PenilaianKurasi::where('active', 1);
    }else{
      $result = PenilaianKurasi::where('kategori', null)->where('active', 1);
    }
    $result = $result
    ->orderBy('show_order','ASC')
    ->get();
    
    return ['data' => $result];
  }

  /**
   * Get getKurasiRequirement
   *
   */
  public function getKurasiRequirement(Request $request)
  {
    $is_peserta = optional(auth()->user()->is_peserta);
    if($is_peserta) {
      $reaktivasi = UserReaktivasi::where('nik', auth()->user()->username)->where('aktivasi_whatsapp', 1)->count() > 0;
      $qris = UsersQris::where('user_id', auth()->user()->id)->where('verified', 1)->count() > 0;
      $profil_usaha = ProfilUsaha::where('user_id', auth()->user()->id)->where('verifikasi', 1)->count() > 0;
      $status = ($reaktivasi && $qris && $profil_usaha);

      return [
        'status' => $status,
        'data' => [
          [
            'nama' => 'Status Reaktivasi',
            'status' => $reaktivasi,
          ],
          [
            'nama' => 'Memiliki QRIS Terverifikasi',
            'status' => $qris,
          ],
          [
            'nama' => 'Profil Usaha dan Produk Terverifikasi',
            'status' => $profil_usaha,
          ],
        ]
      ];
    }

    return [
      'status' => false,
      'data' => []
    ];
  }

 public function getPenilaianKurasiPeserta(Request $request){
  $result = PenilaianKurasi::select([
    'nama',
    'field'
  ])->actives()
  ->orderBy('show_order','ASC')
  ->get();

  $resultss = [];
  $penilaian = $result->map(function($row, $key) use ($request){
    $data=[];
    $pertanyaan = $row->field;
    $nilai = PesertaKurasiDetail::select([
      $pertanyaan,
    ])->where('peserta_kurasi_id', $request->peserta_kurasi_id)->first();
    return [
      'nilai' => $nilai->$pertanyaan,
      'nama' => $row->nama
    ];
  });
    return $penilaian;
 }

 public function getPenilaianKurasiPesertaWawancara(Request $request){
  $result = PesertaKurasiDetail::select([
    'nilai_wawancara',
    'nilai_akhir'
  ])->where('peserta_kurasi_id', $request->peserta_kurasi_id)
  ->first();


    return $result;
 }



 public function listPesertaTerkurasi(Request $request, $kode_skpd = '')
 {
   if ($request->has('column')) {
     $column = $request->get('column');
     $search = ($column == 'nama_skpd') ? 'ref_skpd.nama' : $column;
     $search = ($column == 'dibuat') ? 'profil_admin.nama' : $column;
     $request->merge(['column' => $search]);
   }
   $date = \Carbon\Carbon::now();
   $dateOnly = $date->format('Y-m-d');
   $year = $date->format('Y');

   $skpd = optional(auth()->user()->profil)->skpd;
   if ($skpd) {
     $kode_skpd = $skpd->kode;
     $is_skpd = $skpd->is_skpd;
     $is_active = $skpd->active;
   }
   $kode_lama = array_map(function ($s) {
     return trim($s);
   }, explode(",", optional($skpd)->kode_lama));

   $query = $this->repo
     ->select([
       'ref_kurasi.id',
       'ref_kurasi.nama_kurasi',
       'ref_kurasi.penyelenggara',
       config('database.default') == 'mysql' ? 'ref_kurasi.deskripsi' : \DB::raw('TO_CHAR(ref_kurasi.deskripsi) deskripsi'),
       'ref_kurasi.jenis_usaha_id',
       'ref_kurasi.jadwal_pendaftaran_mulai',
       'ref_kurasi.jadwal_pendaftaran_selesai',
       'ref_kurasi.jadwal_pelaksanaan_mulai',
       'ref_kurasi.jadwal_pelaksanaan_selesai',
       'ref_kurasi.lokasi',
       'ref_kurasi.penanggung_jawab',
       'ref_kurasi.phone_penanggung_jawab',
       'ref_kurasi.kasatpel_id',
       'ref_kurasi.pendamping_id',
       'ref_kurasi.created_by',
       'ref_kurasi.created_at',
       'ref_kurasi.jenis_kurasi',
       'ref_kurasi.active',
       \DB::raw('(
        SELECT
          count( qt.id )
        FROM
          PESERTA_KURASI_DETAIL qt
          JOIN PESERTA_KURASI pe ON qt.PESERTA_KURASI_ID = pe.ID
          JOIN REF_KURASI re ON pe.KURASI_ID = re.id
        WHERE
          qt.STATUS_KURASI = 5 and re.id = REF_KURASI.id
        ) as tes')
     ])
     ->join('profil_admin', 'profil_admin.id', '=', 'ref_kurasi.created_by')
     ->join('peserta_kurasi', 'ref_kurasi.id', '=', 'peserta_kurasi.kurasi_id')
      ->join('peserta_kurasi_detail', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')

     ->join('ref_skpd', function ($join) use ($year) {
       $join->on('ref_skpd.kode', '=', 'profil_admin.kode_skpd');
     });
    //  ->where('peserta_kurasi_detail.nilai_akhir', '!=', null);
   if (!empty($kode_skpd)) {
     // $skpd_ids = $this->mappingSkpd($kode_skpd);
     // if (!auth()->user()->isAdminUmkm()) {
     //   $query = $query->whereIn('ref_skpd.id', $skpd_ids);
     //   $request->merge(['req_skpd_ids' => $skpd_ids]);
     //   $query = $query->whereIn('ref_kurasi.penyelenggara', $skpd_ids);
     // }

     // if kasi dinas
     if(optional(auth()->user()->profil)->is_tugas == 1) {
       $query = $query->where('ref_kurasi.kasatpel_id', optional(auth()->user()->profil)->id);
     }
   }

   $query = $query->groupBy([
     'ref_kurasi.id',
     'ref_kurasi.nama_kurasi',
     'ref_kurasi.penyelenggara',
     config('database.default') == 'mysql' ? 'ref_kurasi.deskripsi' : \DB::raw('TO_CHAR(ref_kurasi.deskripsi)'),
     'ref_kurasi.jenis_usaha_id',
     'ref_kurasi.jadwal_pendaftaran_mulai',
     'ref_kurasi.jadwal_pendaftaran_selesai',
     'ref_kurasi.jadwal_pelaksanaan_mulai',
     'ref_kurasi.jadwal_pelaksanaan_selesai',
     'ref_kurasi.lokasi',
     'ref_kurasi.penanggung_jawab',
     'ref_kurasi.phone_penanggung_jawab',
     'ref_kurasi.kasatpel_id',
     'ref_kurasi.pendamping_id',
     'ref_kurasi.created_by',
     'ref_kurasi.created_at',
     'ref_kurasi.jenis_kurasi',
     'ref_kurasi.active'
   ]);
  //  return getQueries($query);
  //  die();

   $requestSearchQuery = new RequestSearchQuery($request, $query, [
     'ref_kurasi.nama_kurasi',
     'ref_kurasi.lokasi',
     'ref_kurasi.pembiayaan',
     'ref_skpd.nama',
   ]);
   $result = $requestSearchQuery->result([]);
   return KurasiInfoResource::collection($result);
 }

 public function keikutsertaanKurasi(Request $request, $kode_skpd = '')
 {
   if ($request->has('column')) {
     $column = $request->get('column');
     $search = ($column == 'nama_skpd') ? 'ref_skpd.nama' : $column;
     $search = ($column == 'dibuat') ? 'profil_admin.nama' : $column;
     $request->merge(['column' => $search]);
   }
   $date = \Carbon\Carbon::now();
   $dateOnly = $date->format('Y-m-d');
   $year = $date->format('Y');

   $skpd = optional(auth()->user()->profil)->skpd;
   if ($skpd) {
     $kode_skpd = $skpd->kode;
     $is_skpd = $skpd->is_skpd;
     $is_active = $skpd->active;
   }
   $kode_lama = array_map(function ($s) {
     return trim($s);
   }, explode(",", optional($skpd)->kode_lama));

   $query = $this->repo
     ->select([
       'ref_kurasi.id',
       'ref_kurasi.nama_kurasi',
       'ref_kurasi.penyelenggara',
       config('database.default') == 'mysql' ? 'ref_kurasi.deskripsi' : \DB::raw('TO_CHAR(ref_kurasi.deskripsi) deskripsi'),
       'ref_kurasi.jenis_usaha_id',
       'ref_kurasi.jadwal_pendaftaran_mulai',
       'ref_kurasi.jadwal_pendaftaran_selesai',
       'ref_kurasi.jadwal_pelaksanaan_mulai',
       'ref_kurasi.jadwal_pelaksanaan_selesai',
       'ref_kurasi.lokasi',
       'ref_kurasi.penanggung_jawab',
       'ref_kurasi.phone_penanggung_jawab',
       'ref_kurasi.kasatpel_id',
       'ref_kurasi.pendamping_id',
       'ref_kurasi.created_by',
       'ref_kurasi.created_at',
       'ref_kurasi.jenis_kurasi',
       'ref_kurasi.active',
       \DB::raw('(
        SELECT
          count( qt.id )
        FROM
          PESERTA_KURASI_DETAIL qt
          JOIN PESERTA_KURASI pe ON qt.PESERTA_KURASI_ID = pe.ID
          JOIN REF_KURASI re ON pe.KURASI_ID = re.id
        WHERE
          qt.STATUS_KURASI = 5 and re.id = REF_KURASI.id
        ) as tes'),
       \DB::raw('(
        SELECT
          count( qt.id )
        FROM
          PESERTA_KURASI_DETAIL qt
          JOIN PESERTA_KURASI pe ON qt.PESERTA_KURASI_ID = pe.ID
          JOIN REF_KURASI re ON pe.KURASI_ID = re.id
        WHERE
          qt.STATUS_KURASI = 0 and re.id = REF_KURASI.id
        ) as jumlah_pendamping'),
        \DB::raw('(
          SELECT
            count( qt.id )
          FROM
            PESERTA_KURASI_DETAIL qt
            JOIN PESERTA_KURASI pe ON qt.PESERTA_KURASI_ID = pe.ID
            JOIN REF_KURASI re ON pe.KURASI_ID = re.id
          WHERE
            qt.STATUS_KURASI = 0 and re.id = REF_KURASI.id
          ) as jumlah_terdaftar'),
          \DB::raw('(
            SELECT
              count( qt.id )
            FROM
              PESERTA_KURASI_DETAIL qt
              JOIN PESERTA_KURASI pe ON qt.PESERTA_KURASI_ID = pe.ID
              JOIN REF_KURASI re ON pe.KURASI_ID = re.id
            WHERE
              qt.STATUS_KURASI = 1 and re.id = REF_KURASI.id
            ) as jumlah_kasatpel_kecamatan'),
            \DB::raw('(
              SELECT
                count( qt.id )
              FROM
                PESERTA_KURASI_DETAIL qt
                JOIN PESERTA_KURASI pe ON qt.PESERTA_KURASI_ID = pe.ID
                JOIN REF_KURASI re ON pe.KURASI_ID = re.id
              WHERE
                qt.STATUS_KURASI = 7 and re.id = REF_KURASI.id
              ) as jumlah_sudin'),
              \DB::raw('(
                SELECT
                  count( qt.id )
                FROM
                  PESERTA_KURASI_DETAIL qt
                  JOIN PESERTA_KURASI pe ON qt.PESERTA_KURASI_ID = pe.ID
                  JOIN REF_KURASI re ON pe.KURASI_ID = re.id
                WHERE
                  qt.STATUS_KURASI = 3 and re.id = REF_KURASI.id
                ) as jumlah_dinas')
     ])
     ->join('profil_admin', 'profil_admin.id', '=', 'ref_kurasi.created_by')
     ->join('peserta_kurasi', 'ref_kurasi.id', '=', 'peserta_kurasi.kurasi_id')
      ->join('peserta_kurasi_detail', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')

     ->join('ref_skpd', function ($join) use ($year) {
       $join->on('ref_skpd.kode', '=', 'profil_admin.kode_skpd');
     });
    //  ->where('peserta_kurasi_detail.nilai_akhir', '!=', null);
   if (!empty($kode_skpd)) {
     // $skpd_ids = $this->mappingSkpd($kode_skpd);
     // if (!auth()->user()->isAdminUmkm()) {
     //   $query = $query->whereIn('ref_skpd.id', $skpd_ids);
     //   $request->merge(['req_skpd_ids' => $skpd_ids]);
     //   $query = $query->whereIn('ref_kurasi.penyelenggara', $skpd_ids);
     // }

     // if kasi dinas
     if(optional(auth()->user()->profil)->is_tugas == 1) {
       $query = $query->where('ref_kurasi.kasatpel_id', optional(auth()->user()->profil)->id);
     }
   }

   $query = $query->groupBy([
     'ref_kurasi.id',
     'ref_kurasi.nama_kurasi',
     'ref_kurasi.penyelenggara',
     config('database.default') == 'mysql' ? 'ref_kurasi.deskripsi' : \DB::raw('TO_CHAR(ref_kurasi.deskripsi)'),
     'ref_kurasi.jenis_usaha_id',
     'ref_kurasi.jadwal_pendaftaran_mulai',
     'ref_kurasi.jadwal_pendaftaran_selesai',
     'ref_kurasi.jadwal_pelaksanaan_mulai',
     'ref_kurasi.jadwal_pelaksanaan_selesai',
     'ref_kurasi.lokasi',
     'ref_kurasi.penanggung_jawab',
     'ref_kurasi.phone_penanggung_jawab',
     'ref_kurasi.kasatpel_id',
     'ref_kurasi.pendamping_id',
     'ref_kurasi.created_by',
     'ref_kurasi.created_at',
     'ref_kurasi.jenis_kurasi',
     'ref_kurasi.active'
   ]);
  //  return getQueries($query);
  //  die();

   $requestSearchQuery = new RequestSearchQuery($request, $query, [
     'ref_kurasi.nama_kurasi',
     'ref_kurasi.lokasi',
     'ref_kurasi.pembiayaan',
     'ref_skpd.nama',
   ]);
   $result = $requestSearchQuery->result([]);
   return KurasiInfoResource::collection($result);
 }


 public function daftarPesertaKurasi(Request $request, $kode_skpd = '')
 {
   if ($request->has('column')) {
     $column = $request->get('column');
     $search = ($column == 'nama_skpd') ? 'ref_skpd.nama' : $column;
     $search = ($column == 'dibuat') ? 'profil_admin.nama' : $column;
     $request->merge(['column' => $search]);
   }
   $date = \Carbon\Carbon::now();
   $dateOnly = $date->format('Y-m-d');
   $year = $date->format('Y');

   $skpd = optional(auth()->user()->profil)->skpd;
   if ($skpd) {
     $kode_skpd = $skpd->kode;
     $is_skpd = $skpd->is_skpd;
     $is_active = $skpd->active;
   }
   $kode_lama = array_map(function ($s) {
     return trim($s);
   }, explode(",", optional($skpd)->kode_lama));

   $query = $this->repo
     ->select([
       'ref_kurasi.id as id_peserta',
       'ref_kurasi.nama_kurasi',
       'ref_kurasi.penyelenggara',
       config('database.default') == 'mysql' ? 'ref_kurasi.deskripsi' : \DB::raw('TO_CHAR(ref_kurasi.deskripsi) deskripsi'),
       'ref_kurasi.jenis_usaha_id',
       'ref_kurasi.jadwal_pendaftaran_mulai',
       'ref_kurasi.jadwal_pendaftaran_selesai',
       'ref_kurasi.jadwal_pelaksanaan_mulai',
       'ref_kurasi.jadwal_pelaksanaan_selesai',
       'ref_kurasi.lokasi',
       'ref_kurasi.penanggung_jawab',
       'ref_kurasi.phone_penanggung_jawab',
       'ref_kurasi.kasatpel_id',
       'ref_kurasi.pendamping_id',
       'ref_kurasi.created_by',
       'ref_kurasi.created_at',
       'ref_kurasi.jenis_kurasi',
       'ref_kurasi.active',
       \DB::raw('(
        SELECT
          count( qt.id )
        FROM
          PESERTA_KURASI_DETAIL qt
          JOIN PESERTA_KURASI pe ON qt.PESERTA_KURASI_ID = pe.ID
          JOIN REF_KURASI re ON pe.KURASI_ID = re.id
        WHERE
          qt.STATUS_KURASI = 5 and re.id = REF_KURASI.id
        ) as tes'),
        'peserta_kurasi.id as id_peserta_kurasi',
      'peserta_kurasi.peserta_id',
      'peserta_kurasi.created_at as tgl_daftar',
      'peserta_kurasi.status',
      'profil_peserta.id as profil_id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.active as profil_active',
      'profil_peserta.kabupaten',
      'profil_peserta.kecamatan',
      'profil_peserta.kelurahan',
      'profil_peserta.ktp_jakarta',
      'profil_peserta.jenis_kelamin',
      'peserta_kurasi_detail.id as kurasi_detail_id',
      'peserta_kurasi_detail.kriteria_id',
      'peserta_kurasi_detail.status_kurasi',
      'produk_usaha.nama_produk'
     ])
     ->join('profil_admin', 'profil_admin.id', '=', 'ref_kurasi.created_by')
     ->join('peserta_kurasi', 'ref_kurasi.id', '=', 'peserta_kurasi.kurasi_id')
     ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id')
      ->join('peserta_kurasi_detail', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')
      ->join('produk_usaha', 'peserta_kurasi_detail.produk_id','=','produk_usaha.id')


     ->join('ref_skpd', function ($join) use ($year) {
       $join->on('ref_skpd.kode', '=', 'profil_admin.kode_skpd');
     });
    //  ->where('peserta_kurasi_detail.nilai_akhir', '!=', null);
   if (!empty($kode_skpd)) {
     // $skpd_ids = $this->mappingSkpd($kode_skpd);
     // if (!auth()->user()->isAdminUmkm()) {
     //   $query = $query->whereIn('ref_skpd.id', $skpd_ids);
     //   $request->merge(['req_skpd_ids' => $skpd_ids]);
     //   $query = $query->whereIn('ref_kurasi.penyelenggara', $skpd_ids);
     // }

     // if kasi dinas
     if(optional(auth()->user()->profil)->is_tugas == 1) {
       $query = $query->where('ref_kurasi.kasatpel_id', optional(auth()->user()->profil)->id);
     }
   }

   $query = $query->groupBy([
     'ref_kurasi.id',
     'ref_kurasi.nama_kurasi',
     'ref_kurasi.penyelenggara',
     config('database.default') == 'mysql' ? 'ref_kurasi.deskripsi' : \DB::raw('TO_CHAR(ref_kurasi.deskripsi)'),
     'ref_kurasi.jenis_usaha_id',
     'ref_kurasi.jadwal_pendaftaran_mulai',
     'ref_kurasi.jadwal_pendaftaran_selesai',
     'ref_kurasi.jadwal_pelaksanaan_mulai',
     'ref_kurasi.jadwal_pelaksanaan_selesai',
     'ref_kurasi.lokasi',
     'ref_kurasi.penanggung_jawab',
     'ref_kurasi.phone_penanggung_jawab',
     'ref_kurasi.kasatpel_id',
     'ref_kurasi.pendamping_id',
     'ref_kurasi.created_by',
     'ref_kurasi.created_at',
     'ref_kurasi.jenis_kurasi',
     'ref_kurasi.active',
     'peserta_kurasi.id',
      'peserta_kurasi.peserta_id',
      'peserta_kurasi.created_at',
      'peserta_kurasi.status',
      'profil_peserta.id',
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.email',
      'profil_peserta.ponsel',
      'profil_peserta.alamat',
      'profil_peserta.active',
      'profil_peserta.kabupaten',
      'profil_peserta.kecamatan',
      'profil_peserta.kelurahan',
      'profil_peserta.ktp_jakarta',
      'profil_peserta.jenis_kelamin',
      'peserta_kurasi_detail.id',
      'peserta_kurasi_detail.kriteria_id',
      'peserta_kurasi_detail.status_kurasi',
      'produk_usaha.nama_produk'
   ]);
  //  return getQueries($query);
  //  die();

   $requestSearchQuery = new RequestSearchQuery($request, $query, [
     'ref_kurasi.nama_kurasi',
     'ref_kurasi.lokasi',
     'ref_kurasi.pembiayaan',
     'ref_skpd.nama',
   ]);
   $result = $requestSearchQuery->result([]);
   return KurasiInfoResource::collection($result);
 }


}
