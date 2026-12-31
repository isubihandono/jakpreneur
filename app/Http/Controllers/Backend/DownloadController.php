<?php

namespace App\Http\Controllers\Backend;

use App;
// use PDF;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProfilPesertaResource;
use App\Models\MediaDokumen as Media;
use App\Models\PendampinganRequest;
use App\Models\PenghargaanUsaha;
use App\Models\PesertaLaporanKeuangan;
use App\Models\PesertaPelatihan;
use App\Models\PesertaPemasaran;
// use App\Models\PesertaPemodalanIntegrasi;
use App\Models\PesertaPemodalan;
use App\Models\PesertaPerizinan;
use App\Models\PesertaPltKolaborator;
use App\Models\ProfilPeserta;
use App\Models\RekomendasiPelatihan;
use App\Models\User;
use App\Models\V2\ProfilUsaha;
use App\Models\PesertaEvent;
use Illuminate\Support\Facades\DB;

class DownloadController extends Controller
{
  public function show(Media $media)
  {
    $contains = \Illuminate\Support\Str::contains($media->collection_name, ['rekrutmen']);
    if($contains && !env('RECRUITMENT')) {
      return response()->json([
        'status'  => 'error',
        'message' => 'Akses ditolak!',
      ], 403);
    }
    $headers = ['Content-Type' => $media->mime_type];
    return response()->download($media->getPath(), $media->file_name, $headers, 'inline');
  }

  public function pedoman($file)
  {
    $headers = ['Content-Type' => 'application/pdf'];
    return response()->download(public_path('pedoman/' . $file), $file, $headers, 'inline');
  }

  public function profilUsaha($user_id, $profilUsaha) {

    $orderColumn = empty($column[$user_id]);
    $orderDirection = $user_id;
     $user = User::whereId($user_id)->first();
    $peserta_id = $user->profil_id;
    $recomendations = RekomendasiPelatihan::whereUserId($user_id)->get();
    $profil = new ProfilPesertaResource($user->profil);
    $usaha = ProfilUsaha::with('produk', 'produk.foto', 'alamatUsahaOnline')->where('id', $profilUsaha)->whereUserId($user_id)->get();
    $penghargaan = PenghargaanUsaha::whereUserId($user->profil_id)->get();
    $apbd = PesertaPelatihan::select([
      'peserta_pelatihan.id',
      'peserta_pelatihan.peserta_id',
      'peserta_pelatihan.pelatihan_id',
      'peserta_pelatihan.pelatihan_angkatan_id',
      'peserta_pelatihan.penilaian',
      'peserta_pelatihan.status',
      'ref_pelatihan.nama',
      'ref_pelatihan.lokasi',
      'ref_pelatihan_angkatan.mulai',
      'ref_pelatihan_angkatan.selesai',
      'ref_skpd.nama as nama_skpd'
      ])
      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
      ->where("peserta_pelatihan.peserta_id", $peserta_id)->get();


    $kolaborator = PesertaPltKolaborator::with('pelatihanKolaborator.pelatihanKolaboratorDetails')->select([
      'peserta_pelatihan_kolaborasi.id',
      'peserta_pelatihan_kolaborasi.peserta_id',
      'peserta_pelatihan_kolaborasi.pelatihan_kolab_id',
      'peserta_pelatihan_kolaborasi.status_validasi',
      'peserta_pelatihan_kolaborasi.status_absensi',
      'peserta_pelatihan_kolaborasi.catatan',
      'peserta_pelatihan_kolaborasi.created_at',
      'ref_pelatihan_kolaborator.nama_pelatihan',
      'ref_pelatihan_kolaborator.lokasi_pelatihan',
      'ref_pelatihan_kolaborator.tanggal_pelatihan',
    ])
      ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
      ->where('peserta_pelatihan_kolaborasi.peserta_id', $peserta_id)->get();


    $pendampingan = PendampinganRequest::select([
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
      ->where('pendampingan_requests.peserta_id', $peserta_id)->get();

    $perizinan = PesertaPerizinan::with('jenisPerizinan')->select([
      'id',
      'peserta_id',
      'peserta_kelompok_sasaran_id',
      'jenis_perizinan_id',
      'nomor',
      'tanggal_sk',
      'nama_usaha',
      'alamat_usaha',
      'jenis_usaha',
      'status', //menunggu: belum diverifikasi ke ptsp, terverifikasi, tidak valid
      'created_at',
      'updated_at',
    ])
    ->where("peserta_id", $peserta_id)->get();



    $pemasaran = PesertaEvent::select([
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
      'ref_events.nama_event',
      'ref_events.nama_penyelenggara',
      'ref_events.penanggung_jawab',
      'ref_events.jadwal_pelaksanaan_mulai',
      'ref_events.jadwal_pelaksanaan_selesai',
      'ref_events.lokasi',
      'ref_events.phone_penanggung_jawab',
      'ref_skpd.nama as nama_sudin',
    ])
    ->join('ref_events', 'ref_events.id', '=', 'peserta_events.event_id')
    ->join('ref_skpd', 'ref_events.nama_penyelenggara', '=', 'ref_skpd.kode')
    ->where("peserta_events.nik", $user->username)
    ->where("ref_skpd.tahun_aktif", '2023')->get();


    $pelaporanKeuangan = PesertaLaporanKeuangan::select([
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
    ->where('peserta_id', $peserta_id)->get();

    $pemodalan = PesertaPemodalan::with('investor', 'statusPemodalan')->select([
      'peserta_pemodalan.id',
      'peserta_pemodalan.peserta_id',
      'peserta_pemodalan.peserta_kelompok_sasaran_id',
      'peserta_pemodalan.bulan',
      'peserta_pemodalan.tahun',
      'peserta_pemodalan.nilai_modal',
      'peserta_pemodalan.asal_modal',
      'peserta_pemodalan.keterangan',
      'peserta_pemodalan.status',
      'peserta_pemodalan.created_at',
      'peserta_pemodalan.updated_at',
      // 'investor_pemodals.nama as investor',
    ])
    // ->join('investor_pemodals', 'investor_pemodals.id', '=', 'peserta_pemodalan.investor_id')
    ->where('peserta_id', $peserta_id)->get();
      // return $recomendations;
      // die();
  //  return view('profil-usaha-old', compact('profil','usaha','penghargaan','apbd','kolaborator','pendampingan','perizinan','pemasaran','pelaporanKeuangan','pemodalan', 'recomendations'));
    // return $pemasaran;
    // return getQueries($pemasaran);
    // die();
    $pdf = PDF::loadView('profil-usaha-old', compact('profil','usaha','recomendations','penghargaan','apbd','kolaborator','pendampingan','perizinan','pemasaran','pelaporanKeuangan','pemodalan'));
    return $pdf->download('Profil Usaha-'.$profil->nama.'-'.Carbon::now()->format('Ymd').'.pdf');
    // $fileName = "Profil Usaha {$profil->nama}-" . Carbon::now()->format('Ymd') . ".pdf";
    // return $pdf->download($fileName);

  }

  public function allProfilUsaha($user_id) {
    set_time_limit(0);
    $user = User::whereId($user_id)->first();
    $profil = new ProfilPesertaResource($user->profil);
    // $usaha = ProfilUsaha::with('produk', 'produk.foto', 'alamatUsahaOnline')->where('id', $profilUsaha)->whereUserId($user_id)->first();
    $recomendations = RekomendasiPelatihan::whereUserId($user_id)->get();
    $usaha = ProfilUsaha::with('produk', 'produk.foto', 'alamatUsahaOnline')->whereUserId($user_id)->get();
    $penghargaan = PenghargaanUsaha::whereUserId($user->profil_id)->get();
    // return view('all-profil-usaha', compact('profil','usaha','penghargaan','recomendations'));
    $pdf = PDF::loadView('all-profil-usaha', compact('profil', 'usaha', 'recomendations', 'penghargaan'));
    return $pdf->download('Profil Usaha-'.$profil->nama.'-'.Carbon::now()->format('Ymd').'.pdf');
    // $fileName = "Profil Usaha {$profil->nama}-" . Carbon::now()->format('Ymd') . ".pdf";
    // return $pdf->download($fileName);
  }

  public function rekomendasiPeserta($user_id) {
    $user = User::whereId($user_id)->first();
    $peserta_id = $user->profil_id;

    $profil = new ProfilPesertaResource($user->profil);
    $usaha = ProfilUsaha::with('produk', 'produk.foto', 'alamatUsahaOnline')->whereUserId($user_id)->get();
    $penghargaan = PenghargaanUsaha::whereUserId($user->profil_id)->get();
    $recomendations = RekomendasiPelatihan::whereUserId($user_id)->get();
    $pelatihanApbd = PesertaPelatihan::select([
      'peserta_pelatihan.id',
      'peserta_pelatihan.peserta_id',
      'peserta_pelatihan.pelatihan_id',
      'peserta_pelatihan.pelatihan_angkatan_id',
      'peserta_pelatihan.penilaian',
      'peserta_pelatihan.status',
      'ref_pelatihan.nama',
      'ref_pelatihan.lokasi',
      'ref_pelatihan_angkatan.mulai',
      'ref_pelatihan_angkatan.selesai',
      'ref_skpd.nama as nama_skpd'
      ])
      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
      ->where("peserta_pelatihan.peserta_id", $peserta_id)->get();

      $pelatihanKolaborator = PesertaPltKolaborator::with('pelatihanKolaborator.pelatihanKolaboratorDetails')->select([
        'peserta_pelatihan_kolaborasi.id',
        'peserta_pelatihan_kolaborasi.peserta_id',
        'peserta_pelatihan_kolaborasi.pelatihan_kolab_id',
        'peserta_pelatihan_kolaborasi.status_validasi',
        'peserta_pelatihan_kolaborasi.status_absensi',
        'peserta_pelatihan_kolaborasi.catatan',
        'peserta_pelatihan_kolaborasi.created_at',
        'ref_pelatihan_kolaborator.nama_pelatihan',
        'ref_pelatihan_kolaborator.lokasi_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
      ])
        ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
        ->where('peserta_pelatihan_kolaborasi.peserta_id', $peserta_id)->get();

      $pendampingan = PendampinganRequest::select([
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
          ->where('pendampingan_requests.peserta_id', $peserta_id)->get();

      // $perizinan = PesertaPerizinan::with('jenisUsaha', 'jenisPerizinan')->select([
        $perizinan = PesertaPerizinan::select([
            'id',
            'peserta_id',
            'peserta_kelompok_sasaran_id',
            'jenis_perizinan_id',
            'nomor',
            'tanggal_sk',
            'nama_usaha',
            'alamat_usaha',
            'jenis_usaha',
            'status', //menunggu: belum diverifikasi ke ptsp, terverifikasi, tidak valid
            'created_at',
            'updated_at',
          ])
          ->where("peserta_id", $peserta_id)->get();
          $pemasaran = PesertaEvent::select([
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
            'ref_events.nama_event',
            'ref_events.nama_penyelenggara',
            'ref_events.penanggung_jawab',
            'ref_events.jadwal_pelaksanaan_mulai',
            'ref_events.jadwal_pelaksanaan_selesai',
            'ref_events.lokasi',
            'ref_events.phone_penanggung_jawab',
            'ref_skpd.nama as nama_sudin',
          ])
          ->join('ref_events', 'ref_events.id', '=', 'peserta_events.event_id')
          ->join('ref_skpd', 'ref_events.nama_penyelenggara', '=', 'ref_skpd.kode')
          ->where("peserta_events.nik", $user->username)
          ->where("ref_skpd.tahun_aktif", '2023')->get();



      $pelaporanKeuangan = PesertaLaporanKeuangan::select([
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
          ->where('peserta_id', $peserta_id)->get();

      $pemodalan = PesertaPemodalan::select([
      'peserta_pemodalan.id',
      'peserta_pemodalan.peserta_id',
      'peserta_pemodalan.peserta_kelompok_sasaran_id',
      'peserta_pemodalan.bulan',
      'peserta_pemodalan.tahun',
      'peserta_pemodalan.nilai_modal',
      'peserta_pemodalan.asal_modal',
      'peserta_pemodalan.keterangan',
      'peserta_pemodalan.status',
      'peserta_pemodalan.created_at',
      'peserta_pemodalan.updated_at',
      // 'investor_pemodals.nama as investor',
    ])

          // ->join('investor_pemodals', 'investor_pemodals.id', '=', 'peserta_pemodalan.investor_id')
          ->where('peserta_id', $peserta_id)

     ->get();

    //  return getQueries($pemasaran);
    //  die();

    // $pdf = Pdf::loadView('bast-pelatihan-wuib', ['data' => $data]);
    // return $pdf->stream('BAST-'.$peserta->nama.'-'.Carbon::now()->format('Ymd').'.pdf');

    

    $pdf = PDF::loadView('rekomendasi-peserta', compact('profil', 'usaha', 'penghargaan', 'recomendations',
    'pelatihanApbd','pelatihanKolaborator','pendampingan','perizinan','pemasaran', 'pelaporanKeuangan', 'pemodalan'));
    return $pdf->download('Rekomendasi Peserta-'.$profil->nama.'-'.Carbon::now()->format('Ymd').'.pdf');
    
    // $fileName = "Rekomendasi Peserta {$profil->nama}-" . Carbon::now()->format('Ymd') . ".pdf";
    // return $pdf->download($fileName);

    // return $pdf->stream('BAST-'.$peserta->nama.'-'.Carbon::now()->format('Ymd').'.pdf');


  }

  public function profilPeserta($user_id) {
    $user = User::whereId($user_id)->first();
    $peserta_id = $user->profil_id;

    $profil = new ProfilPesertaResource($user->profil);
    $usaha = ProfilUsaha::with('produk', 'produk.foto', 'alamatUsahaOnline')->whereUserId($user_id)->get();
    $penghargaan = PenghargaanUsaha::whereUserId($user->profil_id)->get();
    $recomendations = RekomendasiPelatihan::whereUserId($user_id)->get();
    $pelatihanApbd = PesertaPelatihan::select([
      'peserta_pelatihan.id',
      'peserta_pelatihan.peserta_id',
      'peserta_pelatihan.pelatihan_id',
      'peserta_pelatihan.pelatihan_angkatan_id',
      'peserta_pelatihan.penilaian',
      'peserta_pelatihan.status',
      'ref_pelatihan.nama',
      'ref_pelatihan.lokasi',
      'ref_pelatihan_angkatan.mulai',
      'ref_pelatihan_angkatan.selesai',
      'ref_skpd.nama as nama_skpd'
      ])
      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
      ->where("peserta_pelatihan.peserta_id", $peserta_id)->get();

      $pelatihanKolaborator = PesertaPltKolaborator::with('pelatihanKolaborator.pelatihanKolaboratorDetails')->select([
        'peserta_pelatihan_kolaborasi.id',
        'peserta_pelatihan_kolaborasi.peserta_id',
        'peserta_pelatihan_kolaborasi.pelatihan_kolab_id',
        'peserta_pelatihan_kolaborasi.status_validasi',
        'peserta_pelatihan_kolaborasi.status_absensi',
        'peserta_pelatihan_kolaborasi.catatan',
        'peserta_pelatihan_kolaborasi.created_at',
        'ref_pelatihan_kolaborator.nama_pelatihan',
        'ref_pelatihan_kolaborator.lokasi_pelatihan',
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
      ])
        ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
        ->where('peserta_pelatihan_kolaborasi.peserta_id', $peserta_id)->get();

      $pendampingan = PendampinganRequest::select([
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
          ->where('pendampingan_requests.peserta_id', $peserta_id)->get();

      // $perizinan = PesertaPerizinan::with('jenisUsaha', 'jenisPerizinan')->select([
        $perizinan = PesertaPerizinan::select([
            'id',
            'peserta_id',
            'peserta_kelompok_sasaran_id',
            'jenis_perizinan_id',
            'nomor',
            'tanggal_sk',
            'nama_usaha',
            'alamat_usaha',
            'jenis_usaha',
            'status', //menunggu: belum diverifikasi ke ptsp, terverifikasi, tidak valid
            'created_at',
            'updated_at',
          ])
          ->where("peserta_id", $peserta_id)->get();
          $pemasaran = PesertaEvent::select([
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
            'ref_events.nama_event',
            'ref_events.nama_penyelenggara',
            'ref_events.penanggung_jawab',
            'ref_events.jadwal_pelaksanaan_mulai',
            'ref_events.jadwal_pelaksanaan_selesai',
            'ref_events.lokasi',
            'ref_events.phone_penanggung_jawab',
            'ref_skpd.nama as nama_sudin',
          ])
          ->join('ref_events', 'ref_events.id', '=', 'peserta_events.event_id')
          ->join('ref_skpd', 'ref_events.nama_penyelenggara', '=', 'ref_skpd.kode')
          ->where("peserta_events.nik", $user->username)
          ->where("ref_skpd.tahun_aktif", '2023')->get();


      $pelaporanKeuangan = PesertaLaporanKeuangan::select([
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
          ->where('peserta_id', $peserta_id)->get();

      $pemodalan = PesertaPemodalan::select([
      'peserta_pemodalan.id',
      'peserta_pemodalan.peserta_id',
      'peserta_pemodalan.peserta_kelompok_sasaran_id',
      'peserta_pemodalan.bulan',
      'peserta_pemodalan.tahun',
      'peserta_pemodalan.nilai_modal',
      'peserta_pemodalan.asal_modal',
      'peserta_pemodalan.keterangan',
      'peserta_pemodalan.status',
      'peserta_pemodalan.created_at',
      'peserta_pemodalan.updated_at',
      // 'investor_pemodals.nama as investor',
    ])

          // ->join('investor_pemodals', 'investor_pemodals.id', '=', 'peserta_pemodalan.investor_id')
          ->where('peserta_id', $peserta_id)->get();

    // return view('profil-peserta', compact('profil', 'usaha', 'penghargaan', 'recomendations','pelatihanApbd','pelatihanKolaborator','pendampingan','perizinan','pemasaran', 'pelaporanKeuangan', 'pemodalan'));
    $pdf = PDF::loadView('profil-peserta', compact('profil', 'usaha', 'penghargaan', 'recomendations','pelatihanApbd','pelatihanKolaborator','pendampingan','perizinan','pemasaran', 'pelaporanKeuangan', 'pemodalan'));
    return $pdf->download('Profil Peserta-'.$profil->nama.'-'.Carbon::now()->format('Ymd').'.pdf');
    
    // $fileName = "Profil Peserta {$profil->nama}-" . Carbon::now()->format('Ymd') . ".pdf";
    // return $pdf->download($fileName);
  }
}
