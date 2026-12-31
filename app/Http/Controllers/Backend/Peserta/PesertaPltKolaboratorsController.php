<?php

namespace App\Http\Controllers\Backend\Peserta;

use Gate;
use Carbon\Carbon;
use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Models\PelatihanWUIB;
use App\Models\PltKolaborator;
use App\Utils\RequestSearchQuery;
use App\Models\PesertaPltKolaborator;  
use App\Models\PesertaPelatihanWuib; 

use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PelatihanKolaborasiAkanResource;
use App\Http\Resources\PesertaPelatihanKolaborasiResource;
use App\Http\Resources\PesertaPelatihanKolaborasiSudahResource;
use App\Http\Resources\PesertaPelatihanWuibResource;
use App\Models\V2\ProfilUsaha;

class PesertaPltKolaboratorsController extends BackendController
{
  public function list(Request $request)
  {
    $dateNow = Carbon::today()->toDateString();
    $skpd_wnk = optional(optional(auth()->user()->profil)->skpd);
    $kd_skpd = $skpd_wnk->kode;
    // $skpd_pml = optional(auth()->user()->profil)->pelatihan_skpd_kode;
    $skpd_wub = optional(auth()->user()->profil)->pelatihan_skpd_kode;
    $skpd_id = optional(auth()->user()->profil)->pelatihan_skpd_id;
    // dd($skpd_wub, $skpd_wnk);

    $query = PltKolaborator::query()
      ->select([
        'ref_pelatihan_kolaborator.id',
        'ref_pelatihan_kolaborator.nama_penyelenggara',
        'ref_pelatihan_kolaborator.nama_pelatihan',
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.lokasi_pelatihan,0,3999)) as lokasi_pelatihan'),
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.keterangan_pelatihan,0,3999)) as keterangan_pelatihan'),
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        'ref_pelatihan_kolaborator.jumlah_kuota',
        'ref_pelatihan_kolaborator.created_by',
        'profil_admin.nama',
        // 'ref_pelatihan_kolaborator.nama_penyelenggara',
        'peserta_pelatihan_kolaborasi.status_validasi',
        'peserta_pelatihan_kolaborasi.created_at as created_peserta_pelatihan_kolab',
        'ref_pelatihan_kolaborator.created_at as created_ref_kolaborasi'
      ])
      ->join('profil_admin', 'profil_admin.nrk', '=', 'ref_pelatihan_kolaborator.created_by')
      ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
      ->leftJoin('ref_penyelenggara', 'ref_penyelenggara.id', '=', 'ref_pelatihan_kolaborator.nama_penyelenggara')
      ->leftJoin('peserta_pelatihan_kolaborasi', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id', '=', 'ref_pelatihan_kolaborator.id');
    // ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_pelatihan_kolaborasi.peserta_id')
    // ->leftjoin('ref_pelatihan', 'ref_pelatihan.skpd_id', '=', 'ref_skpd.id');

    if (!empty($kd_skpd)) {
      if ($skpd_wnk->kode_baru !== ' ') {
        $kodes = explode(', ', $skpd_wnk->kode_baru);
        $query = $query->where(function ($q) use ($kodes, $kd_skpd) {
          $q = $q->whereIn('ref_skpd.kode', $kodes)->orWhere('ref_skpd.kode', $kd_skpd);
        });
      } else {
        $skpd_ids = $this->mappingSkpd($kd_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        }
      }
    } else if (!empty($skpd_wub)) {
      $skpd_ids = $this->mappingSkpd($skpd_wub);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    } else if (!empty($skpd_id)) {
      $skpd = Skpd::find($skpd_id);
      $skpd_ids = $this->mappingSkpd($skpd->kode);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    } else {
      $query = $query->join('ref_pelatihan', 'ref_pelatihan.skpd_id', '=', 'ref_skpd.id');
    }

    $query = $query->whereDate("tanggal_pelatihan", ">=", config('database.default') == 'mysql' ? $dateNow : \DB::raw("TO_DATE('" . $dateNow . "','yyyy-mm-dd')"))
      //  ->where('peserta_pelatihan_kolaborasi.peserta_id', '!=', optional(auth()->user()->profil)->id)
      ->groupBy([
        'ref_pelatihan_kolaborator.id',
        'ref_pelatihan_kolaborator.nama_penyelenggara',
        'ref_pelatihan_kolaborator.nama_pelatihan',
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.lokasi_pelatihan,0,3999))'),
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.keterangan_pelatihan,0,3999))'),
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        'ref_pelatihan_kolaborator.jumlah_kuota',
        'ref_pelatihan_kolaborator.created_by',
        'profil_admin.nama',
        // 'ref_pelatihan_kolaborator.nama_penyelenggara',
        'peserta_pelatihan_kolaborasi.status_validasi',
        'peserta_pelatihan_kolaborasi.created_at',
        'ref_pelatihan_kolaborator.created_at'
      ])
      ->orderBy('peserta_pelatihan_kolaborasi.created_at', 'DESC');

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_pelatihan_kolaborator.nama_penyelenggara',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      'ref_pelatihan_kolaborator.lokasi_pelatihan',
      'ref_pelatihan_kolaborator.keterangan_pelatihan',
      'ref_pelatihan_kolaborator.tanggal_pelatihan',
      'ref_pelatihan_kolaborator.jumlah_kuota',
      'ref_pelatihan_kolaborator.created_by',
      'profil_admin.nama',
      'ref_penyelenggara.nama_penyelenggara'
    ]);

    return $requestSearchQuery->result([]);
  }

  public function getPelatihanAkan(Request $request)
  {
   // dd('getPelatihanAkan');
    $dateNow = Carbon::today()->toDateString();
    $search = $request->get('search');
    $jenis = $request->get('jenis');  //jenis usaha dari pilihan filter
    $skpd_id =  $request->get('skpd');  //id skpd
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_pelatihan_kolaborator.created_at',
      'nama' => 'ref_pelatihan_kolaborator.nama_pelatihan',
      'lokasi' => 'ref_pelatihan_kolaborator.lokasi_pelatihan',
      'skpd' => 'ref_skpd.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_pelatihan_kolaborator.nama_pelatihan' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');

    $query = PltKolaborator::query()
      ->select([
        'ref_pelatihan_kolaborator.id',
        'ref_pelatihan_kolaborator.skpd_id',
        'ref_pelatihan_kolaborator.is_pelatihan_ksbb',
        'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
        'ref_pelatihan_kolaborator.nama_penyelenggara',
        'ref_pelatihan_kolaborator.nama_pelatihan',
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.lokasi_pelatihan,0,3999)) as lokasi_pelatihan'),
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.keterangan_pelatihan,0,3999)) as keterangan_pelatihan'),
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        'ref_pelatihan_kolaborator.jumlah_kuota',
        'ref_pelatihan_kolaborator.created_by',
        'ref_pelatihan_kolaborator.created_at'
      ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
      // ->join('ref_penyelenggara', 'ref_penyelenggara.id', '=', 'ref_pelatihan_kolaborator.nama_penyelenggara')
      ->whereDate("tanggal_pelatihan", ">=", config('database.default') == 'mysql' ? $dateNow : \DB::raw("TO_DATE('" . $dateNow . "','yyyy-mm-dd')"))
      ->when($skpd_id, function ($query, $skpd_id) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        return $query->whereIn('ref_skpd.id', $skpd_ids);
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_pelatihan_kolaborator.nama_pelatihan) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pelatihan_kolaborator.lokasi_pelatihan) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    $request->merge(['req_today' => $dateNow]);
    $cache_key = PltKolaborator::CACHE_TAG . '-listakan-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PltKolaborator::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $query, $perpage) {
      if (!$page) {
        return $query->get();
      }
      return $query->paginate($perpage);
    });

    return PelatihanKolaborasiAkanResource::collection($data);
  }

  /**
   * @param StorePesertaPltKolaborator Request $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $peserta_id = optional(auth()->user()->profil)->id;

    // cek apakah peserta sudah ikut pelatihan apa belum
    $cek_pelatihan = PesertaPltKolaborator::where([
      "peserta_id" => $peserta_id,
      "pelatihan_kolab_id" =>  $request->pelatihan
    ])
      ->get();
    if ($cek_pelatihan) {
      $cek_pelatihan = $cek_pelatihan->toArray();

      if ($cek_pelatihan) {

        return $this->redirectResponse($request, 'Pelatihan yang anda pilih gagal di simpan, Anda Sudah Mengikuti Pelatihan Ini.', 'error');
      } else {

        $data = [
          "peserta_id" => $peserta_id,
          "pelatihan_kolab_id" =>  $request->pelatihan
        ];

        $saved = PesertaPltKolaborator::create($data);

        // $get_kuota = $request->jumlah_kuota;
        // $min_kuota = $get_kuota - 1;

        // $saved = PltKolaborator::where('id', $request->pelatihan)->update(['jumlah_kuota' => $min_kuota]);

        return $saved ? $this->redirectResponse($request, 'Pelatihan yang anda pilih berhasil tersimpan.', 'success', $data) : $this->redirectResponse($request, 'Pelatihan yang anda pilih gagal di simpan.', 'error');
      }
    }
  }

  public function mendaftarPelatihan(Request $request)
  {
    // cek apakah peserta sudah ikut pelatihan apa belum
    $cek_pelatihan = PesertaPltKolaborator::where([
      "peserta_id" => $request->peserta_id,
      "pelatihan_kolab_id" =>  $request->pelatihan_kolab_id,
    ])->first();
    if ($cek_pelatihan) {
      return response()->json(['status' => false, 'message' => 'Pendaftaran Pelatihan Tidak Dapat Diproses! Peserta sudah/sedang mengikuti pelatihan tersebut.'], 504);
    }

    //cek quota pelatihan
    $pelatihan = PltKolaborator::find($request->pelatihan_kolab_id);
    $quota = $pelatihan ? $pelatihan->jumlah_kuota : 0;
    $jumlah_peserta = PesertaPltKolaborator::where('pelatihan_kolab_id', $request->pelatihan_kolab_id)->count();
    if (($quota - $jumlah_peserta) <= 0) return response()->json(['status' => false, 'message' => 'Pendaftaran Pelatihan Tidak Dapat Diproses! Quota peserta sudah penuh.'], 504);

    $data = request()->validate([
      "peserta_id" => 'required',
      "pelatihan_kolab_id" =>  'required'
    ]);
    $saved = PesertaPltKolaborator::create($data);

    return $saved ? response()->json(['status' => true, 'data' => new PesertaPelatihanKolaborasiResource($saved), 'message' => 'Pendaftaran Pelatihan Peserta BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Pendaftaran Pelatihan Peserta GAGAL disimpan!'], 504);
  }

  public function batalkanPendaftaran(PesertaPltKolaborator $model)
  {
    $deleted = $model->delete();
    return $deleted ? response()->json(['status' => true, 'data' => new PesertaPelatihanKolaborasiResource($model), 'message' => 'Data pendaftaran pelatihan BERHASIL dihapus!'], 200) : response()->json(['status' => false, 'message' => 'Data pendaftaran pelatihan GAGAL dihapus!'], 504);
  }

  public function getPelatihanSudah($profilUsahaID, Request $request)
  {
   if(empty($profilUsahaID)){
    $profil = auth()->user()->profil;
    $idSaya = $profil->id;
   }else{
    $profil = $profilUsahaID;
    $getPesertaID = ProfilUsaha::select([
      'users.profil_id as peserta_id'
    ])
    ->join('users', 'users_profil_usaha.user_id','=','users.id')
    ->where('users_profil_usaha.id', $profil)
    ->first();
  
     $idSaya = $getPesertaID->peserta_id;
   }
  
   
    $search = $request->get('search');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_pelatihan_kolaborator.created_at',
      'nama' => 'ref_pelatihan_kolaborator.nama_pelatihan',
      'lokasi' => 'ref_pelatihan_kolaborator.lokasi_pelatihan',
      'skpd' => 'ref_skpd.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_pelatihan_kolaborator.nama_pelatihan' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $query = PesertaPltKolaborator::select([
      'peserta_pelatihan_kolaborasi.id',
      'peserta_pelatihan_kolaborasi.peserta_id',
      'peserta_pelatihan_kolaborasi.pelatihan_kolab_id',
      'peserta_pelatihan_kolaborasi.status_validasi', //null:menuggu, 1:terverifikasi, 2: tervalidasi
      'peserta_pelatihan_kolaborasi.status_absensi', //menunggu,hadir,absen
      'peserta_pelatihan_kolaborasi.catatan',
      'peserta_pelatihan_kolaborasi.created_at',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      'ref_pelatihan_kolaborator.lokasi_pelatihan',
    ])
      ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
      ->where('peserta_pelatihan_kolaborasi.peserta_id', $idSaya)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_pelatihan_kolaborator.nama_pelatihan) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pelatihan_kolaborator.lokasi_pelatihan) like '%" . strtoupper($search) . "%'");
        });
      })
     
      ->orderBy($orderColumn, $orderDirection);
 
    $cache_key = PesertaPltKolaborator::CACHE_TAG . '-list-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
   
    $data = cache()->tags([PesertaPltKolaborator::CACHE_TAG . $idSaya])->remember($cache_key, $cache_time, function () use ($page, $query, $perpage) {
      if (!$page) {
        return $query->get();
      }
      return $query->paginate($perpage);
    });

   
    return PesertaPelatihanKolaborasiSudahResource::collection($data);
  }

  public function getPelatihanWuib($profilUsahaID, Request $request)
  {
   if(empty($profilUsahaID)){
    $profil = auth()->user()->profil;
    $idSaya = $profil->id;
   }else{
    $profil = $profilUsahaID;
    $getPesertaID = ProfilUsaha::select([
      'users.profil_id as peserta_id'
    ])
    ->join('users', 'users_profil_usaha.user_id','=','users.id')
    ->where('users_profil_usaha.id', $profil)
    ->first();
  
     $idSaya = $getPesertaID->peserta_id;
   }
  
   
    $search = $request->get('search');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_pelatihan_kolaborator.created_at',
      'nama' => 'ref_pelatihan_kolaborator.nama_pelatihan',
      'lokasi' => 'ref_pelatihan_kolaborator.lokasi_pelatihan',
      'skpd' => 'ref_skpd.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_pelatihan_kolaborator.nama_pelatihan' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
  /*  
    $query = PesertaPltKolaborator::select([
      'peserta_pelatihan_kolaborasi.id',
      'peserta_pelatihan_kolaborasi.peserta_id',
      'peserta_pelatihan_kolaborasi.pelatihan_kolab_id',
      'peserta_pelatihan_kolaborasi.status_validasi', //null:menuggu, 1:terverifikasi, 2: tervalidasi
      'peserta_pelatihan_kolaborasi.status_absensi', //menunggu,hadir,absen
      'peserta_pelatihan_kolaborasi.catatan',
      'peserta_pelatihan_kolaborasi.created_at',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      'ref_pelatihan_kolaborator.lokasi_pelatihan',
    ])
      ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
      ->where('peserta_pelatihan_kolaborasi.peserta_id', $idSaya)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_pelatihan_kolaborator.nama_pelatihan) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pelatihan_kolaborator.lokasi_pelatihan) like '%" . strtoupper($search) . "%'");
        });
      })
     
      ->orderBy($orderColumn, $orderDirection);
    */ 
    
    $query = PesertaPelatihanWuib::select([
       'PESERTA_PELATIHAN_WUIB.ID', 'PESERTA_PELATIHAN_WUIB.NIK', 'PESERTA_PELATIHAN_WUIB.PROFIL_USAHA_ID', 'PESERTA_PELATIHAN_WUIB.NAMA', 'PESERTA_PELATIHAN_WUIB.NAMA_USAHA'
     , 'REF_PELATIHAN_WUIB_ANGKATAN.NAMA as nama_angkatan', 'REF_PELATIHAN_WUIB_ANGKATAN.LOKASI_PELATIHAN', 'REF_PELATIHAN_WUIB_ANGKATAN.KUOTA'
		 , 'REF_PELATIHAN_WUIB.NAMA_PELATIHAN', 'REF_PELATIHAN_WUIB.NAMA_PENYELENGGARA', 'REF_SKPD.NAMA as nama_skpd'
    ])
    ->join('REF_PELATIHAN_WUIB_ANGKATAN','REF_PELATIHAN_WUIB_ANGKATAN.ID','=','PESERTA_PELATIHAN_WUIB.PELATIHAN_WUIB_ANGKATAN_ID')
    ->join('REF_PELATIHAN_WUIB','REF_PELATIHAN_WUIB.ID','=','PESERTA_PELATIHAN_WUIB.PELATIHAN_WUIB_ID')
    ->join('REF_SKPD','REF_SKPD.KODE','=','REF_PELATIHAN_WUIB.NAMA_PENYELENGGARA')
    ->where('PESERTA_PELATIHAN_WUIB.PROFIL_USAHA_ID','=',$profil);

  //  dd(getQueries($query));
 
    $cache_key = PesertaPelatihanWuib::CACHE_TAG . '-list-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
   
    $data = cache()->tags([PesertaPelatihanWuib::CACHE_TAG . $idSaya])->remember($cache_key, $cache_time, function () use ($page, $query, $perpage) {
      if (!$page) {
        return $query->get();
      }
      return $query->paginate($perpage);
    });

   
    return PesertaPelatihanWuibResource::collection($data);
  }

  public function search(Request $request)
  {
    $peserta_nik = optional(auth()->user()->profil)->nik;

    $query = PltKolaborator::select([
      'ref_pelatihan_kolaborator.id',
      'ref_pelatihan_kolaborator.nama_penyelenggara',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.lokasi_pelatihan,0,3999)) as lokasi_pelatihan'),
      config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.keterangan_pelatihan,0,3999)) as keterangan_pelatihan'),
      'ref_pelatihan_kolaborator.tanggal_pelatihan',
      'ref_pelatihan_kolaborator.jumlah_kuota',
      'ref_pelatihan_kolaborator.created_by',
      'peserta_pelatihan_kolaborasi.status_validasi'
    ])
      ->leftJoin('ref_penyelenggara', 'ref_penyelenggara.id', '=', 'ref_pelatihan_kolaborator.nama_penyelenggara')
      ->leftjoin('peserta_pelatihan_kolaborasi', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id', '=', 'ref_pelatihan_kolaborator.id')
      ->where('ref_pelatihan_kolaborator.created_by', $peserta_nik)
      ->orWhere('peserta_pelatihan_kolaborasi.peserta_id', optional(auth()->user()->profil)->id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_pelatihan_kolaborator.nama_penyelenggara',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      // 'ref_pelatihan_kolaborator.lokasi_pelatihan',
      // 'ref_pelatihan_kolaborator.keterangan_pelatihan',
      'ref_pelatihan_kolaborator.tanggal_pelatihan',
      'ref_pelatihan_kolaborator.jumlah_kuota',
    ]);

    return $requestSearchQuery->result([]);
  }

  public function search_penyelenggara(Request $request)
  {
    $cari = \DB::table('ref_penyelenggara')->whereNotNull('id');
    if ($request->search) {
      $cari = $cari->where('nama_penyelenggara', $request->search)->orWhere('id', $request->search);
    } else if ($request->q) {
      $cari = $cari->Where('id', $request->q);
    }
    return [
      'items' => $cari->get(),
    ];
  }

  public function search_pelatihan(Request $request)
  {
    $showSkpd = optional(optional(auth()->user()->profil)->skpd);
    $kode_skpd = $showSkpd->kode;
    $skpd_kdl = optional(auth()->user()->profil)->pelatihan_skpd_kode; // mendapatkan kode skpd baru
    $skpd_id = optional(auth()->user()->profil)->pelatihan_skpd_id;
    // dd($skpd_id, $skpd_kdl, $skpd_kode);

    $query = PltKolaborator::select([
      'ref_pelatihan_kolaborator.id',
      'ref_pelatihan_kolaborator.nama_penyelenggara',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.lokasi_pelatihan,0,3999)) as lokasi_pelatihan'),
      config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.keterangan_pelatihan,0,3999)) as keterangan_pelatihan'),
      'ref_pelatihan_kolaborator.tanggal_pelatihan',
      'ref_pelatihan_kolaborator.jumlah_kuota',
      'ref_pelatihan_kolaborator.created_by',
      'peserta_pelatihan_kolaborasi.status_validasi'
    ])
      ->leftjoin('peserta_pelatihan_kolaborasi', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id', '=', 'ref_pelatihan_kolaborator.id')
      ->join('profil_admin', 'profil_admin.nrk', '=', 'ref_pelatihan_kolaborator.created_by')
      ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
      ->whereDate('tanggal_pelatihan', '<=', date('Y-m-d') . ' 00:00:00')
      ->groupBy([
        'ref_pelatihan_kolaborator.id',
        'ref_pelatihan_kolaborator.nama_penyelenggara',
        'ref_pelatihan_kolaborator.nama_pelatihan',
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.lokasi_pelatihan,0,3999))'),
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.keterangan_pelatihan,0,3999))'),
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        'ref_pelatihan_kolaborator.jumlah_kuota',
        'ref_pelatihan_kolaborator.created_by',
        'peserta_pelatihan_kolaborasi.status_validasi'
      ]);

    if (!empty($kode_skpd)) {
      if ($showSkpd->kode_baru) {
        $kodes = explode(', ', $showSkpd->kode_baru);
        $query = $query->where(function ($q) use ($kodes, $kode_skpd) {
          $q = $q->whereIn('ref_skpd.kode', $kodes)->orWhere('ref_skpd.kode', $kode_skpd);
        });
      } else {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        }
      }
    }
    if (!empty($skpd_kdl)) {
      $skpd_ids = $this->mappingSkpd($skpd_kdl);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    if (!empty($skpd_id) && !$skpd_kdl) {
      $skpd = Skpd::find($skpd_id);
      $skpd_ids = $this->mappingSkpd($skpd->kode);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    // $cari = \DB::table('ref_penyelenggara')
    //   ->joinSub($query, 'penyelenggara', function ($join) {
    //     $join->on('penyelenggara.nama_penyelenggara', '=', 'ref_penyelenggara.id');
    //   })
    //   ->whereNotNull('ref_penyelenggara.id');
    // if ($penyelenggara) $cari = $cari->where('ref_penyelenggara.id',$penyelenggara);


    // $cari = \DB::table('ref_penyelenggara')->whereNotNull('id');
    if ($request->q) {
      $query = $query->where('nama_pelatihan', 'like', '%' . $request->q . '%');
    }
    return [
      'items' => $query->get(),
    ];
  }

  public function store_peserta(Request $request)
  {
    $peserta_id = optional(auth()->user()->profil)->id;
    $peserta_nik = optional(auth()->user()->profil)->nik;

    if ($peserta_nik) {
      if ($request->nama_penyelenggara == 99) {
        PltKolaborator::create(
          $request->only(
            'nama_penyelenggara',
            'nama_pelatihan',
            'lokasi_pelatihan',
            'keterangan_pelatihan',
            'tanggal_pelatihan',
            'created_by',
            'created_at'
          )
        );

        $data = [
          'pelatihan_kolab_id' => \DB::getPdo()->lastInsertId(), //get last id second part
          // 'pelatihan_kolab_id' => $request->pelatihan_kolab_id, ///get last id first part
          'peserta_id' => $peserta_id
        ];
        $saved = PesertaPltKolaborator::create($data);
      } else {

        $cek_pelatihan = PesertaPltKolaborator::where([
          "peserta_id" => $peserta_id,
          "pelatihan_kolab_id" =>  $request->pelatihan_kolab_id
        ])->get();
        if ($cek_pelatihan) {
          $cek_pelatihan = $cek_pelatihan->toArray();
          if ($cek_pelatihan) {
            return $this->redirectResponse($request, 'Pelatihan yang anda pilih gagal di simpan, Anda Sudah Mengikuti Pelatihan Ini.', 'error');
          } else {
            $data = [
              // 'pelatihan_kolab_id' => \DB::getPdo()->lastInsertId(), //get last id second part
              'pelatihan_kolab_id' => $request->pelatihan_kolab_id, ///get last id first part
              'peserta_id' => $peserta_id
            ];
            $saved = PesertaPltKolaborator::create($data);
          }
        }
      }
    }
    return $saved ? $this->redirectResponse($request, 'Pelatihan berhasil tersimpan.', 'success', $data) : $this->redirectResponse($request, 'Pelatihan gagal di simpan.', 'error');
  }

  public function show($id)
  {
    $pesertapltkolaborator = PltKolaborator::findBySlugOrFail($id);
    return $pesertapltkolaborator;
  }

  public function update($id, Request $request)
  {
    // dd($request);
    $pltkolaborator = PltKolaborator::findBySlugOrFail($id);

    $pltkolaborator->fill(
      $request->only(
        'nama_penyelenggara',
        'nama_pelatihan',
        'lokasi_pelatihan',
        'keterangan_pelatihan',
        'tanggal_pelatihan',
        'created_at'
      )
    );

    $pltkolaborator->save($request->input());

    return $this->redirectResponse($request, 'Pelatihan Kolaborator berhasil diupdate.');
  }

  public function destroy($id, Request $request)
  {
    $peserta_id = auth()->user()->is_peserta ? auth()->user()->profil->id : null;
    if (!$peserta_id) abort(403, 'Mohon maaf, user tidak sesuai!');

    $pltkolaborator = PltKolaborator::findBySlugOrFail($id);
    if ($peserta_id) {
      PesertaPltKolaborator::where('pelatihan_kolab_id', $pltkolaborator->id)
        ->where('peserta_id', $peserta_id)->delete();
    }

    return $this->redirectResponse($request, 'Pelatihan Kolaborator telah dihapus!');
  }
}
