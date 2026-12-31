<?php

namespace App\Repositories;

use DB;
use App\Models\PesertaPelatihan;
/**
 * Class LaporanRepository.
 */
class LaporanRepository
{
  public function LaporanByWilayah($request)
  {
    $bulan = $request->input('bulan') ? $request->input('bulan') : null;
    $tahun = $request->input('tahun') ? $request->input('tahun') : null;
    $kode_skpd = $request->input('skpd') ? $request->input('skpd') : null;
    $jenis = $request->input('jenis') ? $request->input('jenis') : null;

    if ($jenis == 'kecamatan') {
      $lokasi = \DB::raw('peserta_pra_pkt.nama_kec as lokasi');
      $lokasi_pkt = \DB::raw('profil_peserta.kecamatan as lokasi');
      $sub_lokasi = 'kec';
    }

    $out_pra = \DB::table('peserta_pra_pkt')
      ->select([
        \DB::raw('"' . $sub_lokasi . '" as sub_lokasi'),
        $lokasi,
        \DB::raw('peserta_pra_pkt.jenis_kelamin as gender'),
        \DB::raw('ref_kelompok_sasaran.id as kelompok_sasaran_urutan'),
        \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
        \DB::raw('ref_tahapan.urutan as urutan_tahapan'),
        \DB::raw('ref_tahapan.nama as tahapan'),
        \DB::raw('count(peserta_pra_pkt.id) as jumlah'),
      ])
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
      ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
      ->where('ref_tahapan.active', true)
      ->where('ref_kelompok_sasaran.active', true);

    if (!empty($kode_skpd) && $kode_skpd != 'all') {
      $kode_skpd = str_replace('000','%',$kode_skpd);
      $out_pra = $out_pra->where('peserta_pra_pkt.kode_skpd', 'like', $kode_skpd);
    }

    if ($tahun != '2018') {
      $out_pra = $out_pra->where('peserta_pra_pkt.created_at', 1);
    }

    // if ($jenis == 'kecamatan') {
    //   $out_pra = $out_pra->where('peserta_pra_pkt.nama_kec', $filter)
    //   ->groupBy('peserta_pra_pkt.nama_kel');
    // }

    $out_pra = $out_pra->groupBy('peserta_pra_pkt.jenis_kelamin')
    ->groupBy('peserta_pra_pkt.nama_kec')
    ->groupBy('ref_kelompok_sasaran.id')
    ->groupBy('ref_tahapan.id');

    $out_pra = $out_pra
    ->orderBy('lokasi', 'asc')
    ->orderBy('urutan_tahapan', 'asc')
    ->get();

    // return $out_pra;

    //select peserta_kelompok_sasaran_id, max(tahapan_id) as tid from peserta_tahapan GROUP BY peserta_id
    $peserta_tahapan = \DB::table('peserta_tahapan')
      ->select([
        'peserta_tahapan.peserta_id',
        \DB::raw('max(tahapan_id) as tid')
      ])
      ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ;

    if (!empty($kode_skpd) && $kode_skpd != 'all') {
      $kode_skpd = str_replace('000','%',$kode_skpd);
      $peserta_tahapan = $peserta_tahapan->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
        ->where('ref_skpd.kode', 'like', $kode_skpd);
    }

    if (auth()->user()->isKasatpel()){
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $peserta_tahapan = $peserta_tahapan->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()){
      $pendamping_id = optional(auth()->user()->profil)->id;
      $peserta_tahapan = $peserta_tahapan->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    if ($tahun < '2019' && $tahun != '') {
     $peserta_tahapan = $peserta_tahapan->where('peserta_tahapan.created_at', 1);
    } else {
      if($bulan){
        $peserta_tahapan = $peserta_tahapan->whereMonth('peserta_tahapan.created_at', $bulan);
      }
      if($tahun){
        $peserta_tahapan = $peserta_tahapan->whereYear('peserta_tahapan.created_at', $tahun);
      }
    }

    $peserta_tahapan = $peserta_tahapan->groupBy('peserta_tahapan.peserta_id');

    $tahapan_terakhir = \DB::table('ref_tahapan')
      ->joinSub($peserta_tahapan, 'pt', function ($join) {
        $join->on('pt.tid', '=', 'ref_tahapan.id');
      })
      ->where('active', true);

    $peserta_kelompok_sasaran = DB::table('peserta_kelompok_sasaran')
    ->select([
      \DB::raw('peserta_kelompok_sasaran.peserta_id'),
      \DB::raw('MAX(peserta_kelompok_sasaran.id) AS id'),
      \DB::raw('MAX(`peserta_kelompok_sasaran`.`kelompok_sasaran_id`) AS kelompok_sasaran_id'),
      \DB::raw('MAX(peserta_kelompok_sasaran.created_at) AS created_at'),
      ])
    ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');;

    if (!empty($kode_skpd) && $kode_skpd != 'all') {
      $kode_skpd = str_replace('000','%',$kode_skpd);
      $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->where('ref_skpd.kode', 'like', $kode_skpd);
    }

    if (auth()->user()->isKasatpel()){
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()){
      $pendamping_id = optional(auth()->user()->profil)->id;
      $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    if($tahun < '2019' && $tahun != ''){
      $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->where('peserta_kelompok_sasaran.created_at', 1);
    }
    else {
      if($bulan){
        $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->whereMonth('peserta_kelompok_sasaran.created_at', $bulan);
      }
      if($tahun){
        $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->whereYear('peserta_kelompok_sasaran.created_at', $tahun);
      }
    }

    $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->groupBy('peserta_kelompok_sasaran.peserta_id');

    $out_pkt = \DB::table('profil_peserta')
      ->select([
        \DB::raw('"' . $sub_lokasi . '" as sub_lokasi'),
        $lokasi_pkt,
        // \DB::raw('profil_peserta.jenis_kelamin as gender'),
        \DB::raw('ref_kelompok_sasaran.id as kelompok_sasaran_urutan'),
        \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
        \DB::raw('tahapan.urutan as urutan_tahapan'),
        \DB::raw('tahapan.nama as tahapan'),
        \DB::raw('count(profil_peserta.id) as jumlah'),
      ])
      ->joinSub($peserta_kelompok_sasaran, 'peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
        $join->on('tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id');
      });

    // if (!empty($kode_skpd)) {
    //   $out_pkt = $out_pkt->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
    //     ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
    //     ->where('ref_skpd.kode', $kode_skpd);
    // }

    $out_pkt = $out_pkt->where('ref_kelompok_sasaran.active', true);

    // if ($jenis == 'kecamatan') {
    //   $out_pkt = $out_pkt->where('profil_peserta.kecamatan', $filter)
    //     ->groupBy('profil_peserta.kelurahan');
    // }

    $out_pkt = $out_pkt->groupBy('profil_peserta.kecamatan')
      // ->groupBy('profil_peserta.jenis_kelamin')
      ->groupBy('ref_kelompok_sasaran.id')
      ->groupBy('tahapan.id');

    $out_pkt = $out_pkt->orderBy('lokasi', 'asc')
    ->orderBy('urutan_tahapan', 'asc')
    ->get();

    $wilayah = $out_pkt->merge($out_pra);
    $map = $wilayah->map(function ($row) {
      return [
        'lokasi' => $row->lokasi,
        'tahapan' => $row->tahapan,
        'jumlah' => $row->jumlah
      ];
    });

    return $map->all();
  }

  // =======================================================================================
  public function laporanFilter($request)
  {
    $bulan = $request->input('bulan') ? $request->input('bulan') : null;
    $tahun = $request->input('tahun') ? $request->input('tahun') : null;
    $kode_skpd = $request->input('skpd') ? $request->input('skpd') : null;
    $jenis = $request->input('jenis') ? $request->input('jenis') : null;

    $tahapan_terakhir = null;

    if($jenis == 'tahapan'){
      $out_pra = \DB::table('peserta_pra_pkt')
        ->select([
          \DB::raw('ref_skpd.kode as kode_skpd'),
          \DB::raw('ref_skpd.nama as skpd'),
          \DB::raw('ref_tahapan.urutan as urutan_tahapan'),
          \DB::raw('ref_tahapan.nama as tahapan'),
          \DB::raw('count(peserta_pra_pkt.id) as jumlah'),
        ])
        ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
        ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
        ->where('ref_tahapan.active', true)
        ->where('ref_kelompok_sasaran.active', true);
    }
    else if($jenis == 'harapan_bergabung'){
      $out_pra = \DB::table('peserta_pra_pkt')
        ->select([
          \DB::raw('ref_skpd.kode as kode_skpd'),
          \DB::raw('ref_skpd.nama as skpd'),
          \DB::raw('ref_kelompok_sasaran.id as kelompok_sasaran_urutan'),
          \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
          \DB::raw('count(peserta_pra_pkt.id) as jumlah'),
        ])
        ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', true);
    }
    else if($jenis == 'gender') {
      $out_pra = \DB::table('peserta_pra_pkt')
        ->select([
          \DB::raw('ref_skpd.kode as kode_skpd'),
          \DB::raw('ref_skpd.nama as skpd'),
          \DB::raw('peserta_pra_pkt.jenis_kelamin as gender'),
          \DB::raw('count(peserta_pra_pkt.id) as jumlah'),
        ])
        ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', true);
    }
    else if($jenis == 'pendamping' || $jenis == 'kasatpel') {
      $out_pra = \DB::table('peserta_pra_pkt')
        ->select([
          \DB::raw('ref_skpd.kode as kode_skpd'),
          \DB::raw('ref_skpd.nama as skpd'),
          \DB::raw('count(peserta_pra_pkt.id) as jumlah'),
        ])
        ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', true);
    }

    if (!empty($kode_skpd) && $kode_skpd != 'all') {
      $kode_skpd = str_replace('000','%',$kode_skpd);
      $out_pra = $out_pra->where('peserta_pra_pkt.kode_skpd', 'like', $kode_skpd);
    }

    if ($tahun != '2018') {
      $out_pra = $out_pra->where('peserta_pra_pkt.created_at', 1);
    }

    $out_pra = $out_pra->groupBy('ref_skpd.id');

    if($jenis == 'tahapan'){
      $out_pra = $out_pra->groupBy('ref_tahapan.id');
    }
    else if($jenis == 'harapan_bergabung'){
      $out_pra = $out_pra->groupBy('ref_kelompok_sasaran.id');
    }
    else if($jenis == 'gender'){
      $out_pra = $out_pra->groupBy('peserta_pra_pkt.jenis_kelamin');
    }

    if($kode_skpd && $kode_skpd != 'all'){
      $out_pra = $out_pra->orderBy('jumlah', 'desc');
    }
    else {
      $out_pra = $out_pra->orderBy('skpd', 'asc');
      if($jenis == 'tahapan'){
        $out_pra = $out_pra->orderBy('urutan_tahapan', 'asc');
      }
      else if($jenis == 'harapan_bergabung'){
        $out_pra = $out_pra->orderBy('kelompok_sasaran_urutan', 'asc');
      }
      else if($jenis == 'gender'){
        $out_pra = $out_pra->orderBy('jenis_kelamin', 'asc');
      }
    }

    $out_pra = $out_pra->get();
    // return $out_pra;

    //kita perlu mengetahui tahapan terakhir dari peserta pkt
    //pertama kita cari tahapan peserta terakhir
    //select peserta_kelompok_sasaran_id, max(tahapan_id) as tid from peserta_tahapan GROUP BY peserta_id
    if($jenis == 'tahapan'){
      $peserta_tahapan = \DB::table('peserta_tahapan')
        ->select([
          'peserta_tahapan.peserta_id',
          \DB::raw('max(tahapan_id) as tid')
        ])
        ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_tahapan.peserta_id')
        ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ;

      if (!empty($kode_skpd) && $kode_skpd != 'all') {
        $kode_skpd = str_replace('000','%',$kode_skpd);
        $peserta_tahapan = $peserta_tahapan->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
          ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
          ->where('ref_skpd.kode', 'like', $kode_skpd);
      }

      if (auth()->user()->isKasatpel()){
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $peserta_tahapan = $peserta_tahapan->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()){
        $pendamping_id = optional(auth()->user()->profil)->id;
        $peserta_tahapan = $peserta_tahapan->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }

      if ($tahun < '2019' && $tahun != '') {
        $peserta_tahapan = $peserta_tahapan->where('peserta_kelompok_sasaran.created_at', 1);
      } else {
        if($bulan){
          $peserta_tahapan = $peserta_tahapan->whereMonth('peserta_kelompok_sasaran.created_at', $bulan);
        }
        if($tahun){
          $peserta_tahapan = $peserta_tahapan->whereYear('peserta_kelompok_sasaran.created_at', $tahun);
        }
      }

      $peserta_tahapan = $peserta_tahapan->groupBy('peserta_tahapan.peserta_id');

      //berikutnya kita cari tahu tahapan terakhir itu apa
      $tahapan_terakhir = \DB::table('ref_tahapan')
        ->joinSub($peserta_tahapan, 'pt', function ($join) {
          $join->on('pt.tid', '=', 'ref_tahapan.id');
        })
        ->where('active', true);
    }

    // return $tahapan_terakhir->get();
    if($jenis == 'pendamping'){
      $peserta_kelompok_sasaran = DB::table('peserta_kelompok_sasaran')
        ->select([
          \DB::raw('profil_pendamping.idphl as idphl'),
          \DB::raw('profil_pendamping.nama as pendamping_nama'),
          \DB::raw('peserta_kelompok_sasaran.peserta_id'),
          \DB::raw('peserta_kelompok_sasaran.pendamping_id'),
          \DB::raw('MAX(peserta_kelompok_sasaran.id) AS id'),
          \DB::raw('MAX(`peserta_kelompok_sasaran`.`kelompok_sasaran_id`) AS kelompok_sasaran_id'),
          \DB::raw('MAX(peserta_kelompok_sasaran.created_at) AS created_at'),
          ])
        ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');;
    }
    else if($jenis == 'kasatpel'){
      $peserta_kelompok_sasaran = DB::table('peserta_kelompok_sasaran')
        ->select([
          \DB::raw('profil_kasatpel.nrk as nrk'),
          \DB::raw('profil_kasatpel.nama as kasatpel_nama'),
          \DB::raw('peserta_kelompok_sasaran.peserta_id'),
          \DB::raw('MAX(peserta_kelompok_sasaran.id) AS id'),
          \DB::raw('MAX(`peserta_kelompok_sasaran`.`kelompok_sasaran_id`) AS kelompok_sasaran_id'),
          \DB::raw('MAX(peserta_kelompok_sasaran.created_at) AS created_at'),
          ])
        ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');
    }
    else {
      $peserta_kelompok_sasaran = DB::table('peserta_kelompok_sasaran')
        ->select([
          \DB::raw('peserta_kelompok_sasaran.peserta_id'),
          \DB::raw('MAX(peserta_kelompok_sasaran.id) AS id'),
          \DB::raw('MAX(`peserta_kelompok_sasaran`.`kelompok_sasaran_id`) AS kelompok_sasaran_id'),
          \DB::raw('MAX(peserta_kelompok_sasaran.created_at) AS created_at'),
          ])
        ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');;
    }

    if (!empty($kode_skpd) && $kode_skpd != 'all') {
      $kode_skpd = str_replace('000','%',$kode_skpd);
      $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
      ->where('ref_skpd.kode', 'like', $kode_skpd);
    }

    if (auth()->user()->isKasatpel()){
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()){
      $pendamping_id = optional(auth()->user()->profil)->id;
      $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    if ($tahun < '2019' && $tahun != '') {
      $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->where('peserta_kelompok_sasaran.created_at', 1);
    } else {
      if($bulan){
        $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->whereMonth('peserta_kelompok_sasaran.created_at', $bulan);
      }
      if($tahun){
        $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->whereYear('peserta_kelompok_sasaran.created_at', $tahun);
      }
    }
    if($jenis == 'pendamping'){
      $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->groupBy('peserta_kelompok_sasaran.peserta_id')
      ->groupBy('idphl')
      ->groupBy('peserta_kelompok_sasaran.pendamping_id')
      ->groupBy('pendamping_nama');
    }
    else if($jenis == 'kasatpel'){
      $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->groupBy('peserta_kelompok_sasaran.peserta_id')
      ->groupBy('nrk')
      ->groupBy('kasatpel_nama');
    }
    else {
      $peserta_kelompok_sasaran = $peserta_kelompok_sasaran->groupBy('peserta_kelompok_sasaran.peserta_id');
    }

    //ambil pivot dari peserta pkt berdasarkan peserta_tahapan terakhir
    if($jenis == 'tahapan'){
      $out_pkt = \DB::table('profil_peserta')
        ->select([
          \DB::raw('ref_skpd.kode as kode_skpd'),
          \DB::raw('ref_skpd.nama as skpd'),
          \DB::raw('tahapan.urutan as urutan_tahapan'),
          \DB::raw('tahapan.nama as tahapan'),
          \DB::raw('count(profil_peserta.id) as jumlah'),
        ])
        ->joinSub($peserta_kelompok_sasaran, 'peserta_kelompok_sasaran', function ($join) {
          $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
        })
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id');

        if($tahapan_terakhir){
          $out_pkt = $out_pkt->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
            $join->on('tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id');
          });
        }

      $out_pkt = $out_pkt->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
        ->where('ref_kelompok_sasaran.active', true)
        ->where('ref_skpd.active', true);
    }
    else if($jenis == 'harapan_bergabung'){
      $out_pkt = \DB::table('profil_peserta')
        ->select([
          \DB::raw('ref_skpd.kode as kode_skpd'),
          \DB::raw('ref_skpd.nama as skpd'),
          \DB::raw('ref_kelompok_sasaran.id as kelompok_sasaran_urutan'),
          \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
          \DB::raw('count(profil_peserta.id) as jumlah'),
        ])
        ->joinSub($peserta_kelompok_sasaran, 'peserta_kelompok_sasaran', function ($join) {
          $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
        })
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
        ->where('ref_kelompok_sasaran.active', true)
        ->where('ref_skpd.active', true);
        // ->where('ref_skpd.is_skpd', true);
    }
    else if($jenis == 'gender'){
      $out_pkt = \DB::table('profil_peserta')
        ->select([
          \DB::raw('ref_skpd.kode as kode_skpd'),
          \DB::raw('ref_skpd.nama as skpd'),
          \DB::raw('profil_peserta.jenis_kelamin as gender'),
          \DB::raw('count(profil_peserta.id) as jumlah'),
        ])
        ->joinSub($peserta_kelompok_sasaran, 'peserta_kelompok_sasaran', function ($join) {
          $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
        })
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
        ->where('ref_kelompok_sasaran.active', true)
        ->where('ref_skpd.active', true);
        // ->where('ref_skpd.is_skpd', true);
    }
    else if($jenis == 'pendamping'){
      $out_pkt = \DB::table('profil_peserta')
        ->select([
          \DB::raw('ref_skpd.kode as kode_skpd'),
          \DB::raw('ref_skpd.nama as skpd'),
          \DB::raw('idphl'),
          \DB::raw('pendamping_nama'),
          \DB::raw('count(profil_peserta.id) as jumlah'),
        ])
        ->joinSub($peserta_kelompok_sasaran, 'peserta_kelompok_sasaran', function ($join) {
          $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
        })
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
        ->where('ref_kelompok_sasaran.active', true)
        ->where('ref_skpd.active', true)
        // ->where('ref_skpd.is_skpd', true)
        ->whereNotNull('idphl');
    }
    else if($jenis == 'kasatpel'){
      $out_pkt = \DB::table('profil_peserta')
        ->select([
          \DB::raw('ref_skpd.kode as kode_skpd'),
          \DB::raw('ref_skpd.nama as skpd'),
          \DB::raw('nrk'),
          \DB::raw('kasatpel_nama'),
          \DB::raw('count(profil_peserta.id) as jumlah'),
        ])
        ->joinSub($peserta_kelompok_sasaran, 'peserta_kelompok_sasaran', function ($join) {
          $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
        })
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
        ->where('ref_kelompok_sasaran.active', true)
        ->where('ref_skpd.active', true)
        // ->where('ref_skpd.is_skpd', true)
        ->whereNotNull('nrk');
    }

    if (!empty($kode_skpd) && $kode_skpd != 'all') {
      $out_pkt = $out_pkt->where('ref_skpd.kode', 'like', $kode_skpd);
    }

    if ($tahun < '2019' && $tahun != '') {
      $out_pkt = $out_pkt->where('peserta_kelompok_sasaran.created_at', 1);
    } else {
      if($bulan){
        $out_pkt = $out_pkt->whereMonth('peserta_kelompok_sasaran.created_at', $bulan);
      }
      if($tahun){
        $out_pkt = $out_pkt->whereYear('peserta_kelompok_sasaran.created_at', $tahun);
      }
    }

    $out_pkt = $out_pkt->groupBy('ref_skpd.id');

    if($jenis == 'tahapan'){
      $out_pkt = $out_pkt->groupBy('tahapan.id');
    }
    else if($jenis == 'harapan_bergabung'){
      $out_pkt = $out_pkt->groupBy('ref_kelompok_sasaran.id');
    }
    else if($jenis == 'gender'){
      $out_pkt = $out_pkt->groupBy('profil_peserta.jenis_kelamin');
    }
    else if($jenis == 'pendamping'){
      $out_pkt = $out_pkt->groupBy('pendamping_id')
      ->groupBy('idphl');
    }
    else if($jenis == 'kasatpel'){
      $out_pkt = $out_pkt->groupBy('kasatpel_nama')
      ->groupBy('nrk');
    }

    if($kode_skpd && $kode_skpd != 'all'){
      $out_pkt = $out_pkt->orderBy('skpd', 'asc')
      ->orderBy('jumlah', 'desc');
    }
    else {
      $out_pkt = $out_pkt->orderBy('skpd', 'asc');
      if($jenis == 'tahapan'){
        $out_pkt = $out_pkt->orderBy('urutan_tahapan', 'asc');
      }
      else if($jenis == 'harapan_bergabung'){
        $out_pkt = $out_pkt->orderBy('kelompok_sasaran_urutan', 'asc');
      }
      else if($jenis == 'gender'){
        $out_pkt = $out_pkt->orderBy('jenis_kelamin', 'asc');
      }
    }

    $out_pkt = $out_pkt->get();

    // $out_pkt = $out_pkt->merge($out_pkt_ukpd);
    $skpds = $out_pkt->merge($out_pra);

    // dd($skpds);
    $map = $skpds->map(function ($item) use ($jenis){
      if($jenis == 'tahapan') {
        return [
          'kode_skpd' => $item->kode_skpd,
          'skpd' => $item->skpd,
          'tahapan' => $item->tahapan,
          'jumlah' => $item->jumlah,
        ];
      }
      else if($jenis == 'harapan_bergabung') {
        return [
          'kode_skpd' => $item->kode_skpd,
          'skpd' => $item->skpd,
          'kelompok_sasaran' => $item->kelompok_sasaran,
          'jumlah' => $item->jumlah,
        ];
      }
      else if($jenis == 'gender'){
        return [
          'kode_skpd' => $item->kode_skpd,
          'skpd' => $item->skpd,
          'gender' => $item->gender==1 ? 'Laki - laki' : 'Perempuan',
          'jumlah' => $item->jumlah,
        ];
      }
      else if($jenis == 'pendamping'){
        return [
          'kode_skpd' => $item->kode_skpd,
          'skpd' => $item->skpd,
          'idphl' => $item->idphl,
          'pendamping_nama' => $item->pendamping_nama,
          'jumlah' => $item->jumlah,
        ];
      }
      else if($jenis == 'kasatpel'){
        return [
          'kode_skpd' => $item->kode_skpd,
          'skpd' => $item->skpd,
          'nrk' => $item->nrk,
          'kasatpel_nama' => $item->kasatpel_nama,
          'jumlah' => $item->jumlah,
        ];
      }
      else {
        return [
          'kode_skpd' => $item->kode_skpd,
          'skpd' => $item->skpd,
          'gender' => $item->gender==1 ? 'Laki - laki' : 'Perempuan',
          // 'kelompok_sasaran_urutan' => $item->kelompok_sasaran_urutan,
          'kelompok_sasaran' => $item->kelompok_sasaran,
          // 'urutan_tahapan' => $item->urutan_tahapan,
          'tahapan' => $item->tahapan,
          'jumlah' => $item->jumlah,
        ];
      }
    });
    // dd($skpds);
    return $map->all();
  }

  public function laporanByPelatihan($request) {
    $bulan = $request->input('bulan') ? $request->input('bulan') : null;
    $tahun = $request->input('tahun') ? $request->input('tahun') : null;
    $kode_skpd = $request->input('skpd') ? $request->input('skpd') : null;
    $jenis = $request->input('jenis') ? $request->input('jenis') : null;

    $pelatihan = PesertaPelatihan::select(
      'ref_pelatihan.id as id_pelatihan',
      'ref_pelatihan.nama as pelatihan',
      \DB::raw('max(ref_pelatihan_angkatan.nama) as angkatan'),
      'ref_skpd.kode as kode_skpd',
      'ref_skpd.nama as skpd',
      \DB::raw('count(peserta_pelatihan.id) as jumlah')
    )
    ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
    ->join('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
    ->whereNotNull('peserta_pelatihan.pelatihan_angkatan_id');

    if (!empty($kode_skpd) && $kode_skpd != 'all') {
      $kode_skpd = str_replace('000','%',$kode_skpd);
      $pelatihan = $pelatihan->where('ref_skpd.kode', 'like', $kode_skpd);
      // if(auth()->user()->profil->skpd->id_induk != 0){
      //   $pelatihan = $pelatihan->where('ref_skpd.kode', 'like', $kode_skpd);
      // }
      // else {
      //   $pelatihan = $pelatihan->where('ref_skpd.id_induk', auth()->user()->profil->skpd->id);
      // }
    }

    if($bulan){
      $pelatihan = $pelatihan->whereMonth('peserta_pelatihan.created_at', $bulan);
    }
    if($tahun){
      $pelatihan = $pelatihan->whereYear('peserta_pelatihan.created_at', $tahun);
    }

    $pelatihan = $pelatihan->groupBy('ref_pelatihan.id')
    ->orderBy('skpd', 'asc')
    ->orderBy('pelatihan', 'asc')
    ->get();

    // dd($pelatihan);
    $map = $pelatihan->map(function ($item){
        return [
          'kode_skpd' => $item->kode_skpd,
          'skpd' => $item->skpd,
          'pelatihan' => $item->pelatihan,
          'angkatan' => $item->angkatan,
          'jumlah' => $item->jumlah,
        ];
    });
    // dd($map->all());
    return $map->all();
  }

  public function getPendamping() {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_pendamping')
    ->select([
      'idphl', 'nama'
    ])
    ->where('profil_pendamping.kasatpel_id', $profil->id)
    ->orderBy('idphl')
    ->get();

    return $query;
  }

  public function reportPendaftaran($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_pendamping.idphl',
      'profil_pendamping.nama',
      \DB::raw("count(peserta_kelompok_sasaran.peserta_id) as jumlah"),
      \DB::raw("count(case when peserta_kelompok_sasaran.kelompok_sasaran_id = 2 then 1 end) as pemula"),
      \DB::raw("count(case when peserta_kelompok_sasaran.kelompok_sasaran_id = 3 then 1 end) as naik_kelas")
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) use ($request) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->where('ref_kelompok_sasaran.active', 1)
      ->where(\DB::raw("to_char(peserta_kelompok_sasaran.created_at, 'YYYYMM')"), $request->thbl);
    })
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->groupBy([
      'profil_pendamping.idphl',
      'profil_pendamping.nama'
    ])
    ->get();

    $pendamping = $this->getPendamping();

    foreach ($pendamping as $data) {
      $item = $query->firstWhere('idphl', $data->idphl);
      yield collect([
        'Nama Pendamping' => $data->nama,
        'Jumlah Peserta Terdaftar' => $item->jumlah ?? 0,
        'Pemula' => $item->pemula ?? 0,
        'Naik Kelas' => $item->naik_kelas ?? 0,
      ]);
    }
  }

  public function reportRincianTerdaftar($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
      ->table('profil_peserta')
      ->select([
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.alamat',
        'profil_peserta.kelurahan',
        'profil_peserta.kecamatan',
        'profil_peserta.kabupaten',
        'profil_peserta.ponsel',
        'profil_peserta.email',
        'profil_pendamping.nama as pendamping',
        'ref_skpd.nama as skpd',
        'ref_kelompok_sasaran.nama as kelompok_sasaran',
        'peserta_kelompok_sasaran.created_at as tgl_daftar',
      ])
      ->join('peserta_kelompok_sasaran', function ($pks) use ($request) {
        $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->where(\DB::raw("to_char(peserta_kelompok_sasaran.created_at, 'YYYYMM')"), $request->thbl);
      })
      ->join('peserta_tahapan', function ($tahapan) {
        $tahapan->on('peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
          ->where('peserta_tahapan.tahapan_id', 1);
      })
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
      ->where('ref_kelompok_sasaran.active', 1)
      ->get();

    foreach ($query as $data) {
      yield collect([
        'NIK' => $data->nik,
        'Nama' => $data->nama,
        'Alamat' => $data->alamat,
        'SKPD Pengampu' => $data->skpd,
        'Wilayah' => $data->kabupaten,
        'Kecamatan' => $data->kecamatan,
        'No. Telp' => $data->ponsel,
        'Alamat Email' => $data->email,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal Daftar' => $data->tgl_daftar,
        'Nama Pendamping' => $data->pendamping,
      ]);
    }
  }

  public function reportPelatihan($request) {
    $apbd = $this->apbd($request);
    $kolaborasi = $this->kolaborasi($request);
    $merge = custom_array_merge($apbd->toArray(), $kolaborasi->toArray());
    $merge = json_decode(json_encode($merge));
    foreach ($merge as $data) {
      yield collect([
        'Nama Pendamping' => $data->nama,
        'APBD (Jumlah Pelatihan)' => $data->apbd_pelatihan ?? 0,
        'Kolaborasi (Jumlah Pelatihan)' => $data->kolaborasi_pelatihan ?? 0,
        'APBD (Jumlah Peserta)' => $data->apbd_peserta ?? 0,
        'Kolaborasi (Jumlah Peserta)' => $data->kolaborasi_peserta ?? 0,
      ]);
    }
  }

  private function apbd($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_pendamping.idphl',
      'profil_pendamping.nama as pendamping',
      \DB::raw("count(profil_peserta.id) as apbd_peserta"),
      \DB::raw("count(distinct ref_pelatihan.id) as apbd_pelatihan"),
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
    ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'ref_pelatihan_angkatan.pelatihan_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(peserta_pelatihan.created_at, 'YYYYMM')"), $request->thbl)
    ->groupBy([
      'profil_pendamping.idphl',
      'profil_pendamping.nama'
    ])
    ->get();

    $pendamping = $this->getPendamping();
    $result = $pendamping->map(function($data) use ($query) {
      $item = $query->firstWhere('idphl', $data->idphl);
      return [
        'idphl' => $data->idphl,
        'nama' => $data->nama,
        'apbd_peserta' => $item->apbd_peserta ?? 0,
        'apbd_pelatihan' => $item->apbd_pelatihan ?? 0,
      ];
    });

    return $result;
  }

  private function kolaborasi($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_pendamping.idphl',
      'profil_pendamping.nama as pendamping',
      \DB::raw("count(profil_peserta.id) as kolaborasi_peserta"),
      \DB::raw("count(distinct ref_pelatihan_kolaborator.id) as kolaborasi_pelatihan")
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('peserta_pelatihan_kolaborasi', 'peserta_pelatihan_kolaborasi.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isPendamping()) {
      $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
    }

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(peserta_pelatihan_kolaborasi.created_at, 'YYYYMM')"), $request->thbl)
    ->groupBy([
      'profil_pendamping.idphl',
      'profil_pendamping.nama'
    ])
    ->get();

    $pendamping = $this->getPendamping();
    $result = $pendamping->map(function ($data) use ($query) {
      $item = $query->firstWhere('idphl', $data->idphl);
      return [
        'idphl' => $data->idphl,
        'nama' => $data->nama,
        'kolaborasi_peserta' => $item->kolaborasi_peserta ?? 0,
        'kolaborasi_pelatihan' => $item->kolaborasi_pelatihan ?? 0,
      ];
    });

    return $result;
  }

  public function reportRincianPelatihan($request) {
    $apbd = $this->pesertaPelatihanApbd($request);
    $kolaborasi = $this->pesertaPelatihanKolaborasi($request);
    $merged = $apbd->merge($kolaborasi)->sortBy('id');
    $merged = $merged->values();
    foreach ($merged as $data) {
      yield collect([
        'NIK' => $data->nik,
        'Nama' => $data->nama,
        'Alamat' => $data->alamat,
        'No. Telp' => $data->ponsel,
        'Alamat Email' => $data->email,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Jenis Pelatihan' => $data->jenis,
        'Nama Pelatihan' => $data->nama_pelatihan,
        'Tanggal Pelatihan' => $data->tanggal_pelatihan,
        'Status' => $data->status,
        'Nama Pendamping' => $data->pendamping,
      ]);
    }
  }

  private function pesertaPelatihanApbd($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.id',
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.alamat',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      \DB::raw("'APBD' as jenis"),
      'ref_pelatihan.nama as nama_pelatihan',
      \DB::raw("to_char(ref_pelatihan_angkatan.mulai,'yyyy-mm-dd') as tanggal_pelatihan"),
      'peserta_pelatihan.status',
      'profil_pendamping.nama as pendamping'
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('ref_pelatihan_angkatan', 'ref_pelatihan_angkatan.id', '=', 'peserta_pelatihan.pelatihan_angkatan_id')
    ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(peserta_pelatihan.created_at, 'YYYYMM')"), $request->thbl)
    ->orderBy('profil_peserta.id')
    ->get();
    return $query;
  }

  private function pesertaPelatihanKolaborasi($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.id',
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.alamat',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      \DB::raw("'Kolaborasi' as jenis"),
      'ref_pelatihan_kolaborator.nama_pelatihan',
      \DB::raw("to_char(ref_pelatihan_kolaborator.tanggal_pelatihan,'yyyy-mm-dd') as tanggal_pelatihan"),
      'peserta_pelatihan_kolaborasi.status_absensi as status',
      'profil_pendamping.nama as pendamping'
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('peserta_pelatihan_kolaborasi', 'peserta_pelatihan_kolaborasi.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(peserta_pelatihan_kolaborasi.created_at, 'YYYYMM')"), $request->thbl)
    ->orderBy('profil_peserta.id')
    ->get();
    return $query;
  }

  public function reportPendampingan($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_pendamping.idphl',
      'profil_pendamping.nama as pendamping',
      \DB::raw("count(profil_peserta.id) as jumlah"),
      \DB::raw("count(case when pendampingan_requests.status = 'menunggu' then 1 end) as menunggu"),
      \DB::raw("count(case when pendampingan_requests.status = 'ditindaklanjuti' then 1 end) as ditindaklanjuti"),
      \DB::raw("count(case when pendampingan_requests.status = 'selesai' then 1 end) as selesai")
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('pendampingan_requests', 'pendampingan_requests.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('pendampingan_responses', 'pendampingan_responses.pendampingan_id', '=', 'pendampingan_requests.id')
    ->leftJoin('profil_pendamping as pendamping_response', 'pendamping_response.id', '=', 'pendampingan_responses.pendamping_id')
    ->join('pendampingan_jenis', 'pendampingan_jenis.id', '=', 'pendampingan_requests.pendampingan_jenis_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(pendampingan_requests.created_at, 'YYYYMM')"), $request->thbl)
    ->groupBy([
      'profil_pendamping.idphl',
      'profil_pendamping.nama'
    ])
    ->orderBy('profil_pendamping.idphl')
    ->get();

    $pendamping = $this->getPendamping();

    foreach ($pendamping as $data) {
      $item = $query->firstWhere('idphl', $data->idphl);
      yield collect([
        'Nama Pendamping' => $data->nama,
        'Jumlah Pendampingan' => $item->jumlah ?? 0,
        'Menunggu' => $item->menunggu ?? 0,
        'Ditindaklanjuti' => $item->ditindaklanjuti ?? 0,
        'Selesai' => $item->selesai ?? 0,
      ]);
    }
  }

  public function reportRincianPendampingan($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.alamat',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      \DB::raw("to_char(pendampingan_requests.created_at,'yyyy-mm-dd') as tanggal_pengajuan"),
      'pendampingan_jenis.nama as jenis_pendampingan',
      'pendampingan_requests.deskripsi as deskripsi_pendampingan',
      'pendampingan_requests.status',
      \DB::raw("to_char(pendampingan_responses.created_at,'yyyy-mm-dd') as tanggal_tl"),
      'pendampingan_responses.deskripsi as deskripsi_tl',
      \DB::raw("case when pendampingan_requests.status = 'selesai' then to_char(pendampingan_requests.updated_at,'yyyy-mm-dd') else null end as tanggal_selesai"),
      'pendampingan_responses.rating',
      'pendampingan_responses.saran',
      'profil_pendamping.nama as pendamping'
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('pendampingan_requests', 'pendampingan_requests.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('pendampingan_responses', 'pendampingan_responses.pendampingan_id', '=', 'pendampingan_requests.id')
    ->leftJoin('profil_pendamping as pendamping_response', 'pendamping_response.id', '=', 'pendampingan_responses.pendamping_id')
    ->join('pendampingan_jenis', 'pendampingan_jenis.id', '=', 'pendampingan_requests.pendampingan_jenis_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(pendampingan_requests.created_at, 'YYYYMM')"), $request->thbl)
    ->orderBy('profil_peserta.id')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'NIK' => $data->nik,
        'Nama' => $data->nama,
        'Alamat' => $data->alamat,
        'No. Telp' => $data->ponsel,
        'Alamat Email' => $data->email,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tgl. Pengajuan Pendampingan' => $data->tanggal_pengajuan,
        'Jenis Pendampingan' => $data->jenis_pendampingan,
        'Deskripsi Pendampingan' => $data->deskripsi_pendampingan,
        'Status' => $data->status,
        'Tgl. Ditindaklanjuti' => $data->tanggal_tl,
        'Deskripsi Tindak Lanjut' => $data->deskripsi_tl,
        'Tanggal Selesai' => $data->tanggal_selesai,
        'Rating Tindak Lanjut' => $data->rating,
        'Respon/Saran Peserta' => $data->saran,
        'Nama Pendamping' => $data->pendamping,
      ]);
    }
  }

  public function reportPerizinan($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_pendamping.idphl',
      \DB::raw('count(profil_peserta.id) as jumlah'),
      \DB::raw('count(distinct peserta_perizinan.jenis_perizinan_id) as jenis')
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('peserta_perizinan', 'peserta_perizinan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(peserta_perizinan.created_at, 'YYYYMM')"), $request->thbl)
    ->groupBy([
      'profil_pendamping.idphl'
    ])
    ->get();

    $pendamping = $this->getPendamping();
    foreach ($pendamping as $data) {
      $item = $query->firstWhere('idphl', $data->idphl);
      yield collect([
        'Nama Pendamping' => $data->nama,
        'Jumlah Perizinan' => $item->jumlah ?? 0,
        'Jenis Izin' => $item->jenis ?? 0,
      ]);
    }
  }

  public function reportRincianPerizinan($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.alamat',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_perizinan.nomor as nomor_usaha',
      'peserta_perizinan.nama_usaha',
      'peserta_perizinan.alamat_usaha',
      'ref_jenis_perizinan.nama as jenis_perizinan',
      'peserta_perizinan.tanggal_sk',
      'peserta_perizinan.created_at as tgl_realisasi_perizinan',
      'profil_pendamping.nama as pendamping'
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('peserta_perizinan', 'peserta_perizinan.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_jenis_perizinan', 'ref_jenis_perizinan.id', '=', 'peserta_perizinan.jenis_perizinan_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(peserta_perizinan.created_at, 'YYYYMM')"), $request->thbl)
    ->orderBy('profil_peserta.id')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'NIK' => $data->nik,
        'Nama' => $data->nama,
        'Alamat' => $data->alamat,
        'No. Telp' => $data->ponsel,
        'Alamat Email' => $data->email,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Nomor Usaha' => $data->nomor_usaha,
        'Nama Usaha' => $data->nama_usaha,
        'Alamat Usaha' => $data->alamat_usaha,
        'Jenis Perizinan' => $data->jenis_perizinan,
        'Tgl. SK Perizinan' => $data->tanggal_sk,
        'Tgl. Realisasi Perizinan' => $data->tgl_realisasi_perizinan,
        'Nama Pendamping' => $data->pendamping,
      ]);
    }
  }

  public function reportPemasaran($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_pendamping.idphl',
      \DB::raw("count(distinct case when ref_events.pembiayaan = 'apbd' then ref_events.id end) as event_apbd"),
      \DB::raw("count(distinct case when ref_events.pembiayaan = 'swasta' then ref_events.id end) as event_swasta"),
      \DB::raw("count(case when ref_events.pembiayaan = 'apbd' then 1 end) as peserta_apbd"),
      \DB::raw("count(case when ref_events.pembiayaan = 'swasta' then 1 end) as peserta_swasta"),
      \DB::raw("coalesce(sum(case when ref_events.pembiayaan = 'apbd' then event_peserta_indikators.omset end),0) as omset_apbd"),
      \DB::raw("coalesce(sum(case when ref_events.pembiayaan = 'swasta' then event_peserta_indikators.omset end),0) as omset_kolaborasi")
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) use ($request) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('peserta_events', 'peserta_events.nik', '=', 'profil_peserta.nik')
    ->leftJoin('event_peserta_indikators', 'event_peserta_indikators.peserta_event_id', '=', 'peserta_events.id')
    ->join('ref_events', 'ref_events.id', '=', 'peserta_events.event_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(peserta_events.created_at, 'YYYYMM')"), $request->thbl)
    ->groupBy('profil_pendamping.idphl')
    ->get();

    $pendamping = $this->getPendamping();
    foreach ($pendamping as $data) {
      $item = $query->firstWhere('idphl', $data->idphl);
      yield collect([
        'Nama Pendamping' => $data->nama,
        'APBD (Jumlah Event)' => $item->event_apbd ?? 0,
        'Kolaborasi (Jumlah Event)' => $item->event_swasta ?? 0,
        'APBD (Jumlah Peserta)' => $item->peserta_apbd ?? 0,
        'Kolaborasi (Jumlah Peserta)' => $item->peserta_swasta ?? 0,
        'APBD (Jumlah Omset)' => $item->omset_apbd ?? 0,
        'Kolaborasi (Jumlah Omset)' => $item->omset_kolaborasi ?? 0,
      ]);
    }
  }

  public function reportRincianPemasaran($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.alamat',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      \DB::raw("(case when ref_events.pembiayaan = 'apbd' then 'APBD' else 'Kolaborasi' end) as jenis"),
      'ref_events.nama_event',
      \DB::raw("to_char(ref_events.jadwal_pelaksanaan_mulai,'yyyy-mm-dd') as tanggal_event"),
      \DB::raw("coalesce(event_peserta_indikators.jumlah_transaksi,0) as jumlah_transaksi"),
      \DB::raw("coalesce(event_peserta_indikators.omset,0) as omset"),
      'profil_pendamping.nama as pendamping'
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) use ($request) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('peserta_events', 'peserta_events.nik', '=', 'profil_peserta.nik')
    ->leftJoin('peserta_profil_usaha', 'peserta_profil_usaha.id', '=', 'peserta_events.profil_usaha_id')
    ->leftJoin('event_peserta_indikators', 'event_peserta_indikators.peserta_event_id', '=', 'peserta_events.id')
    ->join('ref_events', 'ref_events.id', '=', 'peserta_events.event_id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(peserta_events.created_at, 'YYYYMM')"), $request->thbl)
    ->orderBy('profil_peserta.id')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'NIK' => $data->nik,
        'Nama' => $data->nama,
        'Alamat' => $data->alamat,
        'No. Telp' => $data->ponsel,
        'Alamat Email' => $data->email,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Jenis Pemasaran' => $data->jenis,
        'Nama Event Pemasaran' => $data->nama_event,
        'Tgl. Event Pemasaran' => $data->tanggal_event,
        'Jumlah Transaksi' => $data->jumlah_transaksi,
        'Jumlah Omset' => $data->omset,
        'Nama Pendamping' => $data->pendamping,
      ]);
    }
  }

  public function reportPelaporanKeuangan($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_pendamping.idphl',
      \DB::raw('count(profil_peserta.id) as jumlah')
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('peserta_laporan_keuangan', 'peserta_laporan_keuangan.peserta_id', '=', 'profil_peserta.id')
    ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(peserta_laporan_keuangan.created_at, 'YYYYMM')"), $request->thbl)
    ->groupBy('profil_pendamping.idphl')
    ->get();

    $pendamping = $this->getPendamping();
    foreach ($pendamping as $data) {
      $item = $query->firstWhere('idphl', $data->idphl);
      yield collect([
        'Nama Pendamping' => $data->nama,
        'Jumlah Peserta' => $item->jumlah ?? 0,
      ]);
    }
  }

  public function reportRincianPelaporanKeuangan($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.alamat',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'peserta_laporan_keuangan.bulan',
      'peserta_laporan_keuangan.tahun',
      'peserta_laporan_keuangan.nilai_aset',
      'peserta_laporan_keuangan.nilai_kewajiban',
      'peserta_laporan_keuangan.nilai_modal',
      'peserta_laporan_keuangan.saldo_laba_total',
      'profil_pendamping.nama as pendamping'
   ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('peserta_laporan_keuangan', 'peserta_laporan_keuangan.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(peserta_laporan_keuangan.created_at, 'YYYYMM')"), $request->thbl)
    ->orderBy('profil_peserta.id')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'NIK' => $data->nik,
        'Nama' => $data->nama,
        'Alamat' => $data->alamat,
        'No. Telp' => $data->ponsel,
        'Alamat Email' => $data->email,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Bulan Pelaporan' => $data->bulan,
        'Tahun Pelaporan' => $data->tahun,
        'Nilai Aset' => $data->nilai_aset,
        'Nilai Kewajiban' => $data->nilai_kewajiban,
        'Nilai Modal' => $data->nilai_modal,
        'Saldo Laba Total' => $data->saldo_laba_total,
        'Nama Pendamping' => $data->pendamping,
      ]);
    }
  }

  public function reportPemodalan($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_pendamping.idphl',
      \DB::raw('count(profil_peserta.id) as jumlah')
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('peserta_pemodalan', 'peserta_pemodalan.peserta_id', '=', 'profil_peserta.id')
    ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(peserta_pemodalan.created_at, 'YYYYMM')"), $request->thbl)
    ->groupBy('profil_pendamping.idphl')
    ->get();

    $pendamping = $this->getPendamping();
    foreach ($pendamping as $data) {
      $item = $query->firstWhere('idphl', $data->idphl);
      yield collect([
        'Nama Pendamping' => $data->nama,
        'Jumlah Peserta' => $item->jumlah ?? 0,
      ]);
    }
  }

  public function reportRincianPemodalan($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.alamat',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      \DB::raw("'' as tanggal_sk"),
      'peserta_pemodalan.nilai_modal',
      'peserta_pemodalan.asal_modal',
      'peserta_pemodalan.keterangan',
      'peserta_pemodalan.status',
      \DB::raw("'' as jangka_waktu"),
      'profil_pendamping.nama as pendamping'
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('peserta_pemodalan', 'peserta_pemodalan.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(peserta_pemodalan.created_at, 'YYYYMM')"), $request->thbl)
    ->orderBy('profil_peserta.id')
    ->get();

    foreach ($query as $data) {
      yield collect([
        'NIK' => $data->nik,
        'Nama' => $data->nama,
        'Alamat' => $data->alamat,
        'No. Telp' => $data->ponsel,
        'Alamat Email' => $data->email,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'Tanggal SK/Akad' => $data->tanggal_sk,
        'Nilai Modal' => $data->nilai_modal,
        'Asal Modal' => $data->asal_modal,
        'Keterangan' => $data->keterangan,
        'Status Bantuan/Pinjaman' => $data->status,
        'Jangka Waktu (Pinjaman)' => $data->jangka_waktu,
        'Nama Pendamping' => $data->pendamping,
      ]);
    }
  }

  public function reportPindahSkpd($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_pendamping.idphl',
      \DB::raw("count(profil_peserta.id) as jumlah"),
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('log_pengajuan_pindah_skpd', 'log_pengajuan_pindah_skpd.peserta_id', '=', 'profil_peserta.id')
    ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(log_pengajuan_pindah_skpd.created_at, 'YYYYMM')"), $request->thbl)
    ->groupBy('profil_pendamping.idphl')
    ->get();

    $pendamping = $this->getPendamping();
    foreach ($pendamping as $data) {
      $item = $query->firstWhere('idphl', $data->idphl);
      yield collect([
        'Nama Pendamping' => $data->nama,
        'Jumlah Peserta' => $item->jumlah ?? 0,
      ]);
    }
  }

  public function reportRincianPindahSkpd($request) {
    $profil = auth()->user()->profil;
    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nik',
      'profil_peserta.nama',
      'profil_peserta.alamat',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'ref_kelompok_sasaran.nama as kelompok_sasaran',
      'skpd_baru.nama as skpd_baru',
      'skpd_lama.nama as skpd_lama',
      'log_pengajuan_pindah_skpd.status_pindah',
      'log_pengajuan_pindah_skpd.alasan',
      \DB::raw("to_char(log_pengajuan_pindah_skpd.created_at,'yyyy-mm-dd') as tanggal_pindah"),
      'profil_pendamping.nama as pendamping'
    ])
    ->join('peserta_kelompok_sasaran', function ($pks) {
      $pks->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
        ->where('ref_kelompok_sasaran.active', 1);
    })
    ->join('log_pengajuan_pindah_skpd', 'log_pengajuan_pindah_skpd.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_skpd as skpd_baru', 'skpd_baru.id', '=', 'log_pengajuan_pindah_skpd.skpd_baru')
    ->join('ref_skpd as skpd_lama', 'skpd_lama.id', '=', 'log_pengajuan_pindah_skpd.skpd_lama')
    ->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (auth()->user()->isKasatpel()) {
      $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
    }

    $query = $query
    ->where(\DB::raw("to_char(log_pengajuan_pindah_skpd.created_at, 'YYYYMM')"), $request->thbl)
    ->get();

    foreach ($query as $data) {
      yield collect([
        'NIK' => $data->nik,
        'Nama' => $data->nama,
        'Alamat' => $data->alamat,
        'No. Telp' => $data->ponsel,
        'Alamat Email' => $data->email,
        'Kelompok Sasaran' => $data->kelompok_sasaran,
        'SKPD Lama' => $data->skpd_lama,
        'SKPD Baru' => $data->skpd_baru,
        'Status Pengajuan Sendiri/Usulan SKPD' => '',
        'Alasan' => $data->alasan,
        'Tanggal Pindah SKPD' => $data->tanggal_pindah,
        'Nama Pendamping' => $data->pendamping,
      ]);
    }
  }
}
