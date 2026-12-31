<?php

namespace App\Http\Controllers\Api\Mobile;

use DB;
use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\V2\ProfilUsaha;
use App\Models\PelatihanAngkatan;
use App\Http\Resources\PelatihanAngkatanAkanResource;

class PelatihanController extends Controller
{
  public function listApbd($profilUsahaID, Request $request)
  {

    $getPesertaID = ProfilUsaha::select([
      'users.profil_id as peserta_id'
    ])
    ->join('users', 'users_profil_usaha.user_id','=','users.id')
    ->where('users_profil_usaha.id', $profilUsahaID)->first();

    $idSaya = $getPesertaID['peserta_id'];
    $search = $request->get('search');
    $jenis = $request->get('jenis');  //jenis usaha dari pilihan filter
    $skpd_id =  $request->get('skpd');  //id skpd
    $date = \Carbon\Carbon::now();
    $today = $date->format('Y-m-d H:i:s');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'ref_pelatihan.created_at',
      'nama' => 'ref_pelatihan.nama',
      'skpd' => 'ref_skpd.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_pelatihan.nama' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    // $out = Pelatihan::query()
    $out = PelatihanAngkatan::select([
      'ref_pelatihan_angkatan.id',
      'ref_pelatihan_angkatan.pelatihan_id',
      'ref_pelatihan_angkatan.mulai',
      'ref_pelatihan_angkatan.selesai',
      'ref_pelatihan_angkatan.kuota',
      'ref_pelatihan_angkatan.nama',
      'ref_pelatihan_angkatan.keterangan',
      'ref_pelatihan_angkatan.active',
      'ref_pelatihan_angkatan.created_at',
      ])
      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'ref_pelatihan_angkatan.pelatihan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->whereDate("ref_pelatihan_angkatan.mulai", '>=', $today)
      ->when($jenis, function ($query, $jenis) {
        return $query->where("ref_pelatihan.jenis_usaha_id", '=', $jenis);
      })
      ->when($skpd_id, function ($query, $skpd_id) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        return $query->whereIn('ref_skpd.id', $skpd_ids);
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_pelatihan.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pelatihan_angkatan.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pelatihan.lokasi) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    $request->merge(['req_today' => $today]);
    $cache_key = PelatihanAngkatan::CACHE_TAG . '-apbdakan-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Pelatihan::CACHE_TAG, PelatihanAngkatan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PelatihanAngkatanAkanResource::collection($data);
  }
}
