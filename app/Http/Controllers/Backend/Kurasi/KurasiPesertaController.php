<?php

namespace App\Http\Controllers\Backend\Kurasi;

use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\HistoryKurasiAllResource;
use App\Http\Resources\HistoryKurasiResource;
use App\Http\Resources\KurasiAkanResource;
use App\Http\Resources\PelaporanKeuanganResource;
use App\Http\Resources\PesertaEventSudahResource;
use App\Http\Resources\PesertaKurasiResource;
use App\Http\Resources\PesertaProdukKurasiResource;
use App\Http\Resources\ProdukUsahaResource;
use App\Http\Resources\PesertaKasatpelResource;
use App\Http\Resources\VerifikasiKeikutsertaanResource;
use App\Models\Events;
use App\Models\KriteriaKurasiDetail;
use App\Models\Kurasi;
use App\Models\PendampinganRequest;
use App\Models\PenilaianKurasi;
use App\Models\PesertaEvent;
use App\Models\PesertaKurasi;
use App\Models\PesertaKurasiDetail;
use App\Models\PesertaLaporanKeuangan;
use App\Models\PesertaPemodalan;
use App\Models\PesertaPerizinan;
use App\Models\ProdukUsaha;
use App\Models\ProfilPeserta;
use App\Models\User;
use App\Repositories\Contracts\KurasiPesertaRepository;
use App\Repositories\DashboardKurasiRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use TCPDF;
use App\Services\WhatsappApi;
// use DB;

class KurasiPesertaController extends BackendController
{
  /**
   * @var KurasiPesertaRepository
   */
  protected $repo, $dashboard;

  /**
   * Create a new controller instance.
   *
   * @param KurasiPesertaRepository $repo
   */
  public function __construct(KurasiPesertaRepository $repo, DashboardKurasiRepository $dashboard)
  {
    $this->repo = $repo;
    $this->dashboard = $dashboard;
  }

  public function searchPesertaKurasi($slug, Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      if($skpd->kode_baru == null || $skpd->kode_baru == ' ' || $skpd == ''){
        $kode_skpd = $skpd->kode;
      }else{
        $kode_skpd = $skpd->kode_baru;        
      }
    }
    $id_user = auth()->user()->profil->id;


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
      'produk_usaha.nama_produk'
    ])
    ->where('kurasi_id', $kurasi->id)
    //->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id')
    // ->when(auth()->user()->is_kurator, function($q){
      //   $q->whereHas('detail', function ($q) {
    //     $q->whereIn('status_kurasi', [3,5]);
    //   });
    // })
    ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id');
    
    $query = $query->leftjoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
    $query = $query->leftjoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');
    $query = $query->leftjoin('ref_skpd', 'profil_pendamping.skpd_id', '=', 'ref_skpd.id');

    if($request->has('sudah') && $request->sudah){
      $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
      $query = $query->where('peserta_kurasi_detail.status_kurasi', 5);
    }else if($request->has('pendamping') && $request->pendamping){
      $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
      $query = $query->where('peserta_kurasi_detail.is_pendamping', 1);
    }else if($request->has('kecamatan') && $request->kecamatan){
      $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
      $query = $query->where('peserta_kurasi_detail.is_kecamatan', 1);
    }else if($request->has('sudin') && $request->sudin){
      $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
      $query = $query->where('peserta_kurasi_detail.is_kasudin', 1);
    }else if($request->has('dinas') && $request->dinas){
      $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
      $query = $query->where('peserta_kurasi_detail.is_dinas', 1);
    }else {
      $query = $query->where('peserta_kurasi.status', 1);
      if(auth()->user()->is_pendamping){
        //PENDAMPING
        $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
        $query = $query->where('peserta_kurasi_detail.is_pendamping', 0)
        ->where('peserta_kelompok_sasaran.pendamping_id', $id_user);
      }else if(auth()->user()->is_kasatpel && auth()->user()->profil->is_tugas == 0){
        //KASATPEL KECAMATAN
        $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
        $query = $query->where('peserta_kurasi_detail.is_kecamatan', 0)
        ->where('peserta_kurasi_detail.is_pendamping', 1);
      }else if(auth()->user()->is_admin_skpd && auth()->user()->roles[0]['name'] =='kepala' ){
        //KEPALA SUKU DINAS
        $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
        $query = $query->where('peserta_kurasi_detail.is_kasudin', 0)
        ->where('peserta_kurasi_detail.is_kecamatan', 1)
        ->where('peserta_kurasi_detail.is_pendamping', 1)
        ->where('ref_skpd.kode', $kode_skpd);
      }else if(auth()->user()->is_kasatpel && auth()->user()->profil->is_tugas == 1){
        //KASATPEL DINAS
        $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
        $query = $query->where('peserta_kurasi_detail.is_dinas', 0)
        ->where('peserta_kurasi_detail.is_kasudin', 1)
        ->where('peserta_kurasi_detail.is_kecamatan', 1)
        ->where('peserta_kurasi_detail.is_pendamping', 1);
      }else if(auth()->user()->is_kurator){
        //KURATOR
        $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
        $query = $query->where('peserta_kurasi_detail.is_dinas', 1)
        ->where('peserta_kurasi_detail.is_kasudin', 1)
        ->where('peserta_kurasi_detail.is_kecamatan', 1)
        ->where('peserta_kurasi_detail.is_pendamping', 1)
        ->where('peserta_kurasi_detail.status_kurasi', '!=',5);
      }else{
        $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
      }
    }

    $query = $query->join('produk_usaha', 'peserta_kurasi_detail.produk_id','=','produk_usaha.id');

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
        'profil_peserta.jenis_kelamin',
        DB::raw("(SELECT
        LISTAGG ( a.media_pemasaran, ' , ' ) within GROUP ( ORDER BY b.id ) 
        FROM ALAMAT_USAHA_ONLINE a
        JOIN PRODUK_USAHA b ON a.PROFIL_USAHA_ID = b.PROFIL_USAHA_ID 
        WHERE b.id = PESERTA_KURASI_DETAIL.produk_id) AS pemasaran_online"),
        DB::raw("(select LISTAGG (a.url,' , ') within group (order by b.id) 
        from ALAMAT_USAHA_ONLINE a 
        join PRODUK_USAHA b on a.PROFIL_USAHA_ID = b.PROFIL_USAHA_ID 
        where b.id = PESERTA_KURASI_DETAIL.produk_id) AS url_pemasaran_online"),
        'produk_usaha.nama_produk as nama_brand',
        'users_profil_usaha.nama_lengkap_perusahaan as nama_owner',
        'peserta_kurasi_detail.kriteria_id'
        ])
        ->where('kurasi_id', $kurasi->id)

        ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id');
        if($request->has('sudah') && $request->sudah){
          $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
          $query = $query->where('peserta_kurasi_detail.status_kurasi', 5);
        }else if($request->has('pendamping') && $request->pendamping){
          $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
          $query = $query->where('peserta_kurasi_detail.is_pendamping', 1);
        }else if($request->has('kecamatan') && $request->kecamatan){
          $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
          $query = $query->where('peserta_kurasi_detail.is_kecamatan', 1);
        }else if($request->has('sudin') && $request->sudin){
          $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
          $query = $query->where('peserta_kurasi_detail.is_kasudin', 1);
        }else if($request->has('dinas') && $request->dinas){
          $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
          $query = $query->where('peserta_kurasi_detail.is_dinas', 1);
        }else {
          $query = $query->where('peserta_kurasi.status', 1);
          if(auth()->user()->is_pendamping){
            //PENDAMPING
            $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
            $query = $query->where('peserta_kurasi_detail.is_pendamping', 0);
          }else if(auth()->user()->is_kasatpel && auth()->user()->profil->is_tugas == 0){
            //KASATPEL KECAMATAN
            $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
            $query = $query->where('peserta_kurasi_detail.is_kecamatan', 0)
            ->where('peserta_kurasi_detail.is_pendamping', 1);
          }else if(auth()->user()->is_admin_skpd && auth()->user()->roles[0]['name'] =='kepala' ){
            //KEPALA SUKU DINAS
            $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
            $query = $query->where('peserta_kurasi_detail.is_kasudin', 0)
            ->where('peserta_kurasi_detail.is_kecamatan', 1)
            ->where('peserta_kurasi_detail.is_pendamping', 1);
          }else if(auth()->user()->is_kasatpel && auth()->user()->profil->is_tugas == 1){
            //KASATPEL DINAS
            $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
            $query = $query->where('peserta_kurasi_detail.is_dinas', 0)
            ->where('peserta_kurasi_detail.is_kasudin', 1)
            ->where('peserta_kurasi_detail.is_kecamatan', 1)
            ->where('peserta_kurasi_detail.is_pendamping', 1);
          }else if(auth()->user()->is_kurator){
            //KURATOR
            $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
            $query = $query->where('peserta_kurasi_detail.is_dinas', 1)
            ->where('peserta_kurasi_detail.is_kasudin', 1)
            ->where('peserta_kurasi_detail.is_kecamatan', 1)
            ->where('peserta_kurasi_detail.is_pendamping', 1)
            ->where('peserta_kurasi_detail.status_kurasi', '!=',5);
          }else{
            $query = $query->join('peserta_kurasi_detail', 'peserta_kurasi_detail.peserta_kurasi_id', '=', 'peserta_kurasi.id');
          }
        }
        $query = $query->join('produk_usaha', 'peserta_kurasi_detail.produk_id','=','produk_usaha.id');
        $query = $query->join('users_profil_usaha', 'produk_usaha.profil_usaha_id','=','users_profil_usaha.id');
        
       
        $mapping = $query->get()->map(function ($row) {
          $kriteria = explode(',', $row->kriteria_id);
          $find = KriteriaKurasiDetail::select([
            DB::raw("(select nama from ref_kriteria_kurasi where id = ref_kriteria_kurasi_detail.kriteria_id) as nama_kriteria"),
          ])->whereIn('id', $kriteria)
          ->first();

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
            'media_pemasaran_online' => $row->pemasaran_online,
            'url_pemasaran_onlie' => $row->url_pemasaran_online,
            'nama_brand' => $row->nama_brand,
            'nama_owner' => $row->nama_owner,
            'kategori' => $find['nama_kriteria']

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


  public function exportDaftarPesertaKurasi($slug, Request $request)
  {

    $kurasi = Kurasi::findBySlug($slug);
    return $kurasi;
    // return 'assaa';


  }

  public function getProdukPeserta($peserta, Request $request)
  {

    $find = User::findBySlug($peserta);
    $upu = optional(optional($find)->UserprofilUsaha)->pluck('id');
    $cekProfilUsaha = PesertaKurasi::where('peserta_id', $find->profil_id)->where('kurasi_id', $request->kurasi)->first();
    if($cekProfilUsaha){
      $cekProdukUsaha = PesertaKurasiDetail::where('peserta_kurasi_id', $cekProfilUsaha->id)->where('status_kurasi', '!=',5)->first();
      $getProfilUsaha = ProdukUsaha::select(['profil_usaha_id'])->where('id', $cekProdukUsaha->produk_id)->first();

      if(!empty($getProfilUsaha->profil_usaha_id)){
        $profilUsahaId = $getProfilUsaha->profil_usaha_id;
        $where = 'where';
      }else{
        $profilUsahaId = $upu;
        $where = 'whereIn';
      }
    }else{
      $profilUsahaId = $upu;
      $where = 'whereIn';
    }

    $pu = ProdukUsaha::select([
      'produk_usaha.id',
      'profil_usaha_id',
      'nama_produk',
      'harga_asli',
      'harga_diskon',
      'diskon_persen',
      'diskon_is_manual',
      'deskripsi',
      'status',
      'created_at',
      'updated_at',
      DB::raw("{$request->kurasi} as kurasi_id")
    ])
    ->$where('profil_usaha_id', $profilUsahaId)
    ->whereHas('foto', function ($q) {
      $q->where('verifikasi', 1);
    })
    // ->leftJoin('peserta_kurasi_detail', 'peserta_kurasi_detail.produk_id', '=', 'produk_usaha.id')
    // ->leftJoin('peserta_kurasi', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')
    ->get();

    return ProdukUsahaResource::collection($pu);
  }

  public function getProdukPesertaKurasi($peserta, $kurasi, $detailId, Request $request)
  {
    $find = Kurasi::findBySlug($kurasi);
    $peserta = ProfilPeserta::findBySlug($peserta);

    $pu = PesertaKurasi::where('peserta_id', $peserta->id)
    ->where('kurasi_id', $find->id)
    ->when(auth()->user()->is_kasatpel && auth()->user()->profil->is_tugas == 0, function($q){
      $q->with(['detail' => function($w){
        $w->where('is_pendamping', 1)->where('is_kecamatan', 0)->where('is_kasudin', 0)->where('is_dinas', 0);
      }]);
    })
    ->when(auth()->user()->is_admin_skpd && auth()->user()->roles[0]['name'] =='kepala', function($q){
      $q->with(['detail' => function($w){
        $w->where('is_pendamping',1)->where('is_kecamatan', 1)->where('is_kasudin', 0)->where('is_dinas', 0);
      }]);
    })
    ->when(auth()->user()->is_kasatpel && auth()->user()->profil->is_tugas == 1, function($q){
      $q->with(['detail' => function($w){
        $w->where('is_pendamping',1)->where('is_kecamatan', 1)->where('is_kasudin', 1)->where('is_dinas', 0);
      }]);
    })
    ->when(auth()->user()->is_kurator, function($q){
      $q->with(['detail' => function($w){
        $w->where('is_pendamping',1)->where('is_kecamatan', 1)->where('is_kasudin', 1)->where('is_dinas', 1)->where('status_kurasi', '!=', '5');
      }]);
    })
    ->first();

    // $pu = PesertaKurasiDetail::with('pesertaKurasi')
    // // ->where('peserta_id', $peserta->id)
    // // ->where('kurasi_id', $find->id)
    // ->where('id', $detailId)
    // ->first();
    // $a = collect($pu->detail)->where('id',$detailId);
    // $restu = [
    //   'data' => $pu,
    //   'detail_kurasi' => $a
    // ];
    // $restu = [
    //   'id' =>	$pu['pesertaKurasi']['id'],
    //   'peserta'	=> $pu['pesertaKurasi'],
    //   'kurasi_id'	=> $pu['pesertaKurasi']['kurasi_id'],
    //   'status'	=> $pu['pesertaKurasi']['status'],
    //   'slug_path'	=> $pu['pesertaKurasi']['slug_path'],
    //   'detail' => $pu,
    // ];

    // $restu = response()->json([
    //   'detail' => $pu,
    //   'peserta' => $pu['pesertaKurasi']
    // ]);
    return new PesertaProdukKurasiResource($pu);
  }

  public function getKasatpelPesertaKurasi($peserta,  Request $request)
  {
    $peserta = ProfilPeserta::findBySlug($peserta);

    $kasatpel = ProfilPeserta::select([
      'profil_kasatpel.nama'
     ,'ref_kecamatan.nama as nama_kecamatan'
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'profil_kasatpel.kecamatan_id')
    ->where('profil_peserta.id', $peserta->id)
   // dd(getQueries($kasatpel));
    ->first();

    return new PesertaKasatpelResource($kasatpel);
  }

  public function store(Request $request)
  {
    //  $this->authorize('Manage Kurasi SKPD');
    if (isset($request->x_user_id)) {
      $id = $request->x_user_id;
      $isPeserta = true;
    } else {
      $id = optional(auth()->user()->profil)->id;
      $isPeserta = !auth()->user()->is_peserta;
    }

    $request->merge([
      'created_by' => $isPeserta ? $id : null,
      'status' => $request->has('ref') && $request->ref == 'peserta' ? '1' : 0
    ]);
    $request->merge(['kriteria' => $request->has('kriteria') ? implode(",", $request->kriteria) : null]);
    $record = new PesertaKurasi();

    $result = $this->repo->save($record, $request->input(), $request->file('image_banner'));
    // $pesertaKurasi = PesertaKurasi::where('id', $request->kurasi_id)->first();
    $peserta = ProfilPeserta::where('id', $request->peserta_id)->first();
    // send message
    $message = "Hai, {$peserta->nama}<br><br>Selamat anda telah di daftarakan kurasi oleh pendamping";
    $whatsAppService = new WhatsappApi();
    $post = [
      'phone'   => phone_format($peserta->ponsel),
      // 'phone'   => 6289512502018,
      'message' => $message,
      'spintax' => true
    ];
    $whatsAppService->sendMessage($post);
    return $this->redirectResponse($request, 'Kurasi berhasil diinput.', 'success', $result);
  }

  public function update($id, Request $request)
  {
    $pesertaKurasi = PesertaKurasiDetail::findBySlug($id);
    $request->merge(['kriteria_id' => $request->has('kriteria') ? implode(",", $request->kriteria) : null]);
    // dd($request);

    $pesertaKurasi->fill(
      $request->only(
        'kriteria_id'
      )
    );

    $result = $this->repo->updateDetail($pesertaKurasi, $request->input());

    return $this->redirectResponse($request, 'Kurasi berhasil update.', 'success', $result);
  }

  /**
   * validasiProdukKurasi function
   *
   * @param Request $request
   * @return void
   */

  public function validasiPendampingProdukKurasi(Request $request)
  {

    $produk = PesertaKurasiDetail::findBySlug($request->produk);
    $id = optional(auth()->user()->profil)->id;

    // Update sejenis
    $detailKurasi = explode(",", $request->detailPesertaKurasi);
    foreach($detailKurasi as $row){
      $updateSejenis = PesertaKurasiDetail::where('id', $row)->first();
      $updateSejenis->is_pendamping = $request->status;
      $updateSejenis->update();
    }

    $request->merge([
      'is_pendamping' => $request->status,
      'nama_produk' => $produk->produk ? $produk->produk->nama_produk : null,
    ]);

    $produk->fill(
      $request->only(
        'is_pendamping'
      )
    );

    $result = $this->repo->validasi($produk, $request->input(), 'validasi');

    return $this->redirectResponse($request, 'Produk Kurasi berhasil divalidasi.', 'success', $result);
  }

  public function validasiProdukKurasi(Request $request)
  {
    $this->authorize('Validasi Peserta Kurasi');
    $produk = PesertaKurasiDetail::findBySlug($request->produk);
    $id = optional(auth()->user()->profil)->id;
  
    // Update sejenis
    $detailKurasi = explode(",", $request->detailPesertaKurasi);
    foreach($detailKurasi as $row){
      $updateSejenis = PesertaKurasiDetail::where('id', $row)->first();
      $updateSejenis->is_kecamatan = $request->status;
      $updateSejenis->catatan_validasi = $request->catatan;
      $updateSejenis->tgl_validasi = now();
      $updateSejenis->validated_by = $id;
      $updateSejenis->update();
    }

    $request->merge([
      'is_kecamatan' => $request->status,
      'catatan_validasi' => $request->catatan,
      'validated_by' => $id,
      'nama_produk' => $produk->produk ? $produk->produk->nama_produk : null,
      'tgl_validasi' => now()
    ]);

    $produk->fill(
      $request->only(
        'is_kecamatan',
        'tgl_validasi',
        'validated_by',
        'catatan_validasi'
      )
    );

    $result = $this->repo->validasi($produk, $request->input(), 'validasi');

    return $this->redirectResponse($request, 'Produk Kurasi berhasil divalidasi.', 'success', $result);
  }

  public function validasiSudinProdukKurasi($produk, Request $request)
  {
    $produk = PesertaKurasiDetail::findBySlug($produk);
    $id = optional(auth()->user()->profil)->id;

    $detailKurasi = explode(",", $request->detailPesertaKurasi);
    foreach($detailKurasi as $row){
      $updateSejenis = PesertaKurasiDetail::where('id', $row)->first();
      $updateSejenis->is_kasudin = $request->status;
      $updateSejenis->catatan_validasi_sudin = $request->catatan;
      $updateSejenis->tgl_validasi_sudin = now();
      $updateSejenis->validated_by_sudin = $id;
      $updateSejenis->update();
    }

    $request->merge([
      'is_kasudin' => $request->status,
      'catatan_validasi_sudin' => $request->catatan,
      'validated_by_sudin' => $id,
      'nama_produk' => $produk->produk ? $produk->produk->nama_produk : null,
      'tgl_validasi_sudin' => now()
    ]);

    $produk->fill(
      $request->only(
        'is_kasudin',
        'tgl_validasi_sudin',
        'validated_by_sudin',
        'catatan_validasi_sudin'
      )
    );

    $result = $this->repo->validasi($produk, $request->input(), 'validasi');

    return $this->redirectResponse($request, 'Produk Kurasi berhasil divalidasi.', 'success', $result);
  }

  /**
   * teruskanPesertaKurasi function
   *
   * @param Request $request
   * @return void
   */
  public function teruskanPesertaKurasi(Request $request)
  {
    $peserta = PesertaKurasi::findBySlug($request->peserta);
    $profil_peserta = ProfilPeserta::select([
      'ponsel',
      'nama',
    ])->where('id', $peserta->peserta_id)->first();

    $this->authorize('Teruskan Peserta Kurasi');
    $produkPeserta = PesertaKurasiDetail::findBySlug($request->produk);
    $id = optional(auth()->user()->profil)->id;
    
    $detailKurasi = explode(",", $request->detailPesertaKurasi);
    foreach($detailKurasi as $row){
      $updateSejenis = PesertaKurasiDetail::where('id', $row)->first();
      $updateSejenis->is_dinas = $request->status;
      $updateSejenis->catatan_diteruskan = $request->catatan;
      $updateSejenis->tgl_diteruskan = now();
      $updateSejenis->diteruskan_oleh = $id;
      $updateSejenis->tgl_pelaksanaan_kurasi = $request->tanggal_kurasi;
      $updateSejenis->update();
    }

    $request->merge([
      'is_dinas' => $request->status,
      'catatan_diteruskan' => $request->catatan,
      'diteruskan_oleh' => $id,
      'tgl_diteruskan' => now(),
      'tgl_pelaksanaan_kurasi' => $request->tanggal_kurasi,
    ]);

    $produkPeserta->fill(
      $request->only(
        'is_dinas',
        'tgl_diteruskan',
        'catatan_diteruskan',
        'diteruskan_oleh',
        'tgl_pelaksanaan_kurasi'
      )
    );

    $result = $this->repo->validasi($produkPeserta, $request->input(), 'teruskan');

    $message = "Hai, {$profil_peserta->nama}<br><br>Selamat anda telah di teruskan kurasi oleh kasatpel dengan jadwal {$request->tanggal_kurasi} TERIMA KASIH. Harap hubungi pendamping untuk informasi lebih lanjut";

    $whatsAppService = new WhatsappApi();
    $post = [
      'phone'   => phone_format($profil_peserta->ponsel),
      // 'phone'   => 6289512502018,
      'message' => $message,
      'spintax' => true
    ];
    $whatsAppService->sendMessage($post);

    return $this->redirectResponse($request, 'Peserta Kurasi berhasil diteruskan ke kurator.', 'success', $result);
  }

  /**
   * prosesPesertaKurasi function
   *
   * @param Request $request
   * @return void
   */

   public function prosesPesertaKurasi(Request $request)
  {

    $this->authorize('Kurasi Peserta');
    $produkPeserta = PesertaKurasiDetail::findBySlug($request->produk);
    $id = optional(auth()->user()->profil)->id;
    $file = $request->file('foto_produk');

    $wawancara = $request->nilai_wawancara ? $request->nilai_wawancara * 0.65 : 0; //65%
    $findCountable = PenilaianKurasi::where('countable', 1)
    ->when(!$request->is_food, function ($when) {
      $when->whereNull('kategori');
    })->pluck('field');

    $average = $findCountable->map(function($item) use ($request){
      return $request[$item];
    })->avg();

    $non_wawancara = $average * 0.35; //35%
    $nilai_keseluruhan = $wawancara + $non_wawancara;
    $nilai_akhir = $this->getGrade($nilai_keseluruhan);

    //UPDATE SEJENIS//

    $detailKurasi = explode(",", $request->detailPesertaKurasi);
    foreach($detailKurasi as $row){

      $updateSejenis = PesertaKurasiDetail::where('id', $row)->first();
      $updateSejenis->legalitas_usaha = implode(';', $request->legalitas_usaha);
      $updateSejenis->branding_storage_pemasaran = implode(';', $request->branding_storage_pemasaran);
      $updateSejenis->kelengkapan_promosi = implode(';', $request->kelengkapan_promosi);
      $updateSejenis->status_kurasi = 5;
      $updateSejenis->tgl_kurasi = Carbon::now();
      $updateSejenis->updated_at = Carbon::now();
      $updateSejenis->dikurasi_oleh = $id;
      $updateSejenis->ikut_event = $request->has('ikut_event') ? $request->ikut_event : null;
      $updateSejenis->nilai_keseluruhan = $nilai_keseluruhan;
      $updateSejenis->nilai_akhir = $nilai_akhir;
      $updateSejenis->nilai_wawancara = $request->nilai_wawancara;
      $updateSejenis->kualitas_produk = $request->kualitas_produk;

      $updateSejenis->catatan_kualitas_produk = $request->catatan_kualitas_produk;
      $updateSejenis->rasa_produk = $request->rasa_produk;
      $updateSejenis->catatan_rasa_produk = $request->catatan_rasa_produk;
      $updateSejenis->kepemilikan_dapur = $request->kepemilikan_dapur;
      $updateSejenis->penampilan_produk = $request->penampilan_produk;
      $updateSejenis->catatan_penampilan_produk = $request->catatan_penampilan_produk;
      $updateSejenis->packaging = $request->packaging;
      $updateSejenis->catatan_packaging = $request->catatan_packaging;
      $updateSejenis->bahan_baku = $request->bahan_baku;
      $updateSejenis->ramah_lingkungan = $request->ramah_lingkungan;
      $updateSejenis->konsep_produk = $request->konsep_produk;
      $updateSejenis->kontinuitas_produksi = $request->kontinuitas_produksi;
      $updateSejenis->memiliki_qris = $request->memiliki_qris;

      $updateSejenis->aktivitas_medsos = $request->aktivitas_medsos;
      $updateSejenis->pernah_jumat_beli_lokal = $request->pernah_jumat_beli_lokal;
      $updateSejenis->catatan_khusus = $request->catatan_khusus;
      $updateSejenis->skala_usaha = $request->skala_usaha;
      $updateSejenis->food_grade_material = $request->food_grade_material;
      $updateSejenis->kemasan_plastik = $request->kemasan_plastik;
      $updateSejenis->jenis_product = $request->jenis_product;
      $updateSejenis->pameran_luar_negeri = $request->pameran_luar_negeri_2;
      $updateSejenis->manajemen_usaha = $request->manajemen_usaha;
      $updateSejenis->laporan_keuangan = $request->laporan_keuangan;

      $updateSejenis->sop = $request->sop;
      $updateSejenis->originalitas = $request->originalitas;
      $updateSejenis->kepemilikan_usaha = $request->kepemilikan_usaha;
      $updateSejenis->rekomendasi_pemasaran = $request->rekomendasi_pemasaran;

      $updateSejenis->pernah_pameran_luar_negeri = $request->pernah_pameran_luar_negeri;
      $updateSejenis->range_harga = $request->range_harga;
      $updateSejenis->harga_modal = $request->harga_modal;
      $updateSejenis->omset = $request->omset;
      $updateSejenis->nama_instagram = $request->nama_instagram;
      $updateSejenis->update();
    }

    $request->merge([
      'legalitas_usaha' => implode(';', $request->legalitas_usaha),
      'branding_storage_pemasaran' => implode(';', $request->branding_storage_pemasaran),
      'kelengkapan_promosi' => implode(';', $request->kelengkapan_promosi),
      'status_kurasi' => 5,
      'tgl_kurasi' => now(),
      'catatan_kurasi' => $request->catatan,
      'dikurasi_oleh' => $id,
      'nilai_keseluruhan' => $nilai_keseluruhan,
      'nilai_akhir' => $nilai_akhir,
      'ikut_event' => $request->has('ikut_event') ? $request->ikut_event : null,
    ]);

    $produkPeserta->fill(
      $request->only(
        'nilai_wawancara',
        'nilai_akhir',
        'nilai_keseluruhan',
        'kualitas_produk',
        'catatan_kualitas_produk',
        'rasa_produk',
        'catatan_rasa_produk',
        'kepemilikan_dapur',
        'penampilan_produk',
        'catatan_penampilan_produk',
        'packaging',
        'catatan_packaging_produk',
        'bahan_baku',
        'ramah_lingkungan',
        'konsep_produk',
        'kontinuitas_produksi',
        'memiliki_qris',
        'legalitas_usaha',
        'branding_storage_pemasaran',
        'aktivitas_medsos',
        'pernah_jumat_beli_lokal',
        'acara_tersebut',
        'catatan_khusus',
        'skala_usaha',
        'food_grade_material',
        'kemasan_plastik',
        'jenis_product',
        'pameran_luar_negeri_2',
        'manajemen_usaha',
        'laporan_keuangan',
        'sop',
        'originalitas',
        'status_kurasi',
        'tgl_kurasi',
        'catatan_kurasi',
        'dikurasi_oleh',
        'ikut_event',
        'kepemilikan_usaha',
        'rekomendasi_pemasaran',
        'pernah_pameran_luar_negeri',
        'range_harga',
        'harga_modal',
        'omset',
        'kelengkapan_promosi',
        'nama_instagram'
      )
    );

    $result = $this->repo->validasi($produkPeserta, $request->input(), 'kurasi', $file);

    return $this->redirectResponse($request, 'Peserta telah dikurasi.', 'success', $result);


  }

  public function gradePesertaKurasi(Request $request)
  {
    $this->authorize('Kurasi Peserta');
    $produkPeserta = PesertaKurasiDetail::findBySlug($request->produk);
    $peserta = $produkPeserta->pesertaKurasi->peserta;
    $id = optional(auth()->user()->profil)->id;
    $file = $request->file('foto_produk');

    $wawancara = $request->nilai_wawancara ? $request->nilai_wawancara * 0.65 : 0; //65%
    $findCountable = PenilaianKurasi::where('countable', 1)
    ->when(!$request->is_food, function ($when) {
      $when->whereNull('kategori');
    })->pluck('field');

    $average = $findCountable->map(function($item) use ($request){
      return $request[$item];
    })->avg();

    $non_wawancara = $average * 0.35; //35%
    $nilai_keseluruhan = $wawancara + $non_wawancara;
    $nilai_akhir = $this->getGrade($nilai_keseluruhan);

    return response()->json([
      'nilai' => $nilai_akhir,
      'nama_peserta' => $peserta['nama'],
      'nilai_nominal' => $nilai_keseluruhan
    ], 200);
  }

  public function getKurasiAkan(Request $request)
  {
    $search = $request->get('search');
    $date = \Carbon\Carbon::now();
    $year = $date->format('Y');
    $today = $date->format('Y-m-d');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_kurasi.jadwal_pendaftaran_mulai',
      'nama_kurasi' => 'ref_kurasi.nama_kurasi',
      'penyelenggara' => 'ref_kurasi.penyelenggara',
      'penanggung_jawab' => 'ref_kurasi.penanggung_jawab',
      'jadwal' => 'ref_kurasi.jadwal_pelaksanaan_mulai',
    ];

    // $skpd_id = optional(auth()->user()->profil)->skpd_id;
    // $skpd = Skpd::find($skpd_id);
    // $skpd_ids = $this->mappingSkpd($skpd->kode);
    // dd($skpd_ids);

    $orderColumn = empty($column[$request->get('column')]) ? 'ref_kurasi.jadwal_pendaftaran_mulai' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = Kurasi::select([
      'ref_kurasi.id',
      'ref_kurasi.nama_kurasi',
      'ref_kurasi.penyelenggara',
      'ref_kurasi.lokasi',
      'ref_kurasi.jadwal_pelaksanaan_mulai',
      'ref_kurasi.jadwal_pelaksanaan_selesai',
      'ref_kurasi.jadwal_pendaftaran_mulai',
      'ref_kurasi.jadwal_pendaftaran_selesai',
      'ref_kurasi.deskripsi',
      'ref_kurasi.penanggung_jawab',
      'ref_kurasi.phone_penanggung_jawab',
      'ref_kurasi.created_by',
      'ref_kurasi.updated_by',
      'ref_kurasi.kasatpel_id',
      'ref_kurasi.pendamping_id',
      'ref_kurasi.jenis_usaha_id',
      'ref_kurasi.active'
    ])
      // ->join('ref_skpd', function ($join) use ($year) {
      //   $join->on('ref_skpd.kode', '=', 'profil_admin.kode_skpd')
      //     ->where('ref_skpd.tahun_aktif', $year);
      // })
      ->where("ref_kurasi.active", true)
      ->where("ref_kurasi.jenis_kurasi", 2)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_kurasi.nama_kurasi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_kurasi.lokasi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_kurasi.penyelenggara) like '%" . strtoupper($search) . "%'");
            // ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    if (!$page) {
      $data = $out->get();
    }
    $data = $out->paginate($perpage);
    // return $data;

    return KurasiAkanResource::collection($data);
  }

  public function listVerifikasiKeikutsertaan(Request $request) {
    // $id = optional(auth()->user()->profil)->id;
    if (isset($request->x_user_id)) {
      $id = $request->x_user_id;
    } else {
      $id = optional(auth()->user()->profil)->id;
    }

    if ($request->has('column') && $request->column == 'created_at') {
      $request->merge(['column' => 'peserta_kurasi.created_at']);
    }

    $query = PesertaKurasi::select([
      'peserta_kurasi.id',
      'peserta_kurasi.peserta_id',
      'peserta_kurasi.kurasi_id',
      'peserta_kurasi.created_at as tgl_daftar',
      'peserta_kurasi.status',
      'ref_kurasi.nama_kurasi',
      'jadwal_pendaftaran_mulai',
      'jadwal_pendaftaran_selesai',
      'jadwal_pelaksanaan_mulai',
      'jadwal_pelaksanaan_selesai',
      'penanggung_jawab',
      'phone_penanggung_jawab',
    ])
    ->join('ref_kurasi', 'ref_kurasi.id', '=', 'peserta_kurasi.kurasi_id')
    ->where('peserta_kurasi.peserta_id', $id);

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'ref_kurasi.nama_kurasi',
      'penanggung_jawab',
    ]);

    $result = $requestSearchQuery->result();
    return VerifikasiKeikutsertaanResource::collection($result);
  }

  public function verifikasiKeikutsertaan($id, Request $request) {
    $verifikasi = PesertaKurasi::findBySlug($id);

    $result = $verifikasi->update([
      'status' => $request->action == 'accept' ? 1 : 2
    ]);

    $verifikasiPendamping = PesertaKurasiDetail::where('peserta_kurasi_id', $verifikasi->id)->first();
    $verifikasiPendamping->is_pendamping = 1;
    $verifikasiPendamping->update();

    $message = $result ? 'berhasil' : 'gagal';
    return $this->redirectResponse($request, "Verifikasi keikutsertaan {$message} disimpan", 'success', $result);
  }

  public function getGrade($nilai)
  {
    if($nilai > 90 && $nilai <= 100) {
      return 'A';
    } else if($nilai > 80 && $nilai <= 90) {
      return 'B';
    } else if($nilai > 70 && $nilai <= 80) {
      return 'C';
    } else {
      return 'D';
    }
  }

  public function exportDataKurasi($slug)
  {
    $kurasi = Kurasi::findBySlug($slug);
    $result = $this->dashboard->exportDataKurasi($kurasi->id);

    $name = Str::kebab($kurasi->nama_kurasi);
    return $this->exportExcel(
      $result,
      "kurasi-{$name}"
    );
  }

  public function historyKurasi($slug, Request $request) {

    // $produkPeserta = PesertaKurasiDetail::select($request->produk);

    $id = optional(auth()->user()->profil)->id;
    $dateNow = $request->is_tanggalmulaiusaha;

    // $tgl_lahir = \Carbon\Carbon::parse($request->tgl_lahir);
    // $age = $tgl_lahir->diffInYears(\Carbon\Carbon::now());



    if (isset($request->x_user_id)) {
      $is_peserta = true;
    } else {
      $is_peserta = auth()->user()->is_peserta;
    }

    $peserta = ProfilPeserta::findBySlug($slug);
    $query = PesertaKurasiDetail::select([
        'peserta_kurasi_detail.*',
        'peserta_kurasi.peserta_id',
        'peserta_kurasi.kurasi_id',
        'peserta_kurasi.created_at as tgl_daftar',
        \DB::raw('trunc((sysdate - profil_peserta.tgl_lahir) / 365.25) as umur'),
        'peserta_kurasi.status',
      ])
      ->join('peserta_kurasi', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id');


      // if(auth()->user()->is_tugas == 0){
      //   $query = $query->where('peserta_kurasi_detail.dikurasi_oleh', $id);
      // }

      if($is_peserta) {
        $query = $query->where('profil_peserta.id', $peserta->id);
      }

      if($request->is_kelamin) {
        $query = $query->where('profil_peserta.jenis_kelamin',  $request->is_kelamin);
      }

      if($request->is_kurator) {
        $query = $query->where('peserta_kurasi_detail.dikurasi_oleh', $request->is_kurator);
      }

      if($request->is_skala) {
        $query = $query->where('peserta_kurasi_detail.kepemilikan_Dapur', $request->is_skala);
      }

      if($request->is_pemilikdapur) {
        $query = $query->where('peserta_kurasi_detail.kepemilikan_Dapur', $request->is_pemilikdapur);
      }
      if($request->is_ramahlingkungan) {
        $query = $query->where('peserta_kurasi_detail.ramah_lingkungan', $request->is_ramahlingkungan);
      }

      if($request->is_wilayahbinaan) {
        $query = $query->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
        ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'profil_kasatpel.kecamatan_id')
        ->where('ref_kecamatan.nama', $request->is_wilayahbinaan);

      }

      if($request->is_kategori) {
        $query = $query->LeftJoin('users', 'users.username', '=', 'profil_peserta.nik')
        ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id')
        ->where('users_profil_usaha.jenis_usaha', $request->is_kategori);

      }

      if($request->is_usia) {
        $query = $query->whereRaw("trunc((sysdate - profil_peserta.tgl_lahir) / 365.25) =  $request->is_usia  ");
      }
      if($request->is_legalitasusaha) {
        $query = $query->where('peserta_kurasi_detail.legalitas_usaha', $request->is_legalitasusaha);
      }
      if($request->is_branding) {
        $query = $query->where('peserta_kurasi_detail.branding_storage_pemasaran', $request->is_branding);
      }
      if($request->is_rating) {
        $query = $query->where('peserta_kurasi_detail.nilai_akhir', $request->is_rating);
      }
      if($request->is_tanggalmulaiusaha) {
        $query = $query->LeftJoin('users', 'users.username', '=', 'profil_peserta.nik')
        ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id')
        ->whereDate("users_profil_usaha.mulai_beroperasi", "=", config('database.default') == 'mysql' ? $dateNow : \DB::raw("TO_DATE('" . $dateNow . "','yyyy-mm-dd')"));
        // ->whereRaw("TO_CHAR((sysdate - users_profil_usaha.mulai_beroperasi)) =  $request->is_tanggalmulaiusaha  ");
      }

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'peserta_kurasi.id',
      'peserta_kurasi.peserta_id',
      'peserta_kurasi.created_at as tgl_daftar',
      'peserta_kurasi.status',
      'peserta_kurasi_detail.produk_id',
      'peserta_kurasi_detail.nilai_akhir',
      'ref_kurasi.nama_kurasi',
    ]);

    $result = $requestSearchQuery->result();

    return $is_peserta ? HistoryKurasiResource::collection($result) : HistoryKurasiAllResource::collection($result);

  }

  public function cetakSertifikat($slug) {
    $find = PesertaKurasiDetail::findBySlug($slug);
    $tgl = Carbon::parse($find->tgl_kurasi)->format('dm');
    $year = now()->format('Y');
    $nomor = "{$find->id}{$tgl}/JE/{$year}";
    $produk = $find->produk ? $find->produk->nama_produk : null;
    $profil_usaha = $produk ? $find->produk->profilUsaha->nama_komersil : null;
    $tgl_kurasi = Carbon::parse($find->tgl_kurasi)->format('d/m/Y');
    $hasil_akhir = $find->hasil_akhir;

    if($hasil_akhir == 'A'){
      $ket = $hasil_akhir . ' Sangat Baik';
    }else if($hasil_akhir == 'B'){
      $ket = $hasil_akhir . ' Baik';
    }else if($hasil_akhir == 'C'){
      $ket =  $hasil_akhir . ' Cukup Baik';
    }else{
      $ket =  $hasil_akhir . ' Kurang Baik';
    }

    $peserta = $find->pesertaKurasi->peserta;
    $nama_peserta = $peserta->nama;

    $pdf = new TCPDF('L');

    $background = base64_encode(file_get_contents(public_path('/assets/jakpreneur/bg-sertifikat.jpg')));
    $background = base64_decode($background);

    $logo = base64_encode(file_get_contents(public_path('/assets/pkt/logo-jakpreneur.png')));
    $logo = base64_decode($logo);
    $logoBox = base64_encode(file_get_contents(public_path('/assets/pkt/logo-jakpreneur.png')));
    $logoBox = base64_decode($logoBox);

    $pdf->SetTitle('Hasil');
    $pdf->SetPrintHeader(false);
    $pdf->SetPrintFooter(false);
    $pdf->AddPage();
    $pdf->SetTextColor(44, 45, 42);
    $pdf->SetLineStyle(array('width' => 0.4, 'color' => array(244, 106, 70)));
    $pdf->Rect(13, 13, 271, 184);
    $pdf->SetAutoPageBreak(false, 0);
    $pdf->Image('@' . $background, 0, 0, 300, 210 , '', '', '', false, 300, '', false, false, 0);
    $pdf->Image('@' . $logo, 80, 15, 40, '22', 'PNG', '', 'T', false, 300, 'C', false, false, 0, false, false, false);
    $pdf->Ln(25);
    $pdf->SetFont('freesans', 'B', 40);
    $pdf->Write(10, 'Hasil Kurasi Produk', '', 0, 'C', true, 0, false, false, 0);
    $pdf->SetFont('helvetica', '', 14);
    $pdf->Write(10, "Nomor : $nomor", '', 0, 'C', true, 0, false, false, 0);
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Write(10, 'Dengan ini menyatakan bahwa produk :', '', 0, 'C', true, 0, false, false, 0);

    $pdf->SetFont('helvetica', 'B', 28);
    $pdf->MultiCell(200, 15, $produk, 0, 'C', false, 1, 50, $pdf->getY(), true, 0, false, false, 21, 'T', false);

    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Write(0, "dari usaha {$profil_usaha} dengan pemilik {$nama_peserta}", '', 0, 'C', true, 0, false, false, 0);

    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Ln(8);
    $pdf->Write(0, 'Telah terkurasi oleh Dinas Perindustrian, Perdagangan, Koperasi, Usaha Kecil dan Menengah
dengan hasil kurasi produk :', '', 0, 'C', true, 0, false, false, 0);
    $pdf->SetFont('helvetica', 'B', 24);
    $pdf->Ln(6);
    $pdf->MultiCell(200, 5, $ket, 0, 'C', false, 1, 50, $pdf->getY(), true, 0, false, false, 21, 'T', false);
    $pdf->Ln(6);
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Write(0, "dikeluarkan berdasarkan indikator-indikator penilaian produk yang telah dikurasi
pada tanggal {$tgl_kurasi}", '', 0, 'C', true, 0, false, false, 0);
    $pdf->Ln(4);
    $style = array(
      'border' => 0,
      'vpadding' => 'auto',
      'hpadding' => 'auto',
      'fgcolor' => array(0, 0, 0),
      'bgcolor' => false, //array(255,255,255)
      'module_width' => 1, // width of a single module in points
      'module_height' => 1 // height of a single module in points
   );
    $pdf->write2DBarcode(\URL::to('/peserta-detail/kurasi/'.$find->slug_path), 'QRCODE,Q', 200, $pdf->getY(), 33, 33, $style, 'N');
    $pdf->Ln(14);

    $pdf->Output('sertifikat.pdf');
  }

  public function riwayatPendampinganPeserta($peserta_id, Request $request){

    $column = [
      'created_at' => 'pendampingan_requests.created_at',
      'id' => 'pendampingan_requests.id',
      'jenis' => 'pendampingan_jenis.nama',
      'status' => 'pendampingan_requests.status',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'pendampingan_requests.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');

    $query = PendampinganRequest::select([
      'pendampingan_requests.id',
      'pendampingan_requests.peserta_id',
      'pendampingan_requests.pendampingan_jenis_id',
      'pendampingan_requests.jenis_lainnya',
      'pendampingan_requests.deskripsi',
      'pendampingan_requests.status',
      'pendampingan_requests.created_at',
      'pendampingan_requests.updated_at',
      'pendampingan_jenis.nama as jenis_pengajuan'
    ])
      ->join('pendampingan_jenis', 'pendampingan_jenis.id', '=', 'pendampingan_requests.pendampingan_jenis_id')
      ->where('pendampingan_requests.peserta_id', $peserta_id)

     ->orderBy($orderColumn, $orderDirection)->get();
     return response()->json([
      'success' => true,
      'data'    => $query
    ]);

  }
  public function riwayatPerizinanPeserta($peserta_id){
    $out = PesertaPerizinan::with('jenisPerizinan')->select([
      'id',
      'peserta_id',
      'peserta_kelompok_sasaran_id',
      'jenis_perizinan_id',
      'nomor',
      \DB::raw("TO_CHAR(tanggal_sk, 'YYYY-MM-DD') as tanggal_sk"),
      'nama_usaha',
      'alamat_usaha',
      'jenis_usaha',
      'status', //menunggu: belum diverifikasi ke ptsp, terverifikasi, tidak valid
      'created_at',
      'updated_at',
      ])
      ->where("peserta_id", $peserta_id)->get();
      return response()->json([
        'success' => true,
        'data'    => $out
      ]);
  }
  public function riwayatPemasaranPeserta($peserta_id, Request $request){
    $peserta = ProfilPeserta::where('id', $peserta_id)->first();
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_events.created_at',
      'nama_event' => 'ref_events.nama_event',
      'nama_penyelenggara' => 'ref_events.nama_penyelenggara',
      'penanggung_jawab' => 'ref_events.penanggung_jawab',
      'jadwal' => 'ref_events.jadwal_pelaksanaan_mulai',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_events.jadwal_pelaksanaan_mulai' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaEvent::select([
      'peserta_events.id',
      'peserta_events.nik',
      'peserta_events.nama',
      'peserta_events.ponsel',
      'peserta_events.jenis_kelamin',
      'peserta_events.tempat_lahir',
      'peserta_events.tgl_lahir',
      'peserta_events.agama',
      'peserta_events.status_kawin',
      'peserta_events.status_keluarga',
      'peserta_events.pendidikan',
      'peserta_events.pekerjaan',
      'peserta_events.alamat',
      'peserta_events.alamat_usaha',
      'peserta_events.nama_usaha',
      'peserta_events.jenis_usaha',
      'peserta_events.skpd_pembina',
      'peserta_events.event_id',
      'peserta_events.terdaftar_pkt',
      'peserta_events.created_by',
      'peserta_events.stakeholder_id',
      'peserta_events.profil_usaha_id',
      'peserta_events.is_validated',
      'peserta_events.catatan_validasi',
      'peserta_events.validated_by',
    ])
      ->join('ref_events', 'ref_events.id', '=', 'peserta_events.event_id')
      ->where("peserta_events.nik", $peserta->nik)
      ->orderBy($orderColumn, $orderDirection);

      $request->merge(['req_peserta' => $peserta->nik]);
    $cache_key = PesertaEvent::CACHE_TAG . '-sudah-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaEvent::CACHE_TAG . $peserta->nik, Events::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PesertaEventSudahResource::collection($data);
  }
  public function riwayatPelaporanKeuanganPeserta($peserta_id, Request $request){
    $search = $request->get('search');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'aset' => 'nilai_aset',
      'kewajiban' => 'nilai_kewajiban',
      'modal' => 'nilai_modal',
      'laba' => 'saldo_laba_total',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaLaporanKeuangan::select([
      'id',
      'peserta_id',
      'peserta_kelompok_sasaran_id',
      'bulan',
      'tahun',
      'nilai_aset',
      'nilai_kewajiban',
      'nilai_modal',
      'saldo_laba_total',
      'status',
      'keterangan',
      'created_at',
      'updated_at'
    ])
    ->where('peserta_id', $peserta_id)
    ->orderBy($orderColumn, $orderDirection);

    $cache_key = PesertaLaporanKeuangan::CACHE_TAG . '-list-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaLaporanKeuangan::CACHE_TAG . $peserta_id])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PelaporanKeuanganResource::collection($data);
  }
  public function riwayatPemodalanPeserta($peserta_id){
    $query = PesertaPemodalan::select([
      'id',
      'asal_modal',
      'nilai_modal',
      'bulan',
      'keterangan',
      'status',
      'created_at',
    ])->where('peserta_id', 41755)->get();
    return response()->json([
      'success' => true,
      'data'    => $query
    ]);
  }

  public function batalKurasi(Request $request){
    // Update sejenis
    $detailKurasi = explode(",", $request->detail_kurasi_id);
    foreach($detailKurasi as $row){
      $updateSejenis = PesertaKurasiDetail::where('id', $row)->first();
      $updateSejenis->status_kurasi = 5;
      $updateSejenis->is_batal = 1;
      $updateSejenis->catatan_batal_kurasi = $request->alasan;
      $updateSejenis->update();
    }

    return response()->json([
      'success' => true,
      'status' => 'success',
      'message'    => 'Sukses Membatalkan Kurasi',
      'code'    => 200
    ]);
  }
}
