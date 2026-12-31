<?php

namespace App\Http\Controllers\Backend;

use App\Http\Resources\UserQrisResource;
use App\Models\PesertaEvent;
use Hashids\Hashids;
use App\Models\QrisTransaction;
use App\Models\ProfilPeserta;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\UsersQris;
use App\Models\Events;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Utils\RequestSearchQueryOracle;
use App\Http\Resources\DashboardKDetailsEventQrisResource;

class DashboardQrisController extends BackendController
{
  public function statistikTotalQris(Request $request, $kode_skpd = ''){
    $date = Carbon::now();
    $tahun = $request->tahun;
    $profil = auth()->user()->profil;
    $skpd = optional(auth()->user()->profil)->skpd;
    if ($skpd) {
      $kode_skpd = $skpd->kode;
    }

    $query = QrisTransaction::select([
      DB::raw('COUNT(qris_transaction.trx_id) as jumlah')
      ])
      ->join('pra_users_qris','pra_users_qris.identification_number','=','qris_transaction.owner_nik')
      ->leftjoin('profil_peserta', 'qris_transaction.owner_nik','=','profil_peserta.nik')
      ->leftjoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
      ->leftjoin('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id');

      if (!empty($kode_skpd)) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
        }
      }

      if (auth()->user()->isKasatpel()) {
        $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
      }

      if ($tahun != 'all') {
        $query = $query->where(\DB::raw("TO_CHAR(qris_transaction.trx_time, 'YYYY')"), $tahun);
      }
      // dd(getQueries($query));
      $query = $query->first();
      //return $query->jumlah;
      $data = [
        "total_qris" => (int) $query->jumlah,
      ];
      return response()->json($data);

    }

    public function listStatistikTotalPesertaQris(Request $request, $kode_skpd = ''){
      // dd($request);exit;
      $profil = auth()->user()->profil;
      $skpd = optional(auth()->user()->profil)->skpd;
      if ($skpd) {
        $kode_skpd = $skpd->kode;
      }
      $report_name = 'export-active-merchant-qris';
      if($request->exportData == 'true'){

        $hashids = new Hashids(base64_encode(config('app.name')), 5);
        $decode = $hashids->decodeHex($request->params);
        $params = collect(json_decode(pack("H*", $decode)));

        $query = QrisTransaction::select([
          DB::raw('DISTINCT(qris_transaction.merchant_name) as nama_merchant'),
          'profil_peserta.nama as owner_name',
          'profil_peserta.nik as owner_nik',
          DB::raw('COUNT(qris_transaction.id) as jml_transaksi'),
          DB::raw('SUM(qris_transaction.trx_amount) as total_value')
          ])

          ->join('profil_peserta', 'profil_peserta.nik', '=', 'qris_transaction.owner_nik')
          ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
          ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
          ->join('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id');

          if (!empty($kode_skpd)) {
            $skpd_ids = $this->mappingSkpd($kode_skpd);
            if (!auth()->user()->isAdminUmkm()) {
              $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
            }
          }

          if (auth()->user()->isKasatpel()) {
            $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
          }

          /*
          $query = $query->groupBy('qris_transaction.owner_nik','profil_peserta.nama','profil_peserta.email')
          ->orderBy(
            DB::raw('COUNT(qris_transaction.id) ')
          );
          */
          $query = $query->groupBy('qris_transaction.merchant_name','profil_peserta.nama','profil_peserta.nik');

          $qry1 = DB::table( DB::raw("({$query->toSql()}) ") )
          ->mergeBindings($query->getQuery()) // you need to get underlying Query Builder
          ->where('jml_transaksi','>=','5')
          ->orderBy('jml_transaksi','DESC');

          $mapping = $qry1->get()->map(function ($row) {
            return [
              'Nama Merchant' => $row->nama_merchant,
              'Nama Owner' => $row->owner_name,
              'NIK Owner' => $row->owner_nik,
              'Jumlah Transaksi' => $row->jml_transaksi,
              'Total Value' => number_format($row->total_value,0),
            ];

          });

          return $this->exportExcel(
            $mapping, $report_name
          );

        }else{

          $query = QrisTransaction::select([
            DB::raw('DISTINCT(qris_transaction.merchant_name) as nama_merchant'),
            'profil_peserta.nama as owner_name',
            'profil_peserta.nik as owner_nik',
            DB::raw('COUNT(qris_transaction.id) as jml_transaksi'),
            DB::raw('SUM(qris_transaction.trx_amount) as total_value')
            ])

            ->join('profil_peserta', 'profil_peserta.nik', '=', 'qris_transaction.owner_nik')
            ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
            ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
            ->join('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id');

            if (!empty($kode_skpd)) {
              $skpd_ids = $this->mappingSkpd($kode_skpd);
              if (!auth()->user()->isAdminUmkm()) {
                $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
              }
            }

            if (auth()->user()->isKasatpel()) {
              $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
            }

          }

          $query = $query->groupBy('qris_transaction.merchant_name','profil_peserta.nama','profil_peserta.nik');

          $qry1 = DB::table( DB::raw("({$query->toSql()}) ") )
          ->mergeBindings($query->getQuery()) // you need to get underlying Query Builder
          ->where('jml_transaksi','>=','5')
          ->orderBy('jml_transaksi','DESC');


          //number_format($row->nominal_trans,2),

          $mapping = $qry1->get()->map(function ($row) {
            return [
              'Nama Merchant' => $row->nama_merchant,
              'Nama Owner' => $row->owner_name,
              'NIK Owner' => $row->owner_nik,
              'Jumlah Transaksi' => $row->jml_transaksi,
              'Total Value' => number_format($row->total_value,0),
            ];

          });


          $requestSearchQuery = new RequestSearchQueryOracle($request, $qry1, [
            'nama_merchant',
            'owner_name',
          ]);

          $data = $requestSearchQuery->result([
            'nama_merchant',
            'owner_name',
          ]);

          //  dd($data);

          return $data;
          //  return UserQrisResource::collection($data);

        }

    public function listStatistikTotalPesertaQris1(Request $request, $kode_skpd = ''){

      $profil = auth()->user()->profil;
      $skpd = optional(auth()->user()->profil)->skpd;
      if ($skpd) {
        $kode_skpd = $skpd->kode;
      }
      $report_name = 'export-dashboard-qris';
      if($request->exportData == 'true'){

        $hashids = new Hashids(base64_encode(config('app.name')), 5);
        $decode = $hashids->decodeHex($request->params);
        $params = collect(json_decode(pack("H*", $decode)));

        $query = UsersQris::select([
          DB::raw('DISTINCT(users_qris.identification_number) as NIK'),
          'profil_peserta.nama as nama_lengkap',
          'profil_peserta.ponsel',
          'profil_peserta.email',
          DB::raw("(
            SELECT
            LISTAGG ( REF_JENIS_USAHA.NAMA, ',' ) within GROUP ( ORDER BY PESERTA_PROFIL_USAHA.ID )
            FROM
            PESERTA_PROFIL_USAHA
            INNER JOIN REF_JENIS_USAHA ON REF_JENIS_USAHA.ID = PESERTA_PROFIL_USAHA.JENIS_USAHA
            WHERE
            PESERTA_PROFIL_USAHA.PESERTA_ID = profil_peserta.id )AS jenis_usaha1"),
            DB::raw("(
              SELECT
              LISTAGG ( USERS_PROFIL_USAHA.JENIS_USAHA, ',' ) WITHIN GROUP ( ORDER BY USERS_PROFIL_USAHA.JENIS_USAHA )
              FROM
              USERS_PROFIL_USAHA
              WHERE
              USERS_PROFIL_USAHA.USER_ID = profil_peserta.ID
              ) AS jenis_usaha2")
              ])
              ->leftjoin('users', 'users.id', '=', 'users_qris.user_id')
              ->leftjoin('profil_peserta', 'profil_peserta.id', '=', 'users.profil_id')
              ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
              ->leftjoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
              ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id');
              // $query = $query->where('profil_peserta.active', 1);
              $query = $query->where('users_qris.verified',1);

              if (!empty($kode_skpd)) {
                $skpd_ids = $this->mappingSkpd($kode_skpd);
                if (!auth()->user()->isAdminUmkm()) {
                  $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                }
              }

              if (auth()->user()->isKasatpel()) {
                $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
              }

              $query = $query->orderBy('users_qris.identification_number');


              $mapping = $query->get()->map(function ($row) {
                return [
                  'NIK' => $row->nik,
                  'Nama Lengkap' => $row->nama_lengkap,
                  'Email' => $row->email,
                  'Ponsel' => $row->ponsel,
                  'Jenis Usaha' => $row->jenis_usaha1.' '.$row->jenis_usaha2,
                ];

              });

              return $this->exportExcel(
                $mapping, $report_name
              );

            }else{

              $query = UsersQris::select([
                DB::raw('DISTINCT(users_qris.identification_number) as NIK'),
                'profil_peserta.nama',
                'profil_peserta.ponsel',
                'profil_peserta.email',

                ])
                ->leftjoin('users', 'users.id', '=', 'users_qris.user_id')
                ->leftjoin('profil_peserta', 'profil_peserta.id', '=', 'users.profil_id')
                ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                ->leftjoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id');


                // $query = $query->where('profil_peserta.active', 1);
                $query = $query->where('users_qris.verified',1);

                if (!empty($kode_skpd)) {
                  $skpd_ids = $this->mappingSkpd($kode_skpd);
                  if (!auth()->user()->isAdminUmkm()) {
                    $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                  }
                }

                if (auth()->user()->isKasatpel()) {
                  $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                }

              }
              // dd(getQueries($query));
              $query = $query->orderBy('users_qris.identification_number');
              //  dd(getQueries($query));

              $mapping = $query->get()->map(function ($row) {
                return [
                  'NIK' => $row->nik,
                  'Nama Lengkap' => $row->nama_lengkap,
                  'Email' => $row->email,
                  'Ponsel' => $row->ponsel,
                  'Jenis Usaha' => $row->jenis_usaha1.' '.$row->jenis_usaha,
                ];

              });


              $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
                'users_qris.nik',
                'profil_peserta.nama',
              ]);

              $data = $requestSearchQuery->result([
                'users_qris.nik',
                'profil_peserta.nama',
              ]);

              return $data;
              //  return UserQrisResource::collection($data);

            }

            public function listActiveUserQris(Request $request, $kode_skpd = ''){
              // dd($request);exit;
              $profil = auth()->user()->profil;
              $skpd = optional(auth()->user()->profil)->skpd;
              if ($skpd) {
                $kode_skpd = $skpd->kode;
              }
              $report_name = 'export-active-user-qris';
              if($request->exportData == 'true'){

                $hashids = new Hashids(base64_encode(config('app.name')), 5);
                $decode = $hashids->decodeHex($request->params);
                $params = collect(json_decode(pack("H*", $decode)));

                $query = QrisTransaction::select([
                  'qris_transaction.owner_nik',
                  'qris_transaction.merchant_name',
                  'profil_peserta.nama',
                  'profil_peserta.email',
                  DB::raw('COUNT(qris_transaction.id) as jml_transaksi'),
                  DB::raw('SUM(qris_transaction.trx_amount) as total_value')
                  ])

                  ->join('profil_peserta', 'profil_peserta.nik', '=', 'qris_transaction.owner_nik')
                  ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                  ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                  ->join('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id');

                  if (!empty($kode_skpd)) {
                    $skpd_ids = $this->mappingSkpd($kode_skpd);
                    if (!auth()->user()->isAdminUmkm()) {
                      $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                    }
                  }

                  if (auth()->user()->isKasatpel()) {
                    $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                  }

                  /*
                  $query = $query->groupBy('qris_transaction.owner_nik','profil_peserta.nama','profil_peserta.email')
                  ->orderBy(
                    DB::raw('COUNT(qris_transaction.id) ')
                  );
                  */
                  $query = $query->groupBy(
                    'qris_transaction.owner_nik',
                    'profil_peserta.nama',
                    'qris_transaction.merchant_name',
                    'profil_peserta.email'
                  );

                  $qry1 = DB::table( DB::raw("({$query->toSql()}) ") )
                  ->mergeBindings($query->getQuery()) // you need to get underlying Query Builder
                  ->where('jml_transaksi','>=','5')
                  ->orderBy('jml_transaksi','DESC');

                  $mapping = $qry1->get()->map(function ($row) {
                    return [
                      'NIK' => $row->owner_nik,
                      'Nama Lengkap' => $row->nama,
                      'Email' => $row->email,
                      'Merchant' => $row->merchant_name,
                      'Jumlah Transaksi' => $row->jml_transaksi,
                      'Total Value' => number_format($row->total_value,0),
                    ];

                  });

                  return $this->exportExcel(
                    $mapping, $report_name
                  );

                }else{

                  $query = QrisTransaction::select([
                    'qris_transaction.owner_nik',
                    'profil_peserta.nama',
                    'profil_peserta.email',
                    DB::raw('COUNT(qris_transaction.id) as jml_transaksi'),
                    DB::raw('SUM(qris_transaction.trx_amount) as total_value')
                    ])
                    ->leftjoin('profil_peserta', 'profil_peserta.nik', '=', 'qris_transaction.owner_nik')
                    ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                    ->leftjoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                    ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id');

                    if (!empty($kode_skpd)) {
                      $skpd_ids = $this->mappingSkpd($kode_skpd);
                      if (!auth()->user()->isAdminUmkm()) {
                        $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                      }
                    }

                    if (auth()->user()->isKasatpel()) {
                      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                    }

                  }

                  $query = $query->groupBy('qris_transaction.owner_nik','profil_peserta.nama','profil_peserta.email');

                  $qry1 = DB::table( DB::raw("({$query->toSql()}) ") )
                  ->mergeBindings($query->getQuery()) // you need to get underlying Query Builder
                  ->where('jml_transaksi','>=','5')
                  ->orderBy('jml_transaksi','DESC');


                  //number_format($row->nominal_trans,2),

                  $mapping = $qry1->get()->map(function ($row) {
                    return [
                      'NIK' => $row->owner_nik,
                      'Nama Lengkap' => $row->nama,
                      'Email' => $row->email,
                      'Jumlah Transaksi' => $row->jml_transaksi,
                      'Total Value' => number_format($row->total_value,0),
                    ];

                  });


                  $requestSearchQuery = new RequestSearchQueryOracle($request, $qry1, [
                    'owner_nik',
                    'nama',
                  ]);

                  $data = $requestSearchQuery->result([
                    'owner_nik',
                    'nama',
                  ]);

                  //  dd($data);

                  return $data;
                  //  return UserQrisResource::collection($data);

                }

                public function statistikTotalPesertaQris(Request $request, $kode_skpd = ''){
                  $tahun = $request->tahun;
                  $profil = auth()->user()->profil;
                  $skpd = optional(auth()->user()->profil)->skpd;
                  if ($skpd) {
                    $kode_skpd = $skpd->kode;
                  }

                  $query = UsersQris::select([
                    DB::raw('COUNT(IDENTIFICATION_NUMBER) as jumlah')
                    ])
                    ->join('profil_peserta', 'profil_peserta.nik', '=', 'users_qris.IDENTIFICATION_NUMBER')
                    ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                    ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                    ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                    ->where('users_qris.verified',1);

                    if (!empty($kode_skpd)) {
                      $skpd_ids = $this->mappingSkpd($kode_skpd);
                      if (!auth()->user()->isAdminUmkm()) {
                        $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                      }
                    }

                    if (auth()->user()->isKasatpel()) {
                      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                    }

                    if ($tahun != 'all') {
                      $query = $query->where(\DB::raw("TO_CHAR(users_qris.created_at, 'YYYY')"), $tahun);
                    }
                    //  dd(getQueries($query));
                    $query = $query->first();

                    $data = [
                      "total_peserta_qris" => (int) $query->jumlah,
                    ];
                    return response()->json($data);
                  }


                  // total peserta qris - pra / data netzme
                  public function statistikTotalPesertaQrisPra(Request $request, $kode_skpd = ''){
                    $tahun = $request->tahun;
                    $profil = auth()->user()->profil;
                    $skpd = optional(auth()->user()->profil)->skpd;
                    if ($skpd) {
                      $kode_skpd = $skpd->kode;
                    }

                    $query = DB::table('pra_users_qris')
                    ->select([
                      DB::raw('count(pra_users_qris.IDENTIFICATION_NUMBER) as jumlah')
                      ])
                      // ->join('profil_peserta', 'profil_peserta.nik', '=', 'pra_users_qris.IDENTIFICATION_NUMBER')
                      // ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                      // ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                      // ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                      ;
                      // ->where('users_qris.verified',1);

                      // if (!empty($kode_skpd)) {
                        //   $skpd_ids = $this->mappingSkpd($kode_skpd);
                        //   if (!auth()->user()->isAdminUmkm()) {
                          //     $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                          //   }
                          // }

                          // if (auth()->user()->isKasatpel()) {
                            //   $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                            // }

                            if ($tahun != 'all') {
                              $query = $query->where(\DB::raw("TO_CHAR(pra_users_qris.created_at, 'YYYY')"), $tahun);
                            }

                            $query = $query
                            ->first();

                            $data = [
                              "total_peserta_pra_qris" => (int) $query->jumlah,
                            ];
                            return response()->json($data);
                          }


                          // total peserta qris merge - belum aktivasi
                          public function statistikTotalTransaksiQrisBelumAktivasi(Request $request, $kode_skpd = ''){
                            $tahun = $request->tahun;
                            $profil = auth()->user()->profil;
                            $skpd = optional(auth()->user()->profil)->skpd;
                            if ($skpd) {
                              $kode_skpd = $skpd->kode;
                            }

                            $query = DB::table('PRA_USERS_QRIS')->select([
                              DB::raw('count(PRA_USERS_QRIS.IDENTIFICATION_NUMBER) as jumlah')
                              ])
                              ->rightJoin('USERS_QRIS', 'USERS_QRIS.IDENTIFICATION_NUMBER', '=', 'PRA_USERS_QRIS.IDENTIFICATION_NUMBER')
                              ->join('profil_peserta', 'profil_peserta.nik', '=', 'pra_users_qris.IDENTIFICATION_NUMBER')
                              ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                              ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                              ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                              ->where('users_qris.verified', 1)
                              ;

                              if (!empty($kode_skpd)) {
                                $skpd_ids = $this->mappingSkpd($kode_skpd);
                                if (!auth()->user()->isAdminUmkm()) {
                                  $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                                }
                              }

                              if (auth()->user()->isKasatpel()) {
                                $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                              }

                              if ($tahun != 'all') {
                                $query = $query->where(\DB::raw("TO_CHAR(pra_users_qris.created_at, 'YYYY')"), $tahun);
                              }

                              $query = $query
                              ->first();

                              $data = [
                                "total_peserta_belum_aktivasi" => (int) $query->jumlah,
                              ];

                              return response()->json($data);
                            }

                            public function statistikTotalTransaksiQris(Request $request, $kode_skpd = ''){
                              $tahun = $request->tahun;
                              $profil = auth()->user()->profil;
                              $skpd = optional(auth()->user()->profil)->skpd;
                              if ($skpd) {
                                $kode_skpd = $skpd->kode;
                              }

                              $query = QrisTransaction::select([
                                DB::raw('SUM(TRX_AMOUNT) as jumlah_transaksi')
                                ])
                                ->join('pra_users_qris', 'pra_users_qris.identification_number','=','qris_transaction.owner_nik')
                                ->leftjoin('profil_peserta', 'profil_peserta.nik', '=', 'qris_transaction.owner_nik')
                                ->leftjoin('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                                ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');


                                if (!empty($kode_skpd)) {
                                  $skpd_ids = $this->mappingSkpd($kode_skpd);
                                  if (!auth()->user()->isAdminUmkm()) {
                                    $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                                  }
                                }

                                if (auth()->user()->isKasatpel()) {
                                  $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                                }

                                if ($tahun != 'all') {
                                  $query = $query->where(\DB::raw("TO_CHAR(qris_transaction.TRX_TIME, 'YYYY')"), $tahun);
                                }
                                
                                $query = $query->first();

                                $data = [
                                  "total_transaksi_qris" => (int) $query->jumlah_transaksi,
                                ];

                                return response()->json($data);
                              }

                              public function statistikTotalBelumQris(Request $request, $kode_skpd = ''){
                                $tahun = $request->tahun;
                                $profil = auth()->user()->profil;
                                $skpd = optional(auth()->user()->profil)->skpd;
                                if ($skpd) {
                                  $kode_skpd = $skpd->kode;
                                }

                                $query = ProfilPeserta::select([ DB::raw('COUNT(profil_peserta.id) as jumlah') ])
                                ->leftjoin('users', 'profil_peserta.id', '=', 'users.profil_id')
                                ->leftjoin('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
                                ->leftjoin('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                                ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                                ->leftjoin('users_qris','users_qris.user_id', '=', 'users.id')
                                ->where('profil_peserta.active',1)
                                ->where('users_reaktivasi.aktivasi_whatsapp',1)
                                ->where(function($query) {
                                  $query->whereRaw("users_qris.user_id is null")
                                  ->orWhere('users_qris.verified',0);
                                });

                                if (!empty($kode_skpd)) {
                                  $skpd_ids = $this->mappingSkpd($kode_skpd);
                                  if (!auth()->user()->isAdminUmkm()) {
                                    $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                                  }
                                }

                                if (auth()->user()->isKasatpel()) {
                                  $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                                }

                                if ($tahun != 'all') {
                                  $query = $query->where(\DB::raw("TO_CHAR(users_qris.created_at, 'YYYY')"), $tahun);
                                }

                                $query = $query->first();

                                $data = [
                                  "total_peserta_belumqris" => (int) $query->jumlah,
                                ];
                                return response()->json($data);

                              }

                              public function exportTotalPesertaQris(Request $request, $kode_skpd = ''){
                                $tahun = $request->tahun;
                                $profil = auth()->user()->profil;
                                $skpd = optional(auth()->user()->profil)->skpd;
                                if ($skpd) {
                                  $kode_skpd = $skpd->kode;
                                }

                                $query = UsersQris::select([
                                  'profil_peserta.nik',
                                  'profil_peserta.nama',
                                  'profil_peserta.email',
                                  'profil_peserta.ponsel',
                                  'ref_skpd.nama as skpd',
                                  'qris_transaction.merchant_name'
                                  ])
                                  ->leftjoin('users', 'users.id', '=', 'users_qris.user_id')
                                  ->leftjoin('profil_peserta', 'profil_peserta.id', '=', 'users.profil_id')
                                  ->leftjoin('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                                  ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                  ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                                  ->leftjoin('qris_transaction', 'qris_transaction.owner_nik', '=', 'users.username')
                                  ->where('users_qris.verified',1);

                                  if (!empty($kode_skpd)) {
                                    $skpd_ids = $this->mappingSkpd($kode_skpd);
                                    if (!auth()->user()->isAdminUmkm()) {
                                      $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                                    }
                                  }

                                  if (auth()->user()->isKasatpel()) {
                                    $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                                  }

                                  if ($tahun != 'all') {
                                    $query = $query->where(\DB::raw("TO_CHAR(users_qris.created_at, 'YYYY')"), $tahun);
                                  }

                                  $query = $query->groupby(
                                    'profil_peserta.nik',
                                    'profil_peserta.nama',
                                    'profil_peserta.email',
                                    'profil_peserta.ponsel',
                                    'ref_skpd.nama',
                                    'qris_transaction.merchant_name'
                                  );

                                  $mapping = $query->get()->map(function ($row) {
                                    return[
                                      'NIK' => $row->nik,
                                      'NAMA' => $row->nama,
                                      'MERCHANT' => $row->merchant_name,
                                      'PONSEL' => $row->ponsel,
                                      'EMAIL' => $row->email,
                                      'SKPD' => $row->skpd,
                                    ];
                                  });

                                  return $this->exportExcel(
                                    $mapping,
                                    'Daftar_user_qris'
                                  );

                                }


                                public function exportTotalBelumQris(){
                                  $profil = auth()->user()->profil;
                                  $skpd = optional(auth()->user()->profil)->skpd;
                                  $kode_skpd = '';
                                  if ($skpd) {
                                    $kode_skpd = $skpd->kode;
                                  }

                                  // $query = ProfilPeserta::select([ DB::raw('COUNT(profil_peserta.id) as jumlah') ])
                                  $query = ProfilPeserta::select([
                                    'profil_peserta.nik',
                                    'profil_peserta.nama',
                                    'profil_peserta.ponsel',
                                    'profil_peserta.email'
                                    ])
                                    ->leftjoin('users', 'profil_peserta.id', '=', 'users.profil_id')
                                    ->leftjoin('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
                                    ->leftjoin('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                                    ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                    ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                                    ->leftjoin('users_qris','users_qris.user_id', '=', 'users.id')
                                    ->where('profil_peserta.active',1)
                                    ->where('users_reaktivasi.aktivasi_whatsapp',1)
                                    ->where(function($query) {
                                      $query->whereRaw("users_qris.user_id is null")
                                      ->orWhere('users_qris.verified',0);
                                    });

                                    if (!empty($kode_skpd)) {
                                      $skpd_ids = $this->mappingSkpd($kode_skpd);
                                      if (!auth()->user()->isAdminUmkm()) {
                                        $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                                      }
                                    }

                                    if (auth()->user()->isKasatpel()) {
                                      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                                    }



                                    $query = $query->orderBy('profil_peserta.nik');

                                    $mapping = $query->get()->map(function ($row) {
                                      return[
                                        'NIK' => $row->nik,
                                        'NAMA' => $row->nama,
                                        'PONSEL' => $row->ponsel,
                                        'EMAIL' => $row->email,
                                      ];
                                    });

                                    return $this->exportExcel(
                                      $mapping,
                                      'Daftar_peserta_belum_qris'
                                    );


                                  }

                                  public function exportTotalQris(Request $request, $kode_skpd = ''){
                                    $tahun = $request->tahun;
                                    $date = Carbon::now();
                                    $year = $date->format('Y');
                                    $profil = auth()->user()->profil;
                                    $skpd = optional(auth()->user()->profil)->skpd;
                                    if ($skpd) {
                                      $kode_skpd = $skpd->kode;
                                    }


                                    $query = QrisTransaction::select([
                                      'qris_transaction.owner_nik',
                                      'profil_peserta.nama',
                                      'qris_transaction.trx_time',
                                      'qris_transaction.merchant_name',
                                      'qris_transaction.trx_amount'
                                      ])
                                      ->leftjoin('profil_peserta', 'qris_transaction.owner_nik','=','profil_peserta.nik')
                                      ->leftjoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                                      ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                      ->leftjoin('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id');

                                      if (!empty($kode_skpd)) {
                                        $skpd_ids = $this->mappingSkpd($kode_skpd);
                                        if (!auth()->user()->isAdminUmkm()) {
                                          $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
                                        }
                                      }

                                      if (auth()->user()->isKasatpel()) {
                                        $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                                      }

                                      if ($tahun != 'all') {
                                        $query = $query->where(\DB::raw("TO_CHAR(qris_transaction.trx_time, 'YYYY')"), $tahun);
                                      }

                                      $mapping = $query->get()->map(function ($row) {
                                        return[
                                          'NIK' => $row->owner_nik,
                                          'NAMA' => $row->nama,
                                          'TGL TRANSAKSI' => $row->trx_time,
                                          'NAMA MERCHANT' => $row->merchant_name,
                                          'JML TRANSAKSI' =>  number_format($row->trx_amount,2),
                                        ];
                                      });

                                      return $this->exportExcel(
                                        $mapping,
                                        'Daftar_transaksi_qris'
                                      );

                                    }


                                    public function qrisSudin(){
                                      $query = QrisTransaction::select([
                                        'ref_skpd.nama',
                                        DB::raw('COUNT(owner_nik) as jumlah')
                                        ])
                                        ->leftjoin('profil_peserta','qris_transaction.owner_nik','=','profil_peserta.nik')
                                        ->leftjoin('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id')
                                        ->groupBy('ref_skpd.nama')
                                        ->get();

                                        return $query;
                                      }

                                      public function qrisSudinGrafik(){

                                        $query = QrisTransaction::select([
                                          DB::raw("case when profil_peserta.skpd_id in('759','808','896','984') then 'jakut'
                                          when profil_peserta.skpd_id in ('762','811','899','987') then 'jaktim'
                                          when profil_peserta.skpd_id in ('760','809','897','985') then 'jakbar'
                                          when profil_peserta.skpd_id in ('761','810','898','986') then 'jaksel'
                                          when profil_peserta.skpd_id in ('758','807','895','983') then 'jakpus'
                                          when profil_peserta.skpd_id in ('763','812','900','988') then 'kepulauan seribu'
                                          else 'dinas lain' end as status"),
                                          DB::raw('count(profil_peserta.skpd_id) as jumlah')
                                          ])->leftjoin('profil_peserta','qris_transaction.owner_nik','=','profil_peserta.nik');

                                          $query = $query
                                          ->groupBy(
                                            DB::raw("case when profil_peserta.skpd_id in('759','808','896','984') then 'jakut'
                                            when profil_peserta.skpd_id in ('762','811','899','987') then 'jaktim'
                                            when profil_peserta.skpd_id in ('760','809','897','985') then 'jakbar'
                                            when profil_peserta.skpd_id in ('761','810','898','986') then 'jaksel'
                                            when profil_peserta.skpd_id in ('758','807','895','983') then 'jakpus'
                                            when profil_peserta.skpd_id in ('763','812','900','988') then 'kepulauan seribu'
                                            else 'dinas lain' end")
                                            )
                                            ->get();
                                            $output = $query->map(function ($data) {
                                              if ($data->status == 'jakut') $status = "Jakarta Utara";
                                              if ($data->status == 'jaktim') $status = "Jakarta Timur";
                                              if ($data->status == 'jakbar') $status = "Jakarta Barat";
                                              if ($data->status == 'jaksel') $status = "Jakarta Selatan";
                                              if ($data->status == 'jakpus') $status = "Jakarta Pusat";
                                              if ($data->status == 'kepulauan seribu') $status = "Kepulauan Seribu";
                                              if ($data->status == 'dinas lain') $status = "Dinas Lain";

                                              return [
                                                'status' => $status,
                                                'jumlah' => $data->jumlah,
                                              ];
                                            });

                                            return $output;
                                          }

                                          public function transaksiQrisSudin(){
                                            $query = QrisTransaction::select([
                                              'ref_skpd.nama',
                                              DB::raw('SUM(qris_transaction.trx_amount) as jumlah')
                                              ])
                                              ->leftjoin('profil_peserta','qris_transaction.owner_nik','=','profil_peserta.nik')
                                              ->leftjoin('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id')
                                              ->groupBy('ref_skpd.nama')
                                              ->get();

                                              return $query;
                                            }



                                            public function qrisTrxYears(){
                                              $query = QrisTransaction::select([
                                                DB::raw("distinct(TO_CHAR(qris_transaction.trx_time, 'YYYY')) as name"),
                                                DB::raw("distinct(TO_CHAR(qris_transaction.trx_time, 'YYYY')) as value")
                                                ])
                                                ->orderBy('value','DESC')
                                                ->get();


                                                return $query;
                                              }

                                              public function top5Merchant(Request $request){
                                                $date = Carbon::now();
                                                $dateOnly = $date->format('Y-m-d');
                                                $year = $date->format('Y');
                                                $tahun = $request->tahun;
                                                // $kode_skpd = $request->skpd;
                                                $profil = auth()->user()->profil;
                                                $skpd = optional(auth()->user()->profil)->skpd;
                                                if ($skpd) {
                                                  $kode_skpd = $skpd->kode;
                                                }
                                                // $tahun = '2023';
                                                $query = QrisTransaction::select([
                                                  DB::raw('distinct(qris_transaction.merchant_name)'),
                                                  DB::raw('SUM(qris_transaction.trx_amount) as jumlah'),
                                                  // DB::raw('COUNT(qris_transaction.merchant_name) AS jml_trx')
                                                  ])
                                                  ->join('profil_peserta','qris_transaction.owner_nik','=','profil_peserta.nik')
                                                  ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                                                  ->join('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                                  ->join('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id');


                                                  if ($tahun != 'all') {
                                                    $query = $query->where(\DB::raw("TO_CHAR(qris_transaction.trx_time, 'YYYY')"), $tahun);
                                                  }

                                                  if (!empty($kode_skpd)) {
                                                    $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                    if (!auth()->user()->isAdminUmkm()) {
                                                      $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                    }
                                                  }

                                                  if (auth()->user()->isKasatpel()) {
                                                    $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                                                  }

                                                  $query = $query
                                                  ->groupBy('qris_transaction.merchant_name')
                                                  ->limit(5)->offset(0)
                                                  ->orderBy('jumlah','DESC');

                                                //  dd(getQueries($query));

                                                  $mapping = $query->get()->map(function ($row) {
                                                    return[
                                                      'nama_merchant' => $row->merchant_name,
                                                      'jumlah' => $row->jumlah,
                                                    ];
                                                  });

                                                  return $mapping;
                                                }

                                                public function top5MerchantExport($tahun){

                                                  $date = Carbon::now();
                                                  $years_label = 'All';
                                                  $reports_name = 'statistik_top5_merchant_All';
                                                  $profil = auth()->user()->profil;
                                                  $skpd = optional(auth()->user()->profil)->skpd;
                                                  if ($skpd) {
                                                    $kode_skpd = $skpd->kode;
                                                  }
                                                  // $tahun = '2023';
                                                  $query = QrisTransaction::select([
                                                    DB::raw('distinct(qris_transaction.merchant_name)'),
                                                    DB::raw('SUM(qris_transaction.trx_amount) as jumlah'),
                                                    // DB::raw('COUNT(qris_transaction.merchant_name) AS jml_trx')
                                                    ])
                                                    ->join('profil_peserta','qris_transaction.owner_nik','=','profil_peserta.nik')
                                                    ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                                                    ->join('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                                    ->join('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id');


                                                    if ($tahun != 'All') {
                                                      $query = $query->where(\DB::raw("TO_CHAR(qris_transaction.trx_time, 'YYYY')"), $tahun);
                                                      $reports_name = 'statistik_top5_merchant_'.$tahun;
                                                      $years_label = $tahun;
                                                    }

                                                    if (!empty($kode_skpd)) {
                                                      $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                      if (!auth()->user()->isAdminUmkm()) {
                                                        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                      }
                                                    }

                                                    if (auth()->user()->isKasatpel()) {
                                                      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                                                    }

                                                    $query = $query
                                                    ->groupBy('qris_transaction.merchant_name')
                                                    ->limit(5)->offset(0)
                                                    ->orderBy('jumlah','DESC');

                                                    $mapping = $query->get()->map(function ($row) {
                                                      return[
                                                        'Nama-Merchant' => $row->merchant_name,
                                                        'Jumlah-Amount' => number_format($row->jumlah,2),
                                                      ];
                                                    });

                                                    return $this->exportExcel(
                                                      $mapping,
                                                      'statistik_top5_merchant_'.$years_label
                                                    );

                                                    // return $mapping;
                                                  }

                                                  public function top5Transaksi(Request $request){
                                                    $date = Carbon::now();
                                                    $dateOnly = $date->format('Y-m-d');
                                                    $year = $date->format('Y');
                                                    $tahun = $request->tahun;
                                                    $kode_skpd = $request->skpd;
                                                    $profil = auth()->user()->profil;
                                                    $skpd = optional(auth()->user()->profil)->skpd;
                                                    if ($skpd) {
                                                      $kode_skpd = $skpd->kode;
                                                    }
                                                    // $tahun = '2023';
                                                    $query = QrisTransaction::select([
                                                      DB::raw('distinct(qris_transaction.merchant_name)'),
                                                      DB::raw('COUNT(qris_transaction.merchant_name) AS jml_trx')
                                                      ])
                                                      ->leftjoin('profil_peserta','qris_transaction.owner_nik','=','profil_peserta.nik')
                                                      ->leftjoin('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                                                      ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                                      ->leftjoin('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id');


                                                      if ($tahun != 'all') {
                                                        $query = $query->where(\DB::raw("TO_CHAR(qris_transaction.trx_time, 'YYYY')"), $tahun);
                                                      }

                                                      if (!empty($kode_skpd)) {
                                                        $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                        if (!auth()->user()->isAdminUmkm()) {
                                                          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                        }
                                                      }

                                                      if (auth()->user()->isKasatpel()) {
                                                        $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                                                      }

                                                      $query = $query
                                                      ->groupBy('qris_transaction.merchant_name')
                                                      ->limit(5)->offset(0)
                                                      ->orderBy('jml_trx','DESC');

                                                      $mapping = $query->get()->map(function ($row) {
                                                        return[
                                                          'nama_merchant' => $row->merchant_name,
                                                          'jumlah' => $row->jml_trx,
                                                        ];
                                                      });

                                                      return $mapping;
                                                    }

                                                    public function top5TransaksiExport($tahun){
                                                      $date = Carbon::now();
                                                      $dateOnly = $date->format('Y-m-d');
                                                      $year = $date->format('Y');
                                                      $years_label = 'All';
                                                      $profil = auth()->user()->profil;
                                                      $skpd = optional(auth()->user()->profil)->skpd;
                                                      if ($skpd) {
                                                        $kode_skpd = $skpd->kode;
                                                      }
                                                      // $tahun = '2023';
                                                      $query = QrisTransaction::select([
                                                        DB::raw('distinct(qris_transaction.merchant_name)'),
                                                        DB::raw('COUNT(qris_transaction.merchant_name) AS jml_trx')
                                                        ])
                                                        ->leftjoin('profil_peserta','qris_transaction.owner_nik','=','profil_peserta.nik')
                                                        ->leftjoin('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                                                        ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                                        ->leftjoin('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id');


                                                        if ($tahun != 'all') {
                                                          $query = $query->where(\DB::raw("TO_CHAR(qris_transaction.trx_time, 'YYYY')"), $tahun);
                                                          $reports_name = 'statistik_top5_merchant_'.$tahun;
                                                          $years_label = $tahun;
                                                        }

                                                        if (!empty($kode_skpd)) {
                                                          $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                          if (!auth()->user()->isAdminUmkm()) {
                                                            $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                          }
                                                        }

                                                        if (auth()->user()->isKasatpel()) {
                                                          $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                                                        }

                                                        $query = $query
                                                        ->groupBy('qris_transaction.merchant_name')
                                                        ->limit(5)->offset(0)
                                                        ->orderBy('jml_trx','DESC');

                                                        $mapping = $query->get()->map(function ($row) {
                                                          return[
                                                            'nama_merchant' => $row->merchant_name,
                                                            'jumlah_transaksi' => $row->jml_trx,
                                                          ];
                                                        });

                                                        // return $mapping;
                                                        return $this->exportExcel(
                                                          $mapping,
                                                          'statistik_top5_transaksi_'.$years_label
                                                        );
                                                      }

                                                      public function top5Event(Request $request){
                                                        $date = Carbon::now();
                                                        $dateOnly = $date->format('Y-m-d');
                                                        $year = $date->format('Y');
                                                        $tahun = $request->year;
                                                        $kode_skpd = $request->skpd;

                                                        $query = DB::table('ref_events')
                                                        ->select(
                                                          'ref_events.nama_event',
                                                          'peserta_events.event_id',
                                                          'ref_skpd.nama as skpd',
                                                          \DB::raw("TO_CHAR(ref_events.JADWAL_PELAKSANAAN_MULAI, 'dd/mm/yyyy') || ' - ' ||TO_CHAR(ref_events.JADWAL_PELAKSANAAN_SELESAI, 'dd/mm/yyyy') as tanggal_pelaksanaan"),
                                                          \DB::raw("TO_CHAR(ref_events.JADWAL_PELAKSANAAN_MULAI, 'YYYY') as tahun"),
                                                          \DB::raw("(
                                                            SELECT
                                                            count(qt.id)
                                                            FROM
                                                            qris_transaction qt
                                                            join PESERTA_EVENTS pe on qt.OWNER_NIK = pe.nik
                                                            join REF_EVENTS re on pe.event_id = re.id
                                                            where
                                                            (TO_CHAR(qt.trx_time, 'yyyy-mm-dd') BETWEEN TO_CHAR( re.jadwal_pelaksanaan_mulai, 'yyyy-mm-dd' )
                                                            AND TO_CHAR( re.jadwal_pelaksanaan_selesai, 'yyyy-mm-dd' )) and pe.EVENT_ID = PESERTA_EVENTS.EVENT_ID
                                                            ) as jml_trx"),
                                                            \DB::raw("(
                                                              SELECT sum( qt2.trx_amount ) FROM qris_transaction qt2
                                                              JOIN PESERTA_EVENTS pe2 ON qt2.OWNER_NIK = pe2.nik
                                                              JOIN REF_EVENTS re2 ON pe2.event_id = re2.id
                                                              WHERE (TO_CHAR(qt2.trx_time, 'yyyy-mm-dd') BETWEEN TO_CHAR(REF_EVENTS.jadwal_pelaksanaan_mulai, 'yyyy-mm-dd') AND TO_CHAR(REF_EVENTS.jadwal_pelaksanaan_selesai, 'yyyy-mm-dd' )) AND pe2.EVENT_ID = PESERTA_EVENTS.EVENT_ID
                                                              ) as nominal_trans"),
                                                              )
                                                              ->join('peserta_events','peserta_events.event_id','=','ref_events.id')
                                                              ->join('ref_skpd','ref_skpd.kode','=','ref_events.nama_penyelenggara')
                                                              ->join('profil_peserta', 'profil_peserta.nik', '=', 'peserta_events.nik')
                                                              ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                                                              ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                                                              ->groupBy([
                                                                'ref_skpd.nama',
                                                                'ref_events.nama_event',
                                                                'peserta_events.event_id',
                                                                'ref_events.nama_penyelenggara',
                                                                'ref_events.JADWAL_PELAKSANAAN_MULAI',
                                                                'ref_events.JADWAL_PELAKSANAAN_SELESAI',
                                                                ])
                                                                ->whereRaw("ref_events.id not in ('2346','2287','2568','2587','2566','2569')")
                                                                ->where('ref_skpd.tahun_aktif', $year);

                                                                if ($tahun != 'all') {
                                                                  $query = $query->where(\DB::raw("TO_CHAR(ref_events.created_at, 'YYYY')"), $tahun);
                                                                }

                                                                if (!empty($kode_skpd)) {
                                                                  $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                                  if (!auth()->user()->isAdminUmkm()) {
                                                                    $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                                  }
                                                                }

                                                                $query = $query
                                                                ->where(\DB::raw("TO_CHAR(ref_events.JADWAL_PELAKSANAAN_MULAI, 'yyyy-mm-dd')"), '<=', $dateOnly)
                                                                ->limit(5)
                                                                ->orderBy('jml_trx','DESC');
                                                                // ->get();

                                                                $mapping = $query->get()->map(function ($row) {
                                                                  return[
                                                                    'nama_event' => $row->nama_event,
                                                                    'nama_penyelenggara' =>$row->skpd,
                                                                    'periode_event' => $row->tanggal_pelaksanaan,
                                                                    'jml_trx' => $row->jml_trx,
                                                                    'nominal_trans' => number_format($row->nominal_trans, 2),
                                                                  ];
                                                                });

                                                                return $mapping;
                                                                //  return $query;

                                                              }

                                                              public function transaksiEventQris(){
                                                                $query = QrisTransaction::select([
                                                                  'ref_events.nama_event',
                                                                  DB::raw('SUM(qris_transaction.trx_amount) as jumlah')
                                                                  ])
                                                                  ->join('peserta_events','qris_transaction.owner_nik','=','peserta_events.nik')
                                                                  ->join('ref_events','peserta_events.event_id','=','ref_events.id')
                                                                  ->whereRaw("qris_transaction.owner_nik in(select nik from peserta_events where to_char(created_at, 'yyyy-mm-dd') = to_char(peserta_events.created_at, 'yyyy-mm-dd'))")
                                                                  ->groupBy('ref_events.nama_event')
                                                                  ->get();

                                                                  return $query;
                                                                }

                                                                public function transaksiEventChart(){
                                                                  $query = QrisTransaction::select([
                                                                    'ref_events.id as order',
                                                                    'ref_events.nama_event as name',
                                                                    DB::raw('SUM(qris_transaction.trx_amount) as jumlah')
                                                                    ])
                                                                    ->join('peserta_events','qris_transaction.owner_nik','=','peserta_events.nik')
                                                                    ->join('ref_events','peserta_events.event_id','=','ref_events.id')
                                                                    ->whereRaw("qris_transaction.owner_nik in(select nik from peserta_events where to_char(created_at, 'yyyy-mm-dd') = to_char(peserta_events.created_at, 'yyyy-mm-dd'))")
                                                                    ->groupBy(
                                                                      'ref_events.id',
                                                                      'ref_events.nama_event'
                                                                      )
                                                                      ->orderBy('ref_events.id')
                                                                      ->get();

                                                                      return $query;
                                                                    }

                                                                    public function jumlahQrisSudin_Old(Request $request){
                                                                      $date = Carbon::now();
                                                                      $dateOnly = $date->format('Y-m-d');
                                                                      $year = $date->format('Y');
                                                                      $tahun = $request->tahun;
                                                                      $kode_skpd = $request->skpd;
                                                                      $profil = auth()->user()->profil;

                                                                      $query = QrisTransaction::select([
                                                                        'ref_skpd.id as skpd_id',
                                                                        DB::raw('COUNT(owner_nik) as total'),
                                                                        // \DB::raw("TO_CHAR(qris_transaction.created_at, 'YYYY') as tahun"),
                                                                        ])
                                                                        ->join('profil_peserta','qris_transaction.owner_nik','=','profil_peserta.nik')
                                                                        ->join('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id');

                                                                        if (!empty($kode_skpd)) {
                                                                          $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                                          if (!auth()->user()->isAdminUmkm()) {
                                                                            $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                                          }
                                                                        }

                                                                        if (!empty($tahun)) {
                                                                          $query = $query->where(\DB::raw("TO_CHAR(qris_transaction.created_at, 'YYYY')"), $tahun);
                                                                        }

                                                                        $query = $query
                                                                        ->groupBy([
                                                                          \DB::raw("TO_CHAR(qris_transaction.created_at, 'YYYY')"),
                                                                          'ref_skpd.id',
                                                                          ])
                                                                          ->get();
                                                                          $result = $this->mappingSkpdTotal($query, $kode_skpd);
                                                                          return $result;
                                                                        }

                                                                        public function jumlahQrisSudin(Request $request){

                                                                          $date = Carbon::now();
                                                                          $dateOnly = $date->format('Y-m-d');
                                                                          $year = $date->format('Y');
                                                                          $tahun = $request->tahun;

                                                                          $kode_skpd = $request->skpd;
                                                                          $profil = auth()->user()->profil;

                                                                          // $query = UsersQris::select([
                                                                            //   'ref_skpd.id as skpd_id',
                                                                            //   DB::raw('COUNT(USERS_QRIS.IDENTIFICATION_NUMBER) as total'),
                                                                            //   // \DB::raw("TO_CHAR(qris_transaction.created_at, 'YYYY') as tahun"),
                                                                            //   ])
                                                                            //   ->join('PRA_USERS_QRIS', 'PRA_USERS_QRIS.IDENTIFICATION_NUMBER', '=', 'USERS_QRIS.IDENTIFICATION_NUMBER')
                                                                            //   ->join('profil_peserta','profil_peserta.nik','=','USERS_QRIS.IDENTIFICATION_NUMBER')
                                                                            //   ->join('peserta_kelompok_sasaran','peserta_kelompok_sasaran.peserta_id','=','profil_peserta.id')
                                                                            //   ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','=','peserta_kelompok_sasaran.pendamping_id')
                                                                            //   ->leftjoin('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id')
                                                                            //   ->where('users_qris.verified', 1);
                                                                            $query = DB::table('pra_users_qris')
                                                                            ->select([
                                                                              'ref_skpd.id as skpd_id',
                                                                              DB::raw('count(pra_users_qris.IDENTIFICATION_NUMBER) as total'),
                                                                              // \DB::raw("TO_CHAR(USERS_QRIS.created_at, 'YYYY')"),
                                                                              ])
                                                                              ->join('profil_peserta', 'profil_peserta.nik', '=', 'pra_users_qris.IDENTIFICATION_NUMBER')
                                                                              ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                                                                              ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                                                              ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                                                                              ;

                                                                              if (!empty($kode_skpd)) {
                                                                                $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                                                if (!auth()->user()->isAdminUmkm()) {
                                                                                  $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                                                }
                                                                              }

                                                                              if ($tahun != 'all') {
                                                                                $query = $query->where(\DB::raw("TO_CHAR(pra_users_qris.created_at, 'YYYY')"), $tahun);
                                                                              }

                                                                              $query = $query
                                                                              ->groupBy([
                                                                                \DB::raw("TO_CHAR(pra_users_qris.created_at, 'YYYY')"),
                                                                                'ref_skpd.id',
                                                                                ])
                                                                                // dd(getQueries($query));
                                                                                ->get();
                                                                                $result = $this->mappingSkpdTotal($query, $kode_skpd);
                                                                                return $result;
                                                                              }

                                                                              public function transaksiQrisEvent(Request $request){
                                                                                $subQuery = $this->getSubQuerySumPerMonth('qris_transaction.trx_time', 'qris_transaction.trx_amount');
                                                                                $date = Carbon::now();
                                                                                $dateOnly = $date->format('Y-m-d');
                                                                                $year = $date->format('Y');
                                                                                $tahun = $request->tahun;
                                                                                $kode_skpd = $request->skpd;
                                                                                $profil = auth()->user()->profil;

                                                                                $query = QrisTransaction::select([
                                                                                  'ref_skpd.id as skpd_id',
                                                                                  DB::raw('SUM(qris_transaction.trx_amount) as total'),
                                                                                  \DB::raw($subQuery),
                                                                                  ])
                                                                                  ->join('profil_peserta','profil_peserta.nik','=','qris_transaction.owner_nik')
                                                                                  ->join('ref_skpd','ref_skpd.id','=','profil_peserta.skpd_id')
                                                                                  // ->join('ref_events','peserta_events.event_id','=','ref_events.id')
                                                                                  // ->whereRaw("qris_transaction.owner_nik = peserta_events.nik")
                                                                                  ->groupBy('ref_skpd.id');

                                                                                  if (!empty($kode_skpd)) {
                                                                                    $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                                                    if (!auth()->user()->isAdminUmkm()) {
                                                                                      $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                                                    }
                                                                                  }

                                                                                  if ($tahun != 'all') {
                                                                                    $query = $query->where(\DB::raw("TO_CHAR(qris_transaction.trx_time, 'YYYY')"), $tahun);
                                                                                  }
                                                                                  $query = $query
                                                                                  // return getQueries($query);
                                                                                  // die();
                                                                                  ->get();

                                                                                  $result = $this->mappingDetailFasilitas($query, $kode_skpd);
                                                                                  return $result;
                                                                                }

                                                                                public function transaksiSudinChart(Request $request){
                                                                                  $kode_skpd = $request->skpd;
                                                                                  $query = QrisTransaction::select([
                                                                                    'ref_skpd.id as skpd_id',
                                                                                    DB::raw('SUM(qris_transaction.trx_amount) as total')
                                                                                    ])
                                                                                    ->join('profil_peserta','qris_transaction.owner_nik','=','profil_peserta.nik')
                                                                                    ->join('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id')
                                                                                    ->groupBy('ref_skpd.id')
                                                                                    ->get();

                                                                                    $result = $this->mappingSkpdNew($query, $kode_skpd);
                                                                                    return $result;
                                                                                  }

                                                                                  public function mappingSkpdNew($query, $kode_skpd) {
                                                                                    $skpd_actives = $this->getSkpdActive($kode_skpd);

                                                                                    $tahuns = $query->unique('tahun')->values()->pluck('tahun');
                                                                                    $result = [];
                                                                                    $tahuns->each(function ($tahun) use ($skpd_actives, $query, &$result) {
                                                                                      $data = [];
                                                                                      $skpd_actives->each(function ($item, $key) use ($query, &$data, $tahun) {
                                                                                        $where = $query->whereIn('skpd_id',  $item['all_ids']);

                                                                                        $kode_skpd = $item['kode_skpd'];
                                                                                        $data[$key]['kode_skpd'] = $kode_skpd;
                                                                                        $data[$key]['name'] = $item['skpd'];
                                                                                        $data[$key]['order'] = $key+1;
                                                                                        $data[$key]['jumlah'] = $where->sum('total');

                                                                                        $data[$key]['is_skpd'] = (boolean) is_skpd($kode_skpd);

                                                                                        return $data;
                                                                                      });

                                                                                      $result[$tahun] = $data;
                                                                                    })->collapse();
                                                                                    return collect($result)->map(function ($d){
                                                                                      return $d;
                                                                                    })->collapse();

                                                                                  }

                                                                                  public function mappingYearMerchant($query) {
                                                                                    $tahuns = $query->unique('tahun')->values()->pluck('tahun');
                                                                                    // return $query; die();
                                                                                    $result = [];
                                                                                    $tahuns->each(function ($thn, $key) use ($query) {
                                                                                      $result[$key]['merchant_name'] = $query[$key]['merchant_name'];
                                                                                      $result[$key]['jumlah'] = $query[[$key]]['jumlah'];

                                                                                      $result[$query] = $result;
                                                                                    });
                                                                                    return $result;
                                                                                  }

                                                                                  public function mappingSkpdTotal($query, $kode_skpd) {
                                                                                    $skpd_actives = $this->getSkpdActive($kode_skpd);

                                                                                    $tahuns = $query->unique('tahun')->values()->pluck('tahun');
                                                                                    $result = [];
                                                                                    $tahuns->each(function ($tahun) use ($skpd_actives, $query, &$result) {
                                                                                      $data = [];
                                                                                      $skpd_actives->each(function ($item, $key) use ($query, &$data, $tahun) {
                                                                                        $where = $query->whereIn('skpd_id',  $item['all_ids']);

                                                                                        $kode_skpd = $item['kode_skpd'];
                                                                                        $data[$key]['kode_skpd'] = $kode_skpd;
                                                                                        $data[$key]['skpd'] = $item['skpd'];
                                                                                        $data[$key]['total'] = $where->sum('total');

                                                                                        $data[$key]['is_skpd'] = (boolean) is_skpd($kode_skpd);

                                                                                        return $data;
                                                                                      });

                                                                                      $result = $data;
                                                                                      return $result;
                                                                                    });
                                                                                    return $result;
                                                                                  }

                                                                                  public function mappingDetailFasilitas($query, $kode_skpd, $bulan = true) {

                                                                                    $skpd_actives = $this->getSkpdActive($kode_skpd);
                                                                                    $tahuns = $query->unique('tahun')->values()->pluck('tahun');

                                                                                    $result = [];
                                                                                    $tahuns->each(function ($tahun) use ($skpd_actives, $query, &$result, $bulan) {
                                                                                      $data = [];
                                                                                      $skpd_actives->each(function ($item, $key) use ($query, &$data, $tahun, $bulan) {
                                                                                        $where = $query->where('tahun', $tahun)
                                                                                        ->whereIn('skpd_id',  $item['all_ids']);

                                                                                        $kode_skpd = $item['kode_skpd'];
                                                                                        $data[$key]['kode_skpd'] = $kode_skpd;
                                                                                        $data[$key]['skpd'] = $item['skpd'];
                                                                                        $data[$key]['total'] = $where->sum('total');

                                                                                        $data[$key]['is_skpd'] = (boolean) is_skpd($kode_skpd);

                                                                                        if($bulan == true){
                                                                                          collect(range(1, 12))->each(function ($mon) use ($where, &$data, $key, &$tes) {
                                                                                            $month = str_pad($mon, 2, "0", STR_PAD_LEFT);
                                                                                            $monthText = strtolower(strftime("%B", mktime(0, 0, 0, $month, 10)));
                                                                                            $data[$key][$monthText] = $where->sum($monthText);
                                                                                            return $data;
                                                                                          });
                                                                                        }

                                                                                        return $data;
                                                                                      });

                                                                                      $result = $data;
                                                                                      return $result;
                                                                                    });
                                                                                    return $result;
                                                                                  }



                                                                                  public function eventQris(Request $request){
                                                                                    $date = Carbon::now();
                                                                                    $dateOnly = $date->format('Y-m-d');
                                                                                    $year = $date->format('Y');
                                                                                    $tahun = $request->year;
                                                                                    $kode_skpd = $request->skpd;

                                                                                    $query = DB::table('ref_events')
                                                                                    ->select(
                                                                                      'ref_events.nama_event',
                                                                                      'peserta_events.event_id',
                                                                                      'ref_skpd.nama as skpd',
                                                                                      \DB::raw('count(peserta_events.nik) as jml_merchant'),
                                                                                      \DB::raw("TO_CHAR(ref_events.JADWAL_PELAKSANAAN_MULAI, 'dd/mm/yyyy') || ' - ' ||TO_CHAR(ref_events.JADWAL_PELAKSANAAN_SELESAI, 'dd/mm/yyyy') as tanggal_pelaksanaan"),
                                                                                      \DB::raw("TO_CHAR(ref_events.JADWAL_PELAKSANAAN_MULAI, 'dd/mm/yyyy') as jadwal_mulai"),
                                                                                      \DB::raw("TO_CHAR(ref_events.JADWAL_PELAKSANAAN_SELESAI, 'dd/mm/yyyy') as jadwal_selesai"),
                                                                                      \DB::raw("TO_CHAR(ref_events.JADWAL_PELAKSANAAN_MULAI, 'YYYY') as tahun"),
                                                                                      //  \DB::raw("(SELECT count(qris_transaction.trx_id) from qris_transaction where qris_transaction.trx_time between ref_events.JADWAL_PELAKSANAAN_MULAI and ref_events.JADWAL_PELAKSANAAN_SELESAI  ) as jml_transaksi"),
                                                                                      //  \DB::raw("(SELECT sum(qris_transaction.trx_amount) from qris_transaction where qris_transaction.trx_time between ref_events.JADWAL_PELAKSANAAN_MULAI and ref_events.JADWAL_PELAKSANAAN_SELESAI  ) as jml_omset")
                                                                                      \DB::raw("(
                                                                                        SELECT
                                                                                        count(qt.id)
                                                                                        FROM
                                                                                        qris_transaction qt
                                                                                        join PESERTA_EVENTS pe on qt.OWNER_NIK = pe.nik
                                                                                        join REF_EVENTS re on pe.event_id = re.id
                                                                                        where
                                                                                        (TO_CHAR(qt.trx_time, 'yyyy-mm-dd') BETWEEN TO_CHAR( re.jadwal_pelaksanaan_mulai, 'yyyy-mm-dd' )
                                                                                        AND TO_CHAR( re.jadwal_pelaksanaan_selesai, 'yyyy-mm-dd' )) and pe.EVENT_ID = PESERTA_EVENTS.EVENT_ID
                                                                                        ) as jml_transaksi"),
                                                                                        \DB::raw("(
                                                                                          SELECT sum( qt2.trx_amount ) FROM qris_transaction qt2
                                                                                          JOIN PESERTA_EVENTS pe2 ON qt2.OWNER_NIK = pe2.nik
                                                                                          JOIN REF_EVENTS re2 ON pe2.event_id = re2.id
                                                                                          WHERE (TO_CHAR(qt2.trx_time, 'yyyy-mm-dd') BETWEEN TO_CHAR(REF_EVENTS.jadwal_pelaksanaan_mulai, 'yyyy-mm-dd') AND TO_CHAR(REF_EVENTS.jadwal_pelaksanaan_selesai, 'yyyy-mm-dd' )) AND pe2.EVENT_ID = PESERTA_EVENTS.EVENT_ID
                                                                                          ) as jml_omset"),
                                                                                          )
                                                                                          ->join('peserta_events','peserta_events.event_id','=','ref_events.id')
                                                                                          ->join('ref_skpd','ref_skpd.kode','=','ref_events.nama_penyelenggara')
                                                                                          ->join('profil_peserta', 'profil_peserta.nik', '=', 'peserta_events.nik')
                                                                                          ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                                                                                          ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                                                                                          ->groupBy([
                                                                                            'ref_skpd.nama',
                                                                                            'ref_events.nama_event',
                                                                                            'peserta_events.event_id',
                                                                                            'ref_events.nama_penyelenggara',
                                                                                            'ref_events.JADWAL_PELAKSANAAN_MULAI',
                                                                                            'ref_events.JADWAL_PELAKSANAAN_SELESAI',
                                                                                            ])
                                                                                            ->whereRaw("ref_events.id not in ('2346','2287','2568','2587','2566','2569')")
                                                                                            ->where('ref_skpd.tahun_aktif', 2023);

                                                                                            if (!empty($tahun)) {
                                                                                              $query = $query->where(\DB::raw("TO_CHAR(ref_events.created_at, 'YYYY')"), $tahun);
                                                                                            }

                                                                                            $profil = auth()->user()->profil;
                                                                                            $skpd = optional(auth()->user()->profil)->skpd;
                                                                                            if ($skpd) {
                                                                                              $kode_skpd = $skpd->kode;
                                                                                            }

                                                                                            if (!empty($kode_skpd)) {
                                                                                              $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                                                              if (!auth()->user()->isAdminUmkm()) {
                                                                                                $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                                                              }
                                                                                            }

                                                                                            if (auth()->user()->isKasatpel()) {
                                                                                              $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
                                                                                            }

                                                                                            if (auth()->user()->isPendamping()) {
                                                                                              $query = $query->where('profil_pendamping.id', $profil->id);
                                                                                            }

                                                                                            $query = $query
                                                                                            ->where(\DB::raw("TO_CHAR(ref_events.JADWAL_PELAKSANAAN_MULAI, 'yyyy-mm-dd')"), '<=', $dateOnly)
                                                                                            ->orderBy('ref_events.JADWAL_PELAKSANAAN_MULAI', 'desc');

                                                                                            //  dd(getQueries($query));

                                                                                            $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
                                                                                              'ref_events.nama_event',
                                                                                              'ref_events.JADWAL_PELAKSANAAN_MULAI',
                                                                                              'ref_events.JADWAL_PELAKSANAAN_SELESAI'
                                                                                            ]);


                                                                                            $data = $requestSearchQuery->result([
                                                                                              'ref_events.nama_event',
                                                                                              'ref_events.JADWAL_PELAKSANAAN_MULAI',
                                                                                              'ref_events.JADWAL_PELAKSANAAN_SELESAI'
                                                                                            ]);

                                                                                            return $data;

                                                                                          }


                                                                                          public function detailEventQris(Request $request){
                                                                                            $query = DB::table('ref_events')
                                                                                            ->select(
                                                                                              'REF_EVENTS.NAMA_EVENT'
                                                                                              ,'PESERTA_EVENTS.NIK'
                                                                                              ,'PESERTA_EVENTS.NAMA as nama_peserta'
                                                                                              ,'USERS_PROFIL_USAHA.NAMA_KOMERSIL as nama_komersil'
                                                                                              ,'pengampu.nama as skpd_pengampu'
                                                                                              ,'REF_SKPD.NAMA as skpd_penyelenggara'
                                                                                              ,'REF_EVENTS.jadwal_pelaksanaan_mulai'
                                                                                              ,'REF_EVENTS.jadwal_pelaksanaan_selesai',
                                                                                              \DB::raw("( SELECT count( qris_transaction.trx_id ) FROM qris_transaction WHERE qris_transaction.owner_nik = peserta_events.nik AND TO_CHAR(qris_transaction.trx_time, 'yyyy-mm-dd') BETWEEN TO_CHAR(REF_EVENTS.jadwal_pelaksanaan_mulai, 'yyyy-mm-dd') AND TO_CHAR(REF_EVENTS.jadwal_pelaksanaan_selesai, 'yyyy-mm-dd' )) AS jml_trx"),
                                                                                              \DB::raw("NVL(( SELECT sum( qris_transaction.trx_amount ) FROM qris_transaction WHERE qris_transaction.owner_nik = peserta_events.nik AND TO_CHAR(qris_transaction.trx_time, 'yyyy-mm-dd') BETWEEN TO_CHAR(REF_EVENTS.jadwal_pelaksanaan_mulai, 'yyyy-mm-dd') AND TO_CHAR(REF_EVENTS.jadwal_pelaksanaan_selesai, 'yyyy-mm-dd' )),0) AS jml_amount")
                                                                                              )
                                                                                              ->join('PESERTA_EVENTS', 'peserta_events.event_id', '=', 'REF_EVENTS.id')
                                                                                              ->join('PROFIL_PESERTA', 'PROFIL_PESERTA.NIK', '=', 'PESERTA_EVENTS.NIK')
                                                                                              ->join('USERS', 'USERS.USERNAME', '=', 'PESERTA_EVENTS.NIK')
                                                                                              ->join('USERS_PROFIL_USAHA', 'USERS_PROFIL_USAHA.USER_ID', '=', 'USERS.ID')
                                                                                              ->join('PESERTA_KELOMPOK_SASARAN', 'PESERTA_KELOMPOK_SASARAN.PESERTA_ID', '=', 'PROFIL_PESERTA.ID')
                                                                                              ->leftJoin('PROFIL_KASATPEL','PROFIL_KASATPEL.ID','=','PESERTA_KELOMPOK_SASARAN.KASATPEL_ID')
                                                                                              ->leftJoin('REF_SKPD', 'REF_SKPD.KODE','=','REF_EVENTS.NAMA_PENYELENGGARA')
                                                                                              ->leftJoin('REF_SKPD pengampu', 'pengampu.ID','=','PESERTA_EVENTS.SKPD_PEMBINA')
                                                                                              ->where('ref_events.id','=',$request->event_id)
                                                                                              ->groupBy([
                                                                                                'REF_EVENTS.NAMA_EVENT'
                                                                                                ,'PESERTA_EVENTS.NIK'
                                                                                                ,'PESERTA_EVENTS.NAMA'
                                                                                                ,'USERS_PROFIL_USAHA.NAMA_KOMERSIL'
                                                                                                ,'pengampu.nama'
                                                                                                ,'REF_SKPD.NAMA'
                                                                                                ,'ref_events.JADWAL_PELAKSANAAN_MULAI'
                                                                                                ,'ref_events.JADWAL_PELAKSANAAN_SELESAI'
                                                                                                ,'PROFIL_PESERTA.NIK'
                                                                                                ])
                                                                                                ->orderBy('PESERTA_EVENTS.NIK');
                                                                                                // ->get();


                                                                                                if($request->exportData == 'true'){
                                                                                                  $report_name = 'event-trx-qris';

                                                                                                  $mapping = $query->get()->map(function ($row) {
                                                                                                    //  dd($row);exit();
                                                                                                    return [
                                                                                                      'NAMA EVENT' => $row->nama_event,
                                                                                                      'NIK PESERTA' => $row->nik,
                                                                                                      'NAMA PESERTA' => $row->nama_peserta,
                                                                                                      'NAMA USAHA' => $row->nama_komersil,
                                                                                                      'SKPD PENGAMPU' => $row->skpd_pengampu,
                                                                                                      'SKPD PENYELENGGARA' => $row->skpd_penyelenggara,
                                                                                                      'JUMLAH TRANSAKSI' => $row->jml_trx,
                                                                                                      'JUMLAH AMOUNT' => $row->jml_amount
                                                                                                    ];
                                                                                                  });

                                                                                                  return $this->exportExcel(
                                                                                                    $mapping, $report_name
                                                                                                  );
                                                                                                }

                                                                                                $requestSearchQuery = new RequestSearchQueryOracle($request, $query, [
                                                                                                  'REF_EVENTS.NAMA_EVENT',
                                                                                                  'PESERTA_EVENTS.NIK',
                                                                                                  'PESERTA_EVENTS.NAMA'
                                                                                                ]);

                                                                                                $data = $requestSearchQuery->result([
                                                                                                  'REF_EVENTS.NAMA_EVENT',
                                                                                                  'PESERTA_EVENTS.NIK',
                                                                                                  'PESERTA_EVENTS.NAMA',
                                                                                                ]);

                                                                                                return $data;

                                                                                              }

                                                                                              public function detailEventQris1(Request $request){
                                                                                                // $event = Events::where('id', $request->event_id)->first();
                                                                                                $event = DB::table('ref_events')
                                                                                                ->select(
                                                                                                  'ref_events.id as event_id',
                                                                                                  'ref_events.nama_event',
                                                                                                  'ref_events.jadwal_pelaksanaan_mulai',
                                                                                                  'ref_events.jadwal_pelaksanaan_selesai',
                                                                                                  'ref_skpd.nama as nama_penyelenggara',
                                                                                                  )
                                                                                                  ->leftJoin('ref_skpd', function ($join){
                                                                                                    $join->on('ref_events.nama_penyelenggara', '=', 'ref_skpd.kode');
                                                                                                    $join->on('ref_skpd.active', '=', 1);
                                                                                                  })
                                                                                                  ->where('ref_events.id', $request->event_id)->first();
                                                                                                  $query = DB::table('peserta_events')
                                                                                                  ->select(
                                                                                                    'peserta_events.nik',
                                                                                                    'peserta_events.nama',
                                                                                                    'pengampu.nama as skpd_pengampu',
                                                                                                    'users_profil_usaha.nama_komersil',
                                                                                                    )
                                                                                                    ->join('profil_peserta', 'peserta_events.nik', '=', 'profil_peserta.nik')
                                                                                                    ->join('users','users.username','=','peserta_events.nik')
                                                                                                    ->join('users_profil_usaha','users_profil_usaha.user_id','=','users.id')
                                                                                                    ->join('peserta_kelompok_sasaran', 'profil_peserta.id', '=', 'peserta_kelompok_sasaran.peserta_id')
                                                                                                    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'peserta_kelompok_sasaran.kasatpel_id')
                                                                                                    ->leftJoin('ref_skpd as pengampu', 'peserta_events.SKPD_PEMBINA', '=', 'pengampu.id')
                                                                                                    ->where('event_id', $request->event_id)
                                                                                                    ->get();
                                                                                                    //  dd(getQueries($query));
                                                                                                    /*
                                                                                                    INNER JOIN USERS ON USERS.USERNAME = PESERTA_EVENTS.NIK
                                                                                                    INNER JOIN USERS_PROFIL_USAHA ON USERS_PROFIL_USAHA.USER_ID = USERS.ID
                                                                                                    */
                                                                                                    $data = $query->map(function ($q) use ($event){

                                                                                                      $qris = QrisTransaction::whereBetween('trx_time', [
                                                                                                        Carbon::parse($event->jadwal_pelaksanaan_mulai),
                                                                                                        Carbon::parse($event->jadwal_pelaksanaan_selesai)
                                                                                                        ])
                                                                                                        ->where('owner_nik', $q->nik)
                                                                                                        ->get();

                                                                                                        return [
                                                                                                          'jadwal_mulai' => $event->jadwal_pelaksanaan_mulai,
                                                                                                          'jadwal_selesai' => $event->jadwal_pelaksanaan_selesai,
                                                                                                          'nama_event' => $event->nama_event,
                                                                                                          'nik' => $q->nik,
                                                                                                          'nama_peserta' => $q->nama,
                                                                                                          'nama_komersil' => $q->nama_komersil,
                                                                                                          'skpd_pengampu' => $q->skpd_pengampu,
                                                                                                          'skpd_penyelenggara' => $event->nama_penyelenggara,
                                                                                                          // $nama_peserta = $q->nama,
                                                                                                          'qris' => $qris->groupBy('merchant_name')->map(function ($res){
                                                                                                            return [
                                                                                                              'owner_nik' => $res->first()->owner_nik,
                                                                                                              'merchant_name' => $res->first()->merchant_name,
                                                                                                              'jml_trx' => count($res),
                                                                                                              'jml_amount' => $res->sum('trx_amount'),
                                                                                                            ];
                                                                                                          })
                                                                                                          ->values()
                                                                                                        ];
                                                                                                      })
                                                                                                      ->values();



                                                                                                      $result = $data->map(function ($response) {
                                                                                                        return [
                                                                                                          'nama_peserta' => $response['nama_peserta'],
                                                                                                          'skpd_pengampu' => $response['skpd_pengampu'],
                                                                                                          'skpd_penyelenggara' => $response['skpd_penyelenggara'],
                                                                                                          'nama_komersil' => $response['nama_komersil'],
                                                                                                          'nama_event' => $response['nama_event'],
                                                                                                          'jadwal_mulai' => Carbon::parse($response['jadwal_mulai'])->format('d-m-Y'),
                                                                                                          'jadwal_selesai' => Carbon::parse($response['jadwal_selesai'])->format('d-m-Y'),
                                                                                                          'nik' => $response['nik'],
                                                                                                          'jml_trx' => $response['qris']->first()['jml_trx'] != null ? $response['qris']->first()['jml_trx'] : 0,
                                                                                                          'jml_amount' => $response['qris']->first()['jml_amount'] != null ? number_format($response['qris']->first()['jml_amount'], 0) : 0,
                                                                                                        ];
                                                                                                      });
                                                                                                      //  dd($result);
                                                                                                      $report_name = 'event-trx-qris';
                                                                                                      if($request->exportData == 'true'){

                                                                                                        return $this->exportExcel(
                                                                                                          $result, $report_name
                                                                                                        );
                                                                                                      }

                                                                                                      // dd($request);

                                                                                                      $requestSearchQuery = new RequestSearchQueryOracle($request, $result, [
                                                                                                        'nama_event',
                                                                                                        'nik',
                                                                                                        'nama_peserta',
                                                                                                        'nama_komersil',
                                                                                                        'skpd_pengampu',
                                                                                                        'skpd_penyelenggara',
                                                                                                        'merchant_name',
                                                                                                        'jml_trx',
                                                                                                        'jml_amount'
                                                                                                      ]);


                                                                                                      $data = $requestSearchQuery->result([
                                                                                                        'nama_event',
                                                                                                        'nik',
                                                                                                        'nama_peserta',
                                                                                                        'nama_komersil',
                                                                                                        'skpd_pengampu',
                                                                                                        'skpd_penyelenggara',
                                                                                                        'merchant_name',
                                                                                                        'jml_trx',
                                                                                                        'jml_amount'
                                                                                                      ]);

                                                                                                      return DashboardKDetailsEventQrisResource::collection($data);
                                                                                                      // return $data;
                                                                                                    }


                                                                                                    public function statistikQrisIndikator(Request $request){
                                                                                                      $tahun = $request->tahun;
                                                                                                      $skpd = null;
                                                                                                      try {
                                                                                                        $skpd = auth()->user()->profil->skpd;
                                                                                                      } catch (\Throwable $th) {
                                                                                                        //throw $th;
                                                                                                      }
                                                                                                      $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
                                                                                                      return $this->getStatisticQris($tahun, $kode_skpd);

                                                                                                    }

                                                                                                    public function getStatisticQris($tahun, $kode_skpd) {
                                                                                                      // dd('Chart Peserta Terdaftar QRIS');
                                                                                                      $years = collect(explode(',', $tahun));
                                                                                                      $query = QrisTransaction::select(
                                                                                                        \DB::raw("TO_CHAR(TRX_TIME, 'MM') as bulan"),
                                                                                                        \DB::raw("TO_CHAR(TRX_TIME, 'YYYY') as tahun"),
                                                                                                        'TRX_AMOUNT as nilai'
                                                                                                        )
                                                                                                        ->join('profil_peserta', 'qris_transaction.owner_nik','=','profil_peserta.nik')
                                                                                                        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                                                                                                        ->join('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                                                                                        ->join('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id')
                                                                                                        ->where(function ($q) use ($years) {
                                                                                                          foreach ($years as $key => $value) {
                                                                                                            $where = $key == 0 ? 'where' : 'orWhere';
                                                                                                            $q->$where(\DB::raw("TO_CHAR(TRX_TIME, 'YYYY')"), $value);
                                                                                                          }
                                                                                                        });

                                                                                                        if (!empty($kode_skpd)) {
                                                                                                          if (!auth()->user()->isAdminUmkm()) {
                                                                                                            $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                                                                            $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                                                                          }
                                                                                                        }

                                                                                                        if (auth()->user()) {

                                                                                                          if (auth()->user()->isPendamping()) {
                                                                                                            $pendamping_id = optional(auth()->user()->profil)->id;
                                                                                                            $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
                                                                                                          }
                                                                                                        }
                                                                                                        //  dd(getQueries($query));
                                                                                                        $query = $query->get();

                                                                                                        $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
                                                                                                          $month = str_pad($m, 2, "0", STR_PAD_LEFT);
                                                                                                          $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
                                                                                                          return $res;
                                                                                                        }));

                                                                                                        $result = $years->map(function($year) use ($query, $bulan){
                                                                                                          $months = $query->where('tahun', $year);

                                                                                                          $output = $bulan->map(function ($month, $key) use ($year,$months) {
                                                                                                            $total = $months->where('bulan', $key)->sum('nilai');
                                                                                                            return [
                                                                                                              'bulan' => $month,
                                                                                                              'tahun' => $year,
                                                                                                              'jumlah' => $total
                                                                                                            ];
                                                                                                          });

                                                                                                          return $output->values();
                                                                                                        });

                                                                                                        return $result;
                                                                                                      }


                                                                                                      public function statistikQrisIndikatorPeserta(Request $request){
                                                                                                        $tahun = $request->tahun;
                                                                                                        $skpd = null;
                                                                                                        try {
                                                                                                          $skpd = auth()->user()->profil->skpd;
                                                                                                        } catch (\Throwable $th) {
                                                                                                          //throw $th;
                                                                                                        }
                                                                                                        $kode_skpd = $request->skpd ? $request->skpd : ($skpd ? $skpd->kode : '');
                                                                                                        return $this->getStatisticQrisPeserta($tahun, $kode_skpd);

                                                                                                      }

                                                                                                      public function getStatisticQrisPeserta($tahun, $kode_skpd) {

                                                                                                        $years = collect(explode(',', $tahun));
                                                                                                        $query = UsersQris::select(
                                                                                                          \DB::raw("TO_CHAR(USERS_QRIS.CREATED_AT, 'MM') as bulan"),
                                                                                                          \DB::raw("TO_CHAR(USERS_QRIS.CREATED_AT, 'YYYY') as tahun"),
                                                                                                          'USERS_QRIS.IDENTIFICATION_NUMBER as nilai'
                                                                                                          )
                                                                                                          ->join('PRA_USERS_QRIS', 'PRA_USERS_QRIS.IDENTIFICATION_NUMBER', '=', 'USERS_QRIS.IDENTIFICATION_NUMBER')
                                                                                                          ->join('profil_peserta', 'profil_peserta.nik','=','users_qris.IDENTIFICATION_NUMBER')
                                                                                                          ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                                                                                                          ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                                                                                          ->leftjoin('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id')
                                                                                                          ->where('users_qris.verified',1)
                                                                                                          ->where(function ($q) use ($years) {
                                                                                                            foreach ($years as $key => $value) {
                                                                                                              $where = $key == 0 ? 'where' : 'orWhere';
                                                                                                              $q->$where(\DB::raw("TO_CHAR(USERS_QRIS.CREATED_AT, 'YYYY')"), $value);
                                                                                                            }
                                                                                                          });

                                                                                                          if (!empty($kode_skpd)) {
                                                                                                            if (!auth()->user()->isAdminUmkm()) {
                                                                                                              $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                                                                              $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                                                                            }
                                                                                                          }

                                                                                                          if (auth()->user()) {

                                                                                                            if (auth()->user()->isPendamping()) {
                                                                                                              $pendamping_id = optional(auth()->user()->profil)->id;
                                                                                                              $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
                                                                                                            }
                                                                                                          }
                                                                                                          //  dd(getQueries($query));
                                                                                                          $query = $query->get();

                                                                                                          $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
                                                                                                            $month = str_pad($m, 2, "0", STR_PAD_LEFT);
                                                                                                            $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
                                                                                                            return $res;
                                                                                                          }));

                                                                                                          $result = $years->map(function($year) use ($query, $bulan){
                                                                                                            $query = $query->where('tahun', $year);

                                                                                                            $output = $bulan->map(function ($month, $key) use ($year, $query) {
                                                                                                              $total = $query->where('bulan', $key)->count();
                                                                                                              return [
                                                                                                                'bulan' => $month,
                                                                                                                'tahun' => $year,
                                                                                                                'jumlah' => $total
                                                                                                              ];
                                                                                                            })->values();

                                                                                                            return $output;
                                                                                                          });

                                                                                                          return $result;
                                                                                                        }

                                                                                                        public function exportJumlahTrxQrisSkpd(Request $request){
                                                                                                          $subQuery = $this->getSubQuerySumPerMonth('qris_transaction.trx_time', 'qris_transaction.trx_amount');
                                                                                                          $date = Carbon::now();
                                                                                                          $dateOnly = $date->format('Y-m-d');
                                                                                                          $year = $date->format('Y');
                                                                                                          $tahun = $request->tahun;
                                                                                                          $kode_skpd = $request->skpd;
                                                                                                          $profil = auth()->user()->profil;

                                                                                                          $query = QrisTransaction::select([
                                                                                                            'ref_skpd.id as skpd_id',
                                                                                                            'ref_skpd.nama as nama_skpd',
                                                                                                            DB::raw('SUM(qris_transaction.trx_amount) as total'),
                                                                                                            \DB::raw($subQuery),
                                                                                                            ])
                                                                                                            ->join('peserta_events','qris_transaction.owner_nik','=','peserta_events.nik')
                                                                                                            ->join('ref_skpd','peserta_events.skpd_pembina','=','ref_skpd.id')
                                                                                                            ->join('ref_events','peserta_events.event_id','=','ref_events.id')
                                                                                                            ->whereRaw("qris_transaction.owner_nik = peserta_events.nik")
                                                                                                            ->groupBy('ref_skpd.id','ref_skpd.nama');

                                                                                                            if (!empty($kode_skpd)) {
                                                                                                              $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                                                                              if (!auth()->user()->isAdminUmkm()) {
                                                                                                                $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                                                                              }
                                                                                                            }
                                                                                                          //  dd(getQueries($query));
                                                                                                            // $query = $query->where(\DB::raw("TO_CHAR(qris_transaction.trx_time, 'YYYY')"), $year);
                                                                                                            $query = $query
                                                                                                            ->get();
                                                                                                            $result = $this->mappingDetailFasilitas($query, $kode_skpd);
                                                                                                            return (new FastExcel($result))->download("export_trx_qrid_sudin.xlsx");
                                                                                                          }


                                                                                                          public function exportJumlahQrisSudin_old(Request $request){
                                                                                                            $date = Carbon::now();
                                                                                                            $dateOnly = $date->format('Y-m-d');
                                                                                                            $year = $date->format('Y');
                                                                                                            $tahun = $request->tahun;
                                                                                                            $kode_skpd = $request->skpd;
                                                                                                            $profil = auth()->user()->profil;

                                                                                                            $query = QrisTransaction::select([
                                                                                                              'ref_skpd.id as skpd_id',
                                                                                                              DB::raw('COUNT(owner_nik) as total'),
                                                                                                              // \DB::raw("TO_CHAR(qris_transaction.created_at, 'YYYY') as tahun"),
                                                                                                              ])
                                                                                                              ->join('profil_peserta','qris_transaction.owner_nik','=','profil_peserta.nik')
                                                                                                              ->join('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id');

                                                                                                              if (!empty($kode_skpd)) {
                                                                                                                $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                                                                                if (!auth()->user()->isAdminUmkm()) {
                                                                                                                  $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                                                                                }
                                                                                                              }

                                                                                                              // if (!empty($tahun)) {
                                                                                                                //   $query = $query->where(\DB::raw("TO_CHAR(qris_transaction.created_at, 'YYYY')"), $tahun);
                                                                                                                // }

                                                                                                                $query = $query
                                                                                                                ->groupBy([
                                                                                                                  \DB::raw("TO_CHAR(qris_transaction.created_at, 'YYYY')"),
                                                                                                                  'ref_skpd.id',
                                                                                                                  ])
                                                                                                                  ->get();
                                                                                                                  $result = $this->mappingSkpdTotal($query, $kode_skpd);

                                                                                                                  return (new FastExcel($result))->download("export_jumlah_qrid_sudin.xlsx");
                                                                                                                }

                                                                                                                public function exportJumlahQrisSudin(Request $request){
                                                                                                                  $date = Carbon::now();
                                                                                                                  $dateOnly = $date->format('Y-m-d');
                                                                                                                  $year = $date->format('Y');
                                                                                                                  $tahun = $request->tahun;
                                                                                                                  $kode_skpd = $request->skpd;
                                                                                                                  $profil = auth()->user()->profil;
                                                                                                                 /* 
                                                                                                                  $query = UsersQris::select([
                                                                                                                    'ref_skpd.id as skpd_id',
                                                                                                                    DB::raw('COUNT(identification_number) as total'),
                                                                                                                    // \DB::raw("TO_CHAR(qris_transaction.created_at, 'YYYY') as tahun"),
                                                                                                                    ])
                                                                                                                    ->join('profil_peserta','profil_peserta.nik','=','USERS_QRIS.IDENTIFICATION_NUMBER')
                                                                                                                    ->join('peserta_kelompok_sasaran','peserta_kelompok_sasaran.peserta_id','=','profil_peserta.id')
                                                                                                                    ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','=','peserta_kelompok_sasaran.pendamping_id')
                                                                                                                    ->leftjoin('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id')
                                                                                                                    ->where('users_qris.verified',1);
                                                                                                                  */
                                                                                                                  $query = DB::table('pra_users_qris')
                                                                                                                  ->select([
                                                                                                                    'ref_skpd.id as skpd_id',
                                                                                                                    'ref_skpd.nama as nama_skpd',
                                                                                                                    DB::raw('count(pra_users_qris.IDENTIFICATION_NUMBER) as total'),
                                                                                                                    // \DB::raw("TO_CHAR(USERS_QRIS.created_at, 'YYYY')"),
                                                                                                                    ])
                                                                                                                    ->join('profil_peserta', 'profil_peserta.nik', '=', 'pra_users_qris.IDENTIFICATION_NUMBER')
                                                                                                                    ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.peserta_id','profil_peserta.id')
                                                                                                                    ->leftjoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','PESERTA_KELOMPOK_SASARAN.pendamping_id')
                                                                                                                    ->leftjoin('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

                                                                                                                    if (!empty($kode_skpd)) {
                                                                                                                      $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                                                                                      if (!auth()->user()->isAdminUmkm()) {
                                                                                                                        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                                                                                      }
                                                                                                                    }


                                                                                                                    if ($tahun != 'all') {
                                                                                                                      $query = $query->where(\DB::raw("TO_CHAR(pra_users_qris.created_at, 'YYYY')"), $tahun);
                                                                                                                      }

                                                                                                                    $query = $query
                                                                                                                    ->groupBy([
                                                                                                                      \DB::raw("TO_CHAR(pra_users_qris.created_at, 'YYYY')"),
                                                                                                                      'ref_skpd.id','ref_skpd.nama',
                                                                                                                    ])
                                                                                                                    ->get();
                                                                                                                    /*
                                                                                                                      $mapping = $query->get()->map(function ($row) {
                                                                                                                        return [
                                                                                                                          'Nama SKPD' => $row->nama_skpd,
                                                                                                                          'Total' => number_format($row->total,0),
                                                                                                                        ];
                                                                                                            
                                                                                                                      });
                                                                                                            
                                                                                                                      return $this->exportExcel(
                                                                                                                        $mapping, 'export_jumlah_qrid_sudin'
                                                                                                                      );  
                                                                                                                    */  
                                                                                                                    
                                                                                                                      $result = $this->mappingSkpdTotal($query, $kode_skpd);

                                                                                                                      return (new FastExcel($result))->download("export_jumlah_qrid_sudin.xlsx");
                                                                                                                     
                                                                                                                    }


                                                                                                                    public function top5EventExport(Request $request){
                                                                                                                      $date = Carbon::now();
                                                                                                                      $dateOnly = $date->format('Y-m-d');
                                                                                                                      $year = $date->format('Y');
                                                                                                                      $tahun = $request->year;
                                                                                                                      $kode_skpd = $request->skpd;

                                                                                                                      $query = QrisTransaction::select([
                                                                                                                        'ref_events.nama_event',
                                                                                                                        'skpd2.nama as skpd_penyelenggara',
                                                                                                                        DB::raw(" TO_CHAR(ref_events.JADWAL_PELAKSANAAN_MULAI,'dd/mm/yyyy')|| '  -  '||TO_CHAR(ref_events.JADWAL_PELAKSANAAN_SELESAI,'dd/mm/yyyy') as periode_event"),
                                                                                                                        DB::raw(' count(qris_transaction.id) as jml_trx'),
                                                                                                                        DB::raw(' sum(qris_transaction.trx_amount) as nominal_trans'),
                                                                                                                        \DB::raw("TO_CHAR(ref_events.JADWAL_PELAKSANAAN_MULAI, 'YYYY') as tahun")
                                                                                                                        ])
                                                                                                                        ->join('profil_peserta','qris_transaction.owner_nik','=','profil_peserta.nik')
                                                                                                                        ->join('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id')
                                                                                                                        ->join('peserta_events','qris_transaction.owner_nik','=','peserta_events.nik')
                                                                                                                        ->join('ref_events','peserta_events.event_id','=','ref_events.id')
                                                                                                                        ->leftJoin('ref_skpd as skpd2', 'skpd2.kode', '=', 'ref_events.nama_penyelenggara')
                                                                                                                        ->whereRaw("qris_transaction.owner_nik in ( select nik from peserta_events where event_id = ref_events.id) ")
                                                                                                                        ->whereRaw("qris_transaction.trx_time between ref_events.JADWAL_PELAKSANAAN_MULAI AND ref_events.JADWAL_PELAKSANAAN_SELESAI ")
                                                                                                                        ->whereRaw("ref_events.id not in ('2346','2287','2568','2587','2566','2569')");

                                                                                                                        if ($tahun != 'all') {
                                                                                                                          $query = $query->where(\DB::raw("TO_CHAR(ref_events.created_at, 'YYYY')"), $tahun);
                                                                                                                        }

                                                                                                                        if (!empty($kode_skpd)) {
                                                                                                                          $skpd_ids = $this->mappingSkpd($kode_skpd);

                                                                                                                          if (!auth()->user()->isAdminUmkm()) {
                                                                                                                            $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                                                                                          }
                                                                                                                        }

                                                                                                                        $query = $query
                                                                                                                        ->groupBy('ref_events.nama_event','skpd2.nama','ref_events.JADWAL_PELAKSANAAN_MULAI','ref_events.JADWAL_PELAKSANAAN_SELESAI')
                                                                                                                        ->limit(5)->offset(0)
                                                                                                                        ->orderBy('nominal_trans','DESC');

                                                                                                                        $mapping = $query->get()->map(function ($row) {
                                                                                                                          return[
                                                                                                                            'nama_event' => $row->nama_event,
                                                                                                                            'nama_penyelenggara' =>$row->skpd_penyelenggara,
                                                                                                                            'periode_event' => $row->periode_event,
                                                                                                                            'jml_trx' => $row->jml_trx,
                                                                                                                            'nominal_trans' => number_format($row->nominal_trans,2),
                                                                                                                          ];
                                                                                                                        });

                                                                                                                        return (new FastExcel($mapping))->download("export_top5_event_qris.xlsx");
                                                                                                                      }

                                                                                                                    }
