<?php

namespace App\Http\Controllers\Backend\Wuib;

use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PelatihanWuibAngkatanInfoResource;
use App\Http\Resources\PelatihanWuibPendampingResource;
use App\Http\Resources\PesertaPelatihanWuibInfoResource;
use App\Models\bantuanUsaha;
use App\Models\MonitoringBantuanUsaha;
use App\Models\PelatihanAngkatan;
use App\Models\PelatihanWUIB;
use App\Models\PelatihanWuibAngkatan;
use App\Models\PenilaianMonitoring;
use App\Models\PesertaAntrianPelatihanWuib;
use App\Models\PesertaPelatihanWuib;
use App\Models\ProfilPeserta;
use App\Repositories\Contracts\PelatihanWuibPendampingRepository;
use App\Services\WhatsappApi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PelatihanWuibPendampingController extends BackendController
{

    /**
     * PelatihanWuibPendampingRepository
     *
     * @var PelatihanWuibPendampingRepository
     */

    protected $wuibPendampingRepo;

    /**
     *
     * @param PelatihanWuibPendampingRepository $wuibPendampingRepo
     *
     */

    public function __construct(PelatihanWuibPendampingRepository $wuibPendampingRepo)
    {
      $this->wuibPendampingRepo = $wuibPendampingRepo;
    }

    /**
     * Display a listing of the resource.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
      $search = $request->get('search');
      $date = Carbon::now();
      $dateOnly = $date->format('Y-m-d');
      $year = $date->format('Y');
      $skpd_id = $request->get('skpd_id', optional(optional(auth()->user()->profil)->skpd)->id);
      $skpd_kode = auth()->user()->profil->skpd->kode;

    $query = $this->wuibPendampingRepo->select([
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
      \DB::RAW("(select count(id) from peserta_pelatihan_wuib where pelatihan_wuib_id =ref_pelatihan_wuib.id and is_validated=1) as kuota_terpakai"),
      \DB::raw("CASE
        WHEN TO_CHAR(
          ref_pelatihan_wuib.tanggal_selesai_pendaftaran, 'yyyy-mm-dd' ) > '" . $dateOnly . "' THEN 'belum' ELSE 'selesai'
          END as status"
      ),

    ])
      //->join('profil_pendamping', 'profil_pendamping.id', '=', 'ref_pelatihan_wuib.penanggung_jawab')
      ->join('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'ref_pelatihan_wuib.jenis_usaha')
      ->join('ref_bantuan_usaha', 'ref_bantuan_usaha.id', '=', 'ref_pelatihan_wuib.nama_barang')
      ->leftJoin('ref_pelatihan_wuib_angkatan', 'ref_pelatihan_wuib_angkatan.pelatihan_wuib_id', '=', 'ref_pelatihan_wuib.id')
      ->join('ref_skpd', 'ref_pelatihan_wuib.nama_penyelenggara','=','ref_skpd.kode')
      ->where('ref_pelatihan_wuib.active', 1)
      ->where('ref_skpd.tahun_aktif', $year)
      ->where('ref_skpd.kode', $skpd_kode)
      // ->join('ref_skpd', function ($join) use ($year) {
      //   $join->on('ref_skpd.id', '=', 'profil_pendamping.skpd_id');
      //     // ->where('ref_skpd.tahun_aktif', $year);
      // })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_pelatihan_wuib.nama_pelatihan) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy('ref_pelatihan_wuib.id', 'DESC')
      ->groupBy(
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

      )->get();

      return PelatihanWuibPendampingResource::collection($query);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeAngkatan($slug_path, Request $request)
    {
    $wuib = PelatihanWUIB::findBySlug($slug_path);

    $kuota = $wuib ? $wuib->kuota_peserta - $request->kuota : 0;

    if ($kuota >= 0) {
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

      return $this->redirectResponse($request, 'Pelatihan Angkatan WUIB berhasil diinput.', 'success', $result);
    }else{
      return response()->json(['status' => 400, 'message' => 'Pelatihan Angkatan Wuib Tidak Dapat Diproses! Quota yang dimasukan lebih atau sudah penuh.'], 400);
    }
  }

    /**
     * Display a listing of the resource.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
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
        \DB::raw("(select count(id) from peserta_pelatihan_wuib where pelatihan_wuib_angkatan_id = REF_PELATIHAN_WUIB_ANGKATAN.id) as kuota_terpakai"),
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
      // return getQueries($query);
      // die();
      ->get();

      return PelatihanWuibAngkatanInfoResource::collection($query);

    }

    /**
    * Display a listing of the resource.
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */

     public function listPeserta($slug_path, Request $request)
     {
      $search = $request->get('search');
      $date = Carbon::now();
      $dateOnly = $date->format('Y-m-d');

      $pelatihanAngkatan = PelatihanWuibAngkatan::findBySlug($slug_path);
      $query = PesertaPelatihanWuib::select([
        'peserta_pelatihan_wuib.id',
        'peserta_pelatihan_wuib.nik',
        'peserta_pelatihan_wuib.kk',
        'peserta_pelatihan_wuib.nib',
        'peserta_pelatihan_wuib.nama',
        'peserta_pelatihan_wuib.ponsel',
        'peserta_pelatihan_wuib.nama_usaha',
        'peserta_pelatihan_wuib.jenis_usaha',
        'peserta_pelatihan_wuib.pelatihan_wuib_id',
        'peserta_pelatihan_wuib.ikut_pelatihan',
        'peserta_pelatihan_wuib.created_at',
        'peserta_pelatihan_wuib.updated_at',
        'peserta_pelatihan_wuib.is_kasatpel',
        \DB::raw("CASE
          WHEN peserta_pelatihan_wuib.ikut_pelatihan = 1 THEN 'ikut'
          WHEN peserta_pelatihan_wuib.ikut_pelatihan = 2 THEN 'tidak_ikut'
        END as status")
      ])
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(peserta_pelatihan_wuib.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(peserta_pelatihan_wuib.nik) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(peserta_pelatihan_wuib.kk) like '%" . strtoupper($search) . "%'");
        });
      })

      ->where('peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id', $pelatihanAngkatan->id)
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
        'peserta_pelatihan_wuib.ikut_pelatihan',
        'peserta_pelatihan_wuib.created_at',
        'peserta_pelatihan_wuib.updated_at',
        'peserta_pelatihan_wuib.is_kasatpel'
      )
      ->get();
      $result = json_encode([
        'data' => $query
      ]);
      return $result;

     }
    /**
    * Display a listing of the resource.
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */

     public function waitingListPeserta(Request $request)
     {
      $search = $request->get('search');
      $date = Carbon::now();
      $dateOnly = $date->format('Y-m-d');


      $query = PesertaPelatihanWuib::select([
        'peserta_pelatihan_wuib.id',
        'peserta_pelatihan_wuib.nik',
        'peserta_pelatihan_wuib.kk',
        'peserta_pelatihan_wuib.nib',
        'peserta_pelatihan_wuib.nama',
        'peserta_pelatihan_wuib.ponsel',
        'peserta_pelatihan_wuib.nama_usaha',
        'peserta_pelatihan_wuib.jenis_usaha',
        'peserta_pelatihan_wuib.pelatihan_wuib_id',
        'peserta_pelatihan_wuib.ikut_pelatihan',
        'peserta_pelatihan_wuib.created_at',
        'peserta_pelatihan_wuib.updated_at',
        \DB::raw("CASE
          WHEN peserta_pelatihan_wuib.ikut_pelatihan = 0 THEN 'belum_validasi'
          WHEN peserta_pelatihan_wuib.ikut_pelatihan = 1 THEN 'ikut'
          WHEN peserta_pelatihan_wuib.ikut_pelatihan = 2 THEN 'tidak_ikut'
        END as status")
      ])
      ->join('peserta_antrian_wuib', 'peserta_antrian_wuib.peserta_pelatihan_wuib_id', 'peserta_pelatihan_wuib.id')
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(peserta_pelatihan_wuib.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(peserta_pelatihan_wuib.nik) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(peserta_pelatihan_wuib.kk) like '%" . strtoupper($search) . "%'");
        });
      })
      ->whereIn('ikut_pelatihan', [0, 2])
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
        'peserta_pelatihan_wuib.ikut_pelatihan',
        'peserta_pelatihan_wuib.created_at',
        'peserta_pelatihan_wuib.updated_at'
      )
      ->get();
      $result = json_encode([
        'data' => $query
      ]);
      return $result;

     }
    /**
    * Display a listing of the resource.
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */

     public function showPeserta($slug_path, Request $request)
     {
      // return 'e';
      // die();
      $pendamping = auth()->user()->profil;
      $search = $request->get('search');
      $date = Carbon::now();
      $dateOnly = $date->format('Y-m-d');

      $pelatihanAngkatan = PelatihanWuibAngkatan::findBySlug($slug_path);

      $query = PesertaPelatihanWuib::select([
        'peserta_pelatihan_wuib.id',
        'peserta_pelatihan_wuib.nik',
        'peserta_pelatihan_wuib.kk',
        'peserta_pelatihan_wuib.nib',
        'peserta_pelatihan_wuib.nama',
        'peserta_pelatihan_wuib.ponsel',
        'peserta_pelatihan_wuib.jenis_kelamin',
        'peserta_pelatihan_wuib.tempat_lahir',
        'peserta_pelatihan_wuib.tgl_lahir',
        'peserta_pelatihan_wuib.agama',
        'peserta_pelatihan_wuib.status_kawin',
        'peserta_pelatihan_wuib.status_keluarga',
        'peserta_pelatihan_wuib.pendidikan',
        'peserta_pelatihan_wuib.pekerjaan',
        'peserta_pelatihan_wuib.alamat',
        'peserta_pelatihan_wuib.alamat_usaha',
        'peserta_pelatihan_wuib.nama_usaha',
        'peserta_pelatihan_wuib.jenis_usaha',
        'peserta_pelatihan_wuib.pelatihan_wuib_id',
        'peserta_pelatihan_wuib.created_at',
        'peserta_pelatihan_wuib.updated_at',
      ])
      ->join('profil_peserta','peserta_pelatihan_wuib.nik','=','profil_peserta.nik')
      ->join('peserta_kelompok_sasaran','profil_peserta.id','=','peserta_kelompok_sasaran.peserta_id')
      ->whereNull('peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id')
      ->where('peserta_kelompok_sasaran.pendamping_id', $pendamping->id)
      ->where('peserta_pelatihan_wuib.pelatihan_wuib_id', $pelatihanAngkatan->pelatihan_wuib_id)
      ->get();

    return PesertaPelatihanWuibInfoResource::collection($query);

     }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

  public function validasiPeserta($slug_path, Request $request)
    {

      $angkatan = PelatihanWuibAngkatan::findBySlug($slug_path);
      $pelatihan = PelatihanWUIB::where('id', $angkatan->pelatihan_wuib_id)->first();
      $kuotaSekarang = PesertaPelatihanWuib::select([
        \DB::raw("count(id) as kuota_sekarang")
      ])->where('pelatihan_wuib_id',$pelatihan->id)->where('pelatihan_wuib_angkatan_id', $angkatan->id)->first();
      $peserta_id = $request->peserta_id;
      $countPeserta = count($peserta_id);

      $kuota = $kuotaSekarang->kuota_sekarang + $countPeserta;
      
      //CEK KUOTA
     if($kuota <= $angkatan->kuota){
      $result = [];
      foreach ($peserta_id as $key => $value) {

        $pesertaWuib = PesertaPelatihanWuib::where('id', $value)->first();
        $peserta = ProfilPeserta::where('nik', $pesertaWuib->nik)->first();
        $data = [
          'peserta_id' => $peserta->id,
          'peserta_pelatihan_wuib_id' => $value,
          'pelatihan_wuib_id' => $angkatan->pelatihan_wuib_id,
          'pelatihan_wuib_angkatan_id' => $angkatan->id,
        ];
        $antrian = PesertaAntrianPelatihanWuib::create($data);
        $pesertaWuib->update(['ikut_pelatihan' => 1, 'is_validated' => 1, 'pelatihan_wuib_angkatan_id' => $angkatan->id]);

        $message = "Hai, {$peserta->nama}<br><br>Selamat anda telah tervalidasi untuk mengikuti Pelatihan Wuib :<br>- *{$pelatihan->nama_pelatihan}*<br>Angkatan :<br>- *{$angkatan->nama}*<br>Silakan konfirmasi keikutsertaan pelatihan pada aplikasi Jakpreneur.<br>Konfirmasi Keikutsertaan pada menu:<br>*Pelatihan Wuib* > *Daftar Pelatihan Wuib yang diikuti* > *Verifikasi Keikutsertaan*<br><br><br>Cek sekarang di https://jakpreneur.jakarta.go.id<br><br>*Catatan :* <br>- Peserta yang tidak melakukan konfirmasi akan dianggap mengikuti pelatihan.";
          $whatsAppService = new WhatsappApi();
          $post = [
            'phone'   => phone_format($peserta->ponsel),
            // 'phone'   => 6289512502018,
            'message' => $message,
            'spintax' => true
          ];
          $whatsAppService->sendMessage($post);


        $result = $antrian;
      }

      return $this->redirectResponse($request, 'Validasi peserta berhasil !.', 'success', $result);
     }else{
      //return response()->json(['status' => 400, 'message' => 'Validasi gagal Diproses! Quota yang dimasukan lebih atau sudah penuh.'], 400);
      $hasil = [
        'status' => 'error',
        'message' => 'Validasi gagal Diproses! Quota yang dimasukan lebih atau sudah penuh.'
      ];
      return $hasil;
    }


    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @param  \Illuminate\Http\Request  $request
     */
    public function changePeserta($id, Request $request)
    {
      $peserta = PesertaPelatihanWuib::where('id', $id)->first();
      $profil = ProfilPeserta::where('nik', $peserta->nik)->first();
      $peserta_id = $request->peserta_id;
      $pesertaUpd = PesertaPelatihanWuib::where('id', $peserta_id)->first();
      $profilUpd = ProfilPeserta::where('nik', $pesertaUpd->nik)->first();
      $antrians = PesertaAntrianPelatihanWuib::where(['peserta_pelatihan_wuib_id' => $peserta->id])->first();


      $dataUpd = [
        'peserta_id' => $profilUpd->id,
      ];

      $updData = PesertaAntrianPelatihanWuib::where(['peserta_pelatihan_wuib_id' => $peserta->id, 'peserta_id' => $profil->id])
      ->update($dataUpd);
      $updProfil = PesertaPelatihanWuib::where('id', $peserta_id)->update(['ikut_pelatihan' => 1]);
      $pelatihan = PelatihanWUIB::where('id', $antrians->pelatihan_wuib_id)->first();
      $angkatan = PelatihanWuibAngkatan::where('id', $antrians->pelatihan_wuib_angkatan_id)->first();

      $message = "Hai, {$peserta->nama}<br><br>Selamat anda telah tervalidasi untuk mengikuti Pelatihan Wuib :<br>- *{$pelatihan->nama_pelatihan}*<br>Angkatan :<br>- *{$angkatan->nama}*<br>Silakan konfirmasi keikutsertaan pelatihan pada aplikasi Jakpreneur.<br>Konfirmasi Keikutsertaan pada menu:<br>*Pelatihan Wuib* > *Daftar Pelatihan Wuib yang diikuti* > *Verifikasi Keikutsertaan*<br><br><br>Cek sekarang di https://jakpreneur.jakarta.go.id<br><br>*Catatan :* <br>- Peserta yang tidak melakukan konfirmasi akan dianggap mengikuti pelatihan.";
      $whatsAppService = new WhatsappApi();
      $post = [
        'phone'   => phone_format($profil->ponsel),
        // 'phone'   => 6289512502018,
        'message' => $message,
        'spintax' => true
      ];
      $whatsAppService->sendMessage($post);


      $result = [$updData, $updProfil];

      return $this->redirectResponse($request, 'Validasi peserta berhasil !.', 'success', $result);


    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateAngktan(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyAngkatan(Request $request)
    {
      $slug = $request->undefined;
      $data = PelatihanWuibAngkatan::findBySlug($slug);
      $data->delete();

      return $this->redirectResponse($request, 'Pengumuman telah dihapus!');
    }

    public function destroyPesertaAngkatan(Request $request)
    {
      $slug = $request->undefined;
      $data = PesertaPelatihanWuib::findBySlug($slug);

      $data->pelatihan_wuib_angkatan_id = '';
      $data->is_validated = '';
      $data->ikut_pelatihan = '';
      $data->update();

      return $this->redirectResponse($request, 'Peserta berhasil dihapus!');
    }

    public function monitoringPeserta(Request $request)
    {
      $search = $request->get('search');
      $date = Carbon::now();
      $dateOnly = $date->format('Y-m-d');
      $year = $date->format('Y');
      $skpd_id = $request->get('skpd_id', optional(optional(auth()->user()->profil)->skpd)->id);
      $skpd_kode = auth()->user()->profil->skpd->kode;

    $query = PelatihanWUIB::select([
      'peserta_pelatihan_wuib.id',
      'peserta_pelatihan_wuib.nik',
      'peserta_pelatihan_wuib.nama as nama_peserta',
      'ref_pelatihan_wuib_angkatan.nama as nama_angkatan',
      'ref_skpd.nama as nama_penyelenggara',
      'ref_jenis_usaha.nama as nama_usaha',
      'peserta_pelatihan_wuib.is_gelombang'
    ])
    ->join('ref_jenis_usaha','ref_pelatihan_wuib.jenis_usaha','=','ref_jenis_usaha.id')
    ->join('peserta_pelatihan_wuib', 'peserta_pelatihan_wuib.pelatihan_wuib_id','=','ref_pelatihan_wuib.id')
    ->join('ref_pelatihan_wuib_angkatan', 'peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id','=','ref_pelatihan_wuib_angkatan.id')
    ->join('ref_skpd','ref_pelatihan_wuib.nama_penyelenggara','=','ref_skpd.kode')
    ->where('ref_skpd.tahun_aktif', $year)
    ->where('ref_skpd.kode', $skpd_kode)
    ->where('peserta_pelatihan_wuib.is_absen', 9)
    ->where('peserta_pelatihan_wuib.is_cetak_bast', '>', 0)
    ->when($search, function ($query, $search) {
      return $query->where(function ($q) use ($search) {
        $q->whereRaw("UPPER(ref_pelatihan_wuib.nama_pelatihan) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(peserta_pelatihan_wuib.nama) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(peserta_pelatihan_wuib.nik) like '%" . strtoupper($search) . "%'");
      });
    })->get();
      return response()->json([
        'success' => true,
        'data'    => $query
      ]);
    }

    public function barangMonitoringPeserta(Request $request){
      $query = PesertaPelatihanWuib::select([
        'peserta_pelatihan_wuib.id as peserta_pelatihan_id',
        'peserta_pelatihan_wuib.pelatihan_wuib_id',
        'peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id',
        'ref_pelatihan_wuib.nama_pelatihan',
        'ref_bantuan_usaha.kode_bantuan_usaha',
        'ref_bantuan_usaha.nama_barang',
        'ref_bantuan_usaha.nama_paket',
        'ref_bantuan_usaha.jumlah'
      ])
      ->join('ref_pelatihan_wuib','peserta_pelatihan_wuib.pelatihan_wuib_id','=','ref_pelatihan_wuib.id')
      ->join('ref_bantuan_usaha','ref_pelatihan_wuib.nama_barang','=','ref_bantuan_usaha.id')
      ->where('peserta_pelatihan_wuib.id', $request->idPesertaPelatihan)->get();

      $result = $query->map(function($row){
        return [
          'peserta_pelatihan_id' => $row->peserta_pelatihan_id,
          'pelatihan_wuib_id' => $row->pelatihan_wuib_id,
          'pelatihan_wuib_angkatan_id' =>  $row->pelatihan_wuib_angkatan_id,
          'nama_pelatihan' =>  $row->nama_pelatihan,
          'kode_bantuan_usaha' => $row->kode_bantuan_usaha,
          'nama_barang' => $row->nama_barang,
          'nama_paket' => $row->nama_paket,
          'nama_paket' => $row->jumlah,
          'opsiBarang' => explode(",",$row->nama_barang)
        ];
      });

      return response()->json([
        'success' => true,
        'data'    => $result
      ]);
    }

    public function storeMonitoring($slug_path, Request $request){
      
      $date = Carbon::now();
      $year = $date->format('Y');
      $profil = auth()->user()->profil;
      $skpd = $profil->skpd;

      //MENGAMBIL NILAI JUMLAH BARANG
      $jumlahBarang = PesertaPelatihanWuib::select([
        'ref_bantuan_usaha.jumlah',
        'ref_bantuan_usaha.id',
        'peserta_pelatihan_wuib.id as id_peserta_pelatihan'
      ])
      ->join('ref_pelatihan_wuib','peserta_pelatihan_wuib.pelatihan_wuib_id','=','ref_pelatihan_wuib.id')
      ->join('ref_bantuan_usaha','ref_pelatihan_wuib.nama_barang','=','ref_bantuan_usaha.id')
      ->where('peserta_pelatihan_wuib.id', $slug_path)->first();

      $create = [
        'bantuan_usaha_id' => $jumlahBarang->id,
        'peserta_bantuan_usaha_id' => $jumlahBarang->id_peserta_pelatihan,
        'nama_petugas' => $profil->nama,
        'ponsel_petugas' => $profil->ponsel,
        'unit_kerja' => $skpd->nama,
        'gelombang_monitoring' => $request->gelombang_monitoring,
        'tanggal_kunjungan' => $request->tanggal_kunjungan,
        'kode_barang' => $request->kode_barang,
        'jumlah' => $jumlahBarang->jumlah,
        'created_by' => $profil->idphl,
        'status_barang' => $request->status_barang
      ];

      // CREATE MONITORING BANTUAN USAHA
      $saved = MonitoringBantuanUsaha::create($create);
      $image_barang =  $request->file('image_barang');
      $surat_perynataan = $request->file('file');
      if ($image_barang) {
        $saved->addMedia($image_barang)
          ->toMediaCollection('barang Monitoring');
      }

      if($surat_perynataan){
        $saved->addMedia($surat_perynataan)
          ->toMediaCollection('surat pernyataan status barang');
      }

      // CREATE PENILAIAN MONITORING BANTUAN USAHA
      $id_monitoring = MonitoringBantuanUsaha::where('bantuan_usaha_id', $jumlahBarang->id)
      ->where('peserta_bantuan_usaha_id', $jumlahBarang->id_peserta_pelatihan)->first();
      $detailMonitoring = $request->question;
      foreach($detailMonitoring as $key => $row){
        if (!empty($request->ans[$key])) {
          $jawab = $request->ans[$key];
        }else{
          $jawab = '-';
        }
        $modelPenilainMonitoring = new PenilaianMonitoring();
        $modelPenilainMonitoring->monitoring_bantuan_usaha_id = $id_monitoring->id;
        $modelPenilainMonitoring->pertanyaan_monitoring = $row;
        $modelPenilainMonitoring->hasil_monitoring = $jawab;
        $modelPenilainMonitoring->catatan = $request->catatan;
        $modelPenilainMonitoring->save();
      }
      
      $MonitoringBarang = $request->questionBarang;
      foreach($MonitoringBarang as $key => $row){
        $modelPenilainMonitoring = new PenilaianMonitoring();
        $modelPenilainMonitoring->monitoring_bantuan_usaha_id = $id_monitoring->id;
        $modelPenilainMonitoring->pertanyaan_monitoring = 44;
        $modelPenilainMonitoring->hasil_monitoring = $request->ans2[$key];
        $modelPenilainMonitoring->pertanyaan_barang = $row;
        $modelPenilainMonitoring->save();
      }

      //UPDATE STATUS MONITORING DI PESERTA PELATIHAN 
      $updateStatusMonitoring = PesertaPelatihanWuib::where('id', $jumlahBarang->id_peserta_pelatihan)->first();
      $updateStatusMonitoring->is_gelombang = $request->gelombang_monitoring;
      $updateStatusMonitoring->update();

      $hasil = [
        'status' => 'success',
        'message' => 'Monitoring barang BERHASIL disimpan!'
      ];
      return $hasil;
      // return $saved ? response()->json(['status' => true, 'message' => 'Monitoring barang BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Monitoring barang GAGAL disimpan!'], 504);


    }
}
