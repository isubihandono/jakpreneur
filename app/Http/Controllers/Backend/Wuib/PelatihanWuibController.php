<?php
// 13 juli 2023
namespace App\Http\Controllers\Backend\Wuib;

use App\Http\Resources\PelatihanWuibAngkatanInfoResource;
use App\Http\Resources\WuibInfoResource;
use App\Models\bantuanUsaha;
use App\Models\barang;
use App\Models\Kasi;
use App\Models\PelatihanWUIB;
use App\Models\PelatihanWuibAbsensi;
use App\Models\PelatihanWuibAbsensiDetails;
use App\Models\PelatihanWuibAngkatan;
use App\Models\PesertaAntrianPelatihanWuib;
use App\Models\PesertaPelatihanWuib;
use App\Models\ProfilKasatpel;
use App\Models\ProfilPeserta;
use App\Models\ProfilPendamping;
use App\Models\User;
use App\Models\RefTtdWuib;
use App\Repositories\Contracts\WuibRepository;
use App\Http\Controllers\Backend\BackendController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use TCPDF;
use DB;
use App\Services\WhatsappApi;

use Barryvdh\DomPDF\Facade as PDF;

class PelatihanWuibController extends BackendController
{

  /**
  * @var WuibRepository
  *
  */

  protected $wuibRepo;

  /**
  *
  * Create a new controller instance
  * @param WuibRepository $wuibRepo
  *
  */
  public function __construct(WuibRepository $wuibRepo)
  {
    $this->wuibRepo = $wuibRepo;
  }

  /**
  *
  * This for get data jenis usaha
  *
  */

  public function getJenisUsaha(Request $request)
  {
    $search = $request->search;
    $table = \DB::table('ref_jenis_usaha');

    $query = $table->select(
      'ref_jenis_usaha.id',
      'ref_jenis_usaha.nama'
      )
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_jenis_usaha.nama) like '%" . strtoupper($search) . "%'")
          ->orwhereRaw("UPPER(ref_jenis_usaha.id) = $search ");
        });
      })
      ->where('ref_jenis_usaha.active', 1)
      ->get();

      return $query;

    }

    /**
    *
    * This for get data barang bantuan usaha
    *
    */

    public function getBantuanUsaha(Request $request)
    {

      $nrk = auth()->user()->username;
      $table = \DB::table('ref_bantuan_usaha');
      $search = $request->search;
      $jenis_barang = $request->jenis;

      if($jenis_barang == "1"){
        $query = $table->select(
          'ref_bantuan_usaha.id',
          'ref_bantuan_usaha.nama_paket',
          'ref_bantuan_usaha.nama_penyelenggara'
          // \DB::raw("replace(replace(ref_bantuan_usaha.nama_barang, ' ', ''), ',', ', ') AS nama_barang")

          )
          ->when($search, function ($query, $search) {
            return $query->where(function ($q) use ($search) {
              $q->whereRaw("UPPER(ref_bantuan_usaha.nama) like '%" . strtoupper($search) . "%'");
            });
          })
          ->where('ref_bantuan_usaha.jenis_barang', $jenis_barang)
          ->where('ref_bantuan_usaha.created_by', $nrk)

          ->get();
        }else{
          $query = $table->select(
            'ref_bantuan_usaha.id',
            'ref_bantuan_usaha.nama_barang as nama_paket',
            'ref_bantuan_usaha.nama_penyelenggara'
            // \DB::raw("replace(replace(ref_bantuan_usaha.nama_barang, ' ', ''), ',', ', ') AS nama_barang")

            )
            ->when($search, function ($query, $search) {
              return $query->where(function ($q) use ($search) {
                $q->whereRaw("UPPER(ref_bantuan_usaha.nama) like '%" . strtoupper($search) . "%'");
              });
            })
            ->where('ref_bantuan_usaha.jenis_barang', $jenis_barang)
            ->where('ref_bantuan_usaha.created_by', $nrk)

            ->get();
          }

          return $query;

        }

        /**
        *
        * this for get penanggung jawab
        *
        */

        public function getPenanggungJawab(Request $request)
        {
          $date = Carbon::now();
          $dateOnly = $date->format('Y-m-d');
          $year = $date->format('Y');
          $bantuan_id = $request->bantuan_id;
          $table = \DB::table('profil_pendamping');

          $query = $table->select([
            'profil_pendamping.id',
            'profil_pendamping.nama',
            'profil_pendamping.ponsel',
            'profil_pendamping.skpd_id',
            'profil_pendamping.active',
            'ref_skpd.nama as skpd'

            ])
            // ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
            ->join('ref_skpd', function ($join) use ($year) {
              $join->on('ref_skpd.id', '=', 'profil_pendamping.skpd_id');
              // ->where('ref_skpd.tahun_aktif', $year);
            })
            ->where('profil_pendamping.active', 1)

            ->get();
            return [
              'items' => $query
            ];
          }

          /**
          * Store a newly created resource in storage.
          *
          * @param  \Illuminate\Http\Request  $request
          * @return \Illuminate\Http\Response
          */
          public function store(Request $request)
          {
            $skpd = auth()->user()->profil ? auth()->user()->profil->skpd : auth()->user()->isAdminSkpd();
            if ($skpd) {
              $kode_skpd = $skpd->kode;
            }
            if (auth()->user()->isAdminSkpd()) {
              $skpd = optional(auth()->user()->profil)->skpd;
            }
            $this->authorize('Manage WUIB');

            $user = optional(auth()->user());
            // $a  = !empty($request->kecamatan) ? collect($request->kecamatan)->pluck('nama')->implode(', '): '';

            $request->merge([
              'kecamatan' => !empty($request->kecamatan) ? collect($request->kecamatan)->pluck('id')->implode(', '): '',
              'jenis_usaha' => is_array($request->jenis_usaha) ? $request->jenis_usaha['id'] : $request->jenis_usaha,
              'jenis_barang' => is_array($request->jenis_barang) ? $request->jenis_barang['value'] : $request->jenis_barang,
              'nama_barang' => is_array($request->nama_barang) ? $request->nama_barang['id'] : $request->nama_barang,
              //'penanggung_jawab' => is_array($request->penanggung_jawab) ? $request->penanggung_jawab['id'] : $request->penanggung_jawab,
              'created_by' => $user->username,
              'nama_penyelenggara' => $kode_skpd
            ]);

            $input = $this->wuibRepo->make(
              $request->only(
                'nama_pelatihan',
                'jenis_usaha',
                'jenis_barang',
                'nama_barang',
                'kuota_peserta',
                'penanggung_jawab',
                'ponsel_pj',
                'tanggal_mulai_pendaftaran',
                'tanggal_selesai_pendaftaran',
                'created_by',
                'kecamatan',
                'nama_penyelenggara'
                )
              );


              $result = $this->wuibRepo->save($input, $request->input(), $request->file('file_upload'), $request->file('image_banner'));

              $bantuanUsaha = bantuanUsaha::where('id', $input['nama_barang'])->first();

              $updBantuanUsaha = bantuanUsaha::where('id', $input->nama_barang)->update(['jumlah' => $input['kuota_peserta']]);


              for ($i = 0; $i < $request->input('kuota_peserta', 0); ++$i) {


                // $i = $i++;
                $barang = barang::create([
                  'nama_barang' => $bantuanUsaha->nama_barang,
                  'bantuan_usaha_id' => $bantuanUsaha->id,
                  'pelatihan_wuib_id' => $result->id
                ]);

                $kode_barang = $bantuanUsaha->kode_bantuan_usaha . str_pad($barang->id, 3, "0", STR_PAD_LEFT);
                $barang->update(['kode_barang' => $kode_barang]);

              }


              return $this->redirectResponse($request, 'Pelatihan WUIB berhasil diinput.', 'success', $result);


              # code...
            }


            /**
            * Update the specified resource in storage.
            *
            * @param  \Illuminate\Http\Request  $request
            * @param  int  $id
            * @return \Illuminate\Http\Response
            */

            public function update($wuid, Request $request)
            {
              $this->authorize('Manage WUIB');
              // AMBIL DATA PELATIHAN WUIB
              $PelatihanWuib = PelatihanWUIB::findBySlug($wuid);

              // UPDATE DATA BERDASARKAN REQUEST
              $request->merge([
                'kecamatan' => !empty($request->kecamatan) ? collect($request->kecamatan)->pluck('id')->implode(', '): '',
                'jenis_usaha' => is_array($request->jenis_usaha) ? $request->jenis_usaha['id'] : $request->jenis_usaha,
                'jenis_barang' => is_array($request->jenis_barang) ? $request->jenis_barang['value'] : $request->jenis_barang,
                'nama_barang' => is_array($request->nama_barang) ? $request->nama_barang['id'] : $request->nama_barang,
              ]);

              $PelatihanWuib->fill(
                $request->only(
                  'nama_pelatihan',
                  'jenis_usaha',
                  'jenis_barang',
                  'nama_barang',
                  'kuota_peserta',
                  'penanggung_jawab',
                  'ponsel_pj',
                  'tanggal_mulai_pendaftaran',
                  'tanggal_selesai_pendaftaran',
                  'kecamatan',
                  )
                );
                // EKSEKUSI UPDATE
                $result = $this->wuibRepo->save($PelatihanWuib, $request->input(), $request->file('file_upload'), $request->file('image_banner'));
                return $this->redirectResponse($request, 'Pelatihan berhasil di perbaharui.', 'success', $result);
              }

              /**
              * Search list event.
              *
              * @param  \Illuminate\Http\Request  $request
              * @return \Illuminate\Http\Response
              */
              public function search(Request $request)
              {
                $search = $request->search;
                $nrk = auth()->user()->username;
                $date = Carbon::now();
                $dateOnly = $date->format('Y-m-d');
                $year = $date->format('Y');
                $skpd_kode = auth()->user()->profil->skpd->kode;

                if($request->exportData != 'true'){
                  $query = PelatihanWUIB:: select([
                    'ref_pelatihan_wuib.id',
                    'ref_pelatihan_wuib.nama_pelatihan',
                    'ref_pelatihan_wuib.jenis_usaha',
                    'ref_pelatihan_wuib.jenis_barang',
                    'ref_pelatihan_wuib.nama_barang',
                    'ref_pelatihan_wuib.kuota_peserta',
                    'ref_pelatihan_wuib.penanggung_jawab',
                    'ref_pelatihan_wuib.ponsel_pj',
                    'ref_pelatihan_wuib.tanggal_mulai_pendaftaran',
                    'ref_pelatihan_wuib.tanggal_selesai_pendaftaran',
                    'ref_pelatihan_wuib.created_by',
                    'ref_pelatihan_wuib.created_at',
                    'ref_pelatihan_wuib.updated_at',
                    'ref_pelatihan_wuib.kecamatan',
                    \DB::RAW("(select count(id) from peserta_pelatihan_wuib where pelatihan_wuib_id =ref_pelatihan_wuib.id) as kuota_terpakai"),
                    \DB::RAW("(select count(id) from ref_pelatihan_wuib_angkatan where pelatihan_wuib_id =ref_pelatihan_wuib.id) as angkatan_terpakai"),
                    \DB::raw("CASE
                    WHEN TO_CHAR(
                      ref_pelatihan_wuib.tanggal_selesai_pendaftaran, 'yyyy-mm-dd' ) > '". $dateOnly."' THEN 'belum' ELSE 'selesai'
                      END as status")

                      ])
                      ->join('ref_skpd', 'ref_pelatihan_wuib.nama_penyelenggara','=','ref_skpd.kode')
                      ->join('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'ref_pelatihan_wuib.jenis_usaha')
                      ->join('ref_bantuan_usaha', 'ref_bantuan_usaha.id', '=', 'ref_pelatihan_wuib.nama_barang')
                      ->where('ref_pelatihan_wuib.active', 1)
                      ->where('ref_skpd.kode', $skpd_kode)
                      ->where('ref_skpd.tahun_aktif', $year)
                      ->when($search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                          $q->whereRaw("UPPER(ref_pelatihan_wuib.nama_pelatihan) like '%" . strtoupper($search) . "%'")
                          ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
                        });
                      });
                      if ($request->has('status')) {
                        if($request->status == 'pemberkasan_berjalan') {
                          $query = $query->where(\DB::raw("TO_CHAR(ref_pelatihan_wuib.tanggal_mulai_pemberkasan, 'yyyy-mm-dd')"), '>', $dateOnly);
                        }
                        else if($request->status == 'pemberkasan_selesai') {
                          $query = $query->where(\DB::raw("TO_CHAR(ref_pelatihan_wuib.tanggal_selesai_pemberkasan, 'yyyy-mm-dd')"), '<', $dateOnly);
                        }
                        else if($request->status == 'pelatihan_berlajalan') {
                          $query = $query->where(\DB::raw("TO_CHAR(ref_pelatihan_wuib.tanggal_mulai_pelatihan, 'yyyy-mm-dd')"), '>', $dateOnly);
                        }
                        else if($request->status == 'pelatihan_selesai') {
                          $query = $query->where(\DB::raw("TO_CHAR(ref_pelatihan_wuib.tanggal_selesai_pelatihan, 'yyyy-mm-dd')"), '<', $dateOnly);
                        }
                      }
                      $query = $query->orderBy('ref_pelatihan_wuib.id', 'DESC');
                      $result =  $query->get();
                      return WuibInfoResource::collection($result);

                    }else{

                      $query = PelatihanWUIB:: select([
                        'ref_pelatihan_wuib.id',
                        'ref_pelatihan_wuib.nama_pelatihan',
                        'ref_pelatihan_wuib.jenis_barang',
                        'ref_pelatihan_wuib.updated_at',
                        'ref_pelatihan_wuib_angkatan.nama as nama_angkatan',
                        'ref_pelatihan_wuib_angkatan.tanggal_mulai_pemberkasan',
                        'ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan',
                        'ref_pelatihan_wuib_angkatan.lokasi_pemberkasan',
                        'ref_pelatihan_wuib_angkatan.lokasi_pelatihan',
                        'ref_pelatihan_wuib_angkatan.kuota',
                        \DB::RAW("(select count(id) from peserta_pelatihan_wuib
                        where pelatihan_wuib_id =ref_pelatihan_wuib.id
                        and is_validated = '1'
                        and pelatihan_wuib_angkatan_id is not null
                        ) as jumlah_peserta")
                        ])
                        ->join('ref_skpd', 'ref_pelatihan_wuib.nama_penyelenggara','=','ref_skpd.kode')
                        ->join('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'ref_pelatihan_wuib.jenis_usaha')
                        ->join('ref_bantuan_usaha', 'ref_bantuan_usaha.id', '=', 'ref_pelatihan_wuib.nama_barang')
                        ->join('ref_pelatihan_wuib_angkatan', 'ref_pelatihan_wuib_angkatan.pelatihan_wuib_id', '=', 'ref_pelatihan_wuib.id')
                        ->where('ref_pelatihan_wuib.active', 1)
                        ->where('ref_skpd.kode', $skpd_kode)
                        ->where('ref_skpd.tahun_aktif', $year);
                        $query = $query->orderBy('ref_pelatihan_wuib.id', 'DESC');
                        // dd(getQueries($query));

                        $mapping = $query->get()->map(function ($row) {
                          $index = 1;
                          if($row->jenis_barang != '1'){
                            $jenis_barang = "PAKET";
                          }else{
                            $jenis_barang = "TIDAK PAKET";
                          }


                          return [
                            'Nama Pelatihan WUIB' => $row->nama_pelatihan,
                            'Nama Angkatan Pelatihan' => $row->nama_angkatan,
                            'Jenis Barang' => $jenis_barang,
                            'Jadwal Pemberkasan' => $row->tanggal_mulai_pemberkasan,
                            'Jadwal Pelatihan' => $row->tanggal_mulai_pelatihan,
                            'Lokasi Pemberkasan' => $row->lokasi_pemberkasan,
                            'Lokasi Pelatihan' => $row->lokasi_pelatihan,
                            'Kuota Angkatan' => $row->kuota,
                            'Peserta Terdaftar' => $row->jumlah_peserta,
                          ];

                        });

                        $report_name = 'Report Pelatihan WUIB';
                        return $this->exportExcel(
                          $mapping,$report_name
                        );

                      }


                    }

                    public function storeAngkatan($slug_path, Request $request)
                    {
                      $wuib = PelatihanWUIB::findBySlug($slug_path);

                      $kuota = $wuib ? $wuib->kuota_peserta - $request->kuota : 0;
                      if ($kuota <= 0)  return response()->json(['status' => 400, 'message' => 'Pelatihan Angkatan Wuib Tidak Dapat Diproses! Quota yang dimasukan lebih atau sudah penuh.'], 400);


                      $data = [
                        'pelatihan_wuib_id' => $wuib->id,
                        'nama' => $request->nama,
                        'tanggal_mulai_pemberkasan' => $request->tanggal_mulai_pemberkasan,
                        'tanggal_selesai_pemberkasan' => $request->tanggal_selesai_pemberkasan,
                        'tanggal_mulai_pelatihan' => $request->tanggal_mulai_pelatihan,
                        'tanggal_selesai_pelatihan' => $request->tanggal_selesai_pelatihan,
                        'lokasi_pemberkasan' => $request->lokasi_pemberkasan,
                        'lokasi_pelatihan' => $request->lokasi_pelatihan,
                        'kuota' => $request->kuota,

                      ];

                      $result = PelatihanWuibAngkatan::create($data);
                      // $result =

                      return $this->redirectResponse($request, 'Pelatihan Angkatan WUIB berhasil diinput.', 'success', $result);



                    }

                    public function updateAngkatan($slug_path, Request $request)
                    {
                      # code...
                    }

                    public function searchPelatihan($kode_skpd, Request $request)
                    {
                      $date = Carbon::now();
                      $dateOnly = $date->format('Y-m-d');
                      $year = $date->format('Y');
                      $search = $request->search;
                      $year = $date->format('Y');
                      $skpd_kode = auth()->user()->profil->skpd->kode;
                      $query = PelatihanWUIB::select([
                        'ref_pelatihan_wuib.id',
                        'ref_pelatihan_wuib.nama_pelatihan',
                        'ref_pelatihan_wuib.jenis_usaha',
                        'ref_pelatihan_wuib.jenis_barang',
                        'ref_pelatihan_wuib.nama_barang',
                        'ref_pelatihan_wuib.kuota_peserta',
                        'ref_pelatihan_wuib.penanggung_jawab',
                        'ref_pelatihan_wuib.ponsel_pj',
                        'ref_pelatihan_wuib.tanggal_mulai_pendaftaran',
                        'ref_pelatihan_wuib.tanggal_selesai_pendaftaran',
                        'ref_pelatihan_wuib.created_by',
                        'ref_pelatihan_wuib.created_at',
                        'ref_pelatihan_wuib.updated_at',
                        \DB::raw("CASE
                        WHEN TO_CHAR(
                          ref_pelatihan_wuib.tanggal_mulai_pendaftaran, 'yyyy-mm-dd' ) > '" . $dateOnly . "' THEN 'belum' ELSE 'selesai'
                          END as status")
                          ])
                          // ->join('profil_pendamping', 'profil_pendamping.id', '=', 'ref_pelatihan_wuib.penanggung_jawab')
                          ->join('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'ref_pelatihan_wuib.jenis_usaha')
                          ->join('ref_bantuan_usaha', 'ref_bantuan_usaha.id', '=', 'ref_pelatihan_wuib.nama_barang')
                          ->join('ref_skpd', 'ref_pelatihan_wuib.nama_penyelenggara','=','ref_skpd.kode')
                          ->where('ref_pelatihan_wuib.active', 1)
                          ->where('ref_skpd.kode', $skpd_kode)
                          ->where('ref_skpd.tahun_aktif', $year)

                          ->when($search, function ($query, $search) {
                            return $query->where(function ($q) use ($search) {
                              $q->whereRaw("UPPER(ref_pelatihan_wuib.nama_pelatihan) like '%" . strtoupper($search) . "%'")
                              ;
                            });
                          });
                          // return getQueries($query);
                          // die();
                          $result = $query->orderBy('ref_pelatihan_wuib.id', 'DESC')->get();

                          //  return $result;
                          //  die();

                          return WuibInfoResource::collection($result);

                        }

                        public function showAngkatan($slug_path, Request $request)
                        {
                          $search = $request->get('search');
                          $date = Carbon::now();
                          $dateOnly = $date->format('Y-m-d');
                          $pelatihan = PelatihanWUIB::findBySlug($slug_path);

                          $query = PelatihanWuibAngkatan::select([
                            'ref_pelatihan_wuib_angkatan.id',
                            'ref_pelatihan_wuib_angkatan.pelatihan_wuib_id',
                            'ref_pelatihan_wuib_angkatan.nama',
                            'ref_pelatihan_wuib_angkatan.tanggal_mulai_pemberkasan',
                            'ref_pelatihan_wuib_angkatan.tanggal_selesai_pemberkasan',
                            'ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan',
                            'ref_pelatihan_wuib_angkatan.tanggal_selesai_pelatihan',
                            'ref_pelatihan_wuib_angkatan.lokasi_pemberkasan',
                            'ref_pelatihan_wuib_angkatan.lokasi_pelatihan',
                            'ref_pelatihan_wuib_angkatan.kuota',
                            \DB::raw("CASE
                            WHEN TO_CHAR(
                              ref_pelatihan_wuib_angkatan.tanggal_mulai_pemberkasan, 'yyyy-mm-dd' ) > '" . $dateOnly . "' THEN 'belum' ELSE 'selesai'
                              END as status_pemberkasan"
                            ),
                            \DB::raw("CASE
                            WHEN TO_CHAR(
                              ref_pelatihan_wuib_angkatan.tanggal_mulai_pelatihan, 'yyyy-mm-dd' ) > '" . $dateOnly . "' THEN 'belum' ELSE 'selesai'
                              END as status_pelatihan"
                            ),

                            ])
                            ->when($search, function ($query, $search) {
                              return $query->where(function ($q) use ($search) {
                                $q->whereRaw("UPPER(ref_pelatihan_wuib_angkatan.nama) like '%" . strtoupper($search) . "%'")
                                ->orWhereRaw("UPPER(ref_pelatihan_wuib_angkatan.lokasi_pemberkasan) like '%" . strtoupper($search) . "%'")
                                ->orWhereRaw("UPPER(ref_pelatihan_wuib_angkatan.lokasi_pelatihan) like '%" . strtoupper($search) . "%'");
                              });
                            })
                            ->where('pelatihan_wuib_id', $pelatihan->id)
                            ->get();

                            return PelatihanWuibAngkatanInfoResource::collection($query);

                          }

                          public function listPeserta($slug_path, Request $request)
                          {

                            $search = $request->get('search');
                            $date = Carbon::now();
                            $dateOnly = $date->format('Y-m-d');

                            $pelatihanAngkatan = PelatihanWuibAngkatan::findBySlug($slug_path);

                            $query = PesertaPelatihanWuib::with('detailAbsen','pelatihanAngkatanWuib')->select([
                              // $query = $table->select([
                                'peserta_pelatihan_wuib.id',
                                'peserta_pelatihan_wuib.nik',
                                'peserta_pelatihan_wuib.kk',
                                'peserta_pelatihan_wuib.nib',
                                'peserta_pelatihan_wuib.nama',
                                'peserta_pelatihan_wuib.ponsel',
                                'peserta_pelatihan_wuib.nama_usaha',
                                'peserta_pelatihan_wuib.jenis_usaha',
                                'peserta_pelatihan_wuib.pelatihan_wuib_id',
                                'peserta_pelatihan_wuib.is_validated',
                                'peserta_pelatihan_wuib.is_kasatpel',
                                'peserta_pelatihan_wuib.is_absen',
                                'peserta_pelatihan_wuib.ikut_pelatihan',
                                'peserta_pelatihan_wuib.created_at',
                                'peserta_pelatihan_wuib.updated_at',
                                'peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id',
                                'pelatihan_wuib_absensis.total_hari as kehadiran',
                                'peserta_pelatihan_wuib.nomor_bast',
                                \DB::raw("CASE
                                WHEN peserta_pelatihan_wuib.ikut_pelatihan = 1 THEN 'ikut'
                                WHEN peserta_pelatihan_wuib.ikut_pelatihan = 2 THEN 'tidak_ikut'
                                END as status"),
                                \DB::raw("CASE
                                WHEN pelatihan_wuib_absensis.total_hari IS NOT NULL  THEN 'diisi'
                                WHEN pelatihan_wuib_absensis.total_hari IS NULL  THEN 'belum_diisi'
                                END as kehadiran")
                                ])
                                ->join('peserta_antrian_wuib', 'peserta_antrian_wuib.peserta_pelatihan_wuib_id', 'peserta_pelatihan_wuib.id')
                                ->leftJoin('pelatihan_wuib_absensis', 'pelatihan_wuib_absensis.peserta_pelatihan_wuib_id', 'peserta_pelatihan_wuib.id')
                                ->when($search, function ($query, $search) {
                                  return $query->where(function ($q) use ($search) {
                                    $q->whereRaw("UPPER(peserta_pelatihan_wuib.nama) like '%" . strtoupper($search) . "%'")
                                    ->orWhereRaw("UPPER(peserta_pelatihan_wuib.nik) like '%" . strtoupper($search) . "%'")
                                    ->orWhereRaw("UPPER(peserta_pelatihan_wuib.kk) like '%" . strtoupper($search) . "%'");
                                  });
                                })
                                ->where('peserta_pelatihan_wuib.pelatihan_wuib_id', $pelatihanAngkatan->pelatihan_wuib_id)
                                ->where('peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id', $pelatihanAngkatan->id)
                                ->where('peserta_pelatihan_wuib.ikut_pelatihan', 1)
                                ->where('peserta_pelatihan_wuib.is_validated', 1)
                                ->groupBy(
                                  'peserta_pelatihan_wuib.id',
                                  'peserta_pelatihan_wuib.nik',
                                  'peserta_pelatihan_wuib.kk',
                                  'peserta_pelatihan_wuib.nib',
                                  'peserta_pelatihan_wuib.nama',
                                  'peserta_pelatihan_wuib.ponsel',
                                  'peserta_pelatihan_wuib.nama_usaha',
                                  'peserta_pelatihan_wuib.jenis_usaha',
                                  'peserta_pelatihan_wuib.pelatihan_wuib_id',
                                  'peserta_pelatihan_wuib.is_validated',
                                  'peserta_pelatihan_wuib.is_kasatpel',
                                  'peserta_pelatihan_wuib.is_absen',
                                  'peserta_pelatihan_wuib.created_at',
                                  'peserta_pelatihan_wuib.updated_at',
                                  'peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id',
                                  'peserta_pelatihan_wuib.ikut_pelatihan',
                                  'pelatihan_wuib_absensis.total_hari',
                                  'peserta_pelatihan_wuib.nomor_bast'
                                  )
                                  // return getQueries($query);
                                  // die();
                                  ->get();
                                  $result = json_encode([
                                    'data' => $query
                                  ]);
                                  return $result;

                                }

                                public function storeAbsensiPeserta($slug_path, Request $request)
                                {
                                  $angkatan = PelatihanWuibAngkatan::findBySlug($slug_path);
                                  $data = [
                                    // peserta_id di nullkan karena ini input pertwmuan angkatan bukan absen!!!
                                    'peserta_pelatihan_wuib_id' => null,
                                    'pelatihan_wuib_id' => $angkatan->pelatihan_wuib_id,
                                    'pelatihan_wuib_angkatan_id' => $angkatan->id,
                                    'total_hari' => $request->total_hari,
                                  ];

                                  $store = PelatihanWuibAbsensi::create($data);

                                  // $peserta = PesertaPelatihanWuib::where('id', $peserta->id)->update(['has_bantuan' => 1]);
                                  // $updateBrg = barang::where('id', $barang->id)->update(['received_by' => $user->id]);

                                  return $this->redirectResponse($request, 'Pertemuan untuk absen peserta berhasil diinput !.', 'success');

                                  // dd($user_id);
                                }

                                public function downloadBast($slug_path)
                                {
                                  $user = auth()->user()->username;
                                  $skpdId = auth()->user()->profil->skpd->id;

                                  $peserta = PesertaPelatihanWuib::findBySlug($slug_path);
                                  $peserta->is_cetak_bast = $peserta->is_cetak_bast + 1;
                                  $peserta->update();

                                  $usrPeserta = User::where('username', $peserta->nik)->first();
                                  $pelatihan = PelatihanWUIB::where('id', $peserta->pelatihan_wuib_id)->first();
                                  $psrtaAngkatan = PesertaAntrianPelatihanWuib::where('pelatihan_wuib_id', $pelatihan->id)->where('peserta_pelatihan_wuib_id', $peserta->id)->first();
                                  $angkatan = PelatihanWuibAngkatan::where('id', $psrtaAngkatan->pelatihan_wuib_angkatan_id)->first();
                                  $barang = barang::where('pelatihan_wuib_id', $pelatihan->id)
                                  ->where('received_by', $usrPeserta->id)
                                  ->first();
                                  $namaBarang = explode(',',!empty($barang->nama_barang) ? $barang->nama_barang : '');
                                  $typeBarang = explode(',',!empty($barang->type_barang) ? $barang->type_barang : '');
                                  $jumlahBarang = !empty($barang) ? count($namaBarang) : 0;

                                  $dateAll = Carbon::now()->setTimezone('Asia/Jakarta');

                                  $year = $dateAll->format('Y');
                                  $kasatpel = ProfilKasatpel::select([
                                    'profil_kasatpel.nama',
                                    'profil_kasatpel.nrk',
                                    'profil_kasatpel.jabatan',
                                    'profil_kasatpel.pangkat',
                                    'profil_kasatpel.kode_skpd',
                                    'ref_skpd.nama as nama_skpd',
                                    'ref_skpd.akronim'
                                    ])
                                    ->join('ref_skpd', 'ref_skpd.kode', '=', 'profil_kasatpel.kode_skpd')
                                    ->where('ref_skpd.tahun_aktif', $year)
                                    ->where('nrk', $user)->first();

                                    $kasi = RefTtdWuib::where('skpd_id', $kasatpel->skpd->id)->first();

                                    $data = [
                                      'kasi' => $kasi,
                                      'kasatpel' => $kasatpel,
                                      'date_all' => $dateAll,
                                      'barang' => $barang,
                                      'nama_barang' => $namaBarang,
                                      'type_barang' => !empty($typeBarang) ? $typeBarang : '',
                                      'jumlah_barang' => $jumlahBarang,
                                      'peserta' => $peserta,
                                      'angkatan' => $angkatan,
                                      'pelatihan' => $pelatihan->nama_pelatihan,
                                    ];

                                    $pdf = Pdf::loadView('bast-pelatihan-wuib', ['data' => $data]);
                                    return $pdf->stream('BAST-'.$peserta->nama.'-'.Carbon::now()->format('Ymd').'.pdf');


                                  }

                                  public function show($slug_path)
                                  {
                                    return PelatihanWUIB::findBySlug($slug_path);
                                  }

                                  public function destroyPelatihan(Request $request)
                                  {
                                    $pelatihanWuib = PelatihanWUIB::findBySlug($request->wuib);
                                    $pelatihanWuib->active = 0;
                                    $pelatihanWuib->update();

                                    return $this->redirectResponse($request, 'Pengumuman telah dihapus!');
                                  }

                                  //absensi pelatihan wuib
                                  public function showPertemuan(Request $request, $slug_path){
                                    $peserta = PesertaPelatihanWuib::findBySlug($slug_path);
                                    $pertemuanHari = PelatihanWuibAbsensi::
                                    where('pelatihan_wuib_id', $peserta->pelatihan_wuib_id)
                                    ->where('pelatihan_wuib_angkatan_id', $peserta->pelatihan_wuib_angkatan_id)
                                    ->first();
                                    $totalHari = intVal($pertemuanHari->total_hari);


                                    $absen = PelatihanWuibAbsensiDetails::where('id_pelatihan_wuib', $peserta->pelatihan_wuib_id)
                                    ->where('id_pertemuan_wuib', $pertemuanHari->id)
                                    ->where('id_peserta_wuib', $peserta->id)
                                    ->get();

                                    if (!empty($absen)) {
                                      $pertemuan = count($absen) + 1;
                                    } else {
                                      $pertemuan = 1;
                                    }

                                    $data = [
                                      'angkatan_nama' => $pertemuanHari->angkatan->nama,
                                      'id_absensi' => $pertemuanHari->id,
                                      'peserta_pelatihan_wuib_id' => $pertemuanHari->peserta_pelatihan_wuib_id,
                                      'pelatihan_wuib_id' => $pertemuanHari->pelatihan_wuib_id,
                                      'pelatihan_wuib_angkatan_id' => $pertemuanHari->pelatihan_wuib_angkatan_id,
                                      'pertemuan' => $pertemuan,
                                      'total_pertemuan' => $totalHari
                                    ];

                                    return response()->json([
                                      'type' => 'success',
                                      'data' => $data
                                    ], 200);

                                  }


                                  public function storeAbsensiKehadiran(Request $request, $slug_path){

                                    // AMBIL ID PELATIHAN WUIB
                                    $pelatihanAngkatan = PelatihanWuibAngkatan::findBySlug($slug_path);

                                    // CEK PERTEMUAN WUIB ABSENSI (PERTEMUAN)
                                    $pelatihanWuibAbsensi = PelatihanWuibAbsensi::where('pelatihan_wuib_id', $pelatihanAngkatan->pelatihan_wuib_id)
                                    ->where('pelatihan_wuib_angkatan_id', $pelatihanAngkatan->id)->first();
                                    if(!$pelatihanWuibAbsensi){
                                      return response()->json([
                                        'type' => 'error',
                                        'pesanError' => 'Silahkan input jumlah pertemuan terlebih dahulu',
                                      ]);
                                    }else{
                                      $absen = new PelatihanWuibAbsensiDetails;
                                      $absen->id_pelatihan_wuib = $pelatihanAngkatan->pelatihan_wuib_id;
                                      $absen->id_peserta_wuib = $request->peserta_wuib_id;
                                      $absen->id_pertemuan_wuib = $request->pertemuan_id;
                                      $absen->tanggal_absensi = Carbon::now();
                                      $absen->pertemuan = string($request->pertemuan);
                                      $absen->status = $request->status_absen;
                                      $absen->save();

                                      //jika pertemuan nya pertemuan terkahir update ke peseta wuib
                                      $pertemuanHari = PelatihanWuibAbsensi::where('pelatihan_wuib_id', $request->pelatihan_wuib_id)->first();
                                      $totalHari = intVal($pertemuanHari->total_hari);
                                      if (intVal($request->pertemuan) >= $totalHari) {
                                        $pesertaWuib = PesertaPelatihanWuib::where('id', $request->peserta_wuib_id)->first();
                                        $pesertaWuib->is_absen = 9;
                                        $pesertaWuib->save();
                                      }

                                      return response()->json([
                                        'type' => 'success',
                                        'message' => 'absen pada pertemuan'.$request->pertemuan.' berhasil di input',
                                      ], 201);
                                    }
                                  }

                                  // validasi oleh kasatpel
                                  public function kasatpelValidasiPeserta($slug_path, Request $request){

                                    $angkatan = PelatihanWuibAngkatan::findBySlug($slug_path);
                                    $pelatihan = PelatihanWUIB::where('id', $angkatan->pelatihan_wuib_id)->first();

                                    $peserta_id = $request->peserta_id;
                                    $countPeserta = count($peserta_id);
                                    $kuota = $angkatan ? $angkatan->kuota - $countPeserta : 0;
                                    if ($kuota <= 0)  return response()->json(['status' => 400, 'message' => 'Validasi gagal Diproses! Quota yang dimasukan lebih atau sudah penuh.'], 400);

                                    $result = [];
                                    foreach ($peserta_id as $key => $value) {

                                      $pesertaWuib = PesertaPelatihanWuib::where('id', $value)->first();


                                      // update peserta is kasatpel
                                      $pesertaWuib->update([
                                        'is_kasatpel' => 1,
                                        'has_bantuan' => 1,
                                      ]);

                                      $peserta = PesertaPelatihanWuib::where('id', $value)->first();

                                      $user = User::where('username', $peserta->nik)->first();
                                      $antrian = PesertaAntrianPelatihanWuib::where('peserta_pelatihan_wuib_id', $peserta->id)
                                      ->where('pelatihan_wuib_id', $angkatan->pelatihan_wuib_id)
                                      ->first();
                                      $user_id = strVal($user->id);

                                      $barang = barang::where('pelatihan_wuib_id', $pelatihan->id)->whereNull('received_by')->first();
                                      if (!empty($barang)) {
                                        $bantuanUsaha = bantuanUsaha::where('id', $barang->bantuan_usaha_id)->first();
                                        $updateBrg = barang::where('id', $barang->id)->update([
                                          'received_by' => $user_id,
                                          'type_barang' => $bantuanUsaha->type_barang,
                                          'kondisi_barang' => $bantuanUsaha->kondisi_barang,
                                        ]);
                                      }
                                      $message = "Hai, {$peserta->nama}<br><br>Selamat anda telah didaftarkan kurasi oleh pendamping Anda. Untuk persetujuan keikutsertaan kegiatan kurasi, silahkan melakukan persetujuan pada akun Jakpreneur Anda <br><br><br>Cek sekarang di https://jakpreneur.jakarta.go.id<br><br>.";
                                      $whatsAppService = new WhatsappApi();
                                      $post = [
                                        'phone'   => phone_format($peserta->ponsel),
                                        // 'phone'   => 6289512502018,
                                        'message' => $message,
                                        'spintax' => true
                                      ];
                                      $whatsAppService->sendMessage($post);
                                    }

                                    return $this->redirectResponse($request, 'Validasi peserta berhasil !.', 'success');

                                  }


                                  public function cekAbsenExist(Request $request, $slug_path){

                                    $peserta = PesertaPelatihanWuib::findBySlug($slug_path);
                                    $data = PelatihanWuibAbsensiDetails::with('pertemuan')
                                    ->where('id_peserta_wuib', $peserta->id)
                                    ->where('id_pelatihan_wuib', $peserta->pelatihan_wuib_id)
                                    ->whereBetween('tanggal_absensi', [
                                      Carbon::now()->format('Y-m-d 00.00.59'),
                                      Carbon::now()->format('Y-m-d 23.59.59')
                                      ])
                                      ->orderBy('updated_at', 'desc')
                                      ->get();

                                      return response()->json([
                                        'data' => $data,
                                        'type' => 'success'
                                      ], 200);

                                    }

                                    public function cekPertemuanExist($slug_path, Request $request){
                                      $angkatan = PelatihanWuibAngkatan::findBySlug($slug_path);
                                      $pertemuan = PelatihanWuibAbsensi::where('pelatihan_wuib_id', $angkatan->pelatihan_wuib_id)
                                      ->where('pelatihan_wuib_angkatan_id', $angkatan->id)
                                      ->first();

                                      return response()->json([
                                        'angkatan_nama' => $angkatan->nama,
                                        'data' => $pertemuan,
                                        'type' => 'success'
                                      ], 200);
                                    }
public function storeNomorBast($slug_path, Request $request){
  $nomor_bast = PesertaPelatihanWuib::where('id', $slug_path)->first();
  $nomor_bast->nomor_bast = $request->nomor_bast;
  $nomor_bast->update();

  $hasil = [
    'status' => 'success',
    'message' => 'Berhasil Membuat Nomor BAST'
  ];
  return $hasil;

}

                                  }


