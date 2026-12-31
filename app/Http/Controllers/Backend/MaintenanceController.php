<?php

namespace App\Http\Controllers\Backend;

use App\Models\V2\JenisUsahaKbli;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\User;
use App\Models\V2PilihWilayahPendamping;
use App\Models\ProfilKasatpel;
use App\Models\PesertaKelompokSasaran;
use App\Models\ProfilPendamping;
use App\Models\ProfilPeserta;
use App\Models\Kecamatan;
use App\Models\Skpd;
use App\Models\ClickOTP;
use App\Models\V2\ProfilUsaha;
use App\Models\PengajuanPindahSkpd;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

use App\Exports\GetSkpdExport;
use Maatwebsite\Excel\Facades\Excel;

use App\Http\Resources\KasatpelIndexResource;
use Carbon\Carbon;
use DB;

class MaintenanceController extends Controller
{

  /**
  * Get a validator for an incoming registration request.
  *
  * @param array $data
  *
  * @return \Illuminate\Contracts\Validation\Validator
  */

  //function for maintenance sistem bugs
  public function updatePendamping(Request $request){
    if (!empty($request)) {
      $profilePendamping = ProfilPendamping::where('idphl', $request->idphl)
      ->where('active', true)
      ->latest()
      ->first();

      $peserta = ProfilPeserta::join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=','profil_peserta.id')
      ->where('profil_peserta.nik', $request->nik)
      ->first();

      if (!empty($peserta)) {
        $kelompokSasaran = PesertaKelompokSasaran::where('peserta_id', $peserta->peserta_id)->first();
        $kelompokSasaran->pendamping_id = $profilePendamping->id;
        $kelompokSasaran->kasatpel_id = $profilePendamping->kasatpel_id;
        $kelompokSasaran->active = 1;
        $kelompokSasaran->save();
        return response()->json([
          'type' => 'success',
          'message' => 'update pendamping sukses',
          'status' => true
        ]);
      }else{
        return response()->json([
          'status' => false,
          'nik_peserta' => $request->nik,
          'nama_pendamping' => !empty($profilePendamping) ? $profilePendamping->nama : '',
          'idphl' => !empty($profilePendamping) ? $profilePendamping->idphl : '',
          'message' => 'nik peserta / idhpl pendamping tidak diketahui'
        ]);
      }

    }else{
      return response()->json([
        'status' => false,
        'message' => 'anda belum request idphl dan nik'
      ]);
    }


  }

  public function updateWilayahPendamping(Request $request){
    $user = User::where('username', $request->nik)->first();
    $kasatpel = ProfilKasatpel::where('nrk', $request->nrk)
    ->where('kecamatan_id', '!=', null)
    ->first();
    if (!empty($kasatpel)) {
      $kec = explode(",", $kasatpel->kecamatan_id);
      $kecamatan = Kecamatan::where('id', $kec[0])->first();
      $wilayah = V2PilihWilayahPendamping::firstOrNew(
        [
          'user_id' => $user->id
          ]
        );

        $wilayah->user_id = $user->id;
        $wilayah->kabupaten_id = $kecamatan->kabupaten_id;
        $wilayah->kecamatan_id = $kecamatan->id;
        $wilayah->save();

        return response()->json([
          'status' => true,
          'type' => 'success',
          'message' => 'updated has been successfully',
        ], 201);
      }else{
        return response()->json([
          'status' => false,
          'type' => 'error',
          'message' => 'kasatpel tidak di memiliki kecamatan',
        ], 402);
      }

    }

    public function updateGantiSKpd(Request $request){
      $reqNik = $request->nik;
      $reqSkpd = $request->skpd_baru;

      $skpd = Skpd::where('id', $reqSkpd)->where('active', true)->first();

      // update ke skpd id di table peserta
      $peserta = ProfilPeserta::where('nik', $reqNik)->first();
      $peserta->skpd_id = $skpd->id;
      $peserta->save();

      //update juga log skpd nya
      $logSkpd = PengajuanPindahSkpd::where('peserta_id', $peserta->id)->first();
      if (!empty($logSkpd)) {
        $logSkpd->skpd_baru = $request->skpd_baru;
        $logSkpd->save();
      }

      $sasaran = PesertaKelompokSasaran::where('peserta_id', $peserta->id)->first();
      $sasaran->pendamping_id = NULL;
      $sasaran->save();

      $user = User::where('profil_id', $peserta->id)->first();
      // // update pilih wilayah pendamping
      // $updateOrNew = V2PilihWilayahPendamping::firstOrNew([
        //   'user_id' => $user->id
        // ]);
        // $updateOrNew->user_id = $user->id;
        // $updateOrNew->kecamatan_id = $request->kecamatan['id'];
        // $updateOrNew->kabupaten_id = $request->wilayah_pendamping['kabupaten_id'];
        // $updateOrNew->save();

        $profilUsaha = ProfilUsaha::where('user_id', $user->id)->get();
        // cek dulu nya. apakah doi punya banyak usaha, kalo banyak update flag verifikasi dan activenya
        $countUsaha = count($profilUsaha);
        if ($countUsaha > 0) {
          // update user profil usaha
          foreach ($profilUsaha as $value) {
            ProfilUsaha::where('user_id', $user->id)->update([
              'verifikasi' => NULL,
              'active' => 0,
            ]);
          }
          // updated lagi yg pertamanya
          $updated2 = ProfilUsaha::where('user_id', $user->id)->first();
          $updated2->jenis_usaha = $request->jenis_usaha2['jenis_usaha'];
          $updated2->verifikasi = NULL;
          $updated2->active = 1;
          $updated2->save();
        }


        return response()->json([
          'status' => true,
          'type' => 'success',
          'message' => 'updated ganti skpd has been successfully'
        ], 201);

      }


      public function search(Request $request)
      {

        $bulan = $request->bulan;

        if ($request->get('exportData')) {

          $query = ClickOTP::query()
          ->select([
            'user_click_otp.id',
            'user_click_otp.nik',
            'user_click_otp.ponsel',
            'user_click_otp.type',
            'user_click_otp.date_click',
          ]);

          $query = $query->groupBy([
            'user_click_otp.id',
            'user_click_otp.nik',
            'user_click_otp.ponsel',
            'user_click_otp.type',
            'user_click_otp.date_click',
          ]);

          $requestSearchQuery = new RequestSearchQuery($request, $query, [
            'user_click_otp.id',
            'user_click_otp.nik',
            'user_click_otp.ponsel',
            'user_click_otp.type',
            'user_click_otp.date_click',
          ]);

          $map = $query->get()->map(function ($row, $no) {
            return [
              'no' => $no+1,
              'nik' => "" . $row->nik . " ",
              'ponsel' => $row->ponsel . " ",
              'type' => $row->type,
              'date_click' => $row->date_click,
            ];
          });

          return $requestSearchQuery->fastExport($map, 'otp_click_pkt');

        }

        $query = ClickOTP::query()
        ->select([
          'id',
          'nik',
          'ponsel',
          'type',
          'created_at',
        ]);

        if ($bulan != 'all') {
          $query = $query->whereMonth('created_at', '=', $bulan);
        }

        $requestSearchQuery = new RequestSearchQuery($request, $query, [
          'nik',
          'ponsel',
          'type',
          'created_at',
        ]);

        return $requestSearchQuery->result([
          'nik',
          'ponsel',
          'type',
          'created_at',
        ]);
      }

      public function counting(Request $request){
        $bulan = $request->bulan;
        if ($bulan == 'all') {
          $data = ClickOTP::get();
        }else{
          $data = ClickOTP::whereMonth('created_at', '=', $bulan)->get();
        }
        $reaktivasi = $data->where('type', 'reaktivasi')->sum('number');
        $pendaftaran = $data->where('type', 'pendaftaran')->sum('number');
        $all = $reaktivasi + $pendaftaran;
        // $data = ClickOTP::where('date_click',  $request->start_date)->get();
        $count = [
          'all' => $all,
          'reaktivasi' => $reaktivasi,
          'registrasi' => $pendaftaran,
        ];

        return response()->json([
          'data' => $count,
          'type' => 'success'
        ]);
        // $count = $data
      }


      public function kodeKbli(Request $request){
        $data = ProfilUsaha::limit(10)
        ->where('kode_kbli', null)
        ->get();

        $datas = $data->map(function ($item) {
          $jenis = JenisUsahaKbli::where(COMPARE_STRING_JWS('jenis_usaha', $item->jenis_usaha, 93))->first();
          return [
            'kbli_id' => !empty($jenis) ? $jenis->id : 0,
            'kbli_kode' => !empty($jenis) ? $jenis->kode_kbli : 0,
            'kbli_nama' => !empty($jenis) ? $jenis->jenis_usaha : null,
            'profil_usaha_nama' => $item->jenis_usaha,
            'profil_usaha_id' => $item->id
          ];

          // update ke ProfilUsaha
          // $update = ProfilUsaha::where('id', $item->id)->where('jenis_usaha', $item->jenis_usaha)->first();
          // if (!empty($jenis)) {
          //   $update->id_kbli = $jenis->id;
          //   $update->kode_kbli = $jenis->kode_kbli;
          // }else{
          //   $update->id_kbli = 0;
          //   $update->kode_kbli = 0;
          // }
          // $update->save();

        });

        return response()->json([
          'data' => $datas,
          'count' => count($datas),
          'message' => 'sukses',
        ]);

      }




      // public function getSkpd(Request $request){
        //   $dataAwal = DB::table('profil_peserta')
        //   ->select(
          //     'profil_peserta.nik', 'profil_peserta.nama',
          //     'ref_skpd.id as skpd_id',
          //     'pilih_wilayah_pendamping.kecamatan_id as kecamatan_id',
          //     'pilih_wilayah_pendamping.kabupaten_id as kabupaten_id',
          //     'ref_kabupaten.nama as kabupaten'
          //     )
          //   ->where('profil_peserta.skpd_id', 894)
          //   ->where('users.active', 1)
          //   // 894
          //   ->join('users', 'users.profil_id', '=', 'profil_peserta.id')
          //   ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
          //   ->join('pilih_wilayah_pendamping', 'pilih_wilayah_pendamping.user_id', '=', 'users.id')
          //   ->join('ref_kabupaten', 'ref_kabupaten.id', '=', 'pilih_wilayah_pendamping.kabupaten_id')
          //   // ->limit(10)
          //  // dd(getQueries($dataAwal));
          //   ->get();

          //   // return count($dataAwal);
          //   // die();

          //   $data = $dataAwal->map(function ($q) {
            //     switch (strtoupper($q->kabupaten)) {
              //       case "JAKARTA SELATAN":
                //         $alias = "JAKSEL";
                //         break;
                //       case "JAKARTA TIMUR":
                  //         $alias = "JAKTIM";
                  //         break;
                  //       case "JAKARTA BARAT":
                    //         $alias = "JAKBAR";
                    //         break;
                    //       case "JAKARTA UTARA":
                      //         $alias = "JAKUT";
                      //         break;
                      //       case "JAKARTA UTARA":
                        //         $alias = "JAKUT";
                        //         break;
                        //       case "ADM. KEPULAUAN SERIBU":
                          //         $alias = "ADM. KEPULAUAN SERIBU";
                          //         break;
                          //         default:
                          //         $alias = '';
                          //     }

                          //       $skpd = Skpd::where('nama', 'SUKU DINAS PERINDUSTRIAN, PERDAGANGAN, KOPERASI, USAHA KECIL DAN MENENGAH KAB. '.$alias. '')->first();
                          //       // return $alias;
                          //       // die();
                          //       return [
                            //         "nik" => $q->nik,
                            //         "nama" => $q->nama,
                            //         "skpd_lama" => $q->skpd_id,
                            //         "kecamatan_id" => $q->kecamatan_id,
                            //         "kabupaten_id" => $q->kabupaten_id,
                            //         "kabupaten" => $q->kabupaten,
                            //         "skpd_baru" => !empty($skpd->id) ? $skpd->id : $q->skpd_id,
                            //         "skpd_baru_nama" => !empty($skpd->nama) ? $skpd->nama : '',
                            //       ];
                            //       // $profil = ProfilPeserta::where('nik', $q->nik)->first();
                            //       // $profil->skpd_id = !empty($skpd->id) ? $skpd->id : $q->skpd_id;
                            //       // $profil->save();
                            //   });

                            //   return response()->json([
                              //     'type' => 'success',
                              //     'message' => 'update sukes ' . count($dataAwal) . ' data'
                              //   ]);

                              // }



                            }
