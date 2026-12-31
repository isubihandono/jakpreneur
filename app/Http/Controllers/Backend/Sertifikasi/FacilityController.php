<?php

namespace App\Http\Controllers\Backend\Sertifikasi;

use App\Http\Resources\RefPertanyaanFasilitasInfoResource;
use DB;
use App\Http\Resources\FacilityInfoResource;
use App\Models\Facility;
use App\Models\Fasilitas;
use App\Models\refPertanyaanFasilitas;
use App\Repositories\Contracts\FacilityRepository;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\SertifikasiInfoResource;
use App\Http\Resources\UserProfilUsahaResource;
use App\KetetapanHalalSertifikasi;
use App\Models\DetailPengajuanSertifikasiStatus;
use App\Models\DetailPertanyaan;
use App\Models\DetailProdukSertifikasi;
use App\Models\FatwaKomisiSertifikasi;
use App\Models\GeneralReferensi;
use App\Models\KetetapanHalalSertifikasi as ModelsKetetapanHalalSertifikasi;
use App\Models\LphSertifikasi;
use App\Models\MdCppob;
use App\Models\MdNie;
use App\Models\MdPnpb;
use App\Models\MdujiLab;
use App\Models\MediaDokumen;
use App\Models\PembayaranHaki;
use App\Models\PermohonanHaki;
use App\Models\PesertaIkm;
use App\Models\ProdukHalalPeserta;
use App\Models\ProfilAdminIkm;
use App\Models\ProfilPeserta;
use App\Models\Sertifikasi;
use App\Models\SertifikasiAngkatan;
use App\Models\SertifikatHaki;
use App\Models\SertifikatHalalPeserta;
use App\Models\SttdSertifikasi;
use App\Models\V2\ProfilUsaha;
use App\Services\WhatsappApi;
use App\Utils\RequestSearchQuery;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\MediaLibrary\Models\Media;

class FacilityController extends BackendController
{

  /**
   * The attributes for repository.
   *
   * @var FacilityRepository
   */
  protected $fasilitasiRepo ;

  /**
   * Create a new controller instance
   *
   * @param FacilityRepository $fasilitasiRepo
   */

  public function __construct(FacilityRepository $fasilitasiRepo)
  {
    $this->fasilitasiRepo = $fasilitasiRepo;
  }
  
  public function search(Request $request)
  {
    if ($request->has('column')) {
      $column = $request->get('column');
    }
    $date = Carbon::now();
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

    $query = $this->fasilitasiRepo
      ->select([
        'ref_fasilitas.id'
        ,
        'ref_fasilitas.nama_kegiatan'
        ,
        'ref_fasilitas.tahun'
        ,
        'ref_general.nama'
        ,
        'ref_fasilitas.description'
        ,
        'ref_fasilitas.jadwal_pendaftaran_mulai'
        ,
        'ref_fasilitas.jadwal_pendaftaran_selesai'
        ,
        'ref_fasilitas.created_at'
        ,
        'ref_fasilitas.active'
        ,
        'ref_fasilitas.is_validated'
        ,
        'ref_fasilitas.updated_at'
        ,
        'ref_fasilitas.jumlah_peserta as kuota'
      ])
      ->leftJoin('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')    
      ->whereRaw("to_char(ref_fasilitas.jadwal_pendaftaran_selesai, 'yyyy-mm-dd') >= '$dateOnly'");


    if ($request->has('status')) {
      $query = $query->where("ref_general.id", $request->status);
    }


    //$cache_key = Facility::CACHE_TAG . '-search-' . md5(json_encode($request->all()));
    //$cache_time = config('cache.timeout', 60 * 24 * 7);
    //$data = cache()->tags([Facility::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
    // $limit = $request->has('limit') ? $request->limit : 12;
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'ref_fasilitas.nama_kegiatan',
        'ref_general.nama',
        ]);
      $result = $requestSearchQuery->result([]);
      return FacilityInfoResource::collection($result);
    //});
    //return $data;
  }

  public function searchAngkatan(Request $request)
  {

    if ($request->has('column')) {
      $column = $request->get('column');
    }
    $date = Carbon::now();
    $dateOnly = $date->format('Y-m-d');
    $year = $date->format('Y');

    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      if($skpd->kode_baru == null || $skpd->kode_baru == ' ' || $skpd == ''){
        $kode_skpd = $skpd->kode;
      }else{
        $kode_skpd = $skpd->kode_baru;        
      }
      $is_skpd = $skpd->is_skpd;
      $is_active = $skpd->active;
    }
    $kode_lama = array_map(function ($s) {
      return trim($s);
    }, explode(",", optional($skpd)->kode_lama));

    $query = $this->fasilitasiRepo
      ->select([
        'ref_fasilitas.id'
        ,
        'ref_fasilitas.nama_kegiatan'
        ,
        'ref_general.nama'
        ,
        'ref_fasilitas.description'
        ,
        'ref_fasilitas.jadwal_pendaftaran_mulai'
        ,
        'ref_fasilitas.jadwal_pendaftaran_selesai'
        ,
        'ref_fasilitas.jumlah_peserta as kuota',
        \DB::raw('CASE WHEN ref_general.id = 492 THEN (SELECT count( id ) FROM ref_sertifikasi WHERE fasilitas_id = REF_FASILITAS.id)
        ELSE
          (SELECT count( id ) FROM ref_sertifikasi WHERE fasilitas_id = REF_FASILITAS.id AND verifikasi = 1)
      END AS kuota_terpakai')        
        ,
        'ref_fasilitas.created_at'
        ,
        'ref_fasilitas.active'
        ,
        'ref_fasilitas.is_validated'
        ,
        'ref_fasilitas.updated_at'
      ])
      ->leftJoin('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
      ->where('ref_fasilitas.created_by', $kode_skpd)
      ->where(\DB::raw("TO_CHAR(ref_fasilitas.jadwal_pendaftaran_selesai, 'yyyy-mm-dd')"), '>', $dateOnly);
    if ($request->has('status')) {
      $query = $query->where("ref_general.id", $request->status);
    }

    //$cache_key = Facility::CACHE_TAG . '-search-' . md5(json_encode($request->all()));
    //$cache_time = config('cache.timeout', 60 * 24 * 7);
    //$data = cache()->tags([Facility::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      // $limit = $request->has('limit') ? $request->limit : 12;
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'ref_fasilitas.nama_kegiatan',
        'ref_general.nama',
        ]);
      $result = $requestSearchQuery->result([]);
      return FacilityInfoResource::collection($result);
    //});
    //return $data;
  }

  public function jenisFasilitas(Request $request)
  {
    $search = $request->search;

    $table = \DB::table('ref_general');
    $query = $table->select([
      'ref_general.id',
      'ref_general.jenis_referensi',
      'ref_general.nama',
      'ref_general.code'
    ])->where('ref_general.jenis_referensi', 21)
    ->where('ref_general.active', 1)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_general.id) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(ref_general.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->get();

    return response()->json($query);
  }

  public function getYear(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $search = $request->search;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    $year = Carbon::now()->year;
    $year =[
      'id' => $year,
      'nama' => $year
    ];

    if ($search != null) {
      $year = [
        'id' => $search,
        'nama' => $search
      ];
    }

    return array($year);
  }

  public function storeRefPertanyaan(Request $request)
  {
    $date = Carbon::now();
    $year = $date->format('Y');
    $this->authorize('Manage Fasilitas');

    $data = $request->ref_pertanyaan;
    $all = [];
    try {
      DB::beginTransaction();
      foreach ($data as $key => $value) {

        $pilihan = !empty($value['pilihan']) ? collect($value['pilihan'])->pluck('jawaban')->implode(',') : '';
        // dd($value['pilihan']);
          // $merge = array_merge(
          //   $value,
          //   ['kategori' => $value['kategori']['id']],
          //   ['tahun' => $year],
          //   ['pilihan' => $pilihan],
          //   ['is_catatan' => 0],
          //   ['upload_file' => $value['upload_file']]
          // );
          // $all = $merge;
          // $result = refPertanyaanFasilitas::create($all);

          // ========================================== //
          $refPertanyaan = new refPertanyaanFasilitas();
          $refPertanyaan->kategori = $value['kategori']['id'];
          $refPertanyaan->tahun = $year;
          $refPertanyaan->pertanyaan = $value['pertanyaan'];
          $refPertanyaan->jenis_jawaban = $value['jenis_jawaban'];
          $refPertanyaan->pilihan = $pilihan;
          $refPertanyaan->created_at = Carbon::now();
          $refPertanyaan->is_upload = $value['upload_file'];
          $refPertanyaan->save();

      }
        DB::commit();

          $hasil = [
            'status' => 'success',
            'message' => 'Berhasil menyimpan pertanyaan'
          ];
        } catch (\Throwable $th) {
          Log::error($th->getMessage());
          DB::rollBack();
          $hasil = [
            'status' => 'error',
            'message' => 'Error gagal menyimpan pertanyaan',
          ];
        }
      return json_encode($hasil);
  }
  public function updateRefPertanyaan($facility, Request $request)
  {
    $this->authorize('Manage Fasilitas');
    $pertanyaan = refPertanyaanFasilitas::findBySlugOrFail($facility);
    $data = $request->ref_pertanyaan;
    $all = [];

    try {
      DB::beginTransaction();
      foreach ($data as $key => $value) {
        $pilihan = !empty($value['pilihan']) ? collect($value['pilihan'])->pluck('jawaban')->implode(',') : '';
        // dd($value['pilihan']);
          $merge = array_merge(
            $value,
            ['kategori' => $value['kategori']['id']],
            ['tahun' => $value['tahun']['nama']],
            ['pilihan' => $pilihan]
          );
          $all = $merge;

          $result = refPertanyaanFasilitas::where('id', $pertanyaan->id)->update([
            // 'kategori' => $all['kategori'],
            'tahun' => $all['tahun'],
            'pertanyaan' => $all['pertanyaan'],
            'jenis_jawaban' => $all['jenis_jawaban'],
            'pilihan' => $all['pilihan'],
          ]);
          // dd([
          //   'kategori' => $all['kategori'],
          //   'tahun' => $all['tahun'],
          //   'pertanyaan' => $all['pertanyaan'],
          //   'jenis_jawaban' => $all['jenis_jawaban'],
          //   'pilihan' => $all['pilihan']]);
        }
        DB::commit();

          $hasil = [
            'status' => 'success',
            'message' => 'Berhasil update pertanyaan'
          ];
        } catch (\Throwable $th) {
          Log::error($th->getMessage());
          DB::rollBack();
          $hasil = [
            'status' => 'error',
            'message' => 'Error gagal update pertanyaan',
          ];
        }
      return json_encode($hasil);
  }
  public function store(Request $request)
  {
    $date = Carbon::now();
    $year = $date->format('Y');
    $this->authorize('Manage Fasilitas');
    $skpd = optional(auth()->user()->profil)->skpd;
    $request->merge([
      'nama_kegiatan' => is_array($request->nama_kegiatan) ? $request->nama_kegiatan['id'] : $request->nama_kegiatan,
      'tahun' => $year,
    ]);

    if (empty(optional($skpd)->kode))
      return $this->redirectResponse($request, 'Anda tidak mempunyai SKPD. Hanya admin SKPD yang dapat membuat event!', 'error');

    $request->merge(['kode_skpd' => optional($skpd)->kode]);
    $record = $this->fasilitasiRepo->make(
      $request->only(
        'nama_kegiatan',
        'tahun',
        'type_sertifikasi',
        'jadwal_pendaftaran_mulai',
        'jadwal_pendaftaran_selesai',
        'jumlah_peserta',
        'description',
        'created_by'
    )
    );
    $result = $this->fasilitasiRepo->save($record, $request->input(), $request->file('file_upload'), $request->file('image_fasilitasi'));

    return $this->redirectResponse($request, 'Sertifikasi berhasil diinput.', 'success', $result);
  }

  public function update($facility, Request $request)
  {
    $this->authorize('Manage Fasilitas');
    $facility = Facility::findBySlug($facility);
    // dd($request->all());
    $request->merge([
      'nama_kegiatan' => is_array($request->nama_kegiatan) ? $request->nama_kegiatan['id'] : $request->nama_kegiatan,
      'tahun' => is_array($request->tahun) ? $request->tahun['nama'] : $request->tahun,
    ]);

    $facility->fill(
      $request->only(
        'nama_kegiatan',
        'tahun',
        'type_sertifikasi',
        'jadwal_pendaftaran_mulai',
        'jadwal_pendaftaran_selesai',
        'jadwal_bimbingan_mulai',
        'jadwal_bimbingan_selesai',
        'jumlah_peserta',
        'description'
      )
    );
    $result = $this->fasilitasiRepo->save($facility, $request->input(), $request->file('file_upload'), $request->file('image_fasilitasi'));

    return $this->redirectResponse($request, 'Sertifikasi berhasil di perbaharui.', 'success', $result);
  }

  public function show($slug)
  {
    $fasilitas = Facility::findBySlug($slug);
    return $fasilitas;
  }

  public function searchPertanyaan(Request $request)
  {
    if ($request->has('column')) {
      $column = $request->get('column');
    }
    $date = Carbon::now();
    $dateOnly = $date->format('Y-m-d');
    $year = $date->format('Y');

     $query = refPertanyaanFasilitas::select([
        'ref_pertanyaan_fasilitas.id'
        ,
        'ref_pertanyaan_fasilitas.kategori'
        ,
        'ref_pertanyaan_fasilitas.tahun'
        ,
        'ref_pertanyaan_fasilitas.pertanyaan'
        ,
        'ref_pertanyaan_fasilitas.jenis_jawaban'
        ,
        'ref_pertanyaan_fasilitas.pilihan'
        ,
        'ref_general.nama'
      ])
      ->leftJoin('ref_general', 'ref_pertanyaan_fasilitas.kategori', '=', 'ref_general.id');

    if ($request->has('status')) {
      if($request->status == 'berjalan') {
        $query = $query->where(\DB::raw("TO_CHAR(ref_pertanyaan_fasilitas.jadwal_bimbingan_selesai, 'yyyy-mm-dd')"), '>', $dateOnly);
      }
      else if($request->status == 'selesai') {
        $query = $query->where(\DB::raw("TO_CHAR(ref_pertanyaan_fasilitas.jadwal_bimbingan_selesai, 'yyyy-mm-dd')"), '<', $dateOnly);
      }
    }


    // $cache_key = refPertanyaanFasilitas::CACHE_TAG . '-search-' . md5(json_encode($request->all()));
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $data =  function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'ref_pertanyaan_fasilitas.nama_kegiatan',
        'ref_general.nama',
        ]);
      $result = $requestSearchQuery->result([]);
      return RefPertanyaanFasilitasInfoResource::collection($result);
    // };
    // return $result;
  }

  public function showPertanyaan($slug)
  {
    $pertanyaan = refPertanyaanFasilitas::findBySlug($slug);
    return $pertanyaan;
  }

  public function detailPertanyaan($slug)
  {
    $pertanyaan = refPertanyaanFasilitas::findBySlug($slug);
    $detail = refPertanyaanFasilitas::where('id', $pertanyaan->id)->get();

    return RefPertanyaanFasilitasInfoResource::collection($detail);
  }

  public function destroyPengumuman(Request $request)
  {
    $this->authorize('Manage Fasilitas');
    $slug = $request->sertifikasi;
    try {
      $pertanyaan = Facility::findBySlug($slug);
      // dd($slug);

      $pertanyaan->delete();
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Pengumuman tersebut tidak bisa dihapus!', 'error');
    }

    return $this->redirectResponse($request, 'Pengumuman telah dihapus!');
  }
  public function destroyPertanyaan(Request $request)
  {
    $this->authorize('Manage Fasilitas');
    $slug = $request->sertifikasi;
    try {
      $pertanyaan = refPertanyaanFasilitas::findBySlug($slug);
      // dd($slug);

      $pertanyaan->delete();
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Pertnyaan tersebut tidak bisa dihapus!', 'error');
    }

    return $this->redirectResponse($request, 'Pertanyaan telah dihapus!');
  }

  public function getDetailPengumuman($id){
    $data = Facility::select([
      'ref_fasilitas.id',
      'ref_fasilitas.tahun',
      'ref_fasilitas.nama_kegiatan',
      'ref_general.nama as nama_fasilitasi',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai'
    ])
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->where('ref_fasilitas.id',$id)
    ->first();
    return response()->json([
      'success' => true,
      'data'    => $data
    ]);
  }

  public function getPengumuman($id){
    $sertifikasi = Sertifikasi::where('id', $id)->first();

    $data = Facility::select([
      'ref_fasilitas.id',
      'ref_fasilitas.tahun',
      'ref_fasilitas.nama_kegiatan',
      'ref_general.nama as nama_fasilitasi',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai'
    ])
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->where('ref_fasilitas.id',$sertifikasi->fasilitas_id)
    ->first();
    return response()->json([
      'success' => true,
      'data'    => $data
    ]);
  }
  
  public function storeSertifikasi(Request $request){
    // $fasilitasAngkatan = SertifikasiAngkatan::where('id', $request->id_angkatan)->first();
    // $fasilitasAngkatan->sisa_kuota = $fasilitasAngkatan->sisa_kuota - 1;
    // $fasilitasAngkatan->update();
    $user_id = auth()->user()->id;
    $data = ([
      'fasilitas_id' => $request->id_fasilitas,
      'user_id' => $user_id,
      'tahun' => $request->tahun,
      'omset' => $request->omset,
      'profil_usaha_id' => $request->profil_usaha,
      'nomor_nib' => $request->nomor_nib
    ]);
    $saved = Sertifikasi::create($data);
    $file = $request->file('file_persyaratan');
    $fileNib = $request->file('file_nib');

    if ($fileNib) {
      $saved->addMedia($fileNib)
        ->toMediaCollection('dokumen NIB Sertifikasi');
    }
    $id_sertifikasi = Sertifikasi::where('fasilitas_id', $request->id_fasilitas)
    ->where('user_id', $user_id)->first();


    $detailProduk = $request->id_produk;

    foreach($detailProduk as $row){
      $modelProdukUsaha = new DetailProdukSertifikasi;
      $modelProdukUsaha->id_sertifikasi = $id_sertifikasi->id;
      $modelProdukUsaha->id_produk = $row['id'];
      $modelProdukUsaha->nama_produk = $row['nama_produk'];
      $modelProdukUsaha->save();
    }
    
    $detailPertanyaan = $request->question;
    foreach($detailPertanyaan as $key => $row){

      $modelPertanyaan = new DetailPertanyaan;
      $modelPertanyaan->id_pertanyaan = $row;
      $modelPertanyaan->answer = $request->ans[$key];
      $modelPertanyaan->id_sertifikasi = $id_sertifikasi->id;
      $modelPertanyaan->save();
      if(!empty($request->upload_file[$key])){
          $saved->addMedia($request->upload_file[$key])
        ->toMediaCollection('desain kemasan logo sebelumnya');
      }
    }
  

  $hasil = [
    'status' => 'success',
    'message' => 'Berhasil mengajukan sertifikasi'
  ];
  return $hasil;
    
  }

  public function searchSertifikasi(Request $request)
  {
    // return $user_id;
    $data = Sertifikasi::select([
      'ref_sertifikasi.id as no_daftar',
      'ref_sertifikasi.fasilitas_id',
      \DB::raw("CASE
      when ref_sertifikasi.VERIFIKASI = 0 THEN 'Menunggu'
      when ref_sertifikasi.VERIFIKASI = 1 THEN 'Verifikasi'
      END AS status "),
      'ref_general.id as id_jenis_pengumuman',
      'ref_general.nama as nama_fasilitasi',
      'ref_sertifikasi.tahun',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'ref_fasilitas.jadwal_bimbingan_mulai',
      'ref_fasilitas.jadwal_bimbingan_selesai',
      'users.name as nama_peserta',
      'users.username as nik',
      'users.ponsel',
      'users_profil_usaha.jenis_usaha as jenis_produk',
      'users_profil_usaha.nama_lengkap_perusahaan as nama_perusahaan',
      'users_profil_usaha.alamat_usaha',
      'users_profil_usaha.nama_komersil as nama_produk'
    ])
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->join('users_profil_usaha','ref_sertifikasi.user_id','=','users_profil_usaha.user_id')
    ->where('ref_sertifikasi.id', $request->id_sertifikasi)->get();
    //return $data;
    return response()->json([
      'success' => true,
      'data'    => $data
    ]);
  }

  public function SertifikasiPeserta(Request $request)
  {
    $user_id = auth()->user()->id;
    $data = Sertifikasi::select([
      'ref_sertifikasi.id',
      'ref_sertifikasi.fasilitas_id',
      'ref_fasilitas.nama_kegiatan',
      'ref_sertifikasi.verifikasi',
      'ref_sertifikasi.catatan',
      'ref_sertifikasi.angkatan_id',
      'ref_sertifikasi.pendamping_id',
      'ref_sertifikasi.is_ikm',
      'ref_sertifikasi.no_permohonan',
      'ref_sertifikasi.no_billing',
      'ref_sertifikasi.no_sertifikat',
      'ref_sertifikasi.berkas_persyaratan',
      'ref_general.nama',
      'ref_sertifikasi.tahun',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'ref_fasilitas.jadwal_bimbingan_mulai',
      'ref_fasilitas.jadwal_bimbingan_selesai',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_mulai',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_selesai',
      'peserta_ikm.tanggal_pertemuan',
      'peserta_ikm.url_desain',
      'users.name',
      'users.username',
      'users.ponsel',
      'users_profil_usaha.jenis_usaha',
      'users_profil_usaha.nama_lengkap_perusahaan',
      'users_profil_usaha.alamat_usaha',
      'users_profil_usaha.nama_komersil'
    ])
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->join('users_profil_usaha','ref_sertifikasi.user_id','=','users_profil_usaha.user_id')
    ->leftjoin('ref_sertifikasi_angkatan', 'ref_sertifikasi_angkatan.id','=','ref_sertifikasi.angkatan_id')
    ->leftjoin('peserta_ikm', 'ref_sertifikasi.id','=','peserta_ikm.id_sertifikasi')
    ->where('ref_sertifikasi.user_id', $user_id)->get();
   
    return SertifikasiInfoResource::collection($data);
  }

  public function getPertanyaanPengajuan($id)
  {
      $query = Facility::select([
        'nama_kegiatan'
      ])->where('id', $id)->first();

      $pertanyaan = refPertanyaanFasilitas::where('kategori', $query->nama_kegiatan)->get();

      $result = $pertanyaan->map(function($row){
        return [
          'id' => $row->id,
            'kategori' => $row->kategori,
        'tahun' =>  $row->tahun,
        'pertanyaan' =>  $row->pertanyaan,
        'jenis_jawaban' => $row->jenis_jawaban,
        'is_catatan' => $row->is_catatan,
        'is_upload' => $row->is_upload,
        'opsiJawaban' => explode(",",$row->pilihan)

        ];
      });

      return $result;
  }

  public function getPertanyaanPeserta($id){
    $detPertanyaan = DetailPertanyaan::select([
      'ref_pertanyaan_fasilitas.pertanyaan',
      'ref_detail_pertanyaan_sertifikasi.answer as jawaban',
      'ref_detail_pertanyaan_sertifikasi.verifikasi'
    ])
    ->join('ref_pertanyaan_fasilitas','ref_detail_pertanyaan_sertifikasi.id_pertanyaan','ref_pertanyaan_fasilitas.id')
    ->where('id_sertifikasi',$id)
    ->get();

    return $detPertanyaan;
  }

  public function getDetailPengumumanEdit($id){
    $data = Facility::select([
      'ref_fasilitas.id',
      'ref_fasilitas.nama_kegiatan',
      'ref_fasilitas.tahun',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'ref_fasilitas.jadwal_bimbingan_mulai',
      'ref_fasilitas.jadwal_bimbingan_selesai',
      'ref_fasilitas.description',
      'ref_fasilitas.jumlah_peserta',
      'ref_general.nama as nama_fasilitasi',
      'ref_sertifikasi.omset'
    ])
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('ref_sertifikasi','ref_fasilitas.id','=','ref_sertifikasi.fasilitas_id')
    ->where('ref_sertifikasi.id',$id)
    ->first();

    return response()->json([
      'success' => true,
      'data'    => $data
    ]);
  }

  public function destroySertifikasi(Request $request){
    $slug = $request->sertifikasi;
    // $sertifikasi = Sertifikasi::where('id', $slug)->first();
    // $detailPertanyaanSertifikasi = DetailPertanyaan::where('id_sertifikasi', $slug)->get();
    DetailPertanyaan::where('id_sertifikasi', $slug)->delete();
    Sertifikasi::where('id', $slug)->delete();
    //return $detailPertanyaanSertifikasi;
    return $this->redirectResponse($request, 'Sertifikasi telah dihapus!');
  }

  public function getFasilitas(){
    //$pertanyaan = refPertanyaanFasilitas::where('kategori','490')->get();
    $data = GeneralReferensi::whereIn('id', ['490','494'])->get();

    return $data;
  }

  public function searchSertifikasiPeserta(Request $request)
  {
    $date = Carbon::now();
    $dateOnly = $date->format('Y-m-d');
    $skpd = optional(auth()->user()->profil)->skpd;
    $profil = auth()->user()->profil;
    $query = Facility::select([
      'ref_fasilitas.id',
      'ref_fasilitas.nama_kegiatan',
      'ref_general.nama',
      'ref_fasilitas.tahun',
      'ref_fasilitas.jumlah_peserta as kuota',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'ref_fasilitas.jadwal_bimbingan_mulai',
      'ref_fasilitas.jadwal_bimbingan_selesai',
      'REF_FASILITAS.DESCRIPTION',
      'ref_fasilitas.created_at'
    ])
    ->leftjoin('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->where(\DB::raw("TO_CHAR(ref_fasilitas.jadwal_pendaftaran_selesai, 'yyyy-mm-dd')"), '>', $dateOnly)
    ->whereIn('ref_general.id', ['490','494']);

    if ($request->is_fasilitas) {
      $query = $query->where('ref_fasilitas.nama_kegiatan', $request->is_fasilitas);
    }
    
    if ($request->is_tahun) {
      $query = $query->where('ref_fasilitas.tahun',$request->is_tahun);
    }

    if($request->is_tahun && $request->is_fasilitas){
      $query = $query->where('ref_fasilitas.tahun',$request->is_tahun)->where('ref_fasilitas.nama_kegiatan', $request->is_fasilitas);

    }
    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_general.nama',
      ]);
    $result = $requestSearchQuery->result([]);
    return FacilityInfoResource::collection($result);
  }

  public function getVerifikasiPeserta($id){
    //return $id;
    $sertifikasi = Sertifikasi::with('user','UserprofilUsaha','produkSertifikasi')
    ->where('ref_sertifikasi.id', $id)->first();
    $getProdukSertifikasi = collect($sertifikasi->produkSertifikasi);
    $getProdukSertifikasi = $getProdukSertifikasi->map(function($row){
      return [
        'id_produk' => $row->id_produk,
        'nama_produk' => $row->nama_produk,
      ];
    });
    $sertifikasi = [
      'id_sertifikasi' => @$sertifikasi->id,
      'verifikasi' => @$sertifikasi->verifikasi,
      'nama' =>  @$sertifikasi->user->name,
      'nik' =>  @$sertifikasi->user->username,
      'ponsel' =>  @$sertifikasi->user->ponsel,
      'tahun' => @$sertifikasi->tahun,
      'jenis_usaha' =>  @$sertifikasi->UserprofilUsaha->jenis_usaha,
      'perusahaan' =>  @$sertifikasi->UserprofilUsaha->nama_lengkap_perusahaan,
      'merchant' =>  @$sertifikasi->UserprofilUsaha->nama_komersil,
      'omset' => @$sertifikasi->UserprofilUsaha->omset,
      'data_produk' => $getProdukSertifikasi,
    ];

    return $sertifikasi;
  } 

  // public function getJawabanPeserta($id){
  //   $data = DetailPertanyaan::select([
  //     'ref_detail_pertanyaan_sertifikasi.id',
  //     'ref_detail_pertanyaan_sertifikasi.answer',
  //     'ref_pertanyaan_fasilitas.pertanyaan'
  //   ])
  //   ->join('ref_pertanyaan_fasilitas','ref_detail_pertanyaan_sertifikasi.id_pertanyaan','=','ref_pertanyaan_fasilitas.id')
  //   ->where('id_sertifikasi', $id)->get();
  //   return $data;
  // }

  public function hasilVerifikasi(Request $request){

    $data = Sertifikasi::select([
      'ref_sertifikasi.id as no_daftar',
      'ref_general.nama as nama_fasilitasi',
      'ref_sertifikasi.tahun',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'ref_fasilitas.jadwal_bimbingan_mulai',
      'ref_fasilitas.jadwal_bimbingan_selesai',
      'users.name as nama_peserta',
      'users.username as nik',
      'users.ponsel',
      'users_profil_usaha.jenis_usaha as jenis_produk',
      'users_profil_usaha.nama_lengkap_perusahaan as nama_perusahaan',
      'users_profil_usaha.alamat_usaha',
      'users_profil_usaha.nama_komersil as nama_produk'
    ])
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->join('users_profil_usaha','ref_sertifikasi.user_id','=','users_profil_usaha.user_id')
    ->where('ref_sertifikasi.id', $request->id_sertifikasi)->get();
    //return $data;
    return response()->json([
      'success' => true,
      'data'    => $data
    ]);
  }
  
  public function listPesertaSertifikasi(Request $request){
    $profil = auth()->user()->profil;
    $data = Sertifikasi::select([
      'ref_sertifikasi.angkatan_id',
      'ref_sertifikasi.id as no_daftar',
      'ref_sertifikasi.absen',
      'ref_sertifikasi.absen2',
      'ref_sertifikasi.verifikasi',
      'ref_sertifikasi.status_pengajuan',
      'ref_sertifikasi.penilaian',
      'ref_fasilitas.nama_kegiatan',
      'ref_sertifikasi.is_kasatpel',
      \DB::raw("CASE
      when ref_sertifikasi.penilaian = 0 THEN 'sedang di proses'
      when ref_sertifikasi.penilaian = 1 THEN 'Peserta Mundur'
      ELSE 'selesai'
      END AS ket_status "),
      'ref_general.nama as nama_fasilitasi',
      'ref_sertifikasi.tahun',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'users.name as nama_peserta',
      'users.username as nik',
      'users.ponsel',
      'users_profil_usaha.jenis_usaha as jenis_produk',
      'users_profil_usaha.nama_lengkap_perusahaan as nama_perusahaan',
      'users_profil_usaha.alamat_usaha',
      'users_profil_usaha.nama_komersil as nama_produk',
    ])
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_sertifikasi_angkatan','ref_sertifikasi_angkatan.id','=','ref_sertifikasi.angkatan_id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->join('users_profil_usaha','ref_sertifikasi.user_id','=','users_profil_usaha.user_id')
    ->where('ref_sertifikasi.angkatan_id', $request->id_fasilitas)->get();
    return response()->json([
      'success' => true,
      'data'    => $data
    ]);      
  }

  public function listAbsensiSertifikasi(Request $request){
    $profil = auth()->user()->profil;
    $data = Sertifikasi::select([
      'ref_sertifikasi.id as no_daftar',
      'ref_sertifikasi.verifikasi',
      'ref_sertifikasi.absen',
      'ref_sertifikasi.absen2',
      'ref_general.nama as nama_fasilitasi',
      'ref_sertifikasi.tahun',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'users.name as nama_peserta',
      'users.username as nik',
      'users.ponsel',
      'users_profil_usaha.jenis_usaha as jenis_produk',
      'users_profil_usaha.nama_lengkap_perusahaan as nama_perusahaan',
      'users_profil_usaha.alamat_usaha',
      'users_profil_usaha.nama_komersil as nama_produk'
    ])
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->join('users_profil_usaha','ref_sertifikasi.user_id','=','users_profil_usaha.user_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'users.profil_id')
    ->where('ref_sertifikasi.verifikasi', 1)
    ->where('peserta_kelompok_sasaran.pendamping_id', $profil->id)
    ->where('ref_sertifikasi.angkatan_id', $request->id_angkatan)->get();
    return response()->json([
      'success' => true,
      'data'    => $data
    ]);
  }

  public function searchPesertaSertifikasi(Request $request){
    $pendamping = auth()->user()->profil;
    $getFasilitas = SertifikasiAngkatan::select([
      'fasilitas_id'
    ])->where('id', $request->is_angkatan)->first();

    $query = Sertifikasi::select([
      'ref_sertifikasi.id',
      'ref_sertifikasi.nomor_nib',
      'users_profil_usaha.user_id',
      'users.username',
      'users.name',
      'users_profil_usaha.nama_komersil',
      'users_profil_usaha.alamat_usaha',
      'users_profil_usaha.jenis_usaha',
    ])
    ->join('users_profil_usaha','users_profil_usaha.id','=','ref_sertifikasi.profil_usaha_id')
    ->join('users','ref_sertifikasi.user_id','=','users.id')
    ->join('peserta_kelompok_sasaran','users.profil_id','=','peserta_kelompok_sasaran.peserta_id')
    ->whereNull('ref_sertifikasi.angkatan_id')
    ->where('peserta_kelompok_sasaran.pendamping_id', $pendamping->id)
    ->where('ref_sertifikasi.fasilitas_id', $getFasilitas->fasilitas_id);
    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'users.username',
      'users.name',
      'users_profil_usaha.nama_komersil'
    ]);

    $result = $requestSearchQuery->result(['*']);
    return SertifikasiInfoResource::collection($result);
  }

  public function storePesertaAngkatan(Request $request){
    // AMBIL DATA SERTIFIKASI ANGKATAN
    $getDataAngkatan = SertifikasiAngkatan::select([
      'id',
      'pendamping_id',
    ])->where('id', $request->angkatan_id)->first();
    
    // UPDATE DATA SERTIFIKASI PESERTA ANGKATAN DAN PENDAMPING
    $dataPeserta = $request->peserta;
    foreach($dataPeserta as $row){
      $id_sertifikasi = $row['id_sertifikasi'];
      $update = Sertifikasi::where('id', $id_sertifikasi)->first();
      $update->angkatan_id = $getDataAngkatan->id;
      $update->pendamping_id = $getDataAngkatan->pendamping_id;
      $update->update();
    }

    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil menambahkan peserta'
    ];
    return $hasil;
  }

  public function getAbsensiPeserta($id){
    $date = Carbon::now();
    $dateOnly = $date->format('Y-m-d h:i:s');
    $data = SertifikasiAngkatan::select([
      'ref_sertifikasi_angkatan.nama as nama_angkatan',
      'ref_general.nama as nama_fasilitasi',
      'ref_fasilitas.tahun',
    ])
    ->join('ref_fasilitas', 'ref_sertifikasi_angkatan.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->where('ref_sertifikasi_angkatan.id', $id)
    ->first();

    return response()->json([
      'success' => true,
      'data'    => $data,
      'jam_sekarang' => $dateOnly
    ]);
  }

  public function getDataAbsensiPeserta($id){
    $data = Sertifikasi::select([
      'users.name as nama_peserta',
      'users.username as nik_peserta',
      'ref_sertifikasi.id as no_daftar',
      \DB::raw("CASE
      when ref_sertifikasi.absen = 0 THEN 'Tidak Hadir'
      when ref_sertifikasi.absen = 1 THEN 'Hadir'
      END AS absensi_peserta ")
    ])
    ->join('ref_sertifikasi_angkatan', 'ref_sertifikasi.angkatan_id','=','ref_sertifikasi_angkatan.id')
    ->join('ref_fasilitas','ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->where('ref_sertifikasi.angkatan_id', $id)
    ->get();

    return $data;
  }

  public function getDataProfilUsaha($id){
    $table = \DB::table('users');
    $query = $table->select([
      'users_profil_usaha.id',
      'users_profil_usaha.nama_komersil',
      'users_profil_usaha.nib'
    ])
    ->join('users_profil_usaha','users.id','=','users_profil_usaha.user_id')
    ->join('users_qris', 'users.id','=','users_qris.user_id')
    ->where('users.username',$id)
    ->where('users_profil_usaha.verifikasi', 1)
    ->where('users_qris.verified', 1)
    //->whereNotNull('users_profil_usaha.nib')
    ->get();
    return $query;
  }

  public function cekProfilUsaha($id){  
    $table = \DB::table('users');
    $query = $table->join('users_profil_usaha','users.id','=','users_profil_usaha.user_id')
    ->join('users_qris', 'users.id','=','users_qris.user_id')
    ->where('users.username',$id)
    ->where('users_profil_usaha.verifikasi', 1)
    ->where('users_qris.verified', 1)
    // ->whereNotNull('users_profil_usaha.nib')
    ->get();
    if(count($query) == 0){
      return response()->json([
        "profil_usaha" => true
      ]);
    }else{
      return response()->json([
        "profil_usaha" => false
      ]);
    }

  }

  public function getDataProdukUsaha($id){

    $profil_usaha = ProfilUsaha::with('produk')->where('id', $id)->first();
    $getProduk = collect($profil_usaha->produk);
    $getProduk = $getProduk->map(function($row){
      return [
        'id' => $row->id,
        'nama_produk' => $row->nama_produk,
        
      ];
    });
    $profil_usaha = [
      'omset' => @$profil_usaha->omset,
      'data_produk' => $getProduk,
    ];
    return $profil_usaha;
  }

  public function checkPengajuan(Request $request){ 
    $getKegiatan = Facility::select([
      'nama_kegiatan'
    ])
    ->where('ref_fasilitas.id', $request->id_fasilitas)->first();

    $table = \DB::table('ref_sertifikasi');
    $getUserKegiatan = $table
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->where('nama_kegiatan', $getKegiatan->nama_kegiatan)
    ->where('user_id', $request->user_id)
    ->first();  

    if($getUserKegiatan){
      if($getUserKegiatan){
        return response()->json([
          "pengajuan" => false
        ]);
      }else{
        return response()->json([
          "pengajuan" => true
        ]);
      }
    }else{
      return response()->json([
        "pengajuan" => true
      ]);
    }
  }

  public function getStatusPengajuan($id){
    $pengajuan = Sertifikasi::with('user','statusPengajuan','UserprofilUsaha')->where('id', $id)->first();

    if (!$pengajuan) {
      return response()->json([
        'status' => false,
        'message' => 'Data not found',
        'data' => null
      ], 404);
    }

    $statusPengajuan = collect($pengajuan->statusPengajuan)->sortBy('id')->map(function($row){
      return [
        'id' => $row->id,
        'kode' => $row->kode,
        'nomor_surat' => $row->nomor_surat,
        'label' => $row->label,
        'tanggal' => Carbon::parse($row->tanggal)->formatLocalized('%A, %d %B %Y'),
        'status' => $row->status,
        'catatan' => $row->catatan,
      ];
    })->values();
    $pengajuan = [
      'is_ikm' => @$pengajuan->is_ikm,
      'absen' =>  @$pengajuan->absen,
      'absen2' =>  @$pengajuan->absen2,
      'penilaian' =>  @$pengajuan->penilaian,
      'nama' => @$pengajuan->user->name,
      'nik' => @$pengajuan->user->username,
      'nama_perusahaan' => @$pengajuan->UserprofilUsaha->nama_lengkap_perusahaan,
      'status_pengajuan' => $statusPengajuan,
    ];
    return response()->json([
      'status' => true,
      'message' => 'Data found',
      'data' => $pengajuan
    ]);
  }

  public function getDataSTTD($id){
    $data = Sertifikasi::select([
      'ref_general.nama as nama_fasilitas',
      'ref_sertifikasi.tahun',
      'users.name as nama_peserta',
      'users.username as nik',
      'users.ponsel',
      'ref_sertifikasi.id as no_daftar',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_mulai',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_selesai',
      'ref_sertifikasi_angkatan.tanggal_mulai_pemberkasan',
      'ref_sertifikasi_angkatan.tanggal_selesai_pemberkasan',
      'ref_skpd.nama as penyelenggara',
      'ref_sertifikasi_angkatan.lokasi_pelatihan'
    ])
    ->join('ref_sertifikasi_angkatan','ref_sertifikasi.angkatan_id','=','ref_sertifikasi_angkatan.id')
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('ref_skpd','ref_fasilitas.created_by','=','ref_skpd.kode')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->where('ref_sertifikasi.id', $id)->first();

    return $data;
  }

  public function getDataLph($id){
    $data =  Sertifikasi::select([
      'ref_general.nama as nama_fasilitas',
      'ref_sertifikasi.id as no_daftar',
      'users.name as nama_peserta',
      'users.username as nik',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'ref_sttd_peserta.nomor_sttd',
      'ref_sttd_peserta.tanggal_permohonan'
    ])
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->join('ref_sttd_peserta', 'ref_sertifikasi.id','=','ref_sttd_peserta.id_sertifikasi')
    ->where('ref_sertifikasi.id', $id)->first();

    return $data;
  }

  public function getDataSfk($id){
    $data =  Sertifikasi::select([
      'ref_sertifikasi.id as no_daftar',
      'ref_sttd_peserta.tanggal_permohonan',
      'ref_lph_peserta.nama_fasilitas',      
      'ref_lph_peserta.nama_peserta',
      'ref_lph_peserta.nik',
      'ref_lph_peserta.nomor_sttd',
      'ref_lph_peserta.tanggal_audit',
      'ref_lph_peserta.auditor',
      'ref_lph_peserta.catatan',
      \DB::raw("CASE
      when ref_lph_peserta.status = 0 THEN 'Tidak'
      when ref_lph_peserta.status = 1 THEN 'Ya'
      END AS status_lph"),
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'ref_fasilitas.jadwal_bimbingan_mulai',
      'ref_fasilitas.jadwal_bimbingan_selesai',
    ])
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_lph_peserta','ref_sertifikasi.id','=','ref_lph_peserta.id_sertifikasi')
    ->join('ref_sttd_peserta', 'ref_sertifikasi.id', '=', 'ref_sttd_peserta.id_sertifikasi')
    ->where('ref_sertifikasi.id', $id)->first();

    return $data;
  }

  public function getDataPkh($id){
    $data =  Sertifikasi::select([
      'ref_general.nama as nama_fasilitas',
      'ref_sertifikasi.id as no_daftar',
      'users.name as nama_peserta',
      'users.username as nik',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'ref_fasilitas.jadwal_bimbingan_mulai',
      'ref_fasilitas.jadwal_bimbingan_selesai',
      'ref_fatwa_komisi_peserta.nomor_sttd',
      'ref_fatwa_komisi_peserta.tanggal_audit',
      'ref_fatwa_komisi_peserta.auditor',
      'ref_fatwa_komisi_peserta.tanggal_sidang_fatwa'
    ])
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->join('ref_fatwa_komisi_peserta', 'ref_sertifikasi.id', '=', 'ref_fatwa_komisi_peserta.id_sertifikasi')
    ->where('ref_sertifikasi.id', $id)->first();

    return $data;
  }

  public function getDataSh($id){
    $data =  Sertifikasi::select([
      'ref_ketetapan_halal_peserta.nama_fasilitas',
      'ref_ketetapan_halal_peserta.id_sertifikasi as no_daftar',
      'ref_ketetapan_halal_peserta.nomor_sttd',
      'ref_ketetapan_halal_peserta.tanggal_audit',
      'ref_ketetapan_halal_peserta.auditor',
      'ref_ketetapan_halal_peserta.tanggal_sidang_fatwa',
      'ref_ketetapan_halal_peserta.tanggal_ketetapan_halal',
      'ref_ketetapan_halal_peserta.nomor_ketetapan_surat',
      'users.username as nik',
      'users.name as nama_peserta',
    ])
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->join('ref_ketetapan_halal_peserta','ref_sertifikasi.id','=','ref_ketetapan_halal_peserta.id_sertifikasi')
    ->where('ref_sertifikasi.id', $id)->first();

    return $data;
  }

  public function getDataCppob($id){
    $data = Sertifikasi::select([
      'ref_general.nama as nama_fasilitas',
      'ref_sertifikasi.tahun',
      'users.name as nama_peserta',
      'users.username as nik',
      'users.ponsel',
      'ref_sertifikasi.id as no_daftar',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_mulai',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_selesai',
      'ref_sertifikasi_angkatan.tanggal_mulai_pemberkasan',
      'ref_sertifikasi_angkatan.tanggal_selesai_pemberkasan',
      'ref_skpd.nama as penyelenggara',
      'ref_sertifikasi_angkatan.lokasi_pelatihan'
    ])
    ->join('ref_sertifikasi_angkatan','ref_sertifikasi.angkatan_id','=','ref_sertifikasi_angkatan.id')
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('ref_skpd','ref_fasilitas.created_by','=','ref_skpd.kode')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->where('ref_sertifikasi.id', $id)->first();

    return $data;
  }

  public function getDataUjiLab($id){
    $data = MdCppob::select([
      'ref_cppob_peserta.nomor_cppob',
      'ref_cppob_peserta.tanggal_terbit as tgl_terbit',
      'ref_cppob_peserta.nama_fasilitas as nama_fasilitasi',
      'ref_cppob_peserta.nik as nik_peserta',
      'ref_cppob_peserta.nama_peserta as nama_peserta',
      'ref_cppob_peserta.id_sertifikasi as no_daftar',
      'ref_sertifikasi_angkatan.lokasi_pelatihan',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_mulai',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_selesai',
      'ref_sertifikasi_angkatan.tanggal_mulai_pemberkasan',
      'ref_sertifikasi_angkatan.tanggal_selesai_pemberkasan'
    ])
    ->join('ref_sertifikasi','ref_sertifikasi.id','=','ref_cppob_peserta.id_sertifikasi')
    ->join('ref_sertifikasi_angkatan','ref_sertifikasi.angkatan_id','=','ref_sertifikasi_angkatan.id')
    ->where('ref_cppob_peserta.id_sertifikasi', $id)->first();

    return $data;
  }

  public function getDataPNPB($id){
    $data = MdujiLab::select([
      'ref_ujilab_peserta.nomor_cppob',
      'ref_ujilab_peserta.tanggal_terbit as tgl_terbit',
      'ref_ujilab_peserta.tanggal_uji_lab as tgl_uji_lab',
      'ref_ujilab_peserta.nama_fasilitas as nama_fasilitasi',
      'ref_ujilab_peserta.nik as nik_peserta',
      'ref_ujilab_peserta.nama_peserta as nama_peserta',
      'ref_ujilab_peserta.id_sertifikasi as no_daftar',
      'ref_sertifikasi_angkatan.lokasi_pelatihan',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_mulai',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_selesai',
      'ref_sertifikasi_angkatan.tanggal_mulai_pemberkasan',
      'ref_sertifikasi_angkatan.tanggal_selesai_pemberkasan'
    ])
    ->join('ref_sertifikasi','ref_sertifikasi.id','=','ref_ujilab_peserta.id_sertifikasi')
    ->join('ref_sertifikasi_angkatan','ref_sertifikasi.angkatan_id','=','ref_sertifikasi_angkatan.id')
    ->where('ref_ujilab_peserta.id_sertifikasi', $id)->first();

    return $data;
  }

  public function getDataNie($id){
    $data = MdPnpb::select([
      'ref_pnpb_peserta.nomor_cppob',
      'ref_pnpb_peserta.tanggal_terbit as tgl_terbit',
      'ref_pnpb_peserta.tanggal_uji_lab as tgl_uji_lab',
      'ref_pnpb_peserta.nama_fasilitas as nama_fasilitasi',
      'ref_pnpb_peserta.nik as nik_peserta',
      'ref_pnpb_peserta.nama_peserta as nama_peserta',
      'ref_pnpb_peserta.tanggal_pembayaran',
      'ref_pnpb_peserta.nomor_bukti_pembayaran',
      'ref_pnpb_peserta.id_sertifikasi as no_daftar',
      'ref_sertifikasi_angkatan.lokasi_pelatihan',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_mulai',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_selesai',
      'ref_sertifikasi_angkatan.tanggal_mulai_pemberkasan',
      'ref_sertifikasi_angkatan.tanggal_selesai_pemberkasan',
      'ref_nie_peserta.nomor_izin_edar'
    ])
    ->join('ref_sertifikasi','ref_sertifikasi.id','=','ref_pnpb_peserta.id_sertifikasi')
    ->join('ref_sertifikasi_angkatan','ref_sertifikasi.angkatan_id','=','ref_sertifikasi_angkatan.id')
    ->join('ref_nie_peserta','ref_sertifikasi.id','=','ref_nie_peserta.id_sertifikasi')
    ->where('ref_nie_peserta.id_sertifikasi', $id)->first();

    return $data;
  }

  public function getPermohonanHaki($id){
    $data = Sertifikasi::select([
      'ref_general.nama as nama_fasilitas',
      'ref_sertifikasi.tahun',
      'users.name as nama_peserta',
      'users.username as nik',
      'users.ponsel',
      'ref_sertifikasi.id as no_daftar',
      'ref_fasilitas.jadwal_pendaftaran_mulai',
      'ref_fasilitas.jadwal_pendaftaran_selesai',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_mulai',
      'ref_sertifikasi_angkatan.tanggal_bimbingan_selesai',
      'ref_sertifikasi_angkatan.tanggal_mulai_pemberkasan',
      'ref_sertifikasi_angkatan.tanggal_selesai_pemberkasan',
      'ref_skpd.nama as penyelenggara',
      'ref_sertifikasi_angkatan.lokasi_pelatihan'
    ])
    ->join('ref_sertifikasi_angkatan','ref_sertifikasi.angkatan_id','=','ref_sertifikasi_angkatan.id')
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('ref_skpd','ref_fasilitas.created_by','=','ref_skpd.kode')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->where('ref_sertifikasi.id', $id)->first();

    return $data;
  }

  public function getPembayaranHaki($id){
    $data = Sertifikasi::select([
      'ref_general.nama as nama_fasilitas',
      'ref_sertifikasi.tahun',
      'users.name as nama_peserta',
      'users.username as nik',
      'ref_sertifikasi.id as no_daftar',
      'ref_permohonan_haki_peserta.nomor_sertifikat_diklat',
      'ref_permohonan_haki_peserta.nomor_permohonan_haki',
      'ref_permohonan_haki_peserta.tanggal_permohonan'
    ])
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->join('ref_permohonan_haki_peserta', 'ref_sertifikasi.id','=','ref_permohonan_haki_peserta.id_sertifikasi')
    ->where('ref_sertifikasi.id', $id)->first();

    return $data;
  }

  public function getSertifikatHaki($id){
    $data = Sertifikasi::select([
      'ref_general.nama as nama_fasilitas',
      'ref_sertifikasi.tahun',
      'users.name as nama_peserta',
      'users.username as nik',
      'ref_sertifikasi.id as no_daftar',
      'ref_pembayaran_haki_peserta.nomor_sertifikat_diklat',
      'ref_pembayaran_haki_peserta.nomor_permohonan_haki',
      'ref_pembayaran_haki_peserta.tanggal_permohonan',
      'ref_pembayaran_haki_peserta.nomor_resi',
      'ref_pembayaran_haki_peserta.tanggal_pembayaran'
    ])
    ->join('ref_fasilitas', 'ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
    ->join('ref_general', 'ref_fasilitas.nama_kegiatan', '=', 'ref_general.id')
    ->join('users', 'ref_sertifikasi.user_id','=','users.id')
    ->join('ref_pembayaran_haki_peserta', 'ref_sertifikasi.id','=','ref_pembayaran_haki_peserta.id_sertifikasi')
    ->where('ref_sertifikasi.id', $id)->first();

    return $data;
  }

  public function verifikasiSertifikasi(Request $request){

    $date = Carbon::now();
    $dateOnly = $date->format('Y-m-d h:i:s');

    //UPDATE STATUS DI SERTIFIKASI PESERTA
    $sertifikasi = Sertifikasi::where('id', $request->id_sertifikasi)->first();
    $sertifikasi->verifikasi = 1;
    $sertifikasi->catatan = $request->catatan;
    $sertifikasi->update();

    // UPDATE DATA PRODUK PESERTA BERDASARKAN FILTER PENDAMPING
    $detailProduk = $request->id_produk;
    foreach($detailProduk as $row){
      $id_produk = $row['id_produk'];
      $update = DetailProdukSertifikasi::where('id_produk', $id_produk)->first();
      $update->verifikasi = 1;
      $update->update();
    }

    // Create data status pengajuan
    $getFacility = Facility::select([
      'nama_kegiatan'
    ])->where('id', $sertifikasi->fasilitas_id)->first();

    if($getFacility->nama_kegiatan != 492){
        // update kuota pengumuman angkatan
        $fasilitasAngkatan = SertifikasiAngkatan::where('id', $sertifikasi->angkatan_id)->first();
        $fasilitasAngkatan->sisa_kuota = $fasilitasAngkatan->sisa_kuota - 1;
        $fasilitasAngkatan->update();
    }
    
    if($getFacility->nama_kegiatan == 490){
      $nama_pengajuan1 = "STTD";
      $nama_pengajuan2 = "Audit LPH";
      $nama_pengajuan3 = "Sidang Fatwa Halal";
      $nama_pengajuan4 = "Ketetapan Halal";
      $nama_pengajuan5 = "Sertifikat Halal";
    }elseif($getFacility->nama_kegiatan == 492){
      $nama_pengajuan1 = "Nomor Permohonan HAKI Merk";
      $nama_pengajuan2 = "Pembayaran HAKI Merk";
      $nama_pengajuan3 = "Sertifikat HAKI Merk";
      $nama_pengajuan4 = "";
      $nama_pengajuan5 = "";
    }else{
      $nama_pengajuan1 = "CPPOB";
      $nama_pengajuan2 = "Uji Laboratorium";
      $nama_pengajuan3 = "Pembayaran PNPB";
      $nama_pengajuan4 = "Pendaftaran Nomor Izin Edar";
      $nama_pengajuan5 = "Nomor Izin Edar";
    }

    $status_sertifikasi = ([
      [       
          'sertifikasi_id' => $request->id_sertifikasi,
          'nomor_surat' => '',
          'kode' => '01',
          'label' => $nama_pengajuan1,
          'tanggal' => $dateOnly,
          'status' => '',
          'id_status' => '',
          'catatan' => '',
    ],
    [
      'sertifikasi_id' => $request->id_sertifikasi,
      'nomor_surat' => '',
      'kode' => '02',
      'label' => $nama_pengajuan2,
      'tanggal' => $dateOnly,
      'status' => '',
      'id_status' => '',
      'catatan' => ''
    ],
    [
      'sertifikasi_id' => $request->id_sertifikasi,
      'nomor_surat' => '',
      'kode' => '03',
      'label' => $nama_pengajuan3,
      'tanggal' => $dateOnly,
      'status' => '',
      'id_status' => '',
      'catatan' => ''
    ],
    [
      'sertifikasi_id' => $request->id_sertifikasi,
      'nomor_surat' => '',
      'kode' => '04',
      'label' => $nama_pengajuan4,
      'tanggal' => $dateOnly,
      'status' => '',
      'id_status' => '',
      'catatan' => ''
    ],
    [
      'sertifikasi_id' => $request->id_sertifikasi,
      'nomor_surat' => '',
      'kode' => '05',
      'label' => $nama_pengajuan5,
      'tanggal' => $dateOnly,
      'status' => '',
      'id_status' => '',
      'catatan' => ''
    ],
  ]);

  foreach ($status_sertifikasi as $key => $value) {
    DetailPengajuanSertifikasiStatus::create($value);
  }

    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil verifikasi sertifikasi'
    ];
    return $hasil;
  }

  public function rejectSertifikasi(Request $request){
    $sertifikasi = Sertifikasi::where('id', $request->id_sertifikasi)->first();
    $sertifikasi->verifikasi = 2;
    $sertifikasi->catatan = $request->catatan;
    $sertifikasi->update();

    $fasilitasAngkatan = SertifikasiAngkatan::where('id', $sertifikasi->angkatan_id)->first();
    $fasilitasAngkatan->sisa_kuota = $fasilitasAngkatan->sisa_kuota + 1;
    $fasilitasAngkatan->update();
    
    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil tolak sertifikasi'
    ];
    return $hasil;
  }

  public function storeSttd(Request $request){
    $data = ([
      'id_sertifikasi' => $request->no_daftar,
      'nama_peserta' => $request->nama_peserta,
      'nik' => $request->nik,
      'nama_fasilitas' => $request->nama_fasilitas,
      'nomor_sttd' => $request->noSttd,
      'tanggal_permohonan' => $request->tgl_permohonan
  ]);
  SttdSertifikasi::create($data);

  $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
  $sertifikasi->status_pengajuan = 1;
  $sertifikasi->update();

  $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->no_daftar)
  ->where('kode', '01')->first();
  $statusPengajuan->nomor_surat = $request->noSttd;
  $statusPengajuan->status = 'selesai';
  $statusPengajuan->id_status = 1;
  $statusPengajuan->update();
  $hasil = [
    'status' => 'success',
    'message' => 'Berhasil menilai sertifikasi'
  ];
  return $hasil;

  }

  public function storeLph(Request $request){
    $data = ([
      'id_sertifikasi' => $request->no_daftar,
      'nama_peserta' => $request->nama_peserta,
      'nik' => $request->nik,
      'nama_fasilitas' => $request->nama_fasilitas,
      'nomor_sttd' => $request->nomor_sttd,
      'tanggal_audit' => $request->tgl_audit,
      'catatan' => $request->catatan,
      'status' => $request->status
    ]);
    LphSertifikasi::create($data);
    if($request->status == 0){
      $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
      $sertifikasi->status_pengajuan = 2;
      $sertifikasi->penilaian = 1;
      $sertifikasi->update();
    }else{
      $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
      $sertifikasi->status_pengajuan = 2;
      $sertifikasi->update();
    }


  $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->no_daftar)
  ->where('kode', '02')->first();
  $statusPengajuan->nomor_surat = $request->nomor_sttd;
  $statusPengajuan->status = 'selesai';
  $statusPengajuan->id_status = 1;
  $statusPengajuan->update();

    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil menilai sertifikasi'
    ];
    return $hasil;
  }

  public function storeSfk(Request $request){
    $data = ([
      'id_sertifikasi' => $request->no_daftar,
      'nama_peserta' => $request->nama_peserta,
      'nik' => $request->nik,
      'nama_fasilitas' => $request->nama_fasilitas,
      'nomor_sttd' => $request->nomor_sttd,
      'tanggal_audit' => $request->tanggal_audit,
      'tanggal_sidang_fatwa' => $request->tgl_sidang,
      'status' => $request->status,
      
    ]);
    FatwaKomisiSertifikasi::create($data);

    $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
    $sertifikasi->status_pengajuan = 3;
    $sertifikasi->update();

    $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->no_daftar)
    ->where('kode', '03')->first();
    $statusPengajuan->nomor_surat = $request->nomor_sttd;
    $statusPengajuan->status = 'selesai';
    $statusPengajuan->id_status = 1;
    $statusPengajuan->update();

    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil menilai sertifikasi'
    ];
    return $hasil;
  }

  public function storePkh(Request $request){
    $data = ([
      'id_sertifikasi' => $request->no_daftar,
      'nomor_sttd' => $request->nomor_sttd,
      'nama_peserta' => $request->nama_peserta,
      'nik' => $request->nik,
      'nama_fasilitas' => $request->nama_fasilitas,  
      'tanggal_audit' => $request->tanggal_audit,
      'tanggal_sidang_fatwa' => $request->tanggal_sidang_fatwa,
      'tanggal_ketetapan_halal' => $request->tgl_ketetapan_halal,
      'catatan' => $request->catatan,
      'status' => $request->status,      
    ]);
    ModelsKetetapanHalalSertifikasi::create($data);

    $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
    $sertifikasi->status_pengajuan = 4;
    $sertifikasi->update();

    $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->no_daftar)
    ->where('kode', '04')->first();
    //$statusPengajuan->nomor_surat = $request->nomor_ketetapan_surat;
    $statusPengajuan->status = 'selesai';
    $statusPengajuan->id_status = 1;
    $statusPengajuan->update();

    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil menilai sertifikasi'
    ];
    return $hasil;
  }

  public function storeSh(Request $request){

    //create sertifikat ke tabel
    $data = ([
      'id_sertifikasi' => $request->no_daftar,
      'nomor_sttd' => $request->nomor_sttd,
      'nama_peserta' => $request->nama_peserta,
      'nik' => $request->nik,
      'nama_fasilitas' => $request->nama_fasilitas,      
      'auditor' => $request->auditor,
      'tanggal_audit' => $request->tanggal_audit,
      'tanggal_sidang_fatwa' => $request->tanggal_sidang_fatwa,
      'tanggal_ketetapan_halal' => $request->tanggal_ketetapan_halal,
      'tanggal_terbit' => $request->tgl_terbit_halal,
      'nomor_sertifikat_halal' => $request->no_sertifikat,   
    ]);
    SertifikatHalalPeserta::create($data);

    // update status pengjuan sertifikat
    $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
    $sertifikasi->status_pengajuan = 5;
    $sertifikasi->penilaian = 9;
    $sertifikasi->no_sertifikat = $request->no_sertifikat;
    $sertifikasi->update();

    //update status pengajuan detail sertifikat
    $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->no_daftar)
    ->where('kode', '05')->first();
    $statusPengajuan->nomor_surat = $request->no_sertifikat;
    $statusPengajuan->status = 'selesai';
    $statusPengajuan->id_status = 1;
    $statusPengajuan->update();

    //update status final produk
    $detailProduk = $request->id_produk;
    foreach($detailProduk as $row){
      $id_produk = $row['id_produk'];
      $update = DetailProdukSertifikasi::where('id_produk', $id_produk)->first();
      $update->verifikasi = 2;
      $update->update();
    }




    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil menilai sertifikasi'
    ];
    return $hasil;
  }

  public function storeCppob(Request $request){
    $data = ([
      'id_sertifikasi' => $request->no_daftar,
      'nama_peserta' => $request->nama_peserta,
      'nik' => $request->nik,
      'nama_fasilitas' => $request->nama_fasilitas,
      'nomor_cppob' => $request->noCppob,
      'tanggal_terbit' => $request->tgl_terbit
  ]);
  MdCppob::create($data);

  $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
  $sertifikasi->status_pengajuan = 1;
  $sertifikasi->update();

  $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->no_daftar)
  ->where('kode', '01')->first();
  $statusPengajuan->nomor_surat = $request->noCppob;
  $statusPengajuan->status = 'selesai';
  $statusPengajuan->id_status = 1;
  $statusPengajuan->update();
  $hasil = [
    'status' => 'success',
    'message' => 'Berhasil menilai sertifikasi'
  ];
  return $hasil;
  }

  public function storeUjiLab(Request $request){

    $data = ([
      'id_sertifikasi' => $request->no_daftar,
      'nama_peserta' => $request->nama_peserta,
      'nik' => $request->nik_peserta,
      'nama_fasilitas' => $request->nama_fasilitasi,
      'nomor_cppob' => $request->nomor_cppob,
      'tanggal_terbit' => $request->tgl_terbit,
      'tanggal_uji_lab' => $request->tgl_uji_lab,
      'status' => $request->status
    ]);
    MdujiLab::create($data);

    $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
    $sertifikasi->status_pengajuan = 2;
    $sertifikasi->update();

    $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->no_daftar)
    ->where('kode', '02')->first();
    $statusPengajuan->nomor_surat = $request->noCppob;
    $statusPengajuan->status = 'selesai';
    $statusPengajuan->id_status = 1;
    $statusPengajuan->update();
    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil menilai sertifikasi'
    ];
    return $hasil;
  }

  public function storePNPB(Request $request){
    $data = ([
      'id_sertifikasi' => $request->no_daftar,
      'nama_peserta' => $request->nama_peserta,
      'nik' => $request->nik_peserta,
      'nama_fasilitas' => $request->nama_fasilitasi,
      'nomor_cppob' => $request->nomor_cppob,
      'tanggal_terbit' => $request->tgl_terbit,
      'tanggal_uji_lab' => $request->tgl_uji_lab,
      'tanggal_pembayaran' => $request->tgl_pembayaran,
      'nomor_bukti_pembayaran' => $request->no_bukti,
      'catatan' => $request->catatan,
      'status' => $request->status
    ]);
    MdPnpb::create($data);

    $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
    $sertifikasi->status_pengajuan = 3;
    $sertifikasi->update();

    $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->no_daftar)
    ->where('kode', '03')->first();
    $statusPengajuan->nomor_surat = $request->no_bukti;
    $statusPengajuan->status = 'selesai';
    $statusPengajuan->id_status = 1;
    $statusPengajuan->update();
    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil menilai sertifikasi'
    ];
    return $hasil;
  }

  public function storeNie(Request $request){
    $dataNie = new MdNie();
    $dataNie->nomor_izin_edar = $request->nie;
    $dataNie->id_sertifikasi = $request->id_sertif;
    $dataNie->save();

    $sertifikasi = Sertifikasi::where('id', $request->id_sertif)->first();
    $sertifikasi->status_pengajuan = 4;
    $sertifikasi->update();

    $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->id_sertif)
    ->where('kode', '04')->first();
    $statusPengajuan->nomor_surat = $request->nie;
    $statusPengajuan->status = 'selesai';
    $statusPengajuan->id_status = 1;
    $statusPengajuan->update();
    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil menilai sertifikasi'
    ];
    return $hasil;
  }

  public function storeSertifikatMd(Request $request){
    $data = MdNie::where('id_sertifikasi', $request->no_daftar)->where('nomor_izin_edar', $request->nomor_izin_edar)->first();
    $data->nama_peserta = $request->nama_peserta;
    $data->nik = $request->nik_peserta;
    $data->nama_fasilitas = $request->nama_fasilitasi;
    $data->nomor_cppob = $request->nomor_cppob;
    $data->tanggal_uji_lab = $request->tgl_uji_lab;
    $data->tanggal_pembayaran = $request->tanggal_pembayaran;
    $data->nomor_bukti_pembayaran = $request->nomor_bukti_pembayaran;
    $data->tanggal_terbit_sertifikat = $request->tgl_terbit_sertifikat;
    $data->tanggal_kadaluarsa_sertifikat = $request->tgl_kadaluarsa_sertifikat;
    $data->jenis_pangan = $request->jenis_pangan;
    $data->nama_dagang = $request->nama_dagang;
    $data->update();

    $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
    $sertifikasi->status_pengajuan = 5;
    $sertifikasi->penilaian = 9;
    $sertifikasi->update();

    $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->no_daftar)
    ->where('kode', '05')->first();
    $statusPengajuan->nomor_surat = $request->nomor_izin_edar;
    $statusPengajuan->status = 'selesai';
    $statusPengajuan->id_status = 1;
    $statusPengajuan->update();
    
    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil menilai sertifikasi'
    ];
    return $hasil;
  }

  public function storePermohonanHaki(Request $request){
    $data = ([
      'id_sertifikasi' => $request->no_daftar,
      'nama_peserta' => $request->nama_peserta,
      'nik' => $request->nik,
      'nama_fasilitas' => $request->nama_fasilitas,
      'nomor_sertifikat_diklat' => $request->noSertifikatDiklat,
      'nomor_permohonan_haki' => $request->noPermohonanHaki,
      'tanggal_permohonan' => $request->tgl_permohonan
  ]);
  PermohonanHaki::create($data);

  $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
  $sertifikasi->status_pengajuan = 1;
  $sertifikasi->update();

  $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->no_daftar)
  ->where('kode', '01')->first();
  $statusPengajuan->nomor_surat = $request->noPermohonanHaki;
  $statusPengajuan->status = 'selesai';
  $statusPengajuan->id_status = 1;
  $statusPengajuan->update();
  $hasil = [
    'status' => 'success',
    'message' => 'Berhasil menilai sertifikasi'
  ];
  return $hasil;

  }

  public function storePembayaranHaki(Request $request){
    //create data ke tabel pembayaran haki
    $data = ([
      'id_sertifikasi' => $request->no_daftar,
      'nama_peserta' => $request->nama_peserta,
      'nik' => $request->nik,
      'nama_fasilitas' => $request->nama_fasilitas,
      'nomor_sertifikat_diklat' => $request->nomor_sertifikat_diklat,
      'nomor_permohonan_haki' => $request->nomor_permohonan_haki,
      'tanggal_permohonan' => $request->tanggal_permohonan,
      'nomor_resi' => $request->no_resi,
      'tanggal_pembayaran' => $request->tgl_pembayaran,
      'catatan' => $request->catatan,
      'status' => $request->status
    ]);
    PembayaranHaki::create($data);

    //update status pengajuan ke pembayaran
    $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
    $sertifikasi->status_pengajuan = 2;
    $sertifikasi->update();

    // update status pengajuan detail
    $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->no_daftar)
    ->where('kode', '02')->first();
    $statusPengajuan->nomor_surat = $request->no_resi;
    $statusPengajuan->status = 'selesai';
    $statusPengajuan->id_status = 1;
    $statusPengajuan->update();
    
    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil menilai sertifikasi'
    ];
    return $hasil;
  }

  public function storeSertifikatHaki(Request $request){
    
    //create data ke tabel sertifikat haki
    $data = ([
      'id_sertifikasi' => $request->no_daftar,
      'nama_peserta' => $request->nama_peserta,
      'nik' => $request->nik,
      'nama_fasilitas' => $request->nama_fasilitas,
      'nomor_sertifikat_diklat' => $request->nomor_sertifikat_diklat,
      'nomor_permohonan_haki' => $request->nomor_permohonan_haki,
      'tanggal_permohonan' => $request->tanggal_permohonan,
      'nomor_resi' => $request->nomor_resi,
      'tanggal_pembayaran' => $request->tanggal_pembayaran,
      'tanggal_terbit' => $request->tgl_terbit,
      'nomor_sertifikat_haki' => $request->no_sertifikat
    ]);
    SertifikatHaki::create($data);

    //update status pengajuan ke pembayaran
    $sertifikasi = Sertifikasi::where('id', $request->no_daftar)->first();
    $sertifikasi->status_pengajuan = 3;
    $sertifikasi->penilaian = 9;
    $sertifikasi->update();

    // update status pengajuan detail
    $statusPengajuan = DetailPengajuanSertifikasiStatus::where('sertifikasi_id', $request->no_daftar)
    ->where('kode', '03')->first();
    $statusPengajuan->nomor_surat = $request->no_sertifikat;
    $statusPengajuan->status = 'selesai';
    $statusPengajuan->id_status = 1;
    $statusPengajuan->update();

    // update produk yang final acc
    $getSertifikat = SertifikatHaki::where('nomor_sertifikat_haki', $request->no_sertifikat)->first();
    $detailProduk = $request->id_produk;
    foreach($detailProduk as $row){
      $id_produk = $row['id_produk'];
      $update = DetailProdukSertifikasi::where('id_produk', $id_produk)->first();
      $update->verifikasi = 2;
      $update->update();
    }
    
    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil menilai sertifikasi'
    ];
    return $hasil;
  }

  public function getProdukUsahaSertifikasi($id){
    $get_produk = DetailProdukSertifikasi::select([
      'id_produk',
      'nama_produk'
    ])
    ->where('id_sertifikasi', $id)
    ->where('verifikasi', 1)->get();
    return $get_produk;
  }

  public function getKuotaAngkatan($id){
    $getKuotaAngkatan = SertifikasiAngkatan::select([
      'kuota',
      'sisa_kuota'
    ])->where('id', $id)->first();
    return $getKuotaAngkatan;
  }

  
  public function absensi($id)
  {
    $dataSertifikasi = Sertifikasi::where('id', $id)->first();
    $absenPeserta = $dataSertifikasi->absen;
    if ($absenPeserta==1)
    {
      $dataSertifikasi->absen = 0;
      $dataSertifikasi->update();
    }else{
      $dataSertifikasi->absen = 1;
      $dataSertifikasi->update();
    }
    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil update absensi'
    ];
    return $hasil;
    //$sertifikasi->update(['active' => $toggle]);
    
  }

  public function absensi2($id)
  {
    $dataSertifikasi = Sertifikasi::where('id', $id)->first();
    $absenPeserta = $dataSertifikasi->absen2;
    if ($absenPeserta==1)
    {
      $dataSertifikasi->absen2 = 0;
      $dataSertifikasi->update();
    }else{
      $dataSertifikasi->absen2 = 1;
      $dataSertifikasi->update();
    }
    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil update absensi'
    ];
    return $hasil;
    //$sertifikasi->update(['active' => $toggle]);
    
  }

  public function showAngkatan($id, Request $request)
  {
    $search = $request->get('search');
    $date = Carbon::now();
    $dateOnly = $date->format('Y-m-d');
    $pendamping_id = auth()->user()->profil_id;

    $data = SertifikasiAngkatan::select([
      'id',
      'fasilitas_id',
      'nama',
      'tanggal_mulai_pemberkasan',
      'tanggal_selesai_pemberkasan',
      'tanggal_bimbingan_mulai',
      'tanggal_bimbingan_selesai',
      'lokasi_pemberkasan',
      'lokasi_pelatihan',
      'kuota',
      'sisa_kuota',
    ])
    ->where('fasilitas_id', $id)->get();

    return response()->json([
      'success' => true,
      'data'    => $data
    ]);

  } 

  public function storeAngkatan(Request $request ){
    $data = ([
      'fasilitas_id' => $request->id_fasilitas_pengumuman,
      'nama' => $request->nama,
      'tanggal_mulai_pemberkasan' => $request->tanggal_mulai_pemberkasan,
      'tanggal_selesai_pemberkasan' => $request->tanggal_selesai_pemberkasan,
      'tanggal_bimbingan_mulai' => $request->tanggal_mulai_pelatihan,
      'tanggal_bimbingan_selesai' => $request->tanggal_selesai_pelatihan,
      'lokasi_pemberkasan' => $request->lokasi_pemberkasan,
      'lokasi_pelatihan' => $request->lokasi_pelatihan,
      'kuota' => $request->kuota,
      'sisa_kuota' => $request->kuota
    ]);
    SertifikasiAngkatan::create($data);

    // $kuotaSertifikasi = Facility::where('id', $id)->first();
    // $kuotaSertifikasi->jumlah_peserta = $kuotaSertifikasi->jumlah_peserta - $request->kuota;
    // $kuotaSertifikasi->update();

    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil membuat angkatan'
    ];
    return $hasil;
  }

  public function checkKuota(Request $request){ 
    // Mengambil nilai kuota utama
    $getkuotaUtama = Facility::select([
      'jumlah_peserta'
    ])
    ->where('id', $request->id_fasilitas)->first();
    
    // Mengambil nilai kuota terpakai
    $getKuota = SertifikasiAngkatan::select([
      \DB::raw("sum(kuota) as kuota_terpakai")
    ])->where('fasilitas_id', $request->id_fasilitas)->first();
    
    // Hitung kuota utama kurangi kuta terpkai
    $kuotaSisa = $getkuotaUtama->jumlah_peserta - $getKuota->kuota_terpakai;

    // Membuat kondisi Kuota terpakai
    if($request->input_nominal > $kuotaSisa){
        return response()->json([
          "kuota" => $kuotaSisa,
          "control" => "melebihi"
        ]);
    }else{
      return response()->json([
        "kuota" => $kuotaSisa,
        "control" => "lanjut"
      ]);
    }

  }

  public function getStep($id){
    
    $dataPendaftar = Sertifikasi::where('id', $id)->first();
    $status = $dataPendaftar->status_pengajuan + 1;
    return $status;
  }

public function cekKuotaHki($id){
    $jumPesertDaftar = Sertifikasi::where('fasilitas_id', $id)->count();
    $cekKuota = Facility::where('id', $id)->first();
    if($jumPesertDaftar >= $cekKuota->jumlah_peserta){
      return response()->json([
        'status'    => false
      ]);
    }else{
      return response()->json([
        'status'    => true
      ]);
    }
  }

  public function searchPesertaDesainMakanan(Request $request){
    $pendamping = auth()->user()->profil;
    $getFasilitas = Facility::select([
      'id'
    ])->where('id', $request->is_fasilitas)->first();

    $query = ProfilUsaha::select([
      'ref_sertifikasi.id',
      'users_profil_usaha.user_id',
      'users.username',
      'users.name',
      'users_profil_usaha.nama_komersil',
      'users_profil_usaha.alamat_usaha',
      'users_profil_usaha.jenis_usaha',
    ])
    ->join('ref_sertifikasi','users_profil_usaha.id','=','ref_sertifikasi.profil_usaha_id')
    ->join('users','ref_sertifikasi.user_id','=','users.id')
    ->join('peserta_kelompok_sasaran','users.profil_id','=','peserta_kelompok_sasaran.peserta_id')
    ->whereNull('ref_sertifikasi.angkatan_id')
    ->where('peserta_kelompok_sasaran.pendamping_id', $pendamping->id)
    ->where('ref_sertifikasi.fasilitas_id', $getFasilitas->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'users.username',
      'users.name',
      'users_profil_usaha.nama_komersil'
    ]);

    $result = $requestSearchQuery->result(['*']);
      return FacilityInfoResource::collection($result);
  }

  public function storePesertaDesainMakanan(Request $request){
    $pendamping = auth()->user()->profil;
    $dataPeserta = $request->peserta;
    foreach($dataPeserta as $row){
      $id_sertifikasi = $row['id_sertifikasi'];
      $update = Sertifikasi::where('id', $id_sertifikasi)->first();
      
      $update->angkatan_id = 0;
      $update->pendamping_id = $pendamping->id;
      $update->update();
    }

    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil menambahkan peserta'
    ];
    return $hasil;

  }

  public function showPesertaDesainMakanan(Request $request)
     {
      $pendamping = auth()->user()->profil;
      $search = $request->get('search');
      $date = Carbon::now();
      $dateOnly = $date->format('Y-m-d');

      $query = Sertifikasi::select([
        'ref_sertifikasi.id',
        'ref_Sertifikasi.fasilitas_id',
        'ref_sertifikasi.verifikasi',
        'users.username',
        'users.name'
      ])
      ->join('users', 'ref_sertifikasi.user_id','=','users.id')
      ->join('peserta_kelompok_sasaran','users.profil_id','=','peserta_kelompok_sasaran.peserta_id')   
      
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(users.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(users.username) like '%" . strtoupper($search) . "%'");
        });
      })
      ->where('ref_sertifikasi.angkatan_id', 0)
      ->where('peserta_kelompok_sasaran.pendamping_id', $pendamping->id)
      ->where('fasilitas_id', $request->fasilitas_id)
      ->get();
      $result = json_encode([
        'data' => $query
      ]);
      return $result;

    }
    public function allData(Request $request)
    {
      $profil = auth()->user()->profil;      
  
      $query = Sertifikasi::select([
        'ref_sertifikasi.id',
        'ref_sertifikasi.is_ikm as verifikasi',
        'ref_sertifikasi.fasilitas_id',
        'ref_fasilitas.description',
        'user_id',
        'users.username',
        'users.name',
        'users.profil_id as peserta_id',
        'ref_sertifikasi.berkas_persyaratan'
      ])
      ->join('users','ref_sertifikasi.user_id','=','users.id')
      ->join('ref_fasilitas','ref_sertifikasi.fasilitas_id','=','ref_fasilitas.id')
      ->where('ref_fasilitas.nama_kegiatan', 492)
      ->whereIn('ref_sertifikasi.verifikasi', ['0','1']);

      if($profil->is_tugas == 1){
        $query = $query->join('peserta_ikm', 'ref_sertifikasi.id','=','peserta_ikm.id_sertifikasi');
        $query = $query->where('peserta_ikm.id_desainer', $profil->id);
      }
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'users.username',
        'users.name',
        'ref_fasilitas.description'
      ]);
  
      $result = $requestSearchQuery->result(['*']);
      return SertifikasiInfoResource::collection($result);
      
    }

    public function verifikasiIkm(Request $request)
    {
      // Ambil data peserta
      $peserta = ProfilPeserta::where('nik', $request->slug['nik'])->first();
      
      //JIKA PESERTA TERVERIFIKASI
      if($request->verifikasi == 1){
        $create = ([
          'nik' => $request->slug['nik'],
          'id_sertifikasi' => $request->slug['id'],
          'tanggal_pertemuan' => $request->tanggal_pertemuan,
          'status' => $request->verifikasi,
          'catatan' => $request->catatan,
          'id_desainer' => $request->nama_desainer
        ]);
        PesertaIkm::create($create);
      }


      $update = Sertifikasi::where('id', $request->slug['id'])->first();
      $update->is_ikm = $request->verifikasi;
      $update->verifikasi = $request->verifikasi;
      $update->catatan = $request->noteVerifikasi;
      $update->update();

      // $message = "Hai, {$peserta->nama}<br><br>Selamat Pengajuan Desain Makanan anda telah terverifikasi IKM dan jadwal pertemuan anda :<br> {$request->tanggal_pertemuan}. Jadwal bisa di cek di sistem Jakpreneur, silahkan login";
      //   $whatsAppService = new WhatsappApi();
      //   $post = [
      //     'phone'   => phone_format($peserta->ponsel),
      //     'message' => $message,
      //     'spintax' => true
      //   ];
      //   $whatsAppService->sendMessage($post);
      
      $hasil = [
        'status' => 'success',
        'message' => 'Berhasil verifikasi peserta'
      ];
      return $hasil;
    }

    public function hasilKonsultasiIkm(Request $request)
    {
      $updateKonsultasi = PesertaIkm::where('nik', $request->slug['nik'])->where('id_sertifikasi', $request->slug['id'])->first();
      $updateKonsultasi->is_konsultasi = 1;
      $updateKonsultasi->catatan = $request->catatan;
      $updateKonsultasi->update();

      $updateSertifikasiStatus = 
      $update = Sertifikasi::where('id', $updateKonsultasi->id_sertifikasi)->first();
      $update->is_ikm = 3;
      $update->update();

      // $message = "Hai, {$peserta->nama}<br><br>Selamat Pengajuan Desain Makanan anda telah terverifikasi IKM dan jadwal pertemuan anda :<br> {$request->tanggal_pertemuan}. Jadwal bisa di cek di sistem Jakpreneur, silahkan login";
      //   $whatsAppService = new WhatsappApi();
      //   $post = [
      //     'phone'   => phone_format($peserta->ponsel),
      //     'message' => $message,
      //     'spintax' => true
      //   ];
      //   $whatsAppService->sendMessage($post);
      
      $hasil = [
        'status' => 'success',
        'message' => 'Berhasil Melakukan Konsultasi'
      ];
      return $hasil;
    }

    public function StoreUrlIkm(Request $request)
    {
      // Ambil data peserta
      $peserta = ProfilPeserta::where('nik', $request->slug['nik'])->first();
      
      // UPDATE CATATAN
      $update = PesertaIkm::where('id_sertifikasi', $request->slug['id'])->where('nik', $request->slug['nik'])->first();
      $update->url_desain = $request->url;
      $update->update();

      //UPDATE STATUS
      $updateSertifikasi = Sertifikasi::where('id', $request->slug['id'])->first();
      $updateSertifikasi->is_ikm = 4;
      $updateSertifikasi->update();

      // $message = "Hai, {$peserta->nama}<br><br>Selamat, Desain makanan bisa di download di link berikut : <br> {$request->url} dan URL download juga bisa di cek di sistem Jakpreneur, silahkan login";
      // $whatsAppService = new WhatsappApi();
      // $post = [
      //   'phone'   => phone_format($peserta->ponsel),
      //   'message' => $message,
      //   'spintax' => true
      // ];
      // $whatsAppService->sendMessage($post);
      
      $hasil = [
        'status' => 'success',
        'message' => 'Berhasil Mengirim Url Desain'
      ];
      return $hasil;
    }

    public function verifikasiBerkasIkm(Request $request)
    {
      $peserta = ProfilPeserta::where('nik', $request->slug['nik'])->first();
      
      
      if($request->verifikasiBerkas == 6){
        $status = 1;
      }else{
        $status = 2;
      }
      
      // UPDATE CATATAN
      $update = PesertaIkm::where('id_sertifikasi', $request->slug['id'])->where('nik', $request->slug['nik'])->first();
      $update->is_upload_berkas = $status;
      $update->update();

      //UPDATE STATUS
      $updateSertifikasi = Sertifikasi::where('id', $request->slug['id'])->first();
      $updateSertifikasi->is_ikm = $request->verifikasiBerkas;
      $updateSertifikasi->update();

      // $message = "Hai, {$peserta->nama}<br><br>Selamat, Desain makanan bisa di download di link berikut : <br> {$request->url} dan URL download juga bisa di cek di sistem Jakpreneur, silahkan login";
      // $whatsAppService = new WhatsappApi();
      // $post = [
      //   'phone'   => phone_format($peserta->ponsel),
      //   'message' => $message,
      //   'spintax' => true
      // ];
      // $whatsAppService->sendMessage($post);
      
      $hasil = [
        'status' => 'success',
        'message' => 'Berhasil Verifikasi Berkas Persyaratan'
      ];
      return $hasil;
    }

    public function storeBillingIkm(Request $request){
      // Ambil data peserta
      $peserta = ProfilPeserta::where('nik', $request->slug['nik'])->first();
      
      // UPDATE CATATAN
      $update = PesertaIkm::where('id_sertifikasi', $request->slug['id'])->where('nik', $request->slug['nik'])->first();
      $update->is_pembayaran = 1;
      $update->no_billing = $request->no_billing;
      $update->no_permohonan = $request->no_permohonan;
      $update->update();

      //UPDATE STATUS
      $updateSertifikasi = Sertifikasi::where('id', $request->slug['id'])->first();
      $updateSertifikasi->no_billing = $request->no_billing;
      $updateSertifikasi->no_permohonan = $request->no_permohonan;
      $updateSertifikasi->is_ikm = 5;
      $updateSertifikasi->update();

      // $message = "Hai, {$peserta->nama}<br><br>Selamat, Desain makanan bisa di download di link berikut : <br> {$request->url} dan URL download juga bisa di cek di sistem Jakpreneur, silahkan login";
      // $whatsAppService = new WhatsappApi();
      // $post = [
      //   'phone'   => phone_format($peserta->ponsel),
      //   'message' => $message,
      //   'spintax' => true
      // ];
      // $whatsAppService->sendMessage($post);
      
      $hasil = [
        'status' => 'success',
        'message' => 'Berhasil Mengirim No Billing dan Permohanan'
      ];
      return $hasil;
    }

    public function storeSertifikatHki(Request $request){
      // Ambil data peserta
      $peserta = ProfilPeserta::where('nik', $request->slug['nik'])->first();
      
      // UPDATE CATATAN
      $update = PesertaIkm::where('id_sertifikasi', $request->slug['id'])->where('nik', $request->slug['nik'])->first();
      $update->is_sertifikat = 1;
      $update->omset = $request->omsetPeserta;
      $update->update();

      //UPDATE STATUS
      $updateSertifikasi = Sertifikasi::where('id', $request->slug['id'])->first();
      $updateSertifikasi->is_ikm = 9;
      $updateSertifikasi->no_sertifikat = $request->no_sertifikat;
      $updateSertifikasi->update();

      // $message = "Hai, {$peserta->nama}<br><br>Selamat, Desain makanan bisa di download di link berikut : <br> {$request->url} dan URL download juga bisa di cek di sistem Jakpreneur, silahkan login";
      // $whatsAppService = new WhatsappApi();
      // $post = [
      //   'phone'   => phone_format($peserta->ponsel),
      //   'message' => $message,
      //   'spintax' => true
      // ];
      // $whatsAppService->sendMessage($post);
      
      $hasil = [
        'status' => 'success',
        'message' => 'Berhasil Mengirim Sertifikat HKI'
      ];
      return $hasil;
    }

    public function destroyPesertaAngkatan(Request $request){
      $update = Sertifikasi::where('id', $request->sertifikasi)->first();
      
      $update->angkatan_id = '';
      $update->pendamping_id = '';
      $update->update();

      $hasil = [
        'status' => 'success',
        'message' => 'Berhasil menghapus peserta angkatan'
      ];
      return $hasil;
    }

    public function showWaitingList(Request $request){

      $pendamping = auth()->user()->profil;
      $getFasilitas = SertifikasiAngkatan::select([
      'fasilitas_id'
    ])->where('id', $request->is_angkatan)->first();

    $query = ProfilUsaha::select([
      'ref_sertifikasi.id',
      'users_profil_usaha.user_id',
      'users.username',
      'users.name',
      'users_profil_usaha.nama_komersil',
      'users_profil_usaha.alamat_usaha',
      'users_profil_usaha.jenis_usaha',
    ])
    ->join('ref_sertifikasi','users_profil_usaha.id','=','ref_sertifikasi.profil_usaha_id')
    ->join('users','ref_sertifikasi.user_id','=','users.id')
    ->join('peserta_kelompok_sasaran','users.profil_id','=','peserta_kelompok_sasaran.peserta_id')
    ->whereNotNull('ref_sertifikasi.angkatan_id')
    ->where('ref_sertifikasi.verifikasi', 0)
    ->where('peserta_kelompok_sasaran.pendamping_id', $pendamping->id)
    ->where('ref_sertifikasi.fasilitas_id', $getFasilitas->fasilitas_id);
    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'users.username',
      'users.name',
      'users_profil_usaha.nama_komersil'
    ]);

    $result = $requestSearchQuery->result(['*']);
    return FacilityInfoResource::collection($result);
    }

    public function destroyPesertaWaitList(Request $request){
      $update = Sertifikasi::where('id', $request->undefined)->first();
      
      $update->angkatan_id = '';
      $update->pendamping_id = '';
      $update->update();

      $hasil = [
        'status' => 'success',
        'message' => 'Berhasil menghapus peserta waiting list'
      ];
      return $hasil;
    }

    public function searchValidateSertifikasi(Request $request){
  
      $query = ProfilUsaha::select([
        'ref_sertifikasi.id',
        'users_profil_usaha.user_id',
        'users.username',
        'users.name',
        'users_profil_usaha.nama_komersil',
        'users_profil_usaha.alamat_usaha',
        'users_profil_usaha.jenis_usaha',
      ])
      ->join('ref_sertifikasi','users_profil_usaha.id','=','ref_sertifikasi.profil_usaha_id')
      ->join('users','ref_sertifikasi.user_id','=','users.id')
      ->join('peserta_kelompok_sasaran','users.profil_id','=','peserta_kelompok_sasaran.peserta_id')
      ->where('ref_sertifikasi.angkatan_id', $request->is_angkatan)
      ->where('ref_sertifikasi.is_kasatpel', 0)
      ->where('ref_sertifikasi.absen', 1)
      ->where('ref_sertifikasi.status_pengajuan', 0);
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'users.username',
        'users.name',
        'users_profil_usaha.nama_komersil'
      ]);
  
      $result = $requestSearchQuery->result(['*']);
      return FacilityInfoResource::collection($result);
    }

    public function storeValidasiPeserta(Request $request){

      // AMBIL DATA SERTIFIKASI ANGKATAN
      $getDataAngkatan = SertifikasiAngkatan::select([
        'id',
        'pendamping_id',
      ])->where('id', $request->angkatan_id)->first();
      
      // UPDATE DATA SERTIFIKASI PESERTA ANGKATAN DAN PENDAMPING
      $dataPeserta = $request->peserta;
      foreach($dataPeserta as $row){
        $id_sertifikasi = $row['id_sertifikasi'];
        $update = Sertifikasi::where('id', $id_sertifikasi)->first();
        
        $update->is_kasatpel = 1;
        $update->update();
      }
  
      $hasil = [
        'status' => 'success',
        'message' => 'Berhasil validasi peserta'
      ];
      return $hasil;
    }

    public function pesertaMundur(Request $request){
      $update = Sertifikasi::where('id', $request->id_sertifikasi)->first();
      $update->verifikasi = 8;
      $update->pendamping_id = '';
      $update->angkatan_id = '';
      $update->is_ikm = 0;
      $update->is_kasatpel = 0;
      $update->no_billing = '';
      $update->no_permohonan = '';
      $update->no_sertifikat = '';
      $update->catatan = $request->alasan;
      $update->update();

      $hasil = [
        'status' => 'success',
        'message' => 'Berhasil untuk tidak melanjutkan proses'
      ];
      return $hasil;
    }

    public function getOmsetPeserta(){
      $date = Carbon::now();
      $year = $date->format('Y');
      $peserta_id =  auth()->user()->profil->id;
      $table = \DB::table('peserta_indikators');
      $query = $table->where('peserta_id', $peserta_id)->whereRaw("to_char(TANGGAL_INPUT, 'yyyy') <= $year")->where('jenis_indikator', 'omset')->get();

      return $query->sum('nilai');
    }

    public function getOmsetPesertaSertifikat(Request $request){
      $date = Carbon::now();
      $year = $date->format('Y');
      $peserta_id =  $request->id_peserta;
      $table = \DB::table('peserta_indikators');
      $query = $table->where('peserta_id', $peserta_id)->whereRaw("to_char(TANGGAL_INPUT, 'yyyy') <= $year")->where('jenis_indikator', 'omset')->get();

      return $query->sum('nilai');
    }

    public function getProfileDesainer(){
      $query = ProfilAdminIkm::select([
        'id',
        'nama as nama_desainer'
      ])->where('is_tugas', 1)->where('active', 1)->get();
      return $query;
    }

    public function uploadBerkasUlang(Request $request){
      $file = $request->file('file_berkas');
      $update = Sertifikasi::where('id', $request->slug)->first();
      $exist = \DB::table('media')->where('model_id', $request->slug)->where('collection_name', 'dokumen persyaratan hki dan desain makanan')->first();
      if($exist){
        \DB::table('media')->where('model_id', $request->slug)->where('collection_name', 'dokumen persyaratan hki dan desain makanan')->delete();
        $update->is_ikm = 4;
        $update->verifikasi = 1;
        $update->catatan = '';
        $update->berkas_persyaratan = 1;
        $update->update();
        $update->addMedia($file)->toMediaCollection('dokumen persyaratan hki dan desain makanan');
      }else{
        $update->berkas_persyaratan = 1;
        $update->addMedia($file)->toMediaCollection('dokumen persyaratan hki dan desain makanan');
      }
      

        $hasil = [
          'status' => 'success',
          'message' => 'Berhasil upload persyaratan ulang'
        ];
        return $hasil;
    }
    

}