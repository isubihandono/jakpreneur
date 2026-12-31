<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PesertaTahapan;
use App\Models\PesertaPelatihan;
use App\Models\PelatihanAngkatan;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PelatihanAngkatanRepository;

/**
 * Class EloquentPelatihanAngkatanRepository.
 */
class EloquentPelatihanAngkatanRepository extends EloquentBaseRepository implements PelatihanAngkatanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PelatihanAngkatan                                              $pelatihan_angkatan
   */
  public function __construct(PelatihanAngkatan $pelatihan_angkatan)
  {
    parent::__construct($pelatihan_angkatan);
  }

  public function activate($id)
  {
    $pelatihan_angkatan = $this->model->find($id);
    return $pelatihan_angkatan ? $pelatihan_angkatan->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $pelatihan_angkatan = $this->model->find($id);
    return $pelatihan_angkatan ? $pelatihan_angkatan->update(['active', false]) : null;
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
   * masukkan peserta ke angkatan pelatihan
   *
   * @param PelatihanAngkatan $pelatihan_angkatan
   * @param array $ids
   * @return void
   */
  public function batchAdd(PelatihanAngkatan $pelatihan_angkatan, array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = PesertaPelatihan::query()->whereIn('id', $ids);

      $pesertas = $query->get();

      foreach ($pesertas as $p) {
        $p->update(['pelatihan_angkatan_id' => $pelatihan_angkatan->id]);
      }

      return true;
    });

    return true;
  }

  public function batchRemove(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = PesertaPelatihan::query()->whereIn('id', $ids);

      $pesertas = $query->get();

      foreach ($pesertas as $p) {
        $p->update(['pelatihan_angkatan_id' => null]);
      }

      return true;
    });

    return true;
  }

  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $pelatihan_angkatans = $query->get();

      foreach ($pelatihan_angkatans as $pelatihan_angkatan) {
        $this->destroy($pelatihan_angkatan);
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

      if (Gate::check('Manage Referensi')) {
        if ($query->update(['active' => true])) {
          return true;
        }
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if (Gate::check('Manage Referensi')) {
        if ($query->update(['active' => false])) {
          return true;
        }
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  /**
   * @param PelatihanAngkatan  $pelatihan_angkatan
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\PelatihanAngkatan
   */
  public function save(PelatihanAngkatan $pelatihan_angkatan, array $input)
  {
    DB::transaction(function () use ($pelatihan_angkatan, $input) {
      if (!$pelatihan_angkatan->save()) {
        return false;
      }

      return true;
    });

    return true;
  }

  public function add(PelatihanAngkatan $pelatihan_angkatan, array $input)
  {
    DB::transaction(function () use ($pelatihan_angkatan, $input) {

      foreach ($input as $p) {

        $peserta_pelatihan = PesertaPelatihan::find($p['id']);
        if ($peserta_pelatihan) {
          $peserta_pelatihan->pelatihan_angkatan_id = $pelatihan_angkatan->id;
          $peserta_pelatihan->save();
          //jika verifikasi diterima maka bisa naik tahapan berikutnya (pelatihan)
          $peserta_tahapan = optional($peserta_pelatihan->pesertaKelompokSasaran)->pesertaTahapans()->orderBy('created_at', 'ASC')->first();
          if ($peserta_tahapan) {
            $peserta_tahapan->fill([
              'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
              'validated_by' => auth()->user()->id,
              'active' => false,
              'status' => 'tervalidasi',
              'selesai' => true,
            ]);
            $peserta_tahapan->save();
            $naik = $this->naikTahapan($peserta_tahapan);
            if ($naik) {
              \Log::notice('Pemberkasan Berhasi diverifikasi dan berhasi naik tahapan berikutnya.');
            } else {
              \Log::notice('Pemberkasan Berhasi diverifikasi namun gagal naik tahapan berikutnya.');
            }
          } else {
            \Log::notice('Pemberkasan Berhasi diverifikasi namun gagal naik tahapan berikutnya.');
          }
        }
      }

      return true;
    });

    return true;
  }
  /**
   * @param PelatihanAngkatan $pelatihan_angkatan
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PelatihanAngkatan $pelatihan_angkatan)
  {
    if (!$pelatihan_angkatan->delete()) {
      throw new GeneralException('Error Delete Jadwal Pelatihan');
    }

    return true;
  }

  public function naikTahapan(PesertaTahapan $peserta_tahapan)
  {
    $result = DB::transaction(function () use ($peserta_tahapan) {
      //@todo naik tahapan jika status_validasi diterima
      //ambil tahapan berikutnya dari tahapan di kelompok_sasaran
      try {
        $current = $peserta_tahapan->tahapan;
        $next = $peserta_tahapan->kelompokSasaran->tahapans()->where('urutan', '>', $current->urutan)->orderBy('urutan', 'ASC')->first();
        if ($next) {
          $new = PesertaTahapan::firstOrCreate([
            'peserta_id' => $peserta_tahapan->peserta_id,
            'peserta_kelompok_sasaran_id' => $peserta_tahapan->peserta_kelompok_sasaran_id,
            'tahapan_id' => $next->id,
            'active' => true,
          ]);
        }
      } catch (\Exception $ex) {
        // throw new GeneralException('NAIK TAHAPAN ERROR!'.$ex->getMessage());

        return false;
      }

      return true;
    });

    return $result;
  }
}
