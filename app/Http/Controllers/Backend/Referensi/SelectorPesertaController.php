<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\ProfilPesertaSelectorResource;

class SelectorPesertaController extends BackendController
{

  public function list(Request $request)
  {
    $search = $request->get('search');
    $skpd_id = $request->get('skpd_id', optional(optional(auth()->user()->profil)->skpd)->id);
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $ktp_dki = $request->get('ktp_dki');

    $column = [
      'created_at' => 'profil_peserta.created_at',
      'nama' => 'profil_peserta.nama',
      'alamat' => 'profil_peserta.alamat',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'profil_peserta.nama' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');

    $query = ProfilPeserta::select([
      'profil_peserta.id',
      'profil_peserta.registrasi_id',
      'profil_peserta.nik',
      'profil_peserta.kk',
      'profil_peserta.email',  //map to user->email
      'profil_peserta.ponsel', //map to user->ponsel
      'profil_peserta.nama',   //map to user->name
      'profil_peserta.jenis_kelamin',
      'profil_peserta.tempat_lahir',
      'profil_peserta.tgl_lahir',
      'profil_peserta.agama',
      'profil_peserta.status_kawin',
      'profil_peserta.status_keluarga',
      'profil_peserta.pendidikan',
      'profil_peserta.pekerjaan',
      'profil_peserta.kewarganegaraan',
      'profil_peserta.alamat', //map to user->alamat
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.kelurahan',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.provinsi',
      'profil_peserta.kode_pos',
      'profil_peserta.domisili_ktp',
      'profil_peserta.domisili_alamat',
      'profil_peserta.domisili_rt',
      'profil_peserta.domisili_rw',
      'profil_peserta.domisili_kelurahan',
      'profil_peserta.domisili_kecamatan',
      'profil_peserta.domisili_kabupaten',
      'profil_peserta.domisili_provinsi',
      'profil_peserta.domisili_kodepos',
      'profil_peserta.filled',
      'profil_peserta.active',
      'profil_peserta.registered_by',
      'profil_peserta.ktp_jakarta',
      'profil_peserta.skpd_id',
      'profil_peserta.is_have_usaha',
      'profil_peserta.created_at',
      'users_reaktivasi.aktivasi_whatsapp as reaktivasi',
      'users_reaktivasi.form_reaktivasi'
    ])
    ->join('users', 'users.username', '=', 'profil_peserta.nik')
    ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->when($ktp_dki, function ($query, $ktp_dki) {
        return $query->where('ktp_jakarta', $ktp_dki);
      })
      ->when($skpd_id, function ($query, $skpd_id) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        return $query->whereIn('ref_skpd.id', $skpd_ids);
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(profil_peserta.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.alamat) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'")
            ;
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    $cache_key = ProfilPeserta::CACHE_TAG . '-listselector-'. $skpd_id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG . $skpd_id])->remember($cache_key, $cache_time, function () use ($page, $query, $perpage) {
      if (!$page) {
        return $query->get();
      }
      return $query->paginate($perpage);
    });

    return ProfilPesertaSelectorResource::collection($data);
  }
}
