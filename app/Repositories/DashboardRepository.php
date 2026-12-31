<?php

namespace App\Repositories;

use App\Models\Events;
use App\Models\EventStakeholder;
use App\Models\QrisTransaction;
use Illuminate\Support\Facades\DB;
use App\Models\Tahapan;
use App\Models\PesertaPraPkt;
use App\Models\PesertaTahapan;
use App\Models\KelompokSasaran;
use App\Models\PesertaEvent;
use App\Models\Target;
use App\Models\PesertaIndikator;
use App\Models\PesertaIndikatorPra;
use App\Models\ProfilPeserta;
use App\Models\RekrutmenPendaftar;
use App\Models\Skpd;
use App\Models\TahapanSeleksi;
use Carbon\Carbon;
use App\Repositories\Dashboard\DashboardHelper;

/**
* Class EloquentPesertaPraPktRepository.
*/
class DashboardRepository extends DashboardHelper
{

  public function getTargetPesertaBySkpdTahun($kode_skpd = '', $tahun = '')
  {
    $target = Target::query()
    ->select('target')
    ->join('ref_skpd', 'ref_skpd.id', 'ref_target.skpd_id')
    ->where('ref_skpd.kode', $kode_skpd);
    if ($tahun != 'all') {
      $target = $target->where('tahun', $tahun);
    }
    $target = $target->get();

    $target_ukpd = Target::query()
    ->select('target')
    ->join('ref_skpd', 'ref_skpd.id', 'ref_target.skpd_id')
    ->where('ref_skpd.id_induk', optional(optional(auth()->user()->profil)->skpd)->id);
    if ($tahun != 'all') {
      $target_ukpd = $target_ukpd->where('tahun', $tahun);
    }
    $target_ukpd = $target_ukpd->get();

    $skpd = $target->sum('target');
    $ukpd = $target_ukpd->sum('target');
    $result = ['kode_skpd' => $kode_skpd, 'target' => $skpd + $ukpd];

    return $result;
  }

  public function seriesByTahun($kode_skpd = '', $tahun = '')
  {
    // Tahun 2019 - now
    $peserta_kelompok_sasaran = $this->getPKS($kode_skpd, $tahun);
    $out_pkt = DB::connection(config('database.replica'))->table('profil_peserta');
    $out_pkt = $out_pkt
    ->select([
      'peserta_kelompok_sasaran.periode as tahun',
      \DB::raw('count(DISTINCT profil_peserta.id) as jumlah'),
      ])
      ->joinSub($peserta_kelompok_sasaran, 'peserta_kelompok_sasaran', function ($join) {
        $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
      })
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

      if (!empty($kode_skpd)) {
        $skpd_ids = $this->mappingSkpd($kode_skpd);
        $out_pkt = $out_pkt->whereIn('ref_skpd.id', $skpd_ids);
      }

      if (auth()->user()->isKasatpel()) {
        $kasatpel_id = optional(auth()->user()->profil)->id;
        $out_pkt = $out_pkt->where("profil_pendamping.kasatpel_id", $kasatpel_id);
      }

      if (auth()->user()->isPendamping()) {
        $pendamping_id = optional(auth()->user()->profil)->id;
        $out_pkt = $out_pkt->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
      }
      if ($tahun != 'all') { //jika filter selain all/semua
        $out_pkt = $out_pkt->where('peserta_kelompok_sasaran.periode', $tahun);
      }

      $out_pkt = $out_pkt
      ->where('profil_peserta.active', true)
      ->where('ref_kelompok_sasaran.active', true)
      ->whereNotIn('profil_peserta.id', function ($q) {
        $q->select('peserta_id')->from('peserta_pelatihan_antrians');
      })
      ->groupBy(['peserta_kelompok_sasaran.periode'])
      ->orderBy('peserta_kelompok_sasaran.periode', 'ASC')
      ->get();

      return $out_pkt;
    }

    public function seriesByTahapanTahun($kode_skpd = '', $tahun = '')
    {
      // Tahun 2019 - now
      $out_pkt = new PesertaTahapan;
      $out_pkt = $out_pkt->setConnection(config('database.replica'));
      $out_pkt = $out_pkt
      ->select([
        'peserta_tahapan.peserta_id',
        \DB::raw('max(tahapan_id) as tid'),
      ]);
      $out_pkt = $out_pkt->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', 'peserta_tahapan.peserta_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', 'peserta_tahapan.peserta_id')
      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id');

      if (!empty($kode_skpd)) {
        if (!auth()->user()->isAdminUmkm()) {
          $out_pkt = $out_pkt->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
          ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan.skpd_id')
          ->where('ref_skpd.kode', $kode_skpd);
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

      if ($tahun != 'all') { //jika filter selain all/semua
        if ($tahun < '2019') {
          $out_pkt = $out_pkt->where('peserta_kelompok_sasaran.created_at', 1);
        } else {
          $out_pkt = $out_pkt->whereYear('peserta_kelompok_sasaran.created_at', $tahun);
        }
      }

      $out_pkt = $out_pkt->groupBy('peserta_tahapan.peserta_id')
      ->get();

      // UKPD Tahun 2019 - now
      $out_pkt_ukpd = null;
      if (is_skpd($kode_skpd) && !auth()->user()->isAdminUmkm()) {
        $ukpd = \DB::connection(config('database.replica'))->table('ref_skpd')
        ->select([
          'id',
          'kode',
          'nama',
          \DB::raw('CONCAT(LEFT(ref_skpd.kode,5),"000") as kode_induk'),
          ])
          ->where('active', true)
          ->where('is_skpd', false);

          $out_pkt_ukpd = new PesertaTahapan;
          $out_pkt_ukpd->setConnection(config('database.replica'));
          $out_pkt_ukpd = $out_pkt_ukpd
          ->select([
            'peserta_tahapan.peserta_id',
            \DB::raw('max(tahapan_id) as tid'),
            ])
            ->join('peserta_pelatihan', 'peserta_pelatihan.peserta_id', '=', 'peserta_tahapan.peserta_id')
            ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'peserta_tahapan.peserta_id')
            ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
            ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
            ->joinSub($ukpd, 'ukpd', function ($join) {
              $join->on('ukpd.id', '=', 'ref_pelatihan.skpd_id');
            });

            if (!empty($kode_skpd)) {
              if (is_skpd($kode_skpd)) {
                $out_pkt_ukpd = $out_pkt_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode_induk')
                ->where('ref_skpd.kode', $kode_skpd);
              } else {
                $out_pkt_ukpd = $out_pkt_ukpd->join('ref_skpd', 'ref_skpd.kode', '=', 'ukpd.kode')
                ->where('ref_skpd.kode', $kode_skpd);
              }
            }

            if (auth()->user()->isKasatpel()) {
              $kasatpel_id = optional(auth()->user()->profil)->id;
              $out_pkt_ukpd = $out_pkt_ukpd->where("profil_pendamping.kasatpel_id", $kasatpel_id);
            }

            if (auth()->user()->isPendamping()) {
              $pendamping_id = optional(auth()->user()->profil)->id;
              $out_pkt_ukpd = $out_pkt_ukpd->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
            }

            if ($tahun != 'all') {
              if ($tahun < '2019') {
                $out_pkt_ukpd = $out_pkt_ukpd->where('peserta_kelompok_sasaran.created_at', 1);
              } else {
                $out_pkt_ukpd = $out_pkt_ukpd->whereYear('peserta_kelompok_sasaran.created_at', $tahun);
              }
            }
            $out_pkt_ukpd = $out_pkt_ukpd->groupBy('peserta_tahapan.peserta_id')->get();
          }

          $tahapans = new Tahapan;
          $tahapans->setConnection(config('database.replica'));
          $tahapans = $tahapans->actives()->orderBy('urutan', 'asc')->get();

          $tahapans = $tahapans->map(function ($tahapan) use ($kode_skpd, $out_pkt, $out_pkt_ukpd) {
            $out = explode(' ', $tahapan->nama);
            $out = implode("\n ", $out);
            // $jml = $out_pra->where('urutan', $tahapan->urutan)->sum('jumlah');
            $jumlah_out_pkt = $out_pkt->where('tid', $tahapan->id)->count();
            $jumlah_ukpd = (is_skpd($kode_skpd) && !auth()->user()->isAdminUmkm()) ? $out_pkt_ukpd->where('tid', $tahapan->id)->count() : 0;
            $total = $jumlah_out_pkt + $jumlah_ukpd;
            return ['tahapan' => $tahapan->urutan . ".\n " . $out, 'jumlah' => $total];
          });

          return $tahapans;
        }

        public function seriesByTahapanV2($kode_skpd = '', $tahun = '')
        {
          // Tahun 2019 - now
          $out_pkt = new PesertaTahapan;
          $out_pkt = $out_pkt->setConnection(config('database.replica'));

          // get Tahapan SKPD on DashboardHelper
          $out_pkt = $this->getSkpdPKTTahapan($kode_skpd, $tahun);
          // get pkt tahapan 1 only
          $out_pkt_p1 = $this->getSkpdPKTTahapan($kode_skpd, $tahun, 1);

          $tahapans = new Tahapan;
          $tahapans->setConnection(config('database.replica'));
          $tahapans = $tahapans->actives()->orderBy('urutan', 'asc')->get();

          $tahapans = $tahapans->map(function ($tahapan) use ($kode_skpd, $out_pkt, $out_pkt_p1) {
            $out = explode(' ', $tahapan->nama);
            $out = implode("\n ", $out);
            // $jml = $out_pra ? $out_pra->where('urutan', $tahapan->urutan)->sum('jumlah') : $out_pra;

            $jumlah_out_pkt = $tahapan->urutan == 1 ? $out_pkt->where('tid', $tahapan->id)->count() + $out_pkt_p1->count() : $out_pkt->where('tid', $tahapan->id)->count();
            // $jumlah_ukpd = (is_skpd($kode_skpd) && !auth()->user()->isAdminUmkm()) ? ($tahapan->urutan == 1 ? $out_pkt_ukpd->where('tid', $tahapan->id)->count()+$out_pkt_ukpd_p1->count() : $out_pkt_ukpd->where('tid', $tahapan->id)->count()) : 0;

            $total = $jumlah_out_pkt;
            // $total = $jml + $jumlah_out_pkt + $jumlah_ukpd;
            return ['tahapan' => $tahapan->urutan . ".\n " . $out, 'jumlah' => $total];
          });

          return $tahapans;
        }

        public function seriesByRealisasi($kode_skpd = '', $tahun = '')
        {
          // Tahun 2019 - now
          $out_pkt = new PesertaTahapan;
          $out_pkt = $out_pkt->setConnection(config('database.replica'));

          // get Tahapan SKPD on DashboardHelper
          $out_pkt = $this->getSkpdPKTTahapan($kode_skpd, $tahun, null);
          // get pkt tahapan 1 only
          $out_pkt_p1 = $this->getSkpdPKTTahapan($kode_skpd, $tahun, 1);

          $tahapans = new Tahapan;
          $tahapans->setConnection(config('database.replica'));
          $tahapans = $tahapans->actives()->orderBy('urutan', 'asc')->get();

          $tahapans = $tahapans->map(function ($tahapan) use ($kode_skpd, $out_pkt, $out_pkt_p1) {
            $out = explode(' ', $tahapan->nama);
            $out = implode("\n ", $out);

            $jumlah_out_pkt = $tahapan->urutan == 1 ? $out_pkt->where('tid', '>=', $tahapan->id)->count() + $out_pkt_p1->count() : $out_pkt->where('tid', '>=', $tahapan->id)->count();

            $total = $jumlah_out_pkt;
            return ['tahapan' => $tahapan->urutan . ".\n " . $out, 'jumlah' => $total];
          });

          return $tahapans;
        }

        public function seriesByRealisasiV2($kode_skpd = '', $tahun = '')
        {
          // Tahun 2018 PRA PKT
          if ($tahun == 2018) {
            $out_pra = DB::connection(config('database.replica'))->table('peserta_pra_pkt');
            $out_pra = $out_pra
            ->select([
              'ref_tahapan.urutan',
              \DB::raw('ref_tahapan.nama as tahapan'),
              \DB::raw('count(peserta_pra_pkt.id) as jumlah'),
              ])
              ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
              ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
              ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd');

              if (!empty($kode_skpd)) {
                $skpd_ids = $this->mappingSkpd($kode_skpd, false);
                if (!auth()->user()->isAdminUmkm()) {
                  $out_pra = $out_pra->whereIn('ref_skpd.id', $skpd_ids);
                }
              }

              $out_pra = $out_pra->where('peserta_pra_pkt.terdaftar_pkt', 0)
              ->where('ref_tahapan.active', true)
              ->where('ref_skpd.tahun_aktif', 2019)
              ->where('ref_kelompok_sasaran.active', true)
              ->groupBy(['ref_tahapan.id', 'ref_tahapan.urutan', 'ref_tahapan.nama'])
              ->orderBy('ref_tahapan.urutan')
              ->get();

              $out_pkt = $out_pra;
            } else {
              // 2019 - now
              $peserta_kelompok_sasaran = $this->getPKS($kode_skpd, $tahun);

              $out_pkt = DB::connection(config('database.replica'))->table('profil_peserta');
              $out_pkt = $out_pkt
              ->select([
                'ref_tahapan.urutan',
                // \DB::raw('ref_tahapan.nama as tahapan'),
                \DB::raw('count(profil_peserta.id) as jumlah'),
                ])
                ->joinSub($peserta_kelompok_sasaran, 'peserta_kelompok_sasaran', function ($join) {
                  $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
                })
                ->join('peserta_tahapan', 'peserta_tahapan.peserta_kelompok_sasaran_id', '=', 'peserta_kelompok_sasaran.id')
                ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
                ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
                ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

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

                $out_pkt = $out_pkt
                ->where('ref_tahapan.active', true)
                ->where('profil_peserta.active', true)
                ->where('ref_kelompok_sasaran.active', true)
                ->groupBy(['ref_tahapan.id', 'ref_tahapan.urutan'])
                ->orderBy('ref_tahapan.urutan')
                ->get();
              }

              $tahapans = new Tahapan;
              $tahapans->setConnection(config('database.replica'));
              $tahapans = $tahapans->actives()->orderBy('urutan', 'asc')->get();

              $tahapans = $tahapans->map(function ($tahapan) use ($kode_skpd, $out_pkt) {
                $out = explode(' ', $tahapan->nama);
                $out = implode("\n ", $out);
                $jml_pkt = $out_pkt->where('urutan', $tahapan->urutan)->sum('jumlah');

                $total = $jml_pkt;
                return ['tahapan' => $tahapan->urutan . ".\n " . $out, 'jumlah' => $total];
              });

              return $tahapans;
            }

            public function seriesByTahapanV3($kode_skpd = '', $tahun = '')
            {
              if ($tahun == 2018) {
                //Tahun 2018
                $out_pra = DB::connection(config('database.replica'))->table('peserta_pra_pkt');
                $out_pra = $out_pra
                ->select([
                  'ref_tahapan.urutan',
                  \DB::raw('ref_tahapan.nama as tahapan'),
                  \DB::raw('count(peserta_pra_pkt.id) as jumlah'),
                  ])
                  ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
                  ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
                  ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd');

                  if (!empty($kode_skpd)) {
                    $skpd_ids = $this->mappingSkpd($kode_skpd, false);
                    if (!auth()->user()->isAdminUmkm()) {
                      $out_pra = $out_pra->whereIn('ref_skpd.id', $skpd_ids);
                    }
                  }

                  $out_pra = $out_pra->where('peserta_pra_pkt.terdaftar_pkt', 0)
                  ->where('ref_tahapan.active', true)
                  ->where('ref_skpd.tahun_aktif', 2019)
                  ->where('ref_kelompok_sasaran.active', true)
                  ->groupBy(['ref_tahapan.id', 'ref_tahapan.urutan', 'ref_tahapan.nama'])
                  ->orderBy('ref_tahapan.urutan')
                  ->get();

                  $out_pkt = $out_pra;
                } else {
                  // Tahun 2019 - now
                  $tahapan_terakhir = config('rawquery.dashboard.tahapan_terakhir');
                  $out_pkt = DB::connection(config('database.replica'))->table('profil_peserta');
                  $out_pkt = $out_pkt
                  ->select([
                    'ref_tahapan.urutan',
                    'ref_tahapan.nama',
                    // \DB::raw('count(profil_peserta.id) as jumlah'),
                    \DB::raw('SUM(' . clean_and_trim($tahapan_terakhir) . ') as jumlah'),
                    ])
                    ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                    ->join('peserta_tahapan', 'peserta_tahapan.peserta_id', '=', 'profil_peserta.id')
                    ->join('ref_tahapan', 'ref_tahapan.id', '=', 'peserta_tahapan.tahapan_id')
                    ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
                    ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                    ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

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

                    $out_pkt = $out_pkt->where('ref_tahapan.active', true)
                    ->where('profil_peserta.active', true)
                    ->where('ref_kelompok_sasaran.active', true);

                    $out_pkt = $out_pkt->whereNotIn('profil_peserta.id', function ($q) {
                      $q->select('peserta_id')->from('peserta_pelatihan_antrians');
                    });
                    $out_pkt = $out_pkt->groupBy(['ref_tahapan.id', 'ref_tahapan.urutan', 'ref_tahapan.nama'])
                    ->orderBy('ref_tahapan.urutan')
                    ->get();
                  }

                  $tahapans = new Tahapan;
                  $tahapans->setConnection(config('database.replica'));
                  $tahapans = $tahapans->actives()->orderBy('urutan', 'asc')->get();

                  $tahapans = $tahapans->map(function ($tahapan) use ($kode_skpd, $out_pkt) {
                    $out = explode(' ', $tahapan->nama);
                    $out = implode("\n ", $out);
                    $jml_pkt = $out_pkt->where('urutan', $tahapan->urutan)->sum('jumlah');

                    $total = $jml_pkt;
                    return ['tahapan' => $tahapan->urutan . ".\n " . $out, 'jumlah' => $total];
                  });

                  return $tahapans;
                }

                // Jumlah beda dengan by tahapan karena ada peserta yg sudah memilih beberapa pelatihan
                public function seriesByKelompokSasaranTahun($kode_skpd = '', $tahun = '')
                {
                  if ($tahun == 2018) {
                    $out_pra = DB::connection(config('database.replica'))->table('peserta_pra_pkt');
                    $out_pra = $out_pra
                    ->select([
                      \DB::raw('ref_kelompok_sasaran.id as kid'),
                      \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
                      \DB::raw('count(peserta_pra_pkt.id) as jumlah'),
                      ])
                      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
                      ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd');

                      if (!empty($kode_skpd)) {
                        $skpd_ids = $this->mappingSkpd($kode_skpd, false);
                        if (!auth()->user()->isAdminUmkm()) {
                          $out_pra = $out_pra->whereIn('ref_skpd.id', $skpd_ids);
                        }
                      }

                      $out_pra = $out_pra->where('peserta_pra_pkt.terdaftar_pkt', 0)
                      ->where('ref_kelompok_sasaran.active', true)
                      ->where('ref_skpd.tahun_aktif', 2019)
                      ->groupBy(['ref_kelompok_sasaran.id', 'ref_kelompok_sasaran.nama'])
                      ->orderBy('ref_kelompok_sasaran.id')
                      ->get();

                      $out_pkt = $out_pra;
                    } else {
                      //2019 - now
                      $out_pkt = $this->seriesKelompokSasaranSkpd($kode_skpd, $tahun);
                    }

                    $sasarans = new KelompokSasaran;
                    $sasarans->setConnection(config('database.replica'));
                    $sasarans = $sasarans->actives()->orderBy('id', 'asc')->get();

                    $sasarans = $sasarans->map(function ($sasaran) use ($out_pkt) {
                      $out = explode(' ', $sasaran->nama);
                      $out = implode("\n ", $out);
                      // $jml = $out_pra->where('kid', $sasaran->id)->sum('jumlah');
                      $jumlah = $out_pkt->where('kid', $sasaran->id)->sum('jumlah');
                      return ['kelompok_sasaran' => $out, 'jumlah' => $jumlah];
                    });

                    return $sasarans;
                  }

                  // Belum ketemu penyebab perbedaan angka dengan jumlah tahapan
                  public function seriesBySkpdTahun($kode_skpd = '', $num = 10, $tahun = '')
                  {
                    if ($tahun == 2018) {
                      // Tahun 2018 Pra PKT
                      $out_pra = DB::connection(config('database.replica'))->table('peserta_pra_pkt')
                      ->select([
                        \DB::raw('ref_skpd.kode as sid'),
                        \DB::raw('ref_skpd.nama as skpd'),
                        \DB::raw('count(peserta_pra_pkt.id) as jumlah'),
                        ])
                        ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
                        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
                        ->where('peserta_pra_pkt.terdaftar_pkt', 0)
                        ->where('ref_skpd.active', true)
                        ->where('ref_skpd.is_skpd', true)
                        ->where('ref_kelompok_sasaran.active', true)
                        ->where('ref_skpd.tahun_aktif', 2019);

                        if (!empty($kode_skpd)) {
                          $skpd_ids = $this->mappingSkpd($kode_skpd, false);
                          if (!auth()->user()->isAdminUmkm()) {
                            $out_pra = $out_pra->whereIn('ref_skpd.id', $skpd_ids);
                          }
                        }

                        $out_pra = $out_pra->groupBy(['ref_skpd.kode', 'ref_skpd.nama'])
                        ->orderBy('jumlah', 'desc')
                        ->limit($num)
                        ->get();

                        $out_pkt = $out_pra;
                      } else {
                        // 2019 - now
                        $out_pkt = $this->seriesSkpdTahapan($kode_skpd, $tahun, $num);
                        //di peserta pkt ada juga yang terdaftar di ukpd sehingga perlu dimapping ke skpd/induk ukpd
                        //sehingga kita bisa menjumlahkan peserta di ukpd ke skpd
                        if (auth()->user()->isAdminUmkm() || auth()->user()->is_super_admin) {
                          $out_pkt_ukpd = $this->seriesUkpdTahapan($kode_skpd, $tahun);
                          $out_pkt = $out_pkt->merge($out_pkt_ukpd);
                        }

                        $out_pkt = $out_pkt;
                      }

                      $skpds = $out_pkt->unique('sid'); //ambil yang unik saja

                      //jumlak total dari pra dan pkt
                      $skpds = $skpds->map(function ($item) use ($out_pkt) {
                        $jml_pkt = $out_pkt->where('sid', $item->sid)->sum('jumlah');
                        $jumlah = $jml_pkt;
                        $nama_skpd = explode('DAN', $item->skpd);
                        $nama_skpd = implode("\nDAN", $nama_skpd);
                        $nama_skpd = explode(', ', $nama_skpd);
                        $nama_skpd = implode(",\n", $nama_skpd);
                        return [
                          'skpd' => $nama_skpd,
                          'jumlah' => $jumlah
                        ];
                      });

                      $output = [];
                      foreach ($skpds as $s) {
                        $output[] = $s;
                      }
                      return $output;
                    }

                    public function seriesByGenderTahun($kode_skpd = '', $tahun = '')
                    {
                      if ($tahun == 2018) {
                        // Tahun 2018 PRA PKT
                        $out_pra = DB::connection(config('database.replica'))->table('peserta_pra_pkt')
                        ->select([
                          \DB::raw("DECODE(peserta_pra_pkt.jenis_kelamin, 'L', 1, 2) as gender"),
                          \DB::raw('to_number(count(peserta_pra_pkt.id)) as jumlah'),
                        ]);
                        $out_pra = $out_pra->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
                        ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd');

                        if (!empty($kode_skpd)) {
                          $skpd_ids = $this->mappingSkpd($kode_skpd, false);
                          if (!auth()->user()->isAdminUmkm()) {
                            $out_pra = $out_pra->whereIn('ref_skpd.id', $skpd_ids);
                          }
                        }

                        $out_pra = $out_pra->where('peserta_pra_pkt.terdaftar_pkt', 0)
                        ->where('ref_kelompok_sasaran.active', true)
                        ->where('ref_skpd.tahun_aktif', 2019)
                        ->groupBy('peserta_pra_pkt.jenis_kelamin')
                        ->orderBy('jumlah', 'asc')
                        ->get();

                        $out_pkt = $out_pra;
                      } else {
                        // 2019 - now skpd
                        $out_pkt = $this->seriesGenderSkpd($kode_skpd, $tahun);
                      }

                      $gender = collect([['id' => 'L', 'nama' => 'Laki-laki'], ['id' => 'P', 'nama' => 'Perempuan']]);

                      //jumlak total dari pra dan pkt
                      $gender = $gender->map(function ($item) use ($out_pkt) {
                        $gen = $item['id'] == 'L' ? 1 : 2;
                        $jumlah = $out_pkt->where('gender', $gen)->sum('jumlah');
                        return ['gender' => $item['nama'], 'jumlah' => $jumlah];
                      });

                      return $gender;
                    }


                    // Name Function: Untuk Kebutuhan pie chart Presentase Profil Usaha
                    // Date Function: 06/09/2022
                    // Author: Kholid
                    public function seriesProfilUsaha($kode_skpd = '', $filter_select)
                    {
                      $skpd = optional(auth()->user()->profil)->skpd;
                      $skpd_id = optional($skpd)->id;
                      if ($skpd) {
                        $kode_skpd = $skpd->kode;
                      }



                      $query = \DB::table('profil_peserta')
                      ->select([
                        'profil_peserta.id',
                        'V_PROFIL_USAHA.OPERASIONAL_USAHA',
                        DB::raw("(
                          SELECT
                          LISTAGG (V_PROFIL_USAHA.JENIS_USAHA, ',' ) WITHIN GROUP ( ORDER BY V_PROFIL_USAHA.JENIS_USAHA )
                          FROM
                          V_PROFIL_USAHA
                          WHERE
                          V_PROFIL_USAHA.NIK = profil_peserta.NIK
                          ) AS jenis_usaha")

                        ]);

                        if($filter_select == 'reaktivasi'){
                          $query = $query ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                          ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id')
                          ->where('users_reaktivasi.aktivasi_whatsapp', 1);
                        }

                        $query = $query ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                        ->leftjoin('v_profil_usaha','v_profil_usaha.nik','=','profil_peserta.nik')
                        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                        ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
                        ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
                        ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');





                        if ($skpd_id && !auth()->user()->isAdminWilayah()) {
                          $skpd_ids = $this->mappingSkpd($kode_skpd);
                          if (!auth()->user()->isAdminUmkm()) {
                            $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                          }
                        }

                        if (auth()->user()->isPendamping()) {
                          $pendamping_id = optional(auth()->user()->profil)->id;
                          $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
                        }

                        $query = $query
                        ->where('profil_peserta.active', true)
                        ->where('ref_kelompok_sasaran.active', true);
                        // dd(getQueries($query));
                        $queryPeserta =  $query->get();
                        /*
                        $queryPeserta = $query->groupBy([
                          'profil_peserta.id',
                          'V_PROFIL_USAHA.operasional_usaha'

                          ])->get();
                          */

                          $Beroperasi = $queryPeserta->filter(function ($value) {
                            return $value->operasional_usaha == '1';
                          });
                          $tidakPunyaUsaha = $queryPeserta->filter(function ($value) {
                            return $value->operasional_usaha == '';
                          });
                          $tidakBeroperasi = $queryPeserta->filter(function ($value) {
                            return $value->operasional_usaha == '0';
                          });


                          // warna dashboard
                          // 1.kuning
                          // 2. merah
                          // 3. biru

                          $jenisProfilUsaha = collect([
                            ['profUsaha' => 'Tidak Punya Usaha', 'jumlah' => $tidakPunyaUsaha->count()],
                            ['profUsaha' => 'Tidak Beroperasi', 'jumlah' => $tidakBeroperasi->count()],
                            ['profUsaha' => 'Beroperasi', 'jumlah' => $Beroperasi->count()],
                          ]);


                          return $jenisProfilUsaha;
                        }

                        public function pivotSkpdTahun($kode_skpd = '', $tahun = '')
                        {
                          if ($tahun == 2018) {
                            //Pra PKT 2018
                            $out_pra = DB::connection(config('database.replica'))->table('peserta_pra_pkt')
                            ->select([
                              \DB::raw('ref_skpd.kode as kode_skpd'),
                              \DB::raw('ref_skpd.nama as skpd'),
                              \DB::raw('peserta_pra_pkt.jenis_kelamin as gender'),
                              \DB::raw('ref_kelompok_sasaran.id as kelompok_sasaran_urutan'),
                              \DB::raw('ref_kelompok_sasaran.nama as kelompok_sasaran'),
                              \DB::raw('ref_tahapan.urutan as urutan_tahapan'),
                              \DB::raw('ref_tahapan.nama as tahapan'),
                              \DB::raw('count(peserta_pra_pkt.id) as jumlah'),
                              ])
                              ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
                              ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
                              ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
                              ->where('ref_tahapan.active', true)
                              ->where('ref_kelompok_sasaran.active', true);

                              if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
                                $skpd_ids = $this->mappingSkpd($kode_skpd, false);
                                if (!auth()->user()->isAdminUmkm()) {
                                  $out_pra = $out_pra->whereIn('ref_skpd.id', $skpd_ids);
                                }
                              }

                              $out_pra = $out_pra->where('peserta_pra_pkt.terdaftar_pkt', 0)
                              ->where('ref_skpd.tahun_aktif', 2019)
                              ->groupBy([
                                'ref_skpd.id',
                                'peserta_pra_pkt.jenis_kelamin',
                                'ref_kelompok_sasaran.id',
                                'ref_kelompok_sasaran.nama',
                                'ref_tahapan.id',
                                'ref_tahapan.urutan',
                                'ref_tahapan.nama',
                                'ref_skpd.kode',
                                'ref_skpd.nama'
                                ])
                                ->orderBy('jumlah', 'desc')
                                ->get();

                                return $out_pra;
                              }

                              // 2019 - now
                              //kita perlu mengetahui tahapan terakhir dari peserta pkt
                              //pertama kita cari tahapan peserta terakhir
                              $out_pkt = $this->pivotSkpdTahapan($kode_skpd, $tahun);

                              //di peserta pkt ada juga yang terdaftar di ukpd sehingga perlu dimapping ke skpd/induk ukpd
                              $out_pkt_ukpd = $this->pivotUkpdTahapan($kode_skpd, $tahun);

                              $skpd = $out_pkt;
                              $ukpd = $out_pkt_ukpd;

                              $out_pkt = $skpd->merge($ukpd);
                              $skpds = $out_pkt;

                              return $skpds;
                            }

                            // Untuk menampilkan Table Tiap SKPD pada dashboard  profil usaha
                            public function pivotProfilUsaha($kode_skpd = null, $tahun = null, $filter_select)
                            {
                              //SKPD
                              $allSkpd = $this->pivotUsahaPeserta($kode_skpd,$tahun, $filter_select);

                              //UKPD
                              $allUkpd = $this->pivotUkpdUsahaPeserta($kode_skpd,$tahun, $filter_select);

                              $all = $allSkpd->merge($allUkpd);

                              return $all;
                            }

                            public function pivotUkpdTahun($skpd, $tahun = '')
                            {
                              $kode = str_replace_last('000', '%', $skpd);
                              $kode_skpd = $skpd;

                              $kode_skpd = $skpd;
                              $out_pkt_ukpd = $this->pivotUkpdTahapan($kode_skpd, $tahun);
                              $out_pkt = $out_pkt_ukpd;
                              $ukpds = $out_pkt;

                              return $ukpds;
                            }

                            public function pivotWilayahTahun($kode_skpd = '', $jenis = 'prop', $filter = '', $tahun = '')
                            {
                              if ($jenis == 'prop') {
                                $lokasi = \DB::raw('peserta_pra_pkt.nama_kab as lokasi');
                                $lokasi_pkt = config('database.default') == 'mysql' ? \DB::raw('IF(profil_peserta.ktp_jakarta = 1, profil_peserta.kabupaten, "NON DKI") as lokasi')
                                : \DB::raw("CASE WHEN profil_peserta.ktp_jakarta = 1 THEN profil_peserta.kabupaten ELSE 'NON DKI' END as lokasi");
                                $sub_lokasi = 'kab';
                              }
                              if ($jenis == 'kab') {
                                $lokasi = \DB::raw('peserta_pra_pkt.nama_kec as lokasi');
                                $lokasi_pkt = config('database.default') == 'mysql' ? \DB::raw('IF(profil_peserta.ktp_jakarta = 1, profil_peserta.kecamatan, "NON DKI") as lokasi')
                                : \DB::raw("CASE WHEN profil_peserta.ktp_jakarta = 1 THEN profil_peserta.kecamatan ELSE 'NON DKI' END as lokasi");
                                $sub_lokasi = 'kec';
                              }
                              if ($jenis == 'kec') {
                                $lokasi = \DB::raw('peserta_pra_pkt.nama_kel as lokasi');
                                $lokasi_pkt = config('database.default') == 'mysql' ? \DB::raw('IF(profil_peserta.ktp_jakarta = 1, profil_peserta.kelurahan, "NON DKI") as lokasi')
                                : \DB::raw("CASE WHEN profil_peserta.ktp_jakarta = 1 THEN profil_peserta.kelurahan ELSE 'NON DKI' END as lokasi");
                                $sub_lokasi = 'kel';
                              }
                              if ($jenis == 'kel') {
                                $lokasi = \DB::raw('peserta_pra_pkt.nama_kel as lokasi');
                                $lokasi_pkt = config('database.default') == 'mysql' ? \DB::raw('IF(profil_peserta.ktp_jakarta = 1, profil_peserta.kelurahan, "NON DKI") as lokasi')
                                : \DB::raw("CASE WHEN profil_peserta.ktp_jakarta = 1 THEN profil_peserta.kelurahan ELSE 'NON DKI' END as lokasi");
                                $sub_lokasi = '';
                              }

                              if ($tahun == 2018) {
                                $out_pra = \DB::connection(config('database.replica'))->table('peserta_pra_pkt')
                                ->select([
                                  \DB::raw("'" . $sub_lokasi . "' as sub_lokasi"),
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
                                  ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
                                  ->where('peserta_pra_pkt.terdaftar_pkt', 0)
                                  ->where('ref_tahapan.active', true)
                                  ->where('ref_skpd.tahun_aktif', 2019)
                                  ->where('ref_kelompok_sasaran.active', true);

                                  if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
                                    $skpd_ids = $this->mappingSkpd($kode_skpd, false);
                                    if (!auth()->user()->isAdminUmkm()) {
                                      $out_pra = $out_pra->whereIn('ref_skpd.id', $skpd_ids);
                                    }
                                  }

                                  if ($tahun != 'all') { //jika filter selain all/semua
                                    if ($tahun != '2018') {
                                      $out_pra = $out_pra->where('peserta_pra_pkt.created_at', 1);
                                    }
                                  }

                                  if ($jenis == 'prop') {
                                    $out_pra = $out_pra->groupBy('peserta_pra_pkt.nama_kab');
                                  }
                                  if ($jenis == 'kab') {
                                    $out_pra = $out_pra->where('peserta_pra_pkt.nama_kab', $filter)
                                    ->groupBy('peserta_pra_pkt.nama_kec');
                                  }
                                  if ($jenis == 'kec') {
                                    $out_pra = $out_pra->where('peserta_pra_pkt.nama_kec', $filter)
                                    ->groupBy('peserta_pra_pkt.nama_kel');
                                  }
                                  if ($jenis == 'kel') {
                                    $out_pra = $out_pra->where('peserta_pra_pkt.nama_kel', $filter)
                                    ->groupBy('peserta_pra_pkt.nama_kel');
                                  }
                                  $out_pra = $out_pra->groupBy('peserta_pra_pkt.jenis_kelamin')
                                  ->groupBy([
                                    'ref_kelompok_sasaran.id',
                                    'ref_tahapan.id',
                                    'ref_kelompok_sasaran.id',
                                    'ref_kelompok_sasaran.nama',
                                    'ref_tahapan.urutan',
                                    'ref_tahapan.nama'
                                    ])
                                    ->orderByRaw('jumlah desc')
                                    ->get();

                                    $out_pkt = $out_pra;
                                  } else {
                                    // 2019 - now
                                    $out_pkt = $this->pivotWilayahTahapan($jenis, $filter, $lokasi_pkt, $sub_lokasi, $kode_skpd, $tahun);
                                  }


                                  $merge = $out_pkt;

                                  $wilayah = $merge;

                                  return $wilayah;
                                }

                                public function getTahapan()
                                {
                                  $tahapans = new Tahapan;
                                  $tahapans->setConnection(config('database.replica'));
                                  $tahapans = $tahapans->orderBy('urutan')->pluck('nama');

                                  return $tahapans;
                                }

                                public function getKelompokSasaran()
                                {
                                  $output = new KelompokSasaran;
                                  $output->setConnection(config('database.replica'));
                                  $output = $output->orderBy('id')->pluck('nama');

                                  return $output;
                                }

                                public function getTahapanKelompokSasaran($kelompok_sasaran)
                                {
                                  $ks = new KelompokSasaran;
                                  $ks->setConnection(config('database.replica'));
                                  $ks = $ks->find($kelompok_sasaran);
                                  $tahapans = $ks->tahapans()->actives()->orderBy('urutan', 'asc')->get();
                                  $output = $tahapans->map(function ($t) {
                                    return ['value' => $t->urutan, 'text' => $t->nama];
                                  });
                                  return $output;
                                }

                                public function getCloseLoopTrx($kode_skpd, $tahun)
                                {
                                  $closeLoop = collect([]);
                                  if ($tahun == "2018") {
                                    $closeLoop = $this->closeLoopTrxPra($kode_skpd, $tahun);
                                    $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
                                      $res[$m] = date('M', mktime(0, 0, 0, $m, 10));
                                      return $res;
                                    }));

                                    $output = $bulan->map(function ($bln, $key) use ($closeLoop) {
                                      $pra = $closeLoop->where('month', $key)->sum('nilai');

                                      return [
                                        'tahun' => $bln,
                                        'jumlah' => $pra
                                      ];
                                    });
                                    return $output->values();
                                  }
                                  if ($tahun == 'all') {

                                    $years = collect($tahun);
                                    $query = DB::connection(config('database.replica'))->table('pasarjaya_cl');
                                    $query = $query->select(
                                      config('database.default') == 'mysql' ? \DB::raw("bulan as bulan") : \DB::raw("bulan as bulan"),
                                      config('database.default') == 'mysql' ? \DB::raw("(tahun AS tahun") : \DB::raw("tahun AS tahun"),
                                      \DB::raw("SUM(pasarjaya_cl.debit + pasarjaya_cl.cash) total")
                                      )
                                      ->join('profil_peserta', 'profil_peserta.nik', '=', 'pasarjaya_cl.ktp')
                                      ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id')
                                      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                                      ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                                      ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
                                      ->where('profil_peserta.active', 1)
                                      ->groupBy('bulan', 'tahun', 'profil_peserta.active');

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
                                          $months = $query;

                                          $output = $bulan->map(function ($month, $key) use ($year, $months) {
                                            $total = $months->where('bulan', $key)->sum('total');
                                            return [
                                              'bulan' => $month,
                                              'tahun' => $year,
                                              'jumlah' => $total
                                            ];
                                          });

                                          // dd($output->values());
                                          return $output->values();
                                        });

                                        return $result;
                                      }

                                      $result = $this->closeLoopTrx($kode_skpd, $tahun);

                                      return $result;
                                    }

                                    /*
                                    Dashboard Indikator Keberhasilan
                                    */
                                    public function getIndikatorKeberhasilanOmset($kode_skpd, $tahun)
                                    {
                                      $jenis_input = 'omset';
                                      $indikator_pra = collect([]);
                                      if ($tahun == "2018") {
                                        $indikator_pra = $this->indikatorOmsetPra($kode_skpd, $tahun, $jenis_input);
                                        $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
                                          $res[$m] = date('M', mktime(0, 0, 0, $m, 10));
                                          return $res;
                                        }));

                                        $output = $bulan->map(function ($bln, $key) use ($indikator_pra) {
                                          $pra = $indikator_pra->where('month', $key)->sum('nilai');

                                          return [
                                            'tahun' => $bln,
                                            'jumlah' => $pra
                                          ];
                                        });
                                        return $output->values();
                                      }
                                      $result = $this->indikatorOmset($kode_skpd, $tahun, $jenis_input);

                                      return $result;
                                    }

                                    // Get indikator keberhasilan eorder
                                    public function getIndikatorKeberhasilanOmsetEorder($kode_skpd, $tahun)
                                    {
                                      $jenis_input = 'omset';
                                      $indikator_pra = collect([]);
                                      if ($tahun == "2018") {
                                        $indikator_pra = $this->indikatorOmsetEorderPra($kode_skpd, $tahun, $jenis_input);
                                        $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
                                          $res[$m] = date('M', mktime(0, 0, 0, $m, 10));
                                          return $res;
                                        }));

                                        $output = $bulan->map(function ($bln, $key) use ($indikator_pra) {
                                          $pra = $indikator_pra->where('month', $key)->sum('nilai');

                                          return [
                                            'tahun' => $bln,
                                            'jumlah' => $pra
                                          ];
                                        });

                                        return $output->values();
                                      }
                                      if ($tahun == 'all') {

                                        $years = collect($tahun);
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
                                          ->leftJoin('REF_SKPD', 'REF_SKPD.ID', '=', 'profil_pendamping.SKPD_ID');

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
                                              $months = $query;

                                              $output = $bulan->map(function ($month, $key) use ($year, $months) {
                                                $total = $months->where('bulan', $key)->sum('nilai');
                                                return [
                                                  'bulan' => $month,
                                                  'tahun' => $year,
                                                  'jumlah' => $total
                                                ];
                                              });

                                              // dd($output->values());
                                              return $output->values();
                                            });

                                            return $result;

                                          }
                                          $result = $this->indikatorOmsetEorder($kode_skpd, $tahun, $jenis_input);

                                          return $result;
                                        }

                                        public function getIndikatorKeberhasilanAset($kode_skpd, $tahun, $jenis_input = "aset")
                                        {
                                          $indikator_pra = collect([]);
                                          if ($tahun == "2018" || $tahun == "all") {
                                            $indikator_pra = $this->indikatorAsetTenagaKerjaPra($kode_skpd, $tahun, $jenis_input);
                                            $output = $indikator_pra->map(function ($data) {
                                              if ($data->jenis_input == "semester1") {
                                                $periode = "Semester 1";
                                              } else {
                                                $periode = "Semester 2";
                                              }
                                              $jumlah = $data->nilai;
                                              return [
                                                'tahun' => $data->tahun,
                                                'periode' => $periode . ' (' . $data->tahun . ')',
                                                'jumlah' => $jumlah
                                              ];
                                            });

                                            return $output->sortBy('tahun')->values();
                                          }
                                          $indikator = $this->indikatorAsetTenagaKerja($kode_skpd, $tahun, $jenis_input);
                                          return $indikator;
                                        }

                                        public function getProfilUsahaWilayah($kode_skpd, $filter_select)
                                        {
                                          $wilayah = $this->profilUsahaWilayah($kode_skpd, $filter_select);
                                          // dd($wilayah);
                                          $output = $wilayah->map(function ($data) {
                                            return [
                                              'jumlah' => $data->total,
                                              'kecamatan' => ucwords(strtolower($data->kecamatan)),
                                            ];
                                          });

                                          return $output;
                                        }

                                        public function getProfilJenisUsaha($kode_skpd, $filter_select)
                                        {
                                          $getProfilJenisUsaha = $this->profilJenisUsaha($kode_skpd,$filter_select);
                                          //  dd($getProfilJenisUsaha);
                                          $output = $getProfilJenisUsaha->map(function ($data) {
                                            return [
                                              'jenis_usaha' => $data->jenis_usaha,
                                              'jumlah' => $data->jumlah,
                                            ];
                                          });

                                          return $output;
                                        }

                                        public function getDataGoDigital($kode_skpd, $filter_select)
                                        {
                                          $getData = $this->dataGoDigital($kode_skpd, $filter_select);
                                          $output = $getData->map(function ($data) {
                                            return [
                                              'kategori' => $data->kategori,
                                              'jumlah' => (int) $data->jumlah,
                                              'code' => $data->code,
                                            ];
                                          });
                                          return $output
                                          ;
                                        }

                                        public function getdataGoDigitalEorder($kode_skpd, $filter_select)
                                        {
                                          // Eorder
                                          $getDataGoDigitalEorder = $this->dataGoDigitalEorder($kode_skpd, $filter_select);
                                          $outputGoDigitalEorder = $getDataGoDigitalEorder->map(function ($dataGoDigitalEorder) {
                                            return [
                                              'jumlah_peserta' => $dataGoDigitalEorder->jumlah_peserta,
                                              'jumlah_peserta_jakpre_di_eo' => (int) $dataGoDigitalEorder->jumlah_peserta_jakpre_di_eo,
                                              'namee' => "E-Order",
                                            ];
                                          });


                                          return $outputGoDigitalEorder
                                          ;
                                        }

                                        public function export_perorangan($kode_skpd, $filter_select) {
                                          // dd($filter_select);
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
                                            'profil_peserta.created_at as tgl_daftar',
                                            'peserta_kelompok_sasaran.periode',
                                            'users_profil_usaha.jenis_usaha',
                                            'users_profil_usaha.nama_komersil',
                                            'profil_peserta.is_have_usaha',
                                            \DB::raw("(SELECT COUNT(PESERTA_PROFIL_USAHA.ID) FROM PESERTA_PROFIL_USAHA WHERE PESERTA_PROFIL_USAHA.PESERTA_ID = PROFIL_PESERTA.ID) AS JUMLAH_USAHA"),
                                            \DB::raw("(SELECT LISTAGG(PESERTA_PROFIL_USAHA.NAMA_USAHA, ',' ) WITHIN GROUP ( ORDER BY PESERTA_PROFIL_USAHA.NAMA_USAHA ) FROM PESERTA_PROFIL_USAHA WHERE PESERTA_PROFIL_USAHA.PESERTA_ID = PROFIL_PESERTA.ID) AS NAMA_USAHA"),
                                            \DB::raw("(CASE WHEN link_pemasaran_usaha.jenis != 0 THEN 'SUDAH' ELSE 'BELUM' END) go_digital"),
                                            'link_pemasaran_usaha.jenis'
                                            ])
                                            ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
                                              $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
                                            })
                                            ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                                            ->join('users_profil_usaha', 'users.id', '=', 'users_profil_usaha.user_id')
                                            ->join('link_pemasaran_usaha', 'link_pemasaran_usaha.profil_usaha_id', '=', 'users_profil_usaha.id')
                                            ->leftJoin('ref_general', 'ref_general.id', '=', 'link_pemasaran_usaha.jenis')
                                            ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                                            ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
                                            ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
                                            ->join('ref_skpd', 'ref_skpd.id', '=', 'profil_peserta.skpd_id');

                                            //    if($filter_select == 'reaktivasi'){
                                              //      $query = $query ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
                                              //                      ->join('users_reaktivasi', 'users_reaktivasi.user_id', '=', 'users.id');
                                              //    }

                                              //  if ($kode_skpd && !auth()->user()->isAdminWilayah()) {
                                                //    $skpd_ids = $this->mappingSkpd($kode_skpd);
                                                //    if (!auth()->user()->isAdminUmkm()) {
                                                  //      $query = $query->whereIn('ref_skpd.id', $skpd_ids);
                                                  //    }
                                                  //  }

                                                  //  if (auth()->user()) {
                                                    //    if (auth()->user()->isKasatpel()) {
                                                      //      $kasatpel_id = optional(auth()->user()->profil)->id;
                                                      //      $query = $query->where("profil_pendamping.kasatpel_id", $kasatpel_id);
                                                      //    }
                                                      //    if (auth()->user()->isPendamping()) {
                                                        //      $pendamping_id = optional(auth()->user()->profil)->id;
                                                        //      $query = $query->where("peserta_kelompok_sasaran.pendamping_id", $pendamping_id);
                                                        //    }
                                                        //  }

                                                        $query = $query
                                                        ->where('ref_kelompok_sasaran.active', true)
                                                        //  dd(getQueries($query));
                                                        ->get();


                                                        foreach ($query as $data) {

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
                                                            'Tanggal Daftar' => $data->tgl_daftar,
                                                            'Periode Terdaftar' => $data->periode,
                                                            'Punya Usaha ?' => $data->is_have_usaha == 1 ? 'PUNYA' : 'BELUM',
                                                            'Jumlah Usaha' => $data->jumlah_usaha,
                                                            'Nama Usaha' => $data->nama_usaha,
                                                            'Go Digital ?' => $data->go_digital,
                                                            'Nama Usaha' => $data->nama_komersil,
                                                            'Jenis Usaha' => $data->jenis_usaha,



                                                          ]);
                                                        }
                                                      }

                                                      // Export EOrder Perorangan START
                                                      public function export_eorder($kode_skpd)
                                                      {
                                                        return $this->export_eorder_go_digital($kode_skpd);
                                                      }
                                                      // Export EOrder Perorangan END

                                                      public function export_perplatform($kode_skpd, $filter)
                                                      {
                                                        return $this->export_perplatform_go_digital($kode_skpd, $filter);
                                                      }

                                                      public function exportPesertaByJenisUsaha($kode_skpd, $filter_select) {
                                                        // dd($filter_select);
                                                        $pks = $this->getPKSWithUsaha($kode_skpd);
                                                        $query = \DB::connection(config('database.replica'))
                                                        ->table('v_profil_usaha')
                                                        ->select([
                                                          'profil_peserta.nama',
                                                          'profil_peserta.ponsel',
                                                          'profil_peserta.nik',
                                                          'profil_peserta.pendidikan',
                                                          'ref_skpd.nama as skpd',
                                                          'ref_kelompok_sasaran.nama as kelompok_sasaran',
                                                          'v_profil_usaha.nama_usaha',
                                                          'v_profil_usaha.alamat_usaha',
                                                          'v_profil_usaha.provinsi',
                                                          'v_profil_usaha.kabupaten',
                                                          'v_profil_usaha.kecamatan',
                                                          'v_profil_usaha.kelurahan',
                                                          'v_profil_usaha.mulai_beroperasi',
                                                          'v_profil_usaha.created_at as tanggal_input_usaha',
                                                          'profil_pendamping.nama as pendamping',
                                                          'profil_kasatpel.nama as kasatpel',
                                                          'v_profil_usaha.jenis_usaha',
                                                          'v_profil_usaha.operasional_usaha',
                                                          'profil_peserta.active'
                                                          ])
                                                          // ->join('profil_peserta', 'profil_peserta.nik', '=', 'v_profil_usaha.nik')
                                                          // ->joinSub($pks, 'peserta_kelompok_sasaran', function ($join) {
                                                            //   $join->on('peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id');
                                                            // })
                                                            // ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')

                                                            ->join('profil_peserta', 'profil_peserta.nik', '=', 'V_PROFIL_USAHA.nik')
                                                            ->join('users', 'users.username', '=', 'profil_peserta.nik')
                                                            ->join('peserta_kelompok_sasaran','peserta_kelompok_sasaran.peserta_id','=','profil_peserta.id')
                                                            ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                                                            ->leftJoin('profil_kasatpel', 'profil_kasatpel.id', '=', 'profil_pendamping.kasatpel_id')
                                                            ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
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
                                                            ->where('V_PROFIL_USAHA.operasional_usaha', true)
                                                            ->where('profil_peserta.active', true)
                                                            ->where('profil_peserta.is_have_usaha', 1)
                                                            ->where('ref_kelompok_sasaran.active', true)
                                                            ->get();
                                                            foreach ($query as $data) {
                                                              $provinsi = $data->provinsi;
                                                              $kabupaten = $data->kabupaten;
                                                              $kecamatan = $data->kecamatan;
                                                              $kelurahan = $data->kelurahan;
                                                              $alamat_usaha = $data->alamat_usaha;
                                                              if ($data->active == 1) $active = "AKTIF";
                                                              if ($data->active == 0) $active = "NON AKTIF";
                                                              if ($data->operasional_usaha == 1) $operasional_usaha = "OPERASIONAL AKTIF";
                                                              if ($data->operasional_usaha == 0) $operasional_usaha = "OPERASIONAL NON AKTIF";
                                                              if ($data->provinsi == "undefined") $provinsi = "TIDAK TERINPUT";
                                                              if ($data->kabupaten == "undefined") $kabupaten = "TIDAK TERINPUT";
                                                              if ($data->kecamatan == "undefined") $kecamatan = "TIDAK TERINPUT";
                                                              if ($data->kelurahan == "undefined") $kelurahan = "TIDAK TERINPUT";
                                                              if ($data->provinsi == NULL) $provinsi = "TIDAK TERINPUT";
                                                              if ($data->kabupaten == NULL) $kabupaten = "TIDAK TERINPUT";
                                                              if ($data->kecamatan == NULL) $kecamatan = "TIDAK TERINPUT";
                                                              if ($data->kelurahan == NULL) $kelurahan = "TIDAK TERINPUT";
                                                              if ($data->alamat_usaha == NULL) $alamat_usaha = "TIDAK TERINPUT";
                                                              yield collect([
                                                                'Nama Usaha' => $data->nama_usaha,
                                                                'Alamat Usaha' => $alamat_usaha,
                                                                'Prov. Usaha' => $provinsi,
                                                                'Kab. Usaha' => $kabupaten,
                                                                'Kec. Usaha' => $kecamatan,
                                                                'Kel. Usaha' => $kelurahan,
                                                                'Nomer Telepon' => $data->ponsel,
                                                                'Jenis Usaha' => $data->jenis_usaha,
                                                                'NIK' => $data->nik,
                                                                'Nama' => $data->nama,
                                                                'SKPD' => $data->skpd,
                                                                'Kasatpel' => $data->kasatpel,
                                                                'Pendamping' => $data->pendamping,
                                                                'Kelompok Sasaran' => $data->kelompok_sasaran,
                                                                'Mulai Beroperasi' => \Carbon\Carbon::parse($data->mulai_beroperasi)->format('d-m-Y'),
                                                                'Tanggal Input Usaha' => \Carbon\Carbon::parse($data->tanggal_input_usaha)->format('d-m-Y H:i:s'),
                                                                'Operasional Usaha' => $operasional_usaha,
                                                                'Status Peserta Aktif' => $active,
                                                              ]);
                                                            }
                                                          }

                                                          public function getIndikatorKeberhasilanTenagaKerja($kode_skpd, $tahun, $jenis_input = 'tenaga_kerja')
                                                          {
                                                            $indikator_pra = collect([]);
                                                            if ($tahun == "2018") {
                                                              $indikator_pra = $this->indikatorAsetTenagaKerjaPra($kode_skpd, $tahun, $jenis_input);
                                                              $output = $indikator_pra->map(function ($data) {
                                                                if ($data->jenis_input == 'semester1') {
                                                                  $periode = 'Semester 1';
                                                                } else {
                                                                  $periode = 'Semester 2';
                                                                }
                                                                $jumlah = $data->nilai;
                                                                return [
                                                                  'tahun' => $data->tahun,
                                                                  'periode' => $periode . ' (' . $data->tahun . ')',
                                                                  'jumlah' => $jumlah
                                                                ];
                                                              });

                                                              return $output->sortBy('tahun')->values();
                                                            }
                                                            $indikator = $this->indikatorAsetTenagaKerja($kode_skpd, $tahun, $jenis_input);
                                                            return $indikator;
                                                          }

                                                          // capaian input
                                                          public function getIndikatorKeberhasilanPersentase($kode_skpd, $tahun)
                                                          {
                                                            $indikator_pra = collect([]);
                                                            if ($tahun == "2018") {
                                                              $indikator_pra = $this->indikatorPersentasePra($kode_skpd, $tahun);
                                                              $status = collect([['id' => '0', 'nama' => 'Belum'], ['id' => '1', 'nama' => 'Sudah']]);

                                                              $status = $status->map(function ($item) use ($indikator_pra) {
                                                                $pra = $indikator_pra->where('status', $item['id'])->sum('jumlah');
                                                                $jumlah = $pra;
                                                                return ['status' => $item['nama'], 'jumlah' => $jumlah];
                                                              });

                                                              return $status;
                                                            }
                                                            $indikator = $this->indikatorPersentase($kode_skpd, $tahun);

                                                            $status = collect([['id' => '0', 'nama' => 'Belum'], ['id' => '1', 'nama' => 'Sudah']]);

                                                            $status = $status->map(function ($item) use ($indikator) {
                                                              $ind = $indikator->where('status', $item['id'])->sum('jumlah');
                                                              $jumlah = $ind;
                                                              return ['status' => $item['nama'], 'jumlah' => $jumlah];
                                                            });

                                                            return $status;
                                                          }

                                                          public function pesertaIndikatorPra($jenis)
                                                          {
                                                            $indikator = \DB::connection(config('database.replica'))->table('peserta_indikator_pra')
                                                            ->select('peserta_id')
                                                            ->where('jenis_indikator', $jenis)->distinct();

                                                            return $indikator;
                                                          }

                                                          public function pivotIndikatorSkpd($kode_skpd = '', $tahun = '')
                                                          {
                                                            //Pra PKT 2018
                                                            if($tahun == 2018) {
                                                              $out_pra = DB::connection(config('database.replica'))->table('peserta_pra_pkt')
                                                              ->select([
                                                                \DB::raw('ref_skpd.id as id'),
                                                                \DB::raw('ref_skpd.kode as kode_skpd'),
                                                                \DB::raw('ref_skpd.nama as skpd'),
                                                                \DB::raw('count(DISTINCT peserta_pra_pkt.id) as total_peserta'),
                                                                \DB::raw('count(DISTINCT peserta_indikator_pra.peserta_id) as sudah_input'),
                                                                \DB::raw("count(DISTINCT (CASE WHEN peserta_indikator_pra.jenis_indikator = 'omset' THEN peserta_indikator_pra.peserta_id ELSE NULL END)) as omset"),
                                                                \DB::raw("count(DISTINCT (CASE WHEN peserta_indikator_pra.jenis_indikator = 'aset' THEN peserta_indikator_pra.peserta_id ELSE NULL END)) as aset"),
                                                                \DB::raw("count(DISTINCT (CASE WHEN peserta_indikator_pra.jenis_indikator = 'tenaga_kerja' THEN peserta_indikator_pra.peserta_id ELSE NULL END)) as tenaga_kerja"),
                                                                ])
                                                                ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
                                                                ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
                                                                ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
                                                                ->leftJoin('peserta_indikator_pra', function ($skpd) {
                                                                  $skpd->on('peserta_indikator_pra.peserta_id', '=', 'peserta_pra_pkt.id')
                                                                  ->where('peserta_indikator_pra.is_validated', 1);
                                                                })
                                                                ->where('ref_tahapan.active', true)
                                                                ->where('ref_kelompok_sasaran.active', true);

                                                                if (!empty($kode_skpd) && !auth()->user()->isAdminUmkm()) {
                                                                  if (!auth()->user()->isAdminUmkm()) {
                                                                    $skpd_ids = $this->mappingSkpd($kode_skpd, false);
                                                                    $out_pra = $out_pra->whereIn('ref_skpd.id', $skpd_ids);
                                                                  }
                                                                }

                                                                if ($tahun != 'all') { //jika filter selain all/semua
                                                                  if ($tahun != '2018') {
                                                                    $out_pra = $out_pra->whereYear('peserta_pra_pkt.created_at', $tahun);
                                                                  }
                                                                }

                                                                $out_pra = $out_pra
                                                                ->where('ref_skpd.tahun_aktif', 2019)
                                                                ->where('peserta_pra_pkt.is_have_usaha', 1)
                                                                ->where('peserta_pra_pkt.terdaftar_pkt', 0)
                                                                // ->groupBy('ref_skpd.id')
                                                                ->groupBy(['ref_skpd.id', 'ref_skpd.kode', 'ref_skpd.nama'])
                                                                ->orderBy('total_peserta', 'desc')
                                                                ->get();
                                                                $skpds = $out_pra;
                                                              } else {
                                                                //kita perlu mengetahui tahapan terakhir dari peserta pkt
                                                                //pertama kita cari tahapan peserta terakhir
                                                                $out_pkt = $this->pivotSkpdIndikator($kode_skpd, $tahun);
                                                                $indikatorSkpd = $out_pkt;

                                                                //di peserta pkt ada juga yang terdaftar di ukpd sehingga perlu dimapping ke skpd/induk ukpd
                                                                $out_pkt_ukpd = $this->pivotUkpdIndikator($kode_skpd, $tahun);
                                                                $indikatorUkpd = $out_pkt_ukpd;
                                                                $out_pkt = $indikatorSkpd->merge($indikatorUkpd);
                                                                $skpds = $out_pkt;
                                                              }

                                                              $skpdGroup = $skpds->groupBy(['kode_skpd', 'skpd']);

                                                              $map = $skpdGroup->map(function ($item, $key) use ($skpds) {
                                                                $skpd = $skpds->where('kode_skpd', $key);
                                                                $first = $skpd->first();
                                                                return [
                                                                  'kode_skpd' => $first->kode_skpd,
                                                                  'skpd' => $first->skpd,
                                                                  'total_peserta' => $skpd->sum('total_peserta'),
                                                                  'aset' => $skpd->sum('aset'),
                                                                  'omset' => $skpd->sum('omset'),
                                                                  'tenaga_kerja' => $skpd->sum('tenaga_kerja'),
                                                                  'sudah_input' => $skpd->sum('sudah_input')
                                                                ];
                                                              });

                                                              return $map->values();
                                                            }

                                                            public function pivotIndikatorUkpd($skpd, $tahun = '')
                                                            {
                                                              $kode = str_replace_last('000', '%', $skpd);
                                                              $kode_skpd = $skpd;
                                                              //Pra PKT 2018
                                                              if ($tahun == 2018) {
                                                                $out_pra = DB::connection(config('database.replica'))->table('peserta_pra_pkt')
                                                                ->select([
                                                                  \DB::raw('ref_skpd.id as id'),
                                                                  \DB::raw('ref_skpd.kode as kode_skpd'),
                                                                  \DB::raw('ref_skpd.nama as skpd'),
                                                                  \DB::raw('count(DISTINCT peserta_pra_pkt.id) as total_peserta'),
                                                                  \DB::raw('count(DISTINCT peserta_indikator_pra.peserta_id) as sudah_input'),
                                                                  \DB::raw("count(DISTINCT (CASE WHEN peserta_indikator_pra.jenis_indikator = 'omset' THEN peserta_indikator_pra.peserta_id ELSE NULL END)) as omset"),
                                                                  \DB::raw("count(DISTINCT (CASE WHEN peserta_indikator_pra.jenis_indikator = 'aset' THEN peserta_indikator_pra.peserta_id ELSE NULL END)) as aset"),
                                                                  \DB::raw("count(DISTINCT (CASE WHEN peserta_indikator_pra.jenis_indikator = 'tenaga_kerja' THEN peserta_indikator_pra.peserta_id ELSE NULL END)) as tenaga_kerja"),
                                                                  ])
                                                                  ->join('ref_skpd', 'ref_skpd.kode', '=', 'peserta_pra_pkt.kode_skpd')
                                                                  ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_pra_pkt.kelompok_sasaran_id')
                                                                  ->join('ref_tahapan', 'ref_tahapan.urutan', '=', 'peserta_pra_pkt.urutan_tahapan')
                                                                  ->leftJoin('peserta_indikator_pra', function ($skpd) {
                                                                    $skpd->on('peserta_indikator_pra.peserta_id', '=', 'peserta_pra_pkt.id')
                                                                    ->where('peserta_indikator_pra.is_validated', 1);
                                                                  })
                                                                  ->where('ref_tahapan.active', true)
                                                                  ->where('ref_kelompok_sasaran.active', true);

                                                                  if (!empty($kode_skpd)) {
                                                                    $skpd_ids = $this->mappingSkpd($kode_skpd, false);
                                                                    if (!auth()->user()->isAdminUmkm()) {
                                                                      $out_pra = $out_pra->whereIn('ref_skpd.id', $skpd_ids);
                                                                    }
                                                                  }

                                                                  $out_pra = $out_pra->where('ref_skpd.tahun_aktif', 2019)
                                                                  ->where('peserta_pra_pkt.terdaftar_pkt', 0)
                                                                  ->groupBy([
                                                                    'ref_skpd.id',
                                                                    'ref_skpd.kode',
                                                                    'ref_skpd.nama',
                                                                    ])
                                                                    ->orderBy('total_peserta', 'desc')
                                                                    ->get();
                                                                    $ukpds = $out_pra;
                                                                  }
                                                                  else {
                                                                    //di peserta pkt ada juga yang terdaftar di ukpd sehingga perlu dimapping ke skpd/induk ukpd
                                                                    $out_pkt_ukpd = $this->pivotUkpdIndikator($kode_skpd, $tahun);

                                                                    $ukpds = $out_pkt_ukpd;
                                                                  }

                                                                  $skpdGroup = $ukpds->groupBy(['kode_skpd', 'skpd']);

                                                                  $map = $skpdGroup->map(function ($item, $key) use ($ukpds) {
                                                                    $skpd = $ukpds->where('kode_skpd', $key);
                                                                    $first = $skpd->first();
                                                                    return [
                                                                      'kode_skpd' => $first->kode_skpd,
                                                                      'skpd' => $first->skpd,
                                                                      'total_peserta' => $skpd->sum('total_peserta'),
                                                                      'aset' => $skpd->sum('aset'),
                                                                      'omset' => $skpd->sum('omset'),
                                                                      'tenaga_kerja' => $skpd->sum('tenaga_kerja'),
                                                                      'sudah_input' => $skpd->sum('sudah_input')
                                                                    ];
                                                                  });

                                                                  return $map->values();
                                                                }

                                                                public function getIndikatorKeberhasilanAll($tahun)
                                                                {
                                                                  $query = new PesertaIndikator;
                                                                  $query->setConnection(config('database.replica'));
                                                                  $query = $query->select(
                                                                    \DB::raw("DATE_FORMAT(peserta_indikators.tanggal_input,'%Y-%m') bulan, SUM(nilai) nilai"),
                                                                    'jenis_indikator',
                                                                    )
                                                                    ->where('is_validated', 1)
                                                                    ->whereYear('peserta_indikators.tanggal_input', $tahun)
                                                                    ->groupBy('bulan', 'jenis_indikator')
                                                                    ->limit(12)
                                                                    ->get();

                                                                    $datagrup = $query->map(function ($q) use ($tahun) {
                                                                      return [
                                                                        'bulan' => Carbon::parse($q->bulan)->format('M'),
                                                                        'jenis_indikator' => $q->jenis_indikator,
                                                                        'nilai' => $q->nilai
                                                                      ];
                                                                    });
                                                                    $datagrup = $datagrup->groupBy('bulan');
                                                                    $data = [
                                                                      'indikator' => ['Omset', 'Aset', 'Tenaga Kerja'],
                                                                      'jumlah' => [15000000, 3000000, 500]
                                                                    ];
                                                                    return $data;
                                                                  }
                                                                  /*
                                                                  End Dashboard Indikator Keberhasilan
                                                                  */


                                                                  /* Dashboard Rekrutmen */
                                                                  public function rekrutmenTahapan($kode_skpd = '', $tahun)
                                                                  {
                                                                    $year = \Carbon\Carbon::now()->format('Y');
                                                                    $rekrutmen = new RekrutmenPendaftar;
                                                                    $rekrutmen->setConnection(config('database.default'));
                                                                    // $rekrutmen->setConnection(config('database.replica'));
                                                                    $last_tahapan = $rekrutmen->selectRaw("user_id, max(rekrutmen_tahapan_id) tid")->groupBy("user_id");
                                                                    $query = $rekrutmen->select([
                                                                      'ref_tahapan_seleksi.urutan',
                                                                      \DB::raw('ref_tahapan_seleksi.nama as tahapan'),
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

                                                                      $query = $query->groupBy(['ref_tahapan_seleksi.urutan', 'ref_tahapan_seleksi.nama'])
                                                                      ->get();

                                                                      $tahapans = new TahapanSeleksi;
                                                                      $tahapans = $tahapans->actives()->orderBy('urutan', 'asc')->get();

                                                                      $tahapans = $tahapans->map(function ($tahapan) use ($query) {
                                                                        $out = explode(' ', $tahapan->nama);
                                                                        $out = implode("\n ", $out);
                                                                        $jumlah = $query->where('urutan', $tahapan->urutan)->sum('jumlah');
                                                                        $total = $jumlah;
                                                                        return ['tahapan' => $tahapan->urutan . ".\n " . $out, 'jumlah' => $total];
                                                                      });

                                                                      return $tahapans;
                                                                    }

                                                                    public function rekrutmenSkpd($kode_skpd = '', $tahun, $limit = 10)
                                                                    {
                                                                      $skpds = $this->getSkpdActive($kode_skpd);
                                                                      $out_pkt = $this->seriesRekrutmenSkpdTahapan($kode_skpd, $tahun, $limit);

                                                                      //jumlak total dari pra dan pkt
                                                                      $skpds = $skpds->map(function ($item) use ($out_pkt) {
                                                                        $where = $out_pkt->whereIn('sid',  $item['all_ids']);

                                                                        $nama_skpd = explode('DAN', $item['skpd']);
                                                                        $nama_skpd = implode("\nDAN", $nama_skpd);
                                                                        $nama_skpd = explode(', ', $nama_skpd);
                                                                        $nama_skpd = implode(",\n", $nama_skpd);
                                                                        return ['skpd' => $nama_skpd, 'jumlah' => $where->sum('jumlah'), 'kode' => $item['kode_skpd']];
                                                                      });

                                                                      $output = [];
                                                                      foreach ($skpds as $s) {
                                                                        $output[] = $s;
                                                                      }
                                                                      return $output;
                                                                    }

                                                                    public function pivotRekrutmenSkpd($kode_skpd = '', $tahun = '')
                                                                    {
                                                                      $year = \Carbon\Carbon::now()->format('Y');
                                                                      $last_tahapan = \DB::connection(config('database.default'))->table('rekrutmen_pendaftar')
                                                                      ->selectRaw("user_id, max(rekrutmen_tahapan_id) tid")->groupBy("user_id");

                                                                      $query = \DB::connection(config('database.default'))->table('rekrutmen_pendaftar')
                                                                      ->select([
                                                                        'ref_tahapan_seleksi.nama as tahapan',
                                                                        'ref_tahapan_seleksi.urutan as urutan_tahapan',
                                                                        'rekrutmen_pendaftar.lulus',
                                                                        \DB::raw('ref_skpd.id as sid'),
                                                                        \DB::raw('count(rekrutmen_pendaftar.user_id) as jumlah'),
                                                                        ])
                                                                        ->join('users', 'users.id', 'rekrutmen_pendaftar.user_id')
                                                                        ->join('rekrutmen_tahapan', 'rekrutmen_tahapan.id', 'rekrutmen_pendaftar.rekrutmen_tahapan_id')
                                                                        ->join('rekrutmen_seleksi', 'rekrutmen_seleksi.id', 'rekrutmen_tahapan.seleksi_id')
                                                                        ->leftJoin('ref_tahapan_seleksi', 'ref_tahapan_seleksi.id', 'rekrutmen_tahapan.tahapan_seleksi_id')
                                                                        ->join('ref_skpd', function ($skpd) use ($year) {
                                                                          $skpd->on('ref_skpd.kode', '=', 'rekrutmen_seleksi.kode_skpd')
                                                                          ->where('ref_skpd.tahun_aktif', $year);
                                                                        })
                                                                        ->leftJoin('profil_peserta', 'profil_peserta.id', 'users.profil_id')
                                                                        ->leftJoin('profil_pendamping', 'profil_pendamping.id', 'users.profil_id')
                                                                        ->whereIn("rekrutmen_pendaftar.id", function ($query) use ($last_tahapan) {
                                                                          $query->select("id")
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
                                                                        ->groupBy([
                                                                          'ref_skpd.id',
                                                                          'ref_tahapan_seleksi.nama',
                                                                          'ref_tahapan_seleksi.urutan',
                                                                          'rekrutmen_pendaftar.lulus'
                                                                          ])
                                                                          ->get();

                                                                          $res = $query->map(function ($item) {
                                                                            return [
                                                                              'tahapan' => $item->tahapan,
                                                                              'urutan_tahapan' => (int) $item->urutan_tahapan,
                                                                              'lulus' => $item->lulus == '1' ? 'lulus' : ($item->lulus === '0' ? 'tidak_lulus' : 'belum'),
                                                                              'sid' => (int) $item->sid,
                                                                              'jumlah' => (int) $item->jumlah,
                                                                            ];
                                                                          });

                                                                          $allskpd = $this->getSkpdActive($kode_skpd);
                                                                          $allskpd->each(function ($item) use ($res, &$result) {
                                                                            $where = $res->whereIn('sid',  $item['all_ids']);
                                                                            $kode_skpd = $item['kode_skpd'];

                                                                            $allTahapan = get_all_tahapan_seleksi();
                                                                            $allTahapan->each(function ($tahapan) use ($where, &$result, $kode_skpd, $item) {
                                                                              $urutan = $tahapan->urutan;
                                                                              $whereTahapan = $where->where('urutan_tahapan', $urutan);

                                                                              $status = collect(['lulus', 'tidak_lulus', 'belum']);
                                                                              $status->each(function($stat) use ($tahapan, $where, &$result, $kode_skpd, $item, $urutan, $whereTahapan){
                                                                                $whereStat = $whereTahapan->where('urutan_tahapan', $urutan);
                                                                                // if($stat) {
                                                                                  //   $whereStat = $whereStat->where('lulus', $stat);
                                                                                  // }
                                                                                  // else {
                                                                                    // }
                                                                                    $whereStat = $whereStat->where('lulus', $stat);

                                                                                    $result[$kode_skpd][$urutan][$stat]['sid'] = $kode_skpd;
                                                                                    $result[$kode_skpd][$urutan][$stat]['skpd'] = $item['skpd'];
                                                                                    $result[$kode_skpd][$urutan][$stat]['urutan_tahapan'] = (int) $urutan;
                                                                                    $result[$kode_skpd][$urutan][$stat]['tahapan'] = $tahapan->nama;
                                                                                    $result[$kode_skpd][$urutan][$stat]['jumlah'] = $whereStat->sum('jumlah');
                                                                                    $result[$kode_skpd][$urutan][$stat]['lulus'] = $stat;
                                                                                    return $result;
                                                                                  });
                                                                                  return $result;
                                                                                });
                                                                                return $result;
                                                                              });
                                                                              $result = collect($result);
                                                                              return $result->flatten(1)->flatten(1);
                                                                            }
                                                                            /* End Dashboard Rekrutmen */

                                                                            // statistik omset, aset dan tenaga kerja
                                                                            // omset


                                                                            public function getStatisticEorder($tahun, $kode_skpd)
                                                                            {
                                                                              $jenis_input = 'omset';
                                                                              $years = collect(explode(',', $tahun));

                                                                              $table = DB::connection(config('database.replica'))->table('V_TRANSACTION_REPORT');
                                                                              $query = $table->select(
                                                                                config('database.default') == 'mysql' ? \DB::raw("DATE_FORMAT( to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS'), '%m' ) bulan") : \DB::raw("TO_CHAR( to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS'), 'MM' ) bulan"),
                                                                                config('database.default') == 'mysql' ? \DB::raw("YEAR( to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS') ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS') ) AS tahun"),
                                                                                'V_TRANSACTION_REPORT.TOTAL_HARGA as nilai'
                                                                                )
                                                                                ->join('V_REGISTERED_UMKM_REPORT', 'V_REGISTERED_UMKM_REPORT.ID_UMKM', '=', 'V_TRANSACTION_REPORT.ID_UMKM')
                                                                                ->join('PROFIL_PESERTA', 'PROFIL_PESERTA.NIK', '=', 'V_REGISTERED_UMKM_REPORT.NIK_UMKM')
                                                                                ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                                                                                ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                                                                                ->leftJoin('REF_SKPD', 'REF_SKPD.ID', '=', 'profil_pendamping.SKPD_ID')
                                                                                // ->where('peserta_indikators.peserta_id', $id)
                                                                                // ->where('is_validated', 1)
                                                                                // ->where('peserta_indikators.jenis_indikator', $jenis_input)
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

                                                                                  $result = $years->map(function($year) use ($query, $bulan){
                                                                                    $months = $query->where('tahun', $year);

                                                                                    $output = $bulan->map(function ($month, $key) use ($year,$months) {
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

                                                                                public function getStatistikOmset($tahun, $id)
                                                                                {
                                                                                  $jenis_input = 'omset';
                                                                                  $years = collect(explode(',', $tahun));

                                                                                  $query = DB::connection(config('database.replica'))->table('peserta_indikators');
                                                                                  $query = $query->select(
                                                                                    config('database.default') == 'mysql' ? \DB::raw("DATE_FORMAT( tanggal_input, '%m' ) bulan") : \DB::raw("TO_CHAR( tanggal_input, 'MM' ) bulan"),
                                                                                    config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM peserta_indikators.tanggal_input ) AS tahun"),
                                                                                    'peserta_indikators.is_validated',
                                                                                    'peserta_indikators.nilai as nilai',
                                                                                    )
                                                                                    ->where('peserta_indikators.peserta_id', $id)
                                                                                    ->where('is_validated', 1)
                                                                                    ->where('peserta_indikators.jenis_indikator', $jenis_input)
                                                                                    ->where(function ($q) use ($years) {
                                                                                      foreach ($years as $key => $value) {
                                                                                        $where = $key==0 ? 'where' : 'orWhere';
                                                                                        $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), $value);
                                                                                      }
                                                                                    })
                                                                                    // ->whereIn(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), collect([$tahun]))
                                                                                    ->get();

                                                                                    $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
                                                                                      $month = str_pad($m, 2, "0", STR_PAD_LEFT);
                                                                                      $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
                                                                                      return $res;
                                                                                    }));

                                                                                    $result = $years->map(function($year) use ($query, $bulan){
                                                                                      $months = $query->where('tahun', $year);

                                                                                      $output = $bulan->map(function ($month, $key) use ($year,$months) {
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

                                                                                  // omset Eorder


                                                                                  public function getStatistikQris($tahun, $id)
                                                                                  {
                                                                                    $years = collect(explode(',', $tahun));
                                                                                    $query = QrisTransaction::select(
                                                                                      \DB::raw("TO_CHAR(TRX_TIME, 'MM') as bulan"),
                                                                                      \DB::raw("TO_CHAR(TRX_TIME, 'YYYY') as tahun"),
                                                                                      'TRX_AMOUNT as nilai'
                                                                                      )
                                                                                      ->join('profil_peserta', 'profil_peserta.nik','=','qris_transaction.owner_nik')
                                                                                      ->where('profil_peserta.id', $id)
                                                                                      ->where(function ($q) use ($years) {
                                                                                        foreach ($years as $key => $value) {
                                                                                          $where = $key == 0 ? 'where' : 'orWhere';
                                                                                          $q->$where(\DB::raw("TO_CHAR(TRX_TIME, 'YYYY')"), $value);
                                                                                        }
                                                                                      });

                                                                                      $query = $query->get();

                                                                                      $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
                                                                                        $month = str_pad($m, 2, "0", STR_PAD_LEFT);
                                                                                        $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
                                                                                        return $res;
                                                                                      }));

                                                                                      $result = $years->map(function($year) use ($query, $bulan){
                                                                                        $months = $query->where('tahun', $year);

                                                                                        $output = $bulan->map(function ($month, $key) use ($year,$months) {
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
                                                                                    public function getStatistikOmsetEorder($tahun, $id)
                                                                                    {
                                                                                      $jenis_input = 'omset';
                                                                                      $years = collect(explode(',', $tahun));

                                                                                      $table = DB::connection(config('database.replica'))->table('V_TRANSACTION_REPORT');
                                                                                      $query = $table->select(
                                                                                        config('database.default') == 'mysql' ? \DB::raw("DATE_FORMAT( to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS'), '%m' ) bulan") : \DB::raw("TO_CHAR( to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS'), 'MM' ) bulan"),
                                                                                        config('database.default') == 'mysql' ? \DB::raw("YEAR( to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS') ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS') ) AS tahun"),
                                                                                        'V_TRANSACTION_REPORT.TOTAL_HARGA as nilai'
                                                                                        )
                                                                                        ->join('V_REGISTERED_UMKM_REPORT', 'V_REGISTERED_UMKM_REPORT.ID_UMKM', '=', 'V_TRANSACTION_REPORT.ID_UMKM')
                                                                                        ->join('PROFIL_PESERTA', 'PROFIL_PESERTA.NIK', '=', 'V_REGISTERED_UMKM_REPORT.NIK_UMKM')
                                                                                        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
                                                                                        ->leftJoin('profil_pendamping', 'profil_pendamping.id', '=', 'peserta_kelompok_sasaran.pendamping_id')
                                                                                        ->leftJoin('REF_SKPD', 'REF_SKPD.ID', '=', 'profil_pendamping.SKPD_ID')
                                                                                        ->where('profil_peserta.id', $id)
                                                                                        ->where(function ($q) use ($years) {
                                                                                          foreach ($years as $key => $value) {
                                                                                            $where = $key == 0 ? 'where' : 'orWhere';
                                                                                            $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR(to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS'))") : \DB::raw("EXTRACT(YEAR FROM to_date(V_TRANSACTION_REPORT.TANGGAL_PESAN,'YYYY-MM-DD HH24:MI:SS') )"), $value);
                                                                                          }
                                                                                        });

                                                                                          $query = $query->get();

                                                                                          $bulan = collect(array_reduce(range(1, 12), function ($res, $m) {
                                                                                            $month = str_pad($m, 2, "0", STR_PAD_LEFT);
                                                                                            $res[$month] = date('M', mktime(0, 0, 0, $month, 10));
                                                                                            return $res;
                                                                                          }));

                                                                                          $result = $years->map(function($year) use ($query, $bulan){
                                                                                            $months = $query->where('tahun', $year);

                                                                                            $output = $bulan->map(function ($month, $key) use ($year,$months) {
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

                                                                                      // aset
                                                                                      public function getStatistikAset($tahun, $id)
                                                                                      {
                                                                                        $jenis_input = 'aset';
                                                                                        $years = collect(explode(',', $tahun));

                                                                                        $query = DB::connection(config('database.replica'))->table('peserta_indikators');
                                                                                        $query = $query->select(
                                                                                          config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM peserta_indikators.tanggal_input ) AS tahun"),
                                                                                          'peserta_indikators.nilai as nilai',
                                                                                          'peserta_indikators.jenis_input as jenis_input'
                                                                                          )
                                                                                          ->where('peserta_indikators.peserta_id', $id)
                                                                                          ->where('is_validated', 1)
                                                                                          ->where('peserta_indikators.jenis_indikator', $jenis_input)
                                                                                          ->where(function ($q) use ($years) {
                                                                                            foreach ($years as $key => $value) {
                                                                                              $where = $key == 0 ? 'where' : 'orWhere';
                                                                                              $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), $value);
                                                                                            }
                                                                                          })
                                                                                          // ->whereIn(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), collect([$tahun]))
                                                                                          ->get();

                                                                                          $periodes = collect(['semester1'=>'Semester 1', 'semester2'=>'Semester 2']);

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

                                                                                        // tenaga kerja
                                                                                        public function getStatistikTenagaKerja($tahun, $id)
                                                                                        {
                                                                                          $jenis_input = 'tenaga_kerja';
                                                                                          $years = collect(explode(',', $tahun));

                                                                                          $query = new PesertaIndikator;
                                                                                          $query->setConnection(config('database.replica'));
                                                                                          $query = $query->select(
                                                                                            config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input ) AS tahun") : \DB::raw("EXTRACT (YEAR FROM peserta_indikators.tanggal_input ) AS tahun"),
                                                                                            'peserta_indikators.nilai as nilai',
                                                                                            'peserta_indikators.jenis_input as jenis_input'
                                                                                            )
                                                                                            ->where('peserta_indikators.peserta_id', $id)
                                                                                            ->where('is_validated', 1)
                                                                                            ->where('peserta_indikators.jenis_indikator', $jenis_input)
                                                                                            ->where(function ($q) use ($years) {
                                                                                              foreach ($years as $key => $value) {
                                                                                                $where = $key == 0 ? 'where' : 'orWhere';
                                                                                                $q->$where(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), $value);
                                                                                              }
                                                                                            })
                                                                                            // ->whereIn(config('database.default') == 'mysql' ? \DB::raw("YEAR( peserta_indikators.tanggal_input )") : \DB::raw("EXTRACT(YEAR FROM peserta_indikators.tanggal_input )"), collect([$tahun]))
                                                                                            ->get();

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

                                                                                          public function dataSkpdPembinaEorder()
                                                                                          {
                                                                                            $skpd = null;
                                                                                            try {
                                                                                              $skpd = auth()->user()->profil->skpd;
                                                                                            } catch (\Throwable $th) {
                                                                                              //throw $th;
                                                                                            }
                                                                                            $kode_skpd = $skpd ? $skpd->kode : '';

                                                                                            $queryExport = \DB::connection(config('database.replica'))->table('ref_skpd')
                                                                                            ->select([
                                                                                              'ref_skpd.id',
                                                                                              'v_registered_umkm_report.nik_umkm',
                                                                                              'profil_peserta.nama',
                                                                                              'profil_peserta.ponsel',
                                                                                              'profil_peserta.email',
                                                                                              'profil_peserta.alamat',
                                                                                              'peserta_profil_usaha.nama_usaha',
                                                                                              'ref_jenis_usaha.nama as jenis_usaha',
                                                                                              'profil_pendamping.nama as nama_pendamping',
                                                                                              'ref_skpd.nama as nama_skp'
                                                                                              ])

                                                                                              ->leftJoin('profil_pendamping', 'profil_pendamping.skpd_id', '=', 'ref_skpd.id')
                                                                                              ->leftJoin('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.pendamping_id', '=', 'profil_pendamping.id')
                                                                                              ->leftJoin('profil_peserta', 'profil_peserta.id', '=', 'peserta_kelompok_sasaran.peserta_id')
                                                                                              ->leftJoin('peserta_profil_usaha', 'peserta_profil_usaha.peserta_id', '=', 'profil_peserta.id')
                                                                                              ->leftJoin('ref_jenis_usaha', 'ref_jenis_usaha.id', '=', 'peserta_profil_usaha.jenis_usaha')
                                                                                              ->join(
                                                                                                'V_REGISTERED_UMKM_REPORT',
                                                                                                function ($skpd) {
                                                                                                  $skpd->on('v_registered_umkm_report.nik_umkm', '=', 'profil_peserta.nik');
                                                                                                  // ->where(\DB::raw("pasarjaya_cl.tahun"), $tahun);
                                                                                                }
                                                                                                )
                                                                                                // ->whereNotIn('profil_peserta.id', function ($q) {
                                                                                                  //   $q->select('peserta_id')->from('peserta_pelatihan_antrians');
                                                                                                  // })
                                                                                                  ;

                                                                                                  $exportSkpdEorder = $queryExport
                                                                                                  ->groupBy([
                                                                                                    'ref_skpd.id',
                                                                                                    'v_registered_umkm_report.nik_umkm',
                                                                                                    'profil_peserta.nama',
                                                                                                    'profil_peserta.ponsel',
                                                                                                    'profil_peserta.email',
                                                                                                    'profil_peserta.alamat',
                                                                                                    'peserta_profil_usaha.nama_usaha',
                                                                                                    'ref_jenis_usaha.nama',
                                                                                                    'profil_pendamping.nama',
                                                                                                    'ref_skpd.nama'
                                                                                                    ])
                                                                                                    ->get();
                                                                                                    // dd($closeloop_skpd);
                                                                                                    return $exportSkpdEorder;

                                                                                                  }

                                                                                                  public function exportDataSkpdPembinaEorder()
                                                                                                  {
                                                                                                    $skpdPembinaEorder = $this->dataSkpdPembinaEorder();

                                                                                                    // dd($skpdPembinaEorder);
                                                                                                    foreach ($skpdPembinaEorder as $data) {
                                                                                                      yield collect([
                                                                                                        'NIK UMKM' => $data->nik_umkm,
                                                                                                        'Nama' => $data->nama,
                                                                                                        'Ponsel' => $data->ponsel,
                                                                                                        'E-Mail' => $data->email,
                                                                                                        'Alamat' => $data->alamat,
                                                                                                        'Nama Usaha' => $data->nama_usaha,
                                                                                                        'Jenis Usaha' => $data->jenis_usaha,
                                                                                                        'Nama Pendamping' => $data->nama_pendamping,
                                                                                                        'SKPD' => $data->nama_skp
                                                                                                      ]);
                                                                                                    }
                                                                                                  }
                                                                                                }
