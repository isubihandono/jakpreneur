<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Models\ClickOTP;
use App\Models\Kecamatan;
use App\Models\Skpd;
use App\Models\User;
use App\Models\Tahapan;
use Illuminate\Http\Request;
use App\Models\PesertaPraPkt;
use App\Models\ProfilPeserta;
use App\Models\PesertaTahapan;
use App\Models\UsersJenisUsaha;
use App\Services\KemendagriApi;
use App\Models\RekrutmenSeleksi;
use App\Events\PesertaRegistered;
use App\Models\PesertaRegistrasi;
use App\Utils\RequestSearchQuery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use App\Models\PesertaKelompokSasaran;
use App\Models\V2PilihWilayahPendamping;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Http\Controllers\Backend\BackendController;
use App\Models\PesertaKurasiNonJp;
use App\Repositories\Contracts\PesertaRegistrasiRepository;

class RegistrasiController extends BackendController
{
  /*
  |--------------------------------------------------------------------------
  | Register Controller
  |--------------------------------------------------------------------------
  |
  | This controller handles the registration of new peserta as well as their
  | validation and creation.
  */

  protected $registrasi;

  /**
  * RegisterController constructor.
  *
  * @param AccountRepository $registrasi
  */
  public function __construct(PesertaRegistrasiRepository $registrasi)
  {
    // $this->middleware('auth');

    $this->registrasi = $registrasi;
  }

  public function registerKurasiNonJp(Request $request){
    $file = $request->file('foto_produk');
    if($file == null){
      return response()->json([
        'type' => 'error',
        'title' => 'Periksa Kembali',
        'success' => false,
        'message'    => 'Wajib upload foto produk',
        'code'    => 501
      ]);
    }

    try{
      DB::beginTransaction();
      $registerKurasi = new PesertaKurasiNonJp;
      $registerKurasi->nik = $request->nik;
      $registerKurasi->kk = $request->kk;
      $registerKurasi->nama = $request->nama;
      $registerKurasi->ponsel = $request->ponsel;
      $registerKurasi->instagram = $request->instagram;
      $registerKurasi->jenis_kelamin = $request->jenis_kelamin;
      $registerKurasi->alamat = $request->alamat;
      $registerKurasi->kelurahan = $request->kelurahan['nama'];
      $registerKurasi->kecamatan = $request->kecamatan['nama'];
      $registerKurasi->kabupaten = $request->kabupaten['nama'];
      $registerKurasi->provinsi = 'DKI JAKARTA';
      $registerKurasi->jenis_usaha = $request->jenis_usaha['jenis_usaha'];
      $registerKurasi->nama_komersil = $request->komersil;
      $registerKurasi->nama_lengkap_perusahaan = $request->nama_lengkap_usaha;
      $registerKurasi->nib = $request->nib;
      $registerKurasi->modal_usaha = $request->modal_usaha;
      $registerKurasi->alamat_usaha = $request->alamat_usaha;
      $registerKurasi->kabupaten_usaha = $request->kabupaten['nama'];
      $registerKurasi->kecamatan_usaha = $request->kecamatan_usaha['nama'];
      $registerKurasi->kelurahan_usaha = $request->kelurahan_usaha['nama'];
      $registerKurasi->nama_produk = $request->nama_produk;
      $registerKurasi->deskripsi_produk = $request->deskripsi_produk;
      $registerKurasi->harga_produk = $request->harga_produk;
      $registerKurasi->save();


      $registerKurasi->addMedia($file)->toMediaCollection('foto produk kurasi non jp');
      DB::commit();
      return response()->json([
        'type' => 'success',
        'title' => 'Berhasil Tersimpan',
        'success' => true,
        'message'    => 'Selamat anda sudah terdaftar kurasi',
        'code'    => 200
      ]);
    }catch(\Throwable $th){
      DB::rollBack();
      return response()->json([
        'status'     => false,
        'message'     => $th->getMessage()
      ], 500);
    }


  }

  public function show($registrasi)
  {
    $registrasi = PesertaRegistrasi::findBySlug($registrasi);
    if (!$registrasi) abort(403, 'Data yang anda maksud tidak ada!');
    $reg = PesertaRegistrasi::where('id', $registrasi->id)
    ->with('provinsi', 'kabupaten', 'kecamatan', 'kelurahan')
    ->first();
    return $reg;
  }

  public function validasi($registrasi)
  {
    $registrasi = PesertaRegistrasi::findBySlug($registrasi);
    if (!$registrasi) abort(403, 'Data yang anda maksud tidak ada!');
    return $this->registrasi->validasiRegistrasi($registrasi);
  }

  public function validasiNonDKi($registrasi, Request $request)
  {
    $registrasi = PesertaRegistrasi::findBySlug($registrasi);
    if (!$registrasi) abort(403, 'Data yang anda maksud tidak ada!');
    try {
      $reg = $this->registrasi->validasiRegistrasiNonDki($registrasi, $request->all());
    } catch (\Exception $ex) {
      return response()->json([
        'status'  => false,
        'message' => $ex->getMessage(),
      ],500);
    }
    return $reg ? $this->redirectResponse($request, 'Registrasi Peserta Non DKI telah berhasil didaftarkan!', 'success', $reg)
    : $this->redirectResponse($request, 'Registrasi Peserta Non DKI tidak bisa divalidasi/validasi ditolak!', 'warning', $reg);
  }

  public function getPendingCounter()
  {
    return $this->registrasi->query()->pending()->count();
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
    if (!auth()->user()->is_super_admin) {
      abort(403, 'Unauthorized action.');
    }

    $requestSearchQuery = new RequestSearchQuery($request, $this->registrasi->query(), [
      'nik',
      'kk',
      'email',
      'ponsel',
      'status_validasi'
    ]);

    if ($request->get('exportData')) {
      $mapping = function ($row) {
        return [
          'nik' => "" . $row->nik . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'kk' => "" . $row->kk . " ",
          'email' => $row->email,
          'ponsel' => $row->ponsel,
          'status_validasi' => $row->status_validasi,
          'created_at' => $row->created_at,
          'tgl_validasi' => $row->tgl_validasi,
        ];
      };
      return $requestSearchQuery->export(
        [
          'nik',
          'kk',
          'email',
          'ponsel',
          'status_validasi',
          'created_at',
          'tgl_validasi',
        ],
        [
          'Nomor Induk Kependudukan',
          'Nomor Kartu Keluarga',
          'Email',
          'Nomor HP',
          'Tanggal Mendaftar',
          'Tanggal Validasi',
        ],
        'peserta_registrasi',
        [
          'A' => NumberFormat::FORMAT_TEXT,
          'B' => NumberFormat::FORMAT_TEXT,
          'C' => NumberFormat::FORMAT_TEXT,
          'D' => NumberFormat::FORMAT_TEXT,
          'F' => NumberFormat::FORMAT_DATE_DATETIME,
          'G' => NumberFormat::FORMAT_DATE_DATETIME,
        ],
        $mapping
      );
    }

    return $requestSearchQuery->result([
      'id',
      'nik',
      'kk',
      'email',
      'ponsel',
      'status_validasi',
      'catatan_validasi',
      'created_at',
      'tgl_validasi',
      'validated_by'
    ]);
  }

  public function searchNonDki(Request $request)
  {
    $skpd = optional(auth()->user()->profil)->skpd;
    $skpd_id = optional($skpd)->id;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
      $request->merge(['req_kode_skpd' => $kode_skpd]);
    }

    $query = $this->registrasi->select([
      'peserta_registrasi.id',
      'peserta_registrasi.nama',
      'peserta_registrasi.nik',
      'peserta_registrasi.kk',
      'peserta_registrasi.email',
      'peserta_registrasi.ponsel',
      'peserta_registrasi.skpd_id',
      'peserta_registrasi.status_validasi',
      'peserta_registrasi.catatan_validasi',
      'peserta_registrasi.created_at',
      'peserta_registrasi.tgl_validasi',
      'peserta_registrasi.validated_by',
      'ref_skpd.nama as nama_skpd',
      ])->nonDki()
      ->join('ref_skpd', 'ref_skpd.id', '=', 'peserta_registrasi.skpd_id');

      // if (!auth()->user()->is_super_admin) {
        //   $skpd = optional(auth()->user()->profil)->skpd;
        //   $skpd_id = optional($skpd)->id;
        //   $query = $query->where('skpd_id', $skpd_id);
        //   $kode_lama = optional($skpd)->kode_lama;
        //   if (!empty($kode_lama)) {
          //     $kodes = explode(",", $kode_lama);
          //     $query = $query->orWhereIn('ref_skpd.kode', $kodes);
          //   }
          // }

          if ($skpd_id && !auth()->user()->isAdminWilayah()) {
            $skpd_ids = $this->mappingSkpd($kode_skpd);
            if (!auth()->user()->isAdminUmkm()) {
              $query = $query->whereIn('ref_skpd.id', $skpd_ids);
            }
          }

          $requestSearchQuery = new RequestSearchQuery($request, $query, [
            'peserta_registrasi.nama',
            'peserta_registrasi.nik',
            'peserta_registrasi.kk',
            'peserta_registrasi.email',
            'peserta_registrasi.ponsel',
            'ref_skpd.nama',
            'ref_skpd.kode',
            'peserta_registrasi.status_validasi'
          ]);

          if ($request->get('exportData')) {
            $mapping = function ($row) {
              return [
                'nama' => $row->nama,  //add space to make it format as string so not rounded 15 digit limit on excel
                'nik' => "" . $row->nik . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
                'kk' => "" . $row->kk . " ",
                'email' => $row->email,
                'ponsel' => $row->ponsel,
                'nama_skpd' => $row->nama_skpd,
                'status_validasi' => $row->status_validasi,
                'created_at' => $row->created_at,
                'tgl_validasi' => $row->tgl_validasi,
              ];
            };
            return $requestSearchQuery->export(
              [
                'peserta_registrasi.nama',
                'peserta_registrasi.nik',
                'peserta_registrasi.kk',
                'peserta_registrasi.email',
                'peserta_registrasi.ponsel',
                'ref_skpd.nama as nama_skpd',
                'peserta_registrasi.status_validasi',
                'peserta_registrasi.created_at',
                'peserta_registrasi.tgl_validasi',
              ],
              [
                'Nama',
                'Nomor Induk Kependudukan',
                'Nomor Kartu Keluarga',
                'Email',
                'Nomor HP',
                'SKPD yang dipilih',
                'Status Validasi',
                'Tanggal Mendaftar',
                'Tanggal Validasi',
              ],
              'peserta_registrasi',
              [
                'A' => NumberFormat::FORMAT_TEXT,
                'B' => NumberFormat::FORMAT_TEXT,
                'C' => NumberFormat::FORMAT_TEXT,
                'D' => NumberFormat::FORMAT_TEXT,
                'E' => NumberFormat::FORMAT_TEXT,
                'F' => NumberFormat::FORMAT_TEXT,
                'G' => NumberFormat::FORMAT_TEXT,
                'H' => NumberFormat::FORMAT_DATE_DATETIME,
                'I' => NumberFormat::FORMAT_DATE_DATETIME,
              ],
              $mapping
            );
          }

          return $requestSearchQuery->result([
            'peserta_registrasi.id',
            'peserta_registrasi.nama',
            'peserta_registrasi.nik',
            'peserta_registrasi.kk',
            'peserta_registrasi.email',
            'peserta_registrasi.ponsel',
            'peserta_registrasi.skpd_id',
            'peserta_registrasi.status_validasi',
            'peserta_registrasi.catatan_validasi',
            'peserta_registrasi.created_at',
            'peserta_registrasi.tgl_validasi',
            'peserta_registrasi.validated_by',
          ]);
        }

        public function checkEmailNotExist(Request $request)
        {
          $validate = validate_email($request->email);
          $email = $validate['value'];

          if(!$validate['status']) {
            return response()->json(['valid' => false, 'data' => ['message' => $validate['value']]]);
          }

          $exist = User::query()->where('email', $email)->first();
          if ($exist) {
            return response()->json(['valid' => false, 'data' => ['message' => 'Maaf e-mail tersebut sudah terdaftar sebelumnya.']]);
          }
          return response()->json(['valid' => true, 'data' => ['message' => 'Belum ada yang mendaftarkan e-Mail tersebut.']]);
        }

        public function checkPhoneNotExist(Request $request)
        {
          $ponsel = $request->ponsel;
          $exist = User::query()->where('ponsel', $ponsel)->first();
          if ($exist) {
            return response()->json(['valid' => false, 'data' => ['message' => 'Maaf ponsel tersebut sudah terdaftar sebelumnya.']]);
          }
          return response()->json(['valid' => true, 'data' => ['message' => 'Belum ada yang mendaftarkan ponsel tersebut.']]);
        }

        public function checkNikNotExist2018(Request $request)
        {
          $result = \DB::table('peserta_pra_pkt')
          ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
          ->where('peserta_pra_pkt.nik', $request->nik)
          ->where('terdaftar_pkt', 0)
          ->first();

          if($result) {
            return response()->json(
              [
                'valid' => false,
                'data' => ['message' => 'Maaf NIK tersebut sudah terdaftar di tahun 2018.']
                ]
              );
            }

            return response()->json(
              [
                'valid' => true,
                'data' => ['message' => 'Tidak terdaftar di tahun 2018']
                ]
              );
            }


            public function checkNIK(Request $request)
            {

              // cek profil peserta IS BLOCK
              $nikPeserta = ProfilPeserta::where('nik', $request->nik)->where('is_block', 1)->first();
              if (!empty($nikPeserta)) {
                return response()->json([
                  'valid' => false,
                  'data' => ['message' => "Maaf NIK tersebut sudah di nonaktifkan. SILAHKAN HUBUNGI PENDAMPING untuk registrasi JAKPRENEUR"]
                ]);
              }else{
                $nikOnUser = User::where('username', $request->nik)->first();
                if($nikOnUser) {
                  $cekSkpd = \DB::table('profil_peserta')->select(
                    'profil_peserta.nik',
                    'profil_peserta.nama',
                    'ref_skpd.nama as skpd',
                    'ref_skpd.id as id_skpd'
                    )
                    ->leftJoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                    ->where('profil_peserta.nik', $request->nik)
                    ->first();

                    if ($cekSkpd->skpd !== null) {
                      return response()->json([
                        'valid' => false,
                        'data' => ['message' => "Maaf NIK tersebut sudah terdaftar sebelumnya di SKPD '" . $cekSkpd->skpd . "'. Silahkan login dengan NIK tersebut."]
                      ]);
                    } else if ($cekSkpd->skpd === null) {
                      return response()->json([
                        'valid' => false,
                        'data' => ['message' => "Maaf NIK tersebut sudah terdaftar sebelumnya, namun belum memiliki SKPD. Silahkan login dengan NIK tersebut."]
                      ]);
                    }
                  } else {
                    return response()->json([
                      'valid' => true,
                      'data' => ['message' => 'Belum ada yang mendaftarkan NIK tersebut.']
                    ]);
                  }
                }
              }

              public function checkEmail(Request $request)
              {
                $validate = validate_email($request->email);
                $email = $validate['value'];

                if(!$validate['status']) {
                  return response()->json(['valid' => false, 'data' => ['message' => $validate['value']]]);
                }

                $exist = User::where('email', $email)->first();
                if ($exist) {
                  return response()->json(['valid' => false, 'data' => ['message' => 'Maaf e-mail tersebut sudah terdaftar sebelumnya.']]);
                }
                return response()->json(['valid' => true, 'data' => ['message' => 'Belum ada yang mendaftarkan e-Mail tersebut.']]);
              }

              public function checkPhone(Request $request)
              {
                $ponsel = $request->ponsel;
                $exist = User::where('ponsel', $ponsel)->first();
                if ($exist) {
                  return response()->json([
                    'valid' => false,
                    'data' => ['message' => 'Maaf ponsel tersebut sudah terdaftar sebelumnya.']
                  ]);
                }
                return response()->json([
                  'valid' => true,
                  'data' => ['message' => 'Belum ada yang mendaftarkan ponsel tersebut.']
                ]);
              }



              public function checkNikNotExist(Request $request)
              {
                $nik = $request->nik;
                $pra = PesertaPraPkt::where('nik', $nik)->first();

                $exist = User::where('username', $nik)->first();

                if ($exist) {
                  $cekSkpd = \DB::table('profil_peserta')
                  ->select(
                    'profil_peserta.nik',
                    'profil_peserta.nama',
                    'ref_skpd.nama as skpd',
                    'ref_skpd.id as id_skpd'
                    )
                    ->leftJoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                    ->where('profil_peserta.nik', $nik)->first();
                    if ($cekSkpd->skpd !== null) {
                      return response()->json(['valid' => false, 'data' => ['message' => "Maaf NIK tersebut sudah terdaftar sebelumnya di SKPD '" . $cekSkpd->skpd . "'. Silahkan login dengan NIK tersebut."]]);
                    } else if ($cekSkpd->skpd === null) {
                      return response()->json(['valid' => false, 'data' => ['message' => "Maaf NIK tersebut sudah terdaftar sebelumnya, namun belum memiliki SKPD. Silahkan login dengan NIK tersebut."]]);
                    }
                  }
                  else {
                    return response()->json(['valid' => true, 'data' => ['message' => 'Belum ada yang mendaftarkan NIK tersebut.']]);
                  }

                  // $exist = $this->registrasi->query()->whereNik($nik)->first();
                  // return response()->json(['valid' => $exist ? false : true, 'data' => ['message' => !$exist ? 'NIK tersebut tidak terdaftar di database pendaftaran' : 'Maaf NIK tersebut sudah digunakan untuk mendaftar sebelumnya.']]);
                }

                public function checkRecruitmentNikNotExist(Request $request)
                {
                  $nik = $request->nik;
                  $exist = User::where('username', $nik)->first();

                  if ($exist) {
                    return response()->json(['valid' => false, 'data' => ['message' => "Maaf NIK tersebut sudah terdaftar di Jakpreneur, silakan login atau jika lupa password silakan melakukan reset password."]]);
                  }
                  else {
                    return response()->json(['valid' => true, 'data' => ['message' => 'Belum ada yang mendaftarkan NIK tersebut.']]);
                  }
                }

                public function formatRequest($req)
                {
                  $tgl_lahir = \Carbon\Carbon::parse($req->tgl_lahir)->format('d/m/Y');

                  $result = [
                    "NIK" => $req->nik,
                    "NO_KK" => $req->kk,
                    "NAMA_LGKP" => $req->nama,
                    "TMPT_LHR" => $req->tempat_lahir,
                    "TGL_LHR" => $tgl_lahir,
                    "JENIS_KLMIN" => $req->jenis_kelamin == 1 ? 'Laki-Laki' : 'Perempuan',
                    "ALAMAT" => $req->alamat,
                    // "NO_RT" => $req->no_rt,
                    // "NO_RW" => $req->no_rw,
                    "NO_KEL" => $this->getIdName($req->kelurahan['id'], 0),
                    "NO_KEC" => $this->getIdName($req->kecamatan['id'], 1),
                    "NO_KAB" => $this->getIdName($req->kabupaten['id'], 2),
                    "NO_PROP" => $this->getIdName($req->provinsi['id'], 3),
                    "KEL_NAME" => $this->getIdName($req->kelurahan['id'], 0, false),
                    "KEC_NAME" => $this->getIdName($req->kecamatan['id'], 1, false),
                    "KAB_NAME" => $this->getIdName($req->kabupaten['id'], 2, false),
                    "PROP_NAME" => $this->getIdName($req->provinsi['id'], 3, false),
                    "STATUS_KAWIN" => $req->status_kawin['value'],
                    "JENIS_PKRJN" => $req->pekerjaan['nama'],
                    "user_id" => env('KEMENDAGRI_USERID'),
                    "password" => env('KEMENDAGRI_PASSWORD'),
                    "IP_USER" => getIp(),
                    "TRESHOLD" => env('KEMENDAGRI_TRESHOLD', "90")
                  ];
                  return json_encode($result);
                }

                public function getIdName($id, $target, $isId = true)
                {
                  $targets = ['kelurahan', 'kecamatan', 'kabupaten', 'provinsi'];
                  $query = \DB::table("ref_{$targets[$target]}")->where('id', $id)->first();
                  if($isId) {
                    $result = $target != 3 ? str_replace(trim($query->{"id_{$targets[$target+1]}_kemendagri"}), "", trim($query->id_kemendagri)) : $query->id_kemendagri;
                  }
                  else {
                    $result = $query->nama_kemendagri;
                  }
                  return $result;
                }

                public function errorDesc() {
                  return [
                    "NO_KK" => "Kartu Keluarga",
                    "NIK" => "NIK",
                    "TMPT_LHR" => "Tempat Lahir",
                    "TGL_LHR" => "Tanggal Lahir",
                    "NAMA_LGKP" => "Nama Lengkap",
                    "PROP_NAME" => "Provinsi",
                    "KAB_NAME" => "Kabupaten",
                    "KEC_NAME" => "Kecamatan",
                    "KEL_NAME" => "Kelurahan",
                    // "NO_RW" => "NO RW",
                    // "NO_RT" => "NO RT",
                    "ALAMAT" => "Alamat",
                    "JENIS_PKRJN" => "Jenis Pekerjaan",
                    "STATUS_KAWIN" => "Status Kawin",
                    "JENIS_KLMIN" => "Jenis Kelamin"
                  ];
                }

                public function checkNikDki(Request $request)
                {
                  $dataReq = $this->formatRequest($request);
                  $api = new KemendagriApi();
                  $res = $api->getAnggota($dataReq);
                  $exist = $res['status'];
                  $data = $res['data'];

                  //return $data->NAMA_LGKP;
                  if ($exist == 'success' && $data !== null) {
                    if(
                      get_numerics($data->NAMA_LGKP) === 100 &&
                      $data->NO_KK === 'Sesuai' &&
                      $data->TGL_LHR === 'Sesuai' &&
                      $data->KEC_NAME === 'Sesuai' &&
                      $data->KAB_NAME === 'Sesuai' &&
                      $data->KEL_NAME === 'Sesuai' &&
                      $data->PROP_NAME === 'Sesuai'
                      ) {
                        // age check
                        $tgl_lahir = \Carbon\Carbon::parse($request->tgl_lahir);
                        $age = $tgl_lahir->diffInYears(\Carbon\Carbon::now());
                        if ($age >= env('AGE_LIMIT', 15)) {
                          return response()->json([
                            'valid' => true,
                            'match' => true,
                            'data' => [
                              'message' => 'Benar NIK tersebut terdaftar di database Kependudukan.',
                              'data' => Crypt::encrypt($data),
                              'post' => Crypt::encrypt($dataReq)
                              ]
                            ]);
                          } else {
                            return response()->json([
                              'valid' => false,
                              'match' => true,
                              'data' => [
                                'message' => 'Terdaftar di database Kependudukan, Usia belum memenuhi syarat.',
                                'data' => Crypt::encrypt($data),
                                'post' => Crypt::encrypt($dataReq)
                                ]
                              ]);
                            }

                            return response()->json([
                              'valid' => true,
                              'match' => true,
                              'data' => [
                                'message' => 'Benar NIK tersebut terdaftar di database Kependudukan.',
                                'data' => Crypt::encrypt($data),
                                'post' => Crypt::encrypt($dataReq)
                                ]
                              ]);
                            }
                            else {
                              if ($data->NO_KK !== 'Sesuai') {
                                return response()->json([
                                  'valid' => true,
                                  'match' => false,
                                  'data' => [
                                    'message' => 'Benar NIK tersebut terdaftar di database Kependudukan. KK yang anda masukkan tidak cocok',
                                    'data' => null
                                    ]
                                  ]);
                                }

                                if (get_numerics($data->NAMA_LGKP) !== 100) {
                                  return response()->json([
                                    'valid' => true,
                                    'match' => false,
                                    'data' => [
                                      'message' => 'Nama anda masih belum sesuai dengan database di kependudukan',
                                      'data' => null
                                      ]
                                    ]);
                                  }

                                  $desc = $this->errorDesc();
                                  $except = ['NO_PROP', 'NO_KAB', 'NO_KEC', 'NO_KEL'];
                                  $arr = array_diff_key((array)$data, array_flip($except));
                                  $filter = array_filter($arr, function ($var) {
                                    return get_strings($var) == 'Tidak Sesuai';
                                  });
                                  ksort($filter);


                                  if(!empty($filter)) {
                                    $map = collect(array_keys($filter))->map(function ($key, $val) use ($desc) {
                                      return $desc[$key];
                                    });
                                  }
                                  $errMsg = !empty($filter) ? '<strong>'.implode(', ', $map->toArray()). '</strong>' : 'Data';
                                  return response()->json([
                                    'valid' => 'error',
                                    'data' => [
                                      'message' => "{$errMsg} tidak sesuai dengan data di database Kependudukan. Silakan cek kembali data yang telah anda masukkan!",
                                      'data' => NULL
                                      ]
                                    ]);
                                  }
                                }
                                else {
                                  return response()->json([
                                    'valid' => 'error',
                                    'data' => [
                                      'message' => $res['message'],
                                      'data' => NULL
                                      ]
                                    ]);
                                  }
                                  return response()->json([
                                    'valid' => true,
                                    'match' => true,
                                    'data' => [
                                      'message' => 'Benar NIK tersebut terdaftar di database Kependudukan.',
                                      'data' => '',
                                      ]
                                    ]);

                                    $exist = $this->registrasi->query()->whereNik($nik)->first();
                                    return response()->json(['valid' => $exist ? false : true, 'data' => ['message' => !$exist ? 'NIK tersebut tidak terdaftar di database pendaftaran' : 'Maaf NIK tersebut sudah digunakan untuk mendaftar sebelumnya.']]);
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
                                      'nik' => 'required|string|max:24',
                                      'kk' => 'required|string|max:24',
                                      // 'email' => 'required|string|email|max:191',
                                      'ponsel' => 'required|numeric'
                                      // 'g-recaptcha-response' => ['required', new CaptchaRule()],
                                    ]);
                                  }


                                  /**
                                  * The user has been registered.
                                  *
                                  * @param \Illuminate\Http\Request $request
                                  * @param mixed                    $user
                                  *
                                  * @return mixed
                                  */
                                  protected function registered(Request $request, $reg)
                                  {
                                    if ($reg) {
                                      return ['success' => $reg, 'message' => 'Terima kasih telah mendaftar di Program Jakpreneur.'];
                                    }
                                    return ['success' => $reg, 'message' => 'Maaf kami tidak bisa memproses data pendaftaran tersebut!'];
                                    // return redirect(home_route());
                                  }

                                  /**
                                  * Handle a registration request for the application.
                                  *
                                  * @param  \Illuminate\Http\Request  $request
                                  * @return \Illuminate\Http\Response
                                  */
                                  public function registerV2(Request $request)
                                  {
                                    $this->validator($request->all())->validate();

                                    $tgl_lahir = !empty($request->tgl_lahir) ? \Carbon\Carbon::parse($request->tgl_lahir) : null;
                                    if($tgl_lahir) {
                                      $age = $tgl_lahir->diffInYears(\Carbon\Carbon::now());
                                      if($age < env('AGE_LIMIT', 15)) {
                                        return ['success' => false, 'message' => 'Maaf kami tidak bisa memproses data pendaftaran tersebut!, Usia anda belum memenuhi syarat!'];
                                      }
                                    }
                                    $requestBeforeMerge = $request->all();
                                    $request->merge([
                                      'tgl_lahir' => $tgl_lahir,
                                      'nama' => strtoupper($request->nama),
                                      'agama' => $request->agama['value'],
                                      'status_kawin' => $request->status_kawin['value'],
                                      'status_keluarga' => $request->status_keluarga['value'],
                                      'pendidikan' => $request->pendidikan['value'],
                                      'email' => $request->email,

                                      'provinsi' => $request->provinsi['nama'],
                                      'kabupaten' => $request->kabupaten['nama'],
                                      'kecamatan' => $request->kecamatan['nama'],
                                      'kelurahan' => $request->kelurahan['nama'],
                                      'pekerjaan' => $request->pekerjaan['nama'],

                                      'info_jakpreneur' => $request->info_jakpreneur,
                                      'jenis_usaha' => json_encode($request->jenis_usaha),
                                      'skpd_pengampu' => $request->skpd_pengampu,
                                    ]);

                                    $kode = Skpd::where('id_induk', $request->skpd_pengampu)
                                    ->where('active', 1)
                                    ->first();

                                    if (!empty($kode)) {
                                      // set SKPD pengampu, ketika pilih kecamatan dan kabupaten/kota
                                      // $wilayahKotaUsaha = strtoupper($request->wilayah_pendamping['kabupaten']);
                                      $refKec = Kecamatan::where('id', $request->wilayah_pendamping['kecamatan']['id'])->first();
                                      if ($refKec->id_kabupaten_kemendagri == '3101') {
                                        $kabupatenId = '3106';
                                      }else{
                                        $kabupatenId = $refKec->id_kabupaten_kemendagri;
                                      }
                                      $kabId = $kabupatenId;
                                      $strKabId = substr($kabId, -1);
                                      $strKodeSkpd = substr($kode->kode, -2);

                                      $resultKode = substr($kode->kode, 0, 5).''.$strKabId.''.$strKodeSkpd;

                                      $skpdp = Skpd::where('kode', $resultKode)
                                      ->first();
                                      $skpdPengampuId = $skpdp->id;
                                    }else{
                                      $skpdPengampuId = $request->skpd_pengampu;
                                    }
                                    try{
                                      \DB::beginTransaction();
                                      //check duplikat
                                      $checkReg = PesertaRegistrasi::where('nik', $request->nik)->where('kk', $request->kk)->first();
                                      if(empty($checkReg)){
                                        $registrasi = new PesertaRegistrasi();
                                        $action = "create";
                                      }else{
                                        $action = "update";
                                        $registrasi = $checkReg;
                                      }

                                      $reg = $registrasi->$action([
                                        'nik' => $request->nik,
                                        'kk' => $request->kk,
                                        'email' => empty($request->email) ? $request->nik.'@jakpreneur.jakarta.go.id' : $request->email,
                                        'ponsel' => $request->ponsel,
                                        'ktp_jakarta' => $request->ktp_jakarta,
                                        'nama' => $request->nama,
                                        'alamat' => $request->alamat,
                                        'jenis_kelamin' => $request->jenis_kelamin,
                                        'tempat_lahir' => $request->tempat_lahir,
                                        'tgl_lahir' => $tgl_lahir,
                                        'agama' => $request->agama,
                                        'status_kawin' => $request->status_kawin,
                                        'status_keluarga' => $request->status_keluarga,
                                        'pendidikan' => $request->pendidikan,
                                        'pekerjaan' => $request->pekerjaan,
                                        'kewarganegaraan' => 'wni',
                                        'no_rt' => $request->no_rt,
                                        'no_rw' => $request->no_rw,
                                        'kelurahan' => $request->kelurahan,
                                        'kecamatan' => $request->kecamatan,
                                        'kabupaten' => $request->kabupaten,
                                        'provinsi' => $request->provinsi,
                                        'kode_pos' => $request->kode_pos,
                                        // 'disabilitas' => $request->disabilitas,
                                        'status_validasi' => 'accept',
                                        'tgl_validasi' => \Carbon\Carbon::now(),
                                        'respon_validasi' => 'accept',
                                        'catatan_validasi' => 'NIK terdaftar di data Dukcapil DKI Jakarta',
                                        'validated_by' => auth()->check() ? auth()->user()->username : 'SYSTEM',
                                        'domisili_ktp' => true,
                                        'skpd_id' => $skpdPengampuId,
                                      ]);

                                      $prapkt = PesertaPraPkt::where('nik', $request->nik)->first();
                                      if($prapkt) {
                                        $prapkt->update([
                                          'is_active' => 0,
                                          'keterangan' => 'SUDAH REGISTRASI ULANG'
                                        ]);
                                      }
                                      $idReg = 0;
                                      if($action == "create"){
                                        $idReg = $reg->id;
                                        if ($reg->ktp_jakarta) {
                                          //cek validasi via api dukcapil, dan menambahkan user baru jika valid dan notifikasi email ke user
                                          //create new request
                                          $postReq = new Request($requestBeforeMerge);
                                          $dki = $this->checkNikDki($postReq);
                                          $encrypt = Crypt::encrypt($dki);

                                          event(new PesertaRegistered($reg, $encrypt));
                                        } else {
                                          //cek validasi oleh kasatpel, dan notifikasi email ke user
                                          event(new PesertaRegistered($reg, null));
                                        }

                                      }else if($action == "update"){
                                        $idReg = $registrasi->id;
                                        if($registrasi->ktp_jakarta){
                                          //cek validasi via api dukcapil, dan menambahkan user baru jika valid dan notifikasi email ke user
                                          //create new request
                                          $postReq = new Request($requestBeforeMerge);
                                          $dki = $this->checkNikDki($postReq);
                                          $encrypt = Crypt::encrypt($dki);

                                          event(new PesertaRegistered($registrasi, $encrypt));
                                        } else {
                                          //cek validasi oleh kasatpel, dan notifikasi email ke user
                                          event(new PesertaRegistered($registrasi, null));
                                        }
                                      }
                                      //force update password peserta
                                      $user = User::where('username', $request->nik)->first();
                                      $user->password = bcrypt($request->password);
                                      $user->save();
                                      //update profil peserta
                                      $profil = ProfilPeserta::where('registrasi_id', $idReg)->first();
                                      $profil->skpd_id = $skpdPengampuId;
                                      $profil->is_have_usaha = $request->punyaUsaha;
                                      $profil->save();
                                      //Create Jenis Usaha
                                      UsersJenisUsaha::create([
                                        'user_id'           => $user->id,
                                        'jenis_usaha'       => $request->jenis_usaha,
                                      ]);
                                      /* map kelompok sasaran, jika is_have_usaha true, maka kelompok sasaran ProfilMeningkatkanUsaha::class
                                      jika is_have_usaha false, maka kelompok sasaran ProfilMulaiUsaha::class
                                      */
                                      $checkNik = PesertaPraPkt::where('nik', $request->nik)->where('terdaftar_pkt', 0)->first();
                                      $periode = $checkNik ? 2018 : date('Y');
                                      $class = "ProfilMeningkatkanUsaha";
                                      if($request->punyaUsaha){
                                        $profilClass = "\\App\\Models\\" .$class;
                                        $profilKS = new $profilClass();
                                        $profilKS->fill($request->all());
                                        $profilKS->created_at = date('Y-m-d H:i:s');
                                        $profilKS->updated_at = date('Y-m-d H:i:s');
                                        $profilKS->save();

                                        $pesertaKS = new PesertaKelompokSasaran();
                                        $pesertaKS->fill([
                                          'peserta_id' => $profil->id,
                                          'kelompok_sasaran_id' => 2,
                                          'periode' => $periode,
                                          'profil_id' => $profilKS->id,
                                          'profil_type' => get_class($profilKS),
                                          'created_at' => date('Y-m-d H:i:s'),
                                          'updated_at' => date('Y-m-d H:i:s'),
                                        ]);
                                        $pesertaKS->save();
                                      }else{
                                        $class = "ProfilMulaiUsaha";
                                        $profilClass = "\\App\\Models\\" .$class;
                                        $profilKS = new $profilClass();
                                        $profilKS->fill($request->all());
                                        $profilKS->created_at = date('Y-m-d H:i:s');
                                        $profilKS->updated_at = date('Y-m-d H:i:s');
                                        $profilKS->save();

                                        $pesertaKS = new PesertaKelompokSasaran();
                                        $pesertaKS->fill([
                                          'peserta_id' => $profil->id,
                                          'kelompok_sasaran_id' => 3,
                                          'periode' => $periode,
                                          'profil_id' => $profilKS->id,
                                          'profil_type' => get_class($profilKS),
                                          'created_at' => date('Y-m-d H:i:s'),
                                          'updated_at' => date('Y-m-d H:i:s')
                                        ]);
                                        $pesertaKS->save();
                                      }

                                      $tahapan1 = Tahapan::where('urutan',1)->first();
                                      $pesertaTahapan = PesertaTahapan::create([
                                        'peserta_id' => $profil->id,
                                        'peserta_kelompok_sasaran_id' => $pesertaKS->id,
                                        'tahapan_id' => $tahapan1 ? $tahapan1->id : 1,
                                        'active' => false,
                                        'status' => 'tervalidasi', //utk sop baru tahapan dianggap sudah tervalidasi
                                        'selesai' => true,  //true user menyatakan tahapan ini sudah selesai (active di set false)
                                      ]);

                                      if ($user) {
                                        $kecamatanId = $request->wilayah_pendamping['kecamatan']['id'];
                                        $lokasi = DB::table('ref_kecamatan')->where('id', $kecamatanId)->first();
                                        V2PilihWilayahPendamping::create([
                                          'user_id'      => $user->id,
                                          'kabupaten_id' => $lokasi->kabupaten_id,
                                          'kecamatan_id' => $kecamatanId,
                                          'created_at' => \Carbon\Carbon::now('Asia/Jakarta')
                                        ]);
                                      }

                                      \DB::commit();
                                      return $this->registered($request, $reg) ? : redirect($this->redirectPath());
                                    } catch (\Throwable $th) {
                                      \DB::rollBack();
                                      $message = $th->getMessage() . ' / ' . $th->getLine();
                                      Log::error("Error Registrasi:", ['NIK' => $request->nik, 'message'=>$message]);
                                      return response()->json([
                                        'status'     => false,
                                        'message'     => $message
                                      ], 500);
                                    }
                                  }


                                  public function register(Request $request)
                                  {
                                    $validate = validate_email($request->email);
                                    $email = $validate['value'];

                                    if (!$validate['status']) {
                                      return response()->json(['valid' => false, 'data' => ['message' => $validate['value']]]);
                                    }

                                    $this->validator($request->all())->validate();

                                    $tgl_lahir = !empty($request->tgl_lahir) ? \Carbon\Carbon::parse($request->tgl_lahir) : null;
                                    if($tgl_lahir) {
                                      $age = $tgl_lahir->diffInYears(\Carbon\Carbon::now());
                                      if($age < env('AGE_LIMIT', 15)) {
                                        return ['success' => false, 'message' => 'Maaf kami tidak bisa memproses data pendaftaran tersebut!, Usia anda belum memenuhi syarat!'];
                                      }
                                    }

                                    $request->merge([
                                      'tgl_lahir' => $tgl_lahir,
                                      'nama' => strtoupper($request->nama),
                                      'agama' => $request->agama['value'],
                                      'status_kawin' => $request->status_kawin['value'],
                                      'status_keluarga' => $request->status_keluarga['value'],
                                      'pendidikan' => $request->pendidikan['value'],
                                      'email' => $email,

                                      'provinsi' => $request->provinsi['nama'],
                                      'kabupaten' => $request->kabupaten['nama'],
                                      'kecamatan' => $request->kecamatan['nama'],
                                      'kelurahan' => $request->kelurahan['nama'],
                                      'pekerjaan' => $request->pekerjaan['nama'],
                                    ]);

                                    $reg = $this->registrasi->register($request->all());

                                    return $this->registered($request, $reg) ? : redirect($this->redirectPath());
                                  }

                                  public function registrasiSeleksiPendamping($seleksi, Request $request)
                                  {
                                    $this->validator($request->all())->validate();
                                    $seleksi = RekrutmenSeleksi::findBySlug($seleksi);
                                    $validate = validate_email($request->email);
                                    $email = $validate['value'];
                                    if (!$seleksi) abort(403, 'Data Seleksi yang anda maksud tidak tersedia!');

                                    $tgl_lahir = !empty($request->tgl_lahir) ? \Carbon\Carbon::parse($request->tgl_lahir) : null;
                                    $request->merge(['tgl_lahir' => $tgl_lahir]);

                                    $request->merge([
                                      'tgl_lahir' => $tgl_lahir,
                                      'nama' => strtoupper($request->nama),
                                      'agama' => $request->agama['value'],
                                      'status_kawin' => $request->status_kawin['value'],
                                      'status_keluarga' => $request->status_keluarga['value'],
                                      'pendidikan' => $request->pendidikan['value'],
                                      'email' => $email,

                                      'provinsi' => $request->provinsi['nama'],
                                      'kabupaten' => $request->kabupaten['nama'],
                                      'kecamatan' => $request->kecamatan['nama'],
                                      'kelurahan' => $request->kelurahan['nama'],
                                      'pekerjaan' => $request->pekerjaan['nama'],
                                    ]);

                                    $reg = $this->registrasi->registrasiSeleksi($seleksi, $request->input());

                                    return $reg ? $this->redirectResponse($request, 'Akun Anda berhasil dibuat!', 'success', $reg)
                                    : $this->redirectResponse($request, 'Registrasi Partisipan Seleksi pendamping tidak bisa diinput!', 'warning', $reg);
                                  }

                                  /**
                                  * @param User    $user
                                  * @param Request $request
                                  *
                                  * @return mixed
                                  */
                                  public function destroy(PesertaRegistrasi $registrasi, Request $request)
                                  {
                                    $this->authorize('Manage User') || $this->authorize('Manage Peserta SKPD');

                                    $this->registrasi->destroy($registrasi);

                                    return $this->redirectResponse($request, 'Registrasi Peserta telah dihapus!');
                                  }

                                  /**
                                  * @param User $user
                                  *
                                  * @return mixed
                                  */
                                  // public function proses(PesertaRegistrasi $registrasi)
                                  // {
                                    //   $this->authorize('Manage User') || $this->authorize('Manage Peserta SKPD');

                                    //   return $this->registrasi->proses($registrasi);
                                    // }

                                    /**
                                    * @param \Illuminate\Http\Request $request
                                    *
                                    * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
                                    */
                                    public function batchAction(Request $request)
                                    {
                                      $action = $request->get('action');
                                      $ids = $request->get('ids');

                                      switch ($action) {
                                        case 'destroy':
                                          $this->authorize('Manage User') || $this->authorize('Manage Peserta SKPD');

                                          $this->registrasi->batchDestroy($ids);

                                          return $this->redirectResponse($request, __('alerts.backend.users.bulk_destroyed'));
                                          break;
                                          case 'proses':
                                            $this->authorize('Manage User') || $this->authorize('Manage Peserta SKPD');

                                            $this->registrasi->batchProcess($ids);

                                            return $this->redirectResponse($request, 'Bulk Process Registrasi Peserta Done.');
                                            break;
                                          }

                                          return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
                                        }
                                      }
