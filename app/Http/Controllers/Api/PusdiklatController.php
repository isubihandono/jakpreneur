<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ApiPusdiklatResource;
use App\Http\Resources\PesertaProfilUsahaIndexResource;
use App\Models\PesertaProfilUsaha;
use App\Models\ProfilPeserta;
use Illuminate\Support\Facades\DB;

class PusdiklatController extends Controller
{
  public function getUkm(Request $request)
  {
    $input = $request->all();

    $nik = $input['nik'];

    $join = DB::table('peserta_profil_usaha')->select([
      'peserta_profil_usaha.id'
      , 'peserta_profil_usaha.peserta_id AS peserta_id'
      , 'peserta_profil_usaha.nama_usaha AS nama_usaha'
      , 'ref_jenis_usaha.nama AS jenis_usaha'
    ])
    ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_profil_usaha.jenis_usaha')
    ->whereRaw('peserta_profil_usaha.created_at = (select MAX(peserta_profil_usaha.created_at) FROM peserta_profil_usaha WHERE peserta_profil_usaha.peserta_id = peserta_profil_usaha.peserta_id)')
    ->orderBy(
      'peserta_profil_usaha.id',
      'peserta_profil_usaha.peserta_id',
      'peserta_profil_usaha.nama_usaha',
      'ref_jenis_usaha.nama'
    );


    $subJoin = DB::table('peserta_perizinan')->select([
      'peserta_perizinan.id'
      , 'peserta_perizinan.peserta_id'
      , 'peserta_perizinan.alamat_usaha AS alamat_usaha_perizinan'
      , 'peserta_perizinan.nomor AS nomor_perizinana'
      , 'ref_jenis_perizinan.nama AS nama_perizinan'
    ])
    ->leftJoin('ref_jenis_perizinan', 'ref_jenis_perizinan.id', '=', 'peserta_perizinan.jenis_perizinan_id')
    ->whereRaw('peserta_perizinan.id = (select MAX(peserta_perizinan.id) FROM peserta_perizinan WHERE peserta_perizinan.peserta_id = peserta_perizinan.peserta_id)')
    ;



    $query = ProfilPeserta::select([
      'profil_peserta.id'
      , 'profil_peserta.nama'
      , 'profil_peserta.skpd_id'
      , \DB::raw("profil_peserta.tempat_lahir||', '||profil_peserta.tgl_lahir ttl")
      , 'profil_peserta.jenis_kelamin'
      , 'profil_peserta.alamat AS address'
      , 'profil_peserta.kabupaten AS wilayah_id'
      , 'profil_peserta.nik'
      , 'profil_peserta.ponsel AS phone'
      , 'profil_peserta.email'
    ])
    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_pendamping.skpd_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->leftJoin('ref_kabupaten', 'ref_kabupaten.nama', '=', 'profil_peserta.kabupaten')
    ->leftJoinSub($join, 'subQuery', 'subQuery.peserta_id', '=', 'profil_peserta.id')
    ->leftJoinSub($subJoin, 'subSubQuery', 'subSubQuery.peserta_id', '=', 'profil_peserta.id')
    ->where('ref_kelompok_sasaran.active', 1)
    ->where('ref_tahapan.id', 1)
    ->where('profil_peserta.is_have_usaha', 1)
    ->where('profil_peserta.active', 1)
    ->where('profil_peserta.nik', $nik)
    ->orderBy('profil_peserta.id', 'ASC')
    ->get();

    return response(ApiPusdiklatResource::collection($query));


  }


  public function getPendamping(Request $request)
  {

    $input = $request->all();

    $idphl = $input['idphl'];


    $table = \DB::connection(config('database.replica'))->table('profil_pendamping');

    $query = $table->select([
      'profil_pendamping.id',
      'profil_pendamping.nama',
      \DB::raw("profil_pendamping.tempat_lahir||', '||profil_pendamping.tgl_lahir ttl"),
      'profil_pendamping.alamat as addres',
      'ref_kabupaten.id as wilayah_id',
      'profil_pendamping.nik',
      'profil_pendamping.ponsel',
      'profil_pendamping.email'
    ])
    ->leftJoin('ref_kabupaten', 'ref_kabupaten.nama', '=', 'profil_pendamping.kabupaten')
    ->where('profil_pendamping.idphl', $idphl)
    ->first();
    return response([
      'success' => true,
      'message' => 'List Get Pendamping',
      'data' => $query
    ], 200);
  }
}
