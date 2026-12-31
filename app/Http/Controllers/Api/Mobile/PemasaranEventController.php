<?php

namespace App\Http\Controllers\Api\Mobile;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Events;
use App\Models\PesertaEvent;
use App\Models\ProfilPeserta;
use App\Models\EventStakeholder;
use App\Models\PesertaKelompokSasaran;
use App\Http\Resources\EventsAkanResource;
use App\Http\Resources\PesertaEventSudahResource;

use Carbon\Carbon;

class PemasaranEventController extends Controller
{
  public function getPemasaranEventAkan(Request $request){
    $search = $request->get('search');
    $jenis = $request->get('jenis');  //jenis pendampingan (offline/online) dari pilihan filter
    $skpd_id =  $request->get('skpd');  //id skpd
    $date = \Carbon\Carbon::now();
    $year = $date->format('Y');
    $today = $date->format('Y-m-d');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_events.pendaftaran_mulai',
      'nama_event' => 'ref_events.nama_event',
      'nama_penyelenggara' => 'ref_events.nama_penyelenggara',
      'penanggung_jawab' => 'ref_events.penanggung_jawab',
      'jadwal' => 'ref_events.jadwal_pelaksanaan_mulai',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_events.pendaftaran_mulai' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = Events::select([
      'ref_events.id',
      'ref_events.nama_event',
      'ref_events.nama_penyelenggara',
      'ref_events.lokasi',
      'ref_events.pembiayaan',
      'ref_events.jadwal_pelaksanaan_mulai',
      'ref_events.jadwal_pelaksanaan_selesai',
      'ref_events.pendaftaran_mulai',
      'ref_events.pendaftaran_selesai',
      'ref_events.deskripsi_event',
      'ref_events.penanggung_jawab',
      'ref_events.phone_penanggung_jawab',
      'ref_events.jumlah_tenan',
      'ref_events.jumlah_pengunjung',
      'ref_events.omset_per_event',
      'ref_events.jumlah_transaksi',
      'ref_events.coverage_media',
      'ref_events.created_by',
      'ref_events.updated_by',
      'ref_events.kasatpel',
      'ref_events.pendamping',
      'ref_events.is_validated',
      'ref_events.validated_by',
      'ref_events.catatan_validasi',
      'ref_events.jenis_pemasaran_id',
      'ref_events.active'
      ])
      ->join('profil_admin', 'profil_admin.nrk', '=', 'ref_events.created_by')
      ->leftJoin('ref_general', 'ref_general.id', '=', 'ref_events.jenis_pemasaran_id')
      // ->join('event_stakeholder', 'event_stakeholder.event_id', '=', 'ref_events.id')
      ->join('ref_skpd', function ($join) use ($year) {
        $join->on('ref_skpd.kode', '=', 'profil_admin.kode_skpd')
        ->where('ref_skpd.tahun_aktif', $year);
      })
      ->where("ref_events.active", true)
      ->where('ref_events.pendaftaran_selesai', '>=', date('Y-m-d H:i:s'))
      ->whereRaw("(ref_events.jenis_pemasaran_id IS NULL OR (ref_general.jenis_referensi = 13 AND ref_general.code = 0))")
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_events.nama_event) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(ref_events.lokasi) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(ref_events.nama_penyelenggara) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);
      $request->merge(['req_today' => $today]);
      $cache_key = Events::CACHE_TAG . '-listakan-' . md5(json_encode($request->all()));
      $cache_time = config('cache.timeout', 60 * 24 * 7);
      $tags = [Events::CACHE_TAG, EventStakeholder::CACHE_TAG];
      $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
        if (!$page) {
          return $out->get();
        }
        return $out->paginate($perpage);
      });

      $resource = EventsAkanResource::collection($data);

      return response()->json([
        'type' => 'success',
        'data' => $resource
      ], 200);
    }

    public function getPemasaranEventVerif(Request $request, $peserta_id){
      $peserta = ProfilPeserta::find($peserta_id);

      $search = $request->get('search');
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
        ->when($search, function ($query, $search) {
          return $query->where(function ($q) use ($search) {
            $q->whereRaw("UPPER(ref_events.nama_event) like '%" . strtoupper($search) . "%'")
              ->orWhereRaw("UPPER(ref_events.lokasi) like '%" . strtoupper($search) . "%'")
              ->orWhereRaw("UPPER(ref_events.nama_penyelenggara) like '%" . strtoupper($search) . "%'");
          });
        })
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

      $resource = PesertaEventSudahResource::collection($data);
      return response()->json([
        'data' => $resource,
        'type' => 'success',
      ], 200);
    }

  }
