<?php

namespace App\Http\Controllers\Api\Mobile;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Kurasi;
use App\Models\PenilaianKurasi;
use App\Models\ProfilPeserta;
use App\Models\PesertaKurasi;
use App\Models\PesertaKurasiDetail;
use App\Http\Resources\KurasiAkanResource;
use App\Http\Resources\VerifikasiKeikutsertaanResource;
use App\Http\Resources\HistoryKurasiResource;
use App\Http\Resources\HistoryKurasiAllResource;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class KurasiController extends Controller
{
  //
  public function getKurasiAkan(Request $request){
    $search = $request->get('search');
    // $date = \Carbon\Carbon::now();
    // $year = $date->format('Y');
    // $today = $date->format('Y-m-d');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_kurasi.jadwal_pendaftaran_mulai',
      'nama_kurasi' => 'ref_kurasi.nama_kurasi',
      'penyelenggara' => 'ref_kurasi.penyelenggara',
      'penanggung_jawab' => 'ref_kurasi.penanggung_jawab',
      'jadwal' => 'ref_kurasi.jadwal_pelaksanaan_mulai',
    ];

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
      ->where("ref_kurasi.active", true)
      ->where("ref_kurasi.jenis_kurasi", 2)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_kurasi.nama_kurasi) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(ref_kurasi.lokasi) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(ref_kurasi.penyelenggara) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

      if (!$page) {
        $data = $out->get();
      }
      $data = $out->paginate($perpage);

      $resource = KurasiAkanResource::collection($data);
      return response()->json([
        'data' => $resource,
        'type' => 'success'
      ], 200);
    }

    public function getKurasiVerif(Request $request){
      $id = '84103';
      // $id = optional(auth()->user()->profil)->id;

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
        $resource = VerifikasiKeikutsertaanResource::collection($result);

        return response()->json([
          'data' => $resource,
          'type' => 'success'
        ], 200);

      }

      public function getKurasiHistori(Request $request, $slug){
        $peserta = ProfilPeserta::findBySlug($slug);
        $query = PesertaKurasiDetail::select([
          'peserta_kurasi_detail.*',
          'peserta_kurasi.peserta_id',
          'peserta_kurasi.kurasi_id',
          'peserta_kurasi.created_at as tgl_daftar',
          'peserta_kurasi.status',
          ])
          ->join('peserta_kurasi', 'peserta_kurasi.id', '=', 'peserta_kurasi_detail.peserta_kurasi_id')
          ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kurasi.peserta_id');

          if(auth()->user()->is_peserta) {
            $query = $query->where('profil_peserta.id', $peserta->id);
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
          $resource = auth()->user()->is_peserta ? HistoryKurasiResource::collection($result) : HistoryKurasiAllResource::collection($result);
          return response()->json([
            'data' => $resource,
            'type' => 'success'
          ], 200);
        }

      }
