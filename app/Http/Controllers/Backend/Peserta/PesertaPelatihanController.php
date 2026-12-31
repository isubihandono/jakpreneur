<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Http\Resources\PelatihanDigitalAkanInfoResource;
use App\Models\PelatihanDigital;
use App\Models\PelatihanDigitalPeserta;
use App\Models\PesertaPelatihanDigital;
use DB;
use App\Models\Skpd;
use App\Models\Pelatihan;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\KelompokSasaran;
use App\Models\PesertaPelatihan;
use App\Models\PelatihanAngkatan;
use App\Utils\RequestSearchQuery;
use App\Exceptions\GeneralException;
use App\Models\PesertaPltKolaborator;
use App\Models\PesertaPelatihanWuib;
use App\Models\PesertaKelompokSasaran;
use App\Models\PesertaPelatihanAntrian;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\PelatihanAngkatanResource;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PesertaPelatihanInfoResource;
use App\Http\Resources\PelatihanAngkatanAkanResource;
use App\Http\Resources\PesertaPelatihanSudahResource;
use App\Models\PelatihanPemberkasan;
use App\Models\PelatihanPemberkasanCeklis;
use App\Models\V2\ProfilUsaha;

class PesertaPelatihanController extends BackendController
{

  /**
  * daftar pelatihan menurut kelompok sasaran yg diikuti peserta tersebut
  *
  * @return void
  */
  public function kelompokSasaranPelatihan($pks, Request $request)
  {
    $pks = KelompokSasaran::findBySlug($pks);
    if (!$pks) {
      throw new GeneralException("Kelompok Sasaran yang anda maksud tidak ada/Profil anda bukan Peserta.");
    }
    $query = $request->get('q');
    $date = \Carbon\Carbon::now();
    $today = $date->format('Y-m-d H:i:s');

    $out = $pks ? Pelatihan::query()
    ->select('ref_pelatihan.*')
    ->join('ref_kelompok_sasaran_pelatihan', 'ref_kelompok_sasaran_pelatihan.pelatihan_id', '=', 'ref_pelatihan.id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
    ->join('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.pelatihan_id', '=', 'ref_pelatihan.id')
    ->where("ref_kelompok_sasaran_pelatihan.kelompok_sasaran_id", '=', $pks->id)
    ->whereDate("ref_pelatihan_angkatan.mulai", '>', $today)
    ->where(function ($q) use ($query) {
      $q->where("ref_pelatihan.nama", 'like', '%' . $query . '%')
      ->orWhere("ref_skpd.nama", 'like', '%' . $query . '%');
    })
    // ->get();
    // $out = $pks ? $pks->pelatihans()
    // ->select('ref_pelatihan.*')
    // ->join('ref_skpd','ref_skpd.id','=','ref_pelatihan.skpd_id')
    // ->where("ref_pelatihan.nama", 'like', "%$query%")
    // ->orWhere("ref_skpd.nama", 'like', "%$query%")
    ->get() : [];
    //filter hanya yang sisa quotanya > 0
    if (count($out) > 0) {
      $out = $out->filter(function ($item) {
        return $item->sisa_kuota_aktif > 0;
      });
    }
    return [
      'items' => $out,
    ];
  }

  public function searchPelatihanAktif($jenis, $skpd_id = null, Request $request)
  {
    $query = $request->get('search');
    $date = \Carbon\Carbon::now();
    $today = $date->format('Y-m-d H:i:s');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_pelatihan.created_at',
      'nama' => 'ref_pelatihan.nama',
      'skpd' => 'ref_skpd.nama',
    ];
    $orderColumn = $column[empty($request->get('column')) ? 'nama' : $request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    // $out = DB::table('ref_pelatihan')
    $out = Pelatihan::query()
    ->distinct()
    ->select([
      'ref_pelatihan.id',
      'ref_pelatihan.nama',
      'ref_pelatihan.lokasi',
      'ref_pelatihan.skpd_id',
      'ref_pelatihan.created_at',
      'ref_pelatihan.berkas_mulai',
      'ref_pelatihan.berkas_selesai',
      'ref_pelatihan.berkas_lokasi',
      config('database.default') == 'mysql' ? 'ref_pelatihan.berkas_keterangan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan.berkas_keterangan,0,3999))'),
      'ref_pelatihan.jenis_usaha_id',
      config('database.default') == 'mysql' ? 'ref_pelatihan.keterangan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan.keterangan,0,3999))'),
      // 'ref_skpd.nama as nama_skpd',
      // 'ref_skpd.alamat',
      // 'ref_pelatihan_angkatan.id as pelatihan_angkatan_id',
      // 'ref_pelatihan_angkatan.mulai',
      // 'ref_pelatihan_angkatan.selesai',
      ])
      // ->join('ref_kelompok_sasaran_pelatihan', 'ref_kelompok_sasaran_pelatihan.pelatihan_id', '=', 'ref_pelatihan.id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->join('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.pelatihan_id', '=', 'ref_pelatihan.id')
      ->whereDate("ref_pelatihan_angkatan.mulai", '>=', config('database.default') == 'mysql' ? $today : \DB::raw("TO_DATE('" . $today . "','yyyy-mm-dd')"));

      if ($jenis !== 0) {
        $out = $out->where("ref_pelatihan.jenis_usaha_id", '=', $jenis);
      }

      if (!empty($skpd_id)) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        $out = $out->whereIn('ref_skpd.id', $skpd_ids);
      }

      $out = $out->where(function ($q) use ($query) {
        $q->where("ref_pelatihan.nama", 'like', '%' . $query . '%')
        ->orWhere("ref_skpd.nama", 'like', '%' . $query . '%')
        ->orWhere("ref_pelatihan.lokasi", 'like', '%' . $query . '%');
      })
      ->orderBy($orderColumn, $orderDirection);
      // ->get();
      // $out = $pks ? $pks->pelatihans()
      // ->select('ref_pelatihan.*')
      // ->join('ref_skpd','ref_skpd.id','=','ref_pelatihan.skpd_id')
      // ->where("ref_pelatihan.nama", 'like', "%$query%")
      // ->orWhere("ref_skpd.nama", 'like', "%$query%")
      $result = $out->paginate($perpage);
      // //filter hanya yang sisa quotanya > 0
      // if (count($out) > 0)
      // {
        //   $out = $out->filter(function($item){
          //     return $item->sisa_kuota_aktif > 0;
          //   });
          // }
          // return [
            //   'items' => $out,
            // ];
            return response()->json($result, 200, [], JSON_PRETTY_PRINT);
          }

          public function getPelatihanAktif($profilUsahaID, Request $request)
          {

            $getPesertaID = ProfilUsaha::select([
              'users.profil_id as peserta_id'
              ])
              ->join('users', 'users_profil_usaha.user_id','=','users.id')
              ->where('users_profil_usaha.id', $profilUsahaID)->first();
              $idSaya = $getPesertaID['peserta_id'];
              $search = $request->get('search');
              $jenis = $request->get('jenis');  //jenis usaha dari pilihan filter
              $skpd_id =  $request->get('skpd');  //id skpd
              $date = \Carbon\Carbon::now();
              $today = $date->format('Y-m-d H:i:s');
              $page = $request->get('page');
              $perpage = $request->get('perPage', 9);
              $column = [
                'created_at' => 'ref_pelatihan.created_at',
                'nama' => 'ref_pelatihan.nama',
                'skpd' => 'ref_skpd.nama',
              ];
              $orderColumn = empty($column[$request->get('column')]) ? 'ref_pelatihan.nama' : $column[$request->get('column')];
              $orderDirection = $request->get('direction', 'ASC');
              // $out = Pelatihan::query()
              $out = PelatihanAngkatan::select([
                'ref_pelatihan_angkatan.id',
                'ref_pelatihan_angkatan.pelatihan_id',
                'ref_pelatihan_angkatan.mulai',
                'ref_pelatihan_angkatan.selesai',
                'ref_pelatihan_angkatan.kuota',
                'ref_pelatihan_angkatan.nama',
                'ref_pelatihan_angkatan.keterangan',
                'ref_pelatihan_angkatan.active',
                'ref_pelatihan_angkatan.created_at',
                ])
                ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'ref_pelatihan_angkatan.pelatihan_id')
                ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
                ->whereDate("ref_pelatihan_angkatan.mulai", '>=', $today)
                ->when($jenis, function ($query, $jenis) {
                  return $query->where("ref_pelatihan.jenis_usaha_id", '=', $jenis);
                })
                ->when($skpd_id, function ($query, $skpd_id) {
                  $skpd = Skpd::find($skpd_id);
                  $skpd_ids = $this->mappingSkpd($skpd->kode);
                  return $query->whereIn('ref_skpd.id', $skpd_ids);
                })
                ->when($search, function ($query, $search) {
                  return $query->where(function ($q) use ($search) {
                    $q->whereRaw("UPPER(ref_pelatihan.nama) like '%" . strtoupper($search) . "%'")
                    ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'")
                    ->orWhereRaw("UPPER(ref_pelatihan_angkatan.nama) like '%" . strtoupper($search) . "%'")
                    ->orWhereRaw("UPPER(ref_pelatihan.lokasi) like '%" . strtoupper($search) . "%'");
                  });
                })
                ->orderBy($orderColumn, $orderDirection);

                $request->merge(['req_today' => $today]);
                $cache_key = PelatihanAngkatan::CACHE_TAG . '-apbdakan-' . md5(json_encode($request->all()));
                $cache_time = config('cache.timeout', 60 * 24 * 7);
                $data = cache()->tags([Pelatihan::CACHE_TAG, PelatihanAngkatan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
                  if (!$page) {
                    return $out->get();
                  }
                  return $out->paginate($perpage);
                });

                return PelatihanAngkatanAkanResource::collection($data);
              }

              public function getPelatihanSudah($profilUsahaID, Request $request)
              {
                // $getPesertaID = ProfilUsaha::select([
                  //   'users.profil_id as peserta_id'
                  // ])
                  // ->join('users', 'users_profil_usaha.user_id','=','users.id')
                  // ->join('profil_peserta', 'profil_peserta.nik', '=', 'users.username')
                  // ->where('users_profil_usaha.id', $profilUsahaID)
                  // ->first();
                  // $idSaya = $getPesertaID['peserta_id'];
                  $idSaya = $profilUsahaID;
                  $search = $request->get('search');
                  $page = $request->get('page');
                  $perpage = $request->get('perPage', 9);
                  $column = [
                    'created_at' => 'peserta_pelatihan.created_at',
                    'nama' => 'ref_pelatihan.nama',
                    'lokasi' => 'ref_pelatihan.lokasi',
                    'skpd' => 'ref_skpd.nama',
                    'jadwal' => 'ref_pelatihan_angkatan.mulai',
                  ];
                  $orderColumn = empty($column[$request->get('column')]) ? 'ref_pelatihan.nama' : $column[$request->get('column')];
                  $orderDirection = $request->get('direction', 'ASC');
                  $out = PesertaPelatihan::select([
                    'peserta_pelatihan.id',
                    'peserta_pelatihan.peserta_id',
                    'peserta_pelatihan.pelatihan_id',
                    'peserta_pelatihan.pelatihan_angkatan_id',
                    'peserta_pelatihan.peserta_kelompok_sasaran_id',
                    'peserta_pelatihan.penilaian',  //hasil pelatihan dimasukkan saat verifikasi dan bisa diubah saat validasi: gagal:tidak bisa mengikuti pelatihan, kurang, cukup, baik, baik sekali
                    'peserta_pelatihan.status', //status absensi: menunggu, hadir, absen
                    'peserta_pelatihan.tgl_verifikasi',
                    'peserta_pelatihan.verified_by',
                    'peserta_pelatihan.catatan_verifikasi',
                    'peserta_pelatihan.tgl_validasi',
                    'peserta_pelatihan.validated_by',
                    'peserta_pelatihan.catatan_validasi',
                    'peserta_pelatihan.created_at',
                    ])
                    ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
                    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
                    ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
                    ->where("peserta_pelatihan.peserta_id", $idSaya)
                    ->when($search, function ($query, $search) {
                      return $query->where(function ($q) use ($search) {
                        $q->whereRaw("UPPER(ref_pelatihan.nama) like '%" . strtoupper($search) . "%'")
                        ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'")
                        ->orWhereRaw("UPPER(ref_pelatihan_angkatan.nama) like '%" . strtoupper($search) . "%'")
                        ->orWhereRaw("UPPER(ref_pelatihan.lokasi) like '%" . strtoupper($search) . "%'");
                      });
                    })
                    //  dd(getQueries($out));
                    ->orderBy($orderColumn, $orderDirection);


                    $request->merge(['req_peserta' => $idSaya]);
                    $cache_key = PesertaPelatihan::CACHE_TAG . '-apbdsudah-' . md5(json_encode($request->all()));
                    $cache_time = config('cache.timeout', 60 * 24 * 7);
                    $data = cache()->tags([PesertaPelatihan::CACHE_TAG . $idSaya, Pelatihan::CACHE_TAG, PelatihanAngkatan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
                      if (!$page) {
                        return $out->get();
                      }
                      return $out->paginate($perpage);
                    });
                    // return getQueries($query);
                    // die();
                    return PesertaPelatihanSudahResource::collection($data);
                  }

                  /**
                  * daftar pelatihan all
                  *
                  * @return void
                  */
                  public function pelatihanAll(Request $request)
                  {
                    $skpd = optional(auth()->user()->profil)->skpd;
                    $skpd_id = optional($skpd)->id;

                    $query = $request->get('q');

                    $out = Pelatihan::query()
                    ->select('ref_pelatihan.*')
                    ->join('ref_kelompok_sasaran_pelatihan', 'ref_kelompok_sasaran_pelatihan.pelatihan_id', '=', 'ref_pelatihan.id')
                    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
                    ->where(function ($q) use ($query) {
                      $q->where("ref_pelatihan.nama", 'like', '%' . $query . '%')
                      ->orWhere("ref_skpd.nama", 'like', '%' . $query . '%');
                    });

                    if ($skpd_id) {
                      $out = $out->where("ref_pelatihan.skpd_id", $skpd_id);
                    }

                    $out = $out->take(10)->get();

                    return [
                      'items' => $out,
                    ];
                  }

                  public function getPelatihanWuib($profilUsahaID, Request $request){
                    $idSaya = $profilUsahaID;
                    $search = $request->get('search');
                    $page = $request->get('page');
                    $perpage = $request->get('perPage', 9);

                    $column = [
                      'created_at' => 'peserta_pelatihan.created_at',
                      'nama' => 'ref_pelatihan.nama',
                      'lokasi' => 'ref_pelatihan.lokasi',
                      'skpd' => 'ref_skpd.nama',
                      'jadwal' => 'ref_pelatihan_angkatan.mulai',
                    ];
                    $orderColumn = empty($column[$request->get('column')]) ? 'ref_pelatihan.nama' : $column[$request->get('column')];
                    $orderDirection = $request->get('direction', 'ASC');

                    $out = PesertaPelatihanWuib::select([
                      'peserta_pelatihan_wuib.id',
                      'peserta_pelatihan_wuib.peserta_id',
                      'peserta_pelatihan_wuib.pelatihan_id',
                      'peserta_pelatihan_wuib.pelatihan_angkatan_id',
                      'peserta_pelatihan_wuib.peserta_kelompok_sasaran_id',
                      'peserta_pelatihan.penilaian',  //hasil pelatihan dimasukkan saat verifikasi dan bisa diubah saat validasi: gagal:tidak bisa mengikuti pelatihan, kurang, cukup, baik, baik sekali
                      'peserta_pelatihan.status', //status absensi: menunggu, hadir, absen
                      'peserta_pelatihan.tgl_verifikasi',
                      'peserta_pelatihan.verified_by',
                      'peserta_pelatihan.catatan_verifikasi',
                      'peserta_pelatihan.tgl_validasi',
                      'peserta_pelatihan.validated_by',
                      'peserta_pelatihan.catatan_validasi',
                      'peserta_pelatihan.created_at',
                      ])
                      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
                      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
                      ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
                      ->where("peserta_pelatihan.peserta_id", $idSaya)
                      ->when($search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                          $q->whereRaw("UPPER(ref_pelatihan.nama) like '%" . strtoupper($search) . "%'")
                          ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'")
                          ->orWhereRaw("UPPER(ref_pelatihan_angkatan.nama) like '%" . strtoupper($search) . "%'")
                          ->orWhereRaw("UPPER(ref_pelatihan.lokasi) like '%" . strtoupper($search) . "%'");
                        });
                      })
                      //  dd(getQueries($out));
                      ->orderBy($orderColumn, $orderDirection);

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
                        'kelompok_sasaran' => 'required',
                        'pelatihan' => 'required',
                        'pernyataan' => 'required',
                      ]);
                    }

                    /**
                    * @param User              $user
                    * @param UpdateUserRequest $request
                    *
                    * @throws \Illuminate\Database\Eloquent\MassAssignmentException
                    *
                    * @return mixed
                    */
                    public function store(Request $request)
                    {
                      // $this->authorize('Manage Peserta') || auth()->user()->peserta_id == $peserta_profil->id;
                      $this->validator($request->all())->validate();  //this will throw error 422 if validation fail

                      $saved = \DB::transaction(function () use ($request) {
                        try {
                          $peserta_id = auth()->user()->peserta_id;
                          if ($request->is_kolaborator == 0) { //jika yang dipilih bukan pelatihan kolaborator
                            if ($request->antrian) {
                              $urutan = PesertaPelatihanAntrian::where('pelatihan_id', $request->pelatihan)->max('urutan');
                              $psa = PesertaPelatihanAntrian::create([
                                'peserta_id' => $peserta_id,
                                'pelatihan_id' => $request->pelatihan,
                                'peserta_kelompok_sasaran_id' => $request->kelompok_sasaran,
                                'urutan' => $urutan ? $urutan + 1 : 1,
                              ]);

                              return true;
                            }
                            $ps = PesertaPelatihan::firstOrCreate([
                              'peserta_id' => $peserta_id,
                              'pelatihan_id' => $request->pelatihan,
                              'peserta_kelompok_sasaran_id' => $request->kelompok_sasaran,
                              // 'status' => 'menunggu', //menunggu verifikasi berkas
                            ]);
                          } else { //jika yang dipilih pelatihan kolaborator
                            PesertaPltKolaborator::firstOrCreate([
                              'peserta_id' => $peserta_id,
                              'pelatihan_kolab_id' => $request->pelatihan,
                            ]);
                          }
                        } catch (\Exception $ex) {
                          \Log::debug('Error Saving data Pendaftaran Pelatihan oleh Peserta! ' . $ex->getMessage());
                          return false;
                        }

                        return true;
                      });

                      return $saved ? $this->redirectResponse($request, 'Pendaftaran Pelatihan Peserta BERHASIL disimpan!')
                      : $this->redirectResponse($request, 'Pendaftaran Pelatihan Peserta GAGAL disimpan!', 'error');
                    }

                    public function mendaftarPelatihanApbd(Request $request)
                    {
                      $data = request()->validate([
                        'peserta_id' => 'required',
                        'peserta_kelompok_sasaran_id' => 'required',
                        'pelatihan_id' => 'required',
                        'pelatihan_angkatan_id' => 'required',
                      ]);

                      //cek apakah sedang mengikuti pelatihan apbd
                      $pelatihan = PesertaPelatihan::where('peserta_id', $request->peserta_id)->where('status','menunggu')->first();
                      if ($pelatihan) return response()->json(['status' => false, 'message' => 'Pendaftaran Pelatihan Tidak Dapat Diproses! Peserta sudah/sedang mengikuti pelatihan APBD.'], 504);

                      $angkatan = PelatihanAngkatan::find($request->pelatihan_angkatan_id);
                      //cek apakah jadwal masih belum lewat
                      if ($angkatan->mulai->lte(\Carbon\Carbon::now())) return response()->json(['status' => false, 'message' => 'Pendaftaran Platihan Tidak Dapat Diproses! Jadwal Pelatihan sudah dimulai.'], 504);

                      //cek apakah quota masih tersedia
                      $peserta = PesertaPelatihan::where('pelatihan_id', $request->pelatihan_id)->get();
                      $jumlah = $peserta->count();
                      $quota = $angkatan ? $angkatan->kuota - $jumlah : 0;
                      if ($quota <= 0)  return response()->json(['status' => false, 'message' => 'Pendaftaran Pelatihan Tidak Dapat Diproses! Quota peserta sudah penuh.'], 504);

                      //cek peserta tidak bisa mengikuti pelatihan apbd 2x jika status sudah absen
                      $peserta = PesertaPelatihan::where('peserta_id', $request->peserta_id)->where('status', 'hadir')->first();
                      if ($peserta) return response()->json(['status' => false, 'message' => 'Pelatihan APBD merupakan Pelatihan Kewirausahaan yang diselenggarakan oleh Perangkat Daerah Penyelenggara Jakpreneur menggunakan dana APBD yang meliputi pelatihan teknis maupun pelatihan non-teknis. Setiap peserta hanya dapat mengikuti Pelatihan APBD satu kali.'], 504);

                      try {
                        $saved = PesertaPelatihan::create($data);
                      } catch (\Exception $ex) {
                        // \Log::debug('Error Saving data Pendaftaran Pelatihan APBD! ' . $ex->getMessage());
                        return response()->json(['status' => false, 'message' => 'Pendaftaran Platihan Tidak Dapat Diproses! Jadwal Pelatihan sudah dimulai. ' . $ex->getMessage()], 504);
                      }

                      return $saved ? response()->json(['status' => true, 'data'=>new PesertaPelatihanInfoResource($saved), 'message' => 'Pendaftaran Pelatihan Peserta BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Pendaftaran Pelatihan Peserta GAGAL disimpan!'], 504);
                    }

                    public function batalkanPendaftaran(PesertaPelatihan $model) {
                      $deleted = $model->delete();
                      return $deleted ? response()->json(['status' => true, 'data' => new PesertaPelatihanInfoResource($model), 'message' => 'Data pendaftaran pelatihan BERHASIL dihapus!'], 200) : response()->json(['status' => false, 'message' => 'Data pendaftaran pelatihan GAGAL dihapus!'], 504);
                    }

                    /**
                    * daftar peserta antrian
                    *
                    * @return void
                    */
                    public function pesertaAntrian(Request $request)
                    {
                      $search = $request->get('q');
                      $skpd = optional(auth()->user()->profil)->skpd;
                      $skpd_id = optional($skpd)->id;
                      $query = PesertaPelatihanAntrian::with(['profilPeserta', 'pelatihan' => function ($q) {
                        $q->where('skpd_id', 340);
                      }]);

                      $query = $query->get();
                      return [
                        'data' => $query,
                      ];
                    }

                    public function cancelPengajuan($peserta, $is_apbd, Request $request)
                    {
                      $peserta = ProfilPeserta::findBySlug($peserta);

                      try {
                        if ($is_apbd == 'true') {
                          PesertaPelatihan::where('peserta_id', $peserta->id)->whereNull('pelatihan_angkatan_id')->delete();
                        } else {
                          PesertaPltKolaborator::where('peserta_id', $peserta->id)->whereNull('status_validasi')->delete();
                        }

                        return $this->redirectResponse($request, 'Pengajuan berhasil dibatalkan!');
                      } catch (\Throwable $th) {
                        \Log::notice('Pengajuan tidak berhasil dibatalkan, peserta_id=' . $peserta->id);
                        return $this->redirectResponse($request, 'Pengajuan tidak berhasil dibatalkan!', 'error');
                      }
                    }

                    // pelatihan digital
                    public function getDigitalAkan(Request $request){
                      
                      $search = $request->get('search');
                      $date = \Carbon\Carbon::now();
                      $year = $date->format('Y');
                      $today = $date->format('Y-m-d');
                      $page = $request->get('page');
                      $perpage = $request->get('perPage', 9);
                      $column = [
                        'created_at' => 'ref_pelatihan_digital.tanggal_mulai_pendaftaran',
                        'nama_pelatihan' => 'ref_pelatihan_digital.nama_pelatihan',
                        'pelatihan_link' => 'ref_pelatihan_digital.pelatihan_link',
                        'penanggung_jawab' => 'ref_pelatihan_digital.penanggung_jawab',
                        'jadwal_pemberkasan' => 'ref_pelatihan_digital.tanggal_mulai_pemberkasan',
                        'jadwal_pelatihan' => 'ref_pelatihan_digital.tanggal_mulai_pelatihan',
                      ];
                      $orderColumn = empty($column[$request->get('column')]) ? 'ref_pelatihan_digital.tanggal_mulai_pendaftaran' : $column[$request->get('column')];
                      $orderDirection = $request->get('direction', 'ASC');
                      $query = PelatihanDigital::select([
                        'ref_pelatihan_digital.id',
                        'ref_pelatihan_digital.nama_pelatihan',
                        'ref_pelatihan_digital.pelatihan_link',
                        'ref_pelatihan_digital.penanggung_jawab',
                        'ref_pelatihan_digital.ponsel_penanggung_jawab',
                        'ref_pelatihan_digital.tanggal_mulai_pendaftaran',
                        'ref_pelatihan_digital.tanggal_selesai_pendaftaran'
                        ])
                        ->where('ref_pelatihan_digital.active', 1)
                        ->when($search, function ($query, $search) {
                          return $query->where(function ($q) use ($search) {
                            $q->whereRaw("UPPER(ref_pelatihan_digital.nama_pelatihan) like '%" . strtoupper($search) . "%'")
                            ->orWhereRaw("UPPER(ref_pelatihan_digital.penanggung_jawab) like '%" . strtoupper($search) . "%'");
                          });
                        })
                        ->orderBy($orderColumn, $orderDirection)->get()->paginate($perpage);

                        return PelatihanDigitalAkanInfoResource::collection($query);

                      }

                      // mendaftar pelatihan digital
                      public function mendaftarPelatihanDigital(Request $request){
                        $profil = auth()->user()->profil;
                        try {
                          $data = new PelatihanDigitalPeserta;
                          $data->pelatihan_id = $request->id;
                          $data->nama_pelatihan = $request->nama_pelatihan;
                          $data->peserta_id = $profil->id;
                          $data->nik = $profil->nik;
                          $data->jumlah_daftar = 1;
                          $data->status = 1;
                          $data->save();
                        } catch (\Exception $ex) {
                          return response()->json([
                            'status' => false,
                            'message' => 'Pendaftaran Platihan Tidak Dapat Diproses! Jadwal Pelatihan sudah dimulai. ' . $ex->getMessage()
                          ], 504);
                        }

                        return response()->json([
                          'url' => $request->pelatihan_link,
                          'status' => 'success',
                          'message' => 'sukses mendaftar',
                        ], 201);
                      }

                      public function getDigitalSudah(Request $request){
                        $search = $request->get('search');
                        $date = \Carbon\Carbon::now();
                        $year = $date->format('Y');
                        $today = $date->format('Y-m-d');
                        $page = $request->get('page');
                        $perpage = $request->get('perPage', 9);
                        $column = [
                          'created_at' => 'ref_pelatihan_digital.tanggal_mulai_pendaftaran',
                          'nama_pelatihan' => 'ref_pelatihan_digital.nama_pelatihan',
                          'kecamatan' => 'ref_pelatihan_digital.kecamatan',
                          'penanggung_jawab' => 'ref_pelatihan_digital.penanggung_jawab',
                          'jadwal_pemberkasan' => 'ref_pelatihan_digital.tanggal_mulai_pemberkasan',
                          'jadwal_pelatihan' => 'ref_pelatihan_digital.tanggal_mulai_pelatihan',
                        ];
                        $orderColumn = empty($column[$request->get('column')]) ? 'ref_pelatihan_digital.tanggal_mulai_pendaftaran' : $column[$request->get('column')];
                        $orderDirection = $request->get('direction', 'ASC');
                        $query = PelatihanDigitalPeserta::select([
                          'ref_pelatihan_digital.id',
                          'pelatihan_digital_peserta.nama_pelatihan',
                          'ref_pelatihan_digital.kecamatan',
                          'ref_pelatihan_digital.penanggung_jawab',
                          'ref_pelatihan_digital.ponsel_penanggung_jawab',
                          'ref_pelatihan_digital.tanggal_mulai_pendaftaran',
                          'ref_pelatihan_digital.tanggal_selesai_pendaftaran',
                          'ref_pelatihan_digital.created_by'
                          ])
                          ->join('ref_pelatihan_digital', 'ref_pelatihan_digital.id', '=', 'pelatihan_digital_peserta.pelatihan_id')
                          ->where('ref_pelatihan_digital.active', 1)
                          ->when($search, function ($query, $search) {
                            return $query->where(function ($q) use ($search) {
                              $q->whereRaw("UPPER(ref_pelatihan_digital.nama_pelatihan) like '%" . strtoupper($search) . "%'")
                              ->orWhereRaw("UPPER(ref_pelatihan_digital.penanggung_jawab) like '%" . strtoupper($search) . "%'");
                            });
                          })
                          ->orderBy($orderColumn, $orderDirection)->get()->paginate($perpage);

                          return $query;
                        }

                        public function getDigitalExist(Request $request){
                          $query = PelatihanDigital::select([
                            'ref_pelatihan_digital.id',
                            'pelatihan_digital_peserta.nama_pelatihan',
                            'pelatihan_digital_peserta.pelatihan_id as pelatihan_id',
                            'ref_pelatihan_digital.pelatihan_link',
                            'ref_pelatihan_digital.penanggung_jawab',
                            'ref_pelatihan_digital.ponsel_penanggung_jawab',
                            'ref_pelatihan_digital.tanggal_mulai_pendaftaran',
                            'ref_pelatihan_digital.tanggal_selesai_pendaftaran',
                            'ref_pelatihan_digital.created_by'
                            ])
                            ->join('pelatihan_digital_peserta', 'pelatihan_digital_peserta.pelatihan_id', '=', 'ref_pelatihan_digital.id')
                            ->where('ref_pelatihan_digital.active', 1)
                            ->where('pelatihan_digital_peserta.peserta_id', $request->user_id)
                            ->where('pelatihan_digital_peserta.pelatihan_id', $request->pelatihan_id)
                            ->get();

                            return $query;
                          }

                        }
