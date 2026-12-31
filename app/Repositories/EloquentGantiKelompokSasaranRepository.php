<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Tahapan;
use App\Models\PesertaTahapan;
use App\Exceptions\GeneralException;
use App\Models\GantiKelompokSasaran;
use App\Repositories\Contracts\GantiKelompokSasaranRepository;

/**
 * Class EloquentGantiKelompokSasaranRepository.
 */
class EloquentGantiKelompokSasaranRepository extends EloquentBaseRepository implements GantiKelompokSasaranRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param GantiKelompokSasaran                                              $model
   */
  public function __construct(GantiKelompokSasaran $model)
  {
    parent::__construct($model);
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

        /** @var GantiKelompokSasaran[] $models */
        $models = $query->get();

        foreach ($models as $model) {
          $this->destroy($model);
        }

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Delete Error! ' . $ex->getMessage());
      }
    });

    return true;
  }


  public function save(GantiKelompokSasaran $model, array $input)
  {
    DB::transaction(function () use ($model, $input) {
      $ori = $model->getOriginal();
      if (!$model->save()) {
        throw new GeneralException('Simpan Ganti Kelompok Sasaran GAGAL!');
      }

      $pks = $model->pks;

      //jika permintaan penggantian kelompok sasaran disetujui
      //maka set pks dengan ks yang baru dan sekaligus set pendamping
      if (isset($input['status']) && $input['status']=='disetujui')
      {
        $pks->update([
          'kelompok_sasaran_id' => $model->new_ks_id,
          'pendamping_id'       => isset($input['pendamping_id']) ? $input['pendamping_id'] : '',
          'active'              => true,
          'status'              => 'ongoing',
          'periode'             => date('Y'),
        ]);

        //naikan tahapan ke tahapan pendampingan
        $tahapan = Tahapan::where('urutan',config('pkt.tahapan_pendampingan'))->first();
        $new = PesertaTahapan::firstOrCreate([
          'peserta_id' => $pks->peserta_id,
          'peserta_kelompok_sasaran_id' => $pks->id,
          'tahapan_id' => $tahapan->id,
        ]);
      
      }

      //jika status ditolak namun sebelumnya disetujui 
      //maka kembalikan pks ke ks sebelumnya
      //dan hapus tahapan pendampingan
      if (isset($input['status']) && $input['status']=='ditolak')
      {
        if ($ori['status'] == 'disetujui')
        {
          $pendampingan = $pks->pesertaTahapans()->where('tahapan_id',get_tahapan_id(config('pkt.tahapan_pendampingan')))->first();
          if ($pendampingan) $pendampingan->delete();
          $pks->update([
            'kelompok_sasaran_id' => $model->old_ks_id,
            'pendamping_id'       => null,
            'active'              => false,
            'status'              => 'done',
          ]);
        }
      }

      return true;
    });

    return true;
  }
    
  /**
   * @param GantiKelompokSasaran $model
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(GantiKelompokSasaran $model)
  {
    DB::transaction(function () use ($model) { 
      //sebelum dihapus kembalikan ke kelompok sasaran sebelumnya (yaitu pencari kerja)
      $pks = $model->pks;
      $pks->update([
        'kelompok_sasaran_id' => $model->old_ks_id,
        'pendamping_id'       => null,
        'active'              => false,
        'status'              => 'done',
      ]);
      
      //@fix hapus juga tahapan yang sudah dinaikan sebelumnya
      if (!$model->delete()) {
        throw new GeneralException('Error Delete Ganti Kelompok Sasaran');
      }

    });

    return true;
  }

}
