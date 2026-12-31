<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Tahapan;
use App\Models\TahapanMundur;
use App\Models\TahapanMundurPeserta;
use App\Models\PesertaTahapan;
use App\Models\PesertaRealisasiTahapan;
use App\Models\PesertaPelatihan;
use App\Models\PelatihanPemberkasan;

//Peserta
use App\Models\KatalogUsaha;
use App\Models\PesertaPerizinan;
use App\Models\PesertaPemasaran;
use App\Models\PesertaLaporanKeuangan;
use App\Models\PesertaPemodalan;
use App\Models\PesertaKelompokSasaran;

use App\Exceptions\GeneralException;
use App\Models\PesertaPltKolaborator;
use App\Models\ProfilPeserta;
use App\Repositories\Contracts\TahapanMundurRepository;

/**
 * Class EloquentTahapanMundurRepository.
 */
class EloquentTahapanMundurRepository extends EloquentBaseRepository implements TahapanMundurRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param TahapanMundur                                              $tahapan_mundur
   */
  public function __construct(TahapanMundur $tahapan_mundur)
  {
    parent::__construct($tahapan_mundur);
  }

  public function activate($id)
  {
    $tahapan_mundur = $this->model->find($id);
    return $tahapan_mundur ? $tahapan_mundur->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $tahapan_mundur = $this->model->find($id);
    return $tahapan_mundur ? $tahapan_mundur->update(['active', false]) : null;
  }

  public function nextUrutan()
  {
    $current = $this->query()->max('urutan');
    return $current + 1;
  }

  /**
   * @param array $ids
   *
   * @return \Illuminate\Database\Eloquent\Builder
   */
  private function batchQuery(array $ids)
  {
    $query = $this->query()->whereIn('id', $ids);
    return $query;
  }

  /**
   * @param array $ids
   *
   * @throws \Exception|\Throwable
   *
   * @return mixed
   */
  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $rows = $query->get();

      foreach ($rows as $row) {
        $this->destroy($row);
      }

      return true;
    });

    return true;
  }

  /**
   * @param array $ids
   *
   * @throws \Throwable
   * @throws \Exception
   *
   * @return mixed
   */
  public function batchActivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $rows = $query->get();

      foreach ($rows as $row) {
        $row->update(['active' => true]);
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $rows = $query->get();

      foreach ($rows as $row) {
        $row->update(['active' => false]);
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  public function save(TahapanMundur $tahapan_mundur, array $input)
  {
    DB::transaction(function () use ($tahapan_mundur, $input) {
      if (!$tahapan_mundur->save()) {
        throw new GeneralException('Tahapan mundur tidak bisa disimpan!');
      }

      try {
        //satu tahapan mundur banyak peserta
        if (isset($input['peserta'])) {

          $i=0;
          foreach ($input['peserta'] as $peserta) {
            $tahapandari = $peserta['urutan'];

            if($input['jenis_tahapan']=='naik_tahapan'){
              $tahapanke = $peserta['urutan']+1;
            }
            else {
              if($peserta['urutan']>1){
                $tahapanke = $peserta['urutan']-1;
              }
              else {
                $tahapanke = $peserta['urutan'];
              }
            }

            $cektahapandari = Tahapan::select('id')->where('urutan', $tahapandari)->get();
            $cektahapanke = Tahapan::select('id')->where('urutan', $tahapanke)->get();

            if($input['jenis_tahapan']=='turun_tahapan'){

              if($peserta['urutan'] > 2) {
                $peserta_tahapan = PesertaTahapan::where('peserta_id', $peserta['peserta_id']);

                $realisasi_tahapan = PesertaRealisasiTahapan::where('peserta_tahapan_id', $peserta_tahapan->max('id'))->delete();

                if($peserta['urutan'] == 7){
                  PesertaPemodalan::where('peserta_id', $peserta['peserta_id'])->delete();
                  PesertaLaporanKeuangan::where('peserta_id', $peserta['peserta_id'])->delete();
                  $pks = PesertaKelompokSasaran::where('peserta_id', $peserta['peserta_id'])
                  ->update([
                    'active' => 1,
                    'status' => 'ongoing'
                  ]);
                }
                else if($peserta['urutan'] == 6){
                  PesertaLaporanKeuangan::where('peserta_id', $peserta['peserta_id'])->delete();
                  PesertaPemasaran::where('peserta_id', $peserta['peserta_id'])->delete();
                }
                else if($peserta['urutan'] == 5){
                  PesertaPemasaran::where('peserta_id', $peserta['peserta_id'])->delete();
                  PesertaPerizinan::where('peserta_id', $peserta['peserta_id'])->delete();
                }
                else if($peserta['urutan'] == 4){
                  PesertaPerizinan::where('peserta_id', $peserta['peserta_id'])->delete();
                  KatalogUsaha::where('peserta_id', $peserta['peserta_id'])->delete();
                }
                else if($peserta['urutan'] == 3){
                  KatalogUsaha::where('peserta_id', $peserta['peserta_id'])->delete();
                }

                $current_tahapan = $peserta_tahapan->where('tahapan_id', $cektahapandari[0]['id']);

                if($current_tahapan->delete()){
                  // cek max tahapan_id peserta tahapan
                  $max = PesertaTahapan::where('peserta_id', $peserta['peserta_id']);

                  PesertaRealisasiTahapan::where('peserta_tahapan_id', $max->max('id'))->delete();

                  PesertaTahapan::where('peserta_id', $peserta['peserta_id'])
                  ->where('tahapan_id', $max->max('tahapan_id'))
                  ->update([
                    'status' => 'persiapan',
                    'selesai' => 0,
                    'active' => 1,

                    'status_verifikasi' => 'belum',
                    'tgl_verifikasi' => null,
                    'catatan_verifikasi' => null,
                    'verified_by' => null,

                    'status_validasi' => 'belum',
                    'tgl_validasi' => null,
                    'catatan_validasi' => null,
                    'validated_by' => null,
                  ]);
                }
              }
              else if($peserta['urutan']==2) {
                $deletetahapan = PesertaTahapan::where('peserta_id', $peserta['peserta_id'])
                ->where('tahapan_id', $cektahapandari[0]['id']);

                if($deletetahapan->delete()) {
                  $cekpelatihan = PesertaPelatihan::select('id')
                  ->where('peserta_id', $peserta['peserta_id'])
                  ->get();

                  if($cekpelatihan){
                      $max_id = PesertaTahapan::where('peserta_id', $peserta['peserta_id'])
                      ->max('tahapan_id');

                      if($max_id){
                        $peserta_update = PesertaTahapan::where('peserta_id', $peserta['peserta_id'])
                        ->where('tahapan_id', $max_id)
                        ->update([
                          'status' => 'persiapan',
                          'selesai' => 0,
                          'tgl_validasi' => null,
                          'validated_by' => null,
                          'active' => 1
                        ]);

                        if($peserta_update) {
                          $del_pemberkasan = PelatihanPemberkasan::
                          where('peserta_pelatihan_id',$cekpelatihan[0]['id']);

                          if($del_pemberkasan->delete()){
                            PesertaPelatihan::where('peserta_id', $peserta['peserta_id'])
                            ->update(['pelatihan_angkatan_id' => NULL]);

                            PesertaKelompokSasaran::where('peserta_id', $peserta['peserta_id'])
                            ->update([
                              'pendamping_id' => NULL
                            ]);
                          }
                        }
                      }
                  }
                }
                if($input['pelatihan']['kelompok_sasaran']==1){
                  PesertaKelompokSasaran::where('peserta_id', $peserta['peserta_id'])
                  ->update([
                    'active' => 1,
                    'status' => 'ongoing',
                    'pendamping_id' => NULL
                  ]);
                }
              }
              else {
                $cekpelatihan = PesertaPelatihan::select('id')
                ->where('peserta_id', $peserta['peserta_id'])
                ->get();

                if($cekpelatihan){
                  $delete_pel_pemberkasan = PelatihanPemberkasan::
                  where('peserta_pelatihan_id',$cekpelatihan[0]['id']);

                  if($delete_pel_pemberkasan->delete()){
                    PesertaPelatihan::where('peserta_id', $peserta['peserta_id'])
                    ->update(['pelatihan_angkatan_id' => NULL]);

                    $max_id = PesertaTahapan::where('peserta_id', $peserta['peserta_id'])
                    ->max('tahapan_id');

                    if($max_id){
                      PesertaTahapan::where('peserta_id', $peserta['peserta_id'])
                      ->where('tahapan_id', $max_id)
                      ->update([
                        'status' => 'persiapan',
                        'selesai' => 0,
                        'tgl_validasi' => null,
                        'validated_by' => null,
                        'active' => 1
                      ]);
                    }
                  }
                }
              }

            }

            $new_added[$i]['peserta_id'] = $peserta['peserta_id'];
            // $new_added[$i]['tahapan_dari'] = $cektahapandari[0]['id'];
            if(!empty($cektahapanke)){
              $new_added[$i]['tahapan_dari'] = $cektahapandari[0]['id'];
            }
            if(!empty($cektahapanke)){
              $new_added[$i]['tahapan_ke'] = $cektahapanke[0]['id'];
            }
            $i++;
          }

          $rs = $tahapan_mundur->tahapanmundurpeserta()->createMany($new_added);
          // dd($rs);
          return false;
        }
      } catch (\Exception $ex) {
        \Log::debug('Error simpan tahapan mundur! ' . $ex->getMessage());
        return false;
      }

      return true;
    });

    return true;
  }

  public function savebyPeserta(TahapanMundur $tahapan_mundur, array $input)
  {
    $transaction = DB::transaction(function () use ($tahapan_mundur, $input) {
      if (!$tahapan_mundur->save()) {
        throw new GeneralException('Tahapan mundur tidak bisa disimpan!');
      }

      try {
        // satu tahapan mundur banyak peserta
        if (isset($input['ids'])) {
          $i=0;
          foreach ($input['ids'] as $id) {
            $turun = $this->turunTahapan($id);

            $peserta_mundur[$i]['peserta_id'] = $turun['peserta_id'];
            $peserta_mundur[$i]['tahapan_dari'] = $turun['before'];
            $peserta_mundur[$i]['tahapan_ke'] = $turun['after'];
            $i++;
          }

          // save peserta tahapan mundur
          $tahapan_mundur->tahapanmundurpeserta()->createMany($peserta_mundur);
          DB::commit();
          return true;
        }
      } catch (\Exception $ex) {
        DB::rollback();
        \Log::debug('Error simpan tahapan mundur! ' . $ex->getMessage());
        return false;
      }

      return false;
    });

    if ($transaction) {
      return true;
    }
  }

  public function turunTahapan($id) {
    $find = ProfilPeserta::find($id)->toArray();
    $peserta = (object) $find;

    $peserta_tahapan = PesertaTahapan::where('peserta_id', $peserta->id);
    $count_tahapan = $peserta_tahapan->count(); //jumlah tahapan sekarang
    $lastTahapan = $peserta_tahapan->select('tahapan_id')
    ->latest('created_at')->first();

    $tahapan = $this->getUrutanTahapan($lastTahapan->tahapan_id);
    $tahapan = $tahapan->urutan; //before

    $removeBerkas = $this->removeBerkas($peserta, $tahapan, $count_tahapan);

    if($removeBerkas) {
      $peserta_tahapan = PesertaTahapan::where('peserta_id', $peserta->id);
      $peserta_tahapan = $peserta_tahapan->where('tahapan_id', $lastTahapan->tahapan_id);

      if ($count_tahapan == 1) {
        $peserta_tahapan->delete();
        $this->removePendamping($peserta);
        return [
          'peserta_id' => $peserta->id,
          'before' => $lastTahapan->tahapan_id,
          'after' => $lastTahapan->tahapan_id
        ];
      } else {
        if($peserta_tahapan->delete()) {
          $after = PesertaTahapan::select('tahapan_id')
          ->where('peserta_id', $peserta->id)->latest('created_at')->first();

          return [
            'peserta_id' => $peserta->id,
            'before' => $lastTahapan->tahapan_id,
            'after' => $after->tahapan_id
          ];
        }
      }
    }
  }

  public function getUrutanTahapan($id)
  {
    $tahapan = Tahapan::select('urutan')->find($id);
    return $tahapan;
  }

  public function removePendamping($peserta)
  {
    return PesertaKelompokSasaran::where('peserta_id', $peserta->id)
    ->where('active', 1)
    ->update([
      'pendamping_id' => NULL
    ]);
  }

  public function removeBerkas($peserta, $tahapan, $count_tahapan)
  {
    $pksActive = $peserta->pks->where('active', 1)->where('peserta_id', $peserta->id)->first();

    if ($tahapan == 7) {
      PesertaPemodalan::where('peserta_id', $peserta->id)->delete();
      PesertaLaporanKeuangan::where('peserta_id', $peserta->id)->delete();
      PesertaKelompokSasaran::where('peserta_id', $peserta->id)
        ->update([
          'active' => 1,
          'status' => 'ongoing'
        ]);
    }

    if ($tahapan == 1) {
      $removeAllBerkas = $this->removeAllBerkas($peserta, $pksActive);
      if($removeAllBerkas) {
        PesertaKelompokSasaran::where('peserta_id', $peserta->id)->delete();
      }
    }

    if ($tahapan == 2 || $count_tahapan == 2) { //jika dari tahapan 2 atau cuma ada 2 tahapan
      $cekpelatihan = PesertaPelatihan::select('id')
      ->where('peserta_id', $peserta->id)
      ->first();

      $pesertaTahapan = PesertaTahapan::where('peserta_id', $peserta->id) //update ke tahapan 1 menjadi persiapan
      ->update([
        'status' => 'persiapan',
        'selesai' => 0,
        'tgl_validasi' => null,
        'validated_by' => null,
        'active' => 1
      ]);

      if($pesertaTahapan) {
        PesertaPelatihan::where('peserta_id', $peserta->id)
        ->where('peserta_kelompok_sasaran_id', $pksActive->id)
        ->delete();

        $this->removePendamping($peserta);

        if ($cekpelatihan) {
          $pemberkasan = PelatihanPemberkasan::where('peserta_pelatihan_id', $cekpelatihan->id)->first();
          if ($pemberkasan) {
            $pemberkasan->delete();
          }
        }

        $cekpelatihan_kolaborator = PesertaPltKolaborator::where('peserta_id', $peserta->id)
        ->where(function ($q) {
          return $q->where('status_validasi', '!=', '2')
          ->orWhereNull('status_validasi');
        })
        ->get();

        if ($cekpelatihan_kolaborator) {
          foreach ($cekpelatihan_kolaborator as $kolab) {
            $kolab->delete();
          }
        }
      }
    }

    return true;
  }

  public function removeAllBerkas($peserta, $pksActive)
  {
      PesertaLaporanKeuangan::where('peserta_id', $peserta->id)
      ->where('peserta_kelompok_sasaran_id', $pksActive->id)->delete();

      PesertaPemasaran::where('peserta_id', $peserta->id)
      ->where('peserta_kelompok_sasaran_id', $pksActive->id)->delete();

      PesertaPerizinan::where('peserta_id', $peserta->id)
      ->where('peserta_kelompok_sasaran_id', $pksActive->id)->delete();

      KatalogUsaha::where('peserta_id', $peserta->id)
      ->where('peserta_kelompok_sasaran_id', $pksActive->id)->delete();

      return true;
  }

  /**
   * @param TahapanMundur $tahapan_mundur
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(TahapanMundur $tahapan_mundur)
  {
    if (!$tahapan_mundur->delete()) {
      throw new GeneralException('Error Delete Tahapan Mundur');
    }

    return true;
  }

  // public function removePesertaTahapan(PesertaTahapan $realisasi_tahapan){
  //   if (!$realisasi_tahapan->delete()) {
  //     throw new GeneralException('Error Delete Tahapan Mundur');
  //   }

  //   return true;
  // }

  // public function removeRealisasiTahapan(PesertaRealisasiTahapan $realisasi_tahapan){
  //   if (!$realisasi_tahapan->delete()) {
  //     throw new GeneralException('Error Delete Tahapan Mundur');
  //   }

  //   return true;
  // }
  // private function turunTahapan(PesertaTahapan $peserta_tahapan)
  // {
  //   $peserta_tahapan->update(['urutan_tahapan' => max(1,$peserta_tahapan->peserta_tahapan - 1)]);
  //   return true;
  // }
}
