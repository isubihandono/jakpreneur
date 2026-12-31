<?php

namespace App\Http\Controllers\Backend\Peserta;

use DB;
use App\Models\Skpd;
use App\Models\Pendampingan;
use Illuminate\Http\Request;
use App\Models\PesertaPendampingan;
use App\Exceptions\GeneralException;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PendampinganResource;
use App\Http\Resources\PesertaPendampinganResource;

class PesertaPendampinganController extends BackendController
{

  public function getPendampinganAkan(Request $request)
  {
    dd('getPendampinganAkan');
    $search = $request->get('search');
    $jenis = $request->get('jenis');  //jenis pendampingan (offline/online) dari pilihan filter
    $skpd_id =  $request->get('skpd');  //id skpd
    $date = \Carbon\Carbon::now();
    $today = $date->format('Y-m-d');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_pendampingan.created_at',
      'nama' => 'ref_pendampingan.nama',
      'skpd' => 'ref_skpd.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_pendampingan.nama' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = Pendampingan::select([
      'ref_pendampingan.id',
      'ref_pendampingan.nama',
      'ref_pendampingan.cara',
      'ref_pendampingan.lokasi',
      'ref_pendampingan.skpd_id',
      'ref_pendampingan.created_by',
      'ref_pendampingan.mulai',
      'ref_pendampingan.selesai',
      'ref_pendampingan.keterangan',
    ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pendampingan.skpd_id')
      ->whereDate("ref_pendampingan.mulai", '>', $today)
      ->when($jenis, function ($query, $jenis) {
        return $query->where("ref_pendampingan.cara", '=', $jenis);
      })
      ->when($skpd_id, function ($query, $skpd_id) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        return $query->whereIn('ref_skpd.id', $skpd_ids);
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_pendampingan.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pendampingan.lokasi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pendampingan.keterangan) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
        });
      })
    //  dd(getQueries($query));
      ->orderBy($orderColumn, $orderDirection);

    $request->merge(['req_today' => $today]);
    $cache_key = Pendampingan::CACHE_TAG . '-akan-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Pendampingan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PendampinganResource::collection($data);
  }

  public function getPendampinganSudah($peserta_id, Request $request)
  {
   // dd('getPendampinganSudah');
    $search = $request->get('search');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_pendampingan.created_at',
      'nama' => 'ref_pendampingan.nama',
      'skpd' => 'ref_skpd.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_pendampingan.nama' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaPendampingan::select([
      'peserta_pendampingan.id',
      'peserta_pendampingan.peserta_id',
      'peserta_pendampingan.pendampingan_id',
      'peserta_pendampingan.status_absensi', //menunggu,hadir,absen
      'peserta_pendampingan.catatan',
      'peserta_pendampingan.created_by',
      ])
      ->join('ref_pendampingan', 'ref_pendampingan.id', '=', 'peserta_pendampingan.pendampingan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pendampingan.skpd_id')
      ->where("peserta_pendampingan.peserta_id", $peserta_id)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_pendampingan.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pendampingan.lokasi) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pendampingan.keterangan) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);


    $request->merge(['req_peserta' => $peserta_id]);
    $cache_key = PesertaPendampingan::CACHE_TAG . '-sudah-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaPendampingan::CACHE_TAG . $peserta_id, Pendampingan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PesertaPendampinganResource::collection($data);
  }

  public function mendaftarPendampingan(Request $request)
  {
    $data = request()->validate([
      'peserta_id' => 'required',
      'peserta_kelompok_sasaran_id' => 'required',
      'pendampingan_id' => 'required',
    ]);

    //cek apakah sedang mengikuti pendampingan
    $pendampingan = PesertaPendampingan::query()
      ->join('ref_pendampingan', 'ref_pendampingan.id', '=', 'peserta_pendampingan.pendampingan_id')
      ->where('peserta_id', $request->peserta_id)
      ->where('ref_pendampingan.mulai', '>', \Carbon\Carbon::now())
      ->where('status_absensi', 'menunggu')
      ->first();
    if ($pendampingan) return response()->json(['status' => false, 'message' => 'Pendaftaran Pendampingan Tidak Dapat Diproses! Peserta sedang mengikuti pendampingan.'], 504);

    //cek apakah jadwal masih belum lewat
    $pendampingan = Pendampingan::find($request->pendampingan_id);
    if ($pendampingan->mulai->lte(\Carbon\Carbon::now())) return response()->json(['status' => false, 'message' => 'Pendaftaran Pendampingan Tidak Dapat Diproses! Jadwal pendampingan sudah dimulai.'], 504);
    
    //cek apakah quota masih tersedia
    $peserta = PesertaPendampingan::where('pendampingan_id', $request->pendampingan_id)->count();
    $quota = $pendampingan ? $pendampingan->quota - $peserta : 0;
    if ($quota <= 0)  return response()->json(['status' => false, 'message' => 'Pendaftaran Pendampingan Tidak Dapat Diproses! Quota peserta sudah penuh.'], 504);

    try {
      $user_id = auth()->user()->id;
      $in = array_merge($data, ['created_by' => $user_id]);
      $saved = PesertaPendampingan::create($in);
    } catch (\Exception $ex) {
      // \Log::debug('Error Saving data Pendaftaran Pendampingan! ' . $ex->getMessage());
      return response()->json(['status' => false, 'message' => 'Pendaftaran Pendampingan Peserta GAGAL disimpan! ' . $ex->getMessage()], 504);
    }

    return $saved ? response()->json(['status' => true, 'message' => 'Pendaftaran Pendampingan Peserta BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Pendaftaran Pendampingan Peserta GAGAL disimpan!'], 504);
  }

  public function destroy(PesertaPendampingan $model, Request $request)
  {
    // $this->authorize('Manage Content');

    $deleted = $model->delete();

    return $deleted ? response()->json(['status' => true, 'data' => new PesertaPendampinganResource($model), 'message' => 'Data pendaftaran pendampingan BERHASIL dihapus!'], 200) : response()->json(['status' => false, 'message' => 'Data pendaftaran pendampingan GAGAL dihapus!'], 504);
  }
}
