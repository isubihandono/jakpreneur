<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Http\Controllers\Backend\BackendController;
use App\Models\ProfilPeserta;
use App\Models\PelatihanWUIB;
use App\Models\PesertaPelatihanWuib;
use App\Models\MonitoringBantuanUsaha;

/**
* Class EloquentPesertaPraPktRepository.
*/
class DashboardMonitoringWuibRepository extends BackendController
{
  public function statistikPeserta($kode_skpd = '') {
    $profil = auth()->user()->profil;
    $pra = $this->statistikPraPkt($kode_skpd);

    $detail_nonaktif_pra = $this->statistikDetailPesertaPraPKTNonaktif($kode_skpd);
    $detail_peserta = $this->statistikDetailPesertaNonaktif($kode_skpd);
    $reference = \DB::connection(config('database.replica'))->table('ref_general')->where('jenis_referensi', 6)->get();
    $detail_peserta_nonaktif = $reference->map(function($data) use ($detail_peserta) {
      $result = $detail_peserta->where('kategori_id', $data->id)->count();
      return [
        'nama' => $data->nama,
        'description' => $data->description,
        'icon' => $data->code ? $data->code : 'square',
        'jumlah' => $result
      ];
    });

    $query = \DB::connection(config('database.replica'))
    ->table('profil_peserta')
    ->select([
      \DB::raw('COUNT(profil_peserta.id) as total_peserta'),
      \DB::raw('COUNT(CASE WHEN profil_peserta.active = 1 THEN 1 END) as peserta_aktif'),
      \DB::raw('COUNT(CASE WHEN profil_peserta.active = 0 THEN 1 END) as peserta_nonaktif'),
      ])
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

      if (auth()->user()->isPendamping()) {
        $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
      }

      if (auth()->user()->isKasatpel()) {
        $query = $query->join('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        ->where('profil_pendamping.kasatpel_id', $profil->id);
      }

      if (!empty($kode_skpd)) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        if (!auth()->user()->isAdminUmkm()) {
          $query = $query->whereIn('ref_skpd.id', $skpd_ids);
        }
      }

      $query = $query
      ->where('ref_kelompok_sasaran.active', 1)
      ->first();

      $all = collect($query)->merge(collect($pra));
      $total = $all['peserta_aktif']+$all['peserta_nonaktif']+$all['pra_pkt_aktif'];

      return [
        "total_peserta" => $total,
        "peserta_aktif" => (int) $all['peserta_aktif'],
        "peserta_nonaktif" => (int) $all['peserta_nonaktif'],
        "pra_pkt" => (int) $all['pra_pkt'],
        "pra_pkt_aktif" => (int) $all['pra_pkt_aktif'],
        "pra_pkt_nonaktif" => (int) $all['pra_pkt_nonaktif'],
        "detail_nonaktif" => $detail_peserta_nonaktif,
        "detail_nonaktif_pra" => $detail_nonaktif_pra
      ];
    }




    public function statistikMonitoringWuib($kode_skpd = '', $request)  {

      $profil = auth()->user()->profil;
      // return $profil;
      // die();

      $kuota_peserta = PelatihanWUIB::where('active',1)->sum('kuota_peserta');

      $query = \DB::connection(config('database.replica'))
      ->table('peserta_pelatihan_wuib')
      ->select([
        \DB::raw('COUNT(CASE WHEN peserta_pelatihan_wuib.id is not null THEN 1 END) as total_peserta'),
        \DB::raw('COUNT(CASE WHEN peserta_pelatihan_wuib.is_validated = 1 THEN 1 END) as tervalidasi_pedamping'),
        \DB::raw('COUNT(CASE WHEN peserta_pelatihan_wuib.is_kasatpel = 1 THEN 1 END) as tervalidasi_kasatpel'),
        \DB::raw('COUNT(CASE WHEN peserta_pelatihan_wuib.is_absen = 9 THEN 1 END) as peserta_absensi'),
        \DB::raw('COUNT(CASE WHEN peserta_pelatihan_wuib.nomor_bast is not null AND peserta_pelatihan_wuib.is_cetak_bast > 0 THEN 1 END) as peserta_bantuan'),
        ])
        ->leftJoin('profil_peserta', 'peserta_pelatihan_wuib.nik','=','profil_peserta.nik');
        //->leftJoin('ref_pelatihan_wuib', 'peserta_pelatihan_wuib.pelatihan_wuib_id','=','ref_pelatihan_wuib.id')
        // ->leftJoin('ref_pelatihan_wuib_angkatan', 'peserta_pelatihan_wuib.pelatihan_wuib_angkatan_id','=','ref_pelatihan_wuib_angkatan.id')
        // ->leftJoin('ref_bantuan_usaha', 'ref_bantuan_usaha.id','=','ref_pelatihan_wuib.nama_barang')
        // ->leftJoin('monitoring_bantuan_usaha', 'monitoring_bantuan_usaha.peserta_bantuan_usaha_id','=','peserta_pelatihan_wuib.id')
        // ->leftJoin('wuib_bantuan_usaha', 'wuib_bantuan_usaha.nik','=','peserta_pelatihan_wuib.nik')
        // ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        // ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
        // ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id');
        // $query = $query->whereNotNull('peserta_pelatihan_wuib.id');

        if (!empty($kode_skpd)) {
          $skpd_ids = $this->mappingSkpd($kode_skpd);
          if (!auth()->user()->isAdminUmkm()) {
            $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
          }
        }

        if ($request->skpd != 'all') {
          $skpd_ids = $this->mappingSkpd($request->skpd);
          $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
        }

        if (!empty($request->sudin)) {
          $skpd_ids = $this->mappingSkpd($request->sudin);
          $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
        }
       // dd(getQueries($query));
        $query = $query->first();

        return [
          "total_peserta" => (int) $query->total_peserta,
          "tervalidasi_pedamping" => (int) $query->tervalidasi_pedamping,
          "tervalidasi_kasatpel" => (int) $query->tervalidasi_kasatpel,
          "peserta_absensi" => (int) $query->peserta_absensi,
          "peserta_bantuan" => (int) $query->peserta_bantuan,
          "kuota_peserta" => (int) $kuota_peserta,
          // "total_monitor" => (int) $querymonitor->total_monitor,
        ];
      }

      public function statistikMonitoringWuib2($kode_skpd = '', $request)  {
        $profil = auth()->user()->profil;
        $query = \DB::connection(config('database.replica'))
        ->table('peserta_pelatihan_wuib')
        ->select([

          \DB::raw('COUNT(CASE WHEN peserta_pelatihan_wuib.IS_CETAK_BAST > 0 AND peserta_pelatihan_wuib.nomor_bast is not null THEN 1 END) as jml_peserta_monitoring'),
          \DB::raw('COUNT(CASE WHEN peserta_pelatihan_wuib.id in(select PESERTA_BANTUAN_USAHA_ID from MONITORING_BANTUAN_USAHA) THEN 1 END) as after_monitoring'),
          \DB::raw('COUNT(CASE WHEN peserta_pelatihan_wuib.id not in(select PESERTA_BANTUAN_USAHA_ID from MONITORING_BANTUAN_USAHA) and IS_VALIDATED = 1 THEN 1 END) AS before_monitoring'),
          \DB::raw('COUNT(CASE WHEN peserta_pelatihan_wuib.id in(select PESERTA_BANTUAN_USAHA_ID from MONITORING_BANTUAN_USAHA where status_barang = 1) THEN 1 END) as barang_tersedia'),
          \DB::raw('COUNT(CASE WHEN peserta_pelatihan_wuib.id in(select PESERTA_BANTUAN_USAHA_ID from MONITORING_BANTUAN_USAHA where status_barang = 2) THEN 1 END) as barang_tidak_tersedia'),
          ])
          ->leftjoin('profil_peserta', 'profil_peserta.nik', '=', 'PESERTA_PELATIHAN_WUIB.nik');
          // $query = $query->whereNotNull('monitoring_bantuan_usaha.id')->first();

          if (!empty($kode_skpd)) {
            $skpd_ids = $this->mappingSkpd($kode_skpd);
            if (!auth()->user()->isAdminUmkm()) {
              $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
            }
          }

          if ($request->skpd != 'all') {
            $skpd_ids = $this->mappingSkpd($request->skpd);
            $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
          }

          if (!empty($request->sudin)) {
            $skpd_ids = $this->mappingSkpd($request->sudin);
            $query = $query->whereIn('profil_peserta.skpd_id', $skpd_ids);
          }
          // return getQueries($query);
          // die();
          $query = $query->first();

          return [
            "jml_peserta_monitoring" => (int) $query->jml_peserta_monitoring,
            "after_monitoring" => (int) $query->after_monitoring,
            "before_monitoring" => (int) $query->before_monitoring,
            "barang_tersedia" => (int) $query->barang_tersedia,
            "barang_tidak_tersedia" => (int) $query->barang_tidak_tersedia,
            // "total_monitor" => (int) $querymonitor->total_monitor,
          ];
        }


        public function exportVerifikasi($kode_skpd = '')
        {
          $profil = auth()->user()->profil;

          $peserta_profil_usaha = \DB::table('peserta_profil_usaha')
          ->select([
            'peserta_profil_usaha.id',
            'peserta_profil_usaha.peserta_id AS peserta_id',
            'peserta_profil_usaha.nama_usaha AS nama_usaha',
            'peserta_profil_usaha.alamat_usaha AS alamat_usaha',
            'peserta_profil_usaha.operasional_usaha AS operasional_usaha',
            'ref_kelurahan.nama AS kelurahan_usaha',
            'peserta_profil_usaha.alamat_rumah AS alamat_usaha_dirumah',
            ])
            ->leftJoin('ref_kelurahan', 'ref_kelurahan.id', '=', 'peserta_profil_usaha.kelurahan_id')
            ->groupBy([
              'peserta_profil_usaha.id',
              'peserta_profil_usaha.peserta_id',
              'peserta_profil_usaha.nama_usaha',
              'peserta_profil_usaha.alamat_usaha',
              'peserta_profil_usaha.operasional_usaha',
              'ref_kelurahan.nama',
              'peserta_profil_usaha.alamat_rumah'
            ]);

            $query = \DB::connection(config('database.replica'))
            ->table('profil_peserta')
            ->select([
              'profil_peserta.nik',
              'profil_peserta.nama',
              'profil_peserta.alamat',
              'profil_peserta.no_rt',
              'profil_peserta.no_rw',
              'profil_peserta.kelurahan',
              'profil_peserta.kecamatan',
              'profil_peserta.kabupaten',
              'profil_peserta.ponsel',
              'profil_peserta.email',
              'profil_peserta.pendidikan',
              'profil_peserta.is_verified',
              'profil_peserta.is_have_usaha',
              'profil_peserta.active',
              'profil_pendamping.nama as pendamping',
              'profil_kasatpel.nama as kasatpel',
              'ref_skpd.nama as skpd',
              'peserta_kelompok_sasaran.periode',
              'ref_kelompok_sasaran.nama as kelompok_sasaran',
              'peserta_profil_usaha.nama_usaha AS nama_usaha',
              'peserta_profil_usaha.alamat_usaha_dirumah AS alamat_usaha_dirumah',
              'peserta_profil_usaha.alamat_usaha AS alamat_usaha',
              'peserta_profil_usaha.kelurahan_usaha AS kelurahan_usaha',
              'peserta_profil_usaha.operasional_usaha AS operasional_usaha',
              ])
              ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
              ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
              ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
              ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
              ->leftJoinSub($peserta_profil_usaha, 'peserta_profil_usaha', function ($join) {
                $join->on('peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id');
              })
              ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

              if (auth()->user()->isPendamping()) {
                $query = $query->where('peserta_kelompok_sasaran.pendamping_id', $profil->id);
              }

              if (auth()->user()->isKasatpel()) {
                $query = $query->where('profil_pendamping.kasatpel_id', $profil->id);
              }

              if (!empty($kode_skpd)) {
                $skpd_ids = $this->mappingSkpd($kode_skpd);
                if (!auth()->user()->isAdminUmkm()) {
                  $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                }
              }

              $query = $query
              ->where('ref_kelompok_sasaran.active', 1)
              ->orderBy('profil_peserta.id')
              ->get();

              foreach ($query as $data) {
                if ($data->is_verified == 1) $is_verified = "Diajukan";
                if ($data->is_verified == 2) $is_verified = "Terverifikasi";
                if ($data->is_verified == 0) $is_verified = "Ditolak";
                if ($data->is_verified == null) $is_verified = "Belum Terverifikasi";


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
                  'Pendamping' => $data->pendamping,
                  'Terverifikasi' => $is_verified,
                  'Kasatpel' => $data->kasatpel,
                  'SKPD' => $data->skpd,
                  'Kelompok Sasaran' => $data->kelompok_sasaran,
                  'Periode Terdaftar' => $data->periode,
                  'Profil Usaha' => $data->is_have_usaha == '0' ? 'BELUM PUNYA USAHA' : ($data->is_have_usaha == '1' ? 'PUNYA USAHA' : 'BELUM INPUT'),
                  'Nama Usaha' => $data->nama_usaha,
                  'Alamat Usaha' => $data->alamat_usaha_dirumah == 1 ? preg_replace("/\r|\n/", "", $data->alamat) : preg_replace("/\r|\n/", "", $data->alamat_usaha),
                  'Kelurahan Usaha' => $data->alamat_usaha_dirumah == 1 ? $data->kelurahan : $data->kelurahan_usaha,
                  'Status Operasional' => $data->operasional_usaha == 1 ? 'YA' : 'TIDAK',
                ]);
              }
            }
          }
