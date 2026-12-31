<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PesertaTahapan;
use App\Models\PesertaPerizinan;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\Tahapan;
use App\Repositories\Contracts\PesertaPerizinanRepository;

/**
 * Class EloquentPesertaPerizinanRepository.
 */
class EloquentPesertaPerizinanRepository extends EloquentBaseRepository implements PesertaPerizinanRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PesertaPerizinan                                              $peserta_perizinan
   */
  public function __construct(PesertaPerizinan $peserta_perizinan)
  {
    parent::__construct($peserta_perizinan);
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
      try {
        $query = $this->batchQuery($ids);

        /** @var PesertaPerizinan[] $peserta_perizinans */
        $peserta_perizinans = $query->get();

        foreach ($peserta_perizinans as $peserta_perizinan) {
          $this->destroy($peserta_perizinan);
        }

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Delete Error! ' . $ex->getMessage());
      }
    });

    return true;
  }


  public function save(PesertaPerizinan $peserta_perizinan, array $input)
  {
    $havePerizinan = PesertaPerizinan::where('peserta_id', $input['peserta_id'])
    ->where('peserta_kelompok_sasaran_id', $input['peserta_kelompok_sasaran_id'])
    ->count();
    // $tahapan = Tahapan::where('urutan', 4)->first();

    DB::transaction(function () use ($peserta_perizinan, $input, $havePerizinan) {
      if (!$peserta_perizinan->save()) {
        throw new GeneralException('Simpan Perizinan Usaha GAGAL!');
      }

      $this->createOrUpdateTahapan($input, $havePerizinan);

      return true;
    });

    return true;
  }

  public function createOrUpdateTahapan($input, $havePerizinan)
  {
    $tahapan = Tahapan::where('urutan', 4)->first();
    $haveTahapan = PesertaTahapan::where('peserta_id', $input['peserta_id'])
                  ->where('peserta_kelompok_sasaran_id', $input['peserta_kelompok_sasaran_id'])
                  ->where('tahapan_id', $tahapan->id)->first();

    $peserta_tahapan = new PesertaTahapan();
    if($havePerizinan == 0 && !$haveTahapan) {
      // create tahapan
      $peserta_tahapan->firstOrCreate([
        'peserta_id' => $input['peserta_id'],
        'peserta_kelompok_sasaran_id' => $input['peserta_kelompok_sasaran_id'],
        'tahapan_id' => $tahapan->id,

        'status_verifikasi' => 'verifikasi_diterima',
        'tgl_verifikasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        'status_validasi' => 'validasi_diterima',
        'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),

        'active' => false,
        'status' => 'tervalidasi',
        'selesai' => true,
      ]);
    }
    else {
      $haveTahapan->fill([
        'status_verifikasi' => 'verifikasi_diterima',
        'tgl_verifikasi' => $haveTahapan->tgl_verifikasi ? $haveTahapan->tgl_verifikasi : \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        'status_validasi' => 'validasi_diterima',
        'tgl_validasi' => $haveTahapan->tgl_validasi ? $haveTahapan->tgl_validasi : \Carbon\Carbon::now()->format('Y-m-d H:i:s'),

        'active' => false,
        'status' => 'tervalidasi',
        'selesai' => true,
      ]);
      $haveTahapan->save();
    }
  }

  /**
   * @param PesertaPerizinan $peserta_perizinan
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PesertaPerizinan $peserta_perizinan)
  {
    if (!$peserta_perizinan->delete()) {
      throw new GeneralException('Error Delete Perizinan Usaha');
    }

    return true;
  }

}
