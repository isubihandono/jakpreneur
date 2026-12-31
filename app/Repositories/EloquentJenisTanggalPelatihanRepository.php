<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\JenisTanggalPelatihan;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\JenisTanggalPelatihanRepository;

/**
 * Class EloquentJenisTanggalPelatihanRepository.
 */
class EloquentJenisTanggalPelatihanRepository extends EloquentBaseRepository implements JenisTanggalPelatihanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param JenisTanggalPelatihan $jenis_tanggal_pelatihan
   */
  public function __construct(JenisTanggalPelatihan $jenis_tanggal_pelatihan)
  {
    parent::__construct($jenis_tanggal_pelatihan);
  }

  public function activate($id)
  {
    $jenis_tanggal_pelatihan = $this->model->find($id);
    return $jenis_tanggal_pelatihan ? $jenis_tanggal_pelatihan->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $jenis_tanggal_pelatihan = $this->model->find($id);
    return $jenis_tanggal_pelatihan ? $jenis_tanggal_pelatihan->update(['active', false]) : null;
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
   * @param JenisTanggalPelatihan $jenis_tanggal_pelatihan
   * @param array $ids
   * @return void
   */
  public function batchAdd(JenisTanggalPelatihan $jenis_tanggal_pelatihan, array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = PesertaPelatihan::query()->whereIn('id', $ids);

      $pesertas = $query->get();

      foreach ($pesertas as $p) {
        $p->update(['pelatihan_angkatan_id' => $jenis_tanggal_pelatihan->id]);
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

      $jenis_tanggal_pelatihans = $query->get();

      foreach ($jenis_tanggal_pelatihans as $jenis_tanggal_pelatihan) {
        $this->destroy($jenis_tanggal_pelatihan);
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
   * @param JenisTanggalPelatihan  $jenis_tanggal_pelatihan
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\JenisTanggalPelatihan
   */
  public function save(JenisTanggalPelatihan $jenis_tanggal_pelatihan, array $input)
  {
    DB::transaction(function () use ($jenis_tanggal_pelatihan, $input) {
      if (!$jenis_tanggal_pelatihan->save()) {
        return false;
      }

      return true;
    });

    return true;
  }

  public function add(JenisTanggalPelatihan $jenis_tanggal_pelatihan, array $input)
  {
    DB::transaction(function () use ($jenis_tanggal_pelatihan, $input) {

      foreach ($input as $p) {

        $peserta_pelatihan = PesertaPelatihan::find($p['id']);
        if ($peserta_pelatihan) {
          $peserta_pelatihan->pelatihan_angkatan_id = $jenis_tanggal_pelatihan->id;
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
   * @param JenisTanggalPelatihan $jenis_tanggal_pelatihan
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(JenisTanggalPelatihan $jenis_tanggal_pelatihan)
  {
    if (!$jenis_tanggal_pelatihan->delete()) {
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
