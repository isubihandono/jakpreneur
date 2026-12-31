<?php

namespace App\Http\Controllers\Backend\Kurasi;

use App\Models\KriteriaKurasi;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Kurasi;
use App\Http\Resources\PesertaKurasiResource;
// use App\Repositories\DashboardKurasiRepository;
use App\Repositories\DashboardKurasiRepository;
use App\Http\Controllers\Backend\BackendController;
use App\Models\PesertaProfilUsaha;
use App\Models\ProfilPeserta;
use App\Models\ProfilKurator;
use App\Http\Resources\PesertaKasatpelResource;
use App\Models\PesertaKurasi;
use App\Http\Resources\PesertaProdukKurasiResource;
use App\Models\V2\ProfilUsaha;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Events;
// use App\Utils\RequestSearchQuery;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;;
use App\Models\KriteriaKurasiDetail;
use App\Models\PesertaKurasiDetail;
use App\Http\Resources\KurasiInfoResource;



class DashboardKurasiController extends BackendController
{
  /**
  * @var DashboardKurasiRepository
  */
  protected $dashboard;
  
  /**
  * Create a new controller instance.
  *
  * @param \App\Repositories\DashboardKurasiRepository $dashboard
  */
  public function __construct(DashboardKurasiRepository $dashboard)
  {
    $this->dashboard = $dashboard;
    
  }
  
  public function kurasiDashboard(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }
    
    $result = $this->dashboard->getKurasiDashboard($kode_skpd, $request->tahun);
    return response()->json($result);
  }
  
  public function kurasiJenisDashboard(Request $request)
  {
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $request->merge(['req_skpd_ids' => $skpd_ids]);
      }
    }
    
    $result = $this->dashboard->getKurasiJenisDashboard($kode_skpd, $request->tahun);
    return response()->json($result);
  }
  
  public function kurasiStatistik(Request $request)
  {
    // return $request->tahun;
    // die();
    $peserta = $this->dashboard->kurasiStatistikPeserta($request->tahun);
    $produk = $this->dashboard->kurasiStatistikProduk($request->tahun);
    
    $result = [
      'peserta' => $peserta,
      'produk' => $produk,
    ];
    return $result;
  }
  
  public function exportExcel($columns, $fileName)
  {
    $currentDate = date('dmY-His');
    
    return (new FastExcel($columns))->download("$fileName-export-$currentDate.xlsx");
  }
  
  // chart kurasi
  public function byProfilKurasi($filter, Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }
    
    
    // cache()->flush();
    $skpd = null;
    try {
      $skpd = auth()->user()->profil->skpd;
    } catch (\Throwable $th) {
      //throw $th;
    }
    
    $kode_skpd = $skpd ? $skpd->kode : '';
    
    $tags = [ProfilPeserta::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG];
    $cache_key = PesertaProfilUsaha::CACHE_TAG . $kode_skpd . '-ppuseries-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags($tags)->remember($cache_key, $cache_time,  function () use ($request, $kode_skpd, $filter) {
      $result = $this->dashboard->seriesProfilKurasi($kode_skpd, $filter);
      return $result;
    });
    
    return response()->json($data);
    
  }
  
  public function getKurator(){
    $data = ProfilKurator::select([
      'profil_kurator.id',
      'profil_kurator.username',
      'profil_kurator.nama',
      'profil_kurator.email'    
      ])->get();
      
      return $data;
    }
    
    public function getWilayahBinaan(){
      $data = ProfilPeserta::select([
        'ref_kecamatan.nama as nama_kecamatan' 
        ])
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
        ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'profil_kasatpel.kecamatan_id')
        ->groupBy(
          'ref_kecamatan.nama'
          )
          ->get();
          
          return PesertaKasatpelResource::collection($data);
          
        }
        
        public function getKategori()
        {
          $data = ProfilUsaha::select([
            'users_profil_usaha.jenis_usaha'
            
            ])->groupBy(
              'users_profil_usaha.jenis_usaha'
              )->get();
              return $data;
            }
            
            public function byProfilKurasiNew($filterSelected, Request $request)
            {
              $query = \DB::connection(config('database.replica'))->table('peserta_kurasi_detail');
              
              
              $query = $query->select([
                \DB::raw('COUNT(peserta_kurasi_detail.id) as semua_peserta'),
                \DB::raw('COUNT(CASE WHEN peserta_kurasi_detail.memiliki_qris = 100 THEN 1 END) as ya'),
                \DB::raw('COUNT(CASE WHEN peserta_kurasi_detail.memiliki_qris = 50 THEN 1 END) as dalam_proses'),
                \DB::raw('COUNT(CASE WHEN peserta_kurasi_detail.memiliki_qris IS NULL THEN 1 END) as tidak')
                
                
              ]);
              $query = $query
              ->join('peserta_kurasi', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')
              ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id');
              $skpd = null;
              $kode_skpd = $skpd ? $skpd->kode : '';
              $result = $this->dashboard->seriesProfilPesertaKurasi($kode_skpd, $filterSelected);
              
              return response()->json($result);
              
            }
            
            public function kabupatenKurasi($filterSelected, Request $request)
            {
              $skpd = optional(auth()->user()->profil)->skpd;
              $skpd_id = optional($skpd)->id;
              if ($skpd) {
                $kode_skpd = $skpd->kode;
              }
              
              cache()->flush();
              $skpd = null;
              try {
                $skpd = auth()->user()->profil->skpd;
              } catch (\Throwable $th) {
                //throw $th;
              }
              
              $kode_skpd = $skpd ? $skpd->kode : '';
              $result = $this->dashboard->kabupatenKurasi($kode_skpd, $filterSelected);
              
              return response()->json($result);
              
            }
            
            public function kurasiBranding($filterSelected, Request $request)
            {
              cache()->flush();
              $result = $this->dashboard->kurasiBranding($request, $filterSelected);
              return response()->json($result);
              
            }
            
            //gender
            public function genderPesertaKurasi(Request $request)
            {
              $data = $this->dashboard->genderPeserta($request);
              return response()->json($data);
            }
            
            public function KurasiRamahLingkungan(Request $request)
            {
              $data = $this->dashboard->RamahLingkungan($request);
              return response()->json($data);
            }
            
            
            public function KurasiRating(Request $request)
            {
              $data = $this->dashboard->KurasiRating($request);
              return response()->json($data);
            }
            
            public function kurasiRekomendasi(Request $request)
            {
              $data = $this->dashboard->kurasiRekomendasi($request);
              return response()->json($data);
            }
            
            public function kurasiFoodGrade(Request $request)
            {
              $data = $this->dashboard->kurasiFoodGrade($request);
              return response()->json($data);
            }
            
            public function kurasiKemasanPlastik(Request $request)
            {
              $data = $this->dashboard->kurasiKemasanPlastik($request);
              return response()->json($data);
            }
            
            public function KurasiMaterialFood(Request $request, $kode_skpd)
            {
              $data = $this->dashboard->KurasiMaterialFood($kode_skpd);
              return response()->json($data);
            }
            
            public function KurasiMaterialPlastik(Request $request)
            {
              $skpd = null;
              try {
                $id = auth()->user()->profil->id;
                $skpd = auth()->user()->profil->skpd;
              } catch (\Throwable $th) {
                //throw $th;
              }
              $kode_skpd = $skpd ? $skpd->kode : '';
              
              $data = $this->dashboard->KurasiMaterialPlastik($kode_skpd);
              return response()->json($data);
            }
            
            
            public function usiaPesertaKurasi(Request $request)
            {
              
              $data = $this->dashboard->usiaPeserta($request);
              return response()->json($data);
            }
            
            
            public function kurasiSkalaUsaha(Request $request)
            {
              
              
              $data = $this->dashboard->kurasiSkalaUsaha($request);
              return response()->json($data);
            }
            
            public function kurasiPemilikUsaha(Request $request)
            {
              
              $data = $this->dashboard->kurasiPemilikUsaha($request);
              return response()->json($data);
            }
            
            public function exportPesertabyGenderKurasi($filterSelected, Request $request) {
              
              //dd($filter);
              // return $filterSelected;
              // die();
              
              $skpd = null;
              try {
                $skpd = auth()->user()->profil->skpd;
              } catch (\Throwable $th) {
                
              }
              $kode_skpd = $skpd ? $skpd->kode : '';
              
              $data = $this->dashboard->exportPesertabyGenderKurasi($kode_skpd, $filterSelected);
              // return $data;
              return $this->exportExcel(
                $data,
                'data_gender_kurasi_'
              );
            }
            
            public function kecamatanKurasiPeserta(Request $request)
            {
              
              
              $data = $this->dashboard->kecamatanKurasiPeserta($request);
              return response()->json($data);
            }
            
            public function klasifikasiPesertaKurasi(Request $request, $filterKlasifikasi)
            {
              
              // $klas = \DB::connection(config('database.replica'))
              // ->table('peserta_klasifikasi')
              // ->select('tahun')
              // ->groupBy('tahun')
              // ->get();
              
              // if($klas) {
                //   $klas = $klas->pluck('tahun');
                // }
                $profil = auth()->user()->profil;
                $skpd = optional(auth()->user()->profil)->skpd;
                if ($skpd) {
                  $kode_skpd = $skpd->kode;
                }
                
                $query = \DB::connection(config('database.replica'))
                ->table('peserta_kurasi_detail')
                ->select([
                  'peserta_kurasi_detail.nilai_akhir',
                  \DB::raw('COUNT(peserta_kurasi_detail.nilai_akhir) as jumlah')
                  
                  ])
                  ->join('peserta_kurasi', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')
                  ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id')
                  ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                  ->join('ref_kurasi', 'ref_kurasi.id', '=', 'peserta_kurasi.kurasi_id');
                  
                  
                  // if($request->filter != 'all'){
                    //   $query = $query->whereYear('peserta_kurasi.created_at', $request->filter)
                    //   ->orWhere('ref_kurasi.id', $request->filter);
                    // }
                    
                    if (!empty($kode_skpd)) {
                      $skpd_ids = $this->mappingSkpd($kode_skpd);
                      if (!auth()->user()->isAdminUmkm()) {
                        $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                      }
                    }
                    
                    if (auth()->user()->isPendamping()) {
                      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
                    }
                    
                    if (auth()->user()->isKasatpel()) {
                      $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                      ->where('profil_pendamping.kasatpel_id', $profil->id);
                    }

                    if ($filterKlasifikasi != '2023') {
                      $query = $query->where('ref_kurasi.id', $filterKlasifikasi);
                    }
                    
                    $query = $query
                    ->where('peserta_kurasi_detail.nilai_akhir','!=', null)
                    ->groupBy([
                      'peserta_kurasi_detail.nilai_akhir'
                      
                      ])
                      ->orderBy('peserta_kurasi_detail.nilai_akhir', 'ASC')
                      ->get();
                      
                      $result = [];
                      $data = $query->map(function ($data, $key) use ($query) {
                        $klas = $query->firstWhere('nilai_akhir', $data->nilai_akhir);
                        return [
                          'nama' => $data->nilai_akhir,
                          'code' => $key+1,
                          'jumlah' => $klas ? (int) $klas->jumlah : 0,
                        ];
                      });
                      
                      // $result['tahun'] = $year;
                      // $result['avail_year'] = $klas;
                      $result['detail'] = !$data->isEmpty() ? $data : [];
                      return $result;
                      
                    }
                    public function legalitasKurasi(Request $request){
                      
                      $year = $request->filter;
                      
                      $skpd = null;
                      try {
                        $skpd = auth()->user()->profil->skpd;
                      } catch (\Throwable $th) {
                        
                      }
                      $kode_skpd = $skpd ? $skpd->kode : '';
                      $profil = auth()->user()->profil;
                      
                      $query = \DB::connection(config('database.replica'))->table('peserta_kurasi_detail');
                      $query = $query->select([
                        'peserta_kurasi_detail.legalitas_usaha'
                        ])
                        ->join('peserta_kurasi', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')
                        ->join('ref_kurasi', 'ref_kurasi.id', '=', 'peserta_kurasi.kurasi_id')
                        ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id')
                        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                        ->LeftJoin('users', 'users.username', '=', 'profil_peserta.nik')
                        ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id')
                        ->where('peserta_kurasi_detail.legalitas_usaha', '!=', null);
                        
                        if (!empty($kode_skpd)) {
                          $skpd_ids = $this->mappingSkpd($kode_skpd);
                          if (!auth()->user()->isAdminUmkm()) {
                            $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                          }
                        }
                        
                        if (auth()->user()->isPendamping()) {
                          $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
                        }
                        
                        if (auth()->user()->isKasatpel()) {
                          $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                          ->where('profil_pendamping.kasatpel_id', $profil->id);
                        }
                        $query = $query->get();
                        
                        $datass = collect($query)->map(function ($dt) {
                          $exp = explode(";", $dt->legalitas_usaha);
                          return collect($exp)->map(function ($ex) {
                            return [
                              'legalitas_usaha' => $ex
                            ];
                          })
                          ->values()
                          ;
                        })
                        ->collapse()
                        ->values();
                        
                        $result = $datass->groupBy('legalitas_usaha')->map(function ($qd){
                          return [
                            'legalitas_usaha' => $qd->first()['legalitas_usaha'],
                            'jumlah' => count($qd),
                          ];
                        })
                        ->values();
                        
                        return $result;
                      }
                      
                      
                      
                      public function qrisKurasi(Request $request){
                        $year = '2023';
                        $skpd = null;
                        try {
                          $skpd = auth()->user()->profil->skpd;
                        } catch (\Throwable $th) {
                          //throw $th;
                        }
                        $kode_skpd = $skpd ? $skpd->kode : '';
                        $query = \DB::connection(config('database.replica'))->table('peserta_kurasi_detail');
                        
                        
                        $query = $query->select([
                          \DB::raw('COUNT(peserta_kurasi_detail.id) as semua_peserta'),
                          \DB::raw('COUNT(CASE WHEN peserta_kurasi_detail.memiliki_qris = 100 THEN 1 END) as ya'),
                          \DB::raw('COUNT(CASE WHEN peserta_kurasi_detail.memiliki_qris = 50 THEN 1 END) as dalam_proses'),
                          \DB::raw('COUNT(CASE WHEN peserta_kurasi_detail.memiliki_qris IS NULL THEN 1 END) as tidak')
                          
                          
                        ]);
                        $query = $query
                        ->join('peserta_kurasi', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')
                        ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id')
                        ->where(\DB::raw("TO_CHAR(peserta_kurasi.created_at, 'YYYY')"), $request->filter);
                        
                        $query = $query
                        ->get();
                        // }
                        
                        
                        $result1 = $query->map(function ($d) {
                          $jenis = 'ya';
                          return ['memiliki_qris' => $jenis, 'jumlah' => $d->ya];
                        });
                        $result2 = $query->map(function ($d) {
                          $jenis = 'Dalam Proses';
                          return ['memiliki_qris' => $jenis, 'jumlah' => $d->dalam_proses];
                        });
                        $result3 = $query->map(function ($d) {
                          $jenis = 'tidak';
                          return ['memiliki_qris' => $jenis, 'jumlah' => $d->tidak];
                        });
                        
                        $result = $result1->merge($result2)->merge($result3);
                        return $result;
                        // });
                        
                        // return $data;
                      }
                      
                      
                      public function profil_kategori_kurasi($filterSelected, Request $request)
                      {
                        $skpd = null;
                        try {
                          $skpd = auth()->user()->profil->skpd;
                        } catch (\Throwable $th) {
                          //throw $th;
                        }
                        $kode_skpd = $skpd ? $skpd->kode : '';
                        
                        $tags = [ProfilPeserta::CACHE_TAG, PesertaProfilUsaha::CACHE_TAG];
                        $cache_key = PesertaProfilUsaha::CACHE_TAG . $kode_skpd . '-ppujenisusaha-' . md5(json_encode($request->all()));
                        $cache_time = config('cache.timeout', 60 * 24 * 7);
                        $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($request, $kode_skpd, $filterSelected) {
                          $result = $this->dashboard->getProfilKategoriKurasi($kode_skpd, $filterSelected);
                          return $result;
                        });
                        
                        // $data = $this->dashboard->getProfilJenisUsaha($kode_skpd);
                        return response()->json($data);
                      }
                      
                      
                      public function KulkulasiKurasi(Request $request)
                      {
                        
                        $skpd = null;
                        try {
                          $id = auth()->user()->profil->id;
                          $skpd = auth()->user()->profil->skpd;
                        } catch (\Throwable $th) {
                          //throw $th;
                        }
                        $kode_skpd = $skpd ? $skpd->kode : '';
                        
                        $data = $this->dashboard->KulkulasiKurasi($kode_skpd, $request);
                        return response()->json($data);
                      }
                      
                      public function kurasiRasaMakanan(Request $request)
                      {
                        
                        
                        $data = $this->dashboard->kurasiRasaMakanan($request);
                        return response()->json($data);
                      }
                      
                      public function kurasiKualitasJahitan(Request $request)
                      {
                        $data = $this->dashboard->kurasiKualitasJahitan($request);
                        return response()->json($data);
                      }
                      
                      
                      public function kualitasMakanan(Request $request)
                      {
                        $data = $this->dashboard->kualitasMakanan($request);
                        return response()->json($data);
                        
                      }
                      
                      
                      public function kriteriaKategori(Request $request){
                        // return 'sdsdf';
                        // die();
                        $query = PesertaKurasiDetail::select([
                          'peserta_kurasi_detail.nilai_akhir',
                          'peserta_kurasi_detail.kriteria_id',
                          \DB::raw('count( distinct(peserta_kurasi.peserta_id) ) as jumlah')
                          
                          ])
                          ->join('peserta_kurasi', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')
                          ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id')
                          ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                          ->leftJoin('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
                          ->leftJoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                          ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                          ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
                          ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'profil_kasatpel.kecamatan_id')
                          ->leftJoin('v_profil_usaha', 'v_profil_usaha.nik', '=', 'profil_peserta.nik')
                          ->join('produk_usaha', 'produk_usaha.id', '=', 'peserta_kurasi_detail.produk_id')
                          ->where('peserta_kurasi_detail.nilai_akhir', '!=', null);
                          // ->whereYear('peserta_kurasi.created_at', $filterSelected);
                          // ->whereIn('pilih_wilayah_pendamping.kecamatan_id', explode(',', $kecamatans));
                          
                          $query = $query
                          ->groupBy(
                            'peserta_kurasi_detail.kriteria_id',
                            'peserta_kurasi_detail.nilai_akhir'
                            )
                            ->orderByDesc('jumlah')
                            ->get();
                            
                            $output = $query->map(function ($item) {
                              $kriteria = explode(",", $item->kriteria_id);
                              $find = KriteriaKurasiDetail::whereIn('id', $kriteria)->first();
                              return [
                                'kategori' => $find ? Str::title($find->kategori) : '-',
                                'jumlah' => intVal($item->jumlah),
                                'rating' => $item->nilai_akhir,
                              ];
                            })
                            ->groupBy('rating')
                            ->values()
                            ->map(function ($ibn) {
                              return [
                                
                                'rating' => $ibn->first()['rating'],
                                'datas' => collect($ibn)->groupBy('kategori')->map(function ($qq) {
                                  return [
                                    'kategori' => $qq->first()['kategori'],
                                    'jumlah' => $qq->sum('jumlah'),
                                    'eligible' => ''
                                  ];
                                })
                                ->values(),
                                'total' => $ibn->sum('jumlah')
                              ];
                            })
                            ->values();
                            
                            return $output;
                            
                          }
                          
                          
                          
                          
                          public function tableKategori(Request $request){
                            $query = PesertaKurasiDetail::select([
                              'peserta_kurasi_detail.nilai_akhir',
                              'peserta_kurasi_detail.kriteria_id',
                              \DB::raw('count( (peserta_kurasi_detail.nilai_akhir) ) as jumlah')
                              
                              ])
                              ->join('peserta_kurasi', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')
                              ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id')
                              ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                              ->where('peserta_kurasi_detail.nilai_akhir', '!=', null);
                              
                              $query = $query
                              ->groupBy(
                                'peserta_kurasi_detail.kriteria_id',
                                'peserta_kurasi_detail.nilai_akhir'
                                )
                                ->orderByDesc('peserta_kurasi_detail.nilai_akhir')
                                ->get();
                                
                                $output = $query->map(function ($item) {
                                  $kriteria = explode(",", $item->kriteria_id);
                                  $find = KriteriaKurasiDetail::whereIn('id', $kriteria)->first();
                                  return [
                                    'kategori' => $find ? Str::title($find->kategori) : '-',
                                    'jumlah' => intVal($item->jumlah),
                                    'rating' => $item->nilai_akhir,
                                  ];
                                })
                                ->groupBy('rating')
                                ->values()
                                ->map(function ($ibn) {
                                  return [
                                    
                                    'rating' => $ibn->first()['rating'],
                                    'datas' => collect($ibn)->groupBy('kategori')->map(function ($qq) {
                                      return [
                                        'kategori' => $qq->first()['kategori'],
                                        'jumlah' => $qq->sum('jumlah'),
                                        'eligible' => ''
                                      ];
                                    })
                                    ->values(),
                                    'total' => $ibn->sum('jumlah')
                                  ];
                                })
                                ->values();
                                
                                return $output;
                                
                              }
                              
                              
                              public function kurasiPesertaPerbulan(Request $request)
                              {
                                $query = DB::connection(config('database.replica'))->table('peserta_kurasi_detail');
                                $query = $query->select(
                                  'profil_peserta.nama',
                                  'profil_peserta.nik',
                                  'profil_peserta.kk',
                                  'profil_peserta.tempat_lahir',
                                  'profil_peserta.tgl_lahir',
                                  'peserta_kurasi_detail.kriteria_id',
                                  // \DB::raw('trunc((sysdate - profil_peserta.tgl_lahir) / 365.25) as umur'),
                                  'profil_peserta.jenis_kelamin',
                                  'produk_usaha.nama_produk',
                                  'profil_peserta.pendidikan',
                                  'profil_peserta.alamat',
                                  'profil_peserta.no_rt',
                                  'profil_peserta.no_rw',
                                  'profil_peserta.kelurahan',
                                  'profil_peserta.kecamatan',
                                  'profil_peserta.kabupaten',
                                  'profil_peserta.provinsi',
                                  'v_profil_usaha.nama_usaha',
                                  'v_profil_usaha.jenis_usaha',
                                  'profil_pendamping.nama as nama_pedamping',
                                  'profil_kasatpel.nama as nama_kasatpel',
                                  'ref_kecamatan.nama as nama_kecamatan', 
                                  'peserta_kurasi_detail.nilai_akhir',
                                  // \DB::raw('COUNT(peserta_kurasi_detail.nilai_akhir) as grade'),
                                  'peserta_kurasi_detail.tgl_kurasi',
                                  
                                  )
                                  ->join('peserta_kurasi', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')
                                  ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id')
                                  ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                                  ->leftJoin('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
                                  ->leftJoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                                  // ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                                  ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                                  ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
                                  ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'profil_kasatpel.kecamatan_id')
                                  ->leftJoin('v_profil_usaha', 'v_profil_usaha.nik', '=', 'profil_peserta.nik')
                                  ->join('produk_usaha', 'produk_usaha.id', '=', 'peserta_kurasi_detail.produk_id');
                                  // ->whereYear('peserta_kurasi.created_at', $filterSelected);
                                  // ->where('ref_kurasi.id', $filterKlasifikasi);
                                  
                                  $query = $query
                                  ->where('profil_peserta.active', true)
                                  ->where('ref_kelompok_sasaran.active', true)
                                  ->get();
                                  
                                  
                                  
                                  $data = $query->map(function ($item) {
                                    $kriteria = explode(",", $item->kriteria_id);
                                    $find = KriteriaKurasiDetail::whereIn('id', $kriteria)->first();
                                    $tgl_lahir = !empty($item->tgl_lahir) ? \Carbon\Carbon::parse($item->tgl_lahir) : null;
                                    $age = $tgl_lahir->diffInYears(\Carbon\Carbon::now());
                                    $price = $kriteria;
                                    $kriteria += $price;
                                    
                                    return [
                                      'NIK' => $item->nik,
                                      'Nama Peserta' => $item->nama,
                                      'NIK' => $kriteria,
                                      'Tempat Lahir' => $item->tempat_lahir,
                                      'Tanggal Lahir' => \Carbon\Carbon::parse($item->tgl_lahir)->format('Y-m-d'),
                                      'Usia' => "{$age} Tahun",
                                      'Jenis Kelamin' => $item->jenis_kelamin == 1 ? 'Laki-laki' : 'Perempuan',
                                      'Jenjang Pendidikan' => $item->pendidikan,
                                      'Alamat' => $item->alamat,
                                      'RT' => $item->no_rt,
                                      'RW' => $item->no_rw,
                                      'Kelurahan' => $item->kelurahan,
                                      'Kecamatan' => $item->kecamatan,
                                      'Kabupaten' => $item->kabupaten,
                                      'Provinsi' => $item->provinsi,
                                      'Kecamatan Binaan' => $item->nama_kecamatan,
                                      'Nama Usaha' => $item->nama_usaha,
                                      'Jenis Usaha' => $item->jenis_usaha,
                                      'Kriteria Produk' => $find ? Str::title($find->kategori) : '-',
                                      'Nama Produk' => $item->nama_produk,
                                      'Nama Pendamping' => $item->nama_pedamping,
                                      'Nama Kasatpel Kecamatan' => $item->nama_kecamatan,
                                      'Tanggal Kurasi' => \Carbon\Carbon::parse($item->tgl_kurasi)->format('Y-m-d'),
                                      'Grade' => $item->nilai_akhir,
                                      
                                    ];
                                  });
                                  
                                  
                                  
                                  return $data;
                                  
                                }
                                
                                
                                
                                public function kurasiSearchNama(Request $request)
                                {
                                  
                                  $cariNama = $request->find;
                                  
                                  $query = \DB::connection(config('database.replica'))->table('ref_kurasi');
                                  
                                  
                                  $query = $query->select([
                                    
                                    'ref_kurasi.id',
                                    'ref_kurasi.nama_kurasi as nama',
                                    'ref_kurasi.created_at'
                                    
                                    ])
                                    ->join('profil_admin', 'profil_admin.id', '=', 'ref_kurasi.created_by')
                                    ->join('peserta_kurasi', 'ref_kurasi.id', '=', 'peserta_kurasi.kurasi_id')
                                    ->join('peserta_kurasi_detail', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id');
                                    if (!empty($cariNama)) {
                                      $query = $query->where('ref_kurasi.id', $cariNama);
                                    }
                                    
                                    $query = $query->groupBy([
                                      'ref_kurasi.id',
                                      'ref_kurasi.nama_kurasi',
                                      'ref_kurasi.created_at'
                                      ])->get();
                                      
                                      return $query;
                                    }
                                    
                                    public function exportPesertaKurasiKategori($filterSelected, Request $request) 
                                    {
                                      
                                      $skpd = null;
                                      try {
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportPesertaKurasiKategori($kode_skpd, $filterSelected);
                                      // return $data;
                                      return $this->exportExcel(
                                        $data,
                                        'data_kurasi_kategori_'
                                      );
                                      
                                      return response()->json($data);
                                    }
                                    
                                    public function exportPesertaKurasiKlasifikasi($filterKlasifikasi, Request $request) 
                                    {
                                      $skpd = null;
                                      try {
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportPesertaKurasiKlasifikasi($kode_skpd, $filterKlasifikasi);
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_klasifikasi'
                                      );
                                    }
                                    
                                    
                                    public function exportPesertaKurasiUsia($filterUsia, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportPesertaKurasiUsia($kode_skpd, $filterUsia);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_usia'
                                      );
                                    }
                                    
                                    public function exportPesertaKurasiGender($filterGender, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportPesertaKurasiGender($kode_skpd, $filterGender);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_gender'
                                      );
                                    }
                                    
                                    
                                    public function exportPesertaKurasilegalitas($filterSelected, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportPesertaKurasilegalitas($kode_skpd, $filterSelected);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_Legalitas'
                                      );
                                    }
                                    
                                    public function exportPesertaKurasiPlace($filterPlace, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportPesertaKurasiPlace($kode_skpd, $filterPlace);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_perkecamatan'
                                      );
                                    }
                                    
                                    
                                    
                                    public function exportPesertaKurasiKabupaten($filterSelected, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportPesertaKurasiKabupaten($kode_skpd, $filterSelected);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_perwilayah'
                                      );
                                    }
                                    
                                    
                                    public function exportPesertaKurasiQris($filterSelected, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportPesertaKurasiQris($kode_skpd, $filterSelected);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_qris'
                                      );
                                    }
                                    
                                    
                                    public function exportKurasiKualitasProduk($filterSelected, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportKurasiKualitasProduk($kode_skpd, $filterSelected);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_kualitas_produk'
                                      );
                                    }
                                    
                                    
                                    public function exportKurasibranding($filterSelected, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportKurasibranding($kode_skpd, $filterSelected);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_branding'
                                      );
                                    }
                                    
                                    public function exportKurasiRamahLingkungan($filterRamahLingkungan, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportKurasiRamahLingkungan($kode_skpd, $filterRamahLingkungan);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_ramah_lingkungan'
                                      );
                                    }
                                    
                                    
                                    public function exportKurasiSkalaUsaha($filterSkalaUsaha, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportKurasiSkalaUsaha($kode_skpd, $filterSkalaUsaha);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_skala_usaha'
                                      );
                                    }
                                    
                                    
                                    public function exportKurasiPemilikUsaha($filterPemilikUsaha, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportKurasiPemilikUsaha($kode_skpd, $filterPemilikUsaha);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_pemilik_usaha'
                                      );
                                    }
                                    
                                    
                                    public function exportKurasiFoodGrade($filterFoodGrade, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportKurasiFoodGrade($kode_skpd, $filterFoodGrade);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_food_grade'
                                      );
                                    }
                                    
                                    public function exportKurasiKemasanPlastik($filterKemasanPlastik, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportKurasiKemasanPlastik($kode_skpd, $filterKemasanPlastik);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_kemasan_plastik'
                                      );
                                    }
                                    
                                    public function exportKurasiRasaMakanan($filterRasaMakanan, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportKurasiRasaMakanan($kode_skpd, $filterRasaMakanan);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_rasa_makanan'
                                      );
                                    }
                                    
                                    public function exportKurasiKualitasJahitan($filterKualitasJahitan, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportKurasiKualitasJahitan($kode_skpd, $filterKualitasJahitan);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_kualitas_jahitan'
                                      );
                                    }
                                    
                                    public function exportKurasiKualitasMakanan($filterKualitasMakanan, Request $request) 
                                    {
                                      // return $filterKlasifikasi;
                                      // die();
                                      $skpd = null;
                                      try {
                                        // $id = auth()->user()->profil->id;
                                        $skpd = auth()->user()->profil->skpd;
                                      } catch (\Throwable $th) {
                                        //throw $th;
                                      }
                                      $kode_skpd = $skpd ? $skpd->kode : '';
                                      
                                      $data = $this->dashboard->exportKurasiKualitasMakanan($kode_skpd, $filterKualitasMakanan);
                                      
                                      return $this->exportExcel(
                                        $data,
                                        'peserta_kurasi_kualitas_makanan'
                                      );
                                    }
                                    
                                    
                                    
                                    public function PesertaTerkurasi($slug, Request $request)
                                    {
                                      $kurasi = Kurasi::findBySlug($slug);
                                      if($request->exportData != 'true'){
                                        $query = PesertaKurasi::select([
                                          'peserta_kurasi.id',
                                          'peserta_kurasi.peserta_id',
                                          'peserta_kurasi.created_at as tgl_daftar',
                                          'peserta_kurasi.status',
                                          'profil_peserta.id as profil_id',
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
                                          'peserta_kurasi_detail.id as kurasi_detail_id',
                                          'peserta_kurasi_detail.kriteria_id',
                                          'peserta_kurasi_detail.status_kurasi',
                                          'peserta_kurasi_detail.nilai_akhir',
                                          'produk_usaha.nama_produk'
                                          ])
                                          ->where('kurasi_id', $kurasi->id)
                                          //->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id')
                                          // ->when(auth()->user()->is_kurator, function($q){
                                            //   $q->whereHas('detail', function ($q) {
                                              //     $q->whereIn('status_kurasi', [3,5]);
                                              //   });
                                              // })
                                              ->join('peserta_kurasi_detail', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')
                                              ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id')
                                              ->join('ref_kurasi', 'ref_kurasi.id', '=', 'peserta_kurasi.kurasi_id')
                                              ->join('produk_usaha', 'peserta_kurasi_detail.produk_id','=','produk_usaha.id')
                                              // ->where('peserta_kurasi_detail.nilai_akhir', '!=', null)
                                              ->where('peserta_kurasi_detail.status_kurasi', '=', '5');
                                              // $query = $query->join('produk_usaha', 'peserta_kurasi_detail.produk_id','=','produk_usaha.id');
                                              // return getQueries($query);
                                              // die();
                                              $requestSearchQuery = new RequestSearchQuery($request, $query, [
                                                'profil_peserta.id',
                                                'profil_peserta.nama',
                                                'profil_peserta.nik',
                                                'profil_peserta.email',
                                                'profil_peserta.ponsel',
                                                'profil_peserta.alamat',
                                                'profil_peserta.kecamatan',
                                                'peserta_kurasi.created_at',
                                                // 'peserta_kurasi_detail.status_kurasi',
                                              ]);
                                              
                                              $result = $requestSearchQuery->result();
                                              return PesertaKurasiResource::collection($result);
                                              
                                            }else{
                                              
                                              $query = PesertaKurasi::select([
                                                'peserta_kurasi.id',
                                                'peserta_kurasi.peserta_id',
                                                'peserta_kurasi.created_at as tgl_daftar',
                                                'peserta_kurasi.status',
                                                'profil_peserta.id as profil_id',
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
                                                'profil_peserta.jenis_kelamin'
                                                ])
                                                ->where('kurasi_id', $kurasi->id)
                                                ->where('peserta_kurasi_detail.status_kurasi', '=', '5')
                                                // ->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id')
                                                // ->when(auth()->user()->is_kurator, function($q){
                                                  //   $q->whereHas('detail', function ($q) {
                                                    //     $q->whereIn('status_kurasi', [3,5]);
                                                    //   });
                                                    // })
                                                    ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id');
                                                    // $query = $query->orderBy('ref_pelatihan_wuib.id', 'DESC');
                                                    
                                                    // if($request->has('waiting') && $request->waiting) {
                                                      //   $query = $query->whereIn('peserta_kurasi.status', [0,4]);
                                                      // } else {
                                                        //   $query = $query->where('peserta_kurasi.status', 1);
                                                        // }
                                                        
                                                        $mapping = $query->get()->map(function ($row) {
                                                          // $index = 1;
                                                          // if($row->jenis_barang != '1'){
                                                            //   $jenis_barang = "PAKET";
                                                            // }else{
                                                              //   $jenis_barang = "TIDAK PAKET";
                                                              // }
                                                              
                                                              if($row->status == '1'){
                                                                $status = 'mengikuti';
                                                              }else {
                                                                $status = 'Menunggu';
                                                              }
                                                              
                                                              
                                                              return [
                                                                'Nama' => $row->nama,
                                                                'NIK' => $row->nik,
                                                                'Email' => $row->email,
                                                                'Ponsel' => $row->ponsel,
                                                                'Alamat' => $row->alamat,
                                                                'kabupaten' => $row->kabupaten,
                                                                'kelurahan' => $row->kelurahan,
                                                                'kecamatan' => $row->kecamatan,
                                                                'status' => $status,
                                                                
                                                                // 'Jenis Barang' => $jenis_barang,
                                                                // 'Jadwal Pemberkasan' => $row->tanggal_mulai_pemberkasan,
                                                                // 'Jadwal Pelatihan' => $row->tanggal_mulai_pelatihan,
                                                                // 'Lokasi Pemberkasan' => $row->lokasi_pemberkasan,
                                                                // 'Lokasi Pelatihan' => $row->lokasi_pelatihan,
                                                                // 'Kuota Angkatan' => $row->kuota,
                                                                // 'Peserta Terdaftar' => $row->jumlah_peserta,
                                                              ];
                                                              
                                                            });
                                                            
                                                            $report_name = 'Report Peserta Kurasi';
                                                            return $this->exportExcel(
                                                              $mapping,$report_name
                                                            );
                                                            
                                                          }
                                                        }
                                                        
                                                        
                                                        
                                                      }
                                                      