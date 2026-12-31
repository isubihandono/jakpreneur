<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\Skpd;
use App\Models\Events;
use App\Models\PesertaEvent;
use Illuminate\Http\Request;
use App\Models\EventStakeholder;
use Illuminate\Support\Facades\DB;
use App\Models\EventPesertaIndikator;
use App\Http\Resources\EventsInfoResource;
use App\Http\Resources\PesertaEventListResource;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PesertaTahapanRepository;

class EventPemasaranController extends BackendController
{
  protected $peserta_tahapan;

  public function __construct(PesertaTahapanRepository $peserta_tahapan)
  {
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function list(Request $request)
  {
    $search = $request->get('search');
    $skpd_id = $request->get('skpd_id', optional(optional(auth()->user()->profil)->skpd)->id);
    $skpd_kode = auth()->user()->profil->skpd->kode;
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $tahun = $request->get('tahun', date('Y'));
    $profil_id = auth()->user()->profil_id;
    $column = [
      'created_at' => 'event_stakeholder.created_at',
      'nama' => 'ref_events.nama_event',
      'lokasi' => 'ref_events.lokasi',
      'skpd' => 'ref_skpd.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_events.id' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'DESC');

    $query = Events::select([
      'ref_events.id',
      'ref_events.nama_event',
      'ref_events.nama_penyelenggara',
      'ref_events.jadwal_pelaksanaan_mulai',
      'ref_events.jadwal_pelaksanaan_selesai',
      'ref_events.lokasi',
      'ref_events.pembiayaan',
      'ref_events.penanggung_jawab',
      'ref_events.phone_penanggung_jawab',
      'ref_events.jumlah_tenan',
      'ref_events.jumlah_pengunjung',
      'ref_events.omset_per_event',
      'ref_events.jumlah_transaksi',
      'ref_events.coverage_media',
      'ref_events.created_by',
      'ref_events.updated_by',
      'ref_events.active',
      'ref_events.is_validated',
      'ref_events.kasatpel',
      'ref_events.pendamping',
      'ref_events.catatan_validasi',
      'ref_events.validated_by',
      DB::raw('TO_CHAR("REF_EVENTS"."DESKRIPSI_EVENT")'),
      'ref_events.pendaftaran_mulai',
      'ref_events.pendaftaran_selesai',
      'ref_events.created_at'
    ])
      // ->join('event_stakeholder', 'event_stakeholder.event_id', '=', 'ref_events.id')
      ->leftJoin('ref_skpd', DB::raw(config('database.default') == 'mysql' ? 'ref_skpd.kode' : 'CAST("REF_SKPD"."KODE" as VARCHAR2(191))'), '=', 'REF_EVENTS.NAMA_PENYELENGGARA')
      ->when($tahun, function ($query, $tahun) {
        return $query->whereRaw(config('database.default') == 'mysql' ?
          \DB::raw('YEAR(ref_events.jadwal_pelaksanaan_mulai) = ' . $tahun) : \DB::raw('EXTRACT(YEAR FROM ref_events.jadwal_pelaksanaan_mulai) = ' . $tahun));
      })
      // ->when($skpd_id, function ($query, $skpd_id) {
      //   $skpd = Skpd::find($skpd_id);
      //   $skpd_ids = $this->mappingSkpd($skpd->kode);
      //   return $query->whereIn('ref_skpd.id', $skpd_ids);
      // })
      ->where('ref_skpd.kode', $skpd_kode)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_events.nama_event) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_events.lokasi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
        });
      });

      if(auth()->user()->isPendamping()) {
        $query = $query->orWhereRaw("INSTR(ref_events.pendamping, $profil_id) > 0");
      }

      if (auth()->user()->is_tugas == 2) {
        $query = $query->orWhereRaw("INSTR(ref_events.pendamping, $profil_id) > 0");
      }

      $query = $query
      ->groupBy([
        'ref_events.id',
        'ref_events.nama_event',
        'ref_events.nama_penyelenggara',
        'ref_events.jadwal_pelaksanaan_mulai',
        'ref_events.jadwal_pelaksanaan_selesai',
        'ref_events.lokasi',
        'ref_events.pembiayaan',
        'ref_events.penanggung_jawab',
        'ref_events.phone_penanggung_jawab',
        'ref_events.jumlah_tenan',
        'ref_events.jumlah_pengunjung',
        'ref_events.omset_per_event',
        'ref_events.jumlah_transaksi',
        'ref_events.coverage_media',
        'ref_events.created_by',
        'ref_events.updated_by',
        'ref_events.active',
        'ref_events.is_validated',
        'ref_events.kasatpel',
        'ref_events.pendamping',
        'ref_events.catatan_validasi',
        'ref_events.validated_by',
        DB::raw('TO_CHAR("REF_EVENTS"."DESKRIPSI_EVENT")'),
        'ref_events.pendaftaran_mulai',
        'ref_events.pendaftaran_selesai',
        'ref_events.created_at'
        ])
      ->orderBy($orderColumn, $orderDirection);

      // dd($query->toSql(), $query->getBindings());

    $cache_key = Events::CACHE_TAG . '-list-' . $skpd_id . $profil_id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $tags = [Events::CACHE_TAG];
    $data = cache()->tags($tags)->remember($cache_key, $cache_time, function () use ($page, $query, $perpage) {
      if (!$page) {
        return $query->get();
      }
      return $query->paginate($perpage);
    });

    return EventsInfoResource::collection($data);
  }

  public function listPeserta(Events $model, Request $request)
  {
    $search = $request->get('search');
    $skpd_id = $request->get('skpd_id', optional(optional(auth()->user()->profil)->skpd)->id);
    $skpd_kode = auth()->user()->profil->skpd->kode;
    $profil_id = auth()->user()->profil_id;
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'peserta_events.created_at',
      'nama' => 'peserta_events.nama',
      'terdaftar_pkt' => 'peserta_events.terdaftar_pkt',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'peserta_events.nama' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaEvent::select([
      'peserta_events.id',
      'peserta_events.nik',
      'peserta_events.nama',
      'peserta_events.ponsel',
      'peserta_events.jenis_kelamin',
      'peserta_events.skpd_pembina',
      'peserta_events.event_id',
      'peserta_events.terdaftar_pkt',
      'peserta_events.created_by',
      'peserta_events.stakeholder_id',
      'peserta_events.created_at',
      'peserta_events.profil_usaha_id',
      'peserta_events.is_validated',
      'peserta_events.catatan_validasi',
      'peserta_events.validated_by',
      'users_profil_usaha.nama_komersil',
      'users_profil_usaha.alamat_usaha',
      'users_profil_usaha.jenis_usaha',

    ])
      // ->join('event_stakeholder', 'event_stakeholder.id', '=', 'peserta_events.stakeholder_id')
      ->join('ref_events', 'ref_events.id', '=', 'peserta_events.event_id')
      ->join('profil_peserta', 'peserta_events.nik', '=', 'profil_peserta.nik')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->join('ref_skpd', 'ref_skpd.id','=','profil_pendamping.skpd_id')
      ->join('users_profil_usaha', 'peserta_events.profil_usaha_id','=','users_profil_usaha.id')
      //->join('ref_skpd', DB::raw(config('database.default') == 'mysql' ? 'ref_skpd.kode' : 'CAST("REF_SKPD"."KODE" as VARCHAR2(191))'), '=', 'REF_EVENTS.NAMA_PENYELENGGARA')
      ->where('ref_skpd.tahun_aktif', date("Y"))
      // ->where('ref_skpd.kode', $skpd_kode)
      // ->when($skpd_id, function ($query, $skpd_id) use ($request, $model) {
      //   $skpd = Skpd::find($skpd_id);
      //   $skpd_ids = $this->mappingSkpd($skpd->kode);
      //   $query = $query->where('peserta_events.event_id', $model->id);
      //   if (!auth()->user()->isAdminUmkm()) {
      //     $request->merge(['req_skpd_ids' => $skpd_ids]);
      //     return $query->whereIn('ref_skpd.id', $skpd_ids);
      //   }
      //   return $query;
      // })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(peserta_events.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(peserta_events.nik) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(peserta_events.alamat) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(peserta_events.nama_usaha) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(peserta_events.alamat_usaha) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
        });
      });

      if (auth()->user()->isPendamping()) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        $out = $out->where(function ($q) use ($model, $profil_id, $skpd_ids) {
          $q = $q->where('peserta_events.event_id', $model->id);
          // ->whereRaw("INSTR(ref_events.pendamping, $profil_id) > 0")
          // ->orWhereIn('ref_skpd.id', $skpd_ids);
        });
      }

      if (auth()->user()->profil->is_tugas == 2) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        $out = $out->where(function ($q) use ($model, $profil_id, $skpd_ids) {
          $q = $q->where('peserta_events.event_id', $model->id);
            // ->whereRaw("INSTR(ref_events.pendamping, $profil_id) > 0")
        });
      }

      $out = $out->orderBy($orderColumn, $orderDirection);
      // dd($out->toSql(), $out->getBindings());
   // dd(getQueries($out));  

    $cache_key = PesertaEvent::CACHE_TAG . '-list-' . $model->id . $profil_id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaEvent::CACHE_TAG . $model->id])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PesertaEventListResource::collection($data);
  }

  public function addPeserta(Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'nik' => 'required',
      'nama' => 'required',
      'ponsel' => 'required',
      'jenis_kelamin' => 'nullable',
      'tempat_lahir' => 'nullable',
      'tgl_lahir' => 'nullable',
      'agama' => 'nullable',
      'status_kawin' => 'nullable',
      'status_keluarga' => 'nullable',
      'pendidikan' => 'nullable',
      'pekerjaan' => 'nullable',
      'alamat' => 'nullable',
      'alamat_usaha' => 'nullable',
      'nama_usaha' => 'nullable',
      'jenis_usaha' => 'nullable',
      'skpd_pembina' => 'nullable',
      'event_id' => 'required',
      'terdaftar_pkt' => 'required',
      'created_by' => auth()->user()->id,
      'stakeholder_id' => 'required',
    ]);

    try {
      $saved = PesertaEvent::create($data);
      return $saved ? response()->json(['status' => true, 'data' => new PesertaEventListResource($saved), 'message' => 'Tambah peserta pelatihan BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Tambah peserta pelatihan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Tambah peserta pelatihan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  public function indikatorPeserta(PesertaEvent $model, Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'peserta_event_id' => 'required',
      'omset' => 'required',
      'jumlah_transaksi' => 'required',
      'created_by' => auth()->user()->id,
      'is_validated' => 'nullable',
      'validated_by' => auth()->user()->id,
      'catatan_validasi' => 'nullable',
    ]);

    try {
      $saved = EventPesertaIndikator::create($data);

      if (!$saved) return response()->json(['status' => false, 'message' => 'Input Indikator Event Pemasaran GAGAL disimpan!'], 504);
      if ($model->terdaftar_pkt) {
        $peserta = $model->peserta;
        $pks = $peserta->kelompok_sasaran_active;
        if ($peserta && $pks) {
          $this->peserta_tahapan->inputTahapan(5, $peserta->id, $pks->id);
        }
      }
      return response()->json(['status' => true, 'data' => new PesertaEventListResource($model), 'message' => 'Input Indikator Event Pemasaran BERHASIL disimpan!'], 200);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Input Indikator Event Pemasaran GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  public function deletePeserta(PesertaEvent $model)
  {
    $dataPeserta = PesertaEvent::where('id', $model->id)->first();
    $data2 = EventPesertaIndikator::where('peserta_event_id', $dataPeserta->id)->first();
    if($data2){
      return response()->json([
        'status' => false,
        'data' => new PesertaEventListResource($model),
        'message'    => 'Peserta sudah melakukan input Omset, Hapus tidak bisa dilakukan!'
      ], 200);
    }else{
      $dataPeserta->delete();

      if ($model->terdaftar_pkt) {
        $data = PesertaEvent::where('nik', $model->nik)->where('is_validated', true)->first();
        if ($data) {
          $peserta = $data->peserta;
          $pks = $peserta->kelompok_sasaran_active;
          if ($peserta && $pks) {
            $this->peserta_tahapan->removeTahapan(5, $peserta->id, $pks->id);
          }
        }
      }

      if($dataPeserta){
        return response()->json([
          'status' => true,
          'data' => new PesertaEventListResource($model),
          'message'    => 'Data pendaftaran Event Pemasaran BERHASIL dihapus!'
        ], 200);
      }else{
        return response()->json([
          'status' => false,
          'data' => new PesertaEventListResource($model),
          'message'    => 'Data pendaftaran Event Pemasaran GAGAL dihapus!'
        ], 200);
      }
    }
  }
}
