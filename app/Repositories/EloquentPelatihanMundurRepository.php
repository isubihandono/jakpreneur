<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PelatihanMundur;
use App\Models\PelatihanMundurPeserta;
use App\Models\Pelatihan;
use App\Models\PelatihanPemberkasan;
use App\Models\PelatihanAngkatan;
use App\Models\PesertaVerifikasiTahapan;
use App\Models\PesertaValidasiTahapan;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PelatihanMundurRepository;

/**
 * Class EloquentPelatihanMundurRepository.
 */
class EloquentPelatihanMundurRepository extends EloquentBaseRepository implements PelatihanMundurRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PelatihanMundur                                              $pelatihan_mundur
   */
  public function __construct(PelatihanMundur $pelatihan_mundur)
  {
    parent::__construct($pelatihan_mundur);
  }

  public function activate($id)
  {
    $pelatihan_mundur = $this->model->find($id);
    return $pelatihan_mundur ? $pelatihan_mundur->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $pelatihan_mundur = $this->model->find($id);
    return $pelatihan_mundur ? $pelatihan_mundur->update(['active', false]) : null;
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

      $pelatihan_mundurs = $query->get();

      foreach ($pelatihan_mundurs as $pelatihan_mundur) {
        $this->destroy($pelatihan_mundur);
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

      if ($query->update(['active' => true])) {
        return true;
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if ($query->update(['active' => false])) {
        return true;
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  /**
   * @param PelatihanMundur  $pelatihan_mundur
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\PelatihanMundur
   */
  public function save(PelatihanMundur $pelatihan_mundur, array $input)
  {
    DB::transaction(function () use ($pelatihan_mundur, $input) {
      if (!$pelatihan_mundur->save()) {
        throw new GeneralException('PelatihanMundur tersebut tidak bisa disimpan!');
        return false;
      }

      try {
        //satu pelatihan mundur banyak peserta
        if (isset($input['peserta'])) {
          $i = 0;
          foreach ($input['peserta'] as $peserta) {
            $new_added[]['peserta_id'] = $peserta['peserta_id'];

            $new_added_ver[$i]['peserta_id']= $peserta['peserta_id'];
            $new_added_ver[$i]['tanggal_asal']= $peserta['tgl_verifikasi'];
            $new_added_ver[$i]['tanggal']= $peserta['tgl_verifikasi'];

            $new_added_val[$i]['peserta_id']= $peserta['peserta_id'];
            $new_added_val[$i]['tanggal_asal']= $peserta['tgl_validasi'];
            $new_added_val[$i]['tanggal']= $peserta['tgl_validasi'];

            $i++;
          }
          // dd($new_added_ver);
          if (isset($input['jenis_tanggal'])) {
            $mulai = \Carbon\Carbon::parse($input['tanggal1']);
            $selesai = \Carbon\Carbon::parse($input['tanggal2']);

            if ($input['jenis_tanggal']['id'] == 1){// Tanggal Pemberkasan
              $rs = $pelatihan_mundur->pelatihanmundurpeserta()->createMany($new_added);

              $pelatihan = Pelatihan::find($input['pelatihan']['id']);
              $pelatihan->berkas_mulai = $mulai->format('Y-m-d H:i');
              $pelatihan->berkas_selesai = $selesai->format('Y-m-d H:i');
              $pelatihan->save();
            } else if ($input['jenis_tanggal']['id'] == 2){// Tanggal Verifikasi Berkas
              $rs = $pelatihan_mundur->pelatihanmundurpeserta()->createMany($new_added_ver);

              // $peserta_pemberkasan = PesertaPemberkasan::find();
              // $peserta_pemberkasan->tgl_verifikasi = $mulai->format('Y-m-d H:i');
              // $peserta_pemberkasan->save();

            } else if ($input['jenis_tanggal']['id'] == 3){// Tanggal Verifikasi Pelatihan Pendamping
              $rs = $pelatihan_mundur->pelatihanmundurpeserta()->createMany($new_added_ver);

              // $peserta_pemberkasan = PesertaPemberkasan::find();
              // $peserta_pemberkasan->tgl_verifikasi = $mulai->format('Y-m-d H:i');
              // $peserta_pemberkasan->save();

            } else if ($input['jenis_tanggal']['id'] == 4){// Tanggal Validasi Pelatihan Kasatpel
              $rs = $pelatihan_mundur->pelatihanmundurpeserta()->createMany($new_added_val);

              // $peserta_pemberkasan = PesertaPemberkasan::find();
              // $peserta_pemberkasan->tgl_validasi = $mulai->format('Y-m-d H:i');
              // $peserta_pemberkasan->save();

            } else if ($input['jenis_tanggal']['id'] == 5){// Tanggal Verifikasi Pendampingan Pendamping
              $rs = $pelatihan_mundur->pelatihanmundurpeserta()->createMany($new_added_ver);

              // $peserta_pemberkasan = PesertaVerifikasiTahapan::find();
              // $peserta_pemberkasan->tgl_verifikasi = $mulai->format('Y-m-d H:i');
              // $peserta_pemberkasan->save();

            } else if ($input['jenis_tanggal']['id'] == 6){// Tanggal Validasi Pendampingan Kasatpel
              $rs = $pelatihan_mundur->pelatihanmundurpeserta()->createMany($new_added_val);

              // $peserta_pemberkasan = PesertaValidasiTahapan::find();
              // $peserta_pemberkasan->tgl_validasi = $mulai->format('Y-m-d H:i');
              // $peserta_pemberkasan->save();
            }

          }

          return true;

          // Cara alternatif
          // foreach ($input['peserta'] as $peserta_id) {
          //   $rs = PelatihanMundurPeserta::firstOrCreate([
          //     'peserta_id'=>$peserta_id,
          //     'pelatihan_mundur_id'=>$pelatihan_mundur->id
          //   ]);
          //   // dd($rs->toSql());
          // }
        }

      } catch (\Exception $ex) {
        \Log::debug('Error simpan pelatihan mundur! ' . $ex->getMessage());
        return false;
      }

      return true;

    });

    return true;
  }

  public function savePelatihanMundur(PelatihanMundur $pelatihan_mundur, array $input)
  {
    DB::transaction(function () use ($pelatihan_mundur, $input) {
      if (!$pelatihan_mundur->save()) {
        throw new GeneralException('PelatihanMundur tersebut tidak bisa disimpan!');
        return false;
      }

      try {
        if (isset($input)) {
          //Pemberkasan Tgl
          $pemberkasan_mulai_new = \Carbon\Carbon::parse($input['pemberkasan_mulai_new']);
          $pemberkasan_selesai_new = \Carbon\Carbon::parse($input['pemberkasan_selesai_new']);

          $pemberkasan = Pelatihan::find($input['pelatihan']['id']);
          $pemberkasan->berkas_mulai = $pemberkasan_mulai_new->format('Y-m-d H:i');
          $pemberkasan->berkas_selesai = $pemberkasan_selesai_new->format('Y-m-d H:i');
          $pemberkasan->save();

          // //Pelatihan Tgl
          $pelatihan_mulai_new = \Carbon\Carbon::parse($input['pelatihan_mulai_new']);
          $pelatihan_selesai_new = \Carbon\Carbon::parse($input['pelatihan_selesai_new']);

          $pelatihan = PelatihanAngkatan::find($input['pelatihan_angkatan']['id']);
          $pelatihan->mulai = $pelatihan_mulai_new;
          $pelatihan->selesai = $pelatihan_selesai_new;
          $pelatihan->save();

          return true;
        }

      } catch (\Exception $ex) {
        \Log::debug('Error simpan pelatihan mundur! ' . $ex->getMessage());
        return false;
      }

      return true;
    });

    return true;
  }
  /**
   * @param PelatihanMundur $pelatihan_mundur
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PelatihanMundur $pelatihan_mundur)
  {
    if (!$pelatihan_mundur->delete()) {
      throw new GeneralException('Error Delete Pelatihan Mundur');
    }

    return true;
  }

}
