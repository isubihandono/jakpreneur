<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Imports\QRISTransactionImport;
use App\Repositories\Contracts\QrisTransactionRepository;
use Illuminate\Http\Request;
use App\Services\QrisNetzme;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Utils\RequestSearchQuery;
use App\Models\QrisTransaction;
use Carbon\Carbon;
use App\Models\ProfilPeserta;

class QRISController extends Controller
{
    /**
     * @var QrisTransactionRepository
     */
    protected $qris;
    protected $qrisNetzmeService;

    /**
     * Create a new controller instance.
     */
    public function __construct(QrisTransactionRepository $qris, QrisNetzme $qrisNetzmeService)
    {
        $this->qris = $qris;
        $this->qrisNetzmeService = $qrisNetzmeService;
    }

    /**
     * Show the Qris Transaction list.
     *
     * @param Request $request
     * @throws \Exception
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function search(Request $request)
    {
        try {

            $query = $this->qris->query();
            if (!empty($request->input('trx_time'))) {
                $query = $query->whereDate('trx_time', '=', $request->input('trx_time'));
            }
            $query = $query->orderBy('trx_time', 'desc');
            $requestSearchQuery = new RequestSearchQuery($request, $query, [
                'merchant_name',
                'trx_id',
                'trx_time',
                'owner_nik'
            ]);

            if ($request->get('exportData')) {
                return $requestSearchQuery->export(
                  [
                    'trx_id',
                    'trx_time',
                    'merchant_name',
                    'terminal_id',
                    'phone_no',
                    'trx_amount',
                    'owner_nik'
                  ],
                  [
                    'ID Transaksi',
                    'Tanggal & Waktu Transaksi',
                    'Nama Merchant',
                    'Terminal ID',
                    'No. Telepon',
                    'Nominal Transaksi',
                    'Nik'
                  ],
                  'qris_transactions'
                );
              }

            $data = $requestSearchQuery->result([
                'id',
                'trx_id',
                'trx_time',
                'merchant_name',
                'terminal_id',
                'phone_no',
                'trx_amount',
                'owner_nik',
                'created_at',
                'updated_at'
            ]);

            foreach($data as $row) {
                $row->trx_amount = "Rp " . number_format($row->trx_amount, 0, ',', '.');
            }
        
            return $data;
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                'status'    => false,
                'message'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the Qris Pendamping Peserta list.
     *
     * @param Request $request
     * @throws \Exception
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function searchTrxPendampingPeserta(Request $request)
    {
        try {
            $pendampingId = isset(auth()->user()->profil) ? auth()->user()->profil->id : null;
            $arrayNik = ProfilPeserta::query()->select('profil_peserta.nik')
                             ->leftJoin('peserta_kelompok_sasaran', 'profil_peserta.id', '=', 'peserta_kelompok_sasaran.peserta_id')
                             ->leftJoin('profil_pendamping', 'peserta_kelompok_sasaran.pendamping_id', '=', 'profil_pendamping.id')
                             ->where('profil_peserta.active', '=', 1)
                             ->where('profil_pendamping.id', '=', $pendampingId)
                             ->pluck('profil_peserta.nik');

            $query = $this->qris->query()->whereIn('owner_nik', $arrayNik)->orderBy('trx_time', 'desc');
            $requestSearchQuery = new RequestSearchQuery($request, $query, [
                'merchant_name',
                'trx_id',
                'trx_time',
                'owner_nik'
            ]);

            if ($request->get('exportData')) {
                return $requestSearchQuery->export(
                  [
                    'trx_id',
                    'trx_time',
                    'merchant_name',
                    'terminal_id',
                    'phone_no',
                    'trx_amount',
                    'owner_nik'
                  ],
                  [
                    'ID Transaksi',
                    'Tanggal & Waktu Transaksi',
                    'Nama Merchant',
                    'Terminal ID',
                    'No. Telepon',
                    'Nominal Transaksi',
                    'Nik'
                  ],
                  'qris_transactions'
                );
              }

            $data = $requestSearchQuery->result([
                'id',
                'trx_id',
                'trx_time',
                'merchant_name',
                'terminal_id',
                'phone_no',
                'trx_amount',
                'owner_nik',
                'created_at',
                'updated_at'
            ]);

            foreach($data as $row) {
                $row->trx_amount = "Rp " . number_format($row->trx_amount, 0, ',', '.');
            }
        
            return $data;
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                'status'    => false,
                'message'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the Peserta Transaction list.
     *
     * @param Request $request
     * @throws \Exception
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function searchTrxPeserta(Request $request)
    {
        try {

            $pesertaNik = isset(auth()->user()->profil) ? auth()->user()->profil->nik : null;
            $query = $this->qris->query()->where('owner_nik', '=', $pesertaNik)->orderBy('trx_time', 'desc');
            $requestSearchQuery = new RequestSearchQuery($request, $query, [
                'merchant_name',
                'trx_id',
                'trx_time',
                'owner_nik'
            ]);

            if ($request->get('exportData')) {
                return $requestSearchQuery->export(
                  [
                    'trx_id',
                    'trx_time',
                    'merchant_name',
                    'terminal_id',
                    'phone_no',
                    'trx_amount',
                    'owner_nik'
                  ],
                  [
                    'ID Transaksi',
                    'Tanggal & Waktu Transaksi',
                    'Nama Merchant',
                    'Terminal ID',
                    'No. Telepon',
                    'Nominal Transaksi',
                    'Nik'
                  ],
                  'qris_transactions'
                );
              }

            $data = $requestSearchQuery->result([
                'id',
                'trx_id',
                'trx_time',
                'merchant_name',
                'terminal_id',
                'phone_no',
                'trx_amount',
                'owner_nik',
                'created_at',
                'updated_at'
            ]);

            foreach($data as $row) {
                $row->trx_amount = "Rp " . number_format($row->trx_amount, 0, ',', '.');
            }
        
            return $data;
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                'status'    => false,
                'message'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Uploads a CSV file and processes its data.
     *
     * @param \Illuminate\Http\Request $request The HTTP request object.
     * @return \Illuminate\Http\JsonResponse The JSON response.
     */
    public function upload(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'csv'   => 'required|mimes:csv,txt'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status'    => false,
                    'message'   => 'File yang didukung harus memiliki format CSV.'
                ], 422);
            }

            $import = new QRISTransactionImport;
            Excel::import($import, $request->file('csv'));

            return response()->json([
                'status'    => true,
                'data'      => null,
                'message'   => 'Berhasil menambahkan '. $import->getRowCount() .' baris data.'
            ], 200);

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                'status'    => false,
                'message'   => "Unexpected error. Invalid data csv"
            ], 500);
        }
    }

    /**
     * Sycn qris transaction
     *
     * @param \Illuminate\Http\Request $request The HTTP request object.
     * @return \Illuminate\Http\JsonResponse The JSON response.
     */
    public function sync(Request $request) 
    {
        try {

            $dateSelected = $request->input('date');
            $response = $this->qrisNetzmeService->getQrisTransaction($dateSelected);
            return response()->json($response);

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                'status'    => false,
                'message'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * qris transaction callback
     *
     * @param \Illuminate\Http\Request $request The HTTP request object.
     * @return \Illuminate\Http\JsonResponse The JSON response.
     */
    public function qrisTRansactionCallback(Request $request) 
    {
        try {
            Log::info('Callback Transaction Date '.$request->input('date'), [$request->input('date')]);

            $data = unserialize($request->input('result'));

            $dateSelected = $request->input('date');
       
            if (empty($dateSelected)) {
                return response()->json([
                    'status'    => false,
                    'data'      => null,
                    'message'   => 'Invalid tanggal transaksi'
                ], 400);
            }

            if (empty($data)) {
                return response()->json([
                    'status'    => false,
                    'data'      => null,
                    'message'   => 'Tidak ada data transaksi'
                ], 400);
            }
            $counter = 0;
            foreach($data as $row) {
                $counter++;
                $trxDate = Carbon::parse($row['ts'])->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s');
             
                $dataInsertOrUpdate = [
                  'trx_time' => $trxDate,
                  'trx_id' => $row['trx_id'],
                  'merchant_name' => $row['merchant_name'],
                  'terminal_id' => $row['terminal_id'],
                  'phone_no' => $row['owner_phone_number'],
                  'trx_amount' => $row['amount_value'],
                  'owner_nik' => $row['owner_nik'],
                  'created_at' => now('Asia/Jakarta'),
                  'updated_at' => now('Asia/Jakarta'),
                ];
                $updateStatus = QrisTransaction::updateOrCreate(['trx_id' => $row['trx_id']], $dataInsertOrUpdate);
            }

            return response()->json([
                'status'    => true,
                'data'      => null,
                'message'   => 'Berhasil melakukan sync, total data '.$counter
            ], 200);

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                'status'    => false,
                'message'   => $e->getMessage()
            ], 500);
        }
    }
}