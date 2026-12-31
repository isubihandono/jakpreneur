<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\ProfilPendamping;
use App\Models\PendampingPeserta;
use App\Exceptions\GeneralException;
use App\Models\PesertaKelompokSasaran;
use App\Repositories\Contracts\PendampingPesertaRepository;

/**
 * Class EloquentPendampingPesertaRepository.
 */
class EloquentPendampingPesertaRepository extends EloquentBaseRepository implements PendampingPesertaRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PendampingPeserta                                              $pendamping_peserta
   */
  public function __construct(PendampingPeserta $pendamping_peserta)
  {
    parent::__construct($pendamping_peserta);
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
      $query = PesertaKelompokSasaran::query()->whereIn('id',$ids);

      $pendamping_pesertas = $query->get();

      foreach ($pendamping_pesertas as $pendamping_peserta) {
        $this->destroy($pendamping_peserta);
      }

      return true;
    });

    return true;
  }

  /**
   * @param PendampingPeserta  $pendamping_peserta
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\PendampingPeserta
   */
  public function save(array $pendamping, array $input)
  {
    DB::transaction(function () use ($pendamping, $input) {
      foreach ($input['tambah_peserta'] as $p) {
        try {
          // PendampingPeserta::create([
          //   'peserta_id'=>$p['id'],
          //   'peserta_kelompok_sasaran_id'=>$p['peserta_kelompok_sasaran_id'],
          //   'pendamping_id'=>$pendamping['id'],
          //   'kasatpel_id'=>$input['kasatpel_id']
          // ]);

          //set juga di peserta kelompok sasaran untuk antisipasi kedepan
          $pks = PesertaKelompokSasaran::find($p['peserta_kelompok_sasaran_id']);
          $pks->update([
            'pendamping_id'=>$pendamping['id'],
            // 'kasatpel_id'=>$input['kasatpel_id']
          ]);
        } catch (\Exception $ex) {
          //just ignore if error. maybe just duplicate entry
          \Log::notice('Error set peserta pendamping! '.$ex->getMessage());
        }
      }
      return true;
    });

    return true;
  }

  /**
   * @param PesertaKelompokSasaran $pks
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PesertaKelompokSasaran $pks)
  {
    $pks->update([
      'pendamping_id'=>null,
    ]);
    return true;
  }

}
