<?php

namespace App\Repositories\Dashboard;

use DB;
use App\Models\Tahapan;
use App\Models\PesertaTahapan;
use App\Models\PesertaIndikatorPra;
use App\Models\Skpd;
use App\Http\Controllers\Backend\BackendController;
use App\Model\PasarJaya;
use App\Models\PasarJaya as ModelsPasarJaya;
use App\Models\PesertaPraPkt;
use App\Models\ProfilPeserta;

class DashboardHelper extends BackendController
{
  /*
    Dashboard Tahapan V2 Help
  */
  public function getSkpdPKTTahapan($kode_skpd = '', $tahun = '', $urutan = null)
  {
    $tahapan = Tahapan::where('urutan', $urutan)->first();
    $pt = $this->getPesertaTahapan($kode_skpd, $tahun, $urutan);
    $tahapan_terakhir = $pt->tahapan_terakhir;

    $skpd = new PesertaTahapan;
    $skpd = $skpd->setConnection(config('database.replica'));
    $skpd = $skpd
      ->select([
        'peserta_tahapan.peserta_id',
        \DB::raw('tahapan.tid as tid')
      ]);
    $skpd = $skpd->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
      ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
        $join->on('tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id');
      })
      ->where('ref_kelompok_sasaran.active', true);

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        $skpd = $skpd
          ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
          ->join('ref_skpd', function ($skpd) {
            $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
              ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
          })
          ->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $skpd = $skpd->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $skpd = $skpd->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    // jika filter selain all/semua
    if ($tahun != 'all') {
      $skpd = $skpd->where('peserta_kelompok_sasaran.periode', $tahun);
    }

    if ($tahapan) {
      $skpd = $skpd->where('peserta_tahapan.tahapan_id', $tahapan->id);
      if ($tahapan->urutan == 1) {
        $skpd = $skpd->where('peserta_tahapan.status', 'persiapan');
      } else {
        $skpd = $skpd->where('peserta_tahapan.status', 'tervalidasi');
      }
    } else {
      $skpd = $skpd->where('peserta_tahapan.status', 'tervalidasi');
    }

    $skpd = $skpd
      ->groupBy('peserta_tahapan.peserta_id')
      ->get();

    return $skpd;
  }

  /*
    End Dashboard Tahapan V2 Help
  */

  /*
    Pivot SKPD Help
  */
  public function getPKS($kode_skpd = null, $tahun = null, $urutan = null)
  {
    $pks = DB::connection(config('database.replica'))->table('peserta_kelompok_sasaran')
      ->select([
        'peserta_kelompok_sasaran.peserta_id',
        'peserta_kelompok_sasaran.id',
        'peserta_kelompok_sasaran.kelompok_sasaran_id',
        'peserta_kelompok_sasaran.pendamping_id',
        'peserta_kelompok_sasaran.periode',
      ])
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kelompok_sasaran.peserta_id')
      ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id');

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $pks = $pks->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', function ($skpd) {
          $skpd->on('ref_skpd.id', '=', 'profil_peserta.skpd_id');
        });

      if (!auth()->user()->is_super_admin) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (auth()->user()->profil->skpd->id_induk != 0) {
          $pks = $pks->whereIn('ref_skpd.id', $skpd_ids);
        }
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $pks = $pks->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }
      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $pks = $pks->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    if ($tahun != 'all' && $tahun != null) {
      $pks = $pks->where('peserta_kelompok_sasaran.periode', $tahun);
    }

    $pks = $pks->whereNotIn('profil_peserta.id', function ($q) {
      $q->select('peserta_id')->from('peserta_pelatihan_antrians');
    });

    $pks = $pks
    ->groupBy([
      'peserta_kelompok_sasaran.peserta_id',
      'peserta_kelompok_sasaran.id',
      'peserta_kelompok_sasaran.kelompok_sasaran_id',
      'peserta_kelompok_sasaran.pendamping_id',
      'peserta_kelompok_sasaran.periode',
    ]);

    return $pks;
  }

  // pks without join tahapan & pelatihan with usaha
  // Name Function: Untuk Kebutuhan Pivot Table Tiap SKPD Dashboard Profil Usaha
  // Date Function: 06/09/2022
  // Author: Kholid & Agus
  public function getPKSWithUsaha($kode_skpd = null, $tahun = null)
  {
    $ppu = "(SELECT peserta_profil_usaha.id FROM peserta_profil_usaha WHERE peserta_profil_usaha.peserta_id = peserta_kelompok_sasaran.peserta_id AND peserta_profil_usaha.operasional_usaha = 1 )";
    $pks = DB::connection(config('database.replica'))->table('peserta_kelompok_sasaran')
      ->select([
        'peserta_kelompok_sasaran.peserta_id',
        'peserta_kelompok_sasaran.id',
        'peserta_kelompok_sasaran.kelompok_sasaran_id',
        'peserta_kelompok_sasaran.pendamping_id',
        'peserta_kelompok_sasaran.periode',
        'peserta_kelompok_sasaran.created_at as tgl_daftar',
     //   \DB::raw('(select count( link_pemasaran_usaha.id ) FROM link_pemasaran_usaha WHERE link_pemasaran_usaha.profil_usaha_id in '.$ppu.') link_usaha'),
    // \DB::raw('(select count( link_pemasaran_usaha.id ) FROM link_pemasaran_usaha WHERE link_pemasaran_usaha.profil_usaha_id = "USERS_PROFIL_USAHA"."ID" ) link_usaha'),
       \DB::raw('(select count( link_pemasaran_usaha.id ) FROM link_pemasaran_usaha WHERE link_pemasaran_usaha.profil_usaha_id = "V_PROFIL_USAHA"."PROFIL_USAHA_ID" ) link_usaha'),
      ])
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kelompok_sasaran.peserta_id')
  //    ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
  //    ->leftJoin('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id')
      ->leftjoin('v_profil_usaha','v_profil_usaha.nik','=','profiL_peserta.nik')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      if (!auth()->user()->is_super_admin) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (auth()->user()->profil->skpd->id_induk != 0) {
          $pks = $pks->whereIn('ref_skpd.id', $skpd_ids);
        }
      }
    }

    if (auth()->user()) {                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $pks = $pks->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }
      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $pks = $pks->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    if ($tahun != 'all' && $tahun != null) {
      $pks = $pks->where('peserta_kelompok_sasaran.periode', $tahun);
    }

    $pks = $pks->whereNotIn('profil_peserta.id', function ($q) {
      $q->select('peserta_id')->from('peserta_pelatihan_antrians');
    });

    $pks = $pks
    ->groupBy([
      'peserta_kelompok_sasaran.peserta_id',
      'peserta_kelompok_sasaran.id',
      'peserta_kelompok_sasaran.kelompok_sasaran_id',
      'peserta_kelompok_sasaran.pendamping_id',
      'peserta_kelompok_sasaran.periode',
      'peserta_kelompok_sasaran.created_at',
      'v_profil_usaha.profil_usaha_id',

    ]);

    return $pks;
  }

  public function pivotUsahaPeserta($kode_skpd = '', $tahun = 'all', $filter_select)
  {
    $pks = $this->getPKSWithUsaha($kode_skpd, $tahun);
    $tahun_aktif = date("Y");
    //ambil pivot dari peserta pkt berdasarkan peserta_tahapan terakhir
    $usahaPeserta = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
      \DB::raw('ref_skpd.tahun_aktif'),
      \DB::raw("(CASE WHEN ref_skpd.kode_baru != ' ' THEN ref_skpd.kode_baru ELSE ref_skpd.kode END) kode_skpd"),
      \DB::raw("(SELECT id_induk FROM ref_skpd new WHERE new.kode = (CASE WHEN ref_skpd.kode_baru != ' ' THEN ref_skpd.kode_baru ELSE ref_skpd.kode END) AND new.tahun_aktif=" . $tahun_aktif . ") new_induk"),
      \DB::raw("(SELECT kode FROM ref_skpd new WHERE new.id = (SELECT id_induk FROM ref_skpd new WHERE new.kode = (CASE WHEN ref_skpd.kode_baru != ' ' THEN ref_skpd.kode_baru ELSE ref_skpd.kode END) AND new.tahun_aktif=" . $tahun_aktif . ") AND new.tahun_aktif=" . $tahun_aktif . ") new_kode_skpd"),
      \DB::raw("(SELECT nama FROM ref_skpd new WHERE new.kode = (CASE WHEN ref_skpd.kode_baru != ' ' THEN ref_skpd.kode_baru ELSE ref_skpd.kode END) AND new.tahun_aktif=" . $tahun_aktif . ") skpd"),
      \DB::raw("(SELECT nama FROM ref_skpd new WHERE new.id = (SELECT id_induk FROM ref_skpd new WHERE new.kode = (CASE WHEN ref_skpd.kode_baru != ' ' THEN ref_skpd.kode_baru ELSE ref_skpd.kode END) AND new.tahun_aktif=" . $tahun_aktif . ") AND new.tahun_aktif=" . $tahun_aktif . ") skpd_baru"),
      \DB::raw("(case when profil_peserta.is_have_usaha = 1 then 'sudah' when profil_peserta.is_have_usaha = 0 then 'tidak' else 'belum' end) status"),
      'ref_skpd.id as skpd_id',
      \DB::raw('count(DISTINCT profil_peserta.id) as jumlah'),
      \DB::raw("(case when peserta_kelompok_sasaran.link_usaha != 0 then 1 else 0 end) as go_digital"),
    ]);

     if($filter_select == 'reaktivasi'){
      $usahaPeserta = $usahaPeserta ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                      ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
     }

     $usahaPeserta = $usahaPeserta->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->where('ref_kelompok_sasaran.active', true)
      ->where('profil_peserta.active', true)
      ->where('ref_skpd.active', true)
      ->where('ref_skpd.is_skpd', true);

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $usahaPeserta = $usahaPeserta->whereIn('ref_skpd.id', $skpd_ids);
    }

    $usahaPeserta = $usahaPeserta
      ->groupBy([
        'ref_skpd.tahun_aktif',
        \DB::raw("(case when peserta_kelompok_sasaran.link_usaha != 0 then 1 else 0 end)"),
        \DB::raw("CASE WHEN ref_skpd.kode_baru != ' ' THEN ref_skpd.kode_baru ELSE ref_skpd.kode END"),
        \DB::raw("CASE WHEN profil_peserta.is_have_usaha = 1 THEN 'sudah' WHEN profil_peserta.is_have_usaha = 0 THEN 'tidak' ELSE 'belum' END"),
        'ref_skpd.id',
        'ref_skpd.kode',
      ])
      ->orderBy('jumlah', 'desc')
    //  dd(getQueries($usahaPeserta));
      ->get();
    //dd($usahaPeserta);
    return $usahaPeserta;
  }

  public function pivotUkpdUsahaPeserta($kode_skpd = null, $tahun = 'all', $filter_select)
  {
    $pks = $this->getPKSWithUsaha($kode_skpd, $tahun);
    $ukpd = $this->getUkpd();
    $tahun_aktif = date("Y");

    //hitung pivot peserta pkt di skpd diambil dari data ukpd
    $statUsaha_peserta_ukpd = \DB::connection(config('database.replica'))->table('profil_peserta')
    ->select([
      \DB::raw('ref_skpd.tahun_aktif'),
      \DB::raw("(CASE WHEN ref_skpd.kode_baru != ' ' THEN ref_skpd.kode_baru ELSE ref_skpd.kode END) kode_skpd"),
      \DB::raw("(SELECT id_induk FROM ref_skpd new WHERE new.kode = (CASE WHEN ref_skpd.kode_baru != ' ' THEN ref_skpd.kode_baru ELSE ref_skpd.kode END) AND new.tahun_aktif=" . $tahun_aktif . ") new_induk"),
      \DB::raw("(SELECT kode FROM ref_skpd new WHERE new.id = (SELECT id_induk FROM ref_skpd new WHERE new.kode = (CASE WHEN ref_skpd.kode_baru != ' ' THEN ref_skpd.kode_baru ELSE ref_skpd.kode END) AND new.tahun_aktif=" . $tahun_aktif . ") AND new.tahun_aktif=" . $tahun_aktif . ") new_kode_skpd"),
      \DB::raw("(SELECT nama FROM ref_skpd new WHERE new.kode = (CASE WHEN ref_skpd.kode_baru != ' ' THEN ref_skpd.kode_baru ELSE ref_skpd.kode END) AND new.tahun_aktif=" . $tahun_aktif . ") skpd"),
      \DB::raw("(SELECT nama FROM ref_skpd new WHERE new.id = (SELECT id_induk FROM ref_skpd new WHERE new.kode = (CASE WHEN ref_skpd.kode_baru != ' ' THEN ref_skpd.kode_baru ELSE ref_skpd.kode END) AND new.tahun_aktif=" . $tahun_aktif . ") AND new.tahun_aktif=" . $tahun_aktif . ") skpd_baru"),
      \DB::raw("(case when profil_peserta.is_have_usaha = 1 then 'sudah' when profil_peserta.is_have_usaha = 0 then 'tidak' else 'belum' end) status"),
      'ref_skpd.id as skpd_id',
      \DB::raw('count(DISTINCT profil_peserta.id) as jumlah'),
      \DB::raw("(case when peserta_kelompok_sasaran.link_usaha != 0 then 1 else 0 end) as go_digital"),
    ]);

    if($filter_select == 'reaktivasi'){
      $statUsaha_peserta_ukpd = $statUsaha_peserta_ukpd ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                      ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
    }

    $statUsaha_peserta_ukpd = $statUsaha_peserta_ukpd->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
      $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
    })
    // ->join('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->joinSub($ukpd, 'ukpd', function ($join) {
      $join->on('ukpd.id', '=', 'profil_peserta.skpd_id');
    });

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);

      if (is_skpd($kode_skpd)) {
        $statUsaha_peserta_ukpd = $statUsaha_peserta_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk')
        // ->where('peserta_profil_usaha.operasional_usaha', true)
        ->where('ref_kelompok_sasaran.active', true)
        ->whereIn('ref_skpd.id', $skpd_ids);
      } else {
        $statUsaha_peserta_ukpd = $statUsaha_peserta_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode')
        ->where('ref_kelompok_sasaran.active', true)
        ->whereIn('ref_skpd.id', $skpd_ids);
      }
    } else {
      $statUsaha_peserta_ukpd = $statUsaha_peserta_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk')
        ->where('ref_kelompok_sasaran.active', true);
    }

    $statUsaha_peserta_ukpd = $statUsaha_peserta_ukpd
    ->whereRaw('ukpd.tahun_aktif = ref_skpd.tahun_aktif')
    ->where('profil_peserta.active', true)
   
    ->groupBy([
      'ref_skpd.tahun_aktif',
      \DB::raw("(case when peserta_kelompok_sasaran.link_usaha != 0 then 1 else 0 end)"),
      'ref_skpd.id',
      'ref_skpd.kode',
      'ref_skpd.kode_baru',
      'profil_peserta.is_have_usaha',
    ])
    ->orderBy('jumlah', 'desc')
    ->get();

    return $statUsaha_peserta_ukpd;
  }


  public function getPesertaTahapan($kode_skpd = null, $tahun = null, $urutan = null, $status = true, $filter = false, $forIndikator = false, $wt = false)
  {
    $tahapan = Tahapan::where('urutan', $urutan)->first();
    $peserta_tahapan = \DB::connection(config('database.replica'))->table('peserta_tahapan')
      ->select([
        'peserta_tahapan.peserta_id',
        \DB::raw('max(tahapan_id) as tid')
      ])
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('ref_skpd', function ($skpd) {
        $skpd->on('ref_skpd.id', '=', 'profil_peserta.skpd_id');
      });

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);

      if (!auth()->user()->is_super_admin) {
        if (auth()->user()->profil->skpd->id_induk != 0) {
          $peserta_tahapan = $peserta_tahapan->whereIn('ref_skpd.id', $skpd_ids);
        }
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $peserta_tahapan = $peserta_tahapan->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $peserta_tahapan = $peserta_tahapan->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    // jika filter selain all/semua
    if ($filter) {
      if ($tahun != 'all') {
        $peserta_tahapan = $peserta_tahapan->where('peserta_kelompok_sasaran.periode', $tahun);
      }
    }

    if ($status) {
      if ($tahapan) {
        $peserta_tahapan = $peserta_tahapan->where('peserta_tahapan.tahapan_id', $tahapan->id);
        if ($tahapan->urutan == 1) {
          $peserta_tahapan = $peserta_tahapan->where('peserta_tahapan.status', 'persiapan');
        } else {
          $peserta_tahapan = $peserta_tahapan->where('peserta_tahapan.status', 'tervalidasi');
        }
      } else {
        $peserta_tahapan = $peserta_tahapan->where('peserta_tahapan.status', 'tervalidasi');
      }
    }

    if ($wt) {
      $peserta_tahapan = $peserta_tahapan->where('profil_peserta.is_have_usaha', 1);
    }

    if ($forIndikator) {
      if ($tahun == 2019) {
        $peserta_tahapan = $peserta_tahapan->where('peserta_tahapan.status', 'tervalidasi');
      }
    }

    $peserta_tahapan = $peserta_tahapan->whereNotIn('peserta_tahapan.peserta_id', function ($q) {
      $q->select('peserta_id')->from('peserta_pelatihan_antrians');
    });

    $peserta_tahapan = $peserta_tahapan->where('ref_kelompok_sasaran.active', true)
      ->groupBy('peserta_tahapan.peserta_id');

    $tahapan_terakhir = \DB::connection(config('database.replica'))->table('ref_tahapan')
      ->joinSub($peserta_tahapan, 'pt', function ($join) {
        $join->on('pt.tid', '=', 'ref_tahapan.id');
      })
      ->where('active', true);

    if ($forIndikator) {
      if ($tahun == '2019') {
        $tahapan_terakhir = $tahapan_terakhir->where('ref_tahapan.urutan', '>=', 4);
      }
    }

    $last_tahapan = DB::connection(config('database.replica'))->table('peserta_tahapan')
      ->select([
        'peserta_tahapan.peserta_id',
        'peserta_tahapan.tahapan_id',
        // \DB::raw("(SELECT max(psrt_thpn.tahapan_id) FROM peserta_tahapan psrt_thpn WHERE psrt_thpn.peserta_id = peserta_tahapan.peserta_id AND psrt_thpn.updated_at = max(peserta_tahapan.updated_at)) as tahapan_id")
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id');
    if ($tahun != 'all') {
      $last_tahapan = $last_tahapan->where('peserta_kelompok_sasaran.periode', $tahun);
    }
    $last_tahapan = $last_tahapan
      ->where('peserta_tahapan.updated_at', static function ($query) {
        $query->select(\DB::raw('max(psrt_thpn.updated_at)'))
          ->from('peserta_tahapan as psrt_thpn')
          ->whereRaw('psrt_thpn.peserta_id = peserta_tahapan.peserta_id');
      })
      ->groupBy(['peserta_tahapan.peserta_id', 'peserta_tahapan.tahapan_id']);

    return (object) [
      'peserta_tahapan' => $peserta_tahapan,
      'tahapan_terakhir' => $tahapan_terakhir,
      'last_tahapan' => $last_tahapan
    ];
  }

  public function getUkpd()
  {
    $ukpd = \DB::connection(config('database.replica'))->table('ref_skpd')
      ->select([
        'id',
        'kode',
        'nama',
        'tahun_aktif',
        config('database.default') == 'mysql' ? \DB::raw("CONCAT(LEFT(ref_skpd.kode,5),'000') as kode_induk") : \DB::raw("CONCAT(SUBSTR(ref_skpd.kode,1,5),'000') as kode_induk"),
      ])
      // ->where('active', true)
      ->where('is_skpd', false);

    return $ukpd;
  }


  public function pivotSkpdTahapan($kode_skpd = '', $tahun = '', $urutan = null)
  {
    //peserta tahapan
    $pks = $this->getPKS($kode_skpd, $tahun, $urutan);

    //ambil pivot dari peserta pkt berdasarkan peserta_tahapan terakhir
    $peserta_skpd = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw('ref_skpd.kode as kode_skpd'),
        \DB::raw('ref_skpd.nama as skpd'),
        \DB::raw('profil_peserta.jenis_kelamin as gender'),
        \DB::raw('ref_kelompok_sasaran.id as kelompok_sasaran_urutan'),
        \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
        \DB::raw('ref_tahapan.urutan as urutan_tahapan'),
        \DB::raw('ref_tahapan.nama as tahapan'),
        \DB::raw('count(DISTINCT profil_peserta.id) as jumlah'),
      ])
      ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('peserta_tahapan', 'peserta_tahapan.peserta_kelompok_sasaran_id', '=', 'peserta_kelompok_sasaran.id')
      ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
      ->join('ref_skpd', 'ref_skpd.id', 'profil_peserta.skpd_id')
      ->where('ref_kelompok_sasaran.active', true)
      ->where('profil_peserta.active', true)
      ->where('ref_skpd.active', true)
      ->where('ref_skpd.is_skpd', true);

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $peserta_skpd = $peserta_skpd->whereIn('ref_skpd.kode', $skpd_ids);
    }

    $peserta_skpd = $peserta_skpd
      ->groupBy([
        // 'ref_skpd.id',
        'ref_skpd.kode',
        'ref_skpd.nama',
        'profil_peserta.jenis_kelamin',
        'ref_kelompok_sasaran.id',
        'ref_kelompok_sasaran.nama',
        'ref_tahapan.id',
        'ref_tahapan.urutan',
        'ref_tahapan.nama'
      ])
      ->orderBy('jumlah', 'desc')
      ->get();

    return $peserta_skpd;
  }

  public function pivotUkpdTahapan($kode_skpd = null, $tahun = null, $urutan = null)
  {
    //peserta tahapan
    $pks = $this->getPKS($kode_skpd, $tahun, $urutan);
    $ukpd = $this->getUkpd();

    //hitung pivot peserta pkt di skpd diambil dari data ukpd
    $peserta_ukpd = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw('ref_skpd.kode as kode_skpd'),
        \DB::raw('ref_skpd.nama as skpd'),
        \DB::raw('profil_peserta.jenis_kelamin as gender'),
        \DB::raw('ref_kelompok_sasaran.id as kelompok_sasaran_urutan'),
        \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
        \DB::raw('ref_tahapan.urutan as urutan_tahapan'),
        \DB::raw('ref_tahapan.nama as tahapan'),
        \DB::raw('count(DISTINCT profil_peserta.id) as jumlah'),
      ])
      ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('peserta_tahapan', 'peserta_tahapan.peserta_kelompok_sasaran_id', '=', 'peserta_kelompok_sasaran.id')
      ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id');

    if (empty($kode_skpd) || (!empty($kode_skpd) && !is_skpd($kode_skpd)) || auth()->user()->isAdminUmkm()) {
      $peserta_ukpd = $peserta_ukpd->joinSub($ukpd, 'ukpd', function ($join) {
        $join->on('ukpd.id', '=', 'profil_peserta.skpd_id');
      });
    }

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);

      if (is_skpd($kode_skpd)) {
        $peserta_ukpd = $peserta_ukpd
          ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
          ->where('ref_kelompok_sasaran.active', true)
          ->whereIn('ref_skpd.id', $skpd_ids);
      } else {
        $peserta_ukpd = $peserta_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode')
          ->where('ref_kelompok_sasaran.active', true)
          ->whereIn('ref_skpd.id', $skpd_ids);
      }
    } else {
      $peserta_ukpd = $peserta_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk')
        ->where('ref_kelompok_sasaran.active', true);
    }

    $peserta_ukpd = $peserta_ukpd
    ->where('profil_peserta.active', true)
    ->groupBy([
      // 'ref_skpd.id',
      'ref_skpd.kode',
      'ref_skpd.nama',
      'profil_peserta.jenis_kelamin',
      'ref_kelompok_sasaran.id',
      'ref_kelompok_sasaran.nama',
      'ref_tahapan.id',
      'ref_tahapan.urutan',
      'ref_tahapan.nama',
    ])
      ->orderBy('jumlah', 'desc')
      ->get();

    return $peserta_ukpd;
  }

  /*
    End Pivot SKPD Help
  */

  /*
    Pivot SKPD Help
  */
  public function pivotWilayahTahapan($jenis = null, $filter = null, $lokasi_pkt = null, $sub_lokasi = null, $kode_skpd = null, $tahun = null, $urutan = null, $ktp = null)
  {
    $peserta_kelompok_sasaran = $this->getPKS($kode_skpd, $tahun, $urutan);
    $out_pkt = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw("'" . $sub_lokasi . "' as sub_lokasi"),
        $lokasi_pkt,
        \DB::raw('profil_peserta.jenis_kelamin as gender'),
        \DB::raw('ref_kelompok_sasaran.id as kelompok_sasaran_urutan'),
        \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
        \DB::raw('ref_tahapan.urutan as urutan_tahapan'),
        \DB::raw('ref_tahapan.nama as tahapan'),
        \DB::raw('count(profil_peserta.id) as jumlah'),
      ])
      ->joinSub($peserta_kelompok_sasaran, 'peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('peserta_tahapan', 'peserta_tahapan.peserta_kelompok_sasaran_id', '=', 'peserta_kelompok_sasaran.id')
      ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
      ->leftJoin('ref_provinsi', 'ref_provinsi.id', '=', 'profil_peserta.provinsi')
      ->leftJoin('ref_kabupaten', 'ref_kabupaten.id', '=', 'profil_peserta.kabupaten')
      ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'profil_peserta.kecamatan')
      ->leftJoin('ref_kelurahan', 'ref_kelurahan.id', '=', 'profil_peserta.kelurahan')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');


    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $out_pkt = $out_pkt->whereIn('ref_skpd.id', $skpd_ids);
    }

    $out_pkt = $out_pkt
    ->where('profil_peserta.active', true)
    ->where('ref_kelompok_sasaran.active', true);

    if ($jenis == 'prop') {
      $out_pkt = $out_pkt->groupBy('profil_peserta.kabupaten');
    }
    if ($jenis == 'kab') {
      $out_pkt = $out_pkt->where('profil_peserta.kabupaten', $filter)
        ->groupBy('profil_peserta.kecamatan');
    }
    if ($jenis == 'kec') {
      $out_pkt = $out_pkt->where('profil_peserta.kecamatan', $filter)
        ->groupBy('profil_peserta.kelurahan');
    }
    if ($jenis == 'kel') {
      $out_pkt = $out_pkt->where('profil_peserta.kelurahan', $filter)
        ->groupBy('profil_peserta.kelurahan');
    }
    $out_pkt = $out_pkt->groupBy([
      'profil_peserta.jenis_kelamin',
      'profil_peserta.ktp_jakarta',
      'ref_kelompok_sasaran.id',
      'ref_kelompok_sasaran.nama',
      'ref_tahapan.id',
      'ref_tahapan.urutan',
      'ref_tahapan.nama',
    ])
      ->orderBy('jumlah', 'desc')
      ->get();

    return $out_pkt;
  }
  /*
    End Pivot SKPD Help
  */

  /*
    Series SKPD/UKPD Help
  */
  public function seriesSkpdTahapan($kode_skpd = null, $tahun = null, $num = 10, $urutan = null)
  {
    $pks = $this->getPKS($kode_skpd, $tahun);

    $out_pkt = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw('ref_skpd.kode as sid'),
        \DB::raw('ref_skpd.nama as skpd'),
        \DB::raw('count(DISTINCT profil_peserta.id) as jumlah'),
      ])
      ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $out_pkt = $out_pkt->whereIn('ref_skpd.id', $skpd_ids);
      } else {
        $out_pkt = $out_pkt->where('ref_skpd.is_skpd', true);
      }
    } else {
      $out_pkt = $out_pkt->where('ref_skpd.is_skpd', true);
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $out_pkt = $out_pkt->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $out_pkt = $out_pkt->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    if ($tahun != 'all') { //jika filter selain all/semua
      $out_pkt = $out_pkt->where('peserta_kelompok_sasaran.periode', $tahun);
    }

    $out_pkt = $out_pkt
    ->where('ref_kelompok_sasaran.active', true)
    ->where('profil_peserta.active', true)
    ->where('ref_skpd.active', true)
    ->groupBy([
      // 'ref_skpd.id',
      'ref_skpd.kode',
      'ref_skpd.nama'
     ])
    ->orderBy('ref_skpd.kode', 'asc')
    ->orderBy('jumlah', 'asc')
    ->limit($num)
    ->get();

    return $out_pkt;
  }

  public function seriesUkpdTahapan($kode_skpd = null, $tahun = null, $urutan = null)
  {
    $pks = $this->getPKS($kode_skpd, $tahun);
    $ukpd = $this->getUkpd();

    //hitung pivot peserta pkt di skpd diambil dari data ukpd
    $out_pkt_ukpd = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw('ref_skpd.kode as sid'),
        \DB::raw('ref_skpd.nama as skpd'),
        \DB::raw('count(DISTINCT profil_peserta.id) as jumlah'),
      ])
      ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
      ->joinSub($ukpd, 'ukpd', function ($join) {
        $join->on('ukpd.id', '=', 'profil_peserta.skpd_id');
      });

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);

      if (is_skpd($kode_skpd)) {
        $out_pkt_ukpd = $out_pkt_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk')
          ->where('ref_kelompok_sasaran.active', true)
          ->whereIn('ref_skpd.id', $skpd_ids);
      } else {
        $out_pkt_ukpd = $out_pkt_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode')
          ->where('ref_kelompok_sasaran.active', true)
          ->whereIn('ref_skpd.id', $skpd_ids);
      }
    } else {
      $out_pkt_ukpd = $out_pkt_ukpd
        ->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk')
        ->where('ref_kelompok_sasaran.active', true);
    }

    if ($tahun != 'all') { //jika filter selain all/semua
      $out_pkt_ukpd = $out_pkt_ukpd->where('peserta_kelompok_sasaran.periode', $tahun);
    }

    $out_pkt_ukpd = $out_pkt_ukpd
    ->where('ref_kelompok_sasaran.active', true)
    ->where('profil_peserta.active', true)
    ->groupBy([
      // 'ref_skpd.id',
      'ref_skpd.kode',
      'ref_skpd.nama'
    ])
    ->orderBy('jumlah', 'desc')
    ->get();

    return $out_pkt_ukpd;
  }
  /*
    End Series SKPD UKPD Help
  */

  /*
    Series Gender Help
  */
  public function seriesGenderSkpd($kode_skpd = null, $tahun = null, $urutan = null)
  {
    $tahapan_terakhir = config('rawquery.dashboard.tahapan_terakhir');

    $out_pkt = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw('profil_peserta.jenis_kelamin as gender'),
        \DB::raw('SUM(' . clean_and_trim($tahapan_terakhir) . ') as jumlah'),
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->join('ref_skpd', 'ref_skpd.id', 'profil_peserta.skpd_id');

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $out_pkt = $out_pkt->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $out_pkt = $out_pkt->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $out_pkt = $out_pkt->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }
    // jika filter selain all/semua
    if ($tahun != 'all') {
      $out_pkt = $out_pkt->where('peserta_kelompok_sasaran.periode', $tahun);
    }
    $out_pkt = $out_pkt->where('ref_tahapan.active',true)
    ->where('profil_peserta.active', true)
    ->where('ref_kelompok_sasaran.active', true)
    ->whereNotIn('profil_peserta.id', function ($q) {
      $q->select('peserta_id')->from('peserta_pelatihan_antrians');
    })
    ->groupBy('profil_peserta.jenis_kelamin')
    ->orderBy('jumlah', 'asc')
    ->get();

    return $out_pkt;
  }

  public function seriesGenderUkpd($kode_skpd = null, $tahun = null, $urutan = null)
  {
    $pt = $this->getPesertaTahapan($kode_skpd, $tahun, $urutan, true, true);
    $tahapan_terakhir = $pt->tahapan_terakhir;

    $ukpd = $this->getUkpd();

    $out_pkt_ukpd = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw('profil_peserta.jenis_kelamin as gender'),
        \DB::raw('count(profil_peserta.id) as jumlah'),
      ])
      ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
        $join->on('tahapan.peserta_id', '=', 'profil_peserta.id');
      })
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->joinSub($ukpd, 'ukpd', function ($join) {
        $join->on('ukpd.id', '=', 'ref_pelatihan.skpd_id')
          ->orOn('ukpd.id', '=', 'profil_peserta.skpd_id');
      });

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);

      if (is_skpd($kode_skpd)) {
        $out_pkt_ukpd = $out_pkt_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk')
          ->whereIn('ref_skpd.id', $skpd_ids);
      } else {
        $out_pkt_ukpd = $out_pkt_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode')
          ->whereIn('ref_skpd.id', $skpd_ids);
      }
    } else {
      $out_pkt_ukpd = $out_pkt_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk');
    }

    $out_pkt_ukpd = $out_pkt_ukpd->groupBy('profil_peserta.jenis_kelamin')
      ->orderBy('jumlah', 'asc')
      ->get();

    return $out_pkt_ukpd;
  }
  /*
    End Series Gender Help
  */

  /*
    Series Kelompok Sasaran Help
  */
  public function seriesKelompokSasaranSkpd($kode_skpd = null, $tahun = null, $urutan = null)
  {
    $tahapan_terakhir = config('rawquery.dashboard.tahapan_terakhir');

    $out_pkt = \DB::connection(config('database.replica'))->table('peserta_kelompok_sasaran');
    $out_pkt = $out_pkt
      ->select([
        \DB::raw('ref_kelompok_sasaran.id as kid'),
        \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
        \DB::raw('SUM(' . clean_and_trim($tahapan_terakhir) . ') as jumlah')
      ])
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kelompok_sasaran.peserta_id')
      ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if (!empty($kode_skpd)) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $out_pkt = $out_pkt->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $out_pkt = $out_pkt->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $out_pkt = $out_pkt->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $out_pkt = $out_pkt->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    if ($tahun != 'all') {
      $out_pkt = $out_pkt->where('peserta_kelompok_sasaran.periode', $tahun);
    }

    $out_pkt = $out_pkt
    ->where('profil_peserta.active', true)
    ->where('ref_kelompok_sasaran.active', true)
    ->whereNotIn('profil_peserta.id', function ($q) {
      $q->select('peserta_id')->from('peserta_pelatihan_antrians');
    })
    ->groupBy([
      'ref_kelompok_sasaran.id',
      'ref_kelompok_sasaran.nama'
    ])
    ->get();

    return $out_pkt;
  }

  public function seriesKelompokSasaranUkpd($kode_skpd = null, $tahun = null, $urutan = null)
  {
    $pt = $this->getPesertaTahapan($kode_skpd, $tahun, $urutan, true, true);
    $tahapan_terakhir = $pt->tahapan_terakhir;

    $ukpd = $this->getUkpd();

    $out_pkt_ukpd = \DB::connection(config('database.replica'))->table('peserta_kelompok_sasaran');
    $out_pkt_ukpd = $out_pkt_ukpd
      ->select([
        \DB::raw('ref_kelompok_sasaran.id as kid'),
        \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
        \DB::raw('count(peserta_kelompok_sasaran.id) as jumlah'),
      ])
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->joinSub($ukpd, 'ukpd', function ($join) {
        $join->on('ukpd.id', '=', 'ref_pelatihan.skpd_id')
          ->orOn('ukpd.id', '=', 'profil_peserta.skpd_id');
      })
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_kelompok_sasaran.peserta_id')
      ->joinSub($tahapan_terakhir, 'tahapan', function ($join) {
        $join->on('tahapan.peserta_id', '=', 'profil_peserta.id');
      });

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        if (is_skpd($kode_skpd)) {
          $out_pkt_ukpd = $out_pkt_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk');
        } else {
          $out_pkt_ukpd = $out_pkt_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode');
        }
        $out_pkt_ukpd = $out_pkt_ukpd->whereIn('ref_skpd.id', $skpd_ids);
      }
    } else {
      $out_pkt_ukpd = $out_pkt_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk');
    }

    $out_pkt_ukpd = $out_pkt_ukpd->where('ref_kelompok_sasaran.active', true);

    $out_pkt_ukpd = $out_pkt_ukpd
      ->groupBy('kelompok_sasaran_id')
      ->get();

    return $out_pkt_ukpd;
  }
  /*
    End Series Kelompok Sasaran Help
  */


  /*
    Pivot Realisasi Help
  */
  public function getPesertaTahapanRealisasi($kode_skpd = null, $tahun = null, $urutan = null)
  {
    $tahapan = Tahapan::where('urutan', $urutan)->first();
    $peserta_tahapan = \DB::connection(config('database.replica'))->table('peserta_tahapan')
      ->select([
        'peserta_tahapan.peserta_id',
        \DB::raw('max(tahapan_id) as tid')
      ])
      ->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan.peserta_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $peserta_tahapan = $peserta_tahapan->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', function ($skpd) {
          $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
            ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
        });

      if (auth()->user()->profil->skpd->id_induk != 0) {
        $peserta_tahapan = $peserta_tahapan->where('ref_skpd.kode', $kode_skpd);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $peserta_tahapan = $peserta_tahapan->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $peserta_tahapan = $peserta_tahapan->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    //jika filter selain all/semua
    if ($tahun != 'all') {
      if ($tahun < '2019') {
        $peserta_tahapan = $peserta_tahapan->where('peserta_kelompok_sasaran.created_at', 1);
      } else {
        $peserta_tahapan = $peserta_tahapan->where('peserta_kelompok_sasaran.periode', $tahun);
      }
    }

    if ($tahapan) {
      if ($tahapan->urutan == 1) {
        $peserta_tahapan = $peserta_tahapan->where('peserta_tahapan.tahapan_id', $tahapan->id);
        $peserta_tahapan = $peserta_tahapan->where('peserta_tahapan.status', 'persiapan');
      } else {
        $peserta_tahapan = $peserta_tahapan->where('peserta_tahapan.tahapan_id', '>=', $tahapan->id);
        $peserta_tahapan = $peserta_tahapan->where('peserta_tahapan.status', 'tervalidasi');
      }
    } else {
      $peserta_tahapan = $peserta_tahapan->where('peserta_tahapan.status', 'tervalidasi');
    }

    // $peserta_tahapan = $peserta_tahapan->groupBy('peserta_tahapan.peserta_id');

    $tahapan_terakhir = \DB::connection(config('database.replica'))->table('ref_tahapan')
      ->joinSub($peserta_tahapan, 'pt', function ($join) {
        $join->on('pt.tid', '=', 'ref_tahapan.id');
      })
      ->where('active', true);

    return (object) [
      'peserta_tahapan' => $peserta_tahapan,
      'tahapan_terakhir' => $tahapan_terakhir
    ];
  }

  public function pivotSkpdTahapanRealisasi($kode_skpd = '', $tahun = '', $urutan = null)
  {
    $tahapan = Tahapan::where('urutan', $urutan)->first();
    $pt = $this->getPesertaTahapan($kode_skpd, $tahun, $urutan);
    $tahapan_terakhir = $pt->tahapan_terakhir;

    //tahapan 1 only
    $skpd = \DB::connection(config('database.replica'))->table('peserta_tahapan');
    $skpd = $skpd
      ->select([
        \DB::raw('ref_skpd.kode as kode_skpd'),
        \DB::raw('ref_skpd.nama as skpd'),
        \DB::raw('profil_peserta.jenis_kelamin as gender'),
        \DB::raw('ref_kelompok_sasaran.id as kelompok_sasaran_urutan'),
        \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
        \DB::raw('max(ref_tahapan.urutan) as urutan_tahapan'),
        \DB::raw('max(ref_tahapan.nama) as tahapan'),
        \DB::raw('count(profil_peserta.id) as jumlah')
      ]);

    $skpd = $skpd->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
      ->join('ref_skpd', function ($skpd) {
        $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
          ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
      })
      ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
      ->where('ref_kelompok_sasaran.active', true);

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd = $skpd
          ->where('ref_skpd.kode', $kode_skpd);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $skpd = $skpd->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $skpd = $skpd->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    // jika filter selain all/semua
    if ($tahun != 'all') {
      if ($tahun < '2019') {
        $skpd = $skpd->where('peserta_kelompok_sasaran.created_at', 1);
      } else {
        $skpd = $skpd->where('peserta_kelompok_sasaran.periode', $tahun);
      }
    }

    if ($tahapan) {
      $skpd = $skpd->where('peserta_tahapan.tahapan_id', $tahapan->id);
      if ($tahapan->urutan == 1) {
        $skpd = $skpd->where('peserta_tahapan.status', 'persiapan');
      } else {
        $skpd = $skpd->where('peserta_tahapan.status', 'tervalidasi');
      }
    } else {
      $skpd = $skpd->where('peserta_tahapan.status', 'tervalidasi');
    }
    $skpd = $skpd
      ->where('ref_kelompok_sasaran.active', true)
      ->where('ref_skpd.active', true)
      ->where('ref_skpd.is_skpd', true);

    $skpd = $skpd
      ->groupBy('ref_skpd.id')
      ->groupBy('profil_peserta.jenis_kelamin')
      ->groupBy('ref_kelompok_sasaran.id')
      ->groupBy('ref_tahapan.id')
      ->orderBy('jumlah', 'DESC')
      ->get();

    return $skpd;
  }

  public function pivotUkpdTahapanRealisasi($kode_skpd = null, $tahun = null, $urutan = null)
  {
    $tahapan = Tahapan::where('urutan', $urutan)->first();
    $pt = $this->getPesertaTahapan($kode_skpd, $tahun, $urutan);
    $ukpd = $this->getUkpd();

    //tahapan 1 only
    $peserta_ukpd = \DB::connection(config('database.replica'))->table('peserta_tahapan');
    $peserta_ukpd = $peserta_ukpd
      ->select([
        \DB::raw('ref_skpd.kode as kode_skpd'),
        \DB::raw('ref_skpd.nama as skpd'),
        \DB::raw('profil_peserta.jenis_kelamin as gender'),
        \DB::raw('ref_kelompok_sasaran.id as kelompok_sasaran_urutan'),
        \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
        \DB::raw('ref_tahapan.urutan as urutan_tahapan'),
        \DB::raw('ref_tahapan.nama as tahapan'),
        \DB::raw('count(profil_peserta.id) as jumlah')
      ]);

    $peserta_ukpd = $peserta_ukpd->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_tahapan.peserta_id')
      ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
      ->joinSub($ukpd, 'ukpd', function ($join) {
        $join->on('ukpd.id', '=', 'ref_pelatihan.skpd_id')
          ->orOn('ukpd.id', '=', 'profil_peserta.skpd_id');
      });

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      if (is_skpd($kode_skpd)) {
        $peserta_ukpd = $peserta_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk')
          ->where('ref_skpd.kode', $kode_skpd);
      } else {
        $peserta_ukpd = $peserta_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode')
          ->where('ref_skpd.kode', $kode_skpd);
      }
    } else {
      $peserta_ukpd = $peserta_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk');
    }


    // jika filter selain all/semua
    if ($tahun != 'all') {
      if ($tahun < '2019') {
        $peserta_ukpd = $peserta_ukpd->where('peserta_kelompok_sasaran.created_at', 1);
      } else {
        $peserta_ukpd = $peserta_ukpd->where('peserta_kelompok_sasaran.periode', $tahun);
      }
    }

    if ($tahapan) {
      $peserta_ukpd = $peserta_ukpd->where('peserta_tahapan.tahapan_id', $tahapan->id);
      if ($tahapan->urutan == 1) {
        $peserta_ukpd = $peserta_ukpd->where('peserta_tahapan.status', 'persiapan');
      } else {
        $peserta_ukpd = $peserta_ukpd->where('peserta_tahapan.status', 'tervalidasi');
      }
    } else {
      $peserta_ukpd = $peserta_ukpd->where('peserta_tahapan.status', 'tervalidasi');
    }
    $peserta_ukpd = $peserta_ukpd
      ->where('ref_kelompok_sasaran.active', true);

    $peserta_ukpd = $peserta_ukpd
      ->groupBy('ref_skpd.id')
      ->groupBy('profil_peserta.jenis_kelamin')
      ->groupBy('ref_kelompok_sasaran.id')
      ->groupBy('ref_tahapan.id')
      ->orderBy('jumlah', 'DESC')
      ->get();

    return $peserta_ukpd;
  }

  public function pivotWilayahTahapanRealisasi($jenis = null, $filter = null, $lokasi_pkt = null, $sub_lokasi = null, $kode_skpd = null, $tahun = null, $urutan = null)
  {
    $peserta_kelompok_sasaran = $this->getPKS($kode_skpd, $tahun, $urutan);
    $pt = $this->getPesertaTahapanRealisasi($kode_skpd, $tahun, $urutan);
    $tahapan_terakhir = $pt->tahapan_terakhir;

    $out_pkt = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw('"' . $sub_lokasi . '" as sub_lokasi'),
        $lokasi_pkt,
        \DB::raw('profil_peserta.jenis_kelamin as gender'),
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

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $kode = str_replace_last('000', '%', $kode_skpd);
      $out_pkt = $out_pkt->leftJoin('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->leftJoin('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
        ->join('ref_skpd', function ($skpd) {
          $skpd->on('ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
            ->orOn('ref_skpd.id', '=', 'profil_peserta.skpd_id');
        });
      $out_pkt = $out_pkt->where('ref_skpd.kode',  'like', $kode);
    }

    $out_pkt = $out_pkt->where('ref_kelompok_sasaran.active', true);

    if ($tahun != 'all') { //jika filter selain all/semua
      if ($tahun < '2019') {
        $out_pkt = $out_pkt->where('profil_peserta.created_at', 1);
      } else {
        $out_pkt = $out_pkt->whereYear('profil_peserta.created_at', $tahun);
      }
    }

    if ($jenis == 'prop') {
      $out_pkt = $out_pkt->groupBy('profil_peserta.kabupaten');
    }
    if ($jenis == 'kab') {
      $out_pkt = $out_pkt->where('profil_peserta.kabupaten', $filter)
        ->groupBy('profil_peserta.kecamatan');
    }
    if ($jenis == 'kec') {
      $out_pkt = $out_pkt->where('profil_peserta.kecamatan', $filter)
        ->groupBy('profil_peserta.kelurahan');
    }
    if ($jenis == 'kel') {
      $out_pkt = $out_pkt->where('profil_peserta.kelurahan', $filter)
        ->groupBy('profil_peserta.kelurahan');
    }

    $out_pkt = $out_pkt->groupBy('profil_peserta.jenis_kelamin')
      ->groupBy('ref_kelompok_sasaran.id')
      ->groupBy('tahapan.id')
      ->orderBy('jumlah', 'desc')
      ->get();

    return $out_pkt;
  }
  /*
    End Pivot Realisasi Help
  */

  /*
    Indikator
    OMSET, ASET, TENAGA KERJA
    Filter Berdasarkan tahun tanggal_input indikator
    Sedangkan untuk indikator capaian / persentase berdasarkan tahun peserta_kelompok_sasaran
  */
  public function indikatorAsetTenagaKerjaPra($kode_skpd, $tahun, $jenis_input)
  {
    $indikator_pra = new PesertaIndikatorPra;
    $indikator_pra->setConnection(config('database.replica'));
    $last_indikator = $indikator_pra->select([
      'peserta_id',
      \DB::raw('max(jenis_input) as jenis_input')
    ])
      ->where('jenis_indikator', $jenis_input)
      ->where('is_validated', 1)
      ->groupBy('peserta_id')
      ->groupBy(DB::raw('EXTRACT(YEAR FROM tanggal_input)'));
    $indikator_pra = $indikator_pra->select([
      config('database.default') == 'mysql' ? \DB::raw('YEAR(peserta_indikator_pra.tanggal_input) as tahun') : \DB::raw('EXTRACT(YEAR FROM peserta_indikator_pra.tanggal_input) as tahun'),
      \DB::raw('sum(peserta_indikator_pra.nilai) as nilai'),
      'peserta_indikator_pra.jenis_input'
    ])
      ->join('peserta_pra_pkt', 'peserta_pra_pkt.id', 'peserta_indikator_pra.peserta_id')
      ->join('ref_skpd', 'ref_skpd.kode', 'peserta_pra_pkt.kode_skpd')
      ->joinSub($last_indikator, 'last_indikator', function ($join) {
        $join->on('last_indikator.peserta_id', '=', 'peserta_indikator_pra.peserta_id')
          ->on('last_indikator.jenis_input', '=', 'peserta_indikator_pra.jenis_input');
      })
      ->where('jenis_indikator',$jenis_input)
      ->where('is_validated', '1');

     if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        $indikator_pra = $indikator_pra->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $indikator_pra = $indikator_pra->groupBy('peserta_indikator_pra.jenis_input')
      ->groupBy(config('database.default') == 'mysql' ? \DB::raw('YEAR(peserta_indikator_pra.tanggal_input)') : \DB::raw('EXTRACT(YEAR FROM peserta_indikator_pra.tanggal_input)'))
      ->orderBy(config('database.default') == 'mysql' ? \DB::raw('YEAR(peserta_indikator_pra.tanggal_input)') : \DB::raw('EXTRACT(YEAR FROM peserta_indikator_pra.tanggal_input)'), 'desc')
      ->orderBy('peserta_indikator_pra.jenis_input')
      ->get();

    return $indikator_pra;
  }

  public function indikatorAsetTenagaKerja($kode_skpd, $tahun, $jenis_input)
  {
    $years = collect(explode(',', $tahun));

    $query = DB::connection(config('database.replica'))->table('peserta_indikators');
    $query = $query->select(
      config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM peserta_indikators.tanggal_input ) AS tahun"),
      'peserta_indikators.nilai as nilai',
      'peserta_indikators.jenis_input as jenis_input'
    )
    ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_indikators.peserta_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->where('is_validated', 1)
    ->where('peserta_indikators.jenis_indikator', $jenis_input)
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'where' : 'orWhere';
        $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), $value);
      }
    });

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    $query = $query->get();

    $periodes = collect(['semester1' => 'Semester 1', 'semester2' => 'Semester 2']);

    $result = $years->map(function ($year) use ($query, $periodes) {
      $tahun = $query->where('tahun', $year);

      $output = $periodes->map(function ($periode, $key) use ($year, $tahun) {
        $jumlah = $tahun->where('jenis_input', $key)->sum('nilai');

        $period = explode(' ', $periode);
        $period = implode("\n ", $period);

        return [
          'periode' => $period,
          'tahun' => $year,
          'jumlah' => $jumlah
        ];
      });

      return $output->values();
    });

    return $result->sortBy('tahun')->values();
  }
  // Function Name = Table untuk Persebaran Usaha Jakpreneur Per Kecamatan
  public function profilUsahaWilayah($kode_skpd, $filter_select)
  {
    if (!auth()->user()->is_super_admin) {
      $cek_skpd = Skpd::where('kode', $kode_skpd)->latest('id')->first();
      $skpd_old = optional($cek_skpd)->kode_lama;
      $skpd_old = array_map('trim', explode(",", $skpd_old));
    }

    $pks = $this->getPKS();
    $tahapan_terakhir = config('rawquery.dashboard.tahapan_terakhir');
    
    /*
    $peserta_profil_usaha = \DB::table('peserta_profil_usaha')
      ->select([
        'peserta_profil_usaha.id',
        'peserta_profil_usaha.peserta_id AS peserta_id',
        'peserta_profil_usaha.alamat_rumah',
        'ref_kecamatan.nama as kecamatan_usaha',
        'peserta_profil_usaha.operasional_usaha'
      ])
      ->leftJoin('ref_kecamatan', 'ref_kecamatan.id', '=', 'peserta_profil_usaha.kecamatan_id')
      ->groupBy([
        'peserta_profil_usaha.id',
        'peserta_profil_usaha.peserta_id',
        'peserta_profil_usaha.alamat_rumah',
        'peserta_profil_usaha.operasional_usaha',
        'ref_kecamatan.nama',
      ]);

    $query = ProfilPeserta::select(
      \DB::raw('(CASE WHEN peserta_profil_usaha.alamat_rumah = 1 THEN profil_peserta.kecamatan ELSE peserta_profil_usaha.kecamatan_usaha END) kecamatan'),
      \DB::raw('count(CASE WHEN peserta_profil_usaha.alamat_rumah = 1 THEN profil_peserta.kecamatan ELSE peserta_profil_usaha.kecamatan_usaha END) as total')
    )
       ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      // ->join('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd','ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->leftJoinSub($peserta_profil_usaha, 'peserta_profil_usaha', function ($join) {
        $join->on('peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id');
      });
    */

    $query = ProfilPeserta::select(
      'v_profil_usaha.kecamatan',
      'v_profil_usaha.kabupaten',
      'v_profil_usaha.provinsi',
      \DB::raw('count(v_profil_usaha.kecamatan) as total')
    )
    /*
    ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
      $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
    })
    */
    ->join('peserta_kelompok_sasaran','peserta_kelompok_sasaran.peserta_id','=','profil_peserta.id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->join('ref_skpd','ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->leftJoin('v_profil_usaha','v_profil_usaha.nik','=','profil_peserta.nik');


      if($filter_select == 'reaktivasi'){
        $query = $query ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                        ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
      }    

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    $query = $query->where('ref_kelompok_sasaran.active', true)
      ->where('v_profil_usaha.operasional_usaha', true)
      ->where('profil_peserta.is_have_usaha', true)
      ->where('profil_peserta.active', true)
      ->whereRaw("V_PROFIL_USAHA.PROVINSI = 'DKI JAKARTA'")
      ->WhereRaw("v_profil_usaha.KABUPATEN in (SELECT nama_kabupaten FROM V_PROVINSI_TO_KELURAHAN where provinsi_id = '31')")
      ->groupBy( 'v_profil_usaha.kecamatan',
      'v_profil_usaha.kabupaten',
      'v_profil_usaha.provinsi')
      ->orderBy('v_profil_usaha.kabupaten','DESC')
    //  ->groupBy([\DB::raw("CASE WHEN peserta_profil_usaha.alamat_rumah = 1 THEN profil_peserta.kecamatan ELSE peserta_profil_usaha.kecamatan_usaha END")])
    // dd(getQueries($query));
       ->get();

    return $query;
  }

    // Name Function = Persentase Berdasarkan Jenis Usaha
  // Function Date = 06/09/2022
  public function profilJenisUsaha($kode_skpd, $filter_select)
  {
    $pks = $this->getPKS();
  /*
    $query = \DB::table('V_PROFIL_USAHA')
    ->select(
      'V_PROFIL_USAHA.JENIS_USAHA',
      \DB::raw('count( distinct(V_PROFIL_USAHA.NIK) ) as jumlah')
    )
    ->join('profil_peserta', 'profil_peserta.nik', '=', 'V_PROFIL_USAHA.NIK')
   */ 
  //dd('profilJenisUsaha');exit;
  $query = \DB::table('profil_peserta')
    ->select(
      'V_PROFIL_USAHA.JENIS_USAHA',
      \DB::raw('count( distinct(V_PROFIL_USAHA.NIK) ) as jumlah')
    )
    ->leftjoin('V_PROFIL_USAHA','V_PROFIL_USAHA.NIK','=','profil_peserta.nik')
    ->join('users', 'users.username', '=', 'profil_peserta.nik')
    ->join('peserta_kelompok_sasaran','peserta_kelompok_sasaran.peserta_id','=','profil_peserta.id')  
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

  if($filter_select == 'reaktivasi'){
      $query = $query ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
      ->where('users_reaktivasi.aktivasi_whatsapp' , 1);
  }    

  if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
    $skpd_ids = $this->mappingSkpd($kode_skpd);
    if (!auth()->user()->isAdminUmkm()) {
      $query = $query->whereIn('ref_skpd.id', $skpd_ids);
    }
  }

  $query = $query
    ->where('V_PROFIL_USAHA.operasional_usaha', true)
    ->where('profil_peserta.active', true)
  //  ->where('profil_peserta.is_have_usaha', 1)
    ->where('ref_kelompok_sasaran.active', true)
    ->groupBy('V_PROFIL_USAHA.jenis_usaha')
    ->orderByDesc('jumlah')
 // dd(getQueries($query));  
    ->get();
    return $query;
  }

  public function dataGoDigital($kode_skpd, $filter_select)
  {
    /*
    $query = ProfilPeserta::select(
      'ref_general.nama as kategori',
      'ref_general.code',
      \DB::raw('count( ref_general.nama ) AS jumlah')
    )
    */
   // dd($filter_select);
    $query = ProfilPeserta::select(
      'ref_general.nama as kategori',
      'ref_general.code',
      \DB::raw(' count( distinct LINK_PEMASARAN_USAHA.PROFIL_USAHA_ID ) AS jumlah')
    )
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
    ->join('link_pemasaran_usaha', 'link_pemasaran_usaha.profil_usaha_id', '=', 'peserta_profil_usaha.id')
    ->leftJoin('ref_general', 'ref_general.id', '=', 'link_pemasaran_usaha.jenis')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if($filter_select == 'reaktivasi'){
      $query = $query ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                      ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
    }  

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }
      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    $query = $query
      ->where('peserta_profil_usaha.operasional_usaha', true)
      ->where('ref_kelompok_sasaran.active', true)
      ->whereNotNull('link_pemasaran_usaha.url')
      ->groupBy(['ref_general.nama', 'ref_general.code'])
      ->orderByDesc('jumlah')
     // dd(getQueries($query));
      ->get();

    return $query;
  }

  public function dataGoDigitalEorder($kode_skpd, $filter_select)
  {
    $query = \DB::connection(config('database.replica'))->table('V_REGISTERED_UMKM_REPORT');

    $query = $query->select([
      \DB::raw('count( v_registered_umkm_report.id ) AS jumlah_peserta'),
      \DB::raw('count( ref_skpd.id ) AS jumlah_peserta_jakpre_di_eo')
    ]);
    $query = $query
    ->leftjoin('profil_peserta', 'profil_peserta.nik', 'v_registered_umkm_report.nik_umkm')
    ->leftjoin('peserta_kelompok_sasaran','peserta_kelompok_sasaran.peserta_id','profil_peserta.id')
    ->leftjoin('profil_pendamping','profil_pendamping.id','peserta_kelompok_sasaran.pendamping_id')
    ->leftjoin('ref_skpd', 'ref_skpd.id', 'profil_pendamping.skpd_id');
    
    if($filter_select == 'reaktivasi'){
      $query = $query ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                      ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
    } 

    $query = $query->get();

    return $query;
  }

  public function export_perorangan_go_digital($kode_skpd, $filter_select)
  {
    $pks = $this->getPKSWithUsaha($kode_skpd);

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.alamat',
      'profil_peserta.no_rt',
      'profil_peserta.no_rw',
      'profil_peserta.kelurahan',
      'profil_peserta.kecamatan',
      'profil_peserta.kabupaten',
      'profil_peserta.ponsel',
      'profil_peserta.email',
      'profil_peserta.pendidikan',
      'profil_peserta.active',
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'peserta_kelompok_sasaran.kelompok_sasaran_id as kelompok_sasaran',
      'peserta_kelompok_sasaran.tgl_daftar',
      'peserta_kelompok_sasaran.periode',
      'profil_peserta.is_have_usaha',
      \DB::raw("(SELECT COUNT(PESERTA_PROFIL_USAHA.ID) FROM PESERTA_PROFIL_USAHA WHERE PESERTA_PROFIL_USAHA.PESERTA_ID = PROFIL_PESERTA.ID) AS JUMLAH_USAHA"),
      \DB::raw("(SELECT LISTAGG(PESERTA_PROFIL_USAHA.NAMA_USAHA, ',' ) WITHIN GROUP ( ORDER BY PESERTA_PROFIL_USAHA.NAMA_USAHA ) FROM PESERTA_PROFIL_USAHA WHERE PESERTA_PROFIL_USAHA.PESERTA_ID = PROFIL_PESERTA.ID) AS NAMA_USAHA1"),
      \DB::raw("(SELECT LISTAGG(USERS_PROFIL_USAHA.NAMA_KOMERSIL, ',' ) WITHIN GROUP ( ORDER BY USERS_PROFIL_USAHA.NAMA_KOMERSIL ) FROM USERS_PROFIL_USAHA WHERE USERS_PROFIL_USAHA.USER_ID = PROFIL_PESERTA.ID) AS NAMA_USAHA2"),
      \DB::raw("(select LISTAGG(REF_JENIS_USAHA.NAMA,',') within group (ORDER BY PESERTA_PROFIL_USAHA.ID)
      from PESERTA_PROFIL_USAHA 
      INNER JOIN REF_JENIS_USAHA on REF_JENIS_USAHA.ID = PESERTA_PROFIL_USAHA.JENIS_USAHA
      where PESERTA_PROFIL_USAHA.PESERTA_ID = PROFIL_PESERTA.id ) AS JENIS_USAHA1"),
      \DB::raw("(SELECT LISTAGG(USERS_PROFIL_USAHA.JENIS_USAHA, ',' ) WITHIN GROUP ( ORDER BY USERS_PROFIL_USAHA.JENIS_USAHA ) FROM USERS_PROFIL_USAHA WHERE USERS_PROFIL_USAHA.USER_ID = PROFIL_PESERTA.ID) AS JENIS_USAHA2"),
     
  /*   
  \DB::raw(
         "NVL(
          (
          SELECT
            LISTAGG ( PESERTA_PROFIL_USAHA.NAMA_USAHA, ',' ) WITHIN GROUP ( ORDER BY PESERTA_PROFIL_USAHA.NAMA_USAHA ) 
          FROM
            PESERTA_PROFIL_USAHA 
          WHERE
            PESERTA_PROFIL_USAHA.PESERTA_ID = PROFIL_PESERTA.ID 
          ),
          (
          SELECT
            LISTAGG ( USERS_PROFIL_USAHA.NAMA_KOMERSIL, ',' ) WITHIN GROUP ( ORDER BY USERS_PROFIL_USAHA.NAMA_KOMERSIL ) 
          FROM
            USERS_PROFIL_USAHA 
          WHERE
            USERS_PROFIL_USAHA.USER_ID = PROFIL_PESERTA.ID 
          )
         ) as nama_usaha"
      ),
      \DB::raw(
        "NVL(
          (
            select LISTAGG(REF_JENIS_USAHA.NAMA,',') within group (ORDER BY PESERTA_PROFIL_USAHA.ID)
            from PESERTA_PROFIL_USAHA 
            INNER JOIN REF_JENIS_USAHA on REF_JENIS_USAHA.ID = PESERTA_PROFIL_USAHA.JENIS_USAHA
            where PESERTA_PROFIL_USAHA.PESERTA_ID = PROFIL_PESERTA.id
          ),
          (
          SELECT
            LISTAGG ( USERS_PROFIL_USAHA.JENIS_USAHA, ',' ) WITHIN GROUP ( ORDER BY USERS_PROFIL_USAHA.JENIS_USAHA ) 
          FROM
            USERS_PROFIL_USAHA 
          WHERE
            USERS_PROFIL_USAHA.USER_ID = PROFIL_PESERTA.ID 
          )
         ) as jenis_usaha"
      ),
    */  
      \DB::raw("(CASE WHEN peserta_kelompok_sasaran.link_usaha != 0 THEN 'SUDAH' ELSE 'BELUM' END) go_digital"),
      'peserta_kelompok_sasaran.link_usaha',
    //  \DB::raw("( select count( peserta_profil_usaha.id ) from peserta_profil_usaha where peserta_profil_usaha.peserta_id = profil_peserta.id and peserta_profil_usaha.operasional_usaha = 1 ) as operasional_aktif"),
    //  \DB::raw("( select count( peserta_profil_usaha.id ) from peserta_profil_usaha where peserta_profil_usaha.peserta_id = profil_peserta.id and peserta_profil_usaha.operasional_usaha = 0 ) as operasional_nonaktif")
        \DB::raw("( select count( USERS_PROFIL_USAHA.id ) FROM USERS_PROFIL_USAHA WHERE USERS_PROFIL_USAHA.USER_ID = USERS.id AND USERS_PROFIL_USAHA.operasional_usaha = 1 ) as operasional_aktif"),
        \DB::raw("( select count( USERS_PROFIL_USAHA.id ) FROM USERS_PROFIL_USAHA WHERE USERS_PROFIL_USAHA.USER_ID = USERS.id AND USERS_PROFIL_USAHA.operasional_usaha = 0 ) as operasional_nonaktif")
    ])
    ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
    ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
      $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
    })
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');
    
    if($filter_select == 'reaktivasi'){
      $query = $query ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
    }  

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }
      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }
   
    
    $query = $query
      ->where('ref_kelompok_sasaran.active', true)
      ->distinct()
      ->get();
    

    foreach ($query as $data) {
      if ($data->kelompok_sasaran == 2) $kel_sasaran = 'Wirausaha Pemula';
      if ($data->kelompok_sasaran == 3) $kel_sasaran = 'Wirausaha Naik Kelas';
      if ($data->nama_usaha == null )

      yield collect([
        'Nama Lengkap' => $data->nama,
        'NIK' => $data->nik,
        'Alamat' => $data->alamat,
        'RT' => $data->no_rt,
        'RW' => $data->no_rw,
        'Kelurahan' => $data->kelurahan,
        'Kecamatan' => $data->kecamatan,
        'Kabupaten' => $data->kabupaten,
        'Ponsel' => $data->ponsel,
        'Email' => $data->email,
        'Pendidikan' => $data->pendidikan,
        'Aktif' => $data->active == 1 ? 'YA' : 'TIDAK',
        'Kasatpel' => $data->kasatpel,
        'Pendamping' => $data->pendamping,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $kel_sasaran,
        'Tanggal Daftar' => $data->tgl_daftar,
        'Periode Terdaftar' => $data->periode,
        'Punya Usaha ?' => $data->is_have_usaha == 1 ? 'PUNYA' : 'BELUM',
        'Jumlah Usaha' => $data->jumlah_usaha,
        'Nama Usaha' => $data->nama_usaha,
        'Go Digital ?' => $data->go_digital,
        'Jumlah Link' => $data->link_usaha,
        'Operasional Aktif' => $data->operasional_aktif,
        'Operasional Nonaktif' => $data->operasional_nonaktif
      ]);
    }
  }

  // Export Eorder Godigital Start
  public function export_eorder_go_digital($kode_skpd)
  {
    $pks = $this->getPKSWithUsaha($kode_skpd);

    $query = \DB::connection(config('database.replica'))
    ->table('V_REGISTERED_UMKM_REPORT')
    ->select([
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.alamat',
      'profil_pendamping.nama as pendamping',
      'profil_kasatpel.nama as kasatpel',
      'ref_skpd.nama as skpd',
      'peserta_kelompok_sasaran.kelompok_sasaran_id as kelompok_sasaran',
      // Eorder START
      'V_REGISTERED_UMKM_REPORT.NAMA_UMKM as nama_umkm_eorder',
      'V_REGISTERED_UMKM_REPORT.NO_HP_UMKM as no_hp_eorder',
      'V_REGISTERED_UMKM_REPORT.TAHUN_TERDAFTAR as tahun_daftar_eorder',
      'V_REGISTERED_UMKM_REPORT.EMAIL_UMKM as email_terdaftar_eorder',
      // Eorder END
      \DB::raw("(SELECT COUNT(PESERTA_PROFIL_USAHA.ID) FROM PESERTA_PROFIL_USAHA WHERE PESERTA_PROFIL_USAHA.PESERTA_ID = PROFIL_PESERTA.ID) AS JUMLAH_USAHA"),
      \DB::raw("(SELECT LISTAGG(PESERTA_PROFIL_USAHA.NAMA_USAHA, ',' ) WITHIN GROUP ( ORDER BY PESERTA_PROFIL_USAHA.NAMA_USAHA ) FROM PESERTA_PROFIL_USAHA WHERE PESERTA_PROFIL_USAHA.PESERTA_ID = PROFIL_PESERTA.ID) AS NAMA_USAHA"),
      \DB::raw("( select count( peserta_profil_usaha.id ) from peserta_profil_usaha where peserta_profil_usaha.peserta_id = profil_peserta.id and peserta_profil_usaha.operasional_usaha = 1 ) as operasional_aktif"),
      \DB::raw("( select count( peserta_profil_usaha.id ) from peserta_profil_usaha where peserta_profil_usaha.peserta_id = profil_peserta.id and peserta_profil_usaha.operasional_usaha = 0 ) as operasional_nonaktif")
    ])
    ->join('profil_peserta' ,'profil_peserta.nik', '=', 'v_registered_umkm_report.nik_umkm')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->Join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->Join('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }
      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    $query = $query
      ->distinct()
      ->get();


    foreach ($query as $data) {

      yield collect([
        'Nama Lengkap' => $data->nama,
        'NIK' => $data->nik,
        'Alamat' => $data->alamat,
        'Kasatpel' => $data->kasatpel,
        'Pendamping' => $data->pendamping,
        'SKPD' => $data->skpd,
        'Email di E-Order'=> $data->email_terdaftar_eorder,
        'Nama E-Order' => $data->nama_umkm_eorder,
        'No Hp TerDaftar Eorder' => $data->no_hp_eorder,
        'Tahun Daftar Eorder'=> $data->tahun_daftar_eorder
      ]);
    }
  }
  // Export Eorder Godigital END

  public function export_perplatform_go_digital($kode_skpd, $filter_select)
  {
    $pks = $this->getPKSWithUsaha($kode_skpd);

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      'profil_peserta.nama',
      'profil_peserta.nik',
      'profil_peserta.alamat',
      'profil_peserta.pendidikan',
      'ref_skpd.nama as skpd',
      'peserta_kelompok_sasaran.kelompok_sasaran_id as kelompok_sasaran',
      'peserta_kelompok_sasaran.tgl_daftar',
      'peserta_kelompok_sasaran.periode',
      'ref_general.nama as jenis_link',
      'link_pemasaran_usaha.nama as nama_link',
      'link_pemasaran_usaha.url',
      'link_pemasaran_usaha.id as id_link',
      'peserta_profil_usaha.nama_usaha',
      'peserta_profil_usaha.alamat_usaha',
      'peserta_profil_usaha.operasional_usaha'
    ])
    ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
      $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
    })
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->leftJoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
    ->join('link_pemasaran_usaha', 'link_pemasaran_usaha.profil_usaha_id', '=', 'peserta_profil_usaha.id')
    ->leftJoin('ref_general', 'ref_general.id', '=', 'link_pemasaran_usaha.jenis')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

    if($filter_select == 'reaktivasi'){
      $query = $query ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                      ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
    }  

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }
      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    $query = $query
      ->where('ref_kelompok_sasaran.active', true)
      // ->whereNotNull('link_pemasaran_usaha.url')
      ->groupBy([
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.alamat',
        'profil_peserta.pendidikan',
        'ref_skpd.nama',
        'peserta_kelompok_sasaran.kelompok_sasaran_id',
        'peserta_kelompok_sasaran.tgl_daftar',
        'peserta_kelompok_sasaran.periode',
        'ref_general.nama',
        'link_pemasaran_usaha.nama',
        'link_pemasaran_usaha.url',
        'link_pemasaran_usaha.id',
        'peserta_profil_usaha.nama_usaha',
        'peserta_profil_usaha.alamat_usaha',
        'peserta_profil_usaha.operasional_usaha'
      ])
      ->get();

    foreach ($query as $data) {
      if ($data->kelompok_sasaran == 2) $kel_sasaran = 'Wirausaha Pemula';
      if ($data->kelompok_sasaran == 3) $kel_sasaran = 'Wirausaha Naik Kelas';

      yield collect([
        'Nama Lengkap' => $data->nama,
        'NIK' => $data->nik,
        'Alamat' => $data->alamat,
        'Pendidikan' => $data->pendidikan,
        'SKPD' => $data->skpd,
        'Kelompok Sasaran' => $kel_sasaran,
        'Tanggal Daftar' => $data->tgl_daftar,
        'Periode Terdaftar' => $data->periode,
        'Jenis Link' => $data->jenis_link,
        'Nama Link' => $data->nama_link,
        'URL' => $data->url,
        'Nama Usaha' => $data->nama_usaha,
        'Alamat Usaha' => $data->alamat_usaha,
        'Operasional Usaha' => $data->operasional_usaha
      ]);
    }
  }

  public function indikatorOmsetPra($kode_skpd, $tahun, $jenis_input)
  {
    $indikator_pra = new PesertaIndikatorPra;
    $indikator_pra->setConnection(config('database.replica'));
    $select = config('database.default') == 'mysql' ? [
      \DB::raw('YEAR(tanggal_input) as tahun'),
      \DB::raw("DATE_FORMAT(tanggal_input,'%M') bulan"),
      \DB::raw("DATE_FORMAT(tanggal_input,'%m') month"),
      \DB::raw("DATE_FORMAT(tanggal_input,'%m-%Y') thbl"),
      \DB::raw('sum(nilai) as nilai')
    ] : [
      \DB::raw('EXTRACT(YEAR FROM tanggal_input) as tahun'),
      \DB::raw("TO_CHAR(tanggal_input, 'MONTH') bulan"),
      \DB::raw("TO_CHAR(tanggal_input, 'MM') month"),
      \DB::raw("TO_CHAR(tanggal_input, 'MM-YYYY') thbl"),
      \DB::raw('sum(nilai) as nilai')
    ];
    $indikator_pra = $indikator_pra->select($select);

    $indikator_pra = $indikator_pra
      ->join('peserta_pra_pkt', 'peserta_pra_pkt.id', 'peserta_indikator_pra.peserta_id')
      ->join('ref_skpd', 'ref_skpd.kode', 'peserta_pra_pkt.kode_skpd')
      ->where('peserta_indikator_pra.jenis_indikator', $jenis_input)
      ->where('is_validated', 1);

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        $indikator_pra = $indikator_pra->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $groupby = config('database.default') == 'mysql' ? ['tahun', 'bulan', 'thbl'] : [
      \DB::raw('EXTRACT(YEAR FROM tanggal_input)'),
      \DB::raw("TO_CHAR(tanggal_input, 'MONTH')"),
      \DB::raw("TO_CHAR(tanggal_input, 'MM')"),
      \DB::raw("TO_CHAR(tanggal_input, 'MM-YYYY')")
    ];
    $indikator_pra = $indikator_pra->groupBy($groupby);
    $indikator_pra = $indikator_pra->orderBy('thbl', 'asc');
    $indikator_pra = $indikator_pra->get();

    return $indikator_pra;
  }

  public function closeLoopTrxPra($kode_skpd, $tahun)
  {
    $closeLoop = new ModelsPasarJaya();
    $closeLoop->setConnection(config('database.replica'));
    $select = config('database.default') == 'mysql' ? [
      \DB::raw('tahun as tahun'),
      \DB::raw("bulan' as bulan"),
      \DB::raw("bulan as month"),
      \DB::raw("tahun AND bulan as thbl"),
      \DB::raw('sum(cash) as nilai')
    ] : [
      \DB::raw('tahun as tahun'),
      \DB::raw("bulan as bulan"),
      \DB::raw("bulan as month"),
      \DB::raw("bulan AND tahun, thbl"),
      \DB::raw('sum(nilai) as nilai')
    ];
    $closeLoop = $closeLoop->select($select);

    $closeLoop = $closeLoop
      ->join('profil_peserta', 'profil_peserta.nik', 'pasarjaya_cl.ktp')
      ->join('ref_skpd', 'ref_skpd.id', 'profil_peserta.skpd_id')
      ->where('profil_preserta.active', 1);

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        $closeLoop = $closeLoop->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $groupby = config('database.default') == 'mysql' ? ['tahun', 'bulan', 'thbl'] : [
      \DB::raw('EXTRACT(YEAR FROM tanggal_input)'),
      \DB::raw("TO_CHAR(tanggal_input, 'MONTH')"),
      \DB::raw("TO_CHAR(tanggal_input, 'MM')"),
      \DB::raw("TO_CHAR(tanggal_input, 'MM-YYYY')")
    ];
    $closeLoop = $closeLoop->orderBy('thbl', 'asc');
    $closeLoop = $closeLoop->groupBy($groupby);
    $closeLoop = $closeLoop->get();
    return $closeLoop;
  }

  public function closeLoopTrx($kode_skpd, $tahun)
  {
    $years = collect(explode(',', $tahun));

    $query = DB::connection(config('database.replica'))->table('pasarjaya_cl');
    $query = $query->select(
      config('database.default') == 'mysql' ? \DB::raw("bulan as bulan") : \DB::raw("bulan as bulan"),
      config('database.default') == 'mysql' ? \DB::raw("(tahun AS tahun") : \DB::raw("tahun AS tahun"),
      'profil_peserta.active',
      \DB::raw("SUM(pasarjaya_cl.debit + pasarjaya_cl.cash) total")
    )
      ->join('profil_peserta', 'profil_peserta.nik', '=', 'pasarjaya_cl.ktp')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
      ->where('profil_peserta.active', 1)
      ->groupBy('bulan', 'tahun', 'profil_peserta.active')
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'where' : 'orWhere';
          $q->$where(config('database.default') == 'mysql' ? \DB::raw("pasarjaya_cl.tahun") : \DB::raw("pasarjaya_cl.tahun"), $value);
        }
      });


    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
        $kasatpel_id = optional(auth()->user()->profil)->id;
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    $query = $query->get();
    $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
      $month = str_pad($m, 2, "0", STR_PAD_LEFT);
      $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
      return $res;
    }));
    $result = $years->map(function ($year) use ($query, $bulan) {
      $months = $query->where('tahun', $year);

      $output = $bulan->map(function ($month, $key) use ($year, $months) {
        $total = $months->where('bulan', $key)->sum('total');
        return [
          'bulan' => $month,
          'tahun' => $year,
          'jumlah' => $total
        ];
      });
      // dd($output);

      return $output->values();
    });


    return $result;
  }

  public function indikatorOmset($kode_skpd, $tahun, $jenis_input)
  {
    $jenis_input = 'omset';
    $years = collect(explode(',', $tahun));

    $query = DB::connection(config('database.replica'))->table('peserta_indikators');
    $query = $query->select(
      config('database.default') == 'mysql' ? \DB::raw("DATE_FORMAT( tanggal_input, '%m' ) bulan") : \DB::raw("TO_CHAR( tanggal_input, 'MM' ) bulan"),
      config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM peserta_indikators.tanggal_input ) AS tahun"),
      'peserta_indikators.is_validated',
      'peserta_indikators.nilai as nilai'
    )
    ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_indikators.peserta_id')
    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
    ->where('is_validated', 1)
    ->where('peserta_indikators.jenis_indikator', $jenis_input)
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'where' : 'orWhere';
        $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), $value);
      }
    });

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }

    $query = $query->get();
    $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
      $month = str_pad($m, 2, "0", STR_PAD_LEFT);
      $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
      return $res;
    }));

    $result = $years->map(function ($year) use ($query, $bulan) {
      $months = $query->where('tahun', $year);

      $output = $bulan->map(function ($month, $key) use ($year, $months) {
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

  // Indikator Eorder Start
  public function indikatorOmsetEorderPra($kode_skpd, $tahun, $jenis_input)
  {
    $indikator_pra = new PesertaIndikatorPra;
    $indikator_pra->setConnection(config('database.replica'));
    $select = config('database.default') == 'mysql' ? [
      \DB::raw('YEAR(tanggal_input) as tahun'),
      \DB::raw("DATE_FORMAT(tanggal_input,'%M') bulan"),
      \DB::raw("DATE_FORMAT(tanggal_input,'%m') month"),
      \DB::raw("DATE_FORMAT(tanggal_input,'%m-%Y') thbl"),
      \DB::raw('sum(nilai) as nilai')
    ] : [
      \DB::raw('EXTRACT(YEAR FROM tanggal_input) as tahun'),
      \DB::raw("TO_CHAR(tanggal_input, 'MONTH') bulan"),
      \DB::raw("TO_CHAR(tanggal_input, 'MM') month"),
      \DB::raw("TO_CHAR(tanggal_input, 'MM-YYYY') thbl"),
      \DB::raw('sum(nilai) as nilai')
    ];
    $indikator_pra = $indikator_pra->select($select);

    $indikator_pra = $indikator_pra
      ->join('peserta_pra_pkt', 'peserta_pra_pkt.id', 'peserta_indikator_pra.peserta_id')
      ->join('ref_skpd', 'ref_skpd.kode', 'peserta_pra_pkt.kode_skpd')
      ->where('peserta_indikator_pra.jenis_indikator', $jenis_input)
      ->where('is_validated', 1);

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        $indikator_pra = $indikator_pra->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    $groupby = config('database.default') == 'mysql' ? ['tahun', 'bulan', 'thbl'] : [
      \DB::raw('EXTRACT(YEAR FROM tanggal_input)'),
      \DB::raw("TO_CHAR(tanggal_input, 'MONTH')"),
      \DB::raw("TO_CHAR(tanggal_input, 'MM')"),
      \DB::raw("TO_CHAR(tanggal_input, 'MM-YYYY')")
    ];
    $indikator_pra = $indikator_pra->groupBy($groupby);
    $indikator_pra = $indikator_pra->orderBy('thbl', 'asc');
    $indikator_pra = $indikator_pra->get();

    return $indikator_pra;
  }

  public function indikatorOmsetEorder($kode_skpd, $tahun, $jenis_input)
  {
    $jenis_input = 'omset';
    $years = collect(explode(',', $tahun));

    $query = DB::connection(config('database.replica'))->table('V_TRANSACTION_REPORT');
    $query = $query->select(
      config('database.default') == 'mysql' ? \DB::raw("DATE_FORMAT( to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS'), '%m' ) bulan") : \DB::raw("TO_CHAR( to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS'), 'MM' ) bulan"),
      config('database.default') == 'mysql' ? \DB::raw("YEAR( to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS') ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS') ) AS tahun"),
      'V_TRANSACTION_REPORT.TOTAL_HARGA as nilai'
    )
    ->join('V_REGISTERED_UMKM_REPORT', 'V_REGISTERED_UMKM_REPORT.ID_UMKM', '=', 'V_TRANSACTION_REPORT.ID_UMKM')
    ->join('PROFIL_PESERTA', 'PROFIL_PESERTA.NIK', '=', 'V_REGISTERED_UMKM_REPORT.NIK_UMKM')
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
    ->leftJoin('REF_SKPD', 'REF_SKPD.ID', '=', 'profil_pendamping.SKPD_ID')
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'where' : 'orWhere';
        $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR(to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS'))") : \DB::raw("EXTRACT(YEAR FROM to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS') )"), $value);
      }
    });

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      // if (auth()->user()->isKasatpel()) {
      //   $kasatpel_id = optional(auth()->user()->profil)->id;
      //   $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      // }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }
    $query = $query->get();
    $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
      $month = str_pad($m, 2, "0", STR_PAD_LEFT);
      $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
      return $res;
    }));

    $result = $years->map(function ($year) use ($query, $bulan) {
      $months = $query->where('tahun', $year);

      $output = $bulan->map(function ($month, $key) use ($year, $months) {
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
  // Indikator Eorder END

  // capaian pra
  public function indikatorPersentasePra($kode_skpd, $tahun)
  {
    $indikator = new PesertaIndikatorPra;
    $indikator->setConnection(config('database.replica'));
    $indikator = $indikator->select([
      'peserta_indikator_pra.peserta_id'
    ])
      ->groupBy('peserta_indikator_pra.peserta_id');

    $peserta = new PesertaPraPkt;
    $peserta->setConnection(config('database.replica'));
    $peserta = $peserta->select([
      \DB::raw('count(peserta_pra_pkt.id) as jumlah'),
      \DB::raw('CASE WHEN indikator.peserta_id IS NULL THEN 0 ELSE 1 END AS status')
      // \DB::raw('IF(indikator.peserta_id IS NULL, 0, 1 ) AS status')

    ])
      ->leftJoinSub($indikator, 'indikator', function ($join) {
        $join->on('indikator.peserta_id', '=', 'peserta_pra_pkt.id');
      })
      ->join('profil_peserta', 'profil_peserta.id', '=', 'indikator.peserta_id')
      ->join('ref_skpd', 'ref_skpd.kode', 'peserta_pra_pkt.kode_skpd')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', 'peserta_pra_pkt.kelompok_sasaran_id')
      ->where('ref_kelompok_sasaran.active', 1)
      ->where('ref_skpd.tahun_aktif', 2019)
      ->where('peserta_pra_pkt.urutan_tahapan', '>=', 4);

    $peserta = $peserta->whereNotIn('peserta_pra_pkt.nik', function ($q) {
      $q->select('nik')->from('profil_peserta');
    });

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);

        $peserta = $peserta->whereIn('ref_skpd.id', $skpd_ids);
      }
    }
    $peserta = $peserta->groupBy(config('database.default') == 'mysql' ? 'status' : \DB::raw('CASE WHEN indikator.peserta_id IS NULL THEN 0 ELSE 1 END'))
      ->get();

    return $peserta;
  }

  // capaian
  public function indikatorPersentase($kode_skpd, $tahun)
  {
    $years = collect(explode(',', $tahun));
    $indikator = \DB::connection(config('database.replica'))
    ->table('peserta_indikators')
    ->select([
      'peserta_indikators.peserta_id'
    ])
    ->groupBy('peserta_indikators.peserta_id');

    $peserta =  \DB::connection(config('database.replica'))->table('profil_peserta')->select([
      \DB::raw('count(profil_peserta.id) as jumlah'),
      config('database.default') == 'mysql' ? \DB::raw('IF(indikator.peserta_id IS NULL, 0, 1 ) AS status') : \DB::raw('CASE WHEN indikator.peserta_id IS NULL THEN 0 ELSE 1 END AS status')
    ])
    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', 'profil_peserta.id')
    ->leftJoinSub($indikator, 'indikator', function ($join) {
      $join->on('indikator.peserta_id', '=', 'profil_peserta.id');
    })
    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
    ->join('ref_skpd','ref_skpd.id', '=', 'profil_peserta.skpd_id')
    ->where('ref_kelompok_sasaran.active', 1)
    ->where('profil_peserta.is_have_usaha', 1)
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'where' : 'orWhere';
        $q->$where('peserta_kelompok_sasaran.periode', $value);
      }
    });

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $peserta = $peserta->whereIn('ref_skpd.id', $skpd_ids);
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $peserta = $peserta->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $peserta = $peserta->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    $peserta = $peserta->groupBy(config('database.default') == 'mysql' ? 'status' : \DB::raw('CASE WHEN indikator.peserta_id IS NULL THEN 0 ELSE 1 END'))
    ->get();

    return $peserta;
  }

  public function getPesertaTahapanMin()
  {
    $lastTahapan = PesertaTahapan::select(
      'peserta_tahapan.peserta_id',
      \DB::raw('MAX(tahapan_id) as tid')
    )
      ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id');
    if ($tahun != 'all') {
      $lastTahapan = $lastTahapan->where('peserta_kelompok_sasaran.periode', $tahun);
    }
    $lastTahapan = $lastTahapan
      ->join('ref_tahapan', 'ref_tahapan.id', 'peserta_tahapan.tahapan_id')
      ->where('ref_tahapan.urutan', '>=', 4)
      ->groupBy('peserta_tahapan.peserta_id');

    return $lastTahapan;
  }

  public function pesertaIndikator($jenis)
  {
    $indikator = \DB::connection(config('database.replica'))->table('peserta_indikators')
      ->select('peserta_id')
      ->where('is_validated', 1)
      ->where('jenis_indikator', "'" . $jenis . "'")->distinct();

    return $indikator;
  }

  public function pivotSkpdIndikator($kode_skpd = '', $tahun = '', $urutan = null)
  {
    $years = collect(explode(',', $tahun));

    //indikator
    //ambil pivot dari peserta pkt berdasarkan peserta_tahapan terakhir
    $peserta_skpd = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw('ref_skpd.kode as kode_skpd'),
        \DB::raw('ref_skpd.nama as skpd'),
        \DB::raw('count(DISTINCT profil_peserta.id) as total_peserta'),
        \DB::raw('count(DISTINCT peserta_indikators.peserta_id) as sudah_input'),
        \DB::raw("count(DISTINCT (CASE WHEN peserta_indikators.jenis_indikator = 'omset' THEN peserta_indikators.peserta_id ELSE NULL END)) as omset"),
        \DB::raw("count(DISTINCT (CASE WHEN peserta_indikators.jenis_indikator = 'aset' THEN peserta_indikators.peserta_id ELSE NULL END)) as aset"),
        \DB::raw("count(DISTINCT (CASE WHEN peserta_indikators.jenis_indikator = 'tenaga_kerja' THEN peserta_indikators.peserta_id ELSE NULL END)) as tenaga_kerja"),
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
      ->leftJoin('peserta_indikators', function ($skpd) {
        $skpd->on('peserta_indikators.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
        ->where('peserta_indikators.is_validated', 1);
      })
      ->where('ref_skpd.active', true)
      ->where('ref_skpd.is_skpd', true)
      ->where('ref_kelompok_sasaran.active', 1)
      ->where('profil_peserta.is_have_usaha', 1)
      ->where(function ($q) use ($years) {
        foreach ($years as $key => $value) {
          $where = $key == 0 ? 'whereYear' : 'orWhereYear';
          $q->$where('peserta_indikators.tanggal_input', $value);
        }
      })->whereNotIn('profil_peserta.id', function ($q) {
        $q->select('peserta_id')->from('peserta_pelatihan_antrians');
      });

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      $peserta_skpd = $peserta_skpd->whereIn('ref_skpd.id', $skpd_ids);
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $peserta_skpd = $peserta_skpd->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $peserta_skpd = $peserta_skpd->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    $peserta_skpd = $peserta_skpd
      ->groupBy([
        'ref_skpd.kode',
        'ref_skpd.nama'
      ])
      ->orderBy('total_peserta', 'desc')
      ->get();

    return $peserta_skpd;
  }

  public function pivotUkpdIndikator($kode_skpd = '', $tahun = '', $urutan = null)
  {
    $years = collect(explode(',', $tahun));
    $ukpd = $this->getUkpd();

    //ambil pivot dari peserta pkt berdasarkan peserta_tahapan terakhir
    $peserta_ukpd = \DB::connection(config('database.replica'))->table('profil_peserta')
      ->select([
        \DB::raw('ref_skpd.kode as kode_skpd'),
        \DB::raw('ref_skpd.nama as skpd'),
        \DB::raw('count(DISTINCT profil_peserta.id) as total_peserta'),
        \DB::raw('count(DISTINCT peserta_indikators.peserta_id) as sudah_input'),
        \DB::raw("count(DISTINCT (CASE WHEN peserta_indikators.jenis_indikator = 'omset' THEN peserta_indikators.peserta_id ELSE NULL END)) as omset"),
        \DB::raw("count(DISTINCT (CASE WHEN peserta_indikators.jenis_indikator = 'aset' THEN peserta_indikators.peserta_id ELSE NULL END)) as aset"),
        \DB::raw("count(DISTINCT (CASE WHEN peserta_indikators.jenis_indikator = 'tenaga_kerja' THEN peserta_indikators.peserta_id ELSE NULL END)) as tenaga_kerja"),
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('peserta_indikators', function ($skpd) {
        $skpd->on('peserta_indikators.peserta_id', '=', 'peserta_kelompok_sasaran.peserta_id')
        ->where('peserta_indikators.is_validated', 1);
      });

    if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);

      $peserta_ukpd = $peserta_ukpd
        ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
        ->where('ref_kelompok_sasaran.active', true)
        ->whereIn('ref_skpd.id', $skpd_ids);
    } else {
      $peserta_ukpd = $peserta_ukpd
        ->joinSub($ukpd, 'ukpd', function ($join) {
          $join->on('ukpd.id', '=', 'profil_peserta.skpd_id');
        })
        ->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk')
        ->where('ref_kelompok_sasaran.active', true);
    }

    if (auth()->user()->isKasatpel()) {
      $kasatpel_id = optional(auth()->user()->profil)->id;
      $peserta_ukpd = $peserta_ukpd->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')->where("profil_pendamping.kasatpel_id", $kasatpel_id);
    }

    if (auth()->user()->isPendamping()) {
      $pendamping_id = optional(auth()->user()->profil)->id;
      $peserta_ukpd = $peserta_ukpd->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
    }

    $peserta_ukpd = $peserta_ukpd->where('ref_kelompok_sasaran.active', 1)
    ->where('profil_peserta.is_have_usaha', 1)
    ->where(function ($q) use ($years) {
      foreach ($years as $key => $value) {
        $where = $key == 0 ? 'whereYear' : 'orWhereYear';
        $q->$where('peserta_indikators.tanggal_input', $value);
      }
    })->whereNotIn('profil_peserta.id', function ($q) {
      $q->select('peserta_id')->from('peserta_pelatihan_antrians');
    });

      $peserta_ukpd = $peserta_ukpd
      ->groupBy([
        // 'ref_skpd.id',
        'ref_skpd.kode',
        'ref_skpd.nama'
      ])
      ->orderBy('total_peserta', 'desc')
      ->get();

    return $peserta_ukpd;
  }

  public function seriesRekrutmenSkpdTahapan($kode_skpd = null, $tahun = null, $limit = 10)
  {
    $year = \Carbon\Carbon::now()->format('Y');
    $last_tahapan = \DB::connection(config('database.default'))->table('rekrutmen_pendaftar')
    ->selectRaw("user_id, max(rekrutmen_tahapan_id) tid")->groupBy("user_id");

    $query = \DB::connection(config('database.default'))->table('rekrutmen_pendaftar')
    ->select([
      \DB::raw('ref_skpd.id as sid'),
      \DB::raw('count(DISTINCT rekrutmen_pendaftar.user_id) as jumlah'),
    ])
      ->join('users', 'users.id', 'rekrutmen_pendaftar.user_id')
      ->join('rekrutmen_tahapan', 'rekrutmen_tahapan.id', 'rekrutmen_pendaftar.rekrutmen_tahapan_id')
      ->join('rekrutmen_seleksi', 'rekrutmen_seleksi.id', 'rekrutmen_tahapan.seleksi_id')
      ->join('ref_tahapan_seleksi', 'ref_tahapan_seleksi.id', 'rekrutmen_tahapan.tahapan_seleksi_id')
      ->join('ref_skpd', function ($skpd) use ($year) {
        $skpd->on('ref_skpd.kode', '=', 'rekrutmen_seleksi.kode_skpd')
          ->where('ref_skpd.tahun_aktif', $year);
      })
      ->whereIn("rekrutmen_pendaftar.id", function ($q) use ($last_tahapan) {
        $q->select("id")
        ->from("rekrutmen_pendaftar")
        ->joinSub($last_tahapan, 'latest', function ($join) {
          $join->on('rekrutmen_pendaftar.user_id', '=', 'latest.user_id')
          ->on('rekrutmen_pendaftar.rekrutmen_tahapan_id', '=', 'latest.tid');
        });
      });

    if (!empty($kode_skpd)) {
      if (!auth()->user()->isAdminUmkm()) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if ($tahun != 'all') { //jika filter selain all/semua
      $query = $query->whereYear('rekrutmen_pendaftar.created_at', $tahun);
    }

    $query = $query
      ->groupBy(['ref_skpd.id'])
      ->limit($limit)
      ->get();

      return $query;
  }

  public function pesertaInputProfilUsaha($kode_skpd, $filter_select){
    $query = \DB::table('profil_peserta')->select(
      \DB::raw('count(distinct profil_peserta.nik) as total')
    )
    ->leftJoin('v_profil_usaha','v_profil_usaha.nik','=','profil_peserta.nik')
   // ->Join('users','users.profil_id','=','profil_peserta.id')
    ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.PESERTA_ID','=','PROFIL_PESERTA.ID')
    ->leftJoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','=','PESERTA_KELOMPOK_SASARAN.PENDAMPING_ID')
    ->leftJoin('PROFIL_KASATPEL','PROFIL_KASATPEL.ID','=','PROFIL_PENDAMPING.KASATPEL_ID')
    ->join('REF_KELOMPOK_SASARAN','REF_KELOMPOK_SASARAN.ID','=','PESERTA_KELOMPOK_SASARAN.KELOMPOK_SASARAN_ID')
    ->join('REF_SKPD','REF_SKPD.ID','=','PROFIL_PESERTA.SKPD_ID')
    ->where('PROFIL_PESERTA.ACTIVE', 1)
  //  ->where('PROFIL_PESERTA.IS_HAVE_USAHA', 1)
  //  ->where('V_PROFIL_USAHA.OPERASIONAL_USAHA', 1)
  //  ->where('V_PROFIL_USAHA.VERIFIKASI', 1)
    ->where('REF_KELOMPOK_SASARAN.ACTIVE', 1)
    ->whereRaw('v_profil_usaha.nik is not null');

    if($filter_select == 'reaktivasi'){
      $query = $query ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                      ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
    }  

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }
      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }
  //  dd(getQueries($query));
    $query = $query->get();
  //  dd($query);
    return $query;

  }

  public function pesertaBelumPunyaUsaha($kode_skpd, $filter_select){
    $query = \DB::table('profil_peserta')->select(
      \DB::raw('count(distinct profil_peserta.nik) as total')
    )
    ->leftJoin('v_profil_usaha','v_profil_usaha.nik','=','profil_peserta.nik')
    ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.PESERTA_ID','=','PROFIL_PESERTA.ID')
    ->leftJoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','=','PESERTA_KELOMPOK_SASARAN.PENDAMPING_ID')
    ->leftJoin('PROFIL_KASATPEL','PROFIL_KASATPEL.ID','=','PROFIL_PENDAMPING.KASATPEL_ID')
    ->join('REF_KELOMPOK_SASARAN','REF_KELOMPOK_SASARAN.ID','=','PESERTA_KELOMPOK_SASARAN.KELOMPOK_SASARAN_ID')
    ->join('REF_SKPD','REF_SKPD.ID','=','PROFIL_PESERTA.SKPD_ID')
    ->where('PROFIL_PESERTA.ACTIVE', 1)
  //  ->where('PROFIL_PESERTA.IS_HAVE_USAHA', 1)
  //  ->where('V_PROFIL_USAHA.OPERASIONAL_USAHA', 1)
  //  ->where('V_PROFIL_USAHA.VERIFIKASI', 1)
    ->where('REF_KELOMPOK_SASARAN.ACTIVE', 1)
    ->whereRaw('v_profil_usaha.nik is null');

    if($filter_select == 'reaktivasi'){
      $query = $query ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                      ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
    }  

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }
      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }
  //  dd(getQueries($query));
    $query = $query->get();
  //  dd($query);
    return $query;

  }

  public function pesertaBelumInputProfilUsaha($kode_skpd, $filter_select){
    $query = \DB::table('profil_peserta')->select(
      \DB::raw('count(distinct profil_peserta.nik) as total_belum_input')
    )
    ->leftJoin('v_profil_usaha','v_profil_usaha.nik','=','profil_peserta.nik')
   // ->Join('users','users.profil_id','=','profil_peserta.id')
    ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.PESERTA_ID','=','PROFIL_PESERTA.ID')
    ->leftJoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','=','PESERTA_KELOMPOK_SASARAN.PENDAMPING_ID')
    ->leftJoin('PROFIL_KASATPEL','PROFIL_KASATPEL.ID','=','PROFIL_PENDAMPING.KASATPEL_ID')
    ->join('REF_KELOMPOK_SASARAN','REF_KELOMPOK_SASARAN.ID','=','PESERTA_KELOMPOK_SASARAN.KELOMPOK_SASARAN_ID')
    ->join('REF_SKPD','REF_SKPD.ID','=','PROFIL_PESERTA.SKPD_ID')
    ->where('PROFIL_PESERTA.ACTIVE', 1)
  //  ->where('PROFIL_PESERTA.IS_HAVE_USAHA', 1)
  //  ->where('V_PROFIL_USAHA.OPERASIONAL_USAHA', 1)
    ->where('V_PROFIL_USAHA.VERIFIKASI','!=', 1)
    ->where('REF_KELOMPOK_SASARAN.ACTIVE', 1)
    ->whereRaw('v_profil_usaha.nik is not null');

    if($filter_select == 'reaktivasi'){
      $query = $query ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                      ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
    }  

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }
      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }
  //  dd(getQueries($query));
    $query = $query->get();
   // dd($query);
    return $query;

  }

  public function daftarPesertaProfilUsaha($kode_skpd, $filter_select){

    /*
   WHERE
	"V_PROFIL_USAHA"."OPERASIONAL_USAHA" = '1' 
	AND "PROFIL_PESERTA"."ACTIVE" = '1' 
	AND "REF_KELOMPOK_SASARAN"."ACTIVE" = '1' 
	and V_PROFIL_USAHA.NIK is not NULL
    */

    $query = \DB::table('profil_peserta')->select(
      'PROFIL_PESERTA.NIK',
      'PROFIL_PESERTA.NAMA',
      'PROFIL_PESERTA.EMAIL',
      'PROFIL_PESERTA.PONSEL',
      'REF_SKPD.NAMA as NAMA_SKPD',
      'PROFIL_PENDAMPING.NAMA as NAMA_PENDAMPING',
    )
    ->leftJoin('v_profil_usaha','v_profil_usaha.nik','=','profil_peserta.nik')
    ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
    ->join('PESERTA_KELOMPOK_SASARAN','PESERTA_KELOMPOK_SASARAN.PESERTA_ID','=','PROFIL_PESERTA.ID')
    ->leftJoin('PROFIL_PENDAMPING','PROFIL_PENDAMPING.ID','=','PESERTA_KELOMPOK_SASARAN.PENDAMPING_ID')
    ->leftJoin('PROFIL_KASATPEL','PROFIL_KASATPEL.ID','=','PROFIL_PENDAMPING.KASATPEL_ID')
    ->join('REF_KELOMPOK_SASARAN','REF_KELOMPOK_SASARAN.ID','=','PESERTA_KELOMPOK_SASARAN.KELOMPOK_SASARAN_ID')
    ->join('REF_SKPD','REF_SKPD.ID','=','PROFIL_PESERTA.SKPD_ID')
    ->where('PROFIL_PESERTA.ACTIVE', 1)
    ->where('V_PROFIL_USAHA.OPERASIONAL_USAHA', 1)
    ->where('REF_KELOMPOK_SASARAN.ACTIVE', 1)
    ->whereRaw('v_profil_usaha.nik is not null');

    if($filter_select == 'reaktivasi'){
      $query = $query ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                      ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
    }  

    if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
      $skpd_ids = $this->mappingSkpd($kode_skpd);
      if (!auth()->user()->isAdminUmkm()) {
        $query = $query->whereIn('ref_skpd.id', $skpd_ids);
      }
    }

    if (auth()->user()) {
      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }
      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
    }
 //   dd(getQueries($query));
    $query = $query->get();
   // dd($query);
    return $query;

  } 
  
}
